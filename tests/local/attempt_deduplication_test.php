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

namespace local_assign_ai\local;

use local_assign_ai\assign_submission;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * One active AI record per submission attempt.
 *
 * @package     local_assign_ai
 * @category    test
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversDefaultClass \local_assign_ai\local\attempt_deduplicator
 */
final class attempt_deduplication_test extends \advanced_testcase {
    use \mod_assign_test_generator;

    /**
     * Create an assignment with file and online text submissions and a student.
     *
     * @return array [course, assign, student]
     */
    private function create_scenario(): array {
        global $DB;

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignsubmission_file_enabled' => 1,
            'assignsubmission_file_maxfiles' => 1,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignfeedback_comments_enabled' => 1,
        ]);
        $DB->set_field('local_assign_ai_config', 'autograde', 0, ['assignmentid' => $assign->get_instance()->id]);
        return [$course, $assign, $student];
    }

    /**
     * Insert an AI record for an attempt with the given status.
     *
     * @param \assign $assign Assignment.
     * @param int $userid Student id.
     * @param int|null $submissionid Submission id of the attempt.
     * @param string $status Record status.
     * @return int Record id.
     */
    private function add_record(\assign $assign, int $userid, ?int $submissionid, string $status): int {
        global $DB;
        return (int) $DB->insert_record('local_assign_ai_pending', (object) [
            'courseid' => $assign->get_course()->id,
            'assignmentid' => $assign->get_course_module()->id,
            'userid' => $userid,
            'submissionid' => $submissionid,
            'attemptnumber' => 0,
            'submissionmodified' => time(),
            'title' => 'Assignment',
            'status' => $status,
            'approval_token' => random_string(32),
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Status of a record.
     *
     * @param int $id Record id.
     * @return string
     */
    private function record_status(int $id): string {
        global $DB;
        return (string) $DB->get_field('local_assign_ai_pending', 'status', ['id' => $id], MUST_EXIST);
    }

    /**
     * One save with a file and online text fires one event per plugin but queues a single AI task.
     *
     * @covers \local_assign_ai\observer\submission::submission_created
     */
    public function test_one_save_with_several_plugins_queues_one_task(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }

        [, $assign, $student] = $this->create_scenario();

        $this->setUser($student);
        $draftid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($student->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftid,
            'filepath' => '/',
            'filename' => 'work.pdf',
        ], '%PDF-1.4 test');
        $data = (object) [
            'onlinetext_editor' => ['itemid' => file_get_unused_draft_itemid(), 'text' => 'My answer', 'format' => FORMAT_HTML],
            'files_filemanager' => $draftid,
        ];
        $notices = [];
        $this->assertTrue($assign->save_submission($data, $notices));

        $this->assertSame(1, $DB->count_records('task_adhoc', ['classname' => '\local_assign_ai\task\process_submission_ai']));
    }

    /**
     * Upserting the same attempt twice keeps one record, so the attempt lock is released after each call.
     *
     * @covers \local_assign_ai\assign_submission::upsert_attempt_record
     */
    public function test_upsert_twice_keeps_one_record(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        [$course, $assign, $student] = $this->create_scenario();
        $this->add_submission($student, $assign, 'My answer');
        $submission = $assign->get_user_submission($student->id, false);

        $record = (object) [
            'courseid' => $course->id,
            'assignmentid' => $assign->get_course_module()->id,
            'userid' => $student->id,
            'submissionid' => $submission->id,
            'attemptnumber' => 0,
            'submissionmodified' => $submission->timemodified,
            'title' => 'Assignment',
            'status' => assign_submission::STATUS_INITIAL,
        ];
        $first = assign_submission::upsert_attempt_record(clone $record);
        $second = assign_submission::upsert_attempt_record(clone $record);

        $this->assertSame($first, $second);
        $this->assertSame(1, $DB->count_records('local_assign_ai_pending', ['userid' => $student->id]));
    }

    /**
     * The most advanced active record of each attempt is kept; duplicates become superseded.
     *
     * @covers ::supersede_duplicates
     */
    public function test_supersede_duplicates_keeps_most_advanced_record(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        [, $assign] = $this->create_scenario();
        $users = [];
        for ($i = 0; $i < 6; $i++) {
            $users[] = (int) $this->getDataGenerator()->create_user()->id;
        }

        // Reviewed duplicate: the pending proposal is kept, the leftover initial record goes away.
        $pending = $this->add_record($assign, $users[0], 100, assign_submission::STATUS_PENDING);
        $initial = $this->add_record($assign, $users[0], 100, assign_submission::STATUS_INITIAL);
        // A review in progress wins over an initial record created after it.
        $processing = $this->add_record($assign, $users[1], 101, assign_submission::STATUS_PROCESSING);
        $laterinitial = $this->add_record($assign, $users[1], 101, assign_submission::STATUS_INITIAL);
        // Same status: the newest record is kept.
        $olderinitial = $this->add_record($assign, $users[2], 102, assign_submission::STATUS_INITIAL);
        $newerinitial = $this->add_record($assign, $users[2], 102, assign_submission::STATUS_INITIAL);
        // A final record is history: it is never touched and does not count as a duplicate.
        $approved = $this->add_record($assign, $users[3], 103, assign_submission::STATUS_APPROVED);
        $retry = $this->add_record($assign, $users[3], 103, assign_submission::STATUS_INITIAL);
        // Different attempts of one student are not duplicates.
        $attempt1 = $this->add_record($assign, $users[4], 104, assign_submission::STATUS_INITIAL);
        $attempt2 = $this->add_record($assign, $users[4], 105, assign_submission::STATUS_INITIAL);
        // Records without a submission id are left as they are.
        $legacy1 = $this->add_record($assign, $users[5], null, assign_submission::STATUS_INITIAL);
        $legacy2 = $this->add_record($assign, $users[5], null, assign_submission::STATUS_INITIAL);

        $this->assertSame(3, attempt_deduplicator::supersede_duplicates());

        $this->assertSame(assign_submission::STATUS_PENDING, $this->record_status($pending));
        $this->assertSame(assign_submission::STATUS_SUPERSEDED, $this->record_status($initial));
        $this->assertSame(assign_submission::STATUS_PROCESSING, $this->record_status($processing));
        $this->assertSame(assign_submission::STATUS_SUPERSEDED, $this->record_status($laterinitial));
        $this->assertSame(assign_submission::STATUS_SUPERSEDED, $this->record_status($olderinitial));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($newerinitial));
        $this->assertSame(assign_submission::STATUS_APPROVED, $this->record_status($approved));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($retry));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($attempt1));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($attempt2));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($legacy1));
        $this->assertSame(assign_submission::STATUS_INITIAL, $this->record_status($legacy2));

        // Running it again finds nothing left to clean.
        $this->assertSame(0, attempt_deduplicator::supersede_duplicates());
    }
}
