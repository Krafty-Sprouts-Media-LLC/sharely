/* Sharely: copy link, print and the system share sheet. Buttons arrive hidden and are shown only when they can work. */
(() => {
    'use strict';
    if (document.documentElement.dataset.sharelyLoadedActions) return;
    document.documentElement.dataset.sharelyLoadedActions = '1';

    const canCopy = () => !!(navigator.clipboard && navigator.clipboard.writeText);
    const canShare = () => typeof navigator.share === 'function';

    const announce = (button, text) => {
        const box = button.closest('.sharely');
        const status =
            (box && box.querySelector('[data-sharely-status]')) ||
            document.querySelector('[data-sharely-status]');
        if (!status || !text) return;
        status.textContent = '';
        setTimeout(() => {
            status.textContent = text;
        }, 50);
    };

    const done = (button) => {
        button.classList.add('is-done');
        clearTimeout(button.sharelyTimer);
        button.sharelyTimer = setTimeout(() => button.classList.remove('is-done'), 2000);
    };

    const run = async (button) => {
        const action = button.dataset.sharelyAction;
        const url = button.dataset.sharelyUrl || location.href;
        if (action === 'copy') {
            try {
                await navigator.clipboard.writeText(url);
                announce(button, button.dataset.sharelyDone);
                done(button);
            } catch (e) {
                /* the reader can still copy the address bar */
            }
        } else if (action === 'print') {
            window.print();
        } else if (action === 'sheet') {
            try {
                await navigator.share({
                    title: button.dataset.sharelyTitle || document.title,
                    url,
                });
            } catch (e) {
                /* AbortError: the reader closed the sheet; nothing else to do either way */
            }
        }
    };

    const init = () => {
        document.querySelectorAll('button[data-sharely-action]').forEach((button) => {
            const action = button.dataset.sharelyAction;
            const ok =
                action === 'print' ||
                (action === 'copy' && canCopy()) ||
                (action === 'sheet' && canShare());
            if (ok) button.hidden = false;
        });
        const closeMenus = (except) =>
            document.querySelectorAll('.sharely__more[open]').forEach((menu) => {
                if (menu !== except) menu.open = false;
            });
        document.addEventListener('click', (event) => {
            const target = event.target.closest ? event.target : null;
            const button = target && target.closest('button[data-sharely-action]');
            if (button) run(button);
            // The one Share button: a phone's own share menu, in place of Sharely's.
            const one = target && target.closest('[data-sharely-one]');
            if (one && canShare() && matchMedia('(pointer: coarse)').matches) {
                event.preventDefault();
                navigator
                    .share({
                        title: one.dataset.sharelyTitle || document.title,
                        url: one.dataset.sharelyUrl || location.href,
                    })
                    .catch(() => {});
            }
            closeMenus(target && target.closest('.sharely__more'));
        });
        document.addEventListener('keydown', (event) => {
            const open = event.key === 'Escape' && document.querySelector('.sharely__more[open]');
            if (!open) return;
            open.open = false;
            open.querySelector('summary').focus();
        });
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
