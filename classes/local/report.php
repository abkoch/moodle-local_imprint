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

namespace local_imprint\local;

/**
 * Turns validation results into template contexts (used by PHP and by the web service for the live check).
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report {
    /** @var array|null Cached result for the saved configuration during this request. */
    protected static $configresult = null;

    /**
     * Validation result of the saved configuration (cached per request).
     *
     * @param bool $reset Force a new check.
     * @return array
     */
    public static function config_result(bool $reset = false): array {
        if ($reset || self::$configresult === null) {
            self::$configresult = validator::validate_config();
        }
        return self::$configresult;
    }

    /**
     * Template context for the feedback area of one field, based on the saved configuration.
     *
     * @param string $field
     * @return array
     */
    public static function field_context(string $field): array {
        $result = self::config_result();
        return self::export_field($field, $result['fields'][$field]);
    }

    /**
     * Template context for one field.
     *
     * @param string $field
     * @param array $fieldresult One entry of validator::validate()['fields'].
     * @return array
     */
    public static function export_field(string $field, array $fieldresult): array {
        $issues = [];
        foreach ($fieldresult['issues'] as $issue) {
            $issues[] = [
                'level' => $issue['level'],
                'code' => $issue['code'],
                'message' => $issue['message'],
                'icon' => $issue['level'],
                'iserror' => $issue['level'] === validator::LEVEL_ERROR,
                'iswarning' => $issue['level'] === validator::LEVEL_WARNING,
                'isinfo' => $issue['level'] === validator::LEVEL_INFO,
            ];
        }
        $state = $fieldresult['state'];
        return [
            'field' => $field,
            'label' => self::field_label($field),
            'state' => $state,
            'icon' => $state,
            'statetext' => self::state_text($state),
            'required' => (bool) $fieldresult['required'],
            'isok' => $state === 'ok',
            'isempty' => $state === 'empty',
            'iswarning' => $state === validator::LEVEL_WARNING,
            'iserror' => $state === validator::LEVEL_ERROR,
            'issues' => $issues,
            'hasissues' => !empty($issues),
        ];
    }

    /**
     * Template context for the overall status panel.
     *
     * @param array|null $result A validation result, or null for the saved configuration.
     * @return array
     */
    public static function status_context(?array $result = null): array {
        $result = $result ?? self::config_result();
        $status = $result['status'];

        $fields = [];
        $counts = ['ok' => 0, 'warning' => 0, 'error' => 0];
        foreach ($result['fields'] as $field => $fieldresult) {
            $fields[] = self::export_field($field, $fieldresult);
            if ($fieldresult['state'] === validator::LEVEL_ERROR) {
                $counts['error']++;
            } else if ($fieldresult['state'] === validator::LEVEL_WARNING) {
                $counts['warning']++;
            } else {
                $counts['ok']++;
            }
        }

        return [
            'status' => $status,
            'icon' => [validator::STATUS_COMPLETE => 'ok', validator::STATUS_CHECK => 'warning',
                validator::STATUS_INCOMPLETE => 'error'][$status],
            'iscomplete' => $status === validator::STATUS_COMPLETE,
            'ischeck' => $status === validator::STATUS_CHECK,
            'isincomplete' => $status === validator::STATUS_INCOMPLETE,
            'title' => self::status_title($status),
            'summary' => self::status_summary($status, $counts),
            'fields' => $fields,
        ];
    }

    /**
     * Label of a content field.
     *
     * @param string $field
     * @return string
     */
    public static function field_label(string $field): string {
        switch ($field) {
            case 'publisher':
                return get_string('publisher', 'local_imprint');
            case 'vidsp':
                return get_string('vidsp', 'local_imprint');
            case 'dpo':
                return get_string('dpo', 'local_imprint');
            case 'link2':
                return get_string('link2', 'local_imprint');
            case 'link1':
                return get_string('link1', 'local_imprint');
            default:
                throw new \core\exception\coding_exception('Unknown field: ' . $field);
        }
    }

    /**
     * Text for the state of a field.
     *
     * @param string $state
     * @return string
     */
    protected static function state_text(string $state): string {
        switch ($state) {
            case validator::LEVEL_ERROR:
                return get_string('state_error', 'local_imprint');
            case validator::LEVEL_WARNING:
                return get_string('state_warning', 'local_imprint');
            case 'empty':
                return get_string('state_empty', 'local_imprint');
            default:
                return get_string('state_ok', 'local_imprint');
        }
    }

    /**
     * Title of the overall status.
     *
     * @param string $status
     * @return string
     */
    protected static function status_title(string $status): string {
        switch ($status) {
            case validator::STATUS_INCOMPLETE:
                return get_string('status_incomplete', 'local_imprint');
            case validator::STATUS_CHECK:
                return get_string('status_check', 'local_imprint');
            default:
                return get_string('status_complete', 'local_imprint');
        }
    }

    /**
     * Summary of the overall status.
     *
     * @param string $status
     * @param int[] $counts Number of fields per state (ok, warning, error).
     * @return string
     */
    protected static function status_summary(string $status, array $counts): string {
        switch ($status) {
            case validator::STATUS_INCOMPLETE:
                return get_string('status_incomplete_desc', 'local_imprint', $counts['error']);
            case validator::STATUS_CHECK:
                return get_string('status_check_desc', 'local_imprint', $counts['warning']);
            default:
                return get_string('status_complete_desc', 'local_imprint');
        }
    }
}
