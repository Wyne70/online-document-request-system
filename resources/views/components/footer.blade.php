{{-- Toast notification stack: renders session flashes + validation errors --}}
<div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true">
    @if (session('success'))
        <div class="toast toast-success" role="status">
            <span aria-hidden="true">✓</span>
            <div>{{ session('success') }}</div>
            <button type="button" class="toast-close" aria-label="Dismiss notification">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="toast toast-error" role="alert">
            <span aria-hidden="true">✕</span>
            <div>{{ session('error') }}</div>
            <button type="button" class="toast-close" aria-label="Dismiss notification">&times;</button>
        </div>
    @endif

    @if (session('info'))
        <div class="toast toast-info" role="status">
            <span aria-hidden="true">ℹ</span>
            <div>{{ session('info') }}</div>
            <button type="button" class="toast-close" aria-label="Dismiss notification">&times;</button>
        </div>
    @endif
</div>

<script>
    document.querySelectorAll('.toast').forEach(function (toast) {
        var close = toast.querySelector('.toast-close');
        var dismiss = function () {
            toast.style.transition = 'opacity .3s, transform .3s';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(30px)';
            setTimeout(function () { toast.remove(); }, 300);
        };
        if (close) { close.addEventListener('click', dismiss); }
        setTimeout(dismiss, 6000);
    });
</script>
