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

use core\output\html_writer;
use local_imprint\local\validator;

/**
 * Settings page with tabs for local_imprint.
 *
 * Uses the tab implementation of theme_boost (a core theme that is always present and
 * whose template follows the Bootstrap version of the running Moodle release), and adds
 * the plugin's admin JavaScript (live validation, remembered tab).
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settingspage_tabs extends \theme_boost_admin_settingspage_tabs {
    /**
     * Generate the HTML output.
     *
     * @return string
     */
    #[\Override]
    public function output_html(): string {
        global $PAGE;

        $html = parent::output_html();
        if ($html === '') {
            return '';
        }

        $fields = [];
        foreach (validator::FIELDS as $field) {
            $fields[] = ['name' => $field, 'id' => 'id_s_local_imprint_' . $field];
        }
        $PAGE->requires->js_call_amd('local_imprint/admin', 'init', [[
            'fields' => $fields,
            'countryid' => 'id_s_local_imprint_country',
        ]]);

        return html_writer::div($html, 'local-imprint-admin');
    }
}
