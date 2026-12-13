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
 * Settings page of local_imprint: remembered tab and live plausibility check while typing.
 *
 * @module     local_imprint/admin
 * @copyright  2023-26 Andreas Koch
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Log from 'core/log';
import Templates from 'core/templates';

const DELAY = 450;

/**
 * Returns the tab links of the settings page.
 *
 * @returns {HTMLAnchorElement[]}
 */
const getTabLinks = () => Array.from(document.querySelectorAll('.local-imprint-admin [role="tablist"] a[href^="#"]'));

/**
 * Activates a tab by its pane id.
 *
 * @param {string} paneid
 * @returns {boolean} Whether a matching tab was found.
 */
const showTab = (paneid) => {
    const link = getTabLinks().find((a) => a.getAttribute('href') === '#' + paneid);
    if (!link) {
        return false;
    }
    // Clicking works with the tab plugin of Bootstrap 4 (Moodle 4.x) and Bootstrap 5 (Moodle 5.x).
    link.click();
    return true;
};

/**
 * Keeps the active tab in the address, so it is still active after saving or reloading.
 */
const setupTabs = () => {
    const form = document.getElementById('adminsettings');
    const remember = (hash) => {
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', hash);
        }
        if (form) {
            // The fragment survives the redirect after saving.
            form.setAttribute('action', form.getAttribute('action').split('#')[0] + hash);
        }
    };

    getTabLinks().forEach((link) => {
        link.addEventListener('click', () => remember(link.getAttribute('href')));
    });

    const fromHash = () => {
        const hash = window.location.hash.replace('#', '');
        if (hash && showTab(hash)) {
            remember('#' + hash);
        }
    };
    fromHash();
    window.addEventListener('hashchange', fromHash);

    // Links from the status overview to the content tab and the respective field.
    document.addEventListener('click', (e) => {
        const target = e.target.closest('[data-action="local-imprint-gotab"]');
        if (!target) {
            return;
        }
        e.preventDefault();
        showTab('local_imprint_content');
        remember('#local_imprint_content');
        const field = document.getElementById('id_s_local_imprint_' + target.dataset.field);
        if (field) {
            window.setTimeout(() => {
                field.scrollIntoView({behavior: 'smooth', block: 'center'});
                field.focus({preventScroll: true});
            }, 150);
        }
    });
};

/**
 * Sets up the live plausibility check.
 *
 * @param {Array} fields List of {name, id}.
 * @param {string} countryid Id of the country select.
 */
const setupLiveCheck = (fields, countryid) => {
    const inputs = fields
        .map((field) => ({name: field.name, element: document.getElementById(field.id)}))
        .filter((field) => field.element)
        .map((field) => ({...field, initial: field.element.value}));
    if (!inputs.length) {
        return;
    }
    const country = document.getElementById(countryid);
    let timer = null;
    let request = 0;

    const containers = () => document.querySelectorAll('[data-local-imprint-feedback]');

    const check = async() => {
        const current = ++request;
        containers().forEach((c) => c.classList.add('is-loading'));
        try {
            const result = await Ajax.call([{
                methodname: 'local_imprint_validate',
                args: {
                    values: inputs.map((input) => ({name: input.name, value: input.element.value})),
                    country: country ? country.value : 'de',
                },
            }])[0];
            if (current !== request) {
                return;
            }

            for (const field of result.fields) {
                const container = document.querySelector('[data-local-imprint-feedback="' + field.field + '"]');
                const input = inputs.find((i) => i.name === field.field);
                if (container) {
                    const live = Boolean(input && input.element.value !== input.initial);
                    const {html, js} = await Templates.renderForPromise('local_imprint/feedback', {...field, live});
                    Templates.replaceNodeContents(container, html, js);
                }
            }
            const status = document.querySelector('[data-local-imprint-status]');
            if (status) {
                const {html, js} = await Templates.renderForPromise('local_imprint/status', result);
                Templates.replaceNodeContents(status, html, js);
            }
        } catch (error) {
            // The live check is only a convenience; the saved values are checked on page load anyway.
            Log.warn('local_imprint: live check failed: ' + error);
        } finally {
            if (current === request) {
                containers().forEach((c) => c.classList.remove('is-loading'));
            }
        }
    };

    const schedule = () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(check, DELAY);
    };

    inputs.forEach((input) => input.element.addEventListener('input', schedule));
    if (country) {
        country.addEventListener('change', schedule);
    }
};

/**
 * Initialises the settings page.
 *
 * @param {Object} config
 * @param {Array} config.fields Content fields as {name, id}.
 * @param {string} config.countryid Id of the country select.
 */
export const init = (config) => {
    setupTabs();
    setupLiveCheck(config.fields || [], config.countryid);
};
