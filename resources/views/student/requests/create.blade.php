@extends('layouts.student')

@section('title', 'Request a Document')
@section('header', 'Request a Document')

@section('content')

<div class="page-heading">
    <h1>Request a Document</h1>
    <p>Choose a document type, specify the purpose and quantity, then submit your request.</p>
</div>

<div style="max-width:680px">

    @php $schedule = \App\Services\RequestScheduleService::class; @endphp
    <div class="card" style="margin-bottom:18px;background:var(--magenta-light);border-color:var(--magenta-soft)">
        <p style="font-size:13.5px;color:var(--magenta-dark);display:flex;gap:10px;align-items:flex-start;margin:0">
            <span aria-hidden="true">🕗</span>
            <span><strong>Official request schedule:</strong> {{ $schedule::scheduleLabel() }}.
            @if (! $schedule::isOpen())
                <br><strong style="color:#a03030">Requests are currently closed</strong> — next available: {{ $schedule::nextWindowLabel() }}.
            @endif
            You can track existing requests anytime.</span>
        </p>
    </div>

    <div class="card" style="margin-bottom:18px;background:var(--magenta-light);border-color:var(--magenta-soft)">
        <p style="font-size:13.5px;color:var(--magenta-dark);display:flex;gap:10px;align-items:flex-start">
            <span aria-hidden="true">💡</span>
            <span><strong>How it works:</strong> After submitting, upload your payment receipt through
            <a href="{{ route('student.payments.upload') }}" style="text-decoration:underline;font-weight:700">Payment Receipts</a>.
            Processing begins once the administrator verifies your payment.</span>
        </p>
    </div>

    <div class="card">
        <form action="{{ route('student.requests.store') }}" method="POST" data-loading>
            @csrf

            <div class="form-field" style="margin-bottom:18px">
                <label for="documentTypeSelect">Document Type <span style="color:var(--danger)">*</span></label>
                <select name="document_type_id" id="documentTypeSelect" required
                        class="{{ $errors->has('document_type_id') ? 'input-error' : '' }}">
                    <option value="">— Select a document —</option>
                    @foreach($documentTypes as $documentType)
                        <option value="{{ $documentType->id }}"
                                data-fee="{{ $documentType->processing_fee }}"
                                data-days="{{ $documentType->processing_days }}"
                                {{ old('document_type_id') == $documentType->id ? 'selected' : '' }}>
                            {{ $documentType->name }}
                        </option>
                    @endforeach
                </select>
                <span class="hint">Fees and processing times are shown after selecting a document.</span>
                @error('document_type_id')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="card" id="docInfo" style="background:var(--surface-alt);border:1px dashed var(--magenta-soft);margin-bottom:18px;display:none;padding:16px 18px">
                <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:14px">
                    <span style="color:var(--text-muted)">Processing Fee: <strong id="docFee" style="color:var(--magenta-dark)">—</strong></span>
                    <span style="color:var(--text-muted)">Processing Time: <strong id="docDays" style="color:var(--magenta-dark)">—</strong></span>
                </div>
            </div>

            <div class="form-field" style="margin-bottom:18px">
                <label for="purpose">Purpose of Request <span style="color:var(--danger)">*</span></label>
                <textarea name="purpose" id="purpose" rows="3" required minlength="5" maxlength="255"
                          class="{{ $errors->has('purpose') ? 'input-error' : '' }}"
                          placeholder="e.g. For scholarship application, employment requirements...">{{ old('purpose') }}</textarea>
                <span class="hint">Minimum 5 characters. Be specific — this helps the registrar process your request.</span>
                @error('purpose')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-field" style="margin-bottom:22px">
                <label for="quantity">Quantity <span class="hint">(maximum of 10 copies)</span></label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="10" required
                       class="{{ $errors->has('quantity') ? 'input-error' : '' }}"
                       style="max-width:140px">
                @error('quantity')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <hr class="divider">

            <div class="actions-row" style="margin-top:0">
                <button type="submit" class="btn btn-primary">Submit Request</button>
                <a href="{{ route('student.requests.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>

</div>

@stack('scripts')
<script>
    (function () {
        var select = document.getElementById('documentTypeSelect');
        var info = document.getElementById('docInfo');
        var feeEl = document.getElementById('docFee');
        var daysEl = document.getElementById('docDays');

        function update() {
            var option = select.selectedOptions[0];
            if (!option || !option.value) { info.style.display = 'none'; return; }
            feeEl.textContent = '₱' + parseFloat(option.dataset.fee || 0).toFixed(2) + ' per copy';
            daysEl.textContent = option.dataset.days + ' working day' + (option.dataset.days == 1 ? '' : 's');
            info.style.display = 'block';
        }
        select.addEventListener('change', update);
        update();
    })();
</script>

@endsection
