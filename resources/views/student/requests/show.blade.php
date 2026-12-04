@extends('layouts.student')

@section('title', 'Request ' . $request->reference_no)
@section('header', 'Request Details')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('student.dashboard')],
    ['label' => 'My Requests', 'url' => route('student.requests.index')],
    ['label' => $request->reference_no],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1 style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
            <x-ref-copy :ref="$request->reference_no" />
            <x-status-badge :status="$request->status" />
        </h1>
        <p>Submitted {{ $request->created_at->format('M d, Y \a\t h:i A') }}</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('student.requests.index') }}" class="btn btn-outline btn-sm">← Back to My Requests</a>
        <a href="{{ route('student.requests.history') }}" class="btn btn-outline btn-sm">Tracking History</a>
    </div>
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Request Information</h2>
    <div class="detail-grid">
        <div class="detail-item"><span>Document Type</span><strong>{{ $request->documentType?->name ?? '—' }}</strong></div>
        <div class="detail-item"><span>Quantity</span><strong>{{ $request->quantity }} cop{{ $request->quantity == 1 ? 'y' : 'ies' }}</strong></div>
        <div class="detail-item"><span>Purpose</span><strong>{{ $request->purpose ?? '—' }}</strong></div>
        <div class="detail-item">
            <span>Total Fee</span>
            <strong style="color:var(--magenta-dark)">₱{{ number_format((float) ($request->documentType?->processing_fee ?? 0) * $request->quantity, 2) }}</strong>
        </div>
        <div class="detail-item" style="grid-column:1/-1">
            <span>Administrator Remarks</span>
            <strong>{{ $request->admin_remarks ?? 'None' }}</strong>
        </div>
    </div>
</div>

<h2 style="margin-bottom:14px;font-size:16.5px;color:var(--magenta-dark)">Processing Timeline</h2>

<div class="card" style="margin-bottom:22px">
    @php
        $timeline = [
            ['label' => 'Request Submitted', 'date' => $request->created_at, 'done' => true],
            ['label' => 'Payment Verified', 'date' => $request->payments->firstWhere('status', 'verified')?->verified_at, 'done' => $request->payments->contains(fn ($p) => $p->status === 'verified')],
            ['label' => 'Request Approved', 'date' => $request->processed_at, 'done' => in_array($request->status, ['approved', 'ready_for_release', 'completed'])],
            ['label' => 'Ready for Release', 'date' => $request->processed_at, 'done' => in_array($request->status, ['ready_for_release', 'completed'])],
            ['label' => 'Released', 'date' => $request->released_at, 'done' => (bool) $request->released_at],
        ];
        $rejected = $request->status === 'rejected';
    @endphp

    @if ($rejected)
        <div class="alert alert-error" style="margin-bottom:0">
            <span aria-hidden="true">✕</span>
            <div><strong>Request rejected.</strong>{{ $request->admin_remarks ? ' Reason: ' . $request->admin_remarks : '' }}</div>
        </div>
    @else
        <ol style="list-style:none;display:grid;gap:0">
            @foreach ($timeline as $i => $step)
                <li style="display:flex;gap:14px;{{ $i < count($timeline) - 1 ? 'padding-bottom:20px' : '' }}">
                    <div style="display:flex;flex-direction:column;align-items:center">
                        <span style="width:26px;height:26px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;
                            {{ $step['done'] ? 'background:var(--magenta);color:#fff' : 'background:var(--border);color:var(--text-muted)' }}">
                            {{ $step['done'] ? '✓' : $i + 1 }}
                        </span>
                        @if ($i < count($timeline) - 1)
                            <span style="width:2px;flex:1;min-height:20px;background:{{ $step['done'] ? 'var(--magenta-soft)' : 'var(--border)' }}"></span>
                        @endif
                    </div>
                    <div style="padding-top:2px">
                        <strong style="font-size:13.5px;{{ $step['done'] ? '' : 'color:var(--text-muted)' }}">{{ $step['label'] }}</strong>
                        <div class="small" style="color:var(--text-faint)">
                            {{ $step['date'] ? $step['date']->format('M d, Y \a\t h:i A') : 'Pending' }}
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</div>

<h2 style="margin-bottom:14px;font-size:16.5px;color:var(--magenta-dark)">Payment Records</h2>

@forelse($request->payments as $payment)
    <div class="list-card">
        <div>
            <div class="notif-title">₱{{ number_format((float) $payment->amount, 2) }} — {{ ucfirst($payment->payment_method) }}</div>
            <div class="notif-body" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:4px">
                <x-status-badge :status="$payment->status" />
                @if ($payment->admin_remarks)<span class="small">Remarks: {{ $payment->admin_remarks }}</span>@endif
                @if ($payment->verified_at)<span class="small">Verified {{ $payment->verified_at->format('M d, Y h:i A') }}</span>@endif
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @if ($payment->receipt_path)
                <a href="{{ route('student.payments.receipt', $request->id) }}" target="_blank" class="btn btn-sm btn-outline">🧾 View My Receipt</a>
            @endif
        </div>
    </div>
@empty
    <div class="card empty-state">
        <div class="empty-icon" aria-hidden="true">🧾</div>
        <strong>No payment records yet.</strong>
        <p>Payment records will appear here once your request is processed.</p>
    </div>
@endforelse

@php
    $needsReceipt = $request->payments->contains(fn ($p) => in_array($p->status, ['awaiting_receipt', 'rejected']));
@endphp

@if ($needsReceipt)
    <div class="card" style="margin-top:20px;border-left:4px solid var(--warning)">
        <h2>🧾 Upload Payment Receipt</h2>
        <form action="{{ route('student.payments.upload-file') }}" method="POST" enctype="multipart/form-data" data-loading>
            @csrf
            <input type="hidden" name="document_request_id" value="{{ $request->id }}">
            <div class="form-field" style="margin-bottom:14px">
                <label for="paymentMethod">Payment Method</label>
                <select name="payment_method" id="paymentMethod" required>
                    <option value="online">Online / Bank Transfer</option>
                    <option value="on_site">On-Site Payment</option>
                </select>
            </div>
            <div class="form-field" style="margin-bottom:16px">
                <label for="receiptInput">Payment Receipt <span class="hint">(JPG, PNG, WEBP or PDF, max 5 MB)</span></label>
                <input type="file" name="receipt" id="receiptInput" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                       class="{{ $errors->has('receipt') ? 'input-error' : '' }}">
                @error('receipt')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Upload Receipt</button>
        </form>
    </div>
@elseif(in_array($request->status, ['ready_for_release', 'completed']))
    <div class="card" style="margin-top:20px;border-left:4px solid var(--success);background:var(--success-bg)">
        <h2 style="color:var(--success-text)">🎉 Document {{ $request->released_at ? 'Released' : 'Ready for Claiming' }}</h2>
        @if (! $request->released_at)
            <p style="font-size:14px;color:var(--success-text)">
                Present this <strong>reference number</strong> at the MSU-TCTO Registrar's Office counter to claim your document:
            </p>
            <p style="margin:10px 0"><x-ref-copy :ref="$request->reference_no" /></p>
            <p style="font-size:13px;color:var(--success-text)">Bring a valid school or government ID. Claiming hours: Monday–Friday, 8:00 AM – 5:00 PM.</p>
        @else
            <p style="font-size:14px;color:var(--success-text)">Your document was released on {{ $request->released_at->format('M d, Y') }}.
                Thank you for using the MSU-TCTO portal.</p>
        @endif
    </div>
@endif

@endsection
