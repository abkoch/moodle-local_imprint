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

namespace local_imprint\admin;

/**
 * Text area for additional CSS with a basic syntax check.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_css extends \admin_setting_configtextarea {
    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     * @param string $defaultsetting
     */
    public function __construct($name, $visiblename, $description, $defaultsetting = '') {
        parent::__construct($name, $visiblename, $description, $defaultsetting, PARAM_RAW, 60, 12);
        $this->set_force_ltr(true);
    }

    /**
     * Rejects markup and unbalanced braces.
     *
     * @param string $data
     * @return true|string
     */
    #[\Override]
    public function validate($data): bool|string {
        $parent = parent::validate($data);
        if ($parent !== true) {
            return $parent;
        }
        // Reject HTML tags and comments (but allow the "<" of media query ranges like "(400px < width)").
        if (preg_match('/<\s*\/?\s*(?:style|script|link|iframe|img|svg|meta|object|embed|base)\b|<!--/i', $data)) {
            return get_string('css_error_markup', 'local_imprint');
        }
        $withoutcomments = preg_replace('#/\*.*?\*/#s', '', $data);
        $withoutstrings = preg_replace('/"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'/s', '""', $withoutcomments);
        if (substr_count($withoutstrings, '{') !== substr_count($withoutstrings, '}')) {
            return get_string('css_error_braces', 'local_imprint');
        }
        return true;
    }

    /**
     * Returns the HTML of the setting (monospace editor).
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        $html = parent::output_html($data, $query);
        // Mark the text area so that it is shown in a monospace font.
        return str_replace('<textarea ', '<textarea spellcheck="false" data-local-imprint-css="1" ', $html);
    }
}
