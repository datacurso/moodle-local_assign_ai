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

// NOTE: no MOODLE_INTERNAL check since this file is required by Behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

/**
 * Behat steps and page resolvers for local_assign_ai.
 *
 * @package     local_assign_ai
 * @category    test
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_assign_ai extends behat_base {
    /**
     * Convert page names to URLs for steps like "When I am on the "X" "local_assign_ai > Y" page".
     *
     * Recognised page types:
     *  - "review": the Review with AI page. Identifier: assign activity idnumber.
     *  - "history": the AI review history page. Identifier: assign activity idnumber.
     *  - "log": the single log view of the latest record. Identifier: "<idnumber> > <username>".
     *  - "grader": the grading page of one student. Identifier: "<idnumber> > <username>".
     *
     * @param string $type Identifies the page type.
     * @param string $identifier Identifies the particular page.
     * @return moodle_url The page URL.
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        switch (strtolower($type)) {
            case 'review':
                return new moodle_url('/local/assign_ai/review.php', ['id' => $this->get_assign_cmid($identifier)]);

            case 'history':
                return new moodle_url('/local/assign_ai/history.php', ['id' => $this->get_assign_cmid($identifier)]);

            case 'log':
                [$idnumber, $username] = array_map('trim', explode('>', $identifier));
                $cmid = $this->get_assign_cmid($idnumber);
                return new moodle_url('/local/assign_ai/history.php', [
                    'id' => $cmid,
                    'logid' => $this->get_latest_pending_id($cmid, $username),
                ]);

            case 'grader':
                [$idnumber, $username] = array_map('trim', explode('>', $identifier));
                return new moodle_url('/mod/assign/view.php', [
                    'id' => $this->get_assign_cmid($idnumber),
                    'action' => 'grader',
                    'userid' => $this->get_user_id($username),
                ]);

            default:
                throw new Exception('Unrecognised local_assign_ai page type "' . $type . '".');
        }
    }

    /**
     * Visit a plugin page expecting the access-denied error, then leave the error page.
     *
     * The final navigation to the site home is required because Moodle's Behat hooks fail any
     * step that finishes on a fatal error page, and review.php/history.php throw a
     * moodle_exception when the user lacks the local/assign_ai:review capability.
     *
     * @Then /^the "(?P<identifier_string>(?:[^"]|\\")*)" "(?P<type_string>[^"]*)" page of local_assign_ai should deny access$/
     *
     * @param string $identifier Identifies the particular page (assign activity idnumber).
     * @param string $type Identifies the page type (review or history).
     */
    public function accessing_page_should_be_denied(string $identifier, string $type): void {
        $url = $this->resolve_page_instance_url($type, $identifier);
        $this->getSession()->visit($this->locate_path($url->out_as_local_url(false)));

        // Assert directly through Mink (not via execute()) so no chained exception check
        // runs while we are still on the error page.
        $expected = get_string('nopermissions', 'error', get_string('assign_ai:review', 'local_assign_ai'));
        $this->assertSession()->pageTextContains($expected);

        // Leave the error page so the automatic exception check does not flag this scenario.
        $this->getSession()->visit($this->locate_path('/'));
    }

    /**
     * Keep the AI provider inside the test site: no service address is reachable and the licence region is
     * recorded as known, so the provider never asks the shop for it.
     *
     * @Given /^the AI services of local_assign_ai are unreachable$/
     */
    public function the_ai_services_are_unreachable(): void {
        set_config('devservicesurl', 'http://127.0.0.1:1', 'aiprovider_datacurso');
        set_config('devservicesurleu', 'http://127.0.0.1:1', 'aiprovider_datacurso');
        set_config('licenseregion', '0', 'aiprovider_datacurso');
        set_config('licenseregion_key', \aiprovider_datacurso\local\license_region::fingerprint(), 'aiprovider_datacurso');
        set_config('licenseregion_checked', time(), 'aiprovider_datacurso');
    }

    /**
     * Record on the pending review of a student that the AI could not read a file of the submission.
     *
     * The file is added to the submission of the student and the record is left pending, as after a
     * review in which the service skipped that file.
     *
     * @When /^the AI review of "([^"]*)" in "([^"]*)" finishes without reading the file "([^"]*)"$/
     * @Given /^the AI review of "([^"]*)" in "([^"]*)" did not read the file "([^"]*)"$/
     *
     * @param string $username Student username.
     * @param string $idnumber Assign activity idnumber.
     * @param string $filename File name, stored as given.
     */
    public function the_ai_review_did_not_read_the_file(string $username, string $idnumber, string $filename): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $cmid = $this->get_assign_cmid($idnumber);
        [$course, $cm] = get_course_and_cm_from_cmid($cmid, 'assign');
        $context = context_module::instance($cmid);
        $assign = new assign($context, $cm, $course);
        $submission = $assign->get_user_submission($this->get_user_id($username), true);
        $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        $DB->update_record('assign_submission', $submission);

        $file = get_file_storage()->create_file_from_string([
            'contextid' => $context->id,
            'component' => 'assignsubmission_file',
            'filearea' => 'submission_files',
            'itemid' => $submission->id,
            'filepath' => '/',
            'filename' => 'attached.xlsx',
        ], 'content');
        // Set afterwards so that characters the upload would remove reach the page output.
        $DB->set_field('files', 'filename', $filename, ['id' => $file->get_id()]);
        $DB->set_field(
            'assignsubmission_file',
            'numfiles',
            1,
            ['submission' => $submission->id]
        );

        $files = \local_assign_ai\local\skipped_files::submission_files($cmid, (int) $submission->id);
        $notice = \local_assign_ai\local\review_notice::stored_value($files, ['skipped_files' => ['attachment-1.xlsx']]);
        $pendingid = $this->get_latest_pending_id($cmid, $username);
        $DB->update_record('local_assign_ai_pending', (object) [
            'id' => $pendingid,
            'status' => 'pending',
            'submissionid' => $submission->id,
            'grade' => 70,
            'message' => 'Feedback from the AI.',
            'errormessage' => $notice,
        ]);
    }

    /**
     * Check the status stored for the latest AI review of a student.
     *
     * @Then /^the AI review of "([^"]*)" in "([^"]*)" should have status "([^"]*)"$/
     *
     * @param string $username Student username.
     * @param string $idnumber Assign activity idnumber.
     * @param string $status Expected status.
     */
    public function the_ai_review_should_have_status(string $username, string $idnumber, string $status): void {
        global $DB;

        $pendingid = $this->get_latest_pending_id($this->get_assign_cmid($idnumber), $username);
        $stored = $DB->get_field('local_assign_ai_pending', 'status', ['id' => $pendingid], MUST_EXIST);
        if ($stored !== $status) {
            throw new Exception('The AI review has status "' . $stored . '" instead of "' . $status . '".');
        }
    }

    /**
     * Get the id of a user from the username.
     *
     * @param string $username Username.
     * @return int
     */
    protected function get_user_id(string $username): int {
        global $DB;

        return (int) $DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
    }

    /**
     * Get the course module id of an assign activity from its idnumber.
     *
     * @param string $idnumber The activity idnumber.
     * @return int The course module id (what local_assign_ai_pending.assignmentid stores).
     */
    protected function get_assign_cmid(string $idnumber): int {
        global $DB;

        $sql = "SELECT cm.id
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module
                 WHERE cm.idnumber = :idnumber AND m.name = 'assign'";
        $cmid = $DB->get_field_sql($sql, ['idnumber' => $idnumber]);
        if (!$cmid) {
            throw new Exception('There is no assign activity with idnumber "' . $idnumber . '".');
        }

        return (int) $cmid;
    }

    /**
     * Get the most recent local_assign_ai_pending record id for a user in an assignment.
     *
     * @param int $cmid The assign course module id.
     * @param string $username The student username.
     * @return int The local_assign_ai_pending record id.
     */
    protected function get_latest_pending_id(int $cmid, string $username): int {
        global $DB;

        $userid = $this->get_user_id($username);
        $records = $DB->get_records('local_assign_ai_pending', [
            'assignmentid' => $cmid,
            'userid' => $userid,
        ], 'id DESC', 'id', 0, 1);
        if (!$records) {
            throw new Exception('No local_assign_ai_pending record found for user "' . $username . '".');
        }

        return (int) array_key_first($records);
    }
}
