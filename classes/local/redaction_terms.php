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

    /**
     * Terms to redact for a user, without duplicates (ignoring case) and longest first.
     *
     * @param \stdClass $user User record with the name fields.
     * @return string[]
     */
    public static function for_user(\stdClass $user): array {
        $firstname = trim((string) ($user->firstname ?? ''));
        $lastname = trim((string) ($user->lastname ?? ''));
        $candidates = [fullname($user), $firstname . ' ' . $lastname, $lastname . ' ' . $firstname, $firstname, $lastname];
        foreach (\core_user\fields::get_name_fields() as $field) {
            $candidates[] = (string) ($user->$field ?? '');
        }

        $terms = [];
        foreach ($candidates as $candidate) {
            $term = trim($candidate);
            $length = \core_text::strlen($term);
            if ($length < self::MIN_LENGTH) {
                continue;
            }
            $key = \core_text::strtolower($term);
            $terms += [$key => $term];
        }
        $terms = array_values($terms);
        usort($terms, static function (string $first, string $second): int {
            return \core_text::strlen($second) <=> \core_text::strlen($first);
        });
        return $terms;
    }
}
