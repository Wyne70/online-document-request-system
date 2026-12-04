@extends('layouts.student')

@section('title', 'My Document Requests')
@section('header', 'My Document Requests')

@section('content')

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1>My Document Requests</h1>
        <p>All requests you have submitted, with their current status.</p>
    </div>
    <a href="{{ route('student.requests.create') }}" class="btn btn-primary">＋ New Request</a>
</div>

<div class="toolbar">
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <form method="POST" action="{{ route('student.track') }}" style="display:flex;gap:8px;flex-wrap:wrap" data-loading>
            @csrf
            <div class="search-box">
                <span aria-hidden="true">🔍</span>
                <input type="text" name="reference_no" placeholder="Track by reference no. e.g. REQ-2026-000001" required
                       aria-label="Reference number">
            </div>
            <button type="submit" class="btn btn-outline">Track</button>
        </form>
    </div>
</div>

<div class="toolbar" style="align-items:flex-start">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('student.requests.index') }}"
           class="filter-chip {{ !request()->query('status') ? 'active' : '' }}">All</a>
        @foreach(['pending', 'approved', 'ready_for_release', 'completed', 'rejected'] as $s)
            <a href="{{ route('student.requests.index', ['status' => $s]) }}"
               class="filter-chip {{ request()->query('status') === $s ? 'active' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $s)) }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Document Type</th>
                <th>Date</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                @php $payment = $request->payments->first(); @endphp
                <tr>
                    <td data-ref="{{ $request->reference_no }}"><x-ref-copy :ref="$request->reference_no" /></td>
                    <td>{{ $request->documentType?->name ?? '—' }}</td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td>{{ $request->quantity }}</td>
                    <td data-status-cell><x-status-badge :status="$request->status" /></td>
                    <td>
                        @if ($payment)
                            <x-status-badge :status="$payment->status" />
                        @else
                            <span style="color:var(--text-faint)">—</span>
                        @endif
                    </td>
                    <td><a href="{{ route('student.requests.show', $request->id) }}" class="btn btn-sm btn-outline">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">📄</div>
                        <strong>No document requests found.</strong>
                        <p>{{ request()->query('status') ? 'No requests match this filter. Try a different status or submit a new request.' : 'Submit your first request to get started.' }}</p>
                        <a href="{{ route('student.requests.create') }}" class="btn btn-primary btn-sm">Request a Document</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $requests->links() }}</div>

@endsection
