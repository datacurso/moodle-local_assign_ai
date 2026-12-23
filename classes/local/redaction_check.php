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
 * Checks what the service says about hiding the names of the student.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class redaction_check {
    /** @var int Hidden matches accepted whatever the length of the work. */
    private const BASE_ALLOWANCE = 10;

    /** @var int One more hidden match is accepted for each this many characters of work. */
    private const CHARS_PER_MATCH = 200;

    /** @var int Characters counted for each document the AI read, whose text the site does not know. */
    private const CHARS_PER_DOCUMENT = 3000;

    /**
     * Whether terms were sent and the service did not confirm that it applied them.
     *
     * @param array $payload Payload sent.
     * @param array $response Raw response.
     * @return bool
     */
    public static function names_not_hidden(array $payload, array $response): bool {
        return !empty($payload['redaction_terms']) && ($response['redaction_applied'] ?? null) !== true;
    }

    /**
     * Whether the service hid far more than the length of the work explains, for example because a name is
     * also a common word: more than 10 matches plus one per 200 characters. The online text and plain text
     * files count their characters; any other file the AI read counts as 3000.
     *
     * @param array $payload Payload sent.
     * @param array $response Raw response.
     * @param string[] $skipped Sent names of the files the AI did not read.
     * @return bool
     */
    public static function over_redacted(array $payload, array $response, array $skipped): bool {
        $count = $response['redaction_count'] ?? 0;
        if (empty($payload['redaction_terms']) || !is_numeric($count)) {
            return false;
        }
        $chars = \core_text::strlen(trim(strip_tags((string) ($payload['submission_assign'] ?? ''))));
        foreach ($payload['submission_files'] ?? [] as $file) {
            if (in_array($file['filename'] ?? '', $skipped, true)) {
                continue;
            }
            $isplain = str_starts_with((string) ($file['mimetype'] ?? ''), 'text/');
            $bytes = intdiv(strlen((string) ($file['content_base64'] ?? '')) * 3, 4);
            $chars += $isplain ? $bytes : self::CHARS_PER_DOCUMENT;
        }
        return (int) $count > self::BASE_ALLOWANCE + intdiv($chars, self::CHARS_PER_MATCH);
    }
}
