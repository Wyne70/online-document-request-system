@extends('layouts.admin')

@section('title', 'Registered Students')
@section('header', 'Student Management')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Students'],
]" />

<div class="page-heading">
    <h1>Registered Students</h1>
    <p>View and manage student records.</p>
</div>

<div class="toolbar">
    <form method="GET" action="{{ route('admin.students.index') }}" style="display:flex;gap:8px;flex:1;min-width:0;flex-wrap:wrap;max-width:440px">
        <div class="search-box" style="flex:1;min-width:0">
            <span aria-hidden="true">🔍</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search name, student number, course..." aria-label="Search students">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
        @if ($search)
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline">Clear</a>
        @endif
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Student Number</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Requests</th>
                <th>Registered</th>
                <th>Account</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td><strong style="font-weight:600">{{ $student->student_number }}</strong></td>
                    <td>{{ $student->user?->name ?? '—' }}</td>
                    <td>{{ $student->course }}</td>
                    <td>{{ $student->year_level ?? '—' }}</td>
                    <td>{{ $student->document_requests_count ?? $student->documentRequests()->count() }}</td>
                    <td>{{ $student->created_at->format('M d, Y') }}</td>
                    <td><span class="status-badge {{ ($student->user?->status ?? 'active') === 'active' ? 'st-completed' : 'st-rejected' }}">{{ ($student->user?->status ?? 'active') === 'active' ? 'Active' : 'Deactivated' }}</span></td>
                    <td style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                        <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-outline">View</a>
                        @if (($student->user?->status ?? 'active') === 'active')
                            <x-notification
                                id="deactivate-list-{{ $student->id }}"
                                :action="route('admin.students.deactivate', $student->id)"
                                title="Deactivate this student account?"
                                message="{{ $student->user?->name }} will no longer be able to log in. All records are preserved."
                                confirm-label="Deactivate"
                                confirm-class="btn-danger"
                                class="btn btn-sm btn-danger">Deactivate</x-notification>
                        @else
                            <x-notification
                                id="reactivate-list-{{ $student->id }}"
                                :action="route('admin.students.reactivate', $student->id)"
                                title="Reactivate this student account?"
                                message="{{ $student->user?->name }} will be able to log in again."
                                confirm-label="Reactivate"
                                confirm-class="btn-success"
                                class="btn btn-sm btn-success">Reactivate</x-notification>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">👥</div>
                        <strong>No students found.</strong>
                        @if ($search)
                            <p>No students match "{{ $search }}".</p>
                        @else
                            <p>No students have registered yet.</p>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $students->links() }}</div>

@endsection
