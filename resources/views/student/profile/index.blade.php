@extends('layouts.student')

@section('title', 'My Profile')
@section('header', 'My Profile')

@section('content')

<div class="page-heading">
    <h1>My Profile</h1>
    <p>Manage your personal and academic information.</p>
</div>

<div class="card" style="margin-bottom:24px;padding:0;overflow:hidden">
    <div style="background:linear-gradient(135deg, var(--magenta-dark) 0%, var(--magenta) 100%);padding:24px;display:flex;align-items:center;gap:16px;color:#fff">
        <span class="avatar" style="width:58px;height:58px;font-size:22px;background:rgba(255,255,255,.2);box-shadow:0 2px 10px rgba(0,0,0,.2)" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
        <div>
            <strong style="font-size:17px;display:block">{{ $user->name }}</strong>
            <span style="font-size:13px;color:rgba(255,255,255,.75)">{{ $user->email }}</span>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;padding:18px 24px">
        <div><span style="display:block;font-size:11px;text-transform:uppercase;color:var(--text-muted);font-weight:600;letter-spacing:.5px">Student No.</span><strong>{{ $student->student_number }}</strong></div>
        <div><span style="display:block;font-size:11px;text-transform:uppercase;color:var(--text-muted);font-weight:600;letter-spacing:.5px">Course</span><strong>{{ $student->course }}</strong></div>
        <div><span style="display:block;font-size:11px;text-transform:uppercase;color:var(--text-muted);font-weight:600;letter-spacing:.5px">Year Level</span><strong>{{ $student->year_level ?? '—' }}</strong></div>
        <div><span style="display:block;font-size:11px;text-transform:uppercase;color:var(--text-muted);font-weight:600;letter-spacing:.5px">College</span><strong>{{ $student->college ?? '—' }}</strong></div>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <h2>Personal &amp; Academic Information</h2>
    <form action="{{ route('student.profile.update') }}" method="POST" data-loading>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-field">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                       class="{{ $errors->has('name') ? 'input-error' : '' }}">
                @error('name')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-field">
                <label>Email <span class="hint">(cannot be changed)</span></label>
                <input type="email" value="{{ $user->email }}" disabled style="background:var(--surface-alt)">
            </div>
            <div class="form-field">
                <label>Student Number <span class="hint">(cannot be changed)</span></label>
                <input type="text" value="{{ $student->student_number }}" disabled style="background:var(--surface-alt)">
            </div>
            <div class="form-field">
                <label>Course <span class="hint">(contact the registrar to change)</span></label>
                <input type="text" value="{{ $student->course }}" disabled style="background:var(--surface-alt)">
            </div>
            <div class="form-field">
                <label for="yearLevel">Year Level</label>
                <input type="text" name="year_level" id="yearLevel" value="{{ old('year_level', $student->year_level) }}" maxlength="20">
            </div>
            <div class="form-field">
                <label for="college">College</label>
                <input type="text" name="college" id="college" value="{{ old('college', $student->college) }}" maxlength="150">
            </div>
            <div class="form-field">
                <label for="contactNumber">Mobile Number (for SMS notifications)</label>
                <input type="tel" name="contact_number" id="contactNumber"
                       value="{{ old('contact_number', $student->contact_number) }}" maxlength="30"
                       placeholder="09123456789"
                       class="{{ $errors->has('contact_number') ? 'input-error' : '' }}">
                <span class="hint">Used to notify you by SMS when your document is ready for release. Philippine format: 09XXXXXXXXX or +639XXXXXXXXX.</span>
                @error('contact_number')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="actions-row">
            <button type="submit" class="btn btn-primary">Save Profile</button>
        </div>
    </form>
</div>

<div class="card" style="margin-bottom:24px">
    <h2>Mobile Number Verification</h2>
    @php $verified = $student->hasVerifiedMobile(); @endphp
    <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between">
        <div>
            <p style="margin:0 0 6px;font-size:14px">
                <strong>{{ $student->contact_number ?? 'No mobile number saved' }}</strong>
                @if ($student->contact_number)
                    <span style="margin-left:8px;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;
                          background:{{ $verified ? '#e6f6ea;color:#1c7c40' : '#fff4e5;color:#9a6200' }}"
                    >{{ $verified ? 'Verified' : 'Not verified' }}</span>
                @endif
            </p>
            <p style="margin:0;color:var(--text-muted);font-size:12.5px">
                @if ($verified)
                    Your number is verified — SMS notifications for your document requests are active.
                @elseif ($student->contact_number)
                    Verify your number to receive SMS updates on your document requests.
                @else
                    Save a mobile number above, then verify it to receive SMS updates.
                @endif
            </p>
        </div>
        @if ($student->contact_number)
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                @unless ($verified)
                    <form action="{{ route('student.mobile.send') }}" method="POST" data-loading>
                        @csrf
                        <button type="submit" class="btn btn-outline">Send Verification Code</button>
                    </form>
                @endunless
            </div>
        @endif
    </div>
    @unless ($verified)
        @if ($student->contact_number)
            <form action="{{ route('student.mobile.confirm') }}" method="POST" data-loading
                  style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                @csrf
                <input type="text" name="code" inputmode="numeric" pattern="\d{6}" maxlength="6"
                       placeholder="6-digit code" required
                       class="{{ $errors->has('code') ? 'input-error' : '' }}"
                       style="max-width:160px;letter-spacing:4px">
                <button type="submit" class="btn btn-primary">Confirm Code</button>
                @error('code')<span class="error-text">{{ $message }}</span>@enderror
            </form>
        @endif
    @endunless
</div>

<div class="card" style="max-width:560px">
    <h2>Change Password</h2>
    <form action="{{ route('student.profile.password') }}" method="POST" data-loading>
        @csrf
        @method('PUT')
        <div class="form-field" style="margin-bottom:14px">
            <label for="currentPassword">Current Password</label>
            <input type="password" name="current_password" id="currentPassword" required autocomplete="current-password"
                   class="{{ $errors->has('current_password') ? 'input-error' : '' }}">
            @error('current_password')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-field" style="margin-bottom:14px">
            <label for="newPassword">New Password <span class="hint">(minimum 8 characters)</span></label>
            <input type="password" name="password" id="newPassword" required minlength="8" autocomplete="new-password"
                   class="{{ $errors->has('password') ? 'input-error' : '' }}">
            @error('password')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-field" style="margin-bottom:18px">
            <label for="confirmPassword">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="confirmPassword" required minlength="8" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary">Change Password</button>
    </form>
</div>

@endsection
