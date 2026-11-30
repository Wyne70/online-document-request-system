// Firebase Cloud Messaging service worker
importScripts("https://www.gstatic.com/firebasejs/13.4.0/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/13.4.0/firebase-messaging-compat.js");

// Config is baked in at deployment time; these values are the PUBLIC web
// config only (no private credentials).
firebase.initializeApp({
    apiKey: "AIzaSyD2wI1F2O3EkvMIgyuCCixpu_fDJ300FmE",
    authDomain: "msu-tcto-document-notification.firebaseapp.com",
    projectId: "msu-tcto-document-notification",
    storageBucket: "msu-tcto-document-notification.firebasestorage.app",
    messagingSenderId: "240114438889",
    appId: "1:240114438889:web:7eae844b4c65a837f9d678"
});

const messaging = firebase.messaging();

// Background notifications (page hidden or closed). Foreground messages are
// shown by firebase-init.js via the same service worker registration.
messaging.onBackgroundMessage(function (payload) {
    const n = payload.notification || {};
    self.registration.showNotification(n.title || "MSU-TCTO Registrar", {
        body: n.body || "",
        icon: "/images/msu-tcto-logo.png",
        badge: "/favicon.ico",
        data: payload.data || {}
    });
});

// Click behaviour: focus the app if open, otherwise open the dashboard.
self.addEventListener("notificationclick", function (event) {
    event.notification.close();

    const url = (event.notification.data && event.notification.data.click_action) || "/student/dashboard";
    event.waitUntil(
        clients.matchAll({ type: "window", includeUncontrolled: true }).then(function (clientList) {
            for (const client of clientList) {
                if ("focus" in client) {
                    client.navigate(url);
                    return client.focus();
                }
            }
            return clients.openWindow(url);
        })
    );
});
