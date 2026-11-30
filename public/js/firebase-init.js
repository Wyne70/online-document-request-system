// Firebase web push (FCM) — frontend module.
// Public web config + VAPID key are injected server-side via the
// <meta name="firebase-config"> tag (see components/firebase-config.blade.php).
// The service account private key NEVER reaches the browser.

const meta = document.querySelector('meta[name="firebase-config"]');
if (!meta) {
    throw new Error('[FCM] firebase-config meta tag missing');
}

export const firebaseConfig = JSON.parse(meta.content);
export const vapidPublicKey = firebaseConfig.vapidKey;

const { initializeApp } = await import('https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js');
const app = initializeApp(firebaseConfig);
export { app };

let messaging = null;
let swRegistration = null;

async function getMessagingSdk() {
    const mod = await import('https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging.js');
    messaging = mod.getMessaging(app);
    return mod;
}

async function ensureServiceWorker() {
    if (!swRegistration) {
        swRegistration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
    }
    return swRegistration;
}

/**
 * Request permission (only called after the user clicks Enable),
 * then get the FCM token and register it with the Laravel backend.
 */
export async function enableNotifications() {
    if (!('Notification' in window) || !('serviceWorker' in navigator)) {
        throw new Error('This browser does not support web push notifications.');
    }

    const permission = await Notification.requestPermission();
    if (permission !== 'granted') {
        return { enabled: false, reason: 'denied' };
    }

    if (!vapidPublicKey) {
        throw new Error('Push is not configured (missing VAPID key).');
    }

    await ensureServiceWorker();
    const { getToken } = await getMessagingSdk();

    const token = await getToken(messaging, {
        vapidKey: vapidPublicKey,
        serviceWorkerRegistration: swRegistration,
    });

    if (!token) {
        throw new Error('Could not obtain a registration token.');
    }

    const res = await fetch('/fcm/token', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify({
            token,
            device_name: navigator.userAgent.slice(0, 120),
            platform: 'web',
        }),
    });

    if (!res.ok) {
        throw new Error('Backend rejected the device registration.');
    }

    // Foreground message → show via the service worker so it behaves the
    // same as background notifications.
    const { onMessage } = await import('https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging.js');
    onMessage(messaging, (payload) => {
        const n = payload.notification || {};
        navigator.serviceWorker.ready.then((reg) => {
            reg.showNotification(n.title || 'MSU-TCTO Registrar', {
                body: n.body || '',
                icon: '/images/msu-tcto-logo.png',
                badge: '/favicon.ico',
                data: payload.data || {},
            });
        });
    });

    return { enabled: true, token };
}

/** Remove this device's token from the backend and the browser. */
export async function disableNotifications() {
    if (!messaging) return { enabled: false };

    const { getToken, deleteToken } = await import('https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging.js');
    const token = await getToken(messaging, { vapidKey: vapidPublicKey, serviceWorkerRegistration: swRegistration });

    await fetch('/fcm/token', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken(), 'Content-Type': 'application/json' },
        body: JSON.stringify({ token }),
    });

    await deleteToken(messaging);

    return { enabled: false };
}

/** Check with the backend whether this device token is registered. */
export async function checkStatus() {
    if (!('Notification' in window) || Notification.permission !== 'granted') {
        return { enabled: false };
    }

    try {
        await ensureServiceWorker();
        const { getToken } = await getMessagingSdk();
        const token = await getToken(messaging, {
            vapidKey: vapidPublicKey,
            serviceWorkerRegistration: swRegistration,
        });

        const res = await fetch(`/fcm/token/status?token=${encodeURIComponent(token)}`, {
            headers: { 'X-CSRF-TOKEN': csrfToken() },
        });
        return res.ok ? res.json() : { enabled: false };
    } catch {
        return { enabled: false };
    }
}

function csrfToken() {
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : '';
}
