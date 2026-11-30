@extends('layouts.admin')

@section('title', 'System Settings')
@section('header', 'System Settings')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'System Settings'],
]" />

<div class="page-heading">
    <h1>System Settings</h1>
    <p>Configure public information shown on the homepage.</p>
</div>

<div class="card" style="max-width:680px">
    <form action="{{ route('admin.settings.update') }}" method="POST" data-loading>
        @csrf
        @method('PUT')

        <div class="form-field" style="margin-bottom:16px">
            <label for="universityName">University Name</label>
            <input type="text" name="university_name" id="universityName" value="{{ old('university_name', $settings['university_name'] ?? 'MSU-TCTO') }}" maxlength="150">
        </div>

        <div class="form-field" style="margin-bottom:16px">
            <label for="registrarOffice">Registrar Office</label>
            <input type="text" name="registrar_office" id="registrarOffice" value="{{ old('registrar_office', $settings['registrar_office'] ?? "Registrar's Office") }}" maxlength="150">
        </div>

        <div class="form-field" style="margin-bottom:16px">
            <label for="officeHours">Office Hours</label>
            <input type="text" name="office_hours" id="officeHours" value="{{ old('office_hours', $settings['office_hours'] ?? 'Monday to Friday, 8:00 AM - 5:00 PM') }}" maxlength="150">
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label for="contactEmail">Contact Email</label>
                <input type="email" name="contact_email" id="contactEmail" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" maxlength="150"
                       class="{{ $errors->has('contact_email') ? 'input-error' : '' }}">
                @error('contact_email')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-field">
                <label for="contactNumber">Contact Number</label>
                <input type="text" name="contact_number" id="contactNumber" value="{{ old('contact_number', $settings['contact_number'] ?? '') }}" maxlength="50">
            </div>
        </div>

        <div class="form-field" style="margin:16px 0">
            <label for="announcement">Homepage Announcement <span class="hint">(optional, shown on the public homepage)</span></label>
            <textarea name="announcement" id="announcement" rows="3" maxlength="1000">{{ old('announcement', $settings['announcement'] ?? '') }}</textarea>
        </div>

        <div class="actions-row">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>

<div class="card" style="margin-top:24px">
    <h2>Send Notification to Students</h2>
    <form action="{{ route('admin.notifications.send') }}" method="POST" data-loading>
        @csrf
        <div class="form-field" style="margin-bottom:14px">
            <label for="recipient">Recipient</label>
            <select name="student_id" id="recipient">
                <option value="">All students</option>
                @foreach(\App\Models\Student::with('user')->orderBy('student_number')->get() as $s)
                    <option value="{{ $s->id }}">{{ $s->student_number }} — {{ $s->user?->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-field" style="margin-bottom:14px">
            <label for="notifTitle">Title</label>
            <input type="text" name="title" id="notifTitle" required maxlength="100" placeholder="e.g. Office Announcement"
                   class="{{ $errors->has('title') ? 'input-error' : '' }}">
            @error('title')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-field" style="margin-bottom:14px">
            <label for="notifMessage">Message</label>
            <textarea name="message" id="notifMessage" rows="3" required minlength="5" maxlength="1000" placeholder="Notification message"
                      class="{{ $errors->has('message') ? 'input-error' : '' }}"></textarea>
            @error('message')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="btn btn-primary">Send Notification</button>
    </form>
</div>

@endsection
