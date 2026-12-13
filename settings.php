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
 * Plugin administration pages are defined here.
 *
 * @package     local_imprint
 * @category    admin
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new \local_imprint\admin\settingspage_tabs(
        'local_imprint_settings',
        new \core\lang_string('pluginname', 'local_imprint')
    );

    if ($ADMIN->fulltree) {
        // Tab "Overview": legal notice, switch, status, preview.
        $tab = new admin_settingpage('local_imprint_overview', new \core\lang_string('tab_overview', 'local_imprint'));

        $tab->add(new admin_setting_heading(
            'local_imprint_overview_notice',
            '',
            \core\output\html_writer::div(
                get_string('disclaimer', 'local_imprint'),
                'alert alert-warning local-imprint-disclaimer',
                ['role' => 'note']
            )
        ));

        $tab->add(new \local_imprint\admin\setting_switch(
            'local_imprint/enabled',
            new \core\lang_string('enabled', 'local_imprint'),
            new \core\lang_string('enabled_desc', 'local_imprint'),
            1,
            get_string('enabled_on', 'local_imprint'),
            get_string('enabled_off', 'local_imprint')
        ));

        $tab->add(new \local_imprint\admin\setting_status(
            'local_imprint_status',
            new \core\lang_string('status_heading', 'local_imprint')
        ));

        $tab->add(new \local_imprint\admin\setting_preview(
            'local_imprint_preview',
            new \core\lang_string('preview_heading', 'local_imprint'),
            new \core\lang_string('preview_desc', 'local_imprint')
        ));

        $settings->add($tab);

        // Tab "Content": the imprint fields with plausibility check.
        $tab = new admin_settingpage('local_imprint_content', new \core\lang_string('tab_content', 'local_imprint'));

        $tab->add(new admin_setting_heading(
            'local_imprint_content_notice',
            '',
            \core\output\html_writer::div(
                get_string('disclaimer_content', 'local_imprint'),
                'alert alert-info local-imprint-disclaimer',
                ['role' => 'note']
            )
        ));

        $tab->add(new \local_imprint\admin\setting_textarea(
            'local_imprint/publisher',
            new \core\lang_string('publisher', 'local_imprint'),
            new \core\lang_string('publisher_desc', 'local_imprint'),
            '',
            PARAM_TEXT,
            60,
            4
        ));

        $tab->add(new \local_imprint\admin\setting_textarea(
            'local_imprint/vidsp',
            new \core\lang_string('vidsp', 'local_imprint'),
            new \core\lang_string('vidsp_desc', 'local_imprint'),
            '',
            PARAM_TEXT,
            60,
            3
        ));

        $tab->add(new \local_imprint\admin\setting_textarea(
            'local_imprint/dpo',
            new \core\lang_string('dpo', 'local_imprint'),
            new \core\lang_string('dpo_desc', 'local_imprint'),
            '',
            PARAM_TEXT,
            60,
            3
        ));

        $tab->add(new \local_imprint\admin\setting_url(
            'local_imprint/link2',
            new \core\lang_string('link2', 'local_imprint'),
            new \core\lang_string('link2_descr', 'local_imprint')
        ));

        $tab->add(new \local_imprint\admin\setting_url(
            'local_imprint/link1',
            new \core\lang_string('link1', 'local_imprint'),
            new \core\lang_string('link1_descr', 'local_imprint')
        ));

        $settings->add($tab);

        // Tab "Appearance": position, visibility, excluded page layouts, CSS.
        $tab = new admin_settingpage('local_imprint_appearance', new \core\lang_string('tab_appearance', 'local_imprint'));

        $tab->add(new \local_imprint\admin\setting_choicecards(
            'local_imprint/position',
            new \core\lang_string('position', 'local_imprint'),
            new \core\lang_string('position_desc', 'local_imprint'),
            'fixed',
            [
                'fixed' => get_string('position_fixed', 'local_imprint'),
                'inline' => get_string('position_inline', 'local_imprint'),
            ],
            [
                'fixed' => get_string('position_fixed_desc', 'local_imprint'),
                'inline' => get_string('position_inline_desc', 'local_imprint'),
            ],
            'local-imprint-sketch--pos'
        ));

        $tab->add(new \local_imprint\admin\setting_choicecards(
            'local_imprint/visibility',
            new \core\lang_string('visibility', 'local_imprint'),
            new \core\lang_string('visibility_desc', 'local_imprint'),
            'always',
            [
                'always' => get_string('visibility_always', 'local_imprint'),
                'collapsible' => get_string('visibility_collapsible', 'local_imprint'),
                'hover' => get_string('visibility_hover', 'local_imprint'),
            ],
            [
                'always' => get_string('visibility_always_desc', 'local_imprint'),
                'collapsible' => get_string('visibility_collapsible_desc', 'local_imprint'),
                'hover' => get_string('visibility_hover_desc', 'local_imprint'),
            ],
            'local-imprint-sketch--vis'
        ));

        $layouts = [];
        foreach (\local_imprint\output\imprint::LAYOUTS as $layout) {
            $layouts[$layout] = get_string('layoutoption', 'local_imprint', (object) [
                'name' => \local_imprint\output\imprint::layout_name($layout),
                'layout' => $layout,
            ]);
        }
        $tab->add(new admin_setting_configmulticheckbox(
            'local_imprint/excludelayouts',
            new \core\lang_string('excludelayouts', 'local_imprint'),
            new \core\lang_string('excludelayouts_desc', 'local_imprint'),
            array_fill_keys(\local_imprint\output\imprint::DEFAULT_EXCLUDED_LAYOUTS, 1),
            $layouts
        ));

        $tab->add(new \local_imprint\admin\setting_css(
            'local_imprint/css',
            new \core\lang_string('css', 'local_imprint'),
            new \core\lang_string('css_descr', 'local_imprint'),
            ''
        ));

        $settings->add($tab);

        // Tab "Settings": behaviour.
        $tab = new admin_settingpage('local_imprint_behaviour', new \core\lang_string('tab_settings', 'local_imprint'));

        $tab->add(new admin_setting_configcheckbox(
            'local_imprint/newwindow',
            new \core\lang_string('newwindow', 'local_imprint'),
            new \core\lang_string('newwindow_desc', 'local_imprint'),
            1
        ));

        $tab->add(new admin_setting_configselect(
            'local_imprint/country',
            new \core\lang_string('country', 'local_imprint'),
            new \core\lang_string('country_desc', 'local_imprint'),
            'de',
            [
                'de' => get_string('country_de', 'local_imprint'),
                'at' => get_string('country_at', 'local_imprint'),
                'ch' => get_string('country_ch', 'local_imprint'),
                'other' => get_string('country_other', 'local_imprint'),
            ]
        ));

        $settings->add($tab);
    }

    $ADMIN->add('localplugins', $settings);
}
