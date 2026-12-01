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
                    <td><a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-outline">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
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
