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

use core\context\system;
use core\exception\moodle_exception;
use core\output\html_writer;
use core\output\renderer_base;
use core\url;
use moodle_page;

/**
 * Builds and renders the imprint.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class imprint {
    /** @var string[] Allowed positions. */
    public const POSITIONS = ['fixed', 'inline'];

    /** @var string[] Allowed visibility modes. */
    public const VISIBILITIES = ['always', 'collapsible', 'hover'];

    /** @var string[] Page layouts on which the imprint is not shown by default. */
    public const DEFAULT_EXCLUDED_LAYOUTS = ['admin', 'embedded', 'frametop', 'maintenance', 'popup', 'print',
        'redirect', 'report', 'secure'];

    /** @var string[] Standard Moodle page layouts. */
    public const LAYOUTS = ['base', 'standard', 'course', 'coursecategory', 'incourse', 'frontpage', 'admin',
        'mycourses', 'mydashboard', 'mypublic', 'login', 'popup', 'frametop', 'embedded', 'maintenance', 'print',
        'redirect', 'report', 'secure'];

    /** @var bool Whether the imprint has already been added to the current page. */
    protected static $rendered = false;

    /**
     * Whether the imprint should be added to the given page.
     *
     * @param moodle_page $page
     * @return bool
     */
    public static function should_display(moodle_page $page): bool {
        if (during_initial_install() || (defined('AJAX_SCRIPT') && AJAX_SCRIPT)) {
            return false;
        }
        if (!get_config('local_imprint', 'enabled')) {
            return false;
        }
        if (in_array($page->pagelayout, self::excluded_layouts(), true)) {
            return false;
        }
        return true;
    }

    /**
     * Page layouts on which the imprint is hidden.
     *
     * @return string[]
     */
    public static function excluded_layouts(): array {
        $value = get_config('local_imprint', 'excludelayouts');
        if ($value === false || $value === null) {
            return self::DEFAULT_EXCLUDED_LAYOUTS;
        }
        return array_filter(array_map('trim', explode(',', (string) $value)));
    }

    /**
     * Returns the configured position.
     *
     * @return string
     */
    public static function position(): string {
        $value = (string) get_config('local_imprint', 'position');
        return in_array($value, self::POSITIONS, true) ? $value : 'fixed';
    }

    /**
     * Returns the configured visibility mode.
     *
     * @return string
     */
    public static function visibility(): string {
        $value = (string) get_config('local_imprint', 'visibility');
        return in_array($value, self::VISIBILITIES, true) ? $value : 'always';
    }

    /**
     * Template context for the imprint, or null if there is nothing to show.
     *
     * @param bool $preview Build the context for the admin preview.
     * @return array|null
     */
    public static function export_for_template(bool $preview = false): ?array {
        $config = get_config('local_imprint');
        $context = system::instance();
        $newwindow = !isset($config->newwindow) || !empty($config->newwindow);

        $links = [];
        $linktexts = [
            'link2' => get_string('link2_text', 'local_imprint'),
            'link1' => get_string('link1_text', 'local_imprint'),
        ];
        foreach ($linktexts as $field => $text) {
            $url = trim((string) ($config->$field ?? ''));
            if ($url === '') {
                continue;
            }
            try {
                $url = (new url($url))->out(false);
            } catch (moodle_exception $e) {
                continue;
            }
            $links[] = [
                'url' => $url,
                'text' => $text,
                'newwindow' => $newwindow,
            ];
        }

        $details = [];
        $labels = [
            'publisher' => get_string('publisher_text', 'local_imprint'),
            'vidsp' => get_string('vidsp_text', 'local_imprint'),
            'dpo' => get_string('dpo_text', 'local_imprint'),
        ];
        foreach ($labels as $field => $label) {
            $value = trim((string) ($config->$field ?? ''));
            if ($value === '') {
                continue;
            }
            $lines = preg_split('/\R+/u', $value);
            $parts = [];
            foreach ($lines as $line) {
                $line = trim($line, " \t,;");
                if ($line !== '') {
                    $parts[] = format_string($line, true, ['context' => $context]);
                }
            }
            if (!$parts) {
                continue;
            }
            $details[] = [
                'field' => $field,
                'label' => $label,
                'value' => self::linkify(implode(', ', $parts), $newwindow),
            ];
        }

        if (!$links && !$details) {
            return null;
        }

        $position = $preview ? 'inline' : self::position();
        $visibility = self::visibility();

        return [
            'uniqid' => html_writer::random_id('local-imprint-'),
            'position' => $position,
            'visibility' => $visibility,
            'isfixed' => $position === 'fixed',
            'collapsible' => $visibility !== 'always' && !empty($details),
            'preview' => $preview,
            'links' => $links,
            'haslinks' => !empty($links),
            'details' => $details,
            'hasdetails' => !empty($details),
        ];
    }

    /**
     * Returns the imprint HTML for the current page and loads its JavaScript.
     *
     * @param renderer_base $output
     * @param moodle_page $page
     * @return string
     */
    public static function render_for_page(renderer_base $output, moodle_page $page): string {
        if (self::$rendered || !self::should_display($page)) {
            return '';
        }
        $data = self::export_for_template(false);
        if ($data === null) {
            return '';
        }
        self::$rendered = true;

        if ($data['isfixed'] || $data['collapsible']) {
            $page->requires->js_call_amd('local_imprint/imprint', 'init', [$data['uniqid']]);
        }
        return $output->render_from_template('local_imprint/imprint', $data);
    }

    /**
     * Returns the imprint as preview for the settings page.
     *
     * @param renderer_base $output
     * @return string
     */
    public static function render_preview(renderer_base $output): string {
        $data = self::export_for_template(true);
        if ($data === null) {
            return '';
        }
        if ($data['collapsible']) {
            $output->get_page()->requires->js_call_amd('local_imprint/imprint', 'init', [$data['uniqid']]);
        }
        return $output->render_from_template('local_imprint/imprint', $data);
    }

    /**
     * Returns the additional CSS as <style> element for the page head.
     *
     * @param moodle_page $page
     * @return string
     */
    public static function custom_css_html(moodle_page $page): string {
        if (!self::should_display($page) && $page->pagetype !== 'admin-setting-local_imprint_settings') {
            return '';
        }
        $css = trim((string) get_config('local_imprint', 'css'));
        if ($css === '') {
            return '';
        }
        // Never allow the CSS to close the style element.
        $css = str_ireplace(['</style', '<!--', '-->'], ['<\/style', '', ''], $css);
        return "<style id=\"local-imprint-css\">\n" . $css . "\n</style>\n";
    }

    /**
     * Turns e-mail addresses and web addresses in already escaped text into links.
     *
     * @param string $html Escaped text.
     * @param bool $newwindow Open web links in a new tab.
     * @return string
     */
    protected static function linkify(string $html, bool $newwindow): string {
        // Do not touch text that already contains markup from filters.
        if (strpos($html, '<a ') !== false) {
            return $html;
        }
        $html = preg_replace_callback('/(?<![\w.@\/])[\w.%+\-]+@[\w\-]+(?:\.[\w\-]+)*\.[a-z]{2,}\b/iu', function ($m) {
            return '<a href="mailto:' . $m[0] . '">' . $m[0] . '</a>';
        }, $html);
        $target = $newwindow ? ' target="_blank" rel="noopener"' : '';
        $html = preg_replace_callback('#(?<!["\w])https?://[^\s<>"\',;]+[^\s<>"\',;.)]#iu', function ($m) use ($target) {
            return '<a href="' . $m[0] . '"' . $target . '>' . $m[0] . '</a>';
        }, $html);
        return $html;
    }

    /**
     * Human readable name of a page layout.
     *
     * @param string $layout
     * @return string
     */
    public static function layout_name(string $layout): string {
        switch ($layout) {
            case 'base':
                return get_string('layout_base', 'local_imprint');
            case 'standard':
                return get_string('layout_standard', 'local_imprint');
            case 'course':
                return get_string('layout_course', 'local_imprint');
            case 'coursecategory':
                return get_string('layout_coursecategory', 'local_imprint');
            case 'incourse':
                return get_string('layout_incourse', 'local_imprint');
            case 'frontpage':
                return get_string('layout_frontpage', 'local_imprint');
            case 'admin':
                return get_string('layout_admin', 'local_imprint');
            case 'mycourses':
                return get_string('layout_mycourses', 'local_imprint');
            case 'mydashboard':
                return get_string('layout_mydashboard', 'local_imprint');
            case 'mypublic':
                return get_string('layout_mypublic', 'local_imprint');
            case 'login':
                return get_string('layout_login', 'local_imprint');
            case 'popup':
                return get_string('layout_popup', 'local_imprint');
            case 'frametop':
                return get_string('layout_frametop', 'local_imprint');
            case 'embedded':
                return get_string('layout_embedded', 'local_imprint');
            case 'maintenance':
                return get_string('layout_maintenance', 'local_imprint');
            case 'print':
                return get_string('layout_print', 'local_imprint');
            case 'redirect':
                return get_string('layout_redirect', 'local_imprint');
            case 'report':
                return get_string('layout_report', 'local_imprint');
            case 'secure':
                return get_string('layout_secure', 'local_imprint');
            default:
                return $layout;
        }
    }
}
