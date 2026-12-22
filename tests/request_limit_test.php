<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_assign_ai;

use local_assign_ai\local\request_limit;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Tests for the handling of the AI provider request limit (milestone 529).
 *
 * @package   local_assign_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \local_assign_ai\local\request_limit
 * @group     local_assign_ai
 */
final class request_limit_test extends \advanced_testcase {
    use \mod_assign_test_generator;

    /**
     * Skip the current test when the installed AI provider predates the request limit v2 (2026121800).
     *
     * The CI pipeline does not install declared dependencies, so without this guard the tests that build the
     * refusals of the provider die with "Class not found" instead of reporting that they could not run.
     *
     * @return void
     */
    private function require_request_limit(): void {
        if (!class_exists(\aiprovider_datacurso\local\request_limit_exceeded::class)) {
            $this->markTestSkipped('aiprovider_datacurso with the request limit v2 is not installed.');
        }
    }

    /** @var int Next filler assign id; assignment_config caches by assign id across tests. */
    private static int $nextassignid = 20100;

    /** @var int Requests that reached the faked client. */
    private int $requests = 0;

    /** @var int[] User the provider would charge, one per request. */
    private array $charged = [];

    /**
     * Replace the AI client with one that either answers or is refused by the request limit.
     *
     * @param bool $refuse Whether every request is refused by the limit.
     * @param \Throwable|null $failure Error to raise instead of answering, when given.
     * @return void
     */
    private function fake_ai_client(bool $refuse, ?\Throwable $failure = null): void {
        global $USER;

        if (!class_exists(\aiprovider_datacurso\httpclient\ai_services_api::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed; the AI pipeline cannot run.');
        }
        $this->requests = 0;
        $this->charged = [];
        $spy = $this->getMockBuilder(\aiprovider_datacurso\httpclient\ai_services_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['request'])
            ->getMock();
        $spy->method('request')->willReturnCallback(function () use ($refuse, $failure): array {
            global $USER;
            $this->requests++;
            // The provider charges the current user when the payload carries a pseudonym.
            $this->charged[] = (int) $USER->id;
            if ($refuse) {
                throw $failure ?? new \moodle_exception(
                    'error_ratelimit_exceeded',
                    'aiprovider_datacurso',
                    '',
                    '1 January 2030, 10:00'
                );
            }
            return ['reply' => 'ok', 'grade' => 5, 'redaction_applied' => true];
        });
        $factory = $this->createStub(\local_assign_ai\api\ai_client_factory::class);
        $factory->method('create')->willReturn($spy);
        \core\di::set(\local_assign_ai\api\ai_client_factory::class, $factory);
    }

    /**
     * Create an assignment with graded students that have a submitted text.
     *
     * @param int $students Number of students with a submission.
     * @param bool $autograde Whether autograde is on.
     * @param bool $withgrader Whether a grader is configured for the assignment.
     * @return array [assign, students, teacher]
     */
    private function create_scenario(int $students = 1, bool $autograde = false, bool $withgrader = true): array {
        global $DB;

        $course = $this->getDataGenerator()->create_course();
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
            'assignfeedback_comments_enabled' => 1,
        ]);
        $instanceid = (int) $assign->get_instance()->id;
        $DB->set_field('local_assign_ai_config', 'autograde', $autograde ? 1 : 0, ['assignmentid' => $instanceid]);
        $graderid = $withgrader ? (int) $teacher->id : null;
        $DB->set_field('local_assign_ai_config', 'graderid', $graderid, ['assignmentid' => $instanceid]);

        $list = [];
        for ($i = 0; $i < $students; $i++) {
            $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
            $this->add_submission($student, $assign, 'Essay ' . $i);
            $list[] = $student;
        }
        return [$assign, $list, $teacher];
    }

    /**
     * Create the manual review rows of the students, as the review page does.
     *
     * @param \assign $assign Assignment.
     * @param \stdClass[] $students Students.
     * @param string $status Status of the rows.
     * @return \stdClass[] Rows keyed by student id.
     */
    private function create_rows(\assign $assign, array $students, string $status): array {
        global $DB;

        $rows = [];
        foreach ($students as $student) {
            $submission = $assign->get_user_submission($student->id, false);
            $id = assign_submission::create_pending_submission((object) [
                'courseid' => $assign->get_course()->id,
                'assignmentid' => $assign->get_course_module()->id,
                'userid' => $student->id,
                'submissionid' => $submission->id,
                'attemptnumber' => $submission->attemptnumber,
                'submissionmodified' => $submission->timemodified,
                'title' => 'Essay',
                'message' => null,
                'grade' => null,
                'status' => $status,
            ]);
            $rows[$student->id] = $DB->get_record('local_assign_ai_pending', ['id' => $id], '*', MUST_EXIST);
        }
        return $rows;
    }

    /**
     * Queued tasks of a class that were put back because of the limit (not the ones the events queued).
     *
     * @param string $class Task class.
     * @return \core\task\adhoc_task[]
     */
    private function put_back_tasks(string $class): array {
        return array_values(array_filter(
            \core\task\manager::get_adhoc_tasks($class),
            fn($task) => request_limit::waits_of($task) > 0
        ));
    }

    /**
     * Messages sent by this plugin.
     *
     * @param \phpunit_message_sink $sink Sink.
     * @return \stdClass[]
     */
    private function own_messages(\phpunit_message_sink $sink): array {
        return array_values(array_filter($sink->get_messages(), fn($m) => $m->component === 'local_assign_ai'));
    }

    /**
     * A limit refusal is told apart from any other error.
     */
    public function test_is_refusal_only_for_the_provider_limit_error(): void {
        $this->assertTrue(request_limit::is_refusal(
            new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', 'x')
        ));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('notenoughtokens', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('error_ratelimit_exceeded', 'local_other')));
        $this->assertFalse(request_limit::is_refusal(new \RuntimeException('boom')));
        $this->assertNull(request_limit::refusal_reset_time(new \RuntimeException('boom'), 5));
    }

    /**
     * Without a reset time from the service, the plugin waits a fixed time; never zero.
     */
    public function test_reset_time_falls_back_when_the_service_gives_none(): void {
        $this->resetAfterTest();
        $e = new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', 'x');
        $user = $this->getDataGenerator()->create_user();
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($e, (int) $user->id, 1000));
    }

    /**
     * A row left in the old counter table by an earlier provider is never read: the services count now.
     */
    public function test_reset_time_ignores_the_old_counter_table(): void {
        $this->require_request_limit();
        global $DB;

        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $start = time() - 60;
        $DB->insert_record('aiprovider_datacurso_reqlimit', (object) [
            'userid' => $user->id,
            'service' => request_limit::SERVICE,
            'windowstart' => $start,
            'requests' => 1,
            'timemodified' => $start,
        ]);

        $e = new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', 'x');
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($e, (int) $user->id, 1000));
    }

    /**
     * The call is made as the charged user and the current user is restored afterwards.
     */
    public function test_run_as_switches_the_user_only_during_the_call(): void {
        $this->resetAfterTest();
        $admin = get_admin();
        $teacher = $this->getDataGenerator()->create_user();
        $this->setUser($admin);

        $seen = request_limit::run_as((int) $teacher->id, fn() => (int) $GLOBALS['USER']->id);
        $this->assertSame((int) $teacher->id, $seen);
        $this->assertSame((int) $admin->id, (int) $GLOBALS['USER']->id);

        // The user is restored when the call throws, and an unknown user keeps the current one.
        try {
            request_limit::run_as((int) $teacher->id, function () {
                throw new \RuntimeException('boom');
            });
        } catch (\RuntimeException $e) {
            $this->assertSame((int) $admin->id, (int) $GLOBALS['USER']->id);
        }
        $this->assertSame((int) $admin->id, request_limit::run_as(999999, fn() => (int) $GLOBALS['USER']->id));
    }

    /**
     * Autograde runs from cron as the administrator, but the configured grader is charged.
     */
    public function test_autograde_is_charged_to_the_grader_not_the_cron_user(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(false);

        [$assign, $students, $teacher] = $this->create_scenario(1, true);
        (new assign_submission((int) $students[0]->id, $assign))->process_submission_ai();

        $this->assertSame([(int) $teacher->id], $this->charged);
        $this->resetDebugging();
    }

    /**
     * A review asked by a teacher is charged to that teacher, and the payload keeps the pseudonym.
     */
    public function test_review_is_charged_to_the_teacher_who_asked(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(false);

        [$assign, $students] = $this->create_scenario(1);
        $other = $this->getDataGenerator()->create_user();
        $rows = $this->create_rows($assign, $students, assign_submission::STATUS_QUEUED);

        $proc = new assign_submission((int) $students[0]->id, $assign);
        $proc->set_reviewerid((int) $other->id);
        $proc->process_submission_ai_review((int) $rows[$students[0]->id]->id);

        $this->assertSame([(int) $other->id], $this->charged);
    }

    /**
     * With no reviewer and no configured grader the student is charged, and the transfer event has no actor.
     *
     * Characterises the fallback of the charged user (user id 0 for the configured grader): the request is made as
     * the student whose work it is, never as the cron administrator, and the event keeps the student as the related
     * user with the system (0) as actor.
     */
    public function test_without_reviewer_or_grader_the_student_is_charged_and_the_event_has_no_actor(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(false);

        [$assign, $students] = $this->create_scenario(1, true, false);
        $proc = new assign_submission((int) $students[0]->id, $assign);
        $sink = $this->redirectEvents();

        $proc->process_submission_ai();
        $events = array_values(array_filter(
            $sink->get_events(),
            static fn($event) => $event instanceof \local_assign_ai\event\submission_sent_to_ai
        ));
        $sink->close();

        $this->assertSame((int) $students[0]->id, $proc->get_charged_userid());
        $this->assertSame([(int) $students[0]->id], $this->charged);
        $this->assertCount(1, $events);
        $this->assertEquals(0, $events[0]->userid);
        $this->assertSame((int) $students[0]->id, (int) $events[0]->relateduserid);
        $this->resetDebugging();
    }

    /**
     * A refused autograde is not a failure: the row waits, one task is put back at the reset, one notice.
     */
    public function test_refused_autograde_waits_and_puts_the_task_back_at_the_reset(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true);
        $sink = $this->redirectMessages();

        [$assign, $students, $teacher] = $this->create_scenario(2, true);
        $cmid = (int) $assign->get_course_module()->id;
        foreach ($students as $student) {
            $task = new task\process_submission_ai();
            $task->set_custom_data(['userid' => $student->id, 'cmid' => $cmid]);
            $task->execute();
        }

        $this->assertSame(2, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_QUEUED]));
        $this->assertSame(0, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_FAILED]));
        $row = $DB->get_record('local_assign_ai_pending', ['userid' => $students[0]->id], '*', MUST_EXIST);
        // The row keeps the moment, not a text: each viewer reads it in the language and time zone of the viewer.
        $this->assertMatchesRegularExpression('/^limitwait:\d+$/', $row->errormessage);
        $this->assertSame(0, (int) $row->retries);

        $tasks = $this->put_back_tasks(task\process_submission_ai::class);
        $this->assertCount(2, $tasks);
        foreach ($tasks as $task) {
            $this->assertSame(1, request_limit::waits_of($task));
            $this->assertGreaterThan(time() + request_limit::FALLBACK_WAIT - 5, $task->get_next_run_time());
        }

        // The teacher is told once, not once per student.
        $messages = $this->own_messages($sink);
        $this->assertCount(1, $messages);
        $this->assertEquals($teacher->id, $messages[0]->useridto);
    }

    /**
     * After the waits are used up the refusal is reported as a normal failure.
     */
    public function test_refusal_becomes_a_failure_after_the_maximum_waits(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true);
        $this->redirectMessages();

        [$assign, $students] = $this->create_scenario(1, true);
        $proc = new assign_submission((int) $students[0]->id, $assign);
        $proc->set_limit_waits(request_limit::MAX_WAITS);
        $this->assertNull($proc->process_submission_ai());
        $this->resetDebugging();

        $this->assertSame(1, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_FAILED]));
    }

    /**
     * A refused single review keeps its row waiting and never burns the automatic retries.
     */
    public function test_refused_review_waits_and_is_not_retried_inside_the_window(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true);
        $this->redirectMessages();

        [$assign, $students, $teacher] = $this->create_scenario(1);
        $rows = $this->create_rows($assign, $students, assign_submission::STATUS_QUEUED);
        $row = $rows[$students[0]->id];

        $task = new task\process_review_submission();
        $task->set_custom_data([
            'cmid' => $assign->get_course_module()->id,
            'courseid' => $assign->get_course()->id,
            'userid' => $students[0]->id,
            'pendingid' => $row->id,
            'reviewerid' => $teacher->id,
        ]);
        $task->execute();
        (new task\retry_failed_submissions())->execute();

        $row = $DB->get_record('local_assign_ai_pending', ['id' => $row->id], '*', MUST_EXIST);
        $this->assertSame(assign_submission::STATUS_QUEUED, $row->status);
        $this->assertSame(0, (int) $row->retries);
        $this->assertSame(1, $this->requests);
        $this->assertCount(1, $this->put_back_tasks(task\process_review_submission::class));
    }

    /**
     * "Review all" stops at the first refusal: one request, the rest wait instead of failing.
     */
    public function test_review_all_stops_at_the_first_refusal_and_leaves_the_rest_waiting(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true);
        $sink = $this->redirectMessages();

        [$assign, $students, $teacher] = $this->create_scenario(4);
        $this->create_rows($assign, $students, assign_submission::STATUS_QUEUED);

        $task = new task\process_all_submissions();
        $task->set_custom_data([
            'cmid' => $assign->get_course_module()->id,
            'courseid' => $assign->get_course()->id,
            'reviewerid' => $teacher->id,
        ]);
        $task->execute();
        $this->expectOutputRegex('/request limit reached/');

        $this->assertSame(1, $this->requests);
        $this->assertSame(4, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_QUEUED]));
        $this->assertSame(0, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_FAILED]));
        foreach ($DB->get_records('local_assign_ai_pending') as $row) {
            $this->assertNotEmpty($row->errormessage);
        }
        $this->assertCount(1, $this->put_back_tasks(task\process_all_submissions::class));
        $this->assertCount(1, $this->own_messages($sink));
    }

    /**
     * The deferred queue keeps a refused item unprocessed, due at the reset, and asks the grader once.
     */
    public function test_deferred_queue_does_not_mark_a_refused_item_processed(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true);
        $this->redirectMessages();

        [$assign, $students] = $this->create_scenario(3, true);
        $cmid = (int) $assign->get_course_module()->id;
        foreach ($students as $student) {
            $DB->insert_record('local_assign_ai_queue', (object) [
                'type' => 'submission',
                'payload' => json_encode(['userid' => $student->id, 'cmid' => $cmid]),
                'timecreated' => time(),
                'timetoprocess' => time() - 10,
                'processed' => 0,
            ]);
        }

        (new task\process_ai_queue())->execute();

        // The grader reached the limit with the first item; the others are not even sent.
        $this->assertSame(1, $this->requests);
        $this->assertSame(3, $DB->count_records('local_assign_ai_queue', ['processed' => 0]));
        $this->assertSame(0, $DB->count_records_select('local_assign_ai_queue', 'timetoprocess < ?', [time() + 60]));
        foreach ($DB->get_records('local_assign_ai_queue') as $item) {
            $this->assertSame(1, (int) json_decode($item->payload)->limitwaits);
        }
    }

    /**
     * The moment the service gives is used, not the fixed wait.
     */
    public function test_reset_time_uses_the_moment_the_service_gave(): void {
        $this->require_request_limit();
        $e = new \aiprovider_datacurso\local\request_limit_exceeded(5000);
        $this->assertSame(5000, request_limit::refusal_reset_time($e, 3, 1000));
    }

    /**
     * A moment already past is not trusted: the fixed wait applies.
     */
    public function test_reset_time_in_the_past_falls_back_to_the_fixed_wait(): void {
        $this->require_request_limit();
        $e = new \aiprovider_datacurso\local\request_limit_exceeded(900);
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($e, 3, 1000));
    }

    /**
     * A request in progress is a refusal with a short wait, and is told apart from the limit.
     */
    public function test_request_in_progress_is_a_refusal_with_a_short_wait(): void {
        $this->require_request_limit();
        $inprogress = new \aiprovider_datacurso\local\request_in_progress(1500);
        $this->assertTrue(request_limit::is_refusal($inprogress));
        $this->assertTrue(request_limit::is_in_progress($inprogress));
        $this->assertFalse(request_limit::is_in_progress(new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', 'x')));
        $this->assertSame(1500, request_limit::refusal_reset_time($inprogress, 3, 1000));

        $stale = new \aiprovider_datacurso\local\request_in_progress(900);
        $this->assertSame(1000 + request_limit::IN_PROGRESS_WAIT, request_limit::refusal_reset_time($stale, 3, 1000));
    }

    /**
     * A request counter that could not decide is a refusal with a short wait; a license over its site limit and a
     * signature that was not accepted are not, because waiting does not fix them.
     */
    public function test_request_counter_unavailable_is_a_refusal_with_a_short_wait(): void {
        $this->require_request_limit();
        $unavailable = new \aiprovider_datacurso\local\request_limit_unavailable();
        $this->assertTrue(request_limit::is_refusal($unavailable));
        $this->assertFalse(request_limit::is_in_progress($unavailable));
        $this->assertSame(1000 + request_limit::UNAVAILABLE_WAIT, request_limit::refusal_reset_time($unavailable, 3, 1000));

        $bycode = new \moodle_exception('request_limit_unavailable', 'aiprovider_datacurso');
        $this->assertTrue(request_limit::is_refusal($bycode));

        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_site_limit_reached', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_signature_invalid', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 503)));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_limit_unavailable', 'moodle')));
    }

    /**
     * A request counter that could not decide waits, stays queued and does not alarm the grader.
     */
    public function test_request_counter_unavailable_waits_without_a_notice(): void {
        $this->require_request_limit();
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true, new \aiprovider_datacurso\local\request_limit_unavailable());
        $sink = $this->redirectMessages();

        [$assign, $students] = $this->create_scenario(1, true);
        $task = new task\process_submission_ai();
        $task->set_custom_data(['userid' => $students[0]->id, 'cmid' => (int) $assign->get_course_module()->id]);
        $task->execute();

        $this->assertSame(1, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_QUEUED]));
        $tasks = $this->put_back_tasks(task\process_submission_ai::class);
        $this->assertCount(1, $tasks);
        $this->assertLessThan(time() + request_limit::FALLBACK_WAIT, $tasks[0]->get_next_run_time());
        $this->assertCount(0, $this->own_messages($sink));
    }

    /**
     * A request in progress waits a short time, stays queued and does not alarm the grader.
     */
    public function test_request_in_progress_waits_shortly_without_a_notice(): void {
        $this->require_request_limit();
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(true, new \aiprovider_datacurso\local\request_in_progress(time() + 5));
        $sink = $this->redirectMessages();

        [$assign, $students] = $this->create_scenario(1, true);
        $task = new task\process_submission_ai();
        $task->set_custom_data(['userid' => $students[0]->id, 'cmid' => (int) $assign->get_course_module()->id]);
        $task->execute();

        $this->assertSame(1, $DB->count_records('local_assign_ai_pending', ['status' => assign_submission::STATUS_QUEUED]));
        $tasks = $this->put_back_tasks(task\process_submission_ai::class);
        $this->assertCount(1, $tasks);
        $this->assertLessThan(time() + request_limit::FALLBACK_WAIT, $tasks[0]->get_next_run_time());
        $this->assertCount(0, $this->own_messages($sink));
    }

    /**
     * A moment out of range (far future, past, zero, negative) is not trusted: the fixed wait applies.
     *
     * @dataProvider out_of_range_reset_times
     * @param int $resetat Moment the service gave.
     */
    public function test_reset_time_out_of_range_falls_back_to_the_fixed_wait(int $resetat): void {
        $this->require_request_limit();
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $limit = new \aiprovider_datacurso\local\request_limit_exceeded($resetat);
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($limit, (int) $user->id, 1000));

        $inprogress = new \aiprovider_datacurso\local\request_in_progress($resetat);
        $this->assertSame(1000 + request_limit::IN_PROGRESS_WAIT, request_limit::refusal_reset_time($inprogress, (int) $user->id, 1000));
    }

    /**
     * Moments the service could send that must not be used.
     *
     * @return array
     */
    public static function out_of_range_reset_times(): array {
        return [
            'far future' => [1000 + 400 * DAYSECS],
            'a day and a second ahead' => [1000 + DAYSECS + 1],
            'past' => [500],
            'zero' => [0],
            'negative' => [-5],
            'under the minimum' => [1000 + 29],
        ];
    }

    /**
     * The edges of the range are accepted.
     */
    public function test_reset_time_at_the_edges_of_the_range_is_used(): void {
        $this->require_request_limit();
        $this->assertSame(1030, request_limit::refusal_reset_time(
            new \aiprovider_datacurso\local\request_limit_exceeded(1030),
            3,
            1000
        ));
        $this->assertSame(1000 + DAYSECS, request_limit::refusal_reset_time(
            new \aiprovider_datacurso\local\request_limit_exceeded(1000 + DAYSECS),
            3,
            1000
        ));
    }

    /**
     * Make the process run like the cron of a Spanish site on a server in London: Spanish, London time, nobody logged in.
     *
     * @return void
     */
    private function simulate_cron_in_spanish(): void {
        global $CFG;
        $langdir = $CFG->dataroot . '/lang/es';
        if (!is_dir($langdir)) {
            mkdir($langdir, $CFG->directorypermissions, true);
        }
        file_put_contents(
            $langdir . '/langconfig.php',
            "<?php\n\$string['thislanguage'] = 'Espanol';\n\$string['thislanguageint'] = 'Spanish';\n"
            . "\$string['strftimedatetime'] = '%d de %B de %Y, %H:%M';\n"
        );
        get_string_manager()->reset_caches();
        $CFG->lang = 'es';
        $CFG->timezone = 'Europe/London';
        $this->setUser(0);
    }

    /**
     * A user who lives in Bogota and reads the given language.
     *
     * @param string $lang Language of the user.
     * @return \stdClass
     */
    private function create_bogota_user(string $lang): \stdClass {
        global $DB;
        $user = $this->getDataGenerator()->create_user(['timezone' => 'America/Bogota']);
        $DB->set_field('user', 'lang', $lang, ['id' => $user->id]);
        return \core_user::get_user($user->id);
    }

    /**
     * The wait notice is written for the teacher who receives it, whatever the language and time zone of the
     * background process that sends it.
     */
    public function test_wait_notice_uses_the_language_and_time_zone_of_the_teacher(): void {
        global $CFG;

        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $teacher = $this->create_bogota_user('en');
        $sink = $this->redirectMessages();

        $this->assertTrue(request_limit::notify_once((int) $teacher->id, 77, 'Essay', 1893495600));

        $messages = $this->own_messages($sink);
        $this->assertCount(1, $messages);
        $this->assertSame('AI review on hold: Essay', $messages[0]->subject);
        $this->assertStringContainsString('1 January', $messages[0]->fullmessage);
        $this->assertStringContainsString('6:00 AM', $messages[0]->fullmessage);
        $this->assertSame('es', $CFG->lang, 'The process language is restored after the notice.');
    }

    /**
     * The notice tells the moment as the AI Provider words it: relative to now and without the year.
     */
    public function test_wait_notice_tells_the_time_in_the_short_format_of_the_provider(): void {
        $this->require_request_limit();
        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $teacher = $this->create_bogota_user('en');
        $sink = $this->redirectMessages();

        request_limit::notify_once((int) $teacher->id, 79, 'Essay', 1893495600);
        $tomorrow = usergetdate(time() + DAYSECS, 'America/Bogota');
        $soon = make_timestamp($tomorrow['year'], $tomorrow['mon'], $tomorrow['mday'], 15, 30, 0, 'America/Bogota');
        request_limit::notify_once((int) $teacher->id, 80, 'Essay', $soon);

        $messages = $this->own_messages($sink);
        $this->assertCount(2, $messages);
        $this->assertStringContainsString(
            'sent again automatically on Tuesday 1 January at 6:00 AM.',
            $messages[0]->fullmessage
        );
        $this->assertStringNotContainsString('2030', $messages[0]->fullmessage);
        $this->assertStringContainsString('sent again automatically tomorrow at 3:30 PM.', $messages[1]->fullmessage);
    }

    /**
     * A teacher who reads Spanish keeps getting the wait notice in Spanish, in the time of the teacher.
     */
    public function test_wait_notice_of_a_spanish_teacher_is_in_spanish(): void {
        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $teacher = $this->create_bogota_user('es');
        $sink = $this->redirectMessages();

        request_limit::notify_once((int) $teacher->id, 78, 'Ensayo', 1893495600);

        $messages = $this->own_messages($sink);
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('Revisión con IA en espera', $messages[0]->subject);
        $this->assertStringContainsString('6:00', $messages[0]->fullmessage);
    }

    /**
     * The reason stored in a row is rendered when it is shown: in the language and time zone of the viewer.
     */
    public function test_stored_wait_reason_is_rendered_for_the_viewer(): void {
        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $stored = request_limit::wait_reason(1893495600);

        $this->setUser($this->create_bogota_user('en'));
        $english = request_limit::reason_text($stored);
        $this->assertStringContainsString('Waiting for the AI request limit', $english);
        $this->assertStringContainsString('1 January', $english);
        $this->assertStringContainsString('6:00 AM', $english);

        $this->setUser($this->create_bogota_user('es'));
        $spanish = request_limit::reason_text($stored);
        $this->assertStringContainsString('Esperando el límite de solicitudes de IA', $spanish);
        $this->assertStringContainsString('6:00', $spanish);
    }

    /**
     * A reason stored as text before this change, or any other error text, is shown as it is.
     */
    public function test_reason_text_keeps_rows_stored_as_text(): void {
        $legacy = 'Esperando el límite de solicitudes de IA. Se intentará de nuevo automáticamente después del 1 de enero.';
        $this->assertSame($legacy, request_limit::reason_text($legacy));
        $this->assertSame('', request_limit::reason_text(null));
        $this->assertSame('limitwait:abc', request_limit::reason_text('limitwait:abc'));
    }
}
