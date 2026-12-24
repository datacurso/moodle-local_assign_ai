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

use core_privacy\local\metadata\collection;
use core_privacy\local\metadata\types\external_location;
use local_assign_ai\local\payload_anonymizer;
use local_assign_ai\privacy\provider;

/**
 * Tests that the external location declared by the privacy provider matches the outbound whitelist.
 *
 * @package   local_assign_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \local_assign_ai\privacy\provider::get_metadata
 * @group local_assign_ai
 */
final class privacy_external_location_test extends \advanced_testcase {
    /**
     * Return the external location the plugin declares for the AI provider.
     *
     * @return external_location
     */
    private function get_declared_location(): external_location {
        $collection = provider::get_metadata(new collection('local_assign_ai'));
        $locations = array_filter(
            $collection->get_collection(),
            fn($item) => $item instanceof external_location
        );
        $this->assertCount(1, $locations, 'The AI provider must be declared as one external location.');
        return reset($locations);
    }

    /**
     * LAA-PRIV-004: Every whitelisted outbound field is declared in the external location and nothing
     * else is declared, except tenant_id: on Workplace the AI Provider adds it to every request.
     */
    public function test_declared_fields_match_the_outbound_whitelist(): void {
        $declared = array_keys($this->get_declared_location()->get_privacy_fields());

        $this->assertEqualsCanonicalizing([...payload_anonymizer::ALLOWED_FIELDS, 'tenant_id'], $declared);
    }

    /**
     * LAA-PRIV-004: Every declared field and the location summary resolve to a string in the English pack.
     */
    public function test_declared_strings_exist_in_english(): void {
        $location = $this->get_declared_location();
        $keys = array_values($location->get_privacy_fields());
        $keys[] = $location->get_summary();

        foreach ($keys as $key) {
            $this->assertTrue(
                get_string_manager()->string_exists($key, 'local_assign_ai'),
                "Missing privacy string {$key}"
            );
        }
    }

    /**
     * LAA-PRIV-004: The location summary states that retention and storage location are governed by the
     * Datacurso AI service, without referring to a document that is not published with the plugin.
     */
    public function test_summary_states_retention_and_location_owner(): void {
        $summary = get_string($this->get_declared_location()->get_summary(), 'local_assign_ai');

        $this->assertStringContainsString('retention', $summary);
        $this->assertStringContainsString('location', $summary);
        $this->assertStringNotContainsString('data processing document', $summary);
    }

    /**
     * LAA-PRIV-004: The location summary states that the service does not store submissions and names
     * every record it keeps by pseudonym, with its period, instead of a single credit counter.
     */
    public function test_summary_states_the_service_does_not_store_submissions(): void {
        $summary = get_string($this->get_declared_location()->get_summary(), 'local_assign_ai');

        $this->assertStringContainsString('does not store submissions', $summary);
        $this->assertStringContainsString('limit counters', $summary);
        $this->assertStringContainsString('requests without a valid signature for 90 days', $summary);
        $this->assertStringContainsString('consumption detail', $summary);
        $this->assertStringContainsString('deleted at 400 days', $summary);
        $this->assertStringNotContainsString('only record', $summary);
    }

    /**
     * LAA-PRIV-004: Every language pack states the periods of what the service keeps and where the
     * licence shop ledger is requested, so no translation keeps the old single-counter statement.
     */
    public function test_every_language_pack_states_what_the_service_keeps(): void {
        global $CFG;

        $key = $this->get_declared_location()->get_summary();
        $files = glob($CFG->dirroot . '/local/assign_ai/lang/*/local_assign_ai.php');
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $string = [];
            include($file);
            $language = basename(dirname($file));

            $this->assertArrayHasKey($key, $string, "Missing {$key} in {$language}");
            $this->assertStringContainsString('90', $string[$key], "No 90 day period in {$language}");
            $this->assertStringContainsString('400', $string[$key], "No 400 day period in {$language}");
            $this->assertStringContainsString(
                'https://shop.datacurso.com',
                $string[$key],
                "No licence shop address in {$language}"
            );
        }
    }

    /**
     * LAA-PRIV-004: The userid declaration states that the teacher (or configured grader) owns the
     * pseudonym and that the student is only the last-resort fallback.
     */
    public function test_userid_declaration_states_the_teacher_owns_the_pseudonym(): void {
        $fields = $this->get_declared_location()->get_privacy_fields();
        $text = get_string($fields['userid'], 'local_assign_ai');

        $this->assertStringContainsString('teacher who requested the review', $text);
        $this->assertStringContainsString('last resort', $text);
    }
}
