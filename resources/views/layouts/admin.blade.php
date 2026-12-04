<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Online Document Request System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-identity.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        body {
            overflow-x: hidden;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #FFFFFF;
            border-right: 1px solid var(--dash-border);
            color: var(--dash-text);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
            transition: transform .28s ease;
        }

        /* Bronze brand strip along the sidebar's inner edge — distinguishes
           the administrator portal from the student portal (crimson strip) */
        .sidebar::after {
            content: "";
            position: absolute;
            top: 0;
            right: -1px;
            width: 3px;
            height: 100%;
            background: linear-gradient(180deg, var(--dash-accent), var(--dash-olive) 60%, var(--dash-primary));
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 22px 18px;
            border-bottom: 1px solid var(--dash-border);
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        .sidebar-brand .logo {
            width: 42px;
            height: 48px;
            border-radius: 8px;
            background: var(--dash-bg);
            border: 1px solid var(--dash-border);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--dash-primary);
        }
        .sidebar-brand .logo svg { width: 22px; height: 22px; }
        .sidebar-brand h2 { font-size: 14.5px; font-weight: 800; line-height: 1.3; color: var(--dash-text); font-family: "Manrope", "Inter", sans-serif; }
        .sidebar-brand p { font-size: 11px; color: var(--dash-muted); margin-top: 2px; }

        .sidebar-menu { padding: 16px 12px; flex: 1; }
        .menu-label {
            font-size: 10.5px;
            color: var(--text-faint);
            font-weight: 700;
            margin: 18px 14px 8px;
            text-transform: uppercase;
            letter-spacing: .9px;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            margin-bottom: 3px;
            border-radius: 8px;
            font-size: clamp(0.78rem, 1.05vw, 0.875rem);
            font-weight: 500;
            color: var(--dash-text);
            transition: background .15s, color .15s;
            position: relative;
            min-width: 0;
        }
        .sidebar-menu a svg { width: 18px; height: 18px; flex-shrink: 0; color: var(--dash-muted); }
        .sidebar-menu a:hover { background: var(--surface-alt); color: var(--dash-primary); }
        .sidebar-menu a:hover svg { color: var(--dash-primary); }
        .sidebar-menu a.active {
            background: var(--dash-soft);
            color: var(--dash-primary);
            font-weight: 700;
        }
        .sidebar-menu a.active svg { color: var(--dash-primary); }
        .sidebar-menu a.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 999px;
            background: var(--dash-primary);
        }
        .sidebar-menu a .badge-count {
            margin-left: auto;
            background: var(--dash-primary);
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logout { padding: 14px; border-top: 1px solid var(--dash-border); }
        .sidebar-logout button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            background: none;
            border: none;
            border-radius: 8px;
            color: var(--dash-muted);
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: inherit;
            transition: background .15s, color .15s;
        }
        .sidebar-logout button svg { width: 18px; height: 18px; }
        .sidebar-logout button:hover { background: var(--danger-bg); color: var(--danger-text); }

        .main-wrapper {
            position: relative;
            z-index: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 64px;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(6px);
            border-bottom: 1px solid var(--dash-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 clamp(14px, 2.4vw, 28px);
            position: sticky;
            top: 0;
            z-index: 500;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .topbar h3 {
            font-size: clamp(0.9rem, 1.4vw, 1.05rem);
            font-weight: 800;
            color: var(--dash-text);
            font-family: "Manrope", "Inter", sans-serif;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }

        .topbar-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

        .bell-btn {
            position: relative;
            width: 40px; height: 40px;
            border-radius: 8px;
            border: 1.5px solid var(--dash-border);
            background: var(--white);
            color: var(--dash-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: border-color .15s, color .15s, background .15s;
        }
        .bell-btn svg { width: 18px; height: 18px; }
        .bell-btn:hover { border-color: var(--dash-primary); color: var(--dash-primary); background: var(--dash-soft); }
        .bell-btn .bell-badge {
            position: absolute;
            top: -5px; right: -5px;
            min-width: 18px; height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--danger);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--white);
        }

        .user-menu { position: relative; }
        .user-menu-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: 1.5px solid transparent;
            border-radius: 8px;
            padding: 5px 10px 5px 5px;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, border-color .15s;
            min-width: 0;
        }
        .user-menu-btn:hover { background: var(--surface-alt); border-color: var(--dash-border); }
        .avatar {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--dash-accent);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        .user-menu-btn .user-name {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--dash-text);
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .user-menu-btn .chev { width: 12px; height: 12px; color: var(--dash-muted); flex-shrink: 0; }

        .user-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            width: 230px;
            background: var(--white);
            border: 1px solid var(--dash-border);
            border-radius: 12px;
            box-shadow: 0 10px 32px rgba(41, 35, 42, .14);
            padding: 8px;
            display: none;
            z-index: 600;
        }
        .user-dropdown.open { display: block; animation: fade-up .2s ease; }
        .user-dropdown .dd-header { padding: 10px 12px 12px; border-bottom: 1px solid var(--dash-border); margin-bottom: 6px; }
        .user-dropdown .dd-header strong { display: block; font-size: 0.85rem; color: var(--dash-text); }
        .user-dropdown .dd-header span { font-size: 0.75rem; color: var(--dash-muted); overflow-wrap: anywhere; }
        .user-dropdown a, .user-dropdown button {
            display: flex; align-items: center; gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.8125rem;
            color: var(--dash-text);
            background: none; border: none;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            transition: background .12s;
        }
        .user-dropdown a svg, .user-dropdown button svg { width: 16px; height: 16px; flex-shrink: 0; }
        .user-dropdown a:hover, .user-dropdown button:hover { background: var(--surface-alt); color: var(--dash-primary); }

        .content {
            padding: clamp(18px, 3vw, 28px);
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(41, 35, 42, .45);
            z-index: 900;
        }
        .sidebar-backdrop.show { display: block; }

        .menu-toggle {
            display: none;
            background: none;
            border: 1.5px solid var(--dash-border);
            border-radius: 8px;
            width: 40px; height: 40px;
            cursor: pointer;
            color: var(--dash-primary);
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .menu-toggle svg { width: 18px; height: 18px; }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 980px) {
            .sidebar { transform: translateX(-100%); box-shadow: 0 0 40px rgba(0,0,0,.2); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .menu-toggle { display: flex; }
            .user-menu-btn .user-name, .user-menu-btn .chev { display: none; }
        }
        @media (max-width: 560px) {
            .topbar { height: 58px; }
        }
    </style>
    @stack('styles')
    <x-firebase-config />
    <meta name="logout-url" content="{{ route('logout') }}">
    <meta name="idle-limit" content="{{ \App\Http\Middleware\SessionIdleTimeout::idleSeconds() }}">
</head>
<body>
    <a href="#adminMain" class="skip-link">Skip to main content</a>

    <x-animated-bg />

    <aside class="sidebar" id="sidebar" aria-label="Administrator navigation">

        <div class="sidebar-brand">
            @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
            @if (file_exists(public_path($logoPath)))
                <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                     style="width:42px;height:48px;object-fit:contain;padding:3px">
            @else
                <span class="logo" aria-hidden="true"
                      style="font-size:13px;font-weight:800">MSU</span>
            @endif
            <div>
                <h2>Admin Panel</h2>
                <p>Document Request System</p>
            </div>
        </div>

        <nav class="sidebar-menu">

            <div class="menu-label">Main</div>

            <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <x-icon name="dashboard" /> Dashboard
            </a>

            <div class="menu-label">Document Management</div>

            <a href="{{ route('admin.requests.index') }}"
               class="{{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                <x-icon name="document" /> Document Requests
                @php $pendingRequestsCount = \App\Models\DocumentRequest::where('status', 'pending')->count(); @endphp
                @if ($pendingRequestsCount)
                    <span class="badge-count" data-count="pending-requests">{{ $pendingRequestsCount > 99 ? '99+' : $pendingRequestsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <x-icon name="receipt" /> Payment Verification
                @php $pendingPaymentsCount = \App\Models\Payment::where('status', 'pending')->count(); @endphp
                @if ($pendingPaymentsCount)
                    <span class="badge-count" data-count="pending-payments">{{ $pendingPaymentsCount > 99 ? '99+' : $pendingPaymentsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.document-types.index') }}"
               class="{{ request()->routeIs('admin.document-types.*') ? 'active' : '' }}">
                <x-icon name="folder" /> Document Types
            </a>

            <div class="menu-label">Students</div>

            <a href="{{ route('admin.students.index') }}"
               class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <x-icon name="users" /> Students
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <x-icon name="key" /> User Accounts
            </a>

            <div class="menu-label">System</div>

            <a href="{{ route('admin.reports.index') }}"
               class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <x-icon name="chart" /> Reports
            </a>

            <a href="{{ route('admin.audit-logs.index') }}"
               class="{{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                <x-icon name="history" /> Audit Logs
            </a>

            <a href="{{ route('admin.sms.index') }}"
               class="{{ request()->routeIs('admin.sms.*') ? 'active' : '' }}">
                <x-icon name="bell" /> SMS Notifications
            </a>
            <a href="{{ route('admin.claiming.search') }}"
               class="{{ request()->routeIs('admin.claiming.*') ? 'active' : '' }}">
                <x-icon name="check" /> Claim Verification
            </a>

            <a href="{{ route('admin.settings.index') }}"
               class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <x-icon name="settings" /> Settings
            </a>

        </nav>

        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <x-icon name="logout" /> Logout
                </button>
            </form>
        </div>

    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-wrapper">

        <header class="topbar">

            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle menu" aria-expanded="false">
                    <x-icon name="menu" />
                </button>
                <h3>@yield('header', 'Administrator Dashboard')</h3>
            </div>

            <div class="topbar-right">
                <a href="{{ route('admin.payments.index') }}" class="bell-btn"
                   aria-label="Pending payment verifications ({{ $pendingPaymentsCount ?? 0 }})">
                    <x-icon name="bell" />
                    @if (($pendingPaymentsCount ?? 0) > 0)
                        <span class="bell-badge">{{ $pendingPaymentsCount > 9 ? '9+' : $pendingPaymentsCount }}</span>
                    @endif
                </a>

                <div class="user-menu">
                    <button type="button" class="user-menu-btn" id="userMenuBtn" aria-haspopup="true" aria-expanded="false">
                        <span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="user-name">{{ auth()->user()->name }} <span style="color:var(--dash-muted);font-weight:500">· Administrator</span></span>
                        <x-icon name="chevron" class="chev" />
                    </button>

                    <div class="user-dropdown" id="userMenu" role="menu">
                        <div class="dd-header">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" role="menuitem"><x-icon name="dashboard" /> Dashboard</a>
                        <a href="{{ route('admin.reports.index') }}" role="menuitem"><x-icon name="chart" /> Reports</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" role="menuitem" style="color: var(--danger-text)"><x-icon name="logout" /> Logout</button>
                        </form>
                    </div>
                </div>
            </div>

        </header>

        <main class="content dash-content" id="adminMain">

            @yield('content')

        </main>

    </div>

    <x-footer />
    <x-navbar />

    @stack('scripts')

    <script type="module" src="{{ asset('js/firebase-init.js') }}"></script>
    <script type="module" src="{{ asset('js/fcm-register.js') }}"></script>
    <script src="{{ asset('js/idle-logout.js') }}"></script>
    <script src="{{ asset('js/admin-sync.js') }}" defer></script>

<script>
// Copy-to-clipboard for reference numbers (mobile friendly).
document.addEventListener('click', async function (e) {
    const btn = e.target.closest('.ref-copy-btn');
    if (!btn) return;
    try {
        await navigator.clipboard.writeText(btn.dataset.copy || '');
        const old = btn.textContent;
        btn.textContent = 'Copied ✓';
        setTimeout(() => { btn.textContent = old; }, 1500);
    } catch {
        // Clipboard API unavailable (e.g. insecure context) — select text instead.
        const range = document.createRange();
        range.selectNodeContents(btn.closest('span') || btn);
        const sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(range);
    }
});
</script>
</body>
</html>
