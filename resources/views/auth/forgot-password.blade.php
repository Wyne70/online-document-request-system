@extends('layouts.guest')
@php $errors = $errors ?? new \Illuminate\Support\ViewErrorBag; @endphp

@section('title', 'Forgot Password')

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

    <h1>Reset Your Password</h1>
    <p class="auth-sub">
        Enter your account email address and we will send you a password reset link
        if one exists for the account.
    </p>

    <form method="POST" action="{{ route('password.email') }}" data-loading>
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

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Send Password Reset Link
        </button>

    </form>

    <div class="auth-link">
        Remembered your password?
        <a href="{{ route('login') }}">Back to login</a>
    </div>

@endsection
