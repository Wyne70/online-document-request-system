<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator Login — MSU-TCTO</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        :root {
            --mag: #FF00A8;
            --mag-deep: #C00078;
            --mag-dark: #850052;
            --mag-light: #FFF0F8;
            --white: #FFFFFF;
            --ink: #2b1230;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Manrope', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background:
                radial-gradient(circle at 12% 18%, rgba(255,0,168,.10) 0, transparent 34%),
                radial-gradient(circle at 88% 82%, rgba(192,0,120,.12) 0, transparent 40%),
                linear-gradient(155deg, var(--mag-light) 0%, #fde6f3 45%, #f8d4ea 100%);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }
        /* Subtle geometric pattern */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(133,0,82,.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(133,0,82,.045) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
            pointer-events: none;
        }
        .shell {
            position: relative; z-index: 1;
            width: 100%; max-width: 920px;
            display: grid; grid-template-columns: 1fr 1.1fr;
            background: var(--white);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 24px 70px -18px rgba(133,0,82,.35), 0 6px 24px rgba(133,0,82,.12);
        }
        .panel {
            background: linear-gradient(160deg, var(--mag) 0%, var(--mag-deep) 55%, var(--mag-dark) 100%);
            color: #fff;
            padding: 56px 44px;
            display: flex; flex-direction: column; justify-content: space-between;
            position: relative; overflow: hidden;
        }
        .panel::after {
            content: '';
            position: absolute; right: -70px; bottom: -70px;
            width: 240px; height: 240px;
            border: 26px solid rgba(255,255,255,.08);
            border-radius: 50%;
        }
        .panel-brand { display: flex; align-items: center; gap: 14px; }
        .panel-brand img { width: 54px; height: auto; filter: drop-shadow(0 2px 6px rgba(0,0,0,.25)); }
        .panel-brand .fallback {
            width: 54px; height: 54px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,.85);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 14px; letter-spacing: .5px;
        }
        .panel-brand h2 { font-size: 15px; font-weight: 800; letter-spacing: 1.6px; }
        .panel-brand p { font-size: 10.5px; opacity: .85; margin-top: 2px; }
        .panel-copy h1 { font-size: clamp(22px, 2.6vw, 30px); font-weight: 800; line-height: 1.22; margin: 30px 0 14px; }
        .panel-copy p { font-size: 13.5px; line-height: 1.75; opacity: .92; max-width: 34ch; }
        .panel-points { margin-top: 26px; display: grid; gap: 12px; }
        .point { display: flex; gap: 10px; align-items: center; font-size: 12.5px; font-weight: 600; }
        .point svg { flex-shrink: 0; opacity: .95; }
        .panel-foot { font-size: 10.5px; opacity: .75; margin-top: 30px; }
        .form-side { padding: 52px 48px; display: flex; flex-direction: column; justify-content: center; }
        .form-side h3 { font-size: 20px; font-weight: 800; color: var(--mag-dark); }
        .form-side .sub { font-size: 12.5px; color: #7a5a70; margin: 6px 0 26px; }
        .field { margin-bottom: 18px; }
        label { display: block; font-size: 11.5px; font-weight: 700; letter-spacing: .6px; text-transform: uppercase; color: var(--mag-dark); margin-bottom: 7px; }
        .input-wrap { position: relative; }
        .input-wrap svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--mag-deep); pointer-events: none; }
        input[type=email], input[type=password] {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1.5px solid #ecd2e3;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            background: #fdf7fb;
            color: var(--ink);
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }
        input:focus {
            outline: none;
            border-color: var(--mag);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255,0,168,.14);
        }
        .error-text { color: #c0284a; font-size: 12px; margin-top: 6px; }
        .btn-login {
            width: 100%;
            padding: 14px;
            border: none; border-radius: 12px;
            background: linear-gradient(135deg, var(--mag) 0%, var(--mag-deep) 100%);
            color: #fff; font-size: 14.5px; font-weight: 700; letter-spacing: .4px;
            cursor: pointer; font-family: inherit;
            box-shadow: 0 10px 24px -8px rgba(192,0,120,.55);
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 14px 30px -8px rgba(192,0,120,.6); filter: brightness(1.04); }
        .btn-login:active { transform: translateY(0); }
        .row-links { display: flex; justify-content: space-between; align-items: center; margin: 16px 0 22px; font-size: 12.5px; }
        .row-links label { display: flex; align-items: center; gap: 7px; text-transform: none; letter-spacing: 0; font-size: 12.5px; color: var(--ink); font-weight: 500; margin: 0; }
        .row-links input { accent-color: var(--mag); }
        a.muted { color: var(--mag-deep); text-decoration: none; font-weight: 600; }
        a.muted:hover { text-decoration: underline; }
        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0 16px; color: #b894a8; font-size: 11px; font-weight: 700; letter-spacing: 1px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #ecd2e3; }
        .foot-link { text-align: center; font-size: 13px; margin-top: 18px; color: #7a5a70; }
        .foot-link a { color: var(--mag-deep); font-weight: 700; text-decoration: none; }
        .foot-link a:hover { text-decoration: underline; }
        .flash { max-width: 920px; margin: 0 auto 14px; padding: 12px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; position: relative; z-index: 2; }
        .flash-success { background: #e8f7ee; color: #1d6e40; border: 1px solid #bfe6cf; }
        .flash-error { background: #fdeaee; color: #a92844; border: 1px solid #f4c3ce; }
        @media (max-width: 860px) {
            .shell { grid-template-columns: 1fr; max-width: 460px; }
            .panel { padding: 34px 32px; }
            .panel-copy h1 { margin-top: 18px; }
            .panel-points { display: none; }
            .panel-foot { margin-top: 18px; }
            .form-side { padding: 34px 28px; }
        }
        @media (max-width: 400px) {
            .panel { padding: 28px 24px; }
            .form-side { padding: 28px 22px; }
        }
    </style>
</head>
<body>
    <div style="width:100%;max-width:960px">
        @if (session('success'))
            <div class="flash flash-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash flash-error" role="status">{{ session('error') }}</div>
        @endif

        <div class="shell">
            <aside class="panel">
                <div>
                    <div class="panel-brand">
                        @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
                        @if (file_exists(public_path($logoPath)))
                            <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Seal">
                        @else
                            <div class="fallback">MSU</div>
                        @endif
                        <div>
                            <h2>MSU-TCTO</h2>
                            <p>Document Request &amp; Processing System</p>
                        </div>
                    </div>
                    <div class="panel-copy">
                        <h1>Administrator<br>Portal</h1>
                        <p>Authorized access only. Manage document requests, verify payments, and process student records.</p>
                    </div>
                    <div class="panel-points">
                        <div class="point">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                            Role-protected administrative access
                        </div>
                        <div class="point">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v5h5"/><path d="M3.05 13A9 9 0 1 0 6 5.3L3 8"/><path d="M12 7v5l4 2"/></svg>
                            Real-time request synchronization
                        </div>
                        <div class="point">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
                            Complete audit trail of all actions
                        </div>
                    </div>
                </div>
                <div class="panel-foot">Mindanao State University — Tawi-Tawi College of Technology and Oceanography</div>
            </aside>

            <main class="form-side">
                <h3>Administrator Login</h3>
                <p class="sub">Sign in with your official administrator account.</p>

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Email Address</label>
                        <div class="input-wrap">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="admin@msutcto.edu.ph" autocomplete="email" required autofocus>
                        </div>
                        @error('email')<p class="error-text">{{ $message }}</p>@enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" id="password" name="password"
                                   placeholder="Enter your password" autocomplete="current-password" required>
                        </div>
                        @error('password')<p class="error-text">{{ $message }}</p>@enderror
                    </div>

                    <div class="row-links">
                        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
                        <a class="muted" href="{{ route('password.request') }}">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-login">Sign In to Admin Portal</button>
                </form>

                <div class="divider">STUDENT?</div>
                <p class="foot-link">
                    Looking for the student portal?
                    <a href="{{ route('login') }}">Go to Student Login</a>
                </p>
            </main>
        </div>
    </div>
</body>
</html>
