@extends('layouts.admin')

@section('title', 'Payment Verification')
@section('header', 'Payment Verification')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Payment Verification'],
]" />

<div class="page-heading">
    <h1>Payment Verification</h1>
    <p>Review uploaded payment receipts and verify or reject payments.</p>
</div>

<div class="toolbar">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.payments.index') }}" class="filter-chip {{ !$status ? 'active' : '' }}">All</a>
        @foreach(['awaiting_receipt', 'pending', 'verified', 'rejected'] as $s)
            <a href="{{ route('admin.payments.index', ['status' => $s]) }}"
               class="filter-chip {{ $status === $s ? 'active' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $s)) }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Payment #</th>
                <th>Student</th>
                <th>Reference No.</th>
                <th>Amount</th>
                <th>Receipt</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td><strong style="font-weight:600">#{{ $payment->id }}</strong></td>
                    <td>{{ $payment->documentRequest?->student?->user?->name ?? '—' }}</td>
                    <td>{{ $payment->documentRequest?->reference_no ?? '—' }}</td>
                    <td><strong style="color:var(--magenta-dark)">₱{{ number_format((float) $payment->amount, 2) }}</strong></td>
                    <td>
                        @if ($payment->receipt_path)
                            <a href="{{ route('admin.payments.receipt', $payment->id) }}" target="_blank" class="view-all">🧾 Receipt</a>
                        @else
                            <span style="color:var(--text-faint)">Not uploaded</span>
                        @endif
                    </td>
                    <td><x-status-badge :status="$payment->status" /></td>
                    <td>
                        @if (in_array($payment->status, ['pending', 'awaiting_receipt']) && $payment->receipt_path)
                            <a href="{{ route('admin.payments.verify', $payment->id) }}" class="btn btn-sm btn-primary">Verify</a>
                        @elseif($payment->status === 'verified')
                            <span class="small" style="color:var(--success-text)">✓ Verified</span>
                        @elseif($payment->status === 'rejected')
                            <span class="small" style="color:var(--danger-text)">✕ Rejected</span>
                        @else
                            <span style="color:var(--text-faint)">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon" aria-hidden="true">🧾</div>
                        <strong>No payments found.</strong>
                        <p>Payment records will appear here once students submit requests.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $payments->links() }}</div>

@endsection
