// Enable/Disable notifications UI controller.
// Binds [data-fcm-toggle] buttons and reflects registration status.

import { enableNotifications, disableNotifications, checkStatus } from './firebase-init.js';

/**
 * Auto re-registration: if the user has ALREADY granted notification
 * permission (e.g. returning on a new device or after a token refresh),
 * silently re-register with the backend so tokens stay fresh. Never
 * prompts — the browser blocks permission prompts without a user gesture.
 */
async function autoRegister() {
    if (!('Notification' in window) || Notification.permission !== 'granted') return;
    try {
        const status = await checkStatus();
        if (!status.enabled) {
            await enableNotifications(); // permission already granted — no prompt
        }
    } catch (err) {
        console.warn('[FCM] auto re-registration skipped:', err.message);
    }
}

async function init() {
    autoRegister();
    const buttons = document.querySelectorAll('[data-fcm-toggle]');
    if (!buttons.length) return;

    const status = await checkStatus();
    reflect(status.enabled);

    buttons.forEach((btn) => {
        btn.addEventListener('click', async () => {
            btn.disabled = true;
            const current = btn.dataset.fcmState === 'on';

            try {
                const result = current ? await disableNotifications() : await enableNotifications();

                if (result.enabled === false && result.reason === 'denied') {
                    showToast('Notification permission was denied. Enable it in your browser settings to receive updates.', 'error');
                    return;
                }

                reflect(result.enabled);
                showToast(
                    result.enabled
                        ? 'Push notifications enabled for this device.'
                        : 'Push notifications disabled for this device.',
                    'success'
                );
            } catch (err) {
                console.error('[FCM]', err);
                showToast(err.message || 'Something went wrong. Please try again.', 'error');
            } finally {
                btn.disabled = false;
            }
        });
    });

    function reflect(enabled) {
        buttons.forEach((btn) => {
            btn.dataset.fcmState = enabled ? 'on' : 'off';
            const label = btn.querySelector('[data-fcm-label]') || btn;
            label.textContent = enabled ? 'Disable Notifications' : 'Enable Notifications';
            btn.classList.toggle('fcm-on', enabled);
        });
        document.querySelectorAll('[data-fcm-status]')?.forEach((el) => {
            el.textContent = enabled ? 'Enabled' : 'Disabled';
        });
    }

    function showToast(message, kind) {
        let toast = document.createElement('div');
        toast.className = `fcm-toast fcm-toast--${kind}`;
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        document.body.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        setTimeout(() => {
            toast.classList.remove('is-visible');
            setTimeout(() => toast.remove(), 300);
        }, 4200);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
