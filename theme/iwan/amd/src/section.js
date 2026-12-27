// SPDX-License-Identifier: GPL-3.0-or-later
define([], function() {
    'use strict';
    const normalise = text => text.toLowerCase().replace(/ي/g, 'ی').replace(/ك/g, 'ک')
        .replace(/[\u064b-\u065f\u200c\s]/g, '');
    const init = () => {
        const panel = document.querySelector('.iw-shortcuts');
        if (!panel || panel.dataset.ready) {
            return;
        }
        panel.dataset.ready = '1';
        const input = panel.querySelector('input');
        const local = panel.querySelector('.iw-local');
        const status = panel.querySelector('[role=status]');
        const summary = panel.querySelector('summary');
        const update = () => {
            const query = normalise(input.value);
            for (const link of panel.querySelectorAll('a')) {
                link.hidden = !normalise(link.textContent).includes(query);
            }
            local.hidden = !local.querySelector('a:not([hidden])');
            status.hidden = Boolean(panel.querySelector('a:not([hidden])'));
        };
        const populate = () => {
            const target = local.querySelector('.iw-options');
            target.replaceChildren();
            const known = new Set(Array.from(panel.querySelectorAll('a'), link => link.href));
            const selector = '#page-admin-search #region-main .tab-pane .list-unstyled a[href],' +
                '#page-user-preferences #region-main .card-text a[href]';
            for (const item of document.querySelectorAll(selector)) {
                if (!item.textContent.trim() || known.has(item.href) || item.closest('[hidden],.d-none') ||
                        item.origin !== location.origin || item.hasAttribute('data-action') ||
                        /[?&]sesskey=/.test(item.href) || item.getAttribute('href').startsWith('#')) {
                    continue;
                }
                const link = document.createElement('a');
                link.href = item.href;
                link.textContent = item.textContent.trim();
                target.append(link);
                known.add(item.href);
            }
        };
        panel.addEventListener('toggle', () => {
            if (panel.open) {
                populate();
                input.value = '';
                update();
                input.focus({preventScroll: true});
            }
        });
        panel.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                panel.open = false;
                summary.focus();
            }
        });
        document.addEventListener('click', event => {
            if (panel.open && !panel.contains(event.target)) {
                panel.open = false;
            }
        });
        input.addEventListener('input', update);
        input.hidden = false;
    };
    return {init: init};
});
