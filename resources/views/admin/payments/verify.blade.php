@extends('layouts.admin')

@section('title', 'Verify Payment #' . $payment->id)
@section('header', 'Verify Payment')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Payment Verification', 'url' => route('admin.payments.index')],
    ['label' => 'Verify #' . $payment->id],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1 style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
            Verify Payment #{{ $payment->id }}
            <x-status-badge :status="$payment->status" />
        </h1>
        <p>Review the uploaded receipt, then verify or reject the payment.</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline btn-sm">← Back to Payments</a>
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Payment Information</h2>
    <div class="detail-grid">
        <div class="detail-item"><span>Student</span><strong>{{ $payment->documentRequest?->student?->user?->name ?? '—' }}</strong></div>
        <div class="detail-item"><span>Reference No.</span><strong>{{ $payment->documentRequest?->reference_no ?? '—' }}</strong></div>
        <div class="detail-item"><span>Document Type</span><strong>{{ $payment->documentRequest?->documentType?->name ?? '—' }}</strong></div>
        <div class="detail-item"><span>Amount</span><strong style="color:var(--magenta-dark)">₱{{ number_format((float) $payment->amount, 2) }}</strong></div>
        <div class="detail-item"><span>Payment Method</span><strong>{{ ucfirst($payment->payment_method) }}</strong></div>
        <div class="detail-item">
            <span>Submitted Quantity</span>
            <strong>{{ $payment->documentRequest?->quantity ?? '—' }} cop{{ ($payment->documentRequest?->quantity ?? 1) == 1 ? 'y' : 'ies' }}</strong>
        </div>
    </div>
</div>

<h2 style="margin-bottom:14px;font-size:16.5px;color:var(--magenta-darker)">Uploaded Receipt</h2>

<div class="card" style="margin-bottom:22px">
    @if ($payment->receipt_path)
        <iframe src="{{ route('admin.payments.receipt', $payment->id) }}" class="receipt-frame" title="Payment receipt"></iframe>
        <p style="margin-top:12px">
            <a href="{{ route('admin.payments.receipt', $payment->id) }}" target="_blank" class="view-all">Open receipt in new tab ↗</a>
        </p>
    @else
        <div class="empty-state">
            <div class="empty-icon" aria-hidden="true">🧾</div>
            <strong>No receipt uploaded yet.</strong>
            <p>The student has not uploaded a payment receipt for this payment.</p>
        </div>
    @endif
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Verification Decision</h2>

    @if (in_array($payment->status, ['pending', 'awaiting_receipt']) && $payment->receipt_path)
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 320px),1fr));gap:20px">
            <div style="border:1px solid var(--border);border-radius:var(--radius);padding:18px">
                <h3 style="font-size:14px;margin-bottom:12px;color:var(--success-text)">✓ Verify Payment</h3>
                <form action="{{ route('admin.payments.confirm', $payment->id) }}" method="POST" data-loading>
                    @csrf
                    <div class="form-field" style="margin-bottom:12px">
                        <label for="verifyRemarks">Remarks <span class="hint">(optional)</span></label>
                        <textarea name="remarks" id="verifyRemarks" rows="2" placeholder="Optional verification remarks"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">✓ Verify Payment</button>
                </form>
            </div>

            <div style="border:1px solid var(--border);border-radius:var(--radius);padding:18px">
                <h3 style="font-size:14px;margin-bottom:12px;color:var(--danger-text)">✕ Reject Payment</h3>
                <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" data-loading>
                    @csrf
                    <div class="form-field" style="margin-bottom:12px">
                        <label for="rejectRemarks">Rejection Reason <span class="hint" style="color:var(--danger-text)">(required)</span></label>
                        <textarea name="remarks" id="rejectRemarks" rows="2" required
                                  class="{{ $errors->has('remarks') ? 'input-error' : '' }}"
                                  placeholder="Explain why this payment is rejected"></textarea>
                        @error('remarks')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-danger btn-block">✕ Reject Payment</button>
                </form>
            </div>
        </div>
    @else
        <div class="alert {{ $payment->status === 'verified' ? 'alert-success' : ($payment->status === 'rejected' ? 'alert-error' : 'alert-warning') }}" style="margin-bottom:0">
            <span aria-hidden="true">{{ $payment->status === 'verified' ? '✓' : ($payment->status === 'rejected' ? '✕' : '⏳') }}</span>
            <div>
                @if ($payment->status === 'verified')
                    <strong>This payment was verified</strong> {{ $payment->verified_at?->format('M d, Y h:i A') }} by {{ $payment->verifier?->name ?? '—' }}.
                @elseif($payment->status === 'rejected')
                    <strong>This payment was rejected</strong> {{ $payment->verified_at?->format('M d, Y h:i A') }} by {{ $payment->verifier?->name ?? '—' }}.
                    @if ($payment->admin_remarks)<br><span class="small">Reason: {{ $payment->admin_remarks }}</span>@endif
                @else
                    <strong>Awaiting receipt.</strong> A receipt has not been uploaded yet, so no decision can be made.
                @endif
            </div>
        </div>
    @endif
</div>

@endsection
