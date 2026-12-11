'use strict';

const notifications = document.querySelector('#staff-notifications');

notifications.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-read-url]');
    if (!button || button.disabled) {
        return;
    }

    const row = button.closest('[data-notification]');
    const error = row.querySelector('[data-notification-error]');
    const login = row.querySelector('[data-notification-login]');
    button.disabled = true;
    error.textContent = '';
    login.hidden = true;
    let needsLogin = false;

    const abort = new AbortController();
    const timeout = setTimeout(() => abort.abort(), 10000);

    try {
        const csrf = document.querySelector('#loggedin-csrf');
        const response = await fetch(button.dataset.readUrl, {
            method: 'POST',
            headers: {
                [csrf.name]: csrf.content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: abort.signal,
        });

        needsLogin = response.redirected && new URL(response.url).pathname === new URL(login.href).pathname;
        // A lost PHP session can cause CSRF to return 403 before authentication runs.
        login.hidden = !needsLogin && response.status !== 403;
        if (response.redirected || !response.ok || (await response.json())?.header?.result !== true) {
            throw new Error('Notification confirmation failed');
        }
    } catch {
        error.textContent = needsLogin ? '再度ログインしてください。' : '確認できませんでした。再度お試しください。';
        button.disabled = false;
        return;
    } finally {
        clearTimeout(timeout);
    }

    await dismissNotification(row);
});

async function dismissNotification(row) {
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches && typeof row.animate === 'function') {
        const height = row.getBoundingClientRect().height + 'px';
        const animation = row.animate([
            { height, opacity: 1, transform: 'translateY(0)' },
            { height: '0px', opacity: 0, transform: 'translateY(-12px)' },
        ], { duration: 300, easing: 'ease-in-out', fill: 'forwards' });
        await animation.finished.catch(() => {});
    }

    row.remove();
    if (!notifications.querySelector('[data-notification]')) {
        notifications.hidden = true;
    }
}
