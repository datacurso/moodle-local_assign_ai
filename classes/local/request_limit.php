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

/**
 * Handling of the AI provider request limit (milestone 529).
 *
 * The AI provider counts every request of a user before it leaves the site and refuses it with the
 * `error_ratelimit_exceeded` error once the limit of the service is reached. This class lets the
 * plugin tell that refusal apart from a real failure, find out when the user may try again, and
 * charge the request to the right person.
 *
 * Who is charged: the provider charges the numeric `userid` the payload names, otherwise the current
 * user. The plugin must not send a numeric id (the payload carries a pseudonym, LAA-PRIV-004), and
 * in cron the current user is the administrator, so the whole site would share one quota.
 * {@see run_as()} makes the teacher (or the configured grader) the current user only while the
 * request is counted and sent; nothing that identifies the person leaves the site.
 *
 * @package    local_assign_ai
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class request_limit {
    /** Service id the provider counts the requests of this plugin under. */
    public const SERVICE = 'local_assign_ai';

    /** Provider error code of a refused request. */
    public const ERROR_CODE = 'error_ratelimit_exceeded';

    /** Provider error code of a request refused because the user already has one in flight. */
    public const IN_PROGRESS_CODE = 'error_request_in_progress';

    /** Seconds to wait when a request in progress does not tell when it may be tried again. */
    public const IN_PROGRESS_WAIT = MINSECS;

    /** Provider error code of a request refused because the request counter of the service could not decide. */
    public const UNAVAILABLE_CODE = 'request_limit_unavailable';

    /** Seconds to wait when the request counter of the service could not decide; the service gives no moment. */
    public const UNAVAILABLE_WAIT = 5 * MINSECS;

    /** Fewest seconds ahead a moment given by the service is trusted. */
    public const MIN_WAIT = 30;

    /** Most seconds ahead a moment given by the service is trusted. */
    public const MAX_WAIT = DAYSECS;

    /** Seconds to wait when the service does not tell when the window ends. */
    public const FALLBACK_WAIT = 15 * MINSECS;

    /** Times one piece of work is put back for the reset before it is reported as failed. */
    public const MAX_WAITS = 12;

    /** @var string Start of the value a pending row stores while it waits for the limit, followed by the unix time. */
    private const WAIT_REASON_PREFIX = 'limitwait:';

    /**
     * Whether an error is the provider refusing a request because of the request limit, a request in progress or a
     * request counter that could not decide.
     *
     * A license over its site limit and a signature that was not accepted are not here: they do not pass with time.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_refusal(\Throwable $e): bool {
        return self::is_limit($e) || self::is_passing($e);
    }

    /**
     * Whether an error is a refusal that passes with a short wait: a request in progress, or a request counter that
     * could not decide. Nothing was done, so the teachers are not told.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_passing(\Throwable $e): bool {
        return self::is_in_progress($e) || self::is_unavailable($e);
    }

    /**
     * Whether an error is the provider refusing a request because the request counter of the service could not decide.
     *
     * The provider raises this refusal under the code of its generic HTTP error, so it is told apart by its class too.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_unavailable(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && ($e->errorcode === self::UNAVAILABLE_CODE
                || $e instanceof \aiprovider_datacurso\local\request_limit_unavailable);
    }

    /**
     * Whether an error is the provider refusing a request because the request limit was reached.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    private static function is_limit(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && $e->errorcode === self::ERROR_CODE;
    }

    /**
     * Whether an error is the provider refusing a request because the user already has one in flight.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_in_progress(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && $e->errorcode === self::IN_PROGRESS_CODE;
    }

    /**
     * Moment the service said the user may try again, or 0 when it is missing or out of range.
     *
     * A moment less than MIN_WAIT or more than MAX_WAIT seconds ahead (a past, zero, negative or absurd
     * value from a broken or hostile service) is not trusted.
     *
     * @param \Throwable $e The error.
     * @param int $now Current time.
     * @return int Unix time.
     */
    private static function service_reset_time(\Throwable $e, int $now): int {
        if (!property_exists($e, 'resetat') || !is_int($e->resetat)) {
            return 0;
        }
        $resetat = $e->resetat;
        if ($resetat < $now + self::MIN_WAIT || $resetat > $now + self::MAX_WAIT) {
            return 0;
        }
        return $resetat;
    }

    /**
     * Moment a refused user may try again, or null when the error is not a limit refusal.
     *
     * @param \Throwable $e The error.
     * @param int $userid User the request was charged to.
     * @param int|null $now Current time, for tests.
     * @return int|null Unix time, always in the future.
     */
    public static function refusal_reset_time(\Throwable $e, int $userid, ?int $now = null): ?int {
        if (!self::is_refusal($e)) {
            return null;
        }
        $now ??= time();
        $servicereset = self::service_reset_time($e, $now);
        if (self::is_in_progress($e)) {
            return $servicereset > 0 ? $servicereset : $now + self::IN_PROGRESS_WAIT;
        }
        if (self::is_unavailable($e)) {
            return $now + self::UNAVAILABLE_WAIT;
        }
        if ($servicereset > 0) {
            return $servicereset;
        }
        return $now + self::FALLBACK_WAIT;
    }

    /**
     * Run a call that reaches the AI provider as the user the request must be charged to.
     *
     * @param int $userid User to charge, 0 or unknown keeps the current user.
     * @param callable $call The call.
     * @return mixed What the call returns.
     */
    public static function run_as(int $userid, callable $call): mixed {
        global $USER;

        $charged = $userid > 0 && (int) ($USER->id ?? 0) !== $userid
            ? \core_user::get_user($userid, '*', IGNORE_MISSING)
            : null;
        if (!$charged || !empty($charged->deleted)) {
            return $call();
        }

        $original = $USER;
        $USER = $charged;
        try {
            return $call();
        } finally {
            $USER = $original;
        }
    }

    /**
     * What a pending row stores while it waits for the request limit: the moment, not a text.
     *
     * The text depends on who reads it, so it is built when it is shown, see {@see self::reason_text()}.
     *
     * @param int $resetat Unix time the work is tried again.
     * @return string
     */
    public static function wait_reason(int $resetat): string {
        return self::WAIT_REASON_PREFIX . $resetat;
    }

    /**
     * The text of the error of a pending row, in the language and time zone of the current user.
     *
     * A row that waits for the limit stores {@see self::wait_reason()} and a row with attachments the AI could
     * not read stores {@see review_notice::stored_value()}; any other value (an error text, or a
     * waiting reason stored as text by an earlier version) is returned as it is.
     *
     * @param string|null $stored Value of the errormessage field.
     * @param \stdClass|null $record Row of the value, to name the files of its submission.
     * @return string
     */
    public static function reason_text(?string $stored, ?\stdClass $record = null): string {
        $stored = (string) $stored;
        if (preg_match('/^' . preg_quote(self::WAIT_REASON_PREFIX, '/') . '(\d{1,12})$/', $stored, $matches)) {
            return get_string('limitwait_status', 'local_assign_ai', self::describe_retry_time((int) $matches[1]));
        }
        return review_notice::text($stored, $record) ?? $stored;
    }

    /**
     * The moment the work is tried again, ready to be placed inside a sentence.
     *
     * The AI Provider words it relative to now ("today at ...", "tomorrow at ...", "on Monday 21 December at ...")
     * without the year, in the current language. A provider without that helper gets "after <date and time>".
     *
     * @param int $time Unix time.
     * @param \stdClass|null $user User whose time zone is used, the current user by default.
     * @return string
     */
    private static function describe_retry_time(int $time, ?\stdClass $user = null): string {
        $timezone = $user ? \core_date::get_user_timezone($user) : 99;
        if (class_exists(\aiprovider_datacurso\local\reset_time::class)) {
            return \aiprovider_datacurso\local\reset_time::format($time, null, $timezone);
        }
        return get_string(
            'limitwait_after',
            'local_assign_ai',
            userdate($time, get_string('strftimedatetime', 'langconfig'), $timezone)
        );
    }

    /**
     * Notify a user, once per window, that work was put on hold by the request limit.
     *
     * One notice per activity until the window ends, so a class submitting at once sends one message.
     *
     * @param int $recipientid Teacher to tell.
     * @param int $cmid Assignment course module id.
     * @param string $title Assignment name.
     * @param int $resetat Moment the work is tried again.
     * @return bool Whether a message was sent.
     */
    public static function notify_once(int $recipientid, int $cmid, string $title, int $resetat): bool {
        $recipient = $recipientid > 0 ? \core_user::get_user($recipientid) : null;
        if (!$recipient || $recipient->deleted || !self::claim_notice('limitnotice_' . $cmid, $resetat)) {
            return false;
        }

        // The notice is written in the language and time zone of its recipient, not of the process that sends it.
        $previouslang = force_current_language((string) ($recipient->lang ?? ''));
        try {
            $subject = get_string('limitwait_subject', 'local_assign_ai', $title);
            $body = get_string('limitwait_body', 'local_assign_ai', (object) [
                'assignment' => $title,
                'when' => self::describe_retry_time($resetat, $recipient),
            ]);
            $linkname = get_string('limitwait_link', 'local_assign_ai');
        } finally {
            force_current_language($previouslang);
        }

        $message = new \core\message\message();
        $message->component = 'local_assign_ai';
        // The existing provider is reused: a new one needs a plugin upgrade to be registered.
        $message->name = 'gradingfailed';
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $recipient;
        $message->subject = $subject;
        $message->fullmessage = $body;
        $message->fullmessageformat = FORMAT_PLAIN;
        $message->fullmessagehtml = '';
        $message->smallmessage = $message->subject;
        $message->notification = 1;
        $message->contexturl = (new \moodle_url('/local/assign_ai/history.php', ['id' => $cmid]))->out(false);
        $message->contexturlname = $linkname;
        message_send($message);
        return true;
    }

    /**
     * How many times an ad-hoc task was already put back because of the request limit.
     *
     * @param \core\task\adhoc_task $task The running task.
     * @return int
     */
    public static function waits_of(\core\task\adhoc_task $task): int {
        $data = $task->get_custom_data();
        return max(0, (int) (is_object($data) ? ($data->limitwaits ?? 0) : ($data['limitwaits'] ?? 0)));
    }

    /**
     * Queue a copy of an ad-hoc task to run when the request limit window ends.
     *
     * The running task ends normally, so Moodle does not count a failure or retry it with growing waits
     * inside the closed window.
     *
     * @param \core\task\adhoc_task $task The running task.
     * @param int $resetat Unix time the window ends.
     * @return void
     */
    public static function put_back(\core\task\adhoc_task $task, int $resetat): void {
        $data = (object) (array) $task->get_custom_data();
        $data->limitwaits = self::waits_of($task) + 1;

        $copy = new $task();
        $copy->set_custom_data($data);
        $copy->set_component('local_assign_ai');
        if ($task->get_userid()) {
            $copy->set_userid($task->get_userid());
        }
        $copy->set_next_run_time($resetat);
        \core\task\manager::queue_adhoc_task($copy);
    }

    /**
     * Claim the right to send the notice of a window: true for the first process only.
     *
     * Several cron processes refuse at the same moment, so the check and the mark run under a lock and the mark
     * is read from the database, not from the configuration cache the processes loaded when they started.
     *
     * @param string $key Config name that holds the end of the window already notified.
     * @param int $resetat End of the current window.
     * @return bool
     */
    private static function claim_notice(string $key, int $resetat): bool {
        global $DB;

        $lock = \core\lock\lock_config::get_lock_factory('local_assign_ai')->get_lock($key, 10);
        if (!$lock) {
            return false;
        }
        try {
            $notified = (int) $DB->get_field('config_plugins', 'value', ['plugin' => 'local_assign_ai', 'name' => $key]);
            if ($notified > time()) {
                return false;
            }
            set_config($key, $resetat, 'local_assign_ai');
            return true;
        } finally {
            $lock->release();
        }
    }
}
