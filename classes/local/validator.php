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
 * Heuristic plausibility check of the imprint content fields.
 *
 * This is a filling aid only. It checks the syntax and, as far as this is possible with
 * simple heuristics, the plausibility of the entered data. It does not and cannot replace
 * a legal review.
 *
 * @package     local_imprint
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class validator {
    /** @var string Issue level: something is missing or definitely wrong. */
    public const LEVEL_ERROR = 'error';
    /** @var string Issue level: something might be wrong. */
    public const LEVEL_WARNING = 'warning';
    /** @var string Issue level: hint only. */
    public const LEVEL_INFO = 'info';

    /** @var string Overall status: all required fields are filled and no warnings. */
    public const STATUS_COMPLETE = 'complete';
    /** @var string Overall status: required fields filled, but there are warnings. */
    public const STATUS_CHECK = 'check';
    /** @var string Overall status: at least one required field is missing or invalid. */
    public const STATUS_INCOMPLETE = 'incomplete';

    /** @var string[] All content fields in display order. */
    public const FIELDS = ['publisher', 'vidsp', 'dpo', 'link2', 'link1'];

    /** @var string[] Fields that are required for a complete imprint. */
    public const REQUIRED = ['publisher', 'link2', 'link1'];

    /** @var string[] Supported country profiles for the address check. */
    public const COUNTRIES = ['de', 'at', 'ch', 'other'];

    /** @var string Pattern for typical placeholder texts. */
    protected const PLACEHOLDER = '/\b(?:Muster(?:mann|frau|stra(?:ß|ss)e|str\.|stadt|dorf|weg|schule|firma|gmbh)|Max\s+Muster|' .
        'Erika\s+Muster|Lorem\s+ipsum|John\s+Doe|Jane\s+Doe|TODO|TBD|xxx+)\b|\?\?\?|' .
        '@example\.(?:com|org|net|de)|\bexample\.(?:com|org|net|de)\b/iu';

    /** @var string Pattern for a post office box. */
    protected const POBOX = '/\b(?:Postfach|Postbox|P\.?\s?O\.?\s?Box|Pf\.)\s*\d*/iu';

    /** @var string Pattern for a street with house number (house number up to 4 digits, optional suffix/range). */
    protected const STREET = '/\p{L}[\p{L}\'’.\-]*(?:[ \t]+[\p{L}\'’.\-]+){0,4}[ \t]+\d{1,4}[ \t]*[a-zA-Z]?' .
        '(?:[ \t]*[-–\/][ \t]*\d{1,4}[ \t]*[a-zA-Z]?)?(?!\d)/u';

    /** @var string Pattern for typical street names without a house number. */
    protected const STREETWORD = '/(?:stra(?:ß|ss)e|str\.|weg|platz|allee|gasse|ring|damm|ufer|chaussee|markt|steig|pfad|' .
        'promenade|graben|hof)\b/iu';

    /** @var string Pattern for a legal entity or a public body. */
    protected const LEGALENTITY = '/\b(?:gGmbH|GmbH|mbH|UG|AG|SE|e\.\s?V\.|eG|KG|OHG|GbR|Stiftung|KdöR|AöR|Körperschaft|Anstalt|' .
        'Verein|Universität|Hochschule|Schule|Gymnasium|Akademie|Ministerium|Landkreis|Gemeinde|Stadt|Land|Kreis|Amt|' .
        'Behörde|Institut|University|College|Ltd\.?|Inc\.?)\b/u';

    /** @var string Pattern for roles or departments that are not a natural person. */
    protected const ROLEWORDS = '/\b(?:Schulleitung|Redaktion|Verwaltung|Sekretariat|Team|Abteilung|Leitung|Geschäftsführung|' .
        'Vorstand|Präsidium|Rektorat|Direktion|Webmaster|Administration|Support|Office|Editorial)\b/iu';

    /** @var string Pattern for something that looks like a person's name (two capitalised words). */
    protected const PERSONNAME = '/(?:\b(?:Dr|Prof|Dipl|Mag)\.\s*)*\p{Lu}[\p{Ll}\'’\-]+(?:\s+\p{Lu}\.)?\s+' .
        '(?:(?:von|van|de|zu|der|den)\s+)*\p{Lu}[\p{Ll}\'’\-]+/u';

    /** @var string Pattern for a reference to an address given elsewhere. */
    protected const SEEABOVE = '/\b(?:wie\s+oben|s\.\s?o\.|siehe\s+oben|siehe\s+Herausgeber|wie\s+Herausgeber|Anschrift\s+wie|' .
        'see\s+above|as\s+above)\b/iu';

    /** @var string Simple e-mail pattern. */
    protected const EMAIL = '/[\p{L}0-9._%+\-]+@[\p{L}0-9.\-]+\.[\p{L}]{2,}/u';

    /** @var string Pattern for a phone number (at least six digits). */
    protected const PHONE = '/(?:\+|\b00|\(0|\b0)[\d\s\/\-()]{5,}\d/u';

    /**
     * Validates all content fields.
     *
     * @param array $values Field name => value. Missing fields count as empty.
     * @param string $country Country profile for the address check (de, at, ch, other).
     * @return array ['status' => string, 'fields' => [name => ['state' => string, 'issues' => [['level', 'message']]]]]
     */
    public static function validate(array $values, string $country = 'de'): array {
        if (!in_array($country, self::COUNTRIES, true)) {
            $country = 'de';
        }

        $clean = [];
        foreach (self::FIELDS as $field) {
            $clean[$field] = self::normalise((string) ($values[$field] ?? ''));
        }

        $fields = [
            'publisher' => self::check_publisher($clean['publisher'], $country),
            'vidsp' => self::check_vidsp($clean['vidsp'], $country),
            'dpo' => self::check_dpo($clean['dpo'], $country),
            'link2' => self::check_link($clean['link2'], 'imprint'),
            'link1' => self::check_link($clean['link1'], 'privacy'),
        ];

        // Cross field check: both links point to the same page.
        if ($clean['link1'] !== '' && self::same_url($clean['link1'], $clean['link2'])) {
            $fields['link1'][] = self::issue(self::LEVEL_WARNING, 'v_link_same');
        }

        // Hint for sites that use the Moodle policies tool.
        if ($clean['link1'] === '' && ($policyurl = self::policy_url()) !== null) {
            $fields['link1'][] = self::issue(self::LEVEL_INFO, 'v_link_policytool', $policyurl);
        }

        $result = ['status' => self::STATUS_COMPLETE, 'fields' => []];
        foreach (self::FIELDS as $field) {
            $issues = $fields[$field];
            $state = 'ok';
            foreach ($issues as $issue) {
                if ($issue['level'] === self::LEVEL_ERROR) {
                    $state = self::LEVEL_ERROR;
                    break;
                }
                if ($issue['level'] === self::LEVEL_WARNING) {
                    $state = self::LEVEL_WARNING;
                }
            }
            if ($state === 'ok' && $clean[$field] === '') {
                $state = 'empty';
            }
            $result['fields'][$field] = [
                'state' => $state,
                'required' => in_array($field, self::REQUIRED, true),
                'issues' => $issues,
            ];

            if ($state === self::LEVEL_ERROR) {
                $result['status'] = self::STATUS_INCOMPLETE;
            } else if ($state === self::LEVEL_WARNING && $result['status'] === self::STATUS_COMPLETE) {
                $result['status'] = self::STATUS_CHECK;
            }
        }

        return $result;
    }

    /**
     * Validates the values currently stored in the plugin configuration.
     *
     * @return array See {@see validate()}.
     */
    public static function validate_config(): array {
        $config = get_config('local_imprint');
        $values = [];
        foreach (self::FIELDS as $field) {
            $values[$field] = $config->$field ?? '';
        }
        return self::validate($values, $config->country ?? 'de');
    }

    /**
     * Checks the publisher field (name and postal address).
     *
     * @param string $value
     * @param string $country
     * @return array List of issues.
     */
    protected static function check_publisher(string $value, string $country): array {
        if ($value === '') {
            return [self::issue(self::LEVEL_ERROR, 'v_required')];
        }

        $issues = self::check_placeholder($value);

        if (!self::has_name_segment($value)) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_publisher_noname');
        }

        $issues = array_merge($issues, self::check_address($value, $country, true));

        if (preg_match(self::LEGALENTITY, $value)) {
            $issues[] = self::issue(self::LEVEL_INFO, 'v_publisher_legalentity');
        }

        if (\core_text::strlen($value) > 300) {
            $issues[] = self::issue(self::LEVEL_INFO, 'v_toolong');
        }

        return $issues;
    }

    /**
     * Checks the "responsible according to press law" field (natural person with name and address).
     *
     * @param string $value
     * @param string $country
     * @return array List of issues.
     */
    protected static function check_vidsp(string $value, string $country): array {
        if ($value === '') {
            return [self::issue(self::LEVEL_INFO, 'v_vidsp_empty')];
        }

        $issues = self::check_placeholder($value);

        $hasname = (bool) preg_match(self::PERSONNAME, self::strip_legal_entities($value));
        if (!$hasname && (preg_match(self::LEGALENTITY . 'i', $value) || preg_match(self::ROLEWORDS, $value))) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_vidsp_organisation');
        } else if (!$hasname) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_vidsp_noname');
        }

        if (preg_match(self::SEEABOVE, $value)) {
            $issues[] = self::issue(self::LEVEL_INFO, 'v_vidsp_seeabove');
        } else {
            $issues = array_merge($issues, self::check_address($value, $country, false, 'v_vidsp_noaddress'));
        }

        return $issues;
    }

    /**
     * Checks the data protection officer field (some way of contact).
     *
     * @param string $value
     * @param string $country
     * @return array List of issues.
     */
    protected static function check_dpo(string $value, string $country): array {
        if ($value === '') {
            return [self::issue(self::LEVEL_INFO, 'v_dpo_empty')];
        }

        $issues = self::check_placeholder($value);
        $hascontact = false;
        $invalidemail = false;

        if (strpos($value, '@') !== false) {
            // Check every token containing an @ sign.
            preg_match_all('/\S*@\S*/u', $value, $matches);
            foreach ($matches[0] as $candidate) {
                $candidate = trim($candidate, " \t,;:()<>[]\"'");
                $candidate = preg_replace('/^(?:mailto:|e-?mail:?)/i', '', $candidate);
                if (self::is_valid_email($candidate)) {
                    $hascontact = true;
                } else {
                    $issues[] = self::issue(self::LEVEL_ERROR, 'v_email_invalid', $candidate);
                    $invalidemail = true;
                }
            }
        }

        if (preg_match_all(self::PHONE, $value, $phones)) {
            foreach ($phones[0] as $phone) {
                if (strlen(preg_replace('/\D/', '', $phone)) >= 6) {
                    $hascontact = true;
                }
            }
        }

        if (preg_match('#https?://\S+#i', $value)) {
            $hascontact = true;
        }

        if (preg_match(self::postcode_pattern($country), $value)) {
            $hascontact = true;
        }

        if (!$hascontact && !$invalidemail) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_dpo_nocontact');
        }

        return $issues;
    }

    /**
     * Checks a link field.
     *
     * @param string $value
     * @param string $type Either 'imprint' or 'privacy'.
     * @return array List of issues.
     */
    protected static function check_link(string $value, string $type): array {
        if ($value === '') {
            return [self::issue(self::LEVEL_ERROR, 'v_required')];
        }

        if (preg_match('/\s/', $value)) {
            return [self::issue(self::LEVEL_ERROR, 'v_link_spaces')];
        }

        $issues = [];

        if (strpos($value, '/') === 0 && strpos($value, '//') !== 0) {
            // Relative link inside this Moodle site.
            $issues[] = self::issue(self::LEVEL_INFO, 'v_link_relative');
            $path = $value;
        } else {
            if (!preg_match('#^https?://#i', $value)) {
                return [self::issue(self::LEVEL_ERROR, 'v_link_noscheme')];
            }
            $parts = parse_url($value);
            $host = $parts['host'] ?? '';
            if ($host === '' || !self::is_valid_url($value)) {
                return [self::issue(self::LEVEL_ERROR, 'v_link_invalid')];
            }
            if (stripos($value, 'http://') === 0) {
                $issues[] = self::issue(self::LEVEL_WARNING, 'v_link_http');
            }
            if (self::is_internal_host($host)) {
                $issues[] = self::issue(self::LEVEL_WARNING, 'v_link_internal', $host);
            }
            $path = ($parts['path'] ?? '') . '?' . ($parts['query'] ?? '') . '#' . ($parts['fragment'] ?? '');
        }

        $privacywords = '/datenschutz|privacy|dsgvo|gdpr|dsvgo|data-?protection|policy/i';
        $imprintwords = '/impressum|imprint|legal-?notice|offenlegung|anbieterkennzeichnung|about-?us/i';
        if ($type === 'imprint' && preg_match($privacywords, $path) && !preg_match($imprintwords, $path)) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_link_looksprivacy');
        } else if ($type === 'privacy' && preg_match($imprintwords, $path) && !preg_match($privacywords, $path)) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_link_looksimprint');
        }

        return $issues;
    }

    /**
     * Checks whether the value contains a complete postal address.
     *
     * @param string $value
     * @param string $country
     * @param bool $required Whether a missing address is a warning (true) or uses $missingkey.
     * @param string $missingkey String key used when no address at all was found.
     * @return array List of issues.
     */
    protected static function check_address(
        string $value,
        string $country,
        bool $required,
        string $missingkey = 'v_address_missing'
    ): array {
        $issues = [];

        if (preg_match(self::POBOX, $value)) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_address_pobox');
        }

        $haspobox = (bool) preg_match(self::POBOX, $value);
        $haspostcode = (bool) preg_match(self::postcode_pattern($country), $value);
        $wrongpostcode = false;
        if (!$haspostcode && $country === 'de') {
            $wrongpostcode = (bool) preg_match('/(?<![\d\p{L}])\d{4}\s+\p{L}{2,}/u', $value);
        } else if (!$haspostcode && in_array($country, ['at', 'ch'], true)) {
            $wrongpostcode = (bool) preg_match('/(?<![\d\p{L}])\d{5}\s+\p{L}{2,}/u', $value);
        }
        $withoutpostcode = preg_replace(self::postcode_pattern($country), ' ', $value);
        $withoutpostcode = preg_replace('/(?<![\d\p{L}])\d{4,5}\s+\p{L}{2,}/u', ' ', $withoutpostcode);
        $withoutpobox = preg_replace(self::POBOX, ' ', $withoutpostcode);
        $hasstreet = (bool) preg_match(self::STREET, $withoutpobox);
        $hasstreetword = (bool) preg_match(self::STREETWORD, $withoutpobox);

        if (!$haspostcode && !$wrongpostcode && !$hasstreet && !$hasstreetword && !$haspobox) {
            $issues[] = self::issue(self::LEVEL_WARNING, $missingkey);
            return $issues;
        }

        if ($wrongpostcode) {
            $issues[] = self::issue(self::LEVEL_WARNING, $country === 'de' ? 'v_address_postcode_de' : 'v_address_postcode_four');
        } else if (!$haspostcode) {
            $issues[] = self::issue(self::LEVEL_WARNING, 'v_address_nocity');
        }

        // A post office box has already been reported above.
        if (!$hasstreet && !$haspobox) {
            $issues[] = self::issue(self::LEVEL_WARNING, $hasstreetword ? 'v_address_nohousenumber' : 'v_address_nostreet');
        }

        return $issues;
    }

    /**
     * Detects typical placeholder texts.
     *
     * @param string $value
     * @return array List of issues.
     */
    protected static function check_placeholder(string $value): array {
        if (preg_match(self::PLACEHOLDER, $value, $match)) {
            return [self::issue(self::LEVEL_WARNING, 'v_placeholder', trim($match[0]))];
        }
        return [];
    }

    /**
     * Returns the postcode + city pattern for the given country.
     *
     * @param string $country
     * @return string
     */
    protected static function postcode_pattern(string $country): string {
        switch ($country) {
            case 'at':
                return '/(?<![\d\p{L}])(?:A[\- ]?)?\d{4}\s+\p{L}{2,}/u';
            case 'ch':
                return '/(?<![\d\p{L}])(?:CH[\- ]?)?\d{4}\s+\p{L}{2,}/u';
            case 'other':
                return '/(?<![\d\p{L}])(?:[A-Z]{1,2}[\- ]?)?\d{3,6}(?:[\- ]\d{3,4})?\s+\p{L}{2,}|' .
                    '\p{L}{2,}[,\s]+[A-Z]{0,2}\s?\d{3,6}(?!\d)|\b[A-Z]{1,2}\d[A-Z\d]?\s*\d[A-Z]{2}\b/u';
            default:
                return '/(?<![\d\p{L}])(?:D[\- ]?)?\d{5}\s+\p{L}{2,}/u';
        }
    }

    /**
     * Checks whether at least one segment (line or comma separated part) looks like a name.
     *
     * @param string $value
     * @return bool
     */
    protected static function has_name_segment(string $value): bool {
        foreach (preg_split('/[\n,;|]+/u', $value) as $segment) {
            $segment = trim($segment);
            if ($segment === '' || preg_match('/\d/', $segment) || preg_match(self::EMAIL, $segment)) {
                continue;
            }
            if (preg_match('/\p{L}{2,}/u', $segment) && !preg_match(self::STREETWORD, $segment)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Removes legal entity words so that they are not mistaken for a person's name.
     *
     * @param string $value
     * @return string
     */
    protected static function strip_legal_entities(string $value): string {
        $value = preg_replace(self::LEGALENTITY, ' ', $value);
        $value = preg_replace(self::POBOX, ' ', $value);
        // Remove street lines like "Am Markt 1" and "12345 Musterstadt" which would look like names.
        $value = preg_replace(self::STREET, ' ', $value);
        // Remove postcode and city ("12345 Bad Homburg").
        $value = preg_replace('/(?<!\d)[A-Z]{0,2}[\- ]?\d{4,5}\s+[^\n,;]*/u', ' ', $value);
        return $value;
    }

    /**
     * Checks an e-mail address.
     *
     * @param string $email
     * @return bool
     */
    protected static function is_valid_email(string $email): bool {
        return (bool) validate_email($email);
    }

    /**
     * Checks the syntax of an absolute URL.
     *
     * @param string $url
     * @return bool
     */
    protected static function is_valid_url(string $url): bool {
        $host = parse_url($url, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return false;
        }
        // Allow internationalised domain names.
        $asciihost = function_exists('idn_to_ascii') ? (idn_to_ascii($host) ?: $host) : $host;
        $asciiurl = str_replace($host, $asciihost, $url);
        if (filter_var($asciiurl, FILTER_VALIDATE_URL) === false) {
            return false;
        }
        $ishostname = (bool) preg_match('/^(?:[a-z0-9](?:[a-z0-9\-]{0,61}[a-z0-9])?\.)+[a-z][a-z0-9\-]{1,62}$/i', $asciihost);
        $isip = filter_var($asciihost, FILTER_VALIDATE_IP) !== false;
        if (!$ishostname && !$isip && $asciihost !== 'localhost') {
            return false;
        }
        return clean_param($asciiurl, PARAM_URL) !== '';
    }

    /**
     * Whether a host name is a placeholder or only reachable internally.
     *
     * @param string $host
     * @return bool
     */
    protected static function is_internal_host(string $host): bool {
        $host = strtolower($host);
        if ($host === 'localhost' || preg_match('/\.(?:local|localhost|test|invalid|example|internal|lan|intranet)$/', $host)) {
            return true;
        }
        if (preg_match('/(?:^|\.)example\.(?:com|org|net|de)$/', $host)) {
            return true;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
        }
        return false;
    }

    /**
     * Compares two URLs, ignoring trailing slashes and the scheme.
     *
     * @param string $a
     * @param string $b
     * @return bool
     */
    protected static function same_url(string $a, string $b): bool {
        $norm = function (string $url): string {
            $url = strtolower(preg_replace('#^https?://#i', '', $url));
            return rtrim($url, '/');
        };
        return $a !== '' && $b !== '' && $norm($a) === $norm($b);
    }

    /**
     * URL of the policy overview page if the Moodle policies tool is used.
     *
     * @return string|null
     */
    protected static function policy_url(): ?string {
        global $CFG;
        if (($CFG->sitepolicyhandler ?? '') === 'tool_policy') {
            return (new \core\url('/admin/tool/policy/viewall.php'))->out(false);
        }
        return null;
    }

    /**
     * Normalises a field value for checking (removes tags and multilang markup, trims).
     *
     * @param string $value
     * @return string
     */
    protected static function normalise(string $value): string {
        $value = preg_replace('/\{mlang[^}]*\}/i', ' ', $value);
        $value = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $value));
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = str_replace("\r", '', $value);
        $value = preg_replace('/[ \t\x{00A0}]+/u', ' ', $value);
        return trim($value);
    }

    /**
     * Creates an issue.
     *
     * @param string $level
     * @param string $stringkey
     * @param mixed $a Optional string parameter.
     * @return array
     */
    protected static function issue(string $level, string $stringkey, $a = null): array {
        return [
            'level' => $level,
            'code' => $stringkey,
            'message' => get_string($stringkey, 'local_imprint', $a),
        ];
    }
}
