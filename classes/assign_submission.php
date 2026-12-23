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

use local_assign_ai\api\client;
use local_assign_ai\config\assignment_config;
use local_assign_ai\grading\advanced_grading;
use local_assign_ai\grading\feedback_applier;
use local_assign_ai\local\activity_access;
use local_assign_ai\local\redaction_terms;
use local_assign_ai\local\review_notice;
use local_assign_ai\local\request_limit;
use local_assign_ai\local\skipped_files;
use stdClass;

/**
 * Class assign_submission
 *
 * @package    local_assign_ai
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission {
    /** Initial status before processing with AI. */
    public const STATUS_INITIAL = 'initial';
    /** Pending status awaiting human review. */
    public const STATUS_PENDING = 'pending';
    /** Queued status when review-all has been scheduled. */
    public const STATUS_QUEUED = 'queued';
    /** Processing status when ad-hoc task is handling the record. */
    public const STATUS_PROCESSING = 'processing';
    /** Approved status after human review or AI grading. */
    public const STATUS_APPROVED = 'approve';
    /** Rejected status after human review. */
    public const STATUS_REJECTED = 'rejected';
    /** Failed status when AI processing raised an error. */
    public const STATUS_FAILED = 'failed';
    /** Superseded status: feedback from a previous attempt, kept as read-only history. */
    public const STATUS_SUPERSEDED = 'superseded';

    /**
     * Maximum total size, in MB (MiB), of the submission files sent to the AI service.
     *
     * Hard-coded on purpose (not an admin setting). It MUST match the default of ASSIGN_MAX_TOTAL_MB
     * in the AI service (python_plugins-ai, app/core/assign_limits.py).
     */
    public const MAX_TOTAL_MB = 30;

    /**
     * Maximum size, in MB (MiB), of any single submission file sent to the AI service.
     *
     * Hard-coded on purpose (not an admin setting). It MUST match the default of ASSIGN_MAX_FILE_MB in
     * the AI service (python_plugins-ai, app/core/assign_limits.py), and sits below the 50 MB per-PDF
     * inline limit of Gemini, which rejects larger inline files with an HTTP 400.
     */
    public const MAX_FILE_MB = 45;

    /** Seconds a process waits for the per-attempt lock of upsert_attempt_record(). */
    private const ATTEMPT_LOCK_TIMEOUT = 30;

    /** Error codes (component local_assign_ai) that retrying the same request can never fix. */
    private const TERMINAL_ERROR_CODES = [
        'error_payload_too_large',
        'error_file_too_large',
        'error_unreadable_file',
        'error_inconsistent_evaluation',
        'error_needsreview_generic',
        // The student is no longer active in the activity: retrying cannot change that.
        'error_student_inactive',
        // The AI response does not fit the grading definition: retrying the review only spends
        // another AI request on the same mismatch, so the teacher must act on it.
        'error_guidemismatch',
        'error_rubricmismatch',
    ];

    /** Error codes (component aiprovider_datacurso) that waiting never fixes: the license or the signature is refused. */
    private const TERMINAL_PROVIDER_ERROR_CODES = ['request_site_limit_reached', 'request_signature_invalid'];

    /**
     * Statuses considered "active" (still part of the review pipeline, not yet frozen as history).
     *
     * When a newer attempt is processed, active records from previous attempts are moved to
     * STATUS_SUPERSEDED so that only the latest attempt remains reviewable.
     */
    private const ACTIVE_STATUSES = [
        self::STATUS_INITIAL,
        self::STATUS_PENDING,
        self::STATUS_QUEUED,
        self::STATUS_PROCESSING,
        self::STATUS_FAILED,
    ];

    /**
     * Final statuses: a teacher decision has been recorded. These records are kept as history and
     * are never overwritten by a re-evaluation (e.g. when the student edits the same submission).
     */
    private const FINAL_STATUSES = [
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    /** @var stdClass User ID of the author of the submission. */
    private stdClass $user;

    /**
     * @var int|null Teacher (grader) who consumes the AI review. Drives the consumption/rate-limit
     * userid so the limit is per-teacher, not per-student. Null for automatic flows (autograde),
     * where build_payload falls back to the configured graderid.
     */
    private ?int $reviewerid = null;

    /** @var \stored_file[] Files of the last request, in the order sent. */
    private array $sentfiles = [];

    /** @var int Times the work of this submission was already put back because of the request limit. */
    private int $limitwaits = 0;

    /** @var stdClass Submission record from {assign_submission}. */
    private stdClass|false $submission;

    /** @var \assign Assign instance */
    private \assign $assign;

    /** @var stdClass Assignment instance */
    private stdClass $assigninstance;

    /** @var stdClass Course instance */
    private stdClass $course;

    /**
     * Constructor.
     *
     * @param int $userid User ID of the author of the submission.
     * @param \assign $assign Assig instance.
     * @param int|null $submissionid Specific submission attempt to target. When provided, the AI
     *                               review/grading runs against that exact attempt instead of the
     *                               student's latest submission (used by per-attempt reviews/retries).
     */
    public function __construct(int $userid, \assign $assign, ?int $submissionid = null) {
        global $DB;
        $this->assign = $assign;
        $user = $DB->get_record('user', ['id' => $userid, 'deleted' => 0, 'suspended' => 0]);
        if (!$user) {
            // A missing, deleted or suspended account cannot be reviewed: fail with a terminal,
            // teacher-facing reason instead of a generic database error that would be retried.
            throw new \moodle_exception('error_student_inactive', 'local_assign_ai');
        }
        $this->user = $user;

        $this->submission = false;
        if (!empty($submissionid)) {
            // Target the specific attempt this AI record belongs to.
            $this->submission = $DB->get_record('assign_submission', ['id' => $submissionid, 'userid' => $userid]);
        }
        if (!$this->submission) {
            // Fall back to the latest submission (new submissions, or legacy records without submissionid).
            $this->submission = $assign->get_user_submission($userid, false);
        }

        $this->assigninstance = $assign->get_instance();
        $this->course = $assign->get_course();
    }

    /**
     * Set the teacher (reviewer) who triggered this AI review, so the consumption/rate limit is
     * attributed to the teacher instead of the student. Used by the manual-review tasks.
     *
     * @param int|null $reviewerid Teacher user id (null keeps the graderid/student fallback).
     */
    public function set_reviewerid(?int $reviewerid): void {
        $this->reviewerid = $reviewerid ?: null;
    }

    /**
     * Tell how many times this work was already put back because of the request limit.
     *
     * @param int $waits Number of times.
     */
    public function set_limit_waits(int $waits): void {
        $this->limitwaits = max(0, $waits);
    }

    /**
     * User the AI provider charges the request of this submission to.
     *
     * The teacher who asked for the review, else the configured grader (autograde), else the student. The
     * limit is per teacher, never the cron administrator and never shared by the whole site.
     *
     * @return int
     */
    public function get_charged_userid(): int {
        $config = assignment_config::get_effective((int) $this->assigninstance->id);
        return (int) ($this->reviewerid ?: ($config->graderid ?? 0) ?: $this->user->id);
    }

    /**
     * Processes a submission against AI logic depending on autograde configuration.
     *
     * When autograde is enabled, sends the payload to the AI provider, stores the
     * pending record with the AI response, and applies the feedback (grade/comments).
     * Otherwise, only creates a pending record for later manual review.
     *
     * @return int|null Moment the work must be tried again when the request limit refused it, otherwise null.
     */
    public function process_submission_ai(): ?int {
        global $DB;

        if (!$this->submission || !$this->user) {
            return null;
        }

        // Only process submitted attempts.
        if ($this->submission->status !== ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            return null;
        }

        $assignment = $this->assigninstance;
        $cmid = $this->assign->get_course_module()->id;
        if (!assignment_config::is_ai_enabled_for_assignment((int)$assignment->id, (int)$this->user->id)) {
            return null;
        }

        if (!assignment_config::is_autograde_enabled($this->assign, (int)$this->user->id)) {
            // Autograde disabled: create a basic pending record for teacher review later.
            $record = (object) [
                'courseid' => $this->course->id,
                'assignmentid' => $cmid,
                'userid' => $this->user->id,
                'submissionid' => (int) $this->submission->id,
                'attemptnumber' => (int) $this->submission->attemptnumber,
                'submissionmodified' => (int) $this->submission->timemodified,
                'title' => $assignment->name,
                'message' => null,
                'grade' => null,
                'rubric_response' => null,
                'status' => self::STATUS_INITIAL,
                'errormessage' => null,
            ];
            self::upsert_attempt_record($record);
            return null;
        }

        // Capture any error across the whole pipeline (payload/files, AI call, response
        // parsing, record creation and feedback application) into the log.
        $recordid = null;
        $response = [];
        try {
            // A delayed autograde can run after the student left the course: do not send it.
            $this->require_active_student();
            $payload = $this->build_payload();
            $response = $this->send_to_ai($payload);
            self::assert_gradable($response);

            $message = $response['reply'] ?? null;
            if ($message !== null) {
                // The AI provider response is untrusted input: strip scripts/handlers
                // before it is stored, rendered in the review modal or shown to students.
                $message = clean_text($message, FORMAT_HTML);
            }
            if (!feedback_applier::is_comments_plugin_active($this->assign)) {
                // Feedback comments are disabled for this assignment: the message could
                // never be delivered to the student, so it is not stored at all.
                $message = null;
            }
            $grade = isset($response['grade']) ? (is_numeric($response['grade']) ? (float) $response['grade'] : null) : null;

            // Determine correct advanced grading response (rubric or assessment_guide).
            $rubricresponse = null;
            $assessmentguideresponse = null;
            if (!empty($response['rubric'])) {
                $rubricresponse = self::encode_advanced_response($response['rubric']);
            } else if (!empty($response['assessment_guide'])) {
                $assessmentguideresponse = self::encode_advanced_response($response['assessment_guide']);
            }

            $record = (object) [
                'courseid' => $this->course->id,
                'assignmentid' => $cmid,
                'userid' => $this->user->id,
                'submissionid' => (int) $this->submission->id,
                'attemptnumber' => (int) $this->submission->attemptnumber,
                'submissionmodified' => (int) $this->submission->timemodified,
                'title' => $assignment->name,
                'message' => $message,
                'grade' => $grade !== null ? (int) round($grade) : null,
                'rubric_response' => $rubricresponse,
                'assessment_guide_response' => $assessmentguideresponse,
                'status' => self::STATUS_APPROVED,
                'errormessage' => null,
            ];
            // A grade the teacher has something to check about is never published on its own.
            $notice = $this->review_notice($response);
            if ($notice !== null) {
                $record->status = self::STATUS_PENDING;
                $record->errormessage = $notice;
            }
            $recordid = self::upsert_attempt_record($record);

            $record = $DB->get_record('local_assign_ai_pending', ['id' => $recordid]);
            $config = assignment_config::get($this->assigninstance->id);
            if ($notice === null && $record && !empty($config) && !empty($config->graderid)) {
                feedback_applier::apply_ai_feedback($this->assign, $record, $config->graderid);
            } else if ($notice !== null && $record) {
                self::notify_grader($record, 'autogradeheld_subject', 'autogradeheld_body');
            }
        } catch (\Throwable $e) {
            $recorddata = (object) [
                'courseid' => $this->course->id,
                'assignmentid' => $cmid,
                'userid' => $this->user->id,
                'submissionid' => (int) $this->submission->id,
                'attemptnumber' => (int) $this->submission->attemptnumber,
                'submissionmodified' => (int) $this->submission->timemodified,
                'title' => $assignment->name,
                'message' => null,
                'grade' => null,
            ];
            // The request limit is not a failure: keep the row waiting and try again when the window ends.
            $resetat = $this->wait_for_limit($e, $recordid, $recorddata);
            if ($resetat !== null) {
                return $resetat;
            }
            // If a record was already created, mark it failed; otherwise create a failed one.
            $stored = $this->review_notice($response, $e);
            self::register_failure($e, $recordid, $recordid ? null : $recorddata, $stored);
        }
        return null;
    }

    /**
     * Keep the work of this submission waiting when the request limit refused it.
     *
     * The row stays queued (not failed) with the time it will be tried again, the grader is told once, and
     * the caller receives the moment to put the work back. After {@see request_limit::MAX_WAITS} the error
     * is treated as a normal failure so it cannot wait for ever.
     *
     * @param \Throwable $e The error of the AI call.
     * @param int|null $pendingid Existing pending record, if any.
     * @param stdClass|null $recorddata Data to create the record when none exists yet.
     * @return int|null Unix time to try again, or null when this is not a limit wait.
     */
    private function wait_for_limit(\Throwable $e, ?int $pendingid, ?stdClass $recorddata = null): ?int {
        $resetat = request_limit::refusal_reset_time($e, $this->get_charged_userid());
        if ($resetat === null || $this->limitwaits >= request_limit::MAX_WAITS) {
            return null;
        }

        $waiting = [
            'status' => self::STATUS_QUEUED,
            'errormessage' => request_limit::wait_reason($resetat),
        ];
        if ($pendingid) {
            self::update_pending_submission($pendingid, $waiting);
        } else if ($recorddata !== null) {
            foreach ($waiting as $key => $value) {
                $recorddata->$key = $value;
            }
            self::upsert_attempt_record($recorddata);
        }

        if (request_limit::is_passing($e)) {
            return $resetat;
        }

        $assignmentid = (int) ($recorddata->assignmentid ?? $this->assign->get_course_module()->id);
        request_limit::notify_once(
            (int) ($this->reviewerid ?: $this->get_charged_userid()),
            $assignmentid,
            (string) $this->assigninstance->name,
            $resetat
        );
        return $resetat;
    }

    /**
     * Processes a submission for the "Review with AI" action.
     *
     * Always sends the submission payload to the AI provider (regardless of
     * autograde setting) and stores the AI response in the pending table with
     * status set to STATUS_PENDING for manual review/approval.
     *
     * Requirements:
     *  - The user must have a submission with status ASSIGN_SUBMISSION_STATUS_SUBMITTED.
     *
     * @param int $pendingid Pending record ID to update in local_assign_ai_pending.
     * @return int|null Moment the work must be tried again when the request limit refused it, otherwise null.
     */
    public function process_submission_ai_review(int $pendingid): ?int {
        global $DB;

        // Find existing pending record to update.
        $existing = $DB->get_record('local_assign_ai_pending', ['id' => $pendingid], '*', MUST_EXIST);

        // Guard checks: when the review cannot proceed, mark the record as failed (with a reason)
        // instead of leaving it stuck in "processing" forever (which shows ~99% in the UI).
        if (!$this->submission || !$this->user) {
            self::update_pending_submission($pendingid, [
                'status' => self::STATUS_FAILED,
                'errormessage' => get_string('reviewnotsubmitted', 'local_assign_ai'),
            ]);
            return null;
        }

        if (!assignment_config::is_ai_enabled_for_assignment((int)$this->assigninstance->id, (int)$this->user->id)) {
            self::update_pending_submission($pendingid, [
                'status' => self::STATUS_FAILED,
                'errormessage' => get_string('reviewaidisabled', 'local_assign_ai'),
            ]);
            return null;
        }

        if ($this->submission->status !== ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            self::update_pending_submission($pendingid, [
                'status' => self::STATUS_FAILED,
                'errormessage' => get_string('reviewnotsubmitted', 'local_assign_ai'),
            ]);
            return null;
        }

        // Capture any error across the whole pipeline (payload/files, AI call, response
        // parsing and record update) into the log.
        $response = [];
        try {
            // A student who left the course since the review was queued is not sent to the AI service.
            $this->require_active_student();
            $payload = $this->build_payload();
            $response = $this->send_to_ai($payload);
            self::assert_gradable($response);

            $message = $response['reply'] ?? null;
            if ($message !== null) {
                // The AI provider response is untrusted input: strip scripts/handlers
                // before it is stored, rendered in the review modal or shown to students.
                $message = clean_text($message, FORMAT_HTML);
            }
            if (!feedback_applier::is_comments_plugin_active($this->assign)) {
                // Feedback comments are disabled for this assignment: the message could
                // never be delivered to the student, so it is not stored at all.
                $message = null;
            }
            $grade = isset($response['grade']) ? (is_numeric($response['grade']) ? (float) $response['grade'] : null) : null;

            // Determine correct advanced grading response (rubric or assessment_guide).
            $rubricresponse = null;
            $assessmentguideresponse = null;
            if (!empty($response['rubric'])) {
                $rubricresponse = self::encode_advanced_response($response['rubric']);
            } else if (!empty($response['assessment_guide'])) {
                $assessmentguideresponse = self::encode_advanced_response($response['assessment_guide']);
            }

            $data = [
                'submissionid' => (int) $this->submission->id,
                'attemptnumber' => (int) $this->submission->attemptnumber,
                'submissionmodified' => (int) $this->submission->timemodified,
                'message' => $message,
                'grade' => $grade !== null ? (int) round($grade) : null,
                'rubric_response' => $rubricresponse,
                'assessment_guide_response' => $assessmentguideresponse,
                'status' => self::STATUS_PENDING,
                'errormessage' => $this->review_notice($response),
            ];
            self::update_pending_submission($existing->id, $data);
        } catch (\Throwable $e) {
            // The request limit is not a failure: the row waits and is tried again when the window ends.
            $resetat = $this->wait_for_limit($e, (int) $existing->id);
            if ($resetat !== null) {
                return $resetat;
            }
            self::register_failure($e, $existing->id, null, $this->review_notice($response, $e));
        }
        return null;
    }

    /**
     * Requires the student to still be active in the activity before sending anything to the AI service.
     *
     * @return void
     * @throws \moodle_exception error_student_inactive when the student left the course, has a
     *     suspended enrolment or account, or lost mod/assign:submit.
     */
    private function require_active_student(): void {
        if (!activity_access::is_active_student(activity_access::from_assign($this->assign), (int) $this->user->id)) {
            throw new \moodle_exception('error_student_inactive', 'local_assign_ai');
        }
    }

    /**
     * Sends the payload to the AI service and logs the transfer.
     *
     * Every transfer is logged with {@see \local_assign_ai\event\submission_sent_to_ai}, whether
     * the service answers or not, so each transfer of a submission can be traced. The event carries
     * metadata only: the payload and the answer are never logged.
     *
     * @param array $payload Payload built by build_payload().
     * @return array Normalised client response.
     * @throws \Throwable The client error, rethrown after it is logged.
     */
    private function send_to_ai(array $payload): array {
        try {
            // The licence is the one of the tenant of the course, whoever the request is charged to.
            $tenantid = \local_assign_ai\local\tenant_context::resolve((int) $this->course->id, (int) $this->user->id);
            // The provider charges the current user, and the payload only carries a pseudonym.
            $response = request_limit::run_as(
                $this->get_charged_userid(),
                fn() => client::send_to_ai($payload, $this->assign->get_context(), (int) $this->user->id, $tenantid)
            );
        } catch (\Throwable $e) {
            $this->log_transfer(event\submission_sent_to_ai::RESULT_FAILURE, self::transfer_errorcode($e));
            throw $e;
        }
        // An answer flagged needs_review is still a completed transfer: the service received the work.
        $this->log_transfer(event\submission_sent_to_ai::RESULT_SUCCESS);
        return $response;
    }

    /**
     * Triggers the transfer event.
     *
     * The actor is the teacher who requested the review, else the configured grader (autograde),
     * else 0 (system) when neither exists. The student is the related user.
     *
     * @param string $result Transfer result (success or failure).
     * @param string|null $errorcode Error code of a failed transfer.
     * @return void
     */
    private function log_transfer(string $result, ?string $errorcode = null): void {
        $config = assignment_config::get_effective((int) $this->assigninstance->id);
        $other = [
            'endpoint' => client::ENDPOINT,
            'result' => $result,
        ];
        if ($errorcode !== null) {
            $other['errorcode'] = $errorcode;
        }
        event\submission_sent_to_ai::create([
            'context' => $this->assign->get_context(),
            'objectid' => (int) $this->submission->id,
            'userid' => (int) ($this->reviewerid ?: ($config->graderid ?? 0)),
            'relateduserid' => (int) $this->user->id,
            'other' => $other,
        ])->trigger();
    }

    /**
     * Error code logged for a failed transfer: the exception error code, or its short class name.
     *
     * The exception message is never used because it may carry content or internal details.
     *
     * @param \Throwable $e The error.
     * @return string
     */
    private static function transfer_errorcode(\Throwable $e): string {
        if ($e instanceof \moodle_exception && $e->errorcode !== '') {
            return clean_param($e->errorcode, PARAM_ALPHANUMEXT) ?: 'moodle_exception';
        }
        return (new \ReflectionClass($e))->getShortName();
    }

    /**
     * Fails when the AI service reports it could not grade the work.
     *
     * The service answers with needs_review (and a machine reason) instead of a grade when a file is
     * unreadable or its evaluations were inconsistent. That is handled like any other terminal failure:
     * nothing is stored or applied, there is no automatic retry and the grader is notified.
     *
     * @param array $response Normalised client response.
     * @throws \moodle_exception When the service flagged the submission for manual grading.
     */
    private static function assert_gradable(array $response): void {
        if (empty($response['needs_review'])) {
            return;
        }
        $reason = (string) ($response['review_reason'] ?? '');
        $code = match ($reason) {
            'unreadable_file' => 'error_unreadable_file',
            'inconsistent_evaluation' => 'error_inconsistent_evaluation',
            default => 'error_needsreview_generic',
        };
        throw new \moodle_exception($code, 'local_assign_ai');
    }

    /**
     * Whether a failure can never succeed by retrying the same request.
     *
     * These failures (the files exceed the size limit, or the service answered HTTP 413) are
     * registered as terminal so the automatic retry task skips them.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    private static function is_non_retryable(\Throwable $e): bool {
        if (!($e instanceof \moodle_exception)) {
            return false;
        }
        return ($e->module === 'local_assign_ai'
                && in_array($e->errorcode, self::TERMINAL_ERROR_CODES, true))
            || ($e->module === 'aiprovider_datacurso'
                && in_array($e->errorcode, self::TERMINAL_PROVIDER_ERROR_CODES, true))
            || self::is_service_payload_rejection($e);
    }

    /**
     * Whether the exception is the generic AI provider HTTP error carrying a 413 status.
     *
     * The provider reports any unexpected HTTP status as the generic "httperror" exception with
     * the status code as its argument, so the plugin recognises 413 from that code alone.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    private static function is_service_payload_rejection(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && $e->errorcode === 'httperror'
            && is_numeric($e->a)
            && (int) $e->a === 413;
    }

    /**
     * Encodes an advanced grading response (rubric or assessment guide) for storage.
     *
     * The AI service may wrap the criteria list in a ['criteria' => [...]] envelope; this
     * unwraps it and json-encodes the criteria array as-is, so the authoritative Moodle
     * ids returned by the service ('id' on each criterion and on each level) survive
     * into the stored JSON instead of being discarded by a re-mapping.
     *
     * @param mixed $raw Raw advanced grading block from the AI response.
     * @return string|null JSON string, or null when there is nothing to store.
     */
    private static function encode_advanced_response(mixed $raw): ?string {
        if (empty($raw)) {
            return null;
        }

        $data = $raw;
        if (is_array($raw) && isset($raw['criteria'])) {
            $data = $raw['criteria'];
        }

        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generates a strong approval token.
     *
     * Uses Moodle's CSPRNG-backed random_string() at the full column length (64), so
     * the token has high entropy instead of the previous short/md5(uniqid) values.
     *
     * @return string A 64-character random token.
     */
    public static function generate_approval_token(): string {
        return random_string(64);
    }

    /**
     * Create a pending AI submission record.
     *
     * Expects a record object with the following fields:
     *  - courseid (int): Course ID.
     *  - assignmentid (int): Assignment identifier. For consistency in this plugin this is the course module id (cmid).
     *  - userid (int): Author user ID.
     *  - title (string): Record title.
     *  - message (string|null): Optional message or AI feedback.
     *  - grade (int|null): Optional grade suggested by AI.
     *  - rubric_response (string|null): Optional rubric response JSON/text.
     *  - status (string|null): Optional status. If omitted, defaults to STATUS_PENDING.
     *
     * Additional fields are set automatically:
     *  - usermodified (int): ID of the user performing the operation.
     *  - timecreated (int): Creation timestamp.
     *  - timemodified (int): Modification timestamp.
     *
     * @param stdClass $record Pending record payload with the fields described above.
     * @return int New record ID.
     */
    public static function create_pending_submission(stdClass $record): int {
        global $DB, $USER;

        $transaction = $DB->start_delegated_transaction();
        try {
            $now = time();
            if (empty($record->approval_token)) {
                $record->approval_token = self::generate_approval_token();
            }
            $record->status = $record->status ?? self::STATUS_PENDING;
            $record->usermodified = $USER->id;
            $record->timecreated = $now;
            $record->timemodified = $now;

            $id = $DB->insert_record('local_assign_ai_pending', $record);
            $transaction->allow_commit();
            return $id;
        } catch (\Throwable $e) {
            $transaction->rollback($e);
            throw $e;
        }
    }

    /**
     * Update an existing pending AI submission record.
     *
     * @param int $id Record ID.
     * @param array $data Data to update.
     * @return bool True on success, false on failure.
     */
    public static function update_pending_submission(int $id, array $data): bool {
        global $DB, $USER;

        $record = $DB->get_record('local_assign_ai_pending', ['id' => $id]);
        if (!$record) {
            return false;
        }

        $transaction = $DB->start_delegated_transaction();
        try {
            foreach ($data as $key => $value) {
                $record->$key = $value;
            }
            $record->timemodified = time();
            if (!isset($record->usermodified)) {
                $record->usermodified = $USER->id ?? null;
            }

            $ok = $DB->update_record('local_assign_ai_pending', $record);
            $transaction->allow_commit();
            return $ok;
        } catch (\Exception $e) {
            $transaction->rollback($e);
            throw $e;
        }
    }

    /**
     * Insert or update the AI feedback record for a specific submission attempt.
     *
     * Records are kept per attempt, keyed by submissionid. Before persisting, any *active* records
     * belonging to OTHER attempts of the same student are moved to STATUS_SUPERSEDED so that only
     * the latest attempt stays reviewable while previous attempts remain as read-only history.
     *
     * The lookup and the insert run under a lock per student and assignment: one save of a submission
     * fires one event per submission plugin, and their tasks may run at the same time in several cron
     * processes. Without the lock both would see no active record and insert one each.
     *
     * @param stdClass $record Pending record payload. Must include assignmentid, userid and submissionid.
     * @return int Record id (existing one when updated, new one when inserted).
     * @throws \moodle_exception locktimeout when another process keeps the lock; the failure is retryable.
     */
    public static function upsert_attempt_record(stdClass $record): int {
        $factory = \core\lock\lock_config::get_lock_factory('local_assign_ai_attempt');
        $resource = 'attempt_' . (int) $record->assignmentid . '_' . (int) $record->userid;
        $lock = $factory->get_lock($resource, self::ATTEMPT_LOCK_TIMEOUT);
        if (!$lock) {
            throw new \moodle_exception('locktimeout');
        }

        try {
            return self::upsert_attempt_record_unlocked($record);
        } finally {
            $lock->release();
        }
    }

    /**
     * Insert or update the AI feedback record of an attempt; the caller holds the attempt lock.
     *
     * @param stdClass $record Pending record payload. Must include assignmentid, userid and submissionid.
     * @return int Record id (existing one when updated, new one when inserted).
     */
    private static function upsert_attempt_record_unlocked(stdClass $record): int {
        global $DB;

        $cmid = (int) $record->assignmentid;
        $userid = (int) $record->userid;
        $submissionid = (int) ($record->submissionid ?? 0);

        if ($submissionid > 0) {
            self::supersede_previous_attempts($cmid, $userid, $submissionid);

            // There may be several records for this submission (finalized ones kept as history).
            // Re-evaluate by updating the single active (unreviewed) record in place if present;
            // otherwise create a NEW entry so finalized feedback (approve/rejected) is preserved.
            $existing = $DB->get_records('local_assign_ai_pending', [
                'assignmentid' => $cmid,
                'userid' => $userid,
                'submissionid' => $submissionid,
            ], 'id DESC');
            $priormax = 0;
            foreach ($existing as $rec) {
                if (!in_array((string) $rec->status, self::FINAL_STATUSES, true)) {
                    self::update_pending_submission((int) $rec->id, (array) $record);
                    return (int) $rec->id;
                }
                $priormax = max($priormax, (int) $rec->submissionmodified);
            }

            // Creating a NEW entry while finalized evaluations exist: flag it as a student edit when
            // the submission was modified after the previous evaluation (vs a teacher retry).
            if ($priormax > 0 && (int) ($record->submissionmodified ?? 0) > $priormax) {
                $record->edited = 1;
            }
        }

        return self::create_pending_submission($record);
    }

    /**
     * Freeze active AI feedback records from previous attempts as read-only history.
     *
     * Records already in a final state (approve/rejected) are left untouched; only records still in
     * the active pipeline are moved to STATUS_SUPERSEDED. Legacy records without a submissionid are
     * treated as belonging to a previous attempt.
     *
     * @param int $cmid Assignment course module id (matches local_assign_ai_pending.assignmentid).
     * @param int $userid Student user id.
     * @param int $currentsubmissionid Submission id of the attempt being processed now.
     * @return void
     */
    public static function supersede_previous_attempts(int $cmid, int $userid, int $currentsubmissionid): void {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal(self::ACTIVE_STATUSES, SQL_PARAMS_NAMED, 'st');
        $params = array_merge($params, [
            'superseded' => self::STATUS_SUPERSEDED,
            'now' => time(),
            'cmid' => $cmid,
            'userid' => $userid,
            'cursid' => $currentsubmissionid,
        ]);

        $sql = "UPDATE {local_assign_ai_pending}
                   SET status = :superseded, timemodified = :now
                 WHERE assignmentid = :cmid
                   AND userid = :userid
                   AND status $insql
                   AND (submissionid IS NULL OR submissionid <> :cursid)";

        $DB->execute($sql, $params);
    }

    /**
     * Builds a teacher-safe message for a failure.
     *
     * Localized exceptions from our own first-party components (this plugin and the
     * Datacurso AI provider) are curated and safe to display, so they are preserved
     * (rebuilt from their string to drop any developer debuginfo). Any other error
     * (raw PHP, network, core or third-party) may carry operational detail and is
     * replaced by a generic message; the full detail is only written to the log.
     *
     * @param \Throwable $e The error that occurred.
     * @return string A message safe to store and show in the UI.
     */
    public static function ui_error_message(\Throwable $e): string {
        // The service rejected the request body as too large: show a plugin-owned, actionable message.
        if (self::is_service_payload_rejection($e)) {
            return get_string('error_service_payload_rejected', 'local_assign_ai');
        }

        $trusted = ['local_assign_ai', 'aiprovider_datacurso'];
        if (
            $e instanceof \moodle_exception
            && in_array($e->module, $trusted, true)
            && get_string_manager()->string_exists($e->errorcode, $e->module)
        ) {
            return get_string($e->errorcode, $e->module, $e->a ?? null);
        }

        return get_string('error_generic', 'local_assign_ai');
    }

    /**
     * Record a processing failure in the AI log.
     *
     * Always emits a developer debugging message and, when possible, persists the failure
     * to the pending record so it shows up in the AI history report (status = failed +
     * errormessage). This method never throws.
     *
     * @param \Throwable $e The error that occurred.
     * @param int|null $pendingid Existing pending record to mark as failed, if known.
     * @param stdClass|null $recorddata Data to create a failed record when none exists yet
     *                                  (courseid, assignmentid, userid, title, ...).
     * @param string|null $stored Value to keep instead of the error text, such as a skipped files notice.
     * @return void
     */
    public static function register_failure(
        \Throwable $e,
        ?int $pendingid = null,
        ?stdClass $recorddata = null,
        ?string $stored = null
    ): void {
        // Full technical detail goes to the developer log only (protected).
        debugging('local_assign_ai processing failure: ' . $e->getMessage(), DEBUG_DEVELOPER);

        // The stored message is teacher-facing (history report, progress bar), so use a
        // sanitised version that never leaks provider/network/internal detail.
        $uimessage = $stored ?? self::ui_error_message($e);

        // Retrying cannot fix these: exhaust the automatic retries so the retry task skips the
        // record and the grader is notified right away.
        $terminal = self::is_non_retryable($e);
        $maxretries = \local_assign_ai\task\retry_failed_submissions::MAX_RETRIES;

        try {
            if ($pendingid) {
                $update = [
                    'status' => self::STATUS_FAILED,
                    'errormessage' => $uimessage,
                ];
                if ($terminal) {
                    $update['retries'] = $maxretries;
                }
                self::update_pending_submission($pendingid, $update);
                self::maybe_notify_grading_failure($pendingid);
            } else if ($recorddata !== null) {
                $recorddata->status = self::STATUS_FAILED;
                $recorddata->errormessage = $uimessage;
                if ($terminal) {
                    $recorddata->retries = $maxretries;
                }
                if (!empty($recorddata->submissionid)) {
                    $newid = self::upsert_attempt_record($recorddata);
                } else {
                    $newid = self::create_pending_submission($recorddata);
                }
                if ($terminal) {
                    self::maybe_notify_grading_failure($newid);
                }
            }
        } catch (\Throwable $inner) {
            debugging('local_assign_ai could not persist failure: ' . $inner->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Notifies the configured grader when a record fails with its retries exhausted.
     *
     * The automatic retry policy ({@see \local_assign_ai\task\retry_failed_submissions})
     * stops selecting a record once it reaches MAX_RETRIES, so a failure registered at
     * that point is final and the grader must be told. Earlier failures stay silent
     * because a retry is still coming.
     *
     * @param int $pendingid Pending record id just marked as failed.
     * @return void
     */
    private static function maybe_notify_grading_failure(int $pendingid): void {
        global $DB;

        $record = $DB->get_record('local_assign_ai_pending', ['id' => $pendingid]);
        if (!$record || (int) $record->retries < \local_assign_ai\task\retry_failed_submissions::MAX_RETRIES) {
            return;
        }

        self::notify_grader($record, 'gradingfailed_subject', 'gradingfailed_body');
    }

    /**
     * Sends a notification about a pending record to the grader configured for its assignment.
     *
     * @param stdClass $record Pending record.
     * @param string $subjectkey Lang string key (local_assign_ai) for the subject; receives the title.
     * @param string $bodykey Lang string key (local_assign_ai) for the body; receives assignment/student/error.
     * @return void
     */
    private static function notify_grader(stdClass $record, string $subjectkey, string $bodykey): void {
        [$course, $cm] = get_course_and_cm_from_cmid($record->assignmentid, 'assign');
        $config = assignment_config::get((int) $cm->instance);
        if (empty($config) || empty($config->graderid)) {
            return;
        }

        $grader = \core_user::get_user($config->graderid);
        $student = \core_user::get_user($record->userid);
        if (!$grader || $grader->deleted) {
            return;
        }

        $a = (object) [
            'assignment' => $record->title,
            'student' => $student ? fullname($student) : $record->userid,
            'error' => request_limit::reason_text($record->errormessage, $record),
        ];

        $message = new \core\message\message();
        $message->component = 'local_assign_ai';
        $message->name = 'gradingfailed';
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $grader;
        $message->subject = get_string($subjectkey, 'local_assign_ai', $record->title);
        $message->fullmessage = get_string($bodykey, 'local_assign_ai', $a);
        $message->fullmessageformat = FORMAT_PLAIN;
        $message->fullmessagehtml = '';
        $message->smallmessage = $message->subject;
        $message->notification = 1;
        $message->contexturl = (new \moodle_url('/local/assign_ai/history.php', ['id' => $record->assignmentid]))->out(false);
        $message->contexturlname = get_string('logdetails', 'local_assign_ai');
        $message->courseid = $course->id;

        message_send($message);
    }

    /**
     * Queue an AI review for a single pending record as an ad-hoc task.
     *
     * Marks the record as queued and schedules {@see \local_assign_ai\task\process_review_submission},
     * which moves it to processing and runs the review asynchronously.
     *
     * @param int $cmid Assignment course module id.
     * @param int $courseid Course id.
     * @param int $userid Student user id.
     * @param int $pendingid Pending record id to (re)process.
     * @param bool $resetretries When true, reset the auto-retry counter (manual retries).
     * @param int|null $reviewerid Teacher who triggered the review (consumption/rate-limit owner).
     * @return void
     */
    public static function queue_ai_review(
        int $cmid,
        int $courseid,
        int $userid,
        int $pendingid,
        bool $resetretries = false,
        ?int $reviewerid = null
    ): void {
        // A new queueing clears the previous error (a queued row with a text means waiting for the request limit).
        $update = ['status' => self::STATUS_QUEUED, 'errormessage' => null];
        if ($resetretries) {
            $update['retries'] = 0;
        }
        self::update_pending_submission($pendingid, $update);

        $task = new \local_assign_ai\task\process_review_submission();
        $task->set_custom_data([
            'cmid' => $cmid,
            'courseid' => $courseid,
            'userid' => $userid,
            'pendingid' => $pendingid,
            // Teacher who triggered the review (for per-teacher consumption/rate limit).
            'reviewerid' => $reviewerid,
        ]);
        \core\task\manager::queue_adhoc_task($task);
    }

    /**
     * Retrieves the file attachments for the current submission encoded as base64.
     *
     * Reads files from the assignsubmission_file plugin area and returns them
     * ready to be included in the AI service payload.
     *
     * @return array Array of ['filename', 'mimetype', 'content_base64'] entries.
     * @throws \moodle_exception When the total size of the files exceeds the configured limit.
     */
    private function get_submission_files(): array {
        if (!$this->submission) {
            return [];
        }

        $files = skipped_files::submission_files((int) $this->assign->get_course_module()->id, (int) $this->submission->id);
        $this->sentfiles = $files;

        // Guard against payloads the AI service or the proxy in front of it would reject (HTTP 413/400):
        // check the stored sizes before reading any content into memory. The per-file check goes
        // first so the teacher gets the most specific message.
        $filelimit = self::MAX_FILE_MB * 1048576;
        $total = 0;
        foreach ($files as $file) {
            $size = (int) $file->get_filesize();
            if ($size > $filelimit) {
                throw new \moodle_exception('error_file_too_large', 'local_assign_ai', '', (object) [
                    'file' => $file->get_filename(),
                    'size' => format_float($size / 1048576, 1, true, true),
                    'limit' => format_float($filelimit / 1048576, 1, true, true),
                ]);
            }
            $total += $size;
        }
        $limit = self::MAX_TOTAL_MB * 1048576;
        if ($total > $limit) {
            throw new \moodle_exception('error_payload_too_large', 'local_assign_ai', '', (object) [
                'limit' => format_float($limit / 1048576, 1, true, true),
                'total' => format_float($total / 1048576, 1, true, true),
            ]);
        }

        $result = [];
        foreach ($files as $file) {
            $result[] = [
                'filename'       => $file->get_filename(),
                'mimetype'       => $file->get_mimetype(),
                'content_base64' => base64_encode($file->get_content()),
            ];
        }
        return $result;
    }

    /**
     * Value that records what the teacher has to check by hand, or null when there is nothing.
     *
     * With an error, only a work flagged for manual grading keeps the notice together with its reason.
     *
     * @param array $response Normalised client response.
     * @param \Throwable|null $error Failure of the review, if any.
     * @return string|null
     */
    private function review_notice(array $response, ?\Throwable $error = null): ?string {
        $errorcode = '';
        if ($error !== null) {
            if (empty($response['needs_review']) || !($error instanceof \moodle_exception)) {
                return null;
            }
            $errorcode = $error->errorcode;
        }
        return review_notice::stored_value($this->sentfiles, $response, $errorcode);
    }

    /**
     * Retrieves the onlinetext content for a given submission.
     *
     * @param stdClass $submission Submission record from {assign_submission}.
     * @return string The submission text or empty string if none.
     */
    public static function get_submission_text(stdClass $submission): string {
        global $DB;
        $submissioncontent = '';
        $onlinetext = $DB->get_record('assignsubmission_onlinetext', ['submission' => $submission->id]);
        if ($onlinetext && !empty($onlinetext->onlinetext)) {
            $submissioncontent = $onlinetext->onlinetext;
        }
        return $submissioncontent;
    }

    /**
     * Build payload for AI service.
     *
     * @return array The payload array.
     */
    private function build_payload(): array {
        $course = $this->assign->get_course();
        $assignment = $this->assigninstance;
        $config = assignment_config::get_effective((int)$assignment->id);

        $advancedgrading = advanced_grading::get_definition_json($this->assign);
        $rubric = null;
        $assessmentguide = null;

        if ($advancedgrading) {
            if ($advancedgrading['method'] === 'rubric') {
                $rubric = $advancedgrading['data'];
            } else if ($advancedgrading['method'] === 'guide') {
                $assessmentguide = $advancedgrading['data'];
            }
        }

        // For scale assignments assign->grade is negative (-scaleid); send the number of
        // scale points so the AI returns a value in [1..N] instead of a meaningless negative.
        $maxgrade = (int) $assignment->grade;
        if ($maxgrade < 0) {
            $maxgrade = count(advanced_grading::get_grade_menu($this->assign));
        }

        return [
            'course_id' => $course->id,
            'course' => $course->fullname,
            'assignment_title' => $assignment->name,
            'assignment_description' => $assignment->intro,
            'assignment_activity_instructions' => $assignment->activity ?? '',
            'rubric' => $rubric,
            'assessment_guide' => $assessmentguide,
            // Consumer for consumption/rate-limit: teacher who triggered the manual review →
            // configured graderid (autograde) → student (last resort, avoids null).
            'userid' => (string) $this->get_charged_userid(),
            'student_name' => fullname($this->user),
            'submission_assign' => self::get_submission_text($this->submission),
            'submission_files' => $this->get_submission_files(),
            // Names the service must hide inside the files; dropped at the boundary when there are none.
            'redaction_terms' => redaction_terms::for_user($this->user),
            'maximum_grade' => $maxgrade,
            'prompt' => $config->prompt,
            'lang' => $config->lang,
        ];
    }
}
