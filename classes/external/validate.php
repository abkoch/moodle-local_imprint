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

namespace local_imprint\external;

use core\context\system;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_imprint\local\report;
use local_imprint\local\validator;

/**
 * Live plausibility check for the settings page.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class validate extends external_api {
    /**
     * Parameter definition.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'values' => new external_multiple_structure(
                new external_single_structure([
                    'name' => new external_value(PARAM_ALPHANUMEXT, 'Field name'),
                    'value' => new external_value(PARAM_RAW, 'Current (unsaved) value'),
                ])
            ),
            'country' => new external_value(PARAM_ALPHA, 'Country profile for the address check', VALUE_DEFAULT, 'de'),
        ]);
    }

    /**
     * Checks the given values.
     *
     * @param array $values
     * @param string $country
     * @return array
     */
    public static function execute(array $values, string $country = 'de'): array {
        $params = self::validate_parameters(self::execute_parameters(), ['values' => $values, 'country' => $country]);

        $context = system::instance();
        self::validate_context($context);
        require_capability('moodle/site:config', $context);

        $input = [];
        foreach ($params['values'] as $item) {
            if (in_array($item['name'], validator::FIELDS, true)) {
                $input[$item['name']] = \core_text::substr((string) $item['value'], 0, 5000);
            }
        }

        return report::status_context(validator::validate($input, $params['country']));
    }

    /**
     * Return definition.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        $issue = new external_single_structure([
            'level' => new external_value(PARAM_ALPHA, 'error, warning or info'),
            'code' => new external_value(PARAM_ALPHANUMEXT, 'Issue code'),
            'message' => new external_value(PARAM_TEXT, 'Message'),
            'icon' => new external_value(PARAM_ALPHA, 'Icon'),
            'iserror' => new external_value(PARAM_BOOL, 'Is error'),
            'iswarning' => new external_value(PARAM_BOOL, 'Is warning'),
            'isinfo' => new external_value(PARAM_BOOL, 'Is info'),
        ]);
        $field = new external_single_structure([
            'field' => new external_value(PARAM_ALPHANUMEXT, 'Field name'),
            'label' => new external_value(PARAM_TEXT, 'Field label'),
            'state' => new external_value(PARAM_ALPHA, 'ok, empty, warning or error'),
            'icon' => new external_value(PARAM_ALPHA, 'Icon'),
            'statetext' => new external_value(PARAM_TEXT, 'State as text'),
            'required' => new external_value(PARAM_BOOL, 'Required field'),
            'isok' => new external_value(PARAM_BOOL, 'State ok'),
            'isempty' => new external_value(PARAM_BOOL, 'State empty'),
            'iswarning' => new external_value(PARAM_BOOL, 'State warning'),
            'iserror' => new external_value(PARAM_BOOL, 'State error'),
            'issues' => new external_multiple_structure($issue),
            'hasissues' => new external_value(PARAM_BOOL, 'Has issues'),
        ]);
        return new external_single_structure([
            'status' => new external_value(PARAM_ALPHA, 'complete, check or incomplete'),
            'icon' => new external_value(PARAM_ALPHA, 'Icon'),
            'iscomplete' => new external_value(PARAM_BOOL, 'Complete'),
            'ischeck' => new external_value(PARAM_BOOL, 'Check recommended'),
            'isincomplete' => new external_value(PARAM_BOOL, 'Incomplete'),
            'title' => new external_value(PARAM_TEXT, 'Status title'),
            'summary' => new external_value(PARAM_TEXT, 'Status summary'),
            'fields' => new external_multiple_structure($field),
        ]);
    }
}
