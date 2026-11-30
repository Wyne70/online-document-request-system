@extends('layouts.student')

@section('title', 'Upload Payment Receipt')
@section('header', 'Payment Receipts')

@section('content')

<div class="page-heading">
    <h1>Upload Payment Receipt</h1>
    <p>Attach your payment receipt to a request that is awaiting payment.</p>
</div>

@if ($requests->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon" aria-hidden="true">🧾</div>
            <strong>No payments awaiting a receipt.</strong>
            <p>All your requests either have receipts uploaded or are already verified.</p>
            <a href="{{ route('student.requests.index') }}" class="btn btn-primary btn-sm">View My Requests</a>
        </div>
    </div>
@else
    <div style="max-width:680px">

        <div class="card" style="margin-bottom:18px;background:var(--info-bg);border-color:#C8DCFB">
            <p style="font-size:13.5px;color:var(--info-text);display:flex;gap:10px;align-items:flex-start">
                <span aria-hidden="true">ℹ️</span>
                <span><strong>Accepted files:</strong> JPG, PNG, WEBP images or PDF documents.
                Maximum file size is <strong>5 MB</strong>. Make sure the receipt clearly shows the amount and payment reference.</span>
            </p>
        </div>

        <div class="card">
            <form action="{{ route('student.payments.upload-file') }}" method="POST" enctype="multipart/form-data" data-loading>
                @csrf
                <div class="form-field" style="margin-bottom:16px">
                    <label for="documentRequestId">Document Request</label>
                    <select name="document_request_id" id="documentRequestId" required
                            class="{{ $errors->has('document_request_id') ? 'input-error' : '' }}">
                        @foreach($requests as $request)
                            @php $payment = $request->payments->first(); @endphp
                            <option value="{{ $request->id }}">
                                {{ $request->reference_no }} — {{ $request->documentType?->name }}
                                (₱{{ number_format((float) ($payment?->amount ?? 0), 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field" style="margin-bottom:16px">
                    <label for="paymentMethod">Payment Method</label>
                    <select name="payment_method" id="paymentMethod" required>
                        <option value="online">Online / Bank Transfer</option>
                        <option value="on_site">On-Site Payment</option>
                    </select>
                </div>
                <div class="form-field" style="margin-bottom:20px">
                    <label for="receiptInput">Payment Receipt <span class="hint">(JPG, PNG, WEBP or PDF, max 5 MB)</span></label>
                    <input type="file" name="receipt" id="receiptInput" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                           class="{{ $errors->has('receipt') ? 'input-error' : '' }}">
                    @error('receipt')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Upload Receipt</button>
            </form>
        </div>

    </div>
@endif

@endsection
