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

namespace local_imprint\external;

#[\PHPUnit\Framework\Attributes\CoversClass(validate::class)]
/**
 * Tests for the live plausibility check web service.
 *
 * @package     local_imprint
 * @category    test
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \local_imprint\external\validate
 */
final class validate_test extends \advanced_testcase {
    /**
     * Administrators get the result in the documented structure.
     */
    public function test_execute(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $result = validate::execute([
            ['name' => 'publisher', 'value' => 'Gymnasium am See'],
            ['name' => 'link2', 'value' => 'https://www.gymnasium-am-see.de/impressum'],
            ['name' => 'unknown', 'value' => 'ignored'],
        ], 'de');
        $result = \core_external\external_api::clean_returnvalue(validate::execute_returns(), $result);

        $this->assertSame('incomplete', $result['status']);
        $fields = array_column($result['fields'], null, 'field');
        $this->assertSame('warning', $fields['publisher']['state']);
        $this->assertSame('ok', $fields['link2']['state']);
        $this->assertSame('error', $fields['link1']['state']);
    }

    /**
     * Other users must not use the service.
     */
    public function test_execute_requires_capability(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        $this->expectException(\core\exception\required_capability_exception::class);
        validate::execute([['name' => 'publisher', 'value' => 'x']], 'de');
    }
}
