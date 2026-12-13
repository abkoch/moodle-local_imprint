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

use local_imprint\local\report;

/**
 * Read-only "setting" showing the completeness status of the imprint and the legal notice.
 *
 * The status is computed when the page is rendered, i.e. it always reflects the saved values.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_status extends \admin_setting_heading {
    /**
     * Constructor.
     *
     * @param string $name
     * @param string $heading
     */
    public function __construct($name, $heading) {
        parent::__construct($name, $heading, '');
    }

    /**
     * Returns the HTML of the status panel.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        global $OUTPUT;
        $context = report::status_context(report::config_result(true));
        $context['heading'] = $this->visiblename;
        return $OUTPUT->render_from_template('local_imprint/status_panel', $context);
    }
}
