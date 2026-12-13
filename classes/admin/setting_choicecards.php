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
 * Single choice setting rendered as selectable cards (radio buttons) with a small sketch.
 *
 * Stores exactly like {@see \admin_setting_configselect}.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_choicecards extends \admin_setting_configselect {
    /** @var array Value => description shown below the option title. */
    protected $optiondescriptions;

    /** @var string Prefix for the CSS class of the sketch. */
    protected $sketchprefix;

    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     * @param string $defaultsetting
     * @param array $choices Value => title.
     * @param array $optiondescriptions Value => description.
     * @param string $sketchprefix CSS class prefix for the option sketch.
     */
    public function __construct(
        $name,
        $visiblename,
        $description,
        $defaultsetting,
        $choices,
        array $optiondescriptions,
        string $sketchprefix
    ) {
        parent::__construct($name, $visiblename, $description, $defaultsetting, $choices);
        $this->optiondescriptions = $optiondescriptions;
        $this->sketchprefix = $sketchprefix;
    }

    /**
     * The radio group carries its own labels.
     *
     * @return bool
     */
    #[\Override]
    public function has_custom_form_control(): bool {
        return true;
    }

    /**
     * Returns the HTML of the option cards.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        global $OUTPUT;

        if (!$this->load_choices() || empty($this->choices)) {
            return '';
        }

        $default = $this->get_defaultsetting();
        if ($data === null || !array_key_exists($data, $this->choices)) {
            $data = $default;
        }

        $options = [];
        $index = 0;
        foreach ($this->choices as $value => $title) {
            $options[] = [
                'id' => $this->get_id() . '_' . $index++,
                'value' => $value,
                'title' => $title,
                'description' => $this->optiondescriptions[$value] ?? '',
                'checked' => (string) $value === (string) $data,
                'isdefault' => (string) $value === (string) $default,
                'sketch' => $this->sketchprefix . '-' . $value,
            ];
        }

        $element = $OUTPUT->render_from_template('local_imprint/setting_choicecards', [
            'id' => $this->get_id(),
            'label' => (string) $this->visiblename,
            'name' => $this->get_full_name(),
            'readonly' => $this->is_readonly(),
            'options' => $options,
        ]);

        $defaultinfo = (!is_null($default) && isset($this->choices[$default])) ? $this->choices[$default] : null;
        return format_admin_setting($this, $this->visiblename, $element, $this->description, true, '', $defaultinfo, $query);
    }
}
