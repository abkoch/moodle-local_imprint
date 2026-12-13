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
 * Plugin strings are defined here.
 *
 * @package     local_imprint
 * @category    string
 * @copyright   2023-26 Andreas Koch
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['country'] = 'Country for the address check';
$string['country_at'] = 'Austria (4-digit postcode)';
$string['country_ch'] = 'Switzerland (4-digit postcode)';
$string['country_de'] = 'Germany (5-digit postcode)';
$string['country_desc'] = 'Defines the pattern the filling aid uses to recognise postcode and city.';
$string['country_other'] = 'Other country (general check only)';
$string['css'] = 'Additional CSS';
$string['css_descr'] = 'Optional CSS rules loaded on all pages that show the imprint. They apply to all screen sizes; use <code>@media</code> queries for mobile devices. The easiest way to adjust the look is to use CSS variables, e.g.:
<pre>.local-imprint {
    --local-imprint-bg: #f8f9fa;
    --local-imprint-color: #495057;
    --local-imprint-link-color: #0f6cbf;
    --local-imprint-border-color: #dee2e6;
    --local-imprint-font-size: 0.8125rem;
    --local-imprint-max-width: 1200px;
}</pre>';
$string['css_error_braces'] = 'The number of opening and closing curly braces does not match.';
$string['css_error_markup'] = 'Please enter CSS only, no HTML elements such as &lt;style&gt; or &lt;script&gt;.';
$string['disclaimer'] = '<strong>The imprint should be checked by your data protection officer (or another legally competent person).</strong> The automatic check of this plugin is a filling aid only. It checks the entries for formal completeness and plausibility and does not replace a legal review.';
$string['disclaimer_content'] = '<strong>Filling aid only:</strong> The hints below the fields are generated automatically using simple rules (e.g. recognition of postcode, street and house number). They do not constitute or replace a legal assessment in any way. The absence of a hint does not mean that the entries are legally complete or correct. Please have the imprint checked by your data protection officer.';
$string['dpo'] = 'Data protection officer';
$string['dpo_desc'] = 'Name and contact details (e.g. e-mail address) of the data protection officer. E-mail and web addresses are linked automatically.';
$string['dpo_text'] = 'Contact to data privacy officer';
$string['enabled'] = 'Show imprint';
$string['enabled_desc'] = 'Switches the imprint on all pages on or off. It is only shown if at least one content field is filled in.';
$string['enabled_off'] = 'The imprint is hidden';
$string['enabled_on'] = 'The imprint is shown';
$string['excludelayouts'] = 'Do not show on';
$string['excludelayouts_desc'] = 'Page types (page layouts) on which no imprint is shown, e.g. pop-ups, embedded content or pages in secure mode (quiz with Safe Exam Browser). Please check whether hiding the imprint on the selected page types complies with the legal requirements that apply to you.';
$string['hidedetails'] = 'Hide details';
$string['layout_admin'] = 'Site administration';
$string['layout_base'] = 'Base';
$string['layout_course'] = 'Course page';
$string['layout_coursecategory'] = 'Course category';
$string['layout_embedded'] = 'Embedded';
$string['layout_frametop'] = 'Frame';
$string['layout_frontpage'] = 'Front page';
$string['layout_incourse'] = 'Activity in course';
$string['layout_login'] = 'Login page';
$string['layout_maintenance'] = 'Maintenance';
$string['layout_mycourses'] = 'My courses';
$string['layout_mydashboard'] = 'Dashboard';
$string['layout_mypublic'] = 'Public profile';
$string['layout_popup'] = 'Pop-up';
$string['layout_print'] = 'Print view';
$string['layout_redirect'] = 'Redirect';
$string['layout_report'] = 'Reports';
$string['layout_secure'] = 'Secure mode (e.g. quiz)';
$string['layout_standard'] = 'Standard';
$string['layoutoption'] = '{$a->name} ({$a->layout})';
$string['link1'] = 'Privacy policy (URL)';
$string['link1_descr'] = 'Full address of the privacy policy, e.g. <code>https://www.example.org/privacy</code>. Addresses starting with <code>/</code> refer to this Moodle site.';
$string['link1_text'] = 'Privacy';
$string['link2'] = 'Full imprint (URL)';
$string['link2_descr'] = 'Full address of the imprint, e.g. <code>https://www.example.org/imprint</code>. Addresses starting with <code>/</code> refer to this Moodle site.';
$string['link2_text'] = 'Imprint';
$string['link_error'] = 'This is not a valid URL.';
$string['livecheck'] = 'Check of the current input (not saved yet)';
$string['newwindow'] = 'Open links in a new tab';
$string['newwindow_desc'] = 'Opens the imprint, the privacy policy and web addresses from the details in a new browser tab.';
$string['opensinnewwindow'] = 'opens in new tab';
$string['pluginname'] = 'Imprint';
$string['position'] = 'Position';
$string['position_desc'] = 'Where the imprint appears on the pages.';
$string['position_fixed'] = 'Fixed at the bottom';
$string['position_fixed_desc'] = 'A slim bar at the bottom of the screen that stays visible while scrolling. The page automatically gets matching space so that no content or controls are covered. On smartphones with "Always show", the imprint is shown in a space-saving way at the end of the page.';
$string['position_inline'] = 'Integrated in the content area';
$string['position_inline_desc'] = 'At the end of the content area of every page. Nothing is overlaid; users scroll to the end of the page to read it.';
$string['preview_desc'] = 'This is how the imprint appears with the saved details (independent of the selected position).';
$string['preview_empty'] = 'No content has been entered yet. Fill in the fields on the "Content" tab.';
$string['preview_heading'] = 'Preview';
$string['privacy:metadata'] = 'The plugin does not store any personal data. Whether the details are expanded or collapsed is only stored locally in the browser.';
$string['publisher'] = 'Publisher';
$string['publisher_desc'] = 'Name and full postal address (street, house number, postcode and city) of the publisher. Lines are separated by commas in the display.';
$string['publisher_text'] = 'Publisher';
$string['regionlabel'] = 'Imprint and privacy';
$string['requiredlegend'] = '<span class="local-imprint-status__required">*</span> = required';
$string['showdetails'] = 'Show details';
$string['state_empty'] = 'Not filled in';
$string['state_error'] = 'Missing or invalid';
$string['state_ok'] = 'No issues found';
$string['state_warning'] = 'Please check';
$string['status_check'] = 'Please check';
$string['status_check_desc'] = 'All required fields are filled in, but {$a} field(s) show hints of possible inconsistencies.';
$string['status_complete'] = 'All required details are filled in';
$string['status_complete_desc'] = 'The automatic check found no issues.';
$string['status_heading'] = 'Status';
$string['status_incomplete'] = 'Incomplete';
$string['status_incomplete_desc'] = '{$a} field(s) are missing required details or are invalid.';
$string['tab_appearance'] = 'Appearance';
$string['tab_content'] = 'Content';
$string['tab_overview'] = 'Overview';
$string['tab_settings'] = 'Settings';
$string['upgrade_oldcss'] = 'Custom CSS from version 1.x – deactivated because the imprint now has a new, responsive layout. Please review and, if needed, re-implement it using the CSS variables (see description).';
$string['v_address_missing'] = 'The address seems to be missing (street, house number, postcode and city).';
$string['v_address_nocity'] = 'The address seems to be incomplete: postcode and city were not recognised.';
$string['v_address_nohousenumber'] = 'The address seems to be incomplete: the house number was not recognised.';
$string['v_address_nostreet'] = 'The address seems to be incomplete: street and house number were not recognised.';
$string['v_address_pobox'] = 'A post office box was recognised. Please check whether a street address has to be given instead.';
$string['v_address_postcode_de'] = 'The postcode does not seem to have five digits.';
$string['v_address_postcode_four'] = 'The postcode does not seem to have four digits.';
$string['v_dpo_empty'] = 'Optional. Please check whether the contact details of a data protection officer have to be published.';
$string['v_dpo_nocontact'] = 'No means of contact seems to be given (e-mail address, phone number or postal address).';
$string['v_email_invalid'] = 'The e-mail address "{$a}" seems to be invalid.';
$string['v_link_http'] = 'The address does not use an encrypted connection. Use https:// if possible.';
$string['v_link_internal'] = 'The address "{$a}" seems to be a placeholder or is only reachable internally.';
$string['v_link_invalid'] = 'This does not seem to be a valid address.';
$string['v_link_looksimprint'] = 'The address seems to point to an imprint, not to a privacy policy.';
$string['v_link_looksprivacy'] = 'The address seems to point to a privacy policy, not to an imprint.';
$string['v_link_noscheme'] = 'Please enter the full address including https:// (or an address of this Moodle site starting with /).';
$string['v_link_policytool'] = 'This site uses Moodle policies. The policy overview is available at {$a}.';
$string['v_link_relative'] = 'The address refers to this Moodle site.';
$string['v_link_same'] = 'Imprint and privacy policy point to the same address.';
$string['v_link_spaces'] = 'The address must not contain spaces.';
$string['v_placeholder'] = 'The entry seems to contain a placeholder ("{$a}").';
$string['v_publisher_legalentity'] = 'The publisher seems to be an organisation or public body. Please check whether further details are needed (e.g. authorised representative, legal form, register or supervisory authority). Such details belong in the full imprint.';
$string['v_publisher_noname'] = 'The name of the publisher seems to be missing.';
$string['v_required'] = 'This field is mandatory in this plugin.';
$string['v_toolong'] = 'The entry is rather long for a footer. Detailed information belongs in the full imprint.';
$string['v_vidsp_empty'] = 'Optional. Please check whether a person responsible for the content has to be named (e.g. for journalistic-editorial content).';
$string['v_vidsp_noaddress'] = 'The address seems to be missing. Please check whether an address of the responsible person has to be given (or e.g. "address as above").';
$string['v_vidsp_noname'] = 'No person\'s name (first and last name) seems to be given.';
$string['v_vidsp_organisation'] = 'An institution or department seems to be given instead of a person. Please check whether a person has to be named.';
$string['v_vidsp_seeabove'] = 'The entry refers to an address given elsewhere. Please make sure it is complete.';
$string['vidsp'] = 'Responsible according to press law';
$string['vidsp_desc'] = 'Name and address of the person responsible for the content.';
$string['vidsp_text'] = 'Responsible according to press law';
$string['visibility'] = 'Visibility';
$string['visibility_always'] = 'Always show';
$string['visibility_always_desc'] = 'Links and all details are always visible.';
$string['visibility_collapsible'] = 'Collapsible';
$string['visibility_collapsible_desc'] = 'The links to imprint and privacy are always visible; the further details can be expanded and collapsed with a button. The choice is remembered in the browser.';
$string['visibility_desc'] = 'In all variants, the links to imprint and privacy remain visible at all times so that they are directly reachable from every page. Please choose an option that complies with the legal requirements that apply to you; "Always show" is therefore recommended.';
$string['visibility_hover'] = 'Show/hide automatically';
$string['visibility_hover_desc'] = 'The links are always visible; the further details appear when hovering with the mouse or on keyboard focus. On touch devices they are shown by tapping.';
