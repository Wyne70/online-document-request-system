@extends('layouts.guest')
@php $errors = $errors ?? new \Illuminate\Support\ViewErrorBag; @endphp

@section('title', 'Student Registration')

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

    <h1>Create Student Account</h1>
    <p class="auth-sub">Register to request academic documents online.</p>

    <form method="POST" action="{{ route('register.submit') }}" data-loading>
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control {{ $errors->has('name') ? 'input-error' : '' }}"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                autocomplete="name"
                required
            >
            @error('name')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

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
            >
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="student_number">Student Number</label>
            <input
                type="text"
                id="student_number"
                name="student_number"
                inputmode="numeric"
                class="form-control {{ $errors->has('student_number') ? 'input-error' : '' }}"
                value="{{ old('student_number') }}"
                placeholder="Enter your student number"
                required
            >
            @error('student_number')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="course">Course / Program</label>
            <input
                type="text"
                id="course"
                name="course"
                class="form-control {{ $errors->has('course') ? 'input-error' : '' }}"
                value="{{ old('course') }}"
                placeholder="Example: BS Information Technology"
                required
            >
            @error('course')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="year_level">Year Level</label>
            <select
                id="year_level"
                name="year_level"
                class="form-control {{ $errors->has('year_level') ? 'input-error' : '' }}"
            >
                <option value="">Select year level</option>
                @foreach (['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year'] as $year)
                    <option
                        value="{{ $year }}"
                        {{ old('year_level') === $year ? 'selected' : '' }}
                    >
                        {{ $year }}
                    </option>
                @endforeach
            </select>
            @error('year_level')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="college">College <span style="font-weight:400; color:var(--text-muted)">(optional)</span></label>
            <input
                type="text"
                id="college"
                name="college"
                class="form-control {{ $errors->has('college') ? 'input-error' : '' }}"
                value="{{ old('college') }}"
                placeholder="Enter your college"
            >
            @error('college')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="contact_number">Contact Number <span style="font-weight:400; color:var(--text-muted)">(optional)</span></label>
            <input
                type="tel"
                id="contact_number"
                name="contact_number"
                class="form-control {{ $errors->has('contact_number') ? 'input-error' : '' }}"
                value="{{ old('contact_number') }}"
                placeholder="Enter your contact number"
                autocomplete="tel"
            >
            @error('contact_number')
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
                    placeholder="Create a password"
                    autocomplete="new-password"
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
            <p class="hint" style="font-size:12px; color:var(--text-muted); margin-top:4px;">
                Use at least 8 characters with a mix of letters, numbers, and symbols.
            </p>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirm your password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            Create Student Account
        </button>

    </form>

    <div class="auth-link">
        Already have an account?
        <a href="{{ route('login') }}">Log in here</a>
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
