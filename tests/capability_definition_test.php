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

/**
 * Tests for the capability definitions of the plugin.
 *
 * @package   local_assign_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 * @group local_assign_ai
 */
final class capability_definition_test extends \advanced_testcase {
    /**
     * Load the capabilities declared in db/access.php.
     *
     * @return array
     */
    private function load_capabilities(): array {
        global $CFG;

        $capabilities = [];
        require($CFG->dirroot . '/local/assign_ai/db/access.php');
        return $capabilities;
    }

    /**
     * Provide the capabilities that expose or send student data.
     *
     * @return array
     */
    public static function personal_data_capabilities(): array {
        return [
            'review sends student work to the AI service' => ['local/assign_ai:review'],
            'viewdetails shows the AI feedback of a student' => ['local/assign_ai:viewdetails'],
            'changestatus approves and writes the grade' => ['local/assign_ai:changestatus'],
        ];
    }

    /**
     * LAA-AUD-016: Capabilities that expose student data declare RISK_PERSONAL, so the role
     * override screens warn the administrator before granting them.
     *
     * @dataProvider personal_data_capabilities
     * @param string $capability Capability name.
     */
    public function test_capability_declares_the_personal_data_risk(string $capability): void {
        $capabilities = $this->load_capabilities();

        $this->assertArrayHasKey($capability, $capabilities);
        $this->assertArrayHasKey('riskbitmask', $capabilities[$capability]);
        $this->assertSame(RISK_PERSONAL, $capabilities[$capability]['riskbitmask'] & RISK_PERSONAL);
    }

    /**
     * LAA-AUD-016: Only teacher-level archetypes receive the capabilities by default.
     */
    public function test_no_student_archetype_receives_a_capability(): void {
        foreach ($this->load_capabilities() as $name => $definition) {
            // Workplace adds a manager-only capability for the tenant settings, so a subset is allowed.
            $archetypes = array_keys($definition['archetypes'] ?? []);
            $this->assertNotEmpty($archetypes, $name);
            $this->assertSame([], array_diff($archetypes, ['teacher', 'editingteacher', 'manager']), $name);
        }
    }
}
