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

/**
 * Upgrade steps for local_imprint.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrades the plugin.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_imprint_upgrade($oldversion) {

    if ($oldversion < 2026121300) {
        // 1. The visibility select ('yes'/'no') becomes a switch ('1'/'0').
        $enabled = get_config('local_imprint', 'enabled');
        if ($enabled !== false && $enabled !== '0' && $enabled !== '1') {
            set_config('enabled', $enabled === 'no' ? 0 : 1, 'local_imprint');
        }

        // 2. The former inline styles (desktop + mobile) are replaced by a responsive layout.
        // Customised values are kept as a deactivated comment in the new CSS field, so nothing is lost
        // but nothing breaks the new layout either.
        $normalise = function ($css): string {
            return preg_replace('/\s+/', '', (string) $css);
        };
        $olddefaultcss = "position: fixed;\nbottom: 0px;\nleft: 0px;\nright: 0px;\n" .
            "background-color: rgba(255, 255, 255, 1.0);\ntext-align: center;\npadding: 10px;\nmargin: 0px;\n" .
            "font-size: 10px;\nz-index: 99;\nmargin-top: 50px;";
        $olddefaultmobile = "position: relative !important;\n";

        $oldcss = get_config('local_imprint', 'css');
        $oldmobile = get_config('local_imprint', 'css_mobile');
        $keep = [];
        if ($oldcss !== false && trim($oldcss) !== '' && $normalise($oldcss) !== $normalise($olddefaultcss)) {
            $keep[] = ".local-imprint {\n" . trim($oldcss) . "\n}";
        }
        if ($oldmobile !== false && trim($oldmobile) !== '' && $normalise($oldmobile) !== $normalise($olddefaultmobile)) {
            $keep[] = "@media (max-width: 1000px) {\n    .local-imprint {\n" . trim($oldmobile) . "\n    }\n}";
        }

        $newcss = '';
        if ($keep) {
            $comment = str_replace('*/', '* /', implode("\n\n", $keep));
            $newcss = "/* " . get_string('upgrade_oldcss', 'local_imprint') . "\n\n" . $comment . "\n*/\n";
        }
        set_config('css', $newcss, 'local_imprint');
        unset_config('css_mobile', 'local_imprint');

        upgrade_plugin_savepoint(true, 2026121300, 'local', 'imprint');
    }

    return true;
}
