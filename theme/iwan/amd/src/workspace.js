// SPDX-License-Identifier: GPL-3.0-or-later
define([], function() {
    'use strict';
    const init = () => {
        const button = document.querySelector('.fv-switch[hidden]');
        if (!button) {
            return;
        }
        const side = document.querySelector('.fv-side');
        if (side && window.matchMedia('(max-width: 760px)').matches) {
            side.open = false;
        }
        const key = 'theme_iwan:night';
        const paint = enabled => {
            document.body.classList.toggle('fv-night', enabled);
            button.setAttribute('aria-pressed', String(enabled));
            button.querySelector('i').className = enabled ? 'fa fa-sun' : 'fa fa-moon';
        };
        try {
            paint(localStorage.getItem(key) === '1');
        } catch (e) {
            paint(false);
        }
        button.addEventListener('click', () => {
            const enabled = button.getAttribute('aria-pressed') !== 'true';
            paint(enabled);
            try {
                localStorage.setItem(key, enabled ? '1' : '0');
            } catch (e) {
                // Storage may be disabled. Keep the current page preference.
            }
        });
        button.hidden = false;
    };
    return {init: init};
});
