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

namespace local_assign_ai;

use local_assign_ai\api\ai_client_factory;
use local_assign_ai\api\client;
use local_assign_ai\local\request_limit;
use local_assign_ai\local\userid_pseudonymiser;
use local_assign_ai\task\send_error_digest;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');
require_once($CFG->libdir . '/tablelib.php');
require_once(__DIR__ . '/fixtures/fake_userid_pseudonymiser.php');

/**
 * Attachments the AI service could not read are shown to the teacher and never graded automatically.
 *
 * @package    local_assign_ai
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @group      local_assign_ai
 * @covers     \local_assign_ai\local\skipped_files
 * @covers     \local_assign_ai\assign_submission
 * @covers     \local_assign_ai\api\client
 */
final class skipped_files_test extends \advanced_testcase {
    use \mod_assign_test_generator;

    /** @var int Next assign id, so the assignment config static cache is never reused. */
    private static int $nextassignid = 7000;

    /**
     * Bind a deterministic fake pseudonymiser so no test depends on the AI provider secret.
     */
    protected function setUp(): void {
        parent::setUp();
        \core\di::set(userid_pseudonymiser::class, new fake_userid_pseudonymiser());
    }

    /**
     * Bind an AI client returning the given response.
     *
     * @param array $response Response of the service.
     */
    private function fake_ai_client(array $response): void {
        if (!class_exists(\aiprovider_datacurso\httpclient\ai_services_api::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed; the AI pipeline cannot run.');
        }
        $spy = $this->getMockBuilder(\aiprovider_datacurso\httpclient\ai_services_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['request'])
            ->getMock();
        // A current service confirms the redaction; null stands for an older one that says nothing.
        $response += ['redaction_applied' => true, 'redaction_count' => 0];
        $spy->method('request')->willReturn(array_filter($response, fn($value) => $value !== null));
        $factory = $this->createStub(ai_client_factory::class);
        $factory->method('create')->willReturn($spy);
        \core\di::set(ai_client_factory::class, $factory);
    }

    /**
     * Create a submitted attempt with two files and run the AI over it.
     *
     * @param bool $autograde Whether the grade is applied automatically.
     * @return array [assign, student, record]
     */
    private function review_two_files(bool $autograde): array {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $DB->import_record('assign', (object) [
            'id' => self::$nextassignid,
            'course' => $course->id,
            'name' => 'filler',
            'intro' => '',
            'introformat' => FORMAT_HTML,
        ]);
        $DB->get_manager()->reset_sequence('assign');
        self::$nextassignid += 10;
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignsubmission_file_enabled' => 1,
            'assignsubmission_file_maxfiles' => 5,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignfeedback_comments_enabled' => 1,
        ]);
        $config = ['assignmentid' => $assign->get_instance()->id];
        $DB->set_field('local_assign_ai_config', 'autograde', (int) $autograde, $config);
        $DB->set_field('local_assign_ai_config', 'graderid', $teacher->id, $config);
        $this->add_submission($student, $assign, 'My essay text');
        $submissionid = $assign->get_user_submission($student->id, false)->id;
        foreach (['essay.txt' => 'one', 'marks sheet.xlsx' => 'two'] as $filename => $content) {
            get_file_storage()->create_file_from_string([
                'contextid' => $assign->get_context()->id,
                'component' => 'assignsubmission_file',
                'filearea' => 'submission_files',
                'itemid' => $submissionid,
                'filepath' => '/',
                'filename' => $filename,
            ], $content);
        }

        $this->expectOutputRegex('/.*/s');
        $processor = new assign_submission((int) $student->id, $assign);
        $processor->process_submission_ai();
        if (!$autograde) {
            $id = $DB->get_field('local_assign_ai_pending', 'id', ['userid' => $student->id], MUST_EXIST);
            $processor->process_submission_ai_review((int) $id);
        }
        $this->resetDebugging();
        $record = $DB->get_record('local_assign_ai_pending', ['userid' => $student->id], '*', MUST_EXIST);
        return [$assign, $student, $record];
    }

    /**
     * The notice for the second file of the submission.
     *
     * @param string $name File name shown.
     * @return string
     */
    private function notice(string $name): string {
        return get_string('skippedfiles_notice', 'local_assign_ai', $name);
    }

    /**
     * Only names that were actually sent are accepted from the service.
     */
    public function test_skipped_files_are_limited_to_the_names_sent(): void {
        $files = [['filename' => 'a.txt'], ['filename' => 'b.xlsx']];
        $this->fake_ai_client(['reply' => 'ok', 'skipped_files' => ['attachment-2.xlsx', 'evil.txt', 7, ['x']]]);
        $listed = client::send_to_ai(['submission_files' => $files]);
        $this->fake_ai_client(['reply' => 'ok', 'skipped_files' => 'attachment-1.txt']);
        $scalar = client::send_to_ai(['submission_files' => $files]);

        $this->assertSame(['attachment-2.xlsx'], $listed['skipped_files']);
        $this->assertSame([], $scalar['skipped_files']);
        $this->assertFalse($listed['unread_attachments']);
        $this->assertTrue($scalar['unread_attachments']);
    }

    /**
     * A manual review keeps the notice, with the real file name, next to the pending result.
     */
    public function test_review_shows_the_skipped_file_to_the_teacher(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);

        [$assign, , $record] = $this->review_two_files(false);

        $this->assertSame(assign_submission::STATUS_PENDING, $record->status);
        $this->assertStringNotContainsString('marks', $record->errormessage);
        $this->assertSame($this->notice('marks sheet.xlsx'), request_limit::reason_text($record->errormessage, $record));
        $this->assertSame('ok', $record->message);

        $table = new \local_assign_ai\table\review_table('skippedtest', $assign);
        $html = $table->col_aistatus((object) ['aistatus' => $record->status, 'errormessage' => $record->errormessage,
            'assignmentid' => $record->assignmentid, 'submissionid' => $record->submissionid]);
        $this->assertStringContainsString(s($this->notice('marks sheet.xlsx')), $html);
    }

    /**
     * With automatic grading a skipped file leaves the result for the teacher and publishes nothing.
     */
    public function test_autograde_does_not_publish_when_a_file_was_skipped(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);

        [$assign, $student, $record] = $this->review_two_files(true);

        $this->assertSame(assign_submission::STATUS_PENDING, $record->status);
        $this->assertSame(5, (int) $record->grade);
        $this->assertSame($this->notice('marks sheet.xlsx'), request_limit::reason_text($record->errormessage, $record));
        $this->assertFalse($assign->get_user_grade($student->id, false));
    }

    /**
     * Without skipped files automatic grading still publishes and stores no notice.
     */
    public function test_autograde_publishes_when_nothing_was_skipped(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5]);

        [$assign, $student, $record] = $this->review_two_files(true);

        $this->assertSame(assign_submission::STATUS_APPROVED, $record->status);
        $this->assertNull($record->errormessage);
        $this->assertEquals(5, $assign->get_user_grade($student->id, false)->grade);
    }

    /**
     * A work that needs manual grading also names the files the AI could not read.
     */
    public function test_needs_review_names_the_skipped_file(): void {
        $this->fake_ai_client([
            'reply' => '',
            'needs_review' => true,
            'review_reason' => 'unreadable_file',
            'skipped_files' => ['attachment-2.xlsx'],
        ]);

        [, , $record] = $this->review_two_files(false);

        $this->assertSame(assign_submission::STATUS_FAILED, $record->status);
        $expected = get_string('error_unreadable_file', 'local_assign_ai') . ' ' . $this->notice('marks sheet.xlsx');
        $this->assertSame($expected, request_limit::reason_text($record->errormessage, $record));
        $this->assertSame('unreadable', send_error_digest::classify_kind($record));
    }

    /**
     * The details window and the progress poller receive the same notice as the review table.
     */
    public function test_details_and_progress_return_the_notice(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);
        [$assign, $student, $record] = $this->review_two_files(false);
        $cmid = (int) $assign->get_course_module()->id;
        $this->setAdminUser();

        $details = external\get_details::execute((int) $assign->get_course()->id, $cmid, (int) $student->id);
        $details = \core_external\external_api::clean_returnvalue(external\get_details::execute_returns(), $details);
        $progress = external\get_progress::execute([(int) $record->id]);
        $progress = \core_external\external_api::clean_returnvalue(external\get_progress::execute_returns(), $progress);

        $this->assertSame($this->notice('marks sheet.xlsx'), $details['notice']);
        $this->assertSame($this->notice('marks sheet.xlsx'), $progress[0]['notice']);
    }

    /**
     * The grader is told when an automatic grade is held because of a file that was not read.
     */
    public function test_held_autograde_notifies_the_grader(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);
        $sink = $this->redirectMessages();

        $this->review_two_files(true);

        $messages = array_values(array_filter(
            $sink->get_messages(),
            fn($message) => $message->component === 'local_assign_ai'
        ));
        $this->assertCount(1, $messages);
        $this->assertSame('gradingfailed', $messages[0]->eventtype);
        $this->assertStringStartsWith('AI grade waiting for your review', $messages[0]->subject);
        $this->assertStringContainsString($this->notice('marks sheet.xlsx'), $messages[0]->fullmessage);
    }

    /**
     * A report of skipped files that matches nothing sent still means something was not read.
     */
    public function test_unknown_skipped_names_hold_the_autograde_with_a_generic_notice(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['evil.txt']]);

        [$assign, $student, $record] = $this->review_two_files(true);

        $this->assertSame(assign_submission::STATUS_PENDING, $record->status);
        $this->assertSame(
            get_string('skippedfiles_generic', 'local_assign_ai'),
            request_limit::reason_text($record->errormessage, $record)
        );
        $this->assertFalse($assign->get_user_grade($student->id, false));
    }

    /**
     * A new save of the submission resets the row, so an old notice does not stay on it.
     */
    public function test_saving_the_submission_again_clears_the_notice(): void {
        global $DB;

        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);
        [$assign, $student, $record] = $this->review_two_files(false);

        (new assign_submission((int) $student->id, $assign))->process_submission_ai();

        $this->assertNull($DB->get_field('local_assign_ai_pending', 'errormessage', ['id' => $record->id]));
    }

    /**
     * When the file is no longer the one that was sent, its neutral name is shown instead.
     */
    public function test_replaced_file_is_shown_by_its_neutral_name(): void {
        global $DB;

        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);
        [, , $record] = $this->review_two_files(false);
        $DB->set_field('files', 'contenthash', sha1('other'), ['filename' => 'marks sheet.xlsx']);

        $this->assertSame($this->notice('attachment-2'), request_limit::reason_text($record->errormessage, $record));
    }

    /**
     * A service that does not confirm the redaction must not have its grade published.
     */
    public function test_old_service_holds_the_autograde_with_a_names_notice(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'redaction_applied' => null]);

        [$assign, $student, $record] = $this->review_two_files(true);

        $this->assertSame(assign_submission::STATUS_PENDING, $record->status);
        $this->assertFalse($assign->get_user_grade($student->id, false));
        $this->assertSame(
            get_string('namesnothidden_notice', 'local_assign_ai'),
            request_limit::reason_text($record->errormessage, $record)
        );
        $table = new \local_assign_ai\table\review_table('oldservice', $assign);
        $html = $table->col_aistatus((object) ['aistatus' => $record->status, 'errormessage' => $record->errormessage,
            'assignmentid' => $record->assignmentid, 'submissionid' => $record->submissionid]);
        $this->assertStringContainsString(s(get_string('namesnothidden_notice', 'local_assign_ai')), $html);
    }

    /**
     * The missing confirmation is logged once, without any personal data.
     */
    public function test_missing_redaction_confirmation_is_logged_without_personal_data(): void {
        $this->resetAfterTest();
        $this->fake_ai_client(['reply' => 'ok', 'redaction_applied' => false]);

        $result = client::send_to_ai(['submission_assign' => 'text', 'redaction_terms' => ['Zoraida']]);

        $this->assertTrue($result['names_not_hidden']);
        $messages = $this->getDebuggingMessages();
        $this->resetDebugging();
        $this->assertCount(1, $messages);
        $this->assertStringNotContainsString('Zoraida', $messages[0]->message);
    }

    /**
     * Unread files and names that were not hidden are told as two notices.
     */
    public function test_unread_file_and_names_not_hidden_are_both_told(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'redaction_applied' => null,
            'skipped_files' => ['attachment-2.xlsx']]);

        [, , $record] = $this->review_two_files(false);

        $this->assertSame(
            $this->notice('marks sheet.xlsx') . ' ' . get_string('namesnothidden_notice', 'local_assign_ai'),
            request_limit::reason_text($record->errormessage, $record)
        );
    }

    /**
     * Far more hidden matches than the length of the work explains holds the automatic grade.
     *
     * The work here counts as 3016 characters: 25 matches are accepted and 26 are not.
     *
     * @dataProvider redaction_count_provider
     * @param int $count Matches reported by the service.
     * @param bool $held Whether the grade is held.
     */
    public function test_high_redaction_count_holds_the_autograde(int $count, bool $held): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'redaction_count' => $count]);

        [$assign, $student, $record] = $this->review_two_files(true);

        $this->assertSame($held ? assign_submission::STATUS_PENDING : assign_submission::STATUS_APPROVED, $record->status);
        $this->assertSame(
            $held ? get_string('overredacted_notice', 'local_assign_ai') : '',
            request_limit::reason_text($record->errormessage, $record)
        );
        $this->assertSame($held, !$assign->get_user_grade($student->id, false));
    }

    /**
     * Counts around the threshold.
     *
     * @return array
     */
    public static function redaction_count_provider(): array {
        return ['at the allowance' => [25, false], 'above the allowance' => [26, true]];
    }

    /**
     * The stored value names no activity: a copy of the record resolves its own files.
     */
    public function test_notice_is_resolved_from_the_record(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.xlsx']]);
        [, , $record] = $this->review_two_files(false);
        $legacy = preg_replace('/^reviewnotice::f:/', 'skippedfiles:999999:888888::', $record->errormessage);
        $copy = (object) ['assignmentid' => $record->assignmentid, 'submissionid' => 0];

        $this->assertStringStartsWith('reviewnotice::f:2-', $record->errormessage);
        $this->assertSame($this->notice('marks sheet.xlsx'), request_limit::reason_text($legacy, $record));
        $this->assertSame($this->notice('attachment-2'), request_limit::reason_text($record->errormessage, $copy));
    }

    /**
     * The service may change the extension of a converted file, and every skipped file is named.
     */
    public function test_skipped_files_are_matched_by_their_number(): void {
        $this->fake_ai_client(['reply' => 'ok', 'grade' => 5, 'skipped_files' => ['attachment-2.pdf', 'attachment-1']]);

        [, , $record] = $this->review_two_files(false);

        $this->assertSame($this->notice('essay.txt, marks sheet.xlsx'), request_limit::reason_text($record->errormessage, $record));
    }
}
