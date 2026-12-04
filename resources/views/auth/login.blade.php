@extends('layouts.guest')
@php use App\Services\SocialAuthService; @endphp

@php $errors = $errors ?? new \Illuminate\Support\ViewErrorBag; @endphp

@section('title', 'Login')

@section('content')

    <div class="auth-brand" style="text-align:center;margin-bottom:22px">
        @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
        @if (file_exists(public_path($logoPath)))
            {{-- Official MSU-TCTO seal — original proportions, never stretched.
                 On the white card it sits directly; no fake recreation. --}}
            <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                 style="width:84px;height:auto;max-height:96px;object-fit:contain;
                        margin:0 auto 12px;display:block">
        @else
            {{-- Graceful placeholder until the official seal is provided --}}
            <div aria-hidden="true"
                 style="width:76px;height:76px;margin:0 auto 12px;border-radius:50%;
                        border:1.5px solid var(--magenta,#C21875);color:var(--magenta,#C21875);
                        background:var(--white);display:flex;align-items:center;justify-content:center;
                        font-family:'Manrope','Inter',sans-serif;font-weight:800;font-size:15px;letter-spacing:.5px">
                MSU
            </div>
        @endif
        <div style="font-family:'Manrope','Inter',sans-serif;font-size:13px;font-weight:800;letter-spacing:2.4px;color:var(--charcoal)">MSU-TCTO</div>
        <div style="font-size:10.5px;color:var(--text-muted);margin-top:4px;line-height:1.5;max-width:280px;margin-left:auto;margin-right:auto">
            Online Academic Document Request and Processing System
        </div>
    </div>

    <h1>Welcome Back!</h1>
    <p class="auth-sub">
        Access your academic document requests through a convenient,
        secure, and transparent online portal.
    </p>

    <form method="POST" action="{{ route('login.submit') }}" data-loading>
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control {{ $errors->has('email') ? 'input-error' : '' }}"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                autocomplete="email"
                required
                autofocus
            >

            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <div style="position:relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control {{ $errors->has('password') ? 'input-error' : '' }}"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                    style="padding-right:42px"
                >
                <button type="button" id="togglePassword" class="pw-toggle"
                        aria-label="Show password" aria-pressed="false"
                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:var(--text-muted);
                               display:flex;padding:4px">
                    <svg id="pwEye" width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group" style="display:flex; justify-content:space-between; align-items:center;">
            <label style="margin:0; font-weight:500; display:flex; align-items:center; gap:7px;">
                <input type="checkbox" name="remember" value="1" style="width:auto; accent-color: var(--magenta);">
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="view-all" style="font-size:12.5px">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Login
        </button>

    </form>

    @if (SocialAuthService::isConfigured('google') || SocialAuthService::isConfigured('facebook'))
        <div style="display:flex;align-items:center;gap:12px;margin:22px 0 16px;color:var(--text-faint);font-size:12px;font-weight:600">
            <span style="flex:1;height:1px;background:var(--border-strong)"></span>
            OR
            <span style="flex:1;height:1px;background:var(--border-strong)"></span>
        </div>

        <div style="display:grid;gap:10px">
            @if (SocialAuthService::isConfigured('google'))
                <a href="{{ route('social.redirect', ['provider' => 'google']) }}"
                   class="btn btn-outline btn-block" style="gap:10px">
                    <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.9 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3l5.7-5.7C34.5 6.1 29.5 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.2-.1-2.3-.4-3.5z"/>
                        <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3l5.7-5.7C34.5 6.1 29.5 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                        <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.4-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                        <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C36.9 40.2 44 35 44 24c0-1.2-.1-2.3-.4-3.5z"/>
                    </svg>
                    Continue with Google
                </a>
            @endif

            @if (SocialAuthService::isConfigured('facebook'))
                <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}"
                   class="btn btn-outline btn-block" style="gap:10px;color:#1877F2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2" aria-hidden="true">
                        <path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.89v2.26h3.32l-.53 3.49h-2.79V24C19.61 23.09 24 18.1 24 12.07z"/>
                    </svg>
                    Continue with Facebook
                </a>
            @endif
        </div>
    @endif

    <div class="auth-link">
        Don't have an account?
        <a href="{{ route('register') }}">Register now</a>
    </div>
    <div style="text-align:center;font-size:12px;margin-top:10px">
        <a href="{{ route('admin.login') }}" style="color:var(--magenta-dark,#850052);font-weight:700;text-decoration:none">Administrator Login →</a>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            var eye = document.getElementById('pwEye');
            var eyeOff = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            var eyeOn = '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
            if (btn && input) {
                btn.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    eye.innerHTML = show ? eyeOff : eyeOn;
                });
            }
        })();
    </script>

@endsection
