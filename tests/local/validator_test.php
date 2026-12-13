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

namespace local_imprint\local;

#[\PHPUnit\Framework\Attributes\CoversClass(validator::class)]
/**
 * Tests for the plausibility check.
 *
 * @package     local_imprint
 * @category    test
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \local_imprint\local\validator
 */
final class validator_test extends \advanced_testcase {
    /** @var array A complete and plausible set of values. */
    protected const GOOD = [
        'publisher' => "Gymnasium am See\nSeestraße 12\n78462 Konstanz",
        'vidsp' => "Dr. Anna Berger, Anschrift wie oben",
        'dpo' => "Thomas Keller, datenschutz@gymnasium-am-see.de",
        'link2' => 'https://www.gymnasium-am-see.de/impressum',
        'link1' => 'https://www.gymnasium-am-see.de/datenschutz',
    ];

    /**
     * Data provider for {@see test_field_codes()}.
     *
     * @return array
     */
    public static function field_codes_provider(): array {
        return [
            'publisher empty' => ['publisher', '', 'de', ['v_required'], []],
            'publisher complete' => ['publisher', "Gymnasium am See\nSeestraße 12\n78462 Konstanz", 'de', [],
                ['v_address_missing', 'v_address_nocity', 'v_address_nostreet', 'v_address_nohousenumber']],
            'publisher one line' => ['publisher', 'Gymnasium am See, Seestraße 12, 78462 Konstanz', 'de', [],
                ['v_address_nocity', 'v_address_nostreet']],
            'publisher no address' => ['publisher', 'Gymnasium am See', 'de', ['v_address_missing'], []],
            'publisher no city' => ['publisher', "Gymnasium am See\nSeestraße 12", 'de', ['v_address_nocity'], []],
            'publisher no house number' => ['publisher', "Gymnasium am See\nSeestraße\n78462 Konstanz", 'de',
                ['v_address_nohousenumber'], []],
            'publisher po box' => ['publisher', "Gymnasium am See\nPostfach 1234\n78462 Konstanz", 'de',
                ['v_address_pobox'], ['v_address_nostreet']],
            'publisher 4 digit postcode in DE' => ['publisher', "Gymnasium am See\nSeestraße 12\n7846 Konstanz", 'de',
                ['v_address_postcode_de'], []],
            'publisher AT' => ['publisher', 'BG Wien, Hauptstraße 1/3, 1010 Wien', 'at', [], ['v_address_nocity']],
            'publisher CH' => ['publisher', 'Kantonsschule, Bahnhofstrasse 10, CH-8001 Zürich', 'ch', [], ['v_address_nocity']],
            'publisher placeholder' => ['publisher', "Max Mustermann\nMusterstraße 1\n12345 Musterstadt", 'de',
                ['v_placeholder'], []],
            'vidsp empty is only a hint' => ['vidsp', '', 'de', ['v_vidsp_empty'], []],
            'vidsp person with address' => ['vidsp', "Prof. Dr. Hans von Müller\nAm Markt 3a\n78462 Konstanz", 'de', [],
                ['v_vidsp_noname', 'v_vidsp_noaddress', 'v_vidsp_organisation']],
            'vidsp role only' => ['vidsp', 'Schulleitung', 'de', ['v_vidsp_organisation', 'v_vidsp_noaddress'], []],
            'vidsp see above' => ['vidsp', 'Anna Berger, Anschrift wie oben', 'de', ['v_vidsp_seeabove'],
                ['v_vidsp_noaddress', 'v_vidsp_noname']],
            'dpo with e-mail' => ['dpo', 'Thomas Keller, datenschutz@example-schule.de', 'de', [], ['v_dpo_nocontact']],
            'dpo with phone' => ['dpo', 'Thomas Keller, Tel. 07531 123456', 'de', [], ['v_dpo_nocontact']],
            'dpo invalid e-mail' => ['dpo', 'Thomas Keller, datenschutz@schule', 'de', ['v_email_invalid'], ['v_dpo_nocontact']],
            'dpo without contact' => ['dpo', 'Thomas Keller', 'de', ['v_dpo_nocontact'], []],
            'link empty' => ['link2', '', 'de', ['v_required'], []],
            'link without scheme' => ['link2', 'www.schule.de/impressum', 'de', ['v_link_noscheme'], []],
            'link with spaces' => ['link2', 'https://www.schule.de/mein impressum', 'de', ['v_link_spaces'], []],
            'link http' => ['link2', 'http://www.schule.de/impressum', 'de', ['v_link_http'], []],
            'link localhost' => ['link2', 'https://localhost/impressum', 'de', ['v_link_internal'], []],
            'link relative' => ['link2', '/local/staticpage/view.php?page=impressum', 'de', ['v_link_relative'], []],
            'imprint link to privacy page' => ['link2', 'https://www.schule.de/datenschutz', 'de', ['v_link_looksprivacy'], []],
            'privacy link to imprint page' => ['link1', 'https://www.schule.de/impressum', 'de', ['v_link_looksimprint'], []],
            'idn link' => ['link1', 'https://www.schüle.de/datenschutz', 'de', [], ['v_link_invalid']],
        ];
    }

    /**
     * Checks which hints are given for a single field.
     *
     * @dataProvider field_codes_provider
     * @param string $field
     * @param string $value
     * @param string $country
     * @param array $expected Codes that must be reported.
     * @param array $unexpected Codes that must not be reported.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('field_codes_provider')]
    public function test_field_codes(string $field, string $value, string $country, array $expected, array $unexpected): void {
        $this->resetAfterTest();
        $values = array_merge(self::GOOD, [$field => $value]);
        $result = validator::validate($values, $country);
        $codes = array_column($result['fields'][$field]['issues'], 'code');

        foreach ($expected as $code) {
            $this->assertContains($code, $codes, "Expected '$code' for '$value', got: " . implode(', ', $codes));
        }
        foreach ($unexpected as $code) {
            $this->assertNotContains($code, $codes, "Did not expect '$code' for '$value'");
        }
    }

    /**
     * Overall status.
     */
    public function test_status(): void {
        $this->resetAfterTest();

        $result = validator::validate(self::GOOD);
        $this->assertSame(validator::STATUS_COMPLETE, $result['status']);

        $result = validator::validate(array_merge(self::GOOD, ['vidsp' => 'Schulleitung']));
        $this->assertSame(validator::STATUS_CHECK, $result['status']);
        $this->assertSame('warning', $result['fields']['vidsp']['state']);

        $result = validator::validate(array_merge(self::GOOD, ['link1' => '']));
        $this->assertSame(validator::STATUS_INCOMPLETE, $result['status']);
        $this->assertSame('error', $result['fields']['link1']['state']);

        // Empty optional fields do not prevent a complete status.
        $result = validator::validate(array_merge(self::GOOD, ['vidsp' => '', 'dpo' => '']));
        $this->assertSame(validator::STATUS_COMPLETE, $result['status']);
        $this->assertSame('empty', $result['fields']['dpo']['state']);
    }

    /**
     * Both links pointing to the same page.
     */
    public function test_same_links(): void {
        $this->resetAfterTest();
        $result = validator::validate(array_merge(self::GOOD, ['link1' => self::GOOD['link2'] . '/']));
        $this->assertContains('v_link_same', array_column($result['fields']['link1']['issues'], 'code'));
    }

    /**
     * Multilang markup is ignored for the check.
     */
    public function test_multilang(): void {
        $this->resetAfterTest();
        $value = '<span lang="de" class="multilang">Gymnasium am See</span><span lang="en" class="multilang">Lake School</span>' .
            "\nSeestraße 12\n78462 Konstanz";
        $result = validator::validate(array_merge(self::GOOD, ['publisher' => $value]));
        $this->assertSame('ok', $result['fields']['publisher']['state']);
    }

    /**
     * The saved configuration is checked.
     */
    public function test_validate_config(): void {
        $this->resetAfterTest();
        foreach (self::GOOD as $name => $value) {
            set_config($name, $value, 'local_imprint');
        }
        $this->assertSame(validator::STATUS_COMPLETE, validator::validate_config()['status']);
        set_config('publisher', '', 'local_imprint');
        $this->assertSame(validator::STATUS_INCOMPLETE, validator::validate_config()['status']);
    }
}
