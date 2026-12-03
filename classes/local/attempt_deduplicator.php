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

/**
 * Cleans duplicate active AI records of one submission attempt.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_assign_ai\local;

use local_assign_ai\assign_submission;

/**
 * Cleans duplicate active AI records of one submission attempt.
 *
 * Two tasks processing the same save of a submission at the same time could each insert an
 * active record for the attempt, so the review page listed the student twice. For every attempt
 * with more than one active record, the most advanced one is kept and the others become
 * superseded: they leave the review page but stay in the AI history.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class attempt_deduplicator {
    /** Active statuses, from the most to the least advanced in the review pipeline. */
    private const KEEP_ORDER = [
        assign_submission::STATUS_PENDING,
        assign_submission::STATUS_PROCESSING,
        assign_submission::STATUS_QUEUED,
        assign_submission::STATUS_FAILED,
        assign_submission::STATUS_INITIAL,
    ];

    /**
     * Supersedes the duplicate active records of every attempt, keeping one per attempt.
     *
     * The kept record is the most advanced (pending, then processing, queued, failed, initial);
     * among records with the same status, the newest. Records without a submission id are not
     * touched: they belong to attempts that upsert_attempt_record() already supersedes.
     *
     * @return int Number of records superseded.
     */
    public static function supersede_duplicates(): int {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal(self::KEEP_ORDER, SQL_PARAMS_NAMED, 'st');
        $groups = $DB->get_recordset_sql(
            "SELECT assignmentid, userid, submissionid
               FROM {local_assign_ai_pending}
              WHERE submissionid IS NOT NULL AND status {$insql}
           GROUP BY assignmentid, userid, submissionid
             HAVING COUNT(1) > 1",
            $params
        );

        $toupdate = [];
        foreach ($groups as $group) {
            $records = $DB->get_records_select(
                'local_assign_ai_pending',
                "assignmentid = :cmid AND userid = :userid AND submissionid = :sid AND status {$insql}",
                ['cmid' => $group->assignmentid, 'userid' => $group->userid, 'sid' => $group->submissionid] + $params,
                'id DESC',
                'id, status'
            );
            $keep = self::pick_record_to_keep($records);
            foreach ($records as $record) {
                if ((int) $record->id !== $keep) {
                    $toupdate[] = (int) $record->id;
                }
            }
        }
        $groups->close();

        if ($toupdate) {
            [$idsql, $idparams] = $DB->get_in_or_equal($toupdate, SQL_PARAMS_NAMED, 'id');
            $DB->execute(
                "UPDATE {local_assign_ai_pending} SET status = :superseded, timemodified = :now WHERE id {$idsql}",
                ['superseded' => assign_submission::STATUS_SUPERSEDED, 'now' => time()] + $idparams
            );
        }
        return count($toupdate);
    }

    /**
     * Picks the record of an attempt to keep: the most advanced status, then the newest id.
     *
     * @param \stdClass[] $records Active records of one attempt, newest first.
     * @return int Id of the record to keep.
     */
    private static function pick_record_to_keep(array $records): int {
        foreach (self::KEEP_ORDER as $status) {
            foreach ($records as $record) {
                if ((string) $record->status === $status) {
                    return (int) $record->id;
                }
            }
        }
        return (int) reset($records)->id;
    }
}
