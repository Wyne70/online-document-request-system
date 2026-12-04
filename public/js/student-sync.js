// Student auto-sync: polls the lightweight /student/requests/statuses
// endpoint so a mobile phone dashboard updates automatically when the
// administrator changes a request status — no manual refresh needed.
// Fetches run with keepalive off; polling pauses when the tab is hidden.
(function () {
    var pollMs = 10000; // 10 s
    var timer = null;

    function renderStatus(el, status) {
        if (!el) return;
        var cls = 'status-badge st-' + String(status).toLowerCase().replace(/ /g, '_');
        var text = String(status).replace(/_/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
        el.className = cls;
        el.textContent = text;
    }

    function updateRow(ref, d) {
        // data-ref is on the reference-number <td>; the status badge lives in
        // a sibling <td> of the same table row.
        var cell = document.querySelector('[data-ref="' + ref + '"]');
        if (!cell) return;
        var row = cell.closest('tr') || cell.parentElement;
        if (d.status) {
            var badge = row.querySelector('[data-status-cell] .status-badge');
            if (badge) renderStatus(badge, d.status);
        }
        if (d.remarks) {
            var rem = row.querySelector('[data-remarks]');
            if (rem) rem.textContent = d.remarks;
        }
        if (d.updated_at) {
            var upd = row.querySelector('[data-updated]');
            if (upd) upd.textContent = 'Last update: ' + d.updated_at;
        }
    }

    function poll() {
        if (document.visibilityState !== 'visible') return;

        fetch('/student/requests/statuses', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d || !d.requests) return;
                var list = d.requests;
                // Show a toast when a status actually changed since last poll.
                var baseline = window.__studentStatuses;
                if (baseline) {
                    for (var ref in list) {
                        if (baseline[ref] && baseline[ref] !== list[ref].status && document.visibilityState === 'visible') {
                            showToast('Request ' + ref + ' is now: ' + String(list[ref].status).replace(/_/g, ' '));
                        }
                        updateRow(ref, list[ref]);
                    }
                }
                window.__studentStatuses = {};
                for (var ref2 in list) window.__studentStatuses[ref2] = list[ref2].status;
            })
            .catch(function () { /* network error — retry next cycle */ });
    }

    function showToast(message) {
        var t = document.createElement('div');
        t.className = 'fcm-toast fcm-toast--success';
        t.setAttribute('role', 'status');
        t.textContent = message;
        document.body.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('is-visible'); });
        setTimeout(function () { t.classList.remove('is-visible'); setTimeout(function () { t.remove(); }, 300); }, 5000);
    }

    function start() {
        if (timer) return;
        poll();
        timer = setInterval(poll, pollMs);
    }

    function stop() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    // Stop polling when the tab is hidden; resume on return.
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') start();
        else stop();
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
