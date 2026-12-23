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

/**
 * Tests for the payload anonymizer.
 *
 * @package   local_assign_ai
 * @category  test
 * @copyright  2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_assign_ai;

use local_assign_ai\local\payload_anonymizer;
use local_assign_ai\local\userid_pseudonymiser;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/fixtures/fake_userid_pseudonymiser.php');

/**
 * Unit tests for the payload anonymizer.
 *
 * @coversDefaultClass \local_assign_ai\local\payload_anonymizer
 * @group local_assign_ai
 */
final class payload_anonymizer_test extends \advanced_testcase {
    /** @var fake_userid_pseudonymiser The fake bound in the container for every test. */
    private fake_userid_pseudonymiser $pseudonymiser;

    /**
     * Bind a deterministic fake pseudonymiser so no test depends on the AI provider.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->pseudonymiser = new fake_userid_pseudonymiser();
        \core\di::set(userid_pseudonymiser::class, $this->pseudonymiser);
    }

    /**
     * Build a payload carrying every allowlisted outbound field.
     *
     * @param array $overrides Fields to override or add.
     * @return array
     */
    private function full_payload(array $overrides = []): array {
        return array_merge([
            'course_id' => 12,
            'course' => 'Environmental Science',
            'assignment_id' => 34,
            'assignment_title' => 'Argumentative essay',
            'assignment_description' => 'Write about renewable energy.',
            'assignment_activity_instructions' => 'Cite your sources.',
            'rubric' => null,
            'assessment_guide' => null,
            'userid' => '12',
            'student_name' => 'María Pérez',
            'submission_assign' => 'This is my essay about renewable energy sources.',
            'submission_files' => [],
            'redaction_terms' => [],
            'maximum_grade' => 100,
            'prompt' => 'Be strict.',
            'lang' => 'en',
        ], $overrides);
    }

    /**
     * MDL-UNIT-002: Anonymization replaces the student name before sending the payload to the AI service.
     *
     * @covers ::anonymize
     */
    public function test_student_name_is_replaced_by_placeholder(): void {
        $result = payload_anonymizer::anonymize($this->full_payload());

        $this->assertSame('[STUDENT_NAME]', $result['payload']['student_name']);
        $this->assertSame('María Pérez', $result['replacements']['[STUDENT_NAME]']);

        $encoded = json_encode($result['payload'], JSON_UNESCAPED_UNICODE);
        $this->assertStringNotContainsString('María Pérez', $encoded);

        // Fields the service needs to grade must remain untouched.
        $this->assertSame('Write about renewable energy.', $result['payload']['assignment_description']);
        $this->assertSame(
            'This is my essay about renewable energy sources.',
            $result['payload']['submission_assign']
        );
    }

    /**
     * MDL-UNIT-002: A payload without a student name is returned unchanged with no replacements.
     *
     * @covers ::anonymize
     */
    public function test_payload_without_student_name_is_left_untouched(): void {
        $payload = [
            'assignment_description' => 'Write about renewable energy.',
            'submission_assign' => 'This is my essay about renewable energy sources.',
        ];

        $result = payload_anonymizer::anonymize($payload);

        $this->assertSame($payload, $result['payload']);
        $this->assertSame([], $result['replacements']);
    }

    /**
     * MDL-UNIT-002: De-anonymization restores the real student name in the AI reply text.
     *
     * @covers ::deanonymize_text
     */
    public function test_deanonymize_text_restores_the_real_name(): void {
        $payload = [
            'student_name' => 'María Pérez',
            'submission_assign' => 'This is my essay about renewable energy sources.',
        ];
        $result = payload_anonymizer::anonymize($payload);

        $reply = 'Well done [STUDENT_NAME], your essay shows a clear structure. Keep it up, [STUDENT_NAME]!';
        $restored = payload_anonymizer::deanonymize_text($reply, $result['replacements']);

        $this->assertSame('Well done María Pérez, your essay shows a clear structure. Keep it up, María Pérez!', $restored);
        $this->assertStringNotContainsString('[STUDENT_NAME]', $restored);
    }

    /**
     * MDL-UNIT-002: Empty reply text or no replacements leave the text untouched.
     *
     * @covers ::deanonymize_text
     */
    public function test_deanonymize_text_leaves_empty_text_and_empty_replacements_untouched(): void {
        $this->assertSame('', payload_anonymizer::deanonymize_text('', ['[STUDENT_NAME]' => 'María Pérez']));
        $this->assertSame('Plain reply', payload_anonymizer::deanonymize_text('Plain reply', []));
    }

    /**
     * LAA-PRIV-004: The course module id and the assignment id are not part of the outbound contract.
     *
     * @covers ::anonymize
     */
    public function test_course_module_id_and_assignment_id_are_not_sent(): void {
        $result = payload_anonymizer::anonymize($this->full_payload(['cmi_id' => 56]));

        $this->assertNotContains('cmi_id', payload_anonymizer::ALLOWED_FIELDS);
        $this->assertNotContains('assignment_id', payload_anonymizer::ALLOWED_FIELDS);
        $this->assertArrayNotHasKey('cmi_id', $result['payload']);
        $this->assertArrayNotHasKey('assignment_id', $result['payload']);
    }

    /**
     * LAA-PRIV-004: The course id, course name and assignment name identify the institution's
     * content and the service does not need them to grade, so neutral placeholders are sent instead.
     *
     * @covers ::anonymize
     */
    public function test_course_and_assignment_identity_is_replaced_by_neutral_values(): void {
        $result = payload_anonymizer::anonymize($this->full_payload());

        $this->assertSame(0, $result['payload']['course_id']);
        $this->assertSame('[COURSE]', $result['payload']['course']);
        $this->assertSame('[ASSIGNMENT]', $result['payload']['assignment_title']);

        $encoded = json_encode($result['payload'], JSON_UNESCAPED_UNICODE);
        $this->assertStringNotContainsString('Environmental Science', $encoded);
        $this->assertStringNotContainsString('Argumentative essay', $encoded);
        $this->assertStringNotContainsString('"course_id":12', $encoded);
    }

    /**
     * LAA-PRIV-004: The course and assignment placeholders are restored in the AI reply on the site.
     *
     * @covers ::anonymize
     * @covers ::deanonymize_text
     */
    public function test_course_and_assignment_placeholders_are_restored_in_the_reply(): void {
        $result = payload_anonymizer::anonymize($this->full_payload());

        $reply = 'In [COURSE], the work for [ASSIGNMENT] is clear.';
        $restored = payload_anonymizer::deanonymize_text($reply, $result['replacements']);

        $this->assertSame('In Environmental Science, the work for Argumentative essay is clear.', $restored);
    }

    /**
     * LAA-PRIV-004: Only the fields the service needs to grade are whitelisted. Adding or removing a
     * field must be a conscious change of this list and of the privacy declaration.
     *
     * @covers ::anonymize
     */
    public function test_allowlist_is_the_minimum_needed_to_grade(): void {
        $expected = [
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

        $this->assertEqualsCanonicalizing($expected, payload_anonymizer::ALLOWED_FIELDS);
    }

    /**
     * LAA-PRIV-001: Only the documented allowlist of fields leaves the site; any extra key is dropped
     * so the outbound contract cannot grow silently.
     *
     * @covers ::anonymize
     */
    public function test_fields_outside_the_allowlist_are_dropped(): void {
        $payload = $this->full_payload([
            'email' => 'maria@example.com',
            'idnumber' => 'STU-0001',
        ]);

        $result = payload_anonymizer::anonymize($payload);

        $this->assertEqualsCanonicalizing(payload_anonymizer::ALLOWED_FIELDS, array_keys($result['payload']));
        $this->assertArrayNotHasKey('email', $result['payload']);
        $this->assertArrayNotHasKey('idnumber', $result['payload']);
        $this->assertStringNotContainsString('maria@example.com', json_encode($result['payload']));
    }

    /**
     * LAA-PRIV-001: The outbound userid is a stable, non-reversible, site-scoped token: the raw
     * Moodle id never leaves, the same user always maps to the same token and different users to
     * different tokens.
     *
     * @covers ::anonymize
     */
    public function test_userid_is_replaced_by_a_deterministic_site_scoped_pseudonym(): void {
        $first = payload_anonymizer::anonymize($this->full_payload(['userid' => '12']));
        $again = payload_anonymizer::anonymize($this->full_payload(['userid' => '12']));
        $other = payload_anonymizer::anonymize($this->full_payload(['userid' => '13']));

        $token = $first['payload']['userid'];
        $this->assertIsString($token);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $token);
        $this->assertNotSame('12', $token);
        $this->assertSame($this->pseudonymiser->pseudonymise(12), $token);
        $this->assertSame($token, $again['payload']['userid']);
        $this->assertNotSame($token, $other['payload']['userid']);
        $this->assertStringNotContainsString('"userid":"12"', json_encode($first['payload']));
    }

    /**
     * LAA-PRIV-001: The outbound userid is exactly the token returned by the pseudonymiser bound in
     * the container, so the plugin never derives a token of its own.
     *
     * @covers ::anonymize
     */
    public function test_userid_is_the_token_returned_by_the_bound_pseudonymiser(): void {
        $result = payload_anonymizer::anonymize($this->full_payload(['userid' => '12']));

        $this->assertSame($this->pseudonymiser->pseudonymise(12), $result['payload']['userid']);
        $this->assertSame(str_repeat('a', 24) . '0000000c', $result['payload']['userid']);
    }

    /**
     * LAA-AUD-016: The student name written inside the submission text is replaced by the same
     * placeholder, ignoring case, and is restored in the AI reply; other names stay untouched.
     *
     * @covers ::anonymize
     * @covers ::deanonymize_text
     */
    public function test_student_name_inside_the_submission_text_is_replaced(): void {
        $payload = $this->full_payload([
            'submission_assign' => 'Name: maría pérez. I, María Pérez, argue that Pedro Gómez is wrong.',
        ]);

        $result = payload_anonymizer::anonymize($payload);

        $this->assertSame(
            'Name: [STUDENT_NAME]. I, [STUDENT_NAME], argue that Pedro Gómez is wrong.',
            $result['payload']['submission_assign']
        );
        $encoded = json_encode($result['payload'], JSON_UNESCAPED_UNICODE);
        $this->assertStringNotContainsStringIgnoringCase('María Pérez', $encoded);

        $restored = payload_anonymizer::deanonymize_text('Thanks [STUDENT_NAME].', $result['replacements']);
        $this->assertSame('Thanks María Pérez.', $restored);
    }

    /**
     * LAA-AUD-016: An empty name or a submission without the name leaves the text unchanged.
     *
     * @covers ::anonymize
     */
    public function test_submission_text_without_the_student_name_is_unchanged(): void {
        $text = 'This is my essay about renewable energy sources.';

        $unnamed = payload_anonymizer::anonymize($this->full_payload(['student_name' => '', 'submission_assign' => $text]));
        $other = payload_anonymizer::anonymize($this->full_payload(['submission_assign' => $text]));

        $this->assertSame($text, $unnamed['payload']['submission_assign']);
        $this->assertSame($text, $other['payload']['submission_assign']);
    }
}
