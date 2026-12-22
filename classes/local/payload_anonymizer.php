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
 * Payload anonymizer for local_assign_ai AI requests.
 *
 * @package     local_assign_ai
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_assign_ai\local;

/**
 * Outbound boundary of the plugin towards the AI provider.
 *
 * Every payload handed to the AI provider goes through {@see anonymize()}. The plugin owns
 * everything that is specific to its endpoint: the field allowlist ({@see ALLOWED_FIELDS}),
 * the neutral attachment names ({@see attachment_names}) and the student-name placeholder,
 * together with its restore in the AI reply. The only shared piece is the userid pseudonym,
 * obtained from the {@see userid_pseudonymiser} port resolved through the DI container:
 * production binds {@see provider_pseudonymiser}, which delegates to the AI provider's shared
 * helper so the whole Datacurso suite derives the same per-user token with one formula.
 * See _docs/privacy.md for the justification of each field.
 */
class payload_anonymizer {
    /**
     * Every field allowed to leave the site towards the AI provider.
     *
     * Any key not listed here is dropped before sending, so the outbound contract cannot grow
     * silently. Keep this list, the external location declared in the privacy provider and
     * _docs/privacy.md in sync: a test fails when a field is whitelisted but not declared.
     *
     * Minimisation (LAA-PRIV-004). The service needs only the following to grade and write feedback:
     * the submission (text and files), what the teacher wrote about the work (description,
     * instructions, rubric or marking guide, extra prompt), the maximum grade and the feedback
     * language. The userid is a pseudonym kept for per-user accounting and the student name is a
     * placeholder. The course and the assignment are not needed to grade, so the assignment id is not
     * sent at all (the service treats it as optional) and the course id, the course name and the
     * assignment name are replaced by neutral values (see {@see NEUTRAL_VALUES}), because the service
     * schema still requires those three keys.
     *
     * The attachments are sent under neutral names. When there is work of the student (files or
     * online text), the student's names travel too ({@see redaction_terms}), so the service can redact them.
     *
     * @var string[]
     */
    public const ALLOWED_FIELDS = [
        'course_id',
        'course',
        'assignment_title',
        'assignment_description',
        'assignment_activity_instructions',
        'rubric',
        'assessment_guide',
        'userid',
        'student_name',
        'submission_assign',
        'submission_files',
        'redaction_terms',
        'maximum_grade',
        'prompt',
        'lang',
    ];

    /** @var string Placeholder that replaces the student full name in the outbound payload. */
    private const STUDENT_NAME_PLACEHOLDER = '[STUDENT_NAME]';

    /**
     * Neutral value sent instead of the real course id, course name and assignment name.
     *
     * @var array<string, int|string>
     */
    private const NEUTRAL_VALUES = [
        'course_id' => 0,
        'course' => '[COURSE]',
        'assignment_title' => '[ASSIGNMENT]',
    ];

    /** @var string[] Neutralised text fields whose real value is restored in the AI reply. */
    private const RESTORABLE_FIELDS = ['course', 'assignment_title'];

    /**
     * Anonymize an outbound payload.
     *
     * Drops every key outside {@see ALLOWED_FIELDS}, replaces a numeric userid with the
     * site-scoped pseudonym of the bound {@see userid_pseudonymiser}, swaps the student
     * name for its placeholder (also inside the submission text), replaces the course and
     * assignment identity by neutral values, renames the attachments and drops the redaction terms
     * when there is no text and nothing is attached.
     *
     * @param array $payload Original payload.
     * @return array{payload: array, replacements: array<string, string>}
     */
    public static function anonymize(array $payload): array {
        $payload = array_intersect_key($payload, array_flip(self::ALLOWED_FIELDS));

        if (isset($payload['userid']) && is_numeric($payload['userid'])) {
            $payload['userid'] = \core\di::get(userid_pseudonymiser::class)->pseudonymise($payload['userid']);
        }

        $replacements = self::neutralise_course_and_assignment($payload);
        $payload = self::protect_attachments($payload);
        if (isset($payload['student_name']) && is_string($payload['student_name']) && $payload['student_name'] !== '') {
            $replacements[self::STUDENT_NAME_PLACEHOLDER] = $payload['student_name'];
            $payload['student_name'] = self::STUDENT_NAME_PLACEHOLDER;
            $payload = self::replace_name_in_submission_text($payload, $replacements[self::STUDENT_NAME_PLACEHOLDER]);
        }

        return [
            'payload' => $payload,
            'replacements' => $replacements,
        ];
    }

    /**
     * Give the attachments neutral names and keep the redaction terms only when the request carries work of
     * the student, as files or as online text.
     *
     * @param array $payload Payload being anonymized.
     * @return array
     */
    private static function protect_attachments(array $payload): array {
        $hasfiles = !empty($payload['submission_files']);
        if ($hasfiles) {
            $payload['submission_files'] = attachment_names::neutralise($payload['submission_files']);
        }
        $hastext = trim((string) ($payload['submission_assign'] ?? '')) !== '';
        if (!$hasfiles && !$hastext && array_key_exists('redaction_terms', $payload)) {
            $payload['redaction_terms'] = [];
        }
        return $payload;
    }

    /**
     * Replace the student full name written inside the submission text by the placeholder.
     *
     * The match ignores case and the amount of whitespace between the name parts. Other names are
     * left untouched, and a text that cannot be processed is sent unchanged.
     *
     * @param array $payload Payload being anonymized.
     * @param string $name Real full name of the student.
     * @return array The payload with the name replaced in the submission text.
     */
    private static function replace_name_in_submission_text(array $payload, string $name): array {
        $text = $payload['submission_assign'] ?? null;
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
        if (!is_string($text) || $text === '' || !is_array($parts) || $parts === []) {
            return $payload;
        }

        $quoted = array_map(static fn(string $part): string => preg_quote($part, '/'), $parts);
        $pattern = '/' . implode('\s+', $quoted) . '/iu';
        $replaced = preg_replace($pattern, self::STUDENT_NAME_PLACEHOLDER, $text);
        if (is_string($replaced)) {
            $payload['submission_assign'] = $replaced;
        }
        return $payload;
    }

    /**
     * Replace the course and assignment identity by neutral values.
     *
     * @param array $payload Payload being anonymized, changed in place.
     * @return array<string, string> Placeholder to original text map for the fields that can be restored.
     */
    private static function neutralise_course_and_assignment(array &$payload): array {
        $replacements = [];
        foreach (self::NEUTRAL_VALUES as $field => $neutral) {
            if (!array_key_exists($field, $payload)) {
                continue;
            }
            $original = $payload[$field];
            $payload[$field] = $neutral;
            if (in_array($field, self::RESTORABLE_FIELDS, true) && is_string($original) && $original !== '') {
                $replacements[$neutral] = $original;
            }
        }
        return $replacements;
    }

    /**
     * Restore anonymized placeholders in AI reply text.
     *
     * @param string $text AI reply text.
     * @param array $replacements Placeholder to original value map.
     * @return string
     */
    public static function deanonymize_text(string $text, array $replacements): string {
        if ($text === '' || empty($replacements)) {
            return $text;
        }

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }

    /**
     * Restore anonymized placeholders in every text of an AI reply block (rubric or marking guide).
     *
     * Keys and non-text values are returned unchanged.
     *
     * @param mixed $value Block of the reply.
     * @param array $replacements Placeholder to original value map.
     * @return mixed
     */
    public static function deanonymize_values(mixed $value, array $replacements): mixed {
        if (is_string($value)) {
            return self::deanonymize_text($value, $replacements);
        }
        if (!is_array($value)) {
            return $value;
        }
        $restored = [];
        foreach ($value as $key => $item) {
            $restored[$key] = self::deanonymize_values($item, $replacements);
        }
        return $restored;
    }
}
