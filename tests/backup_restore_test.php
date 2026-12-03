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
 * Tests for the course backup and restore of the plugin data.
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
require_once($CFG->dirroot . '/course/lib.php');

/**
 * Unit tests for the backup and restore of the plugin tables (MDL-INT-021).
 *
 * @covers \backup_local_assign_ai_plugin
 * @covers \restore_local_assign_ai_plugin
 * @group local_assign_ai
 */
final class backup_restore_test extends \advanced_testcase {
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
     * Load the backup and restore engine libraries.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
        parent::setUpBeforeClass();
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
     * Insert a pending AI record for the given student, as stored by the plugin pipeline.
     *
     * @param \assign $assign The assignment instance.
     * @param \stdClass $student The student the AI feedback belongs to.
     * @param array $overrides Column overrides (grade, message, submissionid, ...).
     * @return \stdClass The inserted record.
     */
    private function create_pending_record(\assign $assign, \stdClass $student, array $overrides = []): \stdClass {
        global $DB;

        $now = time();
        $record = (object) array_merge([
            'courseid' => $assign->get_course()->id,
            'assignmentid' => $assign->get_course_module()->id,
            'title' => $assign->get_instance()->name,
            'userid' => $student->id,
            'submissionid' => null,
            'attemptnumber' => 0,
            'submissionmodified' => $now,
            'edited' => 0,
            'message' => 'AI feedback message',
            'grade' => null,
            'rubric_response' => null,
            'assessment_guide_response' => null,
            'status' => 'pending',
            'approval_token' => md5('local_assign_ai_test_' . $student->id . '_' . $now),
            'usermodified' => null,
            'timecreated' => $now,
            'timemodified' => $now,
        ], $overrides);
        $record->id = $DB->insert_record('local_assign_ai_pending', $record);

        return $record;
    }

    /**
     * Back a course up and restore it into a brand new course.
     *
     * @param \stdClass $course The course to back up.
     * @param bool $userdata Whether user data is included in the backup and the restore.
     * @param int[] $excludedcmids Course module ids of the backup left out of the restore.
     * @param int|null $categoryid Category of the restored course (defaults to the source category).
     * @return int The id of the newly restored course.
     */
    private function backup_and_restore(
        \stdClass $course,
        bool $userdata,
        array $excludedcmids = [],
        ?int $categoryid = null
    ): int {
        return $this->restore_into_new_course(
            $this->backup_course($course, $userdata),
            $course,
            $userdata,
            $excludedcmids,
            $categoryid
        );
    }

    /**
     * Restore a backup into a brand new course.
     *
     * @param string $backupid The backup id returned by backup_course().
     * @param \stdClass $course The backed up course, used to name the new course.
     * @param bool $userdata Whether user data is restored.
     * @param int[] $excludedcmids Course module ids of the backup left out of the restore.
     * @param int|null $categoryid Category of the restored course (defaults to the source category).
     * @return int The id of the newly restored course.
     */
    private function restore_into_new_course(
        string $backupid,
        \stdClass $course,
        bool $userdata,
        array $excludedcmids = [],
        ?int $categoryid = null
    ): int {
        global $USER;

        $newcourseid = \restore_dbops::create_new_course(
            $course->fullname,
            $course->shortname . '_r',
            $categoryid ?? $course->category
        );
        $rc = new \restore_controller(
            $backupid,
            $newcourseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        $rc->get_plan()->get_setting('users')->set_status(\backup_setting::NOT_LOCKED);
        $rc->get_plan()->get_setting('users')->set_value($userdata);
        foreach ($excludedcmids as $cmid) {
            $rc->get_plan()->get_setting('assign_' . $cmid . '_included')->set_value(false);
        }

        $this->assertTrue($rc->execute_precheck());

        // Swallow any output echoed by third-party restore plugins installed on the site.
        ob_start();
        try {
            $rc->execute_plan();
        } finally {
            ob_end_clean();
        }
        $rc->destroy();

        return $newcourseid;
    }

    /**
     * Back a course up into the temporary backup directory.
     *
     * @param \stdClass $course The course to back up.
     * @param bool $userdata Whether user data is included in the backup.
     * @return string The backup id, which names the backup directory.
     */
    private function backup_course(\stdClass $course, bool $userdata): string {
        global $CFG, $USER;

        // Turn off file logging, otherwise it can't delete the file (Windows).
        $CFG->backup_file_logger_level = \backup::LOG_NONE;

        // MODE_IMPORT keeps the backup as a directory, no zipping needed.
        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id
        );
        $bc->get_plan()->get_setting('users')->set_status(\backup_setting::NOT_LOCKED);
        $bc->get_plan()->get_setting('users')->set_value($userdata);
        $backupid = $bc->get_backupid();
        $bc->execute_plan();
        $bc->destroy();

        return $backupid;
    }

    /**
     * Read the course.xml file of a backup, where course-level plugin data is written.
     *
     * @param string $backupid The backup id returned by backup_course().
     * @return string The file contents.
     */
    private function read_course_xml(string $backupid): string {
        global $CFG;

        return file_get_contents($CFG->tempdir . '/backup/' . $backupid . '/course/course.xml');
    }

    /**
     * Copy a course with the course copy feature and run the copy task.
     *
     * @param \stdClass $course The course to copy.
     * @param bool $userdata Whether the copy keeps user data.
     * @param bool $keepstudents Whether the copy keeps the student enrolments.
     * @return int The id of the course copy.
     */
    private function copy_course(\stdClass $course, bool $userdata, bool $keepstudents = true): int {
        global $DB;

        $studentroleid = (int) $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        $formdata = (object) [
            'courseid' => $course->id,
            'fullname' => 'Course copy',
            'shortname' => $course->shortname . '_copy',
            'category' => $course->category,
            'visible' => 1,
            'startdate' => $course->startdate,
            'enddate' => 0,
            'idnumber' => '',
            'userdata' => $userdata ? 1 : 0,
            'role_' . $studentroleid => $keepstudents ? $studentroleid : 0,
        ];
        \copy_helper::create_copy(\copy_helper::process_formdata($formdata));

        ob_start();
        try {
            $this->runAdhocTasks(\core\task\asynchronous_copy_task::class);
        } finally {
            ob_end_clean();
        }

        return (int) $DB->get_field('course', 'id', ['shortname' => $formdata->shortname], MUST_EXIST);
    }

    /**
     * Create a course with an enrolled student, a teacher, and a submitted attempt with an AI review.
     *
     * @param int $assignid Id the assignment instance is created with (see bump_assign_sequence()).
     * @return array [course, student, teacher, assign, pending record]
     */
    private function create_course_with_ai_review(int $assignid): array {
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->bump_assign_sequence($assignid, $course->id);
        $assign = $this->create_instance($course, [
            'name' => 'Essay',
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);
        $this->add_submission($student, $assign, 'My essay text');
        $submission = $assign->get_user_submission($student->id, false);
        $this->setAdminUser();

        $record = $this->create_pending_record($assign, $student, [
            'submissionid' => (int) $submission->id,
            'message' => 'Private AI feedback for the student',
            'grade' => 7,
            'usermodified' => $teacher->id,
        ]);

        return [$course, $student, $teacher, $assign, $record];
    }

    /**
     * Return the single assign course module of the given course.
     *
     * @param int $courseid The course id.
     * @return \cm_info The assign course module.
     */
    private function get_single_assign_cm(int $courseid): \cm_info {
        $cms = get_fast_modinfo($courseid)->get_instances_of('assign');
        $this->assertCount(1, $cms);

        return reset($cms);
    }

    /**
     * MDL-INT-021: A course backup restored into a new course recreates the AI configuration for
     * the restored assignment and the AI feedback records pointing at the new course and course
     * module, preserving attempt number, status and message while regenerating the approval token.
     */
    public function test_course_restore_recreates_config_and_pending_records(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->bump_assign_sequence(5010, $course->id);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);
        $DB->set_field(
            'local_assign_ai_config',
            'autograde',
            1,
            ['assignmentid' => $assign->get_instance()->id]
        );
        $DB->set_field(
            'local_assign_ai_config',
            'prompt',
            'Custom grading prompt',
            ['assignmentid' => $assign->get_instance()->id]
        );

        // A submitted attempt whose id the restored record must be remapped to.
        $this->add_submission($student, $assign, 'My essay text');
        $submission = $assign->get_user_submission($student->id, false);

        // The submission helper leaves the student logged in; the backup runs as admin.
        $this->setAdminUser();

        $original = $this->create_pending_record($assign, $student, [
            'submissionid' => (int) $submission->id,
            'attemptnumber' => 0,
            'message' => 'Original AI feedback',
            'grade' => 7,
            'status' => assign_submission::STATUS_PENDING,
        ]);

        // User data must travel with the backup so the submission attempt can be remapped.
        $newcourseid = $this->backup_and_restore($course, true);
        $newcm = $this->get_single_assign_cm($newcourseid);

        // The AI configuration is recreated for the restored assignment instance.
        $newconfig = $DB->get_record(
            'local_assign_ai_config',
            ['assignmentid' => $newcm->instance],
            '*',
            MUST_EXIST
        );
        $this->assertEquals(1, $newconfig->autograde);
        $this->assertSame('Custom grading prompt', $newconfig->prompt);

        // The AI feedback record is recreated pointing at the new course and course module.
        $restored = $DB->get_record('local_assign_ai_pending', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $this->assertEquals($newcm->id, $restored->assignmentid);
        $this->assertEquals($student->id, $restored->userid);
        $this->assertEquals($original->attemptnumber, $restored->attemptnumber);
        $this->assertSame($original->status, $restored->status);
        $this->assertSame($original->message, $restored->message);
        $this->assertEquals($original->grade, $restored->grade);

        // The submission attempt id is remapped to the restored attempt row.
        $newsubmissionid = $DB->get_field(
            'assign_submission',
            'id',
            ['assignment' => $newcm->instance, 'userid' => $student->id],
            MUST_EXIST
        );
        $this->assertEquals($newsubmissionid, $restored->submissionid);

        // The approval token is regenerated so it never collides with the original one.
        $this->assertNotSame($original->approval_token, $restored->approval_token);

        // The original record is left untouched.
        $untouched = $DB->get_record('local_assign_ai_pending', ['id' => $original->id], '*', MUST_EXIST);
        $this->assertSame($original->approval_token, $untouched->approval_token);
    }

    /**
     * MDL-INT-021: Duplicating the assignment within the same course preserves the configured
     * grader, who is still a valid participant of the course.
     */
    public function test_same_course_duplication_preserves_grader(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->bump_assign_sequence(5030, $course->id);
        $assign = $this->create_instance($course, ['assignsubmission_onlinetext_enabled' => 1]);
        $DB->set_field(
            'local_assign_ai_config',
            'autograde',
            1,
            ['assignmentid' => $assign->get_instance()->id]
        );
        $DB->set_field(
            'local_assign_ai_config',
            'graderid',
            $teacher->id,
            ['assignmentid' => $assign->get_instance()->id]
        );

        $cm = get_fast_modinfo($course)->get_cm($assign->get_course_module()->id);
        // Moodle 5.2 deprecates duplicate_module() (MDL-86858); Moodle 4.5 has no cmactions::duplicate().
        if (method_exists(\core_courseformat\local\cmactions::class, 'duplicate')) {
            $newcm = \core_courseformat\formatactions::cm($course)->duplicate($cm->id);
        } else {
            $newcm = duplicate_module($course, $cm);
        }

        $newconfig = $DB->get_record(
            'local_assign_ai_config',
            ['assignmentid' => $newcm->instance],
            '*',
            MUST_EXIST
        );
        $this->assertEquals(1, $newconfig->autograde);
        $this->assertEquals($teacher->id, $newconfig->graderid);
    }

    /**
     * MDL-INT-021: Restoring the assignment into a DIFFERENT course clears the configured grader
     * (participants are not part of the copy), while the rest of the configuration is kept.
     */
    public function test_cross_course_restore_clears_grader(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->bump_assign_sequence(5050, $course->id);
        $assign = $this->create_instance($course, ['assignsubmission_onlinetext_enabled' => 1]);
        $DB->set_field(
            'local_assign_ai_config',
            'autograde',
            1,
            ['assignmentid' => $assign->get_instance()->id]
        );
        $DB->set_field(
            'local_assign_ai_config',
            'graderid',
            $teacher->id,
            ['assignmentid' => $assign->get_instance()->id]
        );

        $newcourseid = $this->backup_and_restore($course, false);
        $newcm = $this->get_single_assign_cm($newcourseid);

        $newconfig = $DB->get_record(
            'local_assign_ai_config',
            ['assignmentid' => $newcm->instance],
            '*',
            MUST_EXIST
        );
        $this->assertEquals(1, $newconfig->autograde);
        $this->assertNull($newconfig->graderid);
    }

    /**
     * Restoring into a course that belongs to a different Workplace tenant behaves like any other
     * cross-course restore: the grader is cleared, the rest of the configuration is kept, and the
     * restored assignment resolves the settings of the destination tenant.
     */
    public function test_cross_tenant_restore_clears_grader_and_uses_destination_tenant(): void {
        global $DB;

        if (!class_exists('\tool_tenant\tenancy')) {
            $this->markTestSkipped('Moodle Workplace (tool_tenant) is not installed.');
        }

        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator()->get_plugin_generator('tool_tenant');
        $sourcecategory = $this->getDataGenerator()->create_category();
        $destinationcategory = $this->getDataGenerator()->create_category();
        $source = $generator->create_tenant(['name' => 'Source tenant', 'categoryid' => $sourcecategory->id]);
        $destination = $generator->create_tenant(['name' => 'Destination tenant', 'categoryid' => $destinationcategory->id]);
        \local_assign_ai\local\tenant_config::set('defaultprompt', (int) $destination->id, 'Destination prompt');

        $course = $this->getDataGenerator()->create_course(['category' => $source->categoryid]);
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->bump_assign_sequence(5060, $course->id);
        $assign = $this->create_instance($course, ['assignsubmission_onlinetext_enabled' => 1]);
        $DB->set_field('local_assign_ai_config', 'autograde', 1, ['assignmentid' => $assign->get_instance()->id]);
        $DB->set_field('local_assign_ai_config', 'graderid', $teacher->id, ['assignmentid' => $assign->get_instance()->id]);

        $newcourseid = $this->backup_and_restore($course, false, [], (int) $destination->categoryid);
        $newcm = $this->get_single_assign_cm($newcourseid);

        $newconfig = $DB->get_record('local_assign_ai_config', ['assignmentid' => $newcm->instance], '*', MUST_EXIST);
        $this->assertEquals(1, $newconfig->autograde);
        $this->assertNull($newconfig->graderid);
        $this->assertSame(
            (int) $destination->id,
            \local_assign_ai\local\tenant_context::get_tenant_id_for_assignment((int) $newcm->instance)
        );
    }

    /**
     * MDL-INT-021: The assessment guide response stored with an AI record should survive a
     * course backup and restore like the rubric response does.
     */
    public function test_assessment_guide_response_survives_restore(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->bump_assign_sequence(5070, $course->id);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
        ]);

        // A JSON payload that mimics a real assessment guide AI response.
        $guideresponse = json_encode([
            'criteria' => [
                ['name' => 'Coherencia', 'score' => 8, 'feedback' => 'Buen argumento'],
                ['name' => 'Ortografía', 'score' => 9, 'feedback' => 'Sin errores'],
            ],
        ]);

        $original = $this->create_pending_record($assign, $student, [
            'message' => 'Guide AI feedback',
            'grade' => 8,
            'status' => assign_submission::STATUS_PENDING,
            'assessment_guide_response' => $guideresponse,
        ]);

        $newcourseid = $this->backup_and_restore($course, true);
        $newcm = $this->get_single_assign_cm($newcourseid);

        // The assessment guide response must survive the backup/restore cycle intact.
        $restored = $DB->get_record('local_assign_ai_pending', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $this->assertEquals($newcm->id, $restored->assignmentid);
        $this->assertSame($original->assessment_guide_response, $restored->assessment_guide_response);
    }

    /**
     * AI reviews are user data: a backup without user data must not carry them, while a backup
     * with user data still does.
     */
    public function test_backup_without_user_data_leaves_out_ai_reviews(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        [$course] = $this->create_course_with_ai_review(8090);

        $withoutusers = $this->read_course_xml($this->backup_course($course, false));
        $withusers = $this->read_course_xml($this->backup_course($course, true));

        $this->assertStringNotContainsString('<assign_ai_pending ', $withoutusers);
        $this->assertStringNotContainsString('Private AI feedback for the student', $withoutusers);
        $this->assertStringContainsString('<assign_ai_pending ', $withusers);
        $this->assertStringContainsString('Private AI feedback for the student', $withusers);
    }

    /**
     * Restoring a backup that carries AI reviews without restoring user data must not create AI
     * reviews for students who are not part of the restored course; the AI configuration of the
     * assignment is still restored.
     */
    public function test_restore_without_user_data_skips_ai_reviews(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, , , $assign, $record] = $this->create_course_with_ai_review(8110);
        $DB->set_field('local_assign_ai_config', 'autograde', 1, ['assignmentid' => $assign->get_instance()->id]);

        // The backup carries user data (so it carries the AI review); the restore leaves it out.
        $backupid = $this->backup_course($course, true);
        $newcourseid = $this->restore_into_new_course($backupid, $course, false);
        $newcm = $this->get_single_assign_cm($newcourseid);

        $this->assertFalse($DB->record_exists('local_assign_ai_pending', ['courseid' => $newcourseid]));
        $this->assertFalse($DB->record_exists('local_assign_ai_pending', ['assignmentid' => $newcm->id]));
        $this->assertEquals(1, $DB->get_field(
            'local_assign_ai_config',
            'autograde',
            ['assignmentid' => $newcm->instance],
            MUST_EXIST
        ));

        // The source course keeps its AI review untouched.
        $this->assertEquals(1, $DB->count_records('local_assign_ai_pending'));
        $source = $DB->get_record('local_assign_ai_pending', ['id' => $record->id], '*', MUST_EXIST);
        $this->assertSame($record->approval_token, $source->approval_token);
    }

    /**
     * A course copy without user data must not list the source course students on the AI review
     * of the copy.
     */
    public function test_course_copy_without_user_data_has_no_ai_reviews(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student] = $this->create_course_with_ai_review(8130);

        $copyid = $this->copy_course($course, false, false);

        $this->assertFalse(is_enrolled(\context_course::instance($copyid), $student->id));
        $this->assertFalse($DB->record_exists('local_assign_ai_pending', ['courseid' => $copyid]));
        $this->assertEquals(1, $DB->count_records('local_assign_ai_pending'));
    }

    /**
     * A course copy that keeps the student role but not the user data enrols the students in the
     * copy (core adds the enrolments at the end), yet copies no submission: no AI review may be
     * copied either, since it would belong to an attempt that does not exist in the copy.
     */
    public function test_course_copy_keeping_students_without_user_data_has_no_ai_reviews(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student] = $this->create_course_with_ai_review(8140);

        $copyid = $this->copy_course($course, false, true);
        $copycm = $this->get_single_assign_cm($copyid);

        $this->assertTrue(is_enrolled(\context_course::instance($copyid), $student->id));
        $this->assertFalse($DB->record_exists('assign_submission', ['assignment' => $copycm->instance]));
        $this->assertFalse($DB->record_exists('local_assign_ai_pending', ['courseid' => $copyid]));
        $this->assertFalse($DB->record_exists('local_assign_ai_pending', ['assignmentid' => $copycm->id]));
        $this->assertEquals(1, $DB->count_records('local_assign_ai_pending'));
    }

    /**
     * A course copy that keeps user data keeps the AI reviews of the copied students, pointing at
     * the copied activity and the copied submission attempt.
     */
    public function test_course_copy_with_user_data_keeps_ai_reviews(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student, $teacher, , $record] = $this->create_course_with_ai_review(8150);

        $copyid = $this->copy_course($course, true);
        $copycm = $this->get_single_assign_cm($copyid);

        $this->assertTrue(is_enrolled(\context_course::instance($copyid), $student->id));
        $copied = $DB->get_record('local_assign_ai_pending', ['courseid' => $copyid], '*', MUST_EXIST);
        $this->assertEquals($copycm->id, $copied->assignmentid);
        $this->assertEquals($student->id, $copied->userid);
        $this->assertEquals($teacher->id, $copied->usermodified);
        $this->assertSame($record->message, $copied->message);
        $this->assertEquals($DB->get_field(
            'assign_submission',
            'id',
            ['assignment' => $copycm->instance, 'userid' => $student->id],
            MUST_EXIST
        ), $copied->submissionid);
        $this->assertNotSame($record->approval_token, $copied->approval_token);
    }

    /**
     * Two assignments with the same name keep each AI review on its own restored activity.
     */
    public function test_restore_maps_reviews_of_same_named_assignments_to_their_own_activity(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student, , $first, $firstrecord] = $this->create_course_with_ai_review(8170);
        $DB->set_field('course_modules', 'idnumber', 'first', ['id' => $first->get_course_module()->id]);
        $second = $this->create_instance($course, ['name' => 'Essay', 'assignsubmission_onlinetext_enabled' => 1]);
        $DB->set_field('course_modules', 'idnumber', 'second', ['id' => $second->get_course_module()->id]);
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $secondrecord = $this->create_pending_record($second, $other);
        rebuild_course_cache($course->id, true);

        $newcourseid = $this->backup_and_restore($course, true);

        $newcms = $DB->get_records_menu('course_modules', ['course' => $newcourseid], '', 'idnumber, id');
        $restored = $DB->get_records_menu('local_assign_ai_pending', ['courseid' => $newcourseid], '', 'userid, assignmentid');
        $this->assertCount(2, $restored);
        $this->assertEquals($newcms['first'], $restored[$student->id]);
        $this->assertEquals($newcms['second'], $restored[$other->id]);
        $this->assertNotEquals($firstrecord->assignmentid, $restored[$student->id]);
        $this->assertNotEquals($secondrecord->assignmentid, $restored[$other->id]);
    }

    /**
     * Restoring only some activities skips the AI reviews of the activities left out, instead of
     * pointing them at the activity of the source course.
     */
    public function test_restore_skips_reviews_of_activities_left_out(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student, , $kept] = $this->create_course_with_ai_review(8190);
        $leftout = $this->create_instance($course, ['name' => 'Left out', 'assignsubmission_onlinetext_enabled' => 1]);
        $this->create_pending_record($leftout, $student);

        $newcourseid = $this->backup_and_restore($course, true, [$leftout->get_course_module()->id]);
        $newcm = $this->get_single_assign_cm($newcourseid);

        $restored = $DB->get_records('local_assign_ai_pending', ['courseid' => $newcourseid]);
        $this->assertCount(1, $restored);
        $this->assertEquals($newcm->id, reset($restored)->assignmentid);
        $this->assertFalse($DB->record_exists_select(
            'local_assign_ai_pending',
            'courseid = :courseid AND assignmentid IN (:kept, :leftout)',
            [
                'courseid' => $newcourseid,
                'kept' => $kept->get_course_module()->id,
                'leftout' => $leftout->get_course_module()->id,
            ]
        ));
    }

    /**
     * A course copy that keeps user data but not the student enrolments keeps an AI review only
     * together with the submission it reviews, as mod_assign does: there is never an AI review
     * without its submission in the copy.
     */
    public function test_course_copy_without_students_keeps_reviews_only_with_their_submission(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $student] = $this->create_course_with_ai_review(8210);

        $copyid = $this->copy_course($course, true, false);
        $copycm = $this->get_single_assign_cm($copyid);

        $this->assertFalse(is_enrolled(\context_course::instance($copyid), $student->id));
        $submissions = $DB->get_records('assign_submission', ['assignment' => $copycm->instance, 'userid' => $student->id]);
        $reviews = $DB->get_records('local_assign_ai_pending', ['courseid' => $copyid, 'userid' => $student->id]);
        $this->assertCount(count($submissions), $reviews);
        foreach ($reviews as $review) {
            $this->assertArrayHasKey($review->submissionid, $submissions);
            $this->assertEquals($copycm->id, $review->assignmentid);
        }
    }
}
