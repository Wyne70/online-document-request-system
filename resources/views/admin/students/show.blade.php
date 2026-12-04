@extends('layouts.admin')

@section('title', 'Student ' . $student->student_number)
@section('header', 'Student Record')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Students', 'url' => route('admin.students.index')],
    ['label' => $student->student_number],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1 style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
            {{ $student->user?->name ?? '—' }}
            <span class="status-badge {{ ($student->user?->status ?? 'active') === 'active' ? 'st-completed' : 'st-rejected' }}"
                  style="font-size:11px">{{ ($student->user?->status ?? 'active') === 'active' ? '● Active' : '● Deactivated' }}</span>
        </h1>
        <p>Student Number: {{ $student->student_number }} • Registered {{ $student->created_at->format('M d, Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        @if (($student->user?->status ?? 'active') === 'active')
            <x-notification
                id="deactivate-student"
                :action="route('admin.students.deactivate', $student->id)"
                title="Deactivate this student account?"
                message="{{ $student->user?->name }} will no longer be able to log in. All records, requests, and payments are preserved and can be restored by reactivating the account."
                confirm-label="Deactivate Account"
                confirm-class="btn-danger"
                class="btn btn-sm btn-danger">Deactivate</x-notification>
        @else
            <x-notification
                id="reactivate-student"
                :action="route('admin.students.reactivate', $student->id)"
                title="Reactivate this student account?"
                message="{{ $student->user?->name }} will be able to log in again with their existing password."
                confirm-label="Reactivate Account"
                confirm-class="btn-success"
                class="btn btn-sm btn-success">Reactivate</x-notification>
        @endif
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline btn-sm">← Back to Students</a>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <h2>Academic Information</h2>
    <form action="{{ route('admin.students.update', $student->id) }}" method="POST" data-loading>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-field">
                <label for="course">Course</label>
                <input type="text" name="course" id="course" value="{{ old('course', $student->course) }}" required maxlength="100"
                       class="{{ $errors->has('course') ? 'input-error' : '' }}">
                @error('course')<span class="error-text">{{ $message }}</span>@enderror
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
                <label for="contactNumber">Contact Number</label>
                <input type="text" name="contact_number" id="contactNumber" value="{{ old('contact_number', $student->contact_number) }}" maxlength="30">
            </div>
        </div>
        <div class="actions-row">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>

<div class="section-heading">
    <h2>Document Requests ({{ $student->documentRequests->count() }})</h2>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Document Type</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($student->documentRequests as $request)
                <tr>
                    <td><strong style="font-weight:600">{{ $request->reference_no }}</strong></td>
                    <td>{{ $request->documentType?->name ?? '—' }}</td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td><x-status-badge :status="$request->status" /></td>
                    <td><a href="{{ route('admin.requests.show', $request->id) }}" class="btn btn-sm btn-outline">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">📄</div>
                        <strong>No document requests yet.</strong>
                        <p>This student has not submitted any requests.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
