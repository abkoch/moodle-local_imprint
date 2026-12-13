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

/**
 * Checkbox setting displayed as an accessible toggle switch.
 *
 * Stores the same values as {@see \admin_setting_configcheckbox} ('1' / '0').
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_switch extends \admin_setting_configcheckbox {
    /** @var string Text shown when switched on. */
    protected $ontext;

    /** @var string Text shown when switched off. */
    protected $offtext;

    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     * @param string $defaultsetting
     * @param string $ontext State text when switched on.
     * @param string $offtext State text when switched off.
     */
    public function __construct($name, $visiblename, $description, $defaultsetting, string $ontext, string $offtext) {
        parent::__construct($name, $visiblename, $description, $defaultsetting);
        $this->ontext = $ontext;
        $this->offtext = $offtext;
    }

    /**
     * The switch label is rendered next to the control, so the title is not a <label>.
     *
     * @return bool
     */
    #[\Override]
    public function has_custom_form_control(): bool {
        return true;
    }

    /**
     * Returns the HTML of the switch.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        $id = $this->get_id();
        $checked = (string) $data === $this->yes;

        $attributes = [
            'type' => 'checkbox',
            'id' => $id,
            'name' => $this->get_full_name(),
            'value' => $this->yes,
            'role' => 'switch',
            'class' => 'local-imprint-switch__input',
            'aria-labelledby' => $id . '_label ' . $id . '_state',
        ];
        if ($checked) {
            $attributes['checked'] = 'checked';
        }
        if ($this->is_readonly()) {
            $attributes['disabled'] = 'disabled';
        }

        $element = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $this->get_full_name(), 'value' => $this->no]);
        $element .= html_writer::start_div('local-imprint-switch');
        $element .= html_writer::empty_tag('input', $attributes);
        $element .= html_writer::tag(
            'label',
            html_writer::span(s($this->ontext), 'local-imprint-switch__on') .
            html_writer::span(s($this->offtext), 'local-imprint-switch__off'),
            ['for' => $id, 'id' => $id . '_state', 'class' => 'local-imprint-switch__label']
        );
        $element .= html_writer::end_div();

        $default = $this->get_defaultsetting();
        $defaultinfo = null;
        if (!is_null($default)) {
            $defaultinfo = (string) $default === $this->yes ? $this->ontext : $this->offtext;
        }

        return format_admin_setting($this, $this->visiblename, $element, $this->description, true, '', $defaultinfo, $query);
    }
}
