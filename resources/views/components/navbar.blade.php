{{--
    Global modal + sidebar JavaScript behavior.
    Include once per page (in the layouts).
--}}
<script>
    (function () {
        // Confirmation modals
        document.querySelectorAll('[data-modal-open]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                var modal = document.getElementById(trigger.getAttribute('data-modal-open'));
                if (modal) {
                    modal.classList.add('open');
                    var firstBtn = modal.querySelector('button');
                    if (firstBtn) { firstBtn.focus(); }
                }
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var overlay = btn.closest('.modal-overlay');
                if (overlay) { overlay.classList.remove('open'); }
            });
        });

        document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) { overlay.classList.remove('open'); }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.open').forEach(function (overlay) {
                    overlay.classList.remove('open');
                });
            }
        });

        // Sidebar toggle (mobile)
        var menuToggle = document.getElementById('menuToggle');
        var sidebar = document.getElementById('sidebar');
        var sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function closeSidebar() {
            if (!sidebar) { return; }
            sidebar.classList.remove('show');
            if (sidebarBackdrop) { sidebarBackdrop.classList.remove('show'); }
        }

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
                if (sidebarBackdrop) {
                    sidebarBackdrop.classList.toggle('show', sidebar.classList.contains('show'));
                }
            });
        }

        if (sidebarBackdrop) { sidebarBackdrop.addEventListener('click', closeSidebar); }

        // User dropdown
        var userMenuBtn = document.getElementById('userMenuBtn');
        var userMenu = document.getElementById('userMenu');

        if (userMenuBtn && userMenu) {
            userMenuBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                userMenu.classList.toggle('open');
            });
            document.addEventListener('click', function () { userMenu.classList.remove('open'); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { userMenu.classList.remove('open'); }
            });
        }

        // Loading indicator on forms with [data-loading]
        document.querySelectorAll('form[data-loading]').forEach(function (form) {
            form.addEventListener('submit', function () {
                var btn = form.querySelector('button[type="submit"], button:not([type])');
                if (btn && !btn.disabled) {
                    btn.classList.add('loading');
                    btn.disabled = true;
                }
            });
        });
    })();
</script>
