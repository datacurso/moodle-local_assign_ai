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
 * Attachments the AI service could not read, remembered for the teacher without storing file names.
 *
 * The errormessage field of the pending row keeps the position and content hash of each file. The
 * file names are read from the submission when the notice is shown.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class skipped_files {
    /** @var string Prefix of a stored value. */
    private const PREFIX = 'skippedfiles:';

    /** @var int Characters of the content hash kept to recognise a file. */
    private const HASH_LENGTH = 12;

    /** @var string Shape of a stored value: course module, submission, error code and files. */
    private const PATTERN = '/^skippedfiles:(\d+):(\d+):([a-z_]*):((?:\d+-[0-9a-f]+(?:,\d+-[0-9a-f]+)*)?)$/';

    /**
     * Files of a submission, in the order in which they are sent to the AI service.
     *
     * @param int $cmid Assignment course module id.
     * @param int $submissionid Submission id.
     * @return \stored_file[]
     */
    public static function submission_files(int $cmid, int $submissionid): array {
        $context = \context_module::instance($cmid, IGNORE_MISSING);
        if (!$context) {
            return [];
        }
        $files = get_file_storage()->get_area_files(
            $context->id,
            'assignsubmission_file',
            'submission_files',
            $submissionid,
            'filepath, filename',
            false
        );
        return array_values($files);
    }

    /**
     * Names reported by the service that are names of files actually sent; anything else is ignored.
     *
     * @param mixed $reported Value of skipped_files in the response.
     * @param array $sent File entries of the request.
     * @return string[]
     */
    public static function reported(mixed $reported, array $sent): array {
        if (!is_array($reported)) {
            return [];
        }
        $names = array_filter($reported, 'is_string');
        $sentnames = array_column($sent, 'filename');
        return array_values(array_intersect($sentnames, $names));
    }

    /**
     * Whether the service reported skipped files but none of the reported names was actually sent.
     *
     * @param mixed $reported Value of skipped_files in the response.
     * @param array $sent File entries of the request.
     * @return bool
     */
    public static function only_unknown(mixed $reported, array $sent): bool {
        return !empty($reported) && !self::reported($reported, $sent);
    }

    /**
     * Whether a stored value says that the AI did not read every file.
     *
     * @param string|null $stored Value of the errormessage field.
     * @return bool
     */
    public static function is_notice(?string $stored): bool {
        return (bool) preg_match(self::PATTERN, (string) $stored);
    }

    /**
     * Value to keep in the pending row, or null when no file was skipped.
     *
     * @param int $cmid Assignment course module id.
     * @param int $submissionid Submission id.
     * @param \stored_file[] $files Files sent, in the order sent.
     * @param string[] $skipped Neutral names of the skipped files.
     * @param string $errorcode Error of the plugin that goes with the notice, if the review failed.
     * @param bool $unread Whether something was not read although it cannot be named.
     * @return string|null
     */
    public static function stored_value(
        int $cmid,
        int $submissionid,
        array $files,
        array $skipped,
        string $errorcode = '',
        bool $unread = false
    ): ?string {
        $references = [];
        foreach ($skipped as $name) {
            if (!preg_match('/^attachment-(\d+)/', $name, $matches)) {
                continue;
            }
            $file = $files[(int) $matches[1] - 1] ?? null;
            if ($file) {
                $references[] = $matches[1] . '-' . substr($file->get_contenthash(), 0, self::HASH_LENGTH);
            }
        }
        if (!$references && !$skipped && !$unread) {
            return null;
        }
        return self::PREFIX . implode(':', [$cmid, $submissionid, $errorcode, implode(',', $references)]);
    }

    /**
     * Text of a stored value in the current language, or null when the value is something else.
     *
     * @param string $stored Value of the errormessage field.
     * @return string|null
     */
    public static function text(string $stored): ?string {
        if (!preg_match(self::PATTERN, $stored, $matches)) {
            return null;
        }
        [, $cmid, $submissionid, $errorcode, $references] = $matches;
        $notice = self::notice((int) $cmid, (int) $submissionid, $references);
        if ($errorcode === '') {
            return $notice;
        }
        return get_string($errorcode, 'local_assign_ai') . ' ' . $notice;
    }

    /**
     * Notice naming the referenced files, or a generic one when there is no reference.
     *
     * @param int $cmid Assignment course module id.
     * @param int $submissionid Submission id.
     * @param string $references Comma separated references, possibly empty.
     * @return string
     */
    private static function notice(int $cmid, int $submissionid, string $references): string {
        if ($references === '') {
            return get_string('skippedfiles_generic', 'local_assign_ai');
        }
        $files = self::submission_files($cmid, $submissionid);
        $names = [];
        foreach (explode(',', $references) as $reference) {
            $names[] = self::file_name($files, $reference);
        }
        return get_string('skippedfiles_notice', 'local_assign_ai', implode(', ', $names));
    }

    /**
     * The English error text behind a stored value, used to classify failures.
     *
     * @param string $stored Value of the errormessage field.
     * @return string The error text, or the value itself when it is not a stored notice.
     */
    public static function english_error(string $stored): string {
        if (!preg_match(self::PATTERN, $stored, $matches) || $matches[3] === '') {
            return $stored;
        }
        return get_string_manager()->get_string($matches[3], 'local_assign_ai', null, 'en');
    }

    /**
     * Real name of a referenced file, or its neutral name when the submission changed since it was sent.
     *
     * @param \stored_file[] $files Current files of the submission.
     * @param string $reference Position and content hash.
     * @return string
     */
    private static function file_name(array $files, string $reference): string {
        [$position, $hash] = explode('-', $reference);
        $file = $files[(int) $position - 1] ?? null;
        if ($file && str_starts_with($file->get_contenthash(), $hash)) {
            return $file->get_filename();
        }
        return 'attachment-' . $position;
    }
}
