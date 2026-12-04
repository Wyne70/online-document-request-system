// Client-side idle logout (matches SessionIdleTimeout middleware).
// The real limit is rendered by the server into <meta name="idle-limit-seconds">
// so the two always agree. Mouse moves, keys, scroll, clicks and touches all
// reset the timer. This only logs out THIS device — other devices are unaffected.

const IDLE_LIMIT_MS = (parseInt(
    document.querySelector('meta[name="idle-limit"]')?.content || '1800', 10
) || 1800) * 1000;

let lastActivity = Date.now();
let warned = false;

function resetTimer() {
    lastActivity = Date.now();
    warned = false;
    const badge = document.getElementById('idle-warning');
    if (badge) badge.remove();
}

['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((evt) => {
    document.addEventListener(evt, resetTimer, { passive: true });
});

// Warn 30 s before expiry.
setInterval(() => {
    const remaining = IDLE_LIMIT_MS - (Date.now() - lastActivity);

    if (remaining <= 30_000 && remaining > 0 && !warned) {
        warned = true;
        showWarning(Math.ceil(remaining / 1000));
    }

    if (remaining <= 0) {
        logout();
    }
}, 1000);

function showWarning(seconds) {
    const el = document.createElement('div');
    el.id = 'idle-warning';
    el.style.cssText = [
        'position:fixed', 'bottom:24px', 'right:24px', 'z-index:10000',
        'max-width:min(380px,90vw)', 'padding:14px 18px', 'border-radius:12px',
        'background:linear-gradient(135deg,#8E1558,#C21875)', 'color:#fff',
        'font-size:.85rem', 'font-weight:600', 'line-height:1.5',
        'box-shadow:0 10px 30px rgba(0,0,0,.25)',
    ].join(';');
    el.innerHTML =
        'You will be logged out in <strong id="idle-seconds"></strong>s due to inactivity.<br>' +
        '<small>Move your mouse or press a key to stay signed in.</small>';
    document.body.appendChild(el);

    const secs = el.querySelector('#idle-seconds');
    const tick = setInterval(() => {
        if (!document.getElementById('idle-warning')) {
            clearInterval(tick);
            return;
        }
        const left = Math.ceil((IDLE_LIMIT_MS - (Date.now() - lastActivity)) / 1000);
        if (left <= 0) {
            clearInterval(tick);
            logout();
            return;
        }
        secs.textContent = left;
    }, 1000);
}

function logout() {
    // Fetch the CSRF token from the page and POST the logout route so the
    // server destroys the session cleanly, then land on /login with a message.
    const meta = document.querySelector('meta[name="csrf-token"]');
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = document.querySelector('meta[name="logout-url"]')?.content || '/logout';

    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = meta ? meta.content : '';
    form.appendChild(token);

    const redirect = document.createElement('input');
    redirect.type = 'hidden';
    redirect.name = 'idle';
    redirect.value = '1';
    form.appendChild(redirect);

    document.body.appendChild(form);
    form.submit();
}
