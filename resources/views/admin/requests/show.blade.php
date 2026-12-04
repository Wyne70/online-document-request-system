@extends('layouts.admin')

@section('title', 'Request ' . $request->reference_no)
@section('header', 'Request Details')

@section('content')

<x-sidebar :crumbs="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Document Requests', 'url' => route('admin.requests.index')],
    ['label' => $request->reference_no],
]" />

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap">
    <div>
        <h1 style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
            Request <x-ref-copy :ref="$request->reference_no" />
            <x-status-badge :status="$request->status" />
        </h1>
        <p>Submitted {{ $request->created_at->format('M d, Y \a\t h:i A') }}</p>
    </div>
    <a href="{{ route('admin.requests.index') }}" class="btn btn-outline btn-sm">← Back to Requests</a>
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Request Information</h2>
    <div class="detail-grid">
        <div class="detail-item"><span>Student</span><strong>{{ $request->student?->user?->name ?? '—' }}</strong></div>
        <div class="detail-item"><span>Student Number</span><strong>{{ $request->student?->student_number ?? '—' }}</strong></div>
        <div class="detail-item"><span>Document Type</span><strong>{{ $request->documentType?->name ?? '—' }}</strong></div>
        <div class="detail-item"><span>Quantity</span><strong>{{ $request->quantity }} cop{{ $request->quantity == 1 ? 'y' : 'ies' }}</strong></div>
        <div class="detail-item" style="grid-column:1/-1"><span>Purpose</span><strong>{{ $request->purpose ?? '—' }}</strong></div>
        <div class="detail-item" style="grid-column:1/-1"><span>Administrator Remarks</span><strong>{{ $request->admin_remarks ?? 'None' }}</strong></div>
        <div class="detail-item"><span>Processed At</span><strong>{{ $request->processed_at?->format('M d, Y h:i A') ?? 'Not yet processed' }}</strong></div>
        <div class="detail-item"><span>Released At</span><strong>{{ $request->released_at?->format('M d, Y h:i A') ?? 'Not yet released' }}</strong></div>
        <div class="detail-item"><span>Released By</span><strong>{{ $request->releasedBy?->name ?? '—' }}</strong></div>
    </div>
</div>

<h2 style="margin-bottom:14px;font-size:16.5px;color:var(--magenta-dark)">Payment Records</h2>

@forelse($request->payments as $payment)
    <div class="list-card">
        <div>
            <div class="notif-title">₱{{ number_format((float) $payment->amount, 2) }} — {{ ucfirst($payment->payment_method) }}</div>
            <div class="notif-body" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:4px">
                <x-status-badge :status="$payment->status" />
                @if ($payment->verified_at)
                    <span class="small">Verified {{ $payment->verified_at->format('M d, Y') }} by {{ $payment->verifier?->name ?? '—' }}</span>
                @endif
                @if ($payment->admin_remarks)
                    <span class="small">Remarks: {{ $payment->admin_remarks }}</span>
                @endif
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @if ($payment->receipt_path)
                <a href="{{ route('admin.payments.receipt', $payment->id) }}" target="_blank" class="btn btn-sm btn-outline">🧾 View Receipt</a>
            @endif
            @if (in_array($payment->status, ['pending', 'awaiting_receipt']) && $payment->receipt_path)
                <a href="{{ route('admin.payments.verify', $payment->id) }}" class="btn btn-sm btn-primary">Verify</a>
            @endif
        </div>
    </div>
@empty
    <div class="card empty-state">
        <div class="empty-icon" aria-hidden="true">🧾</div>
        <strong>No payment records yet.</strong>
    </div>
@endforelse

<div class="card" style="margin-top:24px">
    <h2>Actions</h2>

    @if ($request->status === 'pending')
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 320px),1fr));gap:20px">
            <div style="border:1px solid var(--border);border-radius:var(--radius);padding:18px">
                <h3 style="font-size:14px;margin-bottom:12px;color:var(--purple-text)">✓ Approve Request</h3>
                <form action="{{ route('admin.requests.approve', $request->id) }}" method="POST" data-loading>
                    @csrf
                    <div class="form-field" style="margin-bottom:12px">
                        <label for="approveRemarks">Remarks <span class="hint">(optional)</span></label>
                        <textarea name="remarks" id="approveRemarks" rows="2" placeholder="Optional remarks for approval"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">✓ Approve Request</button>
                </form>
            </div>

            <div style="border:1px solid var(--border);border-radius:var(--radius);padding:18px">
                <h3 style="font-size:14px;margin-bottom:12px;color:var(--danger-text)">✕ Reject Request</h3>
                <form action="{{ route('admin.requests.reject', $request->id) }}" method="POST" data-loading>
                    @csrf
                    <div class="form-field" style="margin-bottom:12px">
                        <label for="rejectRemarks">Rejection Reason <span class="hint" style="color:var(--danger-text)">(required)</span></label>
                        <textarea name="remarks" id="rejectRemarks" rows="2" required
                                  class="{{ $errors->has('remarks') ? 'input-error' : '' }}"
                                  placeholder="Explain why this request is rejected"></textarea>
                        @error('remarks')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-danger btn-block">✕ Reject Request</button>
                </form>
            </div>
        </div>
    @elseif(in_array($request->status, ['approved', 'processing', 'ready_for_release']))
        <form action="{{ route('admin.requests.update-status', $request->id) }}" method="POST" data-loading
              style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
            @csrf
            <div class="form-field" style="min-width:230px">
                <label for="processingStatus">Processing Status</label>
                <select name="status" id="processingStatus">
                    <option value="processing" {{ $request->status === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="ready_for_release" {{ $request->status === 'ready_for_release' ? 'selected' : '' }}>Ready for Release</option>
                    @if ($request->status !== 'ready_for_release')
                        <option value="completed" {{ $request->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    @endif
                    @if ($request->status === 'ready_for_release')
                        <option value="released">Released (mark as claimed)</option>
                    @endif
                </select>
            </div>
            <div class="form-field" style="flex:1;min-width:220px">
                <label for="statusRemarks">Remarks <span class="hint">(optional)</span></label>
                <input type="text" name="remarks" id="statusRemarks" placeholder="Optional administrator remarks">
            </div>
            <button type="submit" class="btn btn-primary">Update Status</button>
        </form>

        @if ($request->status === 'ready_for_release')
            <form action="{{ route('admin.requests.update-status', $request->id) }}" method="POST" style="margin-top:14px" data-loading
                  onsubmit="return confirm('Mark document {{ $request->reference_no }} as RELEASED to {{ $request->student?->user?->name ?? 'the student' }}?')">
                @csrf
                <input type="hidden" name="status" value="released">
                <button type="submit" class="btn btn-success">✓ Mark Released (record claim)</button>
                <span class="small" style="display:block;margin-top:6px">Records the release date, time, and your administrator account. The student is notified.</span>
            </form>
        @endif
    @elseif($request->status === 'rejected')
        <div class="alert alert-error" style="margin-bottom:0">
            <span aria-hidden="true">✕</span>
            <div><strong>This request has been rejected.</strong> Remarks: {{ $request->admin_remarks ?? '—' }}</div>
        </div>
    @else
        <div class="alert alert-success" style="margin-bottom:0">
            <span aria-hidden="true">✓</span>
            <div>
                <strong>This request is completed.</strong>
                @if (!$request->released_at)
                    <form action="{{ route('admin.requests.update-status', $request->id) }}" method="POST" style="margin-top:12px" data-loading>
                        @csrf
                        <input type="hidden" name="status" value="released">
                        <button type="submit" class="btn btn-success btn-sm">✓ Mark Released (record release)</button>
                    </form>
                @else
                    <span class="small">Released {{ $request->released_at->format('M d, Y h:i A') }}.</span>
                @endif
            </div>
        </div>
    @endif
</div>

@endsection
