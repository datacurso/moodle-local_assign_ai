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

namespace local_assign_ai\api;

use local_assign_ai\local\payload_anonymizer;
use local_assign_ai\local\redaction_check;
use local_assign_ai\local\skipped_files;

/**
 * Client API for local_assign_ai.
 *
 * @package     local_assign_ai
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class client {
    /** AI service endpoint that grades a submission. */
    public const ENDPOINT = '/assign/answer';

    /**
     * Sends the payload to the AI provider and returns the response.
     *
     * When a context is given, the Datacurso AI provider logs the request in it, with the student
     * as related user, instead of the system context. Providers without that audit API are used as is.
     *
     * @param array $payload The request payload.
     * @param \context|null $context Context the request is made in, for example the assignment module.
     * @param int|null $relateduserid Moodle id of the student the request is made for.
     * @param int $tenantid Workplace tenant whose licence is used (0 to let the provider resolve it from the current user).
     * @return array The AI response (reply, grade, rubric, assessment_guide, needs_review, review_reason,
     *               skipped_files, unread_attachments, names_not_hidden, over_redacted).
     */
    public static function send_to_ai($payload, ?\context $context = null, ?int $relateduserid = null, int $tenantid = 0) {
        $anonymized = payload_anonymizer::anonymize($payload);
        $payload = $anonymized['payload'];
        $replacements = $anonymized['replacements'];

        // The factory is resolved through the DI container so tests can replace the HTTP client.
        $client = \core\di::get(ai_client_factory::class)->create($tenantid);
        if ($context !== null && method_exists($client, 'set_audit_context')) {
            $client->set_audit_context($context, $relateduserid);
        }

        $response = $client->request('POST', self::ENDPOINT, $payload);
        $rubric = payload_anonymizer::deanonymize_values($response['rubric'] ?? null, $replacements);
        $guide = payload_anonymizer::deanonymize_values($response['assessment_guide'] ?? null, $replacements);

        $reported = $response['skipped_files'] ?? null;
        $sent = $payload['submission_files'] ?? [];
        $skipped = skipped_files::reported($reported, $sent);
        $unread = skipped_files::only_unknown($reported, $sent);

        $unhidden = redaction_check::names_not_hidden($payload, $response);
        if ($unhidden) {
            debugging('local_assign_ai: the AI service did not confirm that student names were hidden.');
        }

        return [
            'reply' => payload_anonymizer::deanonymize_text((string)($response['reply'] ?? ''), $replacements),
            'grade' => $response['grade'] ?? null,
            'rubric' => $rubric,
            'assessment_guide' => $guide,
            // Set by the AI service when it could not assess the work (e.g. an unreadable file).
            'needs_review' => !empty($response['needs_review']),
            'review_reason' => isset($response['review_reason']) ? (string) $response['review_reason'] : null,
            // Attachments the service could not read, limited to the names actually sent.
            'skipped_files' => $skipped,
            // The service skipped something, but no name it gave was sent.
            'unread_attachments' => $unread,
            'names_not_hidden' => $unhidden,
            'over_redacted' => redaction_check::over_redacted($payload, $response, $skipped),
        ];
    }

    /**
     * Builds the provider client for a tenant.
     *
     * Cron and ad hoc tasks run as an administrator, so the provider cannot infer the tenant (and its
     * licence) from the current user. When a tenant is known it is passed explicitly; otherwise the
     * provider keeps its default behaviour.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenancy.
     * @return ai_services_api
     */
    public static function build_provider_client(int $tenantid = 0): ai_services_api {
        return new ai_services_api(...self::get_provider_client_arguments($tenantid));
    }

    /**
     * Returns the constructor arguments of the provider client for a tenant.
     *
     * The second argument of {@see ai_services_api::__construct()} is the tenant id; the licence key
     * (first argument) stays null so the provider reads the licence of that tenant.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenancy.
     * @return array
     */
    public static function get_provider_client_arguments(int $tenantid = 0): array {
        return $tenantid > 0 ? [null, $tenantid] : [];
    }
}
