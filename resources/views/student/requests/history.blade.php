@extends('layouts.student')

@section('title', 'Request History & Tracking')
@section('header', 'Request History')

@section('content')

<div class="page-heading">
    <h1>Request History &amp; Tracking</h1>
    <p>Follow the progress of every request you have submitted.</p>
</div>

<div class="toolbar">
    <form method="POST" action="{{ route('student.track') }}" style="display:flex;gap:8px;flex-wrap:wrap" data-loading>
        @csrf
        <div class="search-box">
            <span aria-hidden="true">🔍</span>
            <input type="text" name="reference_no" placeholder="Enter reference no. e.g. REQ-2026-000001" required aria-label="Reference number">
        </div>
        <button type="submit" class="btn btn-primary">Track Request</button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Document Type</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr>
                    <td data-ref="{{ $request->reference_no }}"><x-ref-copy :ref="$request->reference_no" /></td>
                    <td>{{ $request->documentType?->name ?? '—' }}</td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td data-status-cell><x-status-badge :status="$request->status" /></td>
                    <td>{{ \Illuminate\Support\Str::limit($request->admin_remarks ?? '—', 40) }}</td>
                    <td><a href="{{ route('student.requests.show', $request->id) }}" class="btn btn-sm btn-outline">Details</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">🕘</div>
                        <strong>No request history yet.</strong>
                        <p>Your submitted requests and their statuses will appear here.</p>
                        <a href="{{ route('student.requests.create') }}" class="btn btn-primary btn-sm">Request a Document</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
