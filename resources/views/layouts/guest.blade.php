@php use App\Services\SocialAuthService; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentication') | Online Academic Document Request System</title>

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-identity.css') }}">

    <style>
        /* =========================================
           GLOBAL BACKGROUND
        ========================================= */

        body {
            min-height: 100vh;
            margin: 0;
            /* Clean institutional gradient — the previous background photo
               contained baked-in text that visually overlapped the overlay. */
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(214, 51, 132, .35), transparent 60%),
                radial-gradient(700px 450px at 0% 110%, rgba(160, 0, 90, .5), transparent 65%),
                linear-gradient(135deg, #4B002B 0%, #72003F 55%, #A0005A 100%);
            overflow-x: hidden;
        }

        /* Subtle Islamic star lattice so the background still carries the
           system's Arabic-inspired identity without any overlapping imagery. */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='72' height='72' viewBox='0 0 72 72'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='.05'%3E%3Cpath d='M36 6 46 26 66 36 46 46 36 66 26 46 6 36 26 26Z'/%3E%3Crect x='26' y='26' width='20' height='20'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 72px 72px;
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================
           DECORATIVE BACKGROUND SHAPES
        ========================================= */

        .auth-blob {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            animation: blobFloat 12s ease-in-out infinite alternate;
        }

        .auth-blob.b1 {
            width: 220px;
            height: 220px;
            top: -60px;
            right: -40px;
            background: radial-gradient(
                circle at 30% 30%,
                rgba(255, 255, 255, .18),
                rgba(194, 24, 117, .03)
            );
        }

        .auth-blob.b2 {
            width: 300px;
            height: 300px;
            bottom: -100px;
            left: -80px;
            background: radial-gradient(
                circle at 60% 40%,
                rgba(255, 255, 255, .14),
                rgba(255, 255, 255, 0)
            );
            animation-delay: -6s;
        }

        @keyframes blobFloat {
            from {
                transform: translateY(0) scale(1);
            }

            to {
                transform: translateY(35px) scale(1.12);
            }
        }

        /* =========================================
           PAGE ANIMATIONS
        ========================================= */

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-60px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-shell.anim-login .auth-card {
            animation: slideInRight .55s cubic-bezier(.22, 1, .36, 1) both;
        }

        .auth-shell.anim-register .auth-card {
            animation: slideInLeft .55s cubic-bezier(.22, 1, .36, 1) both;
        }

        .auth-shell:not(.anim-login):not(.anim-register) .auth-card {
            animation: fadeSlideUp .5s ease-out both;
        }

        .auth-shell .auth-card > * {
            animation: fadeSlideUp .45s ease-out both;
        }

        .auth-shell .auth-card > *:nth-child(1) {
            animation-delay: .08s;
        }

        .auth-shell .auth-card > *:nth-child(2) {
            animation-delay: .14s;
        }

        .auth-shell .auth-card > *:nth-child(3) {
            animation-delay: .20s;
        }

        .auth-shell .auth-card > *:nth-child(4) {
            animation-delay: .26s;
        }

        .auth-shell .auth-card > *:nth-child(5) {
            animation-delay: .32s;
        }

        .auth-shell .auth-card > *:nth-child(6) {
            animation-delay: .38s;
        }

        .auth-shell .auth-card > *:nth-child(7) {
            animation-delay: .44s;
        }

        .auth-shell .auth-card > *:nth-child(8) {
            animation-delay: .50s;
        }

        .auth-shell .auth-card > *:nth-child(9) {
            animation-delay: .56s;
        }

        .auth-shell .auth-card > *:nth-child(10) {
            animation-delay: .62s;
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-shell .auth-card,
            .auth-shell .auth-card > *,
            .auth-blob {
                animation: none !important;
            }
        }

        /* =========================================
           AUTHENTICATION LAYOUT
        ========================================= */

        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            position: relative;
            z-index: 1;
        }

        /* LEFT PANEL */

        .auth-side {
            background:
                linear-gradient(
                    150deg,
                    rgba(75, 0, 43, 0.88),
                    rgba(130, 8, 75, 0.72)
                );

            color: #fff;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            backdrop-filter: blur(2px);
        }

        .auth-side-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 15px;
        }

        .auth-side-brand .logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255,255,255,.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .auth-side-hero {
            max-width: 400px;
        }

        .auth-side-hero h2 {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
            letter-spacing: -0.02em;
        }

        .auth-side-hero p {
            color: #F3D5E5;
            font-size: 14px;
            margin-bottom: 26px;
            line-height: 1.7;
        }

        .auth-side-hero ul {
            list-style: none;
            padding: 0;
            display: grid;
            gap: 12px;
        }

        /* --- Design identity decorations --- */

        .auth-side {
            position: relative;
            overflow: hidden;
        }

        .auth-side img.dsg-weave {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            width: auto;
            max-width: 120px;
            object-fit: cover;
            object-position: top right;
            opacity: .8;
            z-index: 0;
            border-radius: 0;
            mix-blend-mode: multiply;
        }

        .auth-side img.dsg-diamond-accent {
            bottom: -30px;
            left: 30%;
            max-width: 240px;
            opacity: .3;
            filter: brightness(1.2);
            mix-blend-mode: multiply;
        }

        .auth-side > *:not(img) {
            position: relative;
            z-index: 1;
        }

        .auth-card {
            position: relative;
            overflow: hidden;
        }

        .auth-card .dsg-card-band {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            line-height: 0;
            border-radius: 20px 20px 0 0;
            overflow: hidden;
        }

        .auth-card > .dsg-card-band + .auth-card-body {
            padding-top: 44px;
        }

        .auth-card-body { position: relative; }

        .auth-side-hero li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 13.5px;
            color: #FBD5E9;
        }

        .auth-side-hero li::before {
            content: "✓";
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .auth-side-foot {
            font-size: 12px;
            color: #E9BBD6;
        }

        /* =========================================
           RIGHT PANEL
        ========================================= */

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: transparent;
        }

        /* LOGIN / REGISTER CARD */

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--white);
            border: 1px solid var(--border);
            padding: 34px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(45, 0, 25, .25);
        }

        .auth-card h1 {
            color: var(--magenta-darker);
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .auth-card .auth-sub {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 24px;
        }

        /* =========================================
           FORM ELEMENTS
        ========================================= */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1.5px solid var(--border-strong);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: var(--white);
            color: var(--text);
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--magenta);
            box-shadow: 0 0 0 3px rgba(194, 24, 117, .12);
        }

        .form-control.input-error {
            border-color: var(--danger);
        }

        .btn {
            display: block;
        }

        .auth-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .auth-link a {
            color: var(--magenta);
            font-weight: 700;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        .error-text {
            color: var(--danger-text);
            font-size: 12.5px;
            margin-top: 5px;
        }

        /* =========================================
           RESPONSIVE DESIGN
        ========================================= */

        @media (max-width: 900px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-side {
                padding: 32px 28px;
                min-height: auto;
                gap: 25px;
            }

            .auth-side-hero h2 {
                font-size: 22px;
            }

            .auth-side-hero {
                display: none;
            }

            .auth-side img.dsg-weave { max-width: 70px; opacity: .55; }
            .auth-side img.dsg-diamond-accent { display: none; }

            .auth-side-foot {
                display: none;
            }

            .auth-panel {
                padding: 35px 20px;
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 26px 20px;
            }

            .auth-side {
                padding: 25px 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <a href="#authMain" class="skip-link">Skip to main content</a>

    <!-- Decorative background elements -->
    <div class="auth-blob b1" aria-hidden="true"></div>
    <div class="auth-blob b2" aria-hidden="true"></div>

    <div class="auth-shell {{ request()->routeIs('login') ? 'anim-login' : (request()->routeIs('register') ? 'anim-register' : '') }}">

        <!-- LEFT SIDE -->
        <aside class="auth-side">

            <!-- Woven institutional ribbon along the right edge -->
            <img src="{{ asset('images/design/design-pattern-2.jpg') }}" alt="" aria-hidden="true" class="dsg-weave">
            <img src="{{ asset('images/design/design-pattern-3.jpg') }}" alt="" aria-hidden="true" class="dsg-diamond-accent">

            <div class="auth-side-brand">
                @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
                @if (file_exists(public_path($logoPath)))
                    <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                         style="width:46px;height:52px;object-fit:contain;background:rgba(255,255,255,.9);
                                border-radius:10px 10px 12px 3px;padding:4px">
                @else
                    <span class="logo" aria-hidden="true"
                          style="font-size:13px;font-weight:800">MSU</span>
                @endif

                <span>
                    MSU-TCTO<br>
                    <small style="font-weight:500; color:#E9BBD6; font-size:11.5px">
                        Mindanao State University – Tawi-Tawi College of Technology and Oceanography
                    </small>
                </span>
            </div>

            <div class="auth-side-hero">
                <h2>
                    Your academic documents,<br>
                    requested online.
                </h2>

                <p>
                    The official portal for requesting and processing
                    student academic documents.
                </p>

                <ul>
                    <li>Request TOR, COR, and certificates online</li>
                    <li>Upload payment receipts securely</li>
                    <li>Track your request status in real time</li>
                    <li>Get notified when documents are ready</li>
                </ul>
            </div>

            <div class="auth-side-foot">
                &copy; {{ date('Y') }}
                Online Academic Document Request and Processing System
            </div>

        </aside>

        <!-- RIGHT SIDE -->
        <main class="auth-panel" id="authMain">

            <div class="auth-card">

                <!-- Institutional triangular band across the card top -->
                <div class="dsg-card-band" aria-hidden="true">
                    <div class="dsg-tri-band dsg-tri-band--sm"></div>
                </div>

                <div class="auth-card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

                </div>

            </div>

        </main>

    </div>

    @stack('scripts')

    <script type="module" src="{{ asset('js/firebase-init.js') }}"></script>
    <script type="module" src="{{ asset('js/fcm-register.js') }}"></script>

    <script>
        // Keep the CSRF token fresh so a login attempt after the tab has been
        // open for a while (or restored from sleep) never fails with a 419.
        (function () {
            var REFRESH_MS = 5 * 60 * 1000; // every 5 minutes
            setInterval(function () {
                fetch('{{ route('login') }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    var match = html.match(/<meta name="csrf-token" content="([^"]+)"/);
                    var meta = document.querySelector('meta[name=csrf-token]');
                    if (match && meta && match[1] !== meta.content) {
                        meta.content = match[1];
                        var input = document.querySelector('form input[name=_token]');
                        if (input) { input.value = match[1]; }
                    }
                })
                .catch(function () { /* network hiccup — try again next cycle */ });
            }, REFRESH_MS);
        })();
    </script>

</body>
</html>
