@extends('layouts.admin')

@section('title', 'Claim Verification')
@section('header', 'Claim Verification')

@section('content')
<div class="page-heading">
    <h1>Claim Verification</h1>
    <p>Search an exact reference number to verify and release a document at the Registrar's counter.</p>
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Search by Reference Number</h2>
    <form method="GET" action="{{ route('admin.claiming.search') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end">
        <div class="form-field" style="flex:1;min-width:240px">
            <label for="referenceNo">Reference Number</label>
            <input type="text" id="referenceNo" name="reference_no" value="{{ $reference }}"
                   placeholder="e.g. MSUTCTO-{{ now()->format('Y') }}-000001" required autofocus
                   style="text-transform:uppercase;letter-spacing:1px;font-weight:600">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Verify Request</button>
    </form>
</div>

@if ($reference !== '')
    @if ($found)
        <div class="card" style="margin-bottom:22px">
            <h2 style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                Request {{ $found->reference_no }}
                <x-status-badge :status="$found->status" />
            </h2>
            <div class="detail-grid">
                <div class="detail-item"><span>Student</span><strong>{{ $found->student?->user?->name ?? '—' }}</strong></div>
                <div class="detail-item"><span>Student Number</span><strong>{{ $found->student?->student_number ?? '—' }}</strong></div>
                <div class="detail-item"><span>Document Type</span><strong>{{ $found->documentType?->name ?? '—' }}</strong></div>
                <div class="detail-item"><span>Quantity</span><strong>{{ $found->quantity }} cop{{ $found->quantity == 1 ? 'y' : 'ies' }}</strong></div>
                <div class="detail-item"><span>Submitted</span><strong>{{ $found->created_at->format('M d, Y h:i A') }}</strong></div>
                <div class="detail-item"><span>Payment Status</span><strong>{{ $found->payments->first()?->status ?? 'No payment record' }}</strong></div>
            </div>

            @if ($found->status === 'completed' && $found->released_at)
                <div class="alert alert-error" style="margin-top:16px">
                    <span aria-hidden="true">✓</span>
                    <div>
                        <strong>This document was already released.</strong><br>
                        <span class="small">
                            Released {{ $found->released_at->format('M d, Y \a\t h:i A') }}
                            by {{ $found->releasedBy?->name ?? 'an administrator' }}.
                            Duplicate release is prevented.
                        </span>
                    </div>
                </div>
            @elseif (in_array($found->status, ['approved', 'processing', 'ready_for_release', 'completed']))
                <form method="POST" action="{{ route('admin.claiming.release') }}" style="margin-top:16px" data-loading onsubmit="return confirm('Release document {{ $found->reference_no }} to {{ $found->student?->user?->name ?? 'the student' }}? This will be recorded in the audit trail.')">
                    @csrf
                    <input type="hidden" name="reference_no" value="{{ $found->reference_no }}">
                    <button type="submit" class="btn btn-success">✓ Mark as Released &amp; Record Claim</button>
                    <span class="small" style="display:block;margin-top:8px">
                        Releasing records the date, time, and your administrator account in the audit log.
                    </span>
                </form>
            @else
                <div class="alert alert-error" style="margin-top:16px">
                    <span aria-hidden="true">✕</span>
                    <div><strong>This request is not ready for claiming.</strong> Current status: {{ $found->status }}. Documents can only be released once approved and processed.</div>
                </div>
            @endif
        </div>
    @else
        <div class="card empty-state">
            <div class="empty-icon" aria-hidden="true">🔎</div>
            <strong>No request found with reference number "{{ $reference }}".</strong>
            <p class="small">Check the number with the student — it is shown on their dashboard and notifications.</p>
        </div>
    @endif
@endif

@endsection
