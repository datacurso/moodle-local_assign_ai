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
 * What the teacher has to check by hand in a finished review, kept in the errormessage field of its row.
 *
 * The stored value names no file, person or activity: it keeps flags and, for each file the AI could not
 * read, its position and content hash. The text is written when it is shown, from the activity and the
 * submission of the row itself, in the language of the reader.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class review_notice {
    /** @var string Flag of attachments the AI did not read. */
    private const FLAG_FILES = 'f';

    /** @var string Flag of a review the service made without confirming that the names were hidden. */
    private const FLAG_NAMES = 'n';

    /** @var string Flag of a work the service hid too much of. */
    private const FLAG_OVERREDACTED = 'o';

    /** @var int Characters of the content hash kept to recognise a file. */
    private const HASH_LENGTH = 12;

    /** @var string Shape of a stored value: error code, flags and files. */
    private const PATTERN = '/^reviewnotice:(?<error>[a-z_]*):(?<flags>[fno]*):(?<files>[0-9a-f,-]*)$/';

    /** @var string Shape written by earlier builds; the activity and submission it carries are ignored. */
    private const LEGACY_PATTERN = '/^skippedfiles:\d+:\d+:(?<error>[a-z_]*):(?<files>[0-9a-f,-]*)$/';

    /**
     * Value to keep in the pending row, or null when there is nothing to tell.
     *
     * @param \stored_file[] $files Files sent, in the order sent.
     * @param array $response Normalised client response.
     * @param string $errorcode Error of the plugin that goes with the notice, if the review failed.
     * @return string|null
     */
    public static function stored_value(array $files, array $response, string $errorcode = ''): ?string {
        $references = [];
        $skipped = $response['skipped_files'] ?? [];
        foreach ($skipped as $name) {
            if (!preg_match('/^attachment-(\d+)/', $name, $matches)) {
                continue;
            }
            $file = $files[(int) $matches[1] - 1] ?? null;
            if ($file) {
                $references[] = $matches[1] . '-' . substr($file->get_contenthash(), 0, self::HASH_LENGTH);
            }
        }
        $flags = $skipped || !empty($response['unread_attachments']) ? self::FLAG_FILES : '';
        $flags .= empty($response['names_not_hidden']) ? '' : self::FLAG_NAMES;
        $flags .= empty($response['over_redacted']) ? '' : self::FLAG_OVERREDACTED;
        if ($flags === '') {
            return null;
        }
        return 'reviewnotice:' . $errorcode . ':' . $flags . ':' . implode(',', $references);
    }

    /**
     * Whether the AI did not see the whole work, so that it cannot be approved together with others.
     *
     * @param string|null $stored Value of the errormessage field.
     * @return bool
     */
    public static function blocks_bulk_approval(?string $stored): bool {
        $flags = self::parse((string) $stored)['flags'] ?? '';
        return str_contains($flags, self::FLAG_FILES) || str_contains($flags, self::FLAG_OVERREDACTED);
    }

    /**
     * Whether the review was made without the confirmation that the names were hidden.
     *
     * @param string|null $stored Value of the errormessage field.
     * @return bool
     */
    public static function names_not_hidden(?string $stored): bool {
        return str_contains(self::parse((string) $stored)['flags'] ?? '', self::FLAG_NAMES);
    }

    /**
     * Text of a stored value in the current language, or null when the value is something else.
     *
     * @param string $stored Value of the errormessage field.
     * @param \stdClass|null $record Row the value belongs to, with assignmentid and submissionid; without
     *                               them the files are called by their neutral names.
     * @return string|null
     */
    public static function text(string $stored, ?\stdClass $record = null): ?string {
        $parsed = self::parse($stored);
        if ($parsed === null) {
            return null;
        }
        $texts = [];
        if ($parsed['error'] !== '') {
            $texts[] = get_string($parsed['error'], 'local_assign_ai');
        }
        if (str_contains($parsed['flags'], self::FLAG_FILES)) {
            $texts[] = self::files_notice($parsed['files'], $record);
        }
        if (str_contains($parsed['flags'], self::FLAG_NAMES)) {
            $texts[] = get_string('namesnothidden_notice', 'local_assign_ai');
        }
        if (str_contains($parsed['flags'], self::FLAG_OVERREDACTED)) {
            $texts[] = get_string('overredacted_notice', 'local_assign_ai');
        }
        return implode(' ', $texts);
    }

    /**
     * The English error text behind a stored value, used to classify failures.
     *
     * @param string $stored Value of the errormessage field.
     * @return string The error text, or the value itself when it is not a stored notice with an error.
     */
    public static function english_error(string $stored): string {
        $error = self::parse($stored)['error'] ?? '';
        if ($error === '') {
            return $stored;
        }
        return get_string_manager()->get_string($error, 'local_assign_ai', null, 'en');
    }

    /**
     * Parts of a stored value, or null when it is not one.
     *
     * @param string $stored Value of the errormessage field.
     * @return array|null Keys error, flags and files.
     */
    private static function parse(string $stored): ?array {
        if (preg_match(self::PATTERN, $stored, $matches)) {
            return $matches;
        }
        if (preg_match(self::LEGACY_PATTERN, $stored, $matches)) {
            return $matches + ['flags' => self::FLAG_FILES];
        }
        return null;
    }

    /**
     * Notice naming the referenced files, or a generic one when there is no reference.
     *
     * @param string $references Comma separated references, possibly empty.
     * @param \stdClass|null $record Row the references belong to.
     * @return string
     */
    private static function files_notice(string $references, ?\stdClass $record): string {
        if ($references === '') {
            return get_string('skippedfiles_generic', 'local_assign_ai');
        }
        $files = [];
        if (!empty($record->assignmentid) && !empty($record->submissionid)) {
            $files = skipped_files::submission_files((int) $record->assignmentid, (int) $record->submissionid);
        }
        $names = [];
        foreach (explode(',', $references) as $reference) {
            [$position, $hash] = explode('-', $reference . '-');
            $file = $files[(int) $position - 1] ?? null;
            $same = $file && $hash !== '' && str_starts_with($file->get_contenthash(), $hash);
            // The neutral name when the submission changed since it was sent.
            $names[] = $same ? $file->get_filename() : 'attachment-' . $position;
        }
        return get_string('skippedfiles_notice', 'local_assign_ai', implode(', ', $names));
    }
}
