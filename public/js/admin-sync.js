// Admin desktop auto-sync: lightweight polling of /admin/requests/counts.
// Detects new mobile submissions and status changes, refreshes the page
// automatically when something changed (so the admin always sees the
// latest requests), and shows a subtle toast when new requests arrive.
(function () {
    var pollMs = 8000; // 8 s — fast enough to feel real-time, cheap enough for Render

    function qs(name) {
        return document.querySelector(name);
    }

    function badge(el, count) {
        if (!el) return;
        if (count > 0) {
            el.textContent = count > 99 ? "99+" : String(count);
            el.style.display = "";
        } else {
            el.style.display = "none";
        }
    }

    function toast(msg) {
        var t = document.createElement("div");
        t.className = "fcm-toast fcm-toast--success";
        t.setAttribute("role", "status");
        t.textContent = msg;
        document.body.appendChild(t);
        requestAnimationFrame(function () { t.classList.add("is-visible"); });
        setTimeout(function () { t.classList.remove("is-visible"); setTimeout(function () { t.remove(); }, 300); }, 5000);
    }

    // Never reload while the admin is typing (reject reasons, remarks) or
    // has a form focused — losing typed input is worse than a stale list.
    function isTyping() {
        var el = document.activeElement;
        return el && (
            el.tagName === "TEXTAREA" ||
            (el.tagName === "INPUT" && el.type !== "hidden") ||
            el.tagName === "SELECT" && el.dataset.syncSafe !== "1"
        );
    }

    function poll() {
        // Pause entirely when the tab is hidden — saves Render resources.
        if (document.visibilityState !== "visible") return;

        fetch("/admin/requests/counts", {
            headers: { "X-Requested-With": "XMLHttpRequest" },
            credentials: "same-origin",
        })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d) return;

                // Update sidebar pending badges live
                var reqBadge = qs('[data-count="pending-requests"]');
                var payBadge = qs('[data-count="pending-payments"]');
                badge(reqBadge, d.counts.pending);
                badge(payBadge, d.pending_payments);

                // First successful poll only establishes a baseline — no toast.
                if (window.__syncBaseline === undefined) {
                    window.__syncBaseline = { latest: d.latest_id, pending: d.counts.pending, payments: d.pending_payments };
                    return;
                }

                var changed =
                    d.latest_id > window.__syncBaseline.latest ||
                    d.counts.pending !== window.__syncBaseline.pending ||
                    d.pending_payments !== window.__syncBaseline.payments;

                if (changed) {
                    var isNew = d.latest_id > window.__syncBaseline.latest;
                    window.__syncBaseline = { latest: d.latest_id, pending: d.counts.pending, payments: d.pending_payments };
                    if (isNew) {
                        toast("New request received: " + (d.latest_ref || ""));
                    }
                    // Reload only when the admin isn't mid-form so typed
                    // remarks are never lost. If typing, skip this cycle —
                    // the next poll will still see the change if still
                    // relevant, and the toast already informed the admin.
                    if (!isTyping()) {
                        setTimeout(function () { location.reload(); }, isNew ? 1200 : 0);
                    }
                }
            })
            .catch(function () { /* network hiccup — retry next cycle */ });
    }

    poll();
    setInterval(poll, pollMs);
})();
