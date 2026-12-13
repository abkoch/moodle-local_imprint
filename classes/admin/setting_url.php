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
 * URL field for imprint content with syntax check and plausibility feedback.
 *
 * An empty value is allowed (it is reported as missing by the plausibility check instead).
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_url extends \admin_setting_configtext {
    use feedback_trait;

    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     * @param string $defaultsetting
     */
    public function __construct($name, $visiblename, $description, $defaultsetting = '') {
        parent::__construct($name, $visiblename, $description, $defaultsetting, PARAM_RAW_TRIMMED, 60);
        $this->set_force_ltr(true);
    }

    /**
     * Validates the URL syntax. Only real syntax errors block saving.
     *
     * @param string $data
     * @return true|string True or error message.
     */
    #[\Override]
    public function validate($data): bool|string {
        $data = trim((string) $data);
        if ($data === '') {
            return true;
        }
        if (preg_match('/\s/', $data)) {
            return get_string('v_link_spaces', 'local_imprint');
        }
        if (strpos($data, '/') === 0 && strpos($data, '//') !== 0) {
            return clean_param($data, PARAM_LOCALURL) !== '' ? true : get_string('link_error', 'local_imprint');
        }
        if (!preg_match('#^https?://#i', $data)) {
            return get_string('v_link_noscheme', 'local_imprint');
        }
        if (clean_param($data, PARAM_URL) === '' || !parse_url($data, PHP_URL_HOST)) {
            return get_string('link_error', 'local_imprint');
        }
        return true;
    }

    /**
     * Returns the HTML of the setting.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        global $OUTPUT;

        $default = $this->get_defaultsetting();
        $context = (object) [
            'size' => $this->size,
            'id' => $this->get_id(),
            'name' => $this->get_full_name(),
            'value' => $data,
            'forceltr' => $this->get_force_ltr(),
            'readonly' => $this->is_readonly(),
            'data' => $this->datavalues ?? [],
            'maxcharacter' => false,
        ];
        $element = $OUTPUT->render_from_template('core_admin/setting_configtext', $context);
        $element .= $this->feedback_html();

        return format_admin_setting($this, $this->visiblename, $element, $this->description, true, '', $default, $query);
    }
}
