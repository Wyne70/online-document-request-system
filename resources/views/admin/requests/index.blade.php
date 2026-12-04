@extends('layouts.admin')

@section('title', 'Document Requests')
@section('header', 'Document Requests')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Document Requests'],
]" />

<div class="page-heading">
    <h1>Document Requests</h1>
    <p>Review, approve, and process student document requests.</p>
</div>

<div class="toolbar">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.requests.index') }}" class="filter-chip {{ !$status ? 'active' : '' }}">All ({{ $counts['all'] }})</a>
        @foreach(['pending', 'approved', 'processing', 'ready_for_release', 'completed', 'rejected'] as $s)
            <a href="{{ route('admin.requests.index', ['status' => $s]) }}"
               class="filter-chip {{ $status === $s ? 'active' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $s)) }} ({{ $counts[$s] }})
            </a>
        @endforeach
    </div>
    <a href="{{ route('admin.requests.pending') }}" class="btn btn-sm btn-primary">Pending Queue</a>
</div>

<div class="toolbar" style="margin-top:10px">
    <form method="GET" action="{{ route('admin.requests.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <div class="form-field" style="margin:0">
            <label for="searchBox">Search</label>
            <input type="text" id="searchBox" name="search" value="{{ $search }}"
                   placeholder="Reference no., student name, or student no." style="min-width:240px">
        </div>
        <div class="form-field" style="margin:0">
            <label for="docTypeFilter">Document Type</label>
            <select name="document_type" id="docTypeFilter">
                <option value="">All types</option>
                @foreach ($documentTypes as $type)
                    <option value="{{ $type->id }}" {{ $docType == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        @if ($search || $docType)
            <a href="{{ route('admin.requests.index', $status ? ['status' => $status] : []) }}" class="btn btn-outline btn-sm">Clear</a>
        @endif
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Student</th>
                <th>Document Type</th>
                <th>Qty</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr>
                    <td><x-ref-copy :ref="$request->reference_no" /></td>
                    <td>{{ $request->student?->user?->name ?? '—' }}</td>
                    <td>{{ $request->documentType?->name ?? '—' }}</td>
                    <td>{{ $request->quantity }}</td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td><x-status-badge :status="$request->status" /></td>
                    <td><a href="{{ route('admin.requests.show', $request->id) }}" class="btn btn-sm btn-outline">Review</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">📄</div>
                        <strong>No requests found.</strong>
                        <p>No document requests match this filter yet.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $requests->links() }}</div>

@endsection
