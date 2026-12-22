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
 * Names of a student that the AI service must hide inside the attached files.
 *
 * The terms are only the student's names: they travel with the request so the service can redact the
 * attachments, and they are never logged or stored by the plugin.
 *
 * @package     local_assign_ai
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class redaction_terms {
    /** @var int Shortest term worth redacting: a single letter would blank out ordinary text. */
    private const MIN_LENGTH = 2;

    /** @var int Longest term the service reads. */
    private const MAX_LENGTH = 200;

    /** @var int Number of terms the service reads. */
    private const MAX_TERMS = 50;

    /** @var string[] Words of a name that are not a name on their own. */
    private const PARTICLES = ['de', 'del', 'la', 'las', 'los', 'y', 'da', 'do', 'dos', 'das', 'van', 'von'];

    /** @var string Scripts in which a full name is usually written without a space. */
    private const UNSPACED = '/[\x{0e00}-\x{0eff}\x{3040}-\x{30ff}\x{3400}-\x{9fff}\x{ac00}-\x{d7af}\x{f900}-\x{faff}]/u';

    /**
     * Terms to redact for a user, without duplicates (ignoring case) and longest first.
     *
     * The full name in both orders, each name field, and each word and hyphen part of each field. When the
     * service limit is reached the full forms and whole fields are the ones kept.
     *
     * @param \stdClass $user User record with the name fields.
     * @return string[]
     */
    public static function for_user(\stdClass $user): array {
        $firstname = trim((string) ($user->firstname ?? ''));
        $lastname = trim((string) ($user->lastname ?? ''));
        $candidates = [fullname($user), $firstname . ' ' . $lastname, $lastname . ' ' . $firstname];
        if (preg_match(self::UNSPACED, $firstname . $lastname)) {
            $candidates[] = $lastname . $firstname;
            $candidates[] = $firstname . $lastname;
        }

        $fields = [$firstname, $lastname];
        foreach (\core_user\fields::get_name_fields() as $field) {
            $fields[] = trim((string) ($user->$field ?? ''));
        }
        $candidates = array_merge($candidates, $fields, self::parts($fields));

        $terms = [];
        foreach ($candidates as $candidate) {
            $term = trim($candidate);
            $length = \core_text::strlen($term);
            if ($length < self::MIN_LENGTH || $length > self::MAX_LENGTH) {
                continue;
            }
            $terms += [\core_text::strtolower($term) => $term];
        }
        $terms = array_slice(array_values($terms), 0, self::MAX_TERMS);
        usort($terms, static function (string $first, string $second): int {
            return \core_text::strlen($second) <=> \core_text::strlen($first);
        });
        return $terms;
    }

    /**
     * Words and hyphen parts of the name fields, particles excepted.
     *
     * @param string[] $fields Values of the name fields.
     * @return string[]
     */
    private static function parts(array $fields): array {
        $parts = [];
        foreach ($fields as $field) {
            foreach (['/\s+/u', '/[\s\-\x{2010}\x{2011}]+/u'] as $separator) {
                foreach (preg_split($separator, $field, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
                    if (!in_array(\core_text::strtolower($part), self::PARTICLES, true)) {
                        $parts[] = $part;
                    }
                }
            }
        }
        return $parts;
    }
}
