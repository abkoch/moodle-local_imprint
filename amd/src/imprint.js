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
 * Behaviour of the imprint: reserved space for the fixed bar and collapsing of the details.
 *
 * @module     local_imprint/imprint
 * @copyright  2023-26 Andreas Koch
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const STORAGE_KEY = 'local_imprint_collapsed';

/**
 * Reads the remembered state (storage may be unavailable, e.g. in private mode).
 *
 * @returns {boolean|null}
 */
const readCollapsed = () => {
    try {
        const value = window.localStorage.getItem(STORAGE_KEY);
        return value === null ? null : value === '1';
    } catch (e) {
        return null;
    }
};

/**
 * Remembers the state.
 *
 * @param {boolean} collapsed
 */
const writeCollapsed = (collapsed) => {
    try {
        window.localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
    } catch (e) {
        // Not important.
    }
};

/**
 * Lets docked side drawers (e.g. the course index of Boost) end above the bar instead of
 * running behind it. Overlay drawers on small screens are left alone.
 *
 * @param {number} height Height of the bar in pixels.
 */
const fitDrawers = (height) => {
    document.querySelectorAll('.drawer.drawer-left, .drawer.drawer-right').forEach((drawer) => {
        if (drawer.dataset.localImprintMaxHeight === undefined) {
            drawer.dataset.localImprintMaxHeight = drawer.style.maxHeight;
        }
        drawer.style.maxHeight = drawer.dataset.localImprintMaxHeight;
        if (!height || window.innerWidth < 992 || window.getComputedStyle(drawer).position !== 'fixed') {
            return;
        }
        const rect = drawer.getBoundingClientRect();
        const limit = window.innerHeight - height;
        if (rect.top < limit && rect.bottom > limit) {
            drawer.style.maxHeight = Math.floor(limit - rect.top) + 'px';
        }
    });
};

/**
 * Keeps the CSS variable --local-imprint-height in sync with the height of the fixed bar,
 * so that the page reserves exactly the space the bar needs.
 *
 * @param {HTMLElement} root
 */
const setupFixed = (root) => {
    // A fixed element must not be inside a transformed container, so it is moved to the end of the body.
    if (root.parentElement !== document.body) {
        document.body.appendChild(root);
    }

    const isHoverMode = root.dataset.visibility === 'hover';
    let frame = null;

    const update = () => {
        frame = null;
        // While the details are temporarily shown on hover they overlay the page instead of pushing it.
        if (isHoverMode && root.classList.contains('is-collapsed') && root.matches(':hover, :focus-within')) {
            return;
        }
        const fixed = window.getComputedStyle(root).position === 'fixed';
        const height = fixed ? Math.ceil(root.getBoundingClientRect().height) : 0;
        document.documentElement.style.setProperty('--local-imprint-height', height + 'px');
        fitDrawers(height);
    };
    const schedule = () => {
        if (frame === null) {
            frame = window.requestAnimationFrame(update);
        }
    };

    if (typeof window.ResizeObserver === 'function') {
        new window.ResizeObserver(schedule).observe(root);
    }
    window.addEventListener('resize', schedule);
    root.addEventListener('mouseleave', schedule);
    root.addEventListener('focusout', schedule);
    root.addEventListener('local_imprint:toggled', schedule);
    // Drawers may be initialised after this module.
    window.setTimeout(schedule, 500);
    update();
};

/**
 * Sets up the button that expands and collapses the details.
 *
 * @param {HTMLElement} root
 */
const setupToggle = (root) => {
    const button = root.querySelector('[data-action="local-imprint-toggle"]');
    if (!button) {
        return;
    }
    const remember = root.dataset.visibility === 'collapsible';

    const apply = (collapsed) => {
        root.classList.toggle('is-collapsed', collapsed);
        button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        root.dispatchEvent(new CustomEvent('local_imprint:toggled'));
    };

    let collapsed = true;
    if (remember) {
        const stored = readCollapsed();
        collapsed = stored === null ? true : stored;
    }
    apply(collapsed);
    button.hidden = false;

    button.addEventListener('click', () => {
        collapsed = !root.classList.contains('is-collapsed');
        apply(collapsed);
        if (remember) {
            writeCollapsed(collapsed);
        }
    });

    // Escape collapses expanded details again.
    root.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !root.classList.contains('is-collapsed')) {
            apply(true);
            if (remember) {
                writeCollapsed(true);
            }
            button.focus();
        }
    });
};

/**
 * Initialises one imprint.
 *
 * @param {string} id Element id of the imprint.
 */
export const init = (id) => {
    const root = document.getElementById(id);
    if (!root || root.dataset.initialised) {
        return;
    }
    root.dataset.initialised = '1';

    if (root.dataset.visibility !== 'always') {
        setupToggle(root);
    }
    if (root.dataset.position === 'fixed' && !root.classList.contains('local-imprint--preview')) {
        setupFixed(root);
    }
};
