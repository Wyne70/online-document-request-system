@extends('layouts.guest')
@php $errors = $errors ?? new \Illuminate\Support\ViewErrorBag; @endphp

@section('title', 'Set New Password')

@section('content')

    <div class="auth-brand" style="text-align:center;margin-bottom:22px">
        @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
        @if (file_exists(public_path($logoPath)))
            <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                 style="width:72px;height:72px;object-fit:contain;margin:0 auto 10px">
        @else
            <div aria-hidden="true"
                 style="width:72px;height:72px;margin:0 auto 10px;border-radius:50% 50% 50% 8px;
                        background:linear-gradient(135deg,#72003F,#A0005A);color:#fff;
                        display:flex;align-items:center;justify-content:center;
                        font-weight:800;font-size:15px;letter-spacing:.5px">
                MSU
            </div>
        @endif
        <div style="font-size:12px;font-weight:800;letter-spacing:2px;color:var(--magenta-darker)">MSU-TCTO</div>
        <div style="font-size:10.5px;color:var(--text-muted);margin-top:3px;line-height:1.5">
            Online Academic Document Request and Processing System
        </div>
    </div>

    <h1>Set a New Password</h1>
    <p class="auth-sub">
        Choose a strong new password for <strong>{{ $email ?? 'your account' }}</strong>.
    </p>

    <form method="POST" action="{{ route('password.update') }}" data-loading>
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control {{ $errors->has('email') ? 'input-error' : '' }}"
                value="{{ old('email', $email) }}"
                autocomplete="email"
                required
            >
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <div style="position:relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control {{ $errors->has('password') ? 'input-error' : '' }}"
                    placeholder="At least 8 characters"
                    autocomplete="new-password"
                    required
                    minlength="8"
                    style="padding-right:42px"
                >
                <button type="button" class="pw-toggle" data-target="password"
                        aria-label="Show password" aria-pressed="false"
                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);
                               background:none;border:none;cursor:pointer;color:var(--text-muted);
                               display:flex;padding:4px">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirm your new password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Reset Password
        </button>

    </form>

    <div class="auth-link">
        <a href="{{ route('login') }}">Back to login</a>
    </div>

    <script>
        (function () {
            var EYE = '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
            var EYE_OFF = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            document.querySelectorAll('.pw-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var input = document.getElementById(btn.dataset.target);
                    var svg = btn.querySelector('svg');
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    svg.innerHTML = show ? EYE_OFF : EYE;
                });
            });
        })();
    </script>

@endsection
