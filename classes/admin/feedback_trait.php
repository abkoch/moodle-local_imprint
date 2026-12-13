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
use local_imprint\local\report;

/**
 * Adds the plausibility feedback area below a content setting.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait feedback_trait {
    /**
     * Returns the feedback area for this setting, pre-filled with the result for the saved value.
     *
     * The admin JavaScript replaces the content while typing.
     *
     * @return string HTML
     */
    protected function feedback_html(): string {
        global $OUTPUT;
        $field = report::field_context($this->name);
        return html_writer::div(
            $OUTPUT->render_from_template('local_imprint/feedback', $field),
            'local-imprint-feedback',
            [
                'data-local-imprint-feedback' => $this->name,
                'id' => $this->get_id() . '_feedback',
                'aria-live' => 'polite',
            ]
        );
    }
}
