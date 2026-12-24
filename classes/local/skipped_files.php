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
 * Attachments of a submission and the ones the AI service says it could not read, see {@see review_notice}.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class skipped_files {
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
     * Sent files that the service reports as skipped; anything else it reports is ignored.
     *
     * Files are matched by their number (attachment-<n>), since the service may change the extension of a
     * converted file.
     *
     * @param mixed $reported Value of skipped_files in the response.
     * @param array $sent File entries of the request.
     * @return string[] Names as they were sent.
     */
    public static function reported(mixed $reported, array $sent): array {
        if (!is_array($reported)) {
            return [];
        }
        $stems = [];
        foreach (array_filter($reported, 'is_string') as $name) {
            $stems[] = pathinfo($name, PATHINFO_FILENAME);
        }
        return array_values(array_filter(
            array_column($sent, 'filename'),
            static fn(string $name): bool => in_array(pathinfo($name, PATHINFO_FILENAME), $stems, true)
        ));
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
}
