// SPDX-License-Identifier: GPL-3.0-or-later
// Read only the entries Moodle has already rendered for this learner.
define([], function() {
    'use strict';

    const normalise = value => value.toLowerCase().replace(/ي/g, 'ی').replace(/ك/g, 'ک')
        .replace(/[\u064b-\u065f\u200c\s]/g, '');

    const init = () => {
        const panel = document.querySelector('.iw-find[hidden]');
        const index = document.querySelector('#theme_boost-drawers-courseindex');
        if (!panel || !index || !window.HTMLDialogElement) {
            return;
        }
        const dialog = panel.querySelector('dialog');
        const input = dialog.querySelector('input');
        const results = dialog.querySelector('ul');
        const status = dialog.querySelector('[role=status]');
        const refresh = () => {
            const query = normalise(input.value);
            const items = index.querySelectorAll('a.courseindex-link[href]');
            const fragment = document.createDocumentFragment();
            for (const item of items) {
                const title = item.textContent.trim();
                if (!title || !normalise(title).includes(query) || item.closest('[hidden],.d-none')) {
                    continue;
                }
                const url = new URL(item.href, document.baseURI);
                if (url.origin !== location.origin) {
                    continue;
                }
                const link = document.createElement('a');
                link.href = url.href;
                link.textContent = title;
                if (item.dataset.for === 'section_title') {
                    link.classList.add('fw-bold');
                }
                link.addEventListener('click', () => dialog.close());
                const row = document.createElement('li');
                row.append(link);
                fragment.append(row);
            }
            results.replaceChildren(fragment);
            status.textContent = items.length ? (results.childElementCount ? '' : status.dataset.empty) : status.dataset.loading;
        };
        const observer = new MutationObserver(refresh);
        panel.querySelector('button').addEventListener('click', () => {
            input.value = '';
            refresh();
            observer.observe(index, {childList: true, subtree: true});
            dialog.showModal();
            input.focus();
        });
        dialog.addEventListener('close', () => observer.disconnect());
        dialog.querySelector('.btn-close').addEventListener('click', () => dialog.close());
        dialog.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                dialog.close();
            }
        });
        input.addEventListener('input', refresh);
        panel.hidden = false;
    };
    return {init: init};
});
