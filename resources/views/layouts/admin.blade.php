<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Online Document Request System</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-identity.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        body { overflow-x: hidden; }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--dash-deep) 0%, var(--dash-primary) 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
            transition: transform .28s ease;
        }

        .sidebar-brand {
            padding: 22px 18px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        .sidebar-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='.08'%3E%3Cpath d='M24 3 30 18 45 24 30 30 24 45 18 30 3 24 18 18Z'/%3E%3Crect x='17' y='17' width='14' height='14'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 48px 48px;
            pointer-events: none;
        }
        .sidebar-brand > * { position: relative; z-index: 1; }
        .sidebar-brand .logo {
            width: 42px;
            height: 48px;
            border-radius: 10px 10px 12px 3px;
            background: rgba(255,255,255,.16);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: #fff;
        }
        .sidebar-brand .logo svg { width: 22px; height: 22px; }
        .sidebar-brand h2 { font-size: 14.5px; font-weight: 700; line-height: 1.3; }
        .sidebar-brand p { font-size: 11px; color: #F3C9DD; margin-top: 2px; }

        .sidebar-menu { padding: 16px 12px; flex: 1; }
        .menu-label {
            font-size: 10.5px;
            color: rgba(255,255,255,.55);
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
            border-radius: 10px 10px 10px 3px;
            font-size: clamp(0.78rem, 1.05vw, 0.875rem);
            font-weight: 500;
            color: rgba(255,255,255,.82);
            transition: background .15s, color .15s, transform .15s;
            position: relative;
            min-width: 0;
        }
        .sidebar-menu a svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-menu a:hover { background: rgba(255,255,255,.09); color: #fff; transform: translateX(2px); }
        .sidebar-menu a.active {
            background: var(--white);
            color: var(--dash-primary);
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0,0,0,.18);
        }
        .sidebar-menu a .badge-count {
            margin-left: auto;
            background: var(--warning);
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

        .sidebar-logout { padding: 14px; border-top: 1px solid rgba(255,255,255,.12); }
        .sidebar-logout button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            background: none;
            border: none;
            border-radius: 10px 10px 10px 3px;
            color: rgba(255,255,255,.82);
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: inherit;
            transition: background .15s, color .15s;
        }
        .sidebar-logout button svg { width: 18px; height: 18px; }
        .sidebar-logout button:hover { background: rgba(220, 53, 69, .22); color: #fff; }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 64px;
            background: var(--white);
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
            font-weight: 700;
            color: var(--dash-deep);
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }

        .topbar-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

        .bell-btn {
            position: relative;
            width: 40px; height: 40px;
            border-radius: 11px 11px 11px 4px;
            border: 1.5px solid var(--dash-border);
            background: var(--white);
            color: var(--dash-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: border-color .15s, color .15s, background .15s;
        }
        .bell-btn svg { width: 18px; height: 18px; }
        .bell-btn:hover { border-color: var(--dash-accent); color: var(--dash-primary); background: var(--dash-soft); }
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
            border-radius: 11px;
            padding: 5px 10px 5px 5px;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, border-color .15s;
            min-width: 0;
        }
        .user-menu-btn:hover { background: var(--dash-soft); border-color: var(--dash-border); }
        .avatar {
            width: 36px; height: 36px;
            border-radius: 50% 50% 50% 6px;
            background: linear-gradient(135deg, var(--dash-accent) 0%, var(--dash-primary) 100%);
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
            border-radius: 14px 14px 14px 4px;
            box-shadow: 0 10px 32px rgba(114, 0, 63, .16);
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
            border-radius: 9px 9px 9px 3px;
            font-size: 0.8125rem;
            color: var(--dash-text);
            background: none; border: none;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            transition: background .12s;
        }
        .user-dropdown a svg, .user-dropdown button svg { width: 16px; height: 16px; flex-shrink: 0; }
        .user-dropdown a:hover, .user-dropdown button:hover { background: var(--dash-soft); color: var(--dash-primary); }

        .content {
            padding: clamp(18px, 3vw, 28px);
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(41, 33, 42, .5);
            z-index: 900;
        }
        .sidebar-backdrop.show { display: block; }

        .menu-toggle {
            display: none;
            background: none;
            border: 1.5px solid var(--dash-border);
            border-radius: 10px 10px 10px 3px;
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
    <meta name="idle-limit" content="300">
</head>
<body>
    <a href="#adminMain" class="skip-link">Skip to main content</a>

    <aside class="sidebar" id="sidebar" aria-label="Administrator navigation">

        <div class="sidebar-brand">
            @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
            @if (file_exists(public_path($logoPath)))
                <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                     style="width:42px;height:48px;object-fit:contain;background:rgba(255,255,255,.9);
                            border-radius:10px 10px 12px 3px;padding:3px">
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
                    <span class="badge-count">{{ $pendingRequestsCount > 99 ? '99+' : $pendingRequestsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <x-icon name="receipt" /> Payment Verification
                @php $pendingPaymentsCount = \App\Models\Payment::where('status', 'pending')->count(); @endphp
                @if ($pendingPaymentsCount)
                    <span class="badge-count">{{ $pendingPaymentsCount > 99 ? '99+' : $pendingPaymentsCount }}</span>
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

</body>
</html>
