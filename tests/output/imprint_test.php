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

namespace local_imprint\output;

#[\PHPUnit\Framework\Attributes\CoversClass(imprint::class)]
/**
 * Tests for the imprint output.
 *
 * @package     local_imprint
 * @category    test
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \local_imprint\output\imprint
 */
final class imprint_test extends \advanced_testcase {
    /**
     * Nothing is exported without content.
     */
    public function test_export_empty(): void {
        $this->resetAfterTest();
        foreach (['publisher', 'vidsp', 'dpo', 'link1', 'link2'] as $field) {
            set_config($field, '', 'local_imprint');
        }
        $this->assertNull(imprint::export_for_template());
    }

    /**
     * Links, details, position and visibility are exported.
     */
    public function test_export(): void {
        $this->resetAfterTest();
        set_config('publisher', "Gymnasium am See\nSeestraße 12\n78462 Konstanz", 'local_imprint');
        set_config('vidsp', '', 'local_imprint');
        set_config('dpo', 'Thomas Keller, datenschutz@gymnasium-am-see.de', 'local_imprint');
        set_config('link1', 'https://www.gymnasium-am-see.de/datenschutz', 'local_imprint');
        set_config('link2', 'https://www.gymnasium-am-see.de/impressum', 'local_imprint');
        set_config('position', 'fixed', 'local_imprint');
        set_config('visibility', 'collapsible', 'local_imprint');
        set_config('newwindow', 0, 'local_imprint');

        $data = imprint::export_for_template();

        // The imprint link comes first.
        $this->assertSame('https://www.gymnasium-am-see.de/impressum', $data['links'][0]['url']);
        $this->assertSame('https://www.gymnasium-am-see.de/datenschutz', $data['links'][1]['url']);
        $this->assertFalse($data['links'][0]['newwindow']);

        // Empty fields are left out, lines are joined.
        $this->assertCount(2, $data['details']);
        $this->assertSame('Gymnasium am See, Seestraße 12, 78462 Konstanz', $data['details'][0]['value']);

        // E-mail addresses are linked.
        $this->assertStringContainsString('<a href="mailto:datenschutz@gymnasium-am-see.de">', $data['details'][1]['value']);

        $this->assertSame('fixed', $data['position']);
        $this->assertTrue($data['collapsible']);

        // The preview is always shown inline.
        $this->assertSame('inline', imprint::export_for_template(true)['position']);
    }

    /**
     * Output is escaped.
     */
    public function test_export_escaping(): void {
        $this->resetAfterTest();
        set_config('publisher', 'Schule <script>alert(1)</script> & Co', 'local_imprint');
        $data = imprint::export_for_template();
        $this->assertStringNotContainsString('<script>', $data['details'][0]['value']);
    }

    /**
     * Excluded page layouts.
     */
    public function test_excluded_layouts(): void {
        $this->resetAfterTest();
        set_config('excludelayouts', 'popup,secure', 'local_imprint');
        $this->assertSame(['popup', 'secure'], imprint::excluded_layouts());
        set_config('excludelayouts', '', 'local_imprint');
        $this->assertSame([], imprint::excluded_layouts());
    }

    /**
     * Additional CSS cannot close the style element.
     */
    public function test_custom_css(): void {
        global $PAGE;
        $this->resetAfterTest();
        set_config('enabled', 1, 'local_imprint');
        set_config('excludelayouts', '', 'local_imprint');
        set_config('css', '.local-imprint { color: red; } </style><script>alert(1)</script>', 'local_imprint');
        $html = imprint::custom_css_html($PAGE);
        $this->assertStringContainsString('color: red', $html);
        $this->assertSame(1, substr_count(strtolower($html), '</style'));
    }

    /**
     * The imprint is rendered on a page and its JavaScript is loaded.
     */
    public function test_render_for_page(): void {
        $this->resetAfterTest();
        set_config('enabled', 1, 'local_imprint');
        set_config('excludelayouts', 'popup', 'local_imprint');
        set_config('link2', 'https://www.gymnasium-am-see.de/impressum', 'local_imprint');
        set_config('position', 'fixed', 'local_imprint');

        $page = new \moodle_page();
        $page->set_context(\core\context\system::instance());
        $page->set_url('/');
        $page->set_pagelayout('standard');
        $output = $page->get_renderer('core');

        $html = imprint::render_for_page($output, $page);
        $this->assertStringContainsString('local-imprint--pos-fixed', $html);
        $this->assertStringContainsString('https://www.gymnasium-am-see.de/impressum', $html);

        // Only once per page.
        $this->assertSame('', imprint::render_for_page($output, $page));

        // Not on excluded layouts.
        $popup = new \moodle_page();
        $popup->set_context(\core\context\system::instance());
        $popup->set_url('/');
        $popup->set_pagelayout('popup');
        $this->assertFalse(imprint::should_display($popup));

        // The preview renders as well.
        $this->assertStringContainsString('local-imprint--preview', imprint::render_preview($output));
    }
}
