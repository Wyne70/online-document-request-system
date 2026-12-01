@php use App\Services\SocialAuthService; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentication') | Online Academic Document Request System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-identity.css') }}">

    <style>
        /* =========================================
           GLOBAL — warm ivory editorial surface
        ========================================= */

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(1100px 620px at 100% 0%, rgba(165, 138, 85, .10), transparent 55%),
                radial-gradient(900px 560px at 0% 100%, rgba(165, 34, 50, .06), transparent 60%),
                var(--bg, #F8F6F0);
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
            overflow-x: hidden;
        }

        /* =========================================
           AUTHENTICATION LAYOUT — refined split screen
        ========================================= */

        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            position: relative;
            z-index: 1;
        }

        /* Auth pages keep the animated bg visible on the ivory form side,
           while the brand side is a solid crimson/magenta panel above it. */
        .auth-panel { position: relative; z-index: 1; }

        /* LEFT PANEL — deep magenta brand side */

        .auth-side {
            position: relative;
            overflow: hidden;
            background: linear-gradient(155deg, var(--magenta-darker, #8E1558) 0%, var(--magenta, #C21875) 100%);
            color: #fff;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Sawtooth embroidery strip along the inner edge (motif D) */
        .auth-side .dsg-sawtooth-slot {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            display: flex;
            align-items: stretch;
            pointer-events: none;
            opacity: .55;
        }
        .auth-side .dsg-sawtooth-slot .dsg-sawtooth { height: 100%; }

        .auth-side-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 15px;
            position: relative;
            z-index: 1;
        }

        .auth-side-brand .logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255,255,255,.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .auth-side-hero {
            max-width: 400px;
            position: relative;
            z-index: 1;
        }

        /* Subtle Arabic star lattice — low-contrast white geometry over crimson,
           echoing Mindanao mosque architecture without overpowering text */
        .auth-side::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='.07'%3E%3Cpath d='M32 6 58 32 32 58 6 32Z'/%3E%3Cpath d='M32 18 46 32 32 46 18 32Z'/%3E%3Ccircle cx='32' cy='32' r='5'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px;
            pointer-events: none;
            z-index: 0;
        }
        .auth-side > * { position: relative; z-index: 1; }

        .auth-side-hero h2 {
            font-family: "Manrope", "Inter", sans-serif;
            font-size: clamp(22px, 2.4vw, 28px);
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
            letter-spacing: -0.02em;
        }

        .auth-side-hero p {
            color: rgba(255,255,255,.82);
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

        .auth-side-hero li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 13.5px;
            color: rgba(255,255,255,.88);
        }

        .auth-side-hero li::before {
            content: "✓";
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(255,255,255,.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .auth-side-foot {
            font-size: 12px;
            color: rgba(255,255,255,.65);
            position: relative;
            z-index: 1;
        }

        /* Botanical vine along the bottom of the brand panel (motif A) */
        .auth-side .vine-slot {
            position: absolute;
            bottom: -8px;
            left: 22px;
            opacity: .5;
            pointer-events: none;
        }

        .auth-side > * { position: relative; z-index: 1; }
        .auth-side > .vine-slot,
        .auth-side > .dsg-sawtooth-slot { position: absolute; z-index: 0; }

        /* RIGHT PANEL — ivory form side */

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: transparent;
            position: relative;
        }

        /* Vertical embroidery border hugging the panel's right edge (motif B) */
        .auth-panel .emb-slot {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            display: flex;
            align-items: stretch;
            pointer-events: none;
            opacity: .5;
        }
        .auth-panel .emb-slot .dsg-emb-border { height: 100%; }

        /* LOGIN / REGISTER CARD */

        .auth-card {
            position: relative;
            width: 100%;
            max-width: 440px;
            background: var(--white, #fff);
            border: 1px solid var(--border, #E7E4DB);
            padding: 34px;
            border-radius: 6px;
            box-shadow:
                0 1px 2px rgba(41, 35, 42, .04),
                0 18px 50px rgba(128, 28, 42, .10);
        }

        /* Crimson top rule — quiet editorial accent */
        .auth-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--magenta, #C21875) 0%, var(--magenta, #C21875) 34%, var(--bronze, #A58A55) 34%, var(--bronze, #A58A55) 44%, var(--charcoal, #252525) 44%, var(--charcoal, #252525) 52%, var(--olive, #77764A) 52%);
            border-radius: 6px 6px 0 0;
        }

        /* Corner embroidery motif at the card's lower right (motif C) */
        .auth-card .corner-slot {
            position: absolute;
            right: 0;
            bottom: 0;
            pointer-events: none;
            opacity: .8;
        }

        .auth-card h1 {
            color: var(--charcoal, #252525);
            font-family: "Manrope", "Inter", sans-serif;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .auth-card .auth-sub {
            color: var(--text-muted, #6E6A62);
            font-size: 13px;
            margin-bottom: 24px;
            line-height: 1.65;
        }

        .auth-card-body { position: relative; z-index: 1; }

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
            color: var(--text, #252525);
        }

        .form-control {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1.5px solid var(--border-strong, #D6D2C6);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: #fff;
            color: var(--text, #252525);
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--magenta, #C21875);
            box-shadow: 0 0 0 3px rgba(165, 34, 50, .12);
        }

        .form-control.input-error {
            border-color: var(--danger, #B32835);
        }

        .btn { display: block; }

        .auth-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13.5px;
            color: var(--text-muted, #6E6A62);
        }

        .auth-link a {
            color: var(--magenta, #C21875);
            font-weight: 700;
        }

        .auth-link a:hover { text-decoration: underline; }

        .error-text {
            color: var(--danger-text, #8C1F2A);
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
                padding: 30px 26px;
                min-height: auto;
                gap: 20px;
            }

            .auth-side-hero {
                display: none;
            }

            .auth-side .vine-slot { display: none; }

            .auth-panel {
                padding: 32px 18px;
            }

            .auth-panel .emb-slot { display: none; }
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 26px 20px;
            }

            .auth-side {
                padding: 24px 20px;
            }
        }

        /* Page entrance — quiet fade, no flying shapes */
        @keyframes authFade {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .auth-card { animation: authFade .4s ease-out both; }

        @media (prefers-reduced-motion: reduce) {
            .auth-card { animation: none !important; }
        }
    </style>

    @stack('styles')
</head>

<body>

    <a href="#authMain" class="skip-link">Skip to main content</a>

    <x-animated-bg />

    <div class="auth-shell">

        <!-- LEFT SIDE — brand & identity -->
        <aside class="auth-side">

            <!-- Sawtooth embroidery strip along the inner edge (motif D) -->
            <div class="dsg-sawtooth-slot" aria-hidden="true">
                <x-motifs.sawtooth :height="720" />
            </div>

            <div class="auth-side-brand">
                @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
                @if (file_exists(public_path($logoPath)))
                    {{-- Official seal on a white chip so it reads over crimson --}}
                    <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                         style="width:48px;height:48px;object-fit:contain;background:#fff;
                                border-radius:8px;padding:4px">
                @else
                    <span class="logo" aria-hidden="true"
                          style="font-size:13px;font-weight:800">MSU</span>
                @endif

                <span>
                    MSU-TCTO<br>
                    <small style="font-weight:500; color:rgba(255,255,255,.7); font-size:11.5px">
                        Mindanao State University – Tawi-Tawi College of Technology and Oceanography
                    </small>
                </span>
            </div>

            <div class="auth-side-hero">
                <h2>Your Academic Documents,<br>Made Easier.</h2>

                <p>
                    Access your academic document requests through a convenient,
                    secure, and transparent online portal.
                </p>

                <ul>
                    <li>Request TOR, COR, and certificates online</li>
                    <li>Upload payment receipts securely</li>
                    <li>Track your request status in real time</li>
                    <li>Get notified when documents are ready</li>
                </ul>
            </div>

            <!-- Botanical vine along the bottom edge (motif A) -->
            <div class="vine-slot" aria-hidden="true">
                <x-motifs.vine :width="300" :height="170" />
            </div>

            <div class="auth-side-foot">
                &copy; {{ date('Y') }}
                Online Academic Document Request and Processing System
            </div>

        </aside>

        <!-- RIGHT SIDE — form -->
        <main class="auth-panel" id="authMain">

            <!-- Vertical embroidery border along the panel edge (motif B) -->
            <div class="emb-slot" aria-hidden="true">
                <x-motifs.embroidery-border :height="900" />
            </div>

            <div class="auth-card">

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

                <!-- Corner embroidery motif (motif C) -->
                <div class="corner-slot" aria-hidden="true">
                    <x-motifs.corner-motif :size="88" />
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
