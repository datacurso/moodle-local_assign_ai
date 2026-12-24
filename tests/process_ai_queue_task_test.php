<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests for the delayed AI processing queue.
 *
 * @package   local_assign_ai
 * @category  test
 * @copyright  2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_assign_ai;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Unit tests for the delayed AI processing queue and its scheduled task.
 *
 * These tests trigger the real mod_assign events (save through the assign API) and rely on the
 * registered non-internal observers, so every test disposes the test-wide transaction via
 * preventResetByRollback() before triggering events.
 *
 * @coversDefaultClass \local_assign_ai\task\process_ai_queue
 * @group local_assign_ai
 */
final class process_ai_queue_task_test extends \advanced_testcase {
    use \mod_assign_test_generator;

    /**
     * Skips every test when the Datacurso AI provider is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        // The CI pipeline does not install declared dependencies; without the Datacurso AI provider these tests cannot run.
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }
    }

    /**
     * Configure the Datacurso AI provider so real pipeline calls can run against curl mocks.
     *
     * Moodle 4.5 reads the license key from the plugin config and Moodle 5.0 from an enabled
     * provider instance, so both are set; site_uuid is set for determinism.
     *
     * @return void
     */
    private function configure_ai_provider(): void {
        global $DB;

        // The CI pipeline does not install declared dependencies, so without the Datacurso provider
        // there is no AI client to call and these pipeline tests have nothing to measure.
        if (!class_exists(\aiprovider_datacurso\httpclient\ai_services_api::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed; the AI pipeline cannot run.');
        }

        // The provider refuses every AI request while it is disabled in Site administration > AI > AI providers.
        \core\plugininfo\aiprovider::enable_plugin('datacurso', 1);
        set_config('licensekey', 'phpunit-license-key', 'aiprovider_datacurso');
        set_config('site_uuid', 'phpunit-site-uuid', 'aiprovider_datacurso');

        // aiprovider_datacurso 1.6.0 remembers the licence region in its config (fingerprinted by
        // the licence key) for a week, so it is preset here and no region lookup happens during
        // the tests; every curl mock is therefore consumed by the /assign/answer POST only.
        set_config(\aiprovider_datacurso\local\license_region::REGION, '0', 'aiprovider_datacurso');
        set_config(
            \aiprovider_datacurso\local\license_region::FINGERPRINT,
            sha1('phpunit-license-key'),
            'aiprovider_datacurso'
        );
        set_config(\aiprovider_datacurso\local\license_region::CHECKED, time(), 'aiprovider_datacurso');

        // Moodle Workplace keeps the region per tenant and every user belongs to a tenant, so the region is
        // preset for each tenant too; otherwise the region lookup would consume the mock of the AI request.
        if (class_exists('\\tool_tenant\\tenancy') && class_exists(\aiprovider_datacurso\local\tenant_config::class)) {
            foreach (\tool_tenant\tenancy::get_tenants() as $tenant) {
                $regionvalues = [
                    \aiprovider_datacurso\local\license_region::REGION => '0',
                    \aiprovider_datacurso\local\license_region::FINGERPRINT => sha1('phpunit-license-key'),
                    \aiprovider_datacurso\local\license_region::CHECKED => (string) time(),
                ];
                foreach ($regionvalues as $name => $value) {
                    \aiprovider_datacurso\local\tenant_config::set('aiprovider_datacurso', (int) $tenant->id, $name, $value);
                }
            }
        }

        // Moodle 5.0 reads the license key from an enabled provider instance instead of the plugin config.
        $manager = new \core_ai\manager($DB);
        if (method_exists($manager, 'create_provider_instance')) {
            $manager->create_provider_instance(
                classname: \aiprovider_datacurso\provider::class,
                name: 'phpunit',
                enabled: true,
                config: ['licensekey' => 'phpunit-license-key'],
            );
        }
    }

    /**
     * Queue the mocked HTTP responses consumed by one client::send_to_ai() call.
     *
     * The licence region is preset by configure_ai_provider(), so one AI review makes a single
     * HTTP request: the /assign/answer POST.
     *
     * @param string $answerbody Body returned for the final /assign/answer POST.
     * @return void
     */
    private function mock_ai_pipeline(string $answerbody): void {
        // A current service confirms that it hid the student's names.
        $answer = json_decode($answerbody, true);
        \curl::mock_response(is_array($answer) ? json_encode($answer + ['redaction_applied' => true]) : $answerbody);
    }

    /**
     * Bump the assign instance id sequence past the given id.
     *
     * assignment_config keeps a per-process static cache keyed by assignment id while the PHPUnit
     * database reset reuses ids across tests, so each test claims a process-unique id range to
     * guarantee it operates on an assignment id no other test has cached.
     *
     * @param int $id Filler id imported directly into the assign table.
     * @param int $courseid Course id used by the filler row.
     * @return void
     */
    private function bump_assign_sequence(int $id, int $courseid): void {
        global $DB;

        $DB->import_record('assign', (object) [
            'id' => $id,
            'course' => $courseid,
            'name' => 'filler',
            'intro' => '',
            'introformat' => FORMAT_HTML,
        ]);
        $DB->get_manager()->reset_sequence('assign');
    }

    /**
     * Configure the delay queue (and autograde) on the auto-created assignment config row.
     *
     * @param int $assignmentid Assignment instance id.
     * @param int $delayminutes Delay in minutes before AI processing.
     * @return void
     */
    private function enable_delay(int $assignmentid, int $delayminutes): void {
        global $DB;

        $DB->set_field('local_assign_ai_config', 'usedelay', 1, ['assignmentid' => $assignmentid]);
        $DB->set_field('local_assign_ai_config', 'delayminutes', $delayminutes, ['assignmentid' => $assignmentid]);
        $DB->set_field('local_assign_ai_config', 'autograde', 1, ['assignmentid' => $assignmentid]);
    }

    /**
     * MDL-INT-010: With the delay enabled, a submission inserts a queue row scheduled at the
     * submission time plus the delay, is not processed immediately, and the scheduled task
     * leaves it untouched before its time arrives.
     *
     * @covers ::execute
     */
    public function test_delayed_submission_is_queued_and_not_processed_early(): void {
        global $DB;

        $this->resetAfterTest();
        $this->preventResetByRollback();
        $this->setAdminUser();
        $this->redirectMessages();
        $this->redirectEmails();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->bump_assign_sequence(3010, $course->id);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);
        $this->enable_delay((int) $assign->get_instance()->id, 30);

        $this->add_submission($student, $assign, 'Delayed essay');

        // The submission is queued for later processing instead of being processed now.
        $rows = $DB->get_records('local_assign_ai_queue', ['type' => 'submission']);
        $this->assertCount(1, $rows);
        $row = reset($rows);
        $this->assertEquals(0, $row->processed);

        $submission = $assign->get_user_submission($student->id, false);
        $submissiontime = max((int) $submission->timecreated, (int) $submission->timemodified);
        $this->assertEquals($submissiontime + (30 * MINSECS), (int) $row->timetoprocess);

        $this->assertCount(0, \core\task\manager::get_adhoc_tasks(\local_assign_ai\task\process_submission_ai::class));
        $this->assertSame(0, $DB->count_records('local_assign_ai_pending'));

        // Running the scheduled task before the queued time leaves everything unprocessed.
        (new \local_assign_ai\task\process_ai_queue())->execute();

        $row = $DB->get_record('local_assign_ai_queue', ['id' => $row->id], '*', MUST_EXIST);
        $this->assertEquals(0, $row->processed);
        $this->assertSame(0, $DB->count_records('local_assign_ai_pending'));
    }

    /**
     * MDL-INT-010: Editing the submission replaces the queued row, resetting the delay timer.
     *
     * @covers ::execute
     */
    public function test_submission_edit_replaces_queued_row_and_resets_timer(): void {
        global $DB;

        $this->resetAfterTest();
        $this->preventResetByRollback();
        $this->setAdminUser();
        $this->redirectMessages();
        $this->redirectEmails();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->bump_assign_sequence(3020, $course->id);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);
        $this->enable_delay((int) $assign->get_instance()->id, 30);

        $this->add_submission($student, $assign, 'Delayed essay');

        $rows = $DB->get_records('local_assign_ai_queue', ['type' => 'submission']);
        $this->assertCount(1, $rows);
        $oldrow = reset($rows);

        // Pretend the first row was about to be processed, then the student edits the submission.
        $DB->set_field('local_assign_ai_queue', 'timetoprocess', time() - 600, ['id' => $oldrow->id]);

        $this->add_submission($student, $assign, 'Edited delayed essay');

        $rows = $DB->get_records('local_assign_ai_queue', ['type' => 'submission']);
        $this->assertCount(1, $rows);
        $newrow = reset($rows);
        $this->assertNotEquals($oldrow->id, $newrow->id);
        $this->assertGreaterThan(time(), (int) $newrow->timetoprocess);
        $this->assertFalse($DB->record_exists('local_assign_ai_queue', ['id' => $oldrow->id]));
    }

    /**
     * MDL-INT-010: Once the delay has elapsed, the scheduled task processes the submission
     * against the mocked AI service and marks the queue row as processed.
     *
     * @covers ::execute
     */
    public function test_task_processes_submission_after_delay_elapsed(): void {
        global $DB;

        $this->resetAfterTest();
        $this->preventResetByRollback();
        $this->setAdminUser();
        $this->redirectMessages();
        $this->redirectEmails();

        $this->configure_ai_provider();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->bump_assign_sequence(3030, $course->id);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignfeedback_comments_enabled' => 1,
        ]);
        $this->enable_delay((int) $assign->get_instance()->id, 30);

        $this->add_submission($student, $assign, 'Delayed essay');

        $rows = $DB->get_records('local_assign_ai_queue', ['type' => 'submission']);
        $this->assertCount(1, $rows);
        $row = reset($rows);

        // Move the submission and the queue row back in time so the delay has elapsed.
        $submission = $assign->get_user_submission($student->id, false);
        $DB->set_field(
            'assign_submission',
            'timecreated',
            $submission->timecreated - HOURSECS,
            ['id' => $submission->id]
        );
        $DB->set_field(
            'assign_submission',
            'timemodified',
            $submission->timemodified - HOURSECS,
            ['id' => $submission->id]
        );
        $DB->set_field('local_assign_ai_queue', 'timetoprocess', time() - (30 * MINSECS), ['id' => $row->id]);

        $this->mock_ai_pipeline(json_encode([
            'reply' => 'Delayed feedback',
            'grade' => 8,
            'rubric' => null,
            'assessment_guide' => null,
        ]));

        (new \local_assign_ai\task\process_ai_queue())->execute();

        $row = $DB->get_record('local_assign_ai_queue', ['id' => $row->id], '*', MUST_EXIST);
        $this->assertEquals(1, $row->processed);

        $record = $DB->get_record('local_assign_ai_pending', ['userid' => $student->id], '*', MUST_EXIST);
        $this->assertSame(assign_submission::STATUS_APPROVED, $record->status);
        $this->assertEquals(8, $record->grade);
        $this->assertSame('Delayed feedback', $record->message);
    }

    /**
     * Moodle Workplace: the queue follows the tenant of the student, never the tenant owning the course.
     *
     * The rows of a student of tenant A, which disabled Assign AI, are deleted without being sent to the AI even in
     * a course of tenant B, which enabled it; they come first and outnumber the batch, yet the row of a student of
     * tenant B is still processed in the same run, even in a course of tenant A.
     *
     * @covers ::execute
     */
    public function test_rows_of_a_disabled_tenant_are_deleted_and_others_processed(): void {
        global $DB;

        if (!class_exists('\\tool_tenant\\tenancy')) {
            $this->markTestSkipped('Moodle Workplace (tool_tenant) is not installed.');
        }
        $this->resetAfterTest();

        $tenantgenerator = $this->getDataGenerator()->get_plugin_generator('tool_tenant');
        $tenants = [];
        foreach (['Queue tenant A', 'Queue tenant B'] as $name) {
            $category = $this->getDataGenerator()->create_category(['name' => $name . ' category']);
            $tenants[] = $tenantgenerator->create_tenant(['name' => $name, 'categoryid' => $category->id]);
        }
        [$tenanta, $tenantb] = $tenants;
        \aiprovider_datacurso\local\plugin_settings::set_enabled('local_assign_ai', false, (int) $tenanta->id);
        \aiprovider_datacurso\local\plugin_settings::set_enabled('local_assign_ai', true, (int) $tenantb->id);

        $coursea = $this->getDataGenerator()->create_course(['category' => $tenanta->categoryid]);
        $courseb = $this->getDataGenerator()->create_course(['category' => $tenantb->categoryid]);
        $studenta = $tenantgenerator->create_user(['tenantid' => (int) $tenanta->id]);
        $studentb = $tenantgenerator->create_user(['tenantid' => (int) $tenantb->id]);
        $this->getDataGenerator()->enrol_user($studenta->id, $courseb->id, 'student');
        $this->getDataGenerator()->enrol_user($studentb->id, $coursea->id, 'student');

        // The student of tenant B submits in the course of tenant A; AI is on without autograde, so the row only
        // creates a record for teacher review and never calls the AI service.
        $this->bump_assign_sequence(9010, $coursea->id);
        $assigna = $this->create_instance($coursea, ['assignsubmission_onlinetext_enabled' => 1]);
        $this->bump_assign_sequence(9020, $courseb->id);
        $assignb = $this->create_instance($courseb, ['assignsubmission_onlinetext_enabled' => 1]);
        foreach ([$assigna, $assignb] as $assign) {
            $assignid = (int) $assign->get_instance()->id;
            $DB->delete_records('local_assign_ai_config', ['assignmentid' => $assignid]);
            $DB->insert_record('local_assign_ai_config', (object) [
                'assignmentid' => $assignid,
                'enableai' => 1,
                'autograde' => 0,
                'usedelay' => 0,
                'timecreated' => time(),
                'timemodified' => time(),
            ]);
        }
        $DB->insert_record('assign_submission', (object) [
            'assignment' => $assigna->get_instance()->id,
            'userid' => $studentb->id,
            'timecreated' => time() - HOURSECS,
            'timemodified' => time() - HOURSECS,
            'status' => ASSIGN_SUBMISSION_STATUS_SUBMITTED,
            'groupid' => 0,
            'attemptnumber' => 0,
            'latest' => 1,
        ]);

        // More due rows of the disabled tenant than one batch, all older than the row of the enabled tenant.
        $disabledids = [];
        for ($i = 0; $i < 25; $i++) {
            $disabledids[] = $DB->insert_record('local_assign_ai_queue', (object) [
                'type' => 'submission',
                'payload' => json_encode(['userid' => $studenta->id, 'cmid' => $assignb->get_course_module()->id]),
                'timecreated' => time() - DAYSECS,
                'timetoprocess' => time() - HOURSECS - $i,
                'processed' => 0,
            ]);
        }
        $enabledid = $DB->insert_record('local_assign_ai_queue', (object) [
            'type' => 'submission',
            'payload' => json_encode(['userid' => $studentb->id, 'cmid' => $assigna->get_course_module()->id]),
            'timecreated' => time() - DAYSECS,
            'timetoprocess' => time() - MINSECS,
            'processed' => 0,
        ]);

        (new \local_assign_ai\task\process_ai_queue())->execute();

        // Every row of the student of the disabled tenant is gone and nothing was created for that student.
        [$insql, $params] = $DB->get_in_or_equal($disabledids);
        $this->assertSame(0, $DB->count_records_select('local_assign_ai_queue', "id {$insql}", $params));
        $this->assertSame(0, $DB->count_records('local_assign_ai_pending', ['userid' => $studenta->id]));

        // The row of the student of the enabled tenant was processed in the same run.
        $this->assertEquals(1, $DB->get_field('local_assign_ai_queue', 'processed', ['id' => $enabledid]));
        $record = $DB->get_record('local_assign_ai_pending', ['userid' => $studentb->id], '*', MUST_EXIST);
        $this->assertSame(assign_submission::STATUS_INITIAL, $record->status);
    }
}
