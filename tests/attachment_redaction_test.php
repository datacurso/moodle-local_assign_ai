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

use local_assign_ai\api\ai_client_factory;
use local_assign_ai\api\client;
use local_assign_ai\local\payload_anonymizer;
use local_assign_ai\local\redaction_terms;
use local_assign_ai\local\userid_pseudonymiser;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');
require_once(__DIR__ . '/fixtures/fake_userid_pseudonymiser.php');

/**
 * Attachments leave the site under neutral names, with the terms the service must redact.
 *
 * @package    local_assign_ai
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @group      local_assign_ai
 * @covers     \local_assign_ai\local\payload_anonymizer
 * @covers     \local_assign_ai\local\redaction_terms
 * @covers     \local_assign_ai\api\client
 */
final class attachment_redaction_test extends \advanced_testcase {
    use \mod_assign_test_generator;

    /** @var array|null Body of the last request handed to the fake AI client. */
    private ?array $captured = null;

    /**
     * Bind a deterministic fake pseudonymiser so no test depends on the AI provider secret.
     */
    protected function setUp(): void {
        parent::setUp();
        \core\di::set(userid_pseudonymiser::class, new fake_userid_pseudonymiser());
    }

    /**
     * Bind an AI client that records the request and returns the given response.
     *
     * @param array $response Response of the service.
     */
    private function fake_ai_client(array $response): void {
        if (!class_exists(\aiprovider_datacurso\httpclient\ai_services_api::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed; the AI pipeline cannot run.');
        }
        $spy = $this->getMockBuilder(\aiprovider_datacurso\httpclient\ai_services_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['request'])
            ->getMock();
        $spy->method('request')->willReturnCallback(
            function (string $method, string $path, array $body = []) use ($response): array {
                $this->captured = $body;
                return $response;
            }
        );
        $factory = $this->createStub(ai_client_factory::class);
        $factory->method('create')->willReturn($spy);
        \core\di::set(ai_client_factory::class, $factory);
    }

    /**
     * File names never leave the site; only a safe extension is kept.
     */
    public function test_attachment_names_are_replaced_by_neutral_names(): void {
        $result = payload_anonymizer::anonymize([
            'submission_files' => [
                ['filename' => 'Essay María Pérez.PDF', 'mimetype' => 'application/pdf', 'content_base64' => 'YQ=='],
                ['filename' => 'maria-perez.docx', 'mimetype' => 'x', 'content_base64' => 'Yg=='],
                ['filename' => 'essay.maría pérez', 'mimetype' => 'x', 'content_base64' => 'Yw=='],
                ['filename' => 'PerezMaria', 'mimetype' => 'x', 'content_base64' => 'ZA=='],
            ],
            'redaction_terms' => ['María Pérez'],
        ]);

        $files = $result['payload']['submission_files'];
        $this->assertSame(
            ['attachment-1.pdf', 'attachment-2.docx', 'attachment-3', 'attachment-4'],
            array_column($files, 'filename')
        );
        $this->assertSame(['YQ==', 'Yg==', 'Yw==', 'ZA=='], array_column($files, 'content_base64'));
        $this->assertSame('application/pdf', $files[0]['mimetype']);
        $this->assertSame(['María Pérez'], $result['payload']['redaction_terms']);
    }

    /**
     * Without attachments or online text there is nothing to redact, so no name is sent.
     */
    public function test_no_redaction_terms_are_sent_without_attachments(): void {
        $result = payload_anonymizer::anonymize([
            'submission_files' => [],
            'redaction_terms' => ['María Pérez'],
        ]);

        $this->assertSame([], $result['payload']['redaction_terms']);
    }

    /**
     * A first name written in the online text must be hidden too, so text alone carries the terms.
     */
    public function test_redaction_terms_are_sent_with_online_text_only(): void {
        $result = payload_anonymizer::anonymize([
            'submission_assign' => 'María wrote this.',
            'submission_files' => [],
            'redaction_terms' => ['María'],
        ]);
        $blank = payload_anonymizer::anonymize(['submission_assign' => "  \n", 'redaction_terms' => ['María']]);

        $this->assertSame(['María'], $result['payload']['redaction_terms']);
        $this->assertSame('María wrote this.', $result['payload']['submission_assign']);
        $this->assertSame([], $blank['payload']['redaction_terms']);
    }

    /**
     * The terms are the names of the student, without duplicates or single letters, longest first,
     * and never the username, e-mail or idnumber.
     */
    public function test_terms_are_the_names_of_the_student_only(): void {
        $this->resetAfterTest();
        $student = $this->getDataGenerator()->create_user([
            'firstname' => 'María',
            'lastname' => 'Pérez',
            'middlename' => 'J',
            'alternatename' => 'Maru',
            'firstnamephonetic' => 'maría',
            'lastnamephonetic' => '',
            'username' => 'mperez01',
            'email' => 'mperez@example.com',
            'idnumber' => 'STU-0001',
        ]);

        $terms = redaction_terms::for_user($student);

        $this->assertSame(fullname($student), $terms[0]);
        $this->assertContains('María', $terms);
        $this->assertContains('Pérez', $terms);
        $this->assertContains('Maru', $terms);
        $this->assertContains('Pérez María', $terms);
        $this->assertNotContains('J', $terms);
        $this->assertNotContains('maría', $terms);
        $this->assertNotContains('mperez01', $terms);
        $this->assertNotContains('mperez@example.com', $terms);
        $this->assertNotContains('STU-0001', $terms);
        $lengths = array_map('core_text::strlen', $terms);
        $sorted = $lengths;
        rsort($sorted);
        $this->assertSame($sorted, $lengths);
    }

    /**
     * Each word and hyphen part of a compound name is a term of its own, particles excepted.
     */
    public function test_compound_names_are_split_into_words_and_hyphen_parts(): void {
        $this->resetAfterTest();
        $student = $this->getDataGenerator()->create_user([
            'firstname' => 'María José',
            'lastname' => 'de la García-López',
            'middlename' => 'Ana del Carmen',
            'alternatename' => '',
            'firstnamephonetic' => '',
            'lastnamephonetic' => 'van Berg',
        ]);

        $terms = redaction_terms::for_user($student);

        foreach (['María', 'José', 'García-López', 'García', 'López', 'Ana', 'Carmen', 'Berg'] as $expected) {
            $this->assertContains($expected, $terms);
        }
        $this->assertContains('María José de la García-López', $terms);
        $this->assertContains('de la García-López María José', $terms);
        foreach (['de', 'la', 'del', 'van'] as $particle) {
            $this->assertNotContains($particle, $terms);
        }
        $this->assertSame(count($terms), count(array_unique(array_map('core_text::strtolower', $terms))));
    }

    /**
     * The service reads at most 50 terms of 200 characters: the full forms are kept first.
     */
    public function test_terms_respect_the_limits_of_the_service(): void {
        $this->resetAfterTest();
        $words = [];
        for ($number = 1; $number <= 60; $number++) {
            $words[] = 'Name' . $number;
        }
        $student = $this->getDataGenerator()->create_user([
            'firstname' => implode(' ', array_slice($words, 0, 14)),
            'lastname' => implode(' ', array_slice($words, 14, 14)),
            'middlename' => implode(' ', array_slice($words, 28, 14)),
            'alternatename' => implode(' ', array_slice($words, 42)),
        ]);
        $long = $this->getDataGenerator()->create_user(['firstname' => str_repeat('a', 100), 'lastname' => str_repeat('b', 100)]);

        $terms = redaction_terms::for_user($student);

        $this->assertCount(50, $terms);
        $this->assertContains(fullname($student), $terms);
        foreach (redaction_terms::for_user($long) as $term) {
            $this->assertLessThanOrEqual(200, \core_text::strlen($term));
        }
    }

    /**
     * A one character name is not sent alone, but it is part of the full name forms, spaced or not.
     */
    public function test_one_character_names_travel_inside_the_full_name(): void {
        $this->resetAfterTest();
        $student = $this->getDataGenerator()->create_user(['firstname' => '小明', 'lastname' => '王']);

        $terms = redaction_terms::for_user($student);

        $this->assertNotContains('王', $terms);
        foreach (['王小明', '小明王', '王 小明', '小明 王', '小明'] as $expected) {
            $this->assertContains($expected, $terms);
        }
    }

    /**
     * A review of a file submission sends the neutral file name and the terms, and stores neither.
     */
    public function test_review_sends_neutral_names_and_terms(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->fake_ai_client(['reply' => 'Good work [STUDENT_NAME].', 'grade' => 5]);

        $course = $this->getDataGenerator()->create_course();
        $names = ['firstname' => 'Zoraida', 'lastname' => 'Quip'];
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student', $names);
        $assign = $this->create_instance($course, [
            'submissiondrafts' => 0,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignsubmission_file_enabled' => 1,
            'assignsubmission_file_maxfiles' => 5,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignfeedback_comments_enabled' => 1,
        ]);
        $DB->set_field('local_assign_ai_config', 'autograde', 0, ['assignmentid' => $assign->get_instance()->id]);
        $this->add_submission($student, $assign, 'My essay text');
        get_file_storage()->create_file_from_string([
            'contextid' => $assign->get_context()->id,
            'component' => 'assignsubmission_file',
            'filearea' => 'submission_files',
            'itemid' => $assign->get_user_submission($student->id, false)->id,
            'filepath' => '/',
            'filename' => 'Zoraida Quip essay.txt',
        ], 'content');

        $processor = new assign_submission((int) $student->id, $assign);
        $processor->process_submission_ai();
        $record = $DB->get_record('local_assign_ai_pending', ['userid' => $student->id], '*', MUST_EXIST);
        $processor->process_submission_ai_review((int) $record->id);
        $this->resetDebugging();

        $this->assertSame('attachment-1.txt', $this->captured['submission_files'][0]['filename']);
        $this->assertContains('Zoraida Quip', $this->captured['redaction_terms']);
        $this->assertContains('Zoraida', $this->captured['redaction_terms']);
        $this->assertContains('Quip', $this->captured['redaction_terms']);
        $this->assertSame('[STUDENT_NAME]', $this->captured['student_name']);
        $record = $DB->get_record('local_assign_ai_pending', ['id' => $record->id], '*', MUST_EXIST);
        $this->assertSame('Good work Zoraida Quip.', $record->message);
        $this->assertStringNotContainsString('redaction_terms', json_encode($record));
    }

    /**
     * The placeholder is also restored in the rubric and marking guide comments.
     */
    public function test_placeholder_is_restored_in_advanced_grading_comments(): void {
        $this->fake_ai_client([
            'reply' => 'ok',
            'rubric' => ['criteria' => [['id' => 1, 'levels' => [['id' => 2, 'points' => 3, 'comment' => '[STUDENT_NAME] did']]]]],
            'assessment_guide' => ['Thesis' => ['grade' => 4, 'reply' => ['Well done [STUDENT_NAME]']]],
        ]);

        $response = client::send_to_ai(['student_name' => 'María Pérez']);

        $level = $response['rubric']['criteria'][0]['levels'][0];
        $this->assertSame('María Pérez did', $level['comment']);
        $this->assertSame(3, $level['points']);
        $this->assertSame(['Well done María Pérez'], $response['assessment_guide']['Thesis']['reply']);
        $this->assertSame(4, $response['assessment_guide']['Thesis']['grade']);
    }
}
