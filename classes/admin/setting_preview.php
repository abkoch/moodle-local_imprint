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
 * Read-only "setting" showing a preview of the imprint with the saved values.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_preview extends \admin_setting_heading {
    /**
     * Returns the HTML of the preview.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = ''): string {
        global $OUTPUT;
        $preview = \local_imprint\output\imprint::render_preview($OUTPUT);
        if ($preview === '') {
            $preview = $OUTPUT->notification(get_string('preview_empty', 'local_imprint'), 'info', false);
        }
        return $OUTPUT->render_from_template('local_imprint/preview_panel', [
            'heading' => $this->visiblename,
            'description' => $this->description,
            'preview' => $preview,
        ]);
    }
}
