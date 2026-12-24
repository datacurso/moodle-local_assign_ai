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

namespace local_assign_ai\external;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

use local_assign_ai\local\provider_dependency;
use local_assign_ai\local\review_notice;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_single_structure;
use local_assign_ai\assign_submission;
use local_assign_ai\grading\feedback_applier;
use local_assign_ai\local\activity_access;
use local_assign_ai\local\tenant_context;

/**
 * External function to approve all pending AI feedback for an assignment.
 *
 * @package     local_assign_ai
 * @category    external
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class approve_all_pending extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID', VALUE_REQUIRED),
            'cmid' => new external_value(PARAM_INT, 'Course module ID', VALUE_REQUIRED),
        ]);
    }

    /**
     * Execute the approval for all pending records for the assignment.
     *
     * @param int $courseid Course ID.
     * @param int $cmid Course module ID.
     * @return array Result with approved count.
     */
    public static function execute($courseid, $cmid) {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'courseid' => $courseid,
            'cmid' => $cmid,
        ]);

        provider_dependency::require_enabled(tenant_context::get_current_tenant_id());

        // The submitted courseid must match the real course of the module; a mismatch would silently approve nothing.
        $access = activity_access::require_access($params['cmid'], 'local/assign_ai:changestatus', $params['courseid']);
        // Approving writes the grades: the user must be allowed to grade, as in mod_assign.
        activity_access::require_grade_capability($access);

        $assign = new \assign($access->context, $access->cm, $access->course);

        // Only the reviews of active students the user may access (separate groups) are approved.
        [$groupsql, $groupparams] = activity_access::get_reviewable_student_sql($access, 'userid');
        $pendings = $DB->get_records_select(
            'local_assign_ai_pending',
            "courseid = :courseid AND assignmentid = :cmid AND status = :status AND {$groupsql}",
            [
                'courseid' => (int) $access->cm->course,
                'cmid' => (int) $access->cm->id,
                'status' => \local_assign_ai\assign_submission::STATUS_PENDING,
            ] + $groupparams,
            'id ASC'
        );

        $approved = 0;
        $skipped = 0;
        $unredacted = 0;
        foreach ($pendings as $record) {
            // The AI did not see the whole work: it is approved one by one, after reading it.
            if (review_notice::blocks_bulk_approval($record->errormessage)) {
                $skipped++;
                continue;
            }
            try {
                $record->status = 'approve';
                $record->timemodified = time();
                $record->usermodified = $USER->id ?? $record->usermodified;
                $DB->update_record('local_assign_ai_pending', $record);

                // Apply feedback on approve.
                feedback_applier::apply_ai_feedback($assign, $record, $USER->id);
                $approved++;
                $unredacted += (int) review_notice::names_not_hidden($record->errormessage);
            } catch (\Throwable $e) {
                // Log the failure (marks the record as failed) and keep approving the rest.
                assign_submission::register_failure($e, (int) $record->id);
            }
        }

        $messages = [];
        if ($skipped > 0) {
            $messages[] = get_string('approveall_skipped', 'local_assign_ai', $skipped);
        }
        if ($unredacted > 0) {
            $messages[] = get_string('approveall_unredacted', 'local_assign_ai', $unredacted);
        }
        foreach ($messages as $message) {
            // Shown on the page the button reloads.
            \core\notification::warning($message);
        }

        return [
            'status' => 'ok',
            'approved' => $approved,
            'skipped' => $skipped,
            'message' => implode(' ', $messages),
        ];
    }

    /**
     * Returns.
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_TEXT, 'Operation status'),
            'approved' => new external_value(PARAM_INT, 'Number of approved records'),
            'skipped' => new external_value(PARAM_INT, 'Records left pending because the AI did not see the whole work'),
            'message' => new external_value(PARAM_TEXT, 'What the teacher is told: records left pending or approved without hidden names'),
        ]);
    }
}
