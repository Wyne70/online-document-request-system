{{-- Accessible confirm dialog. Usage:
    <x-notification
        :form-action="route('admin.requests.approve', $request->id)"
        title="Approve request?"
        message="The student will be notified once this request is approved."
        confirm-label="Approve Request"
        confirm-class="btn-primary" />

    Or inline: <x-notification action="/url" title="..." message="..." /> --}}
@props(['action', 'title', 'message' => null, 'confirmLabel' => 'Confirm', 'confirmClass' => 'btn-primary', 'hiddenFields' => []])

<button type="button"
        class="btn {{ $confirmClass === 'btn-primary' ? 'btn-primary' : $confirmClass }}"
        data-modal-open="{{ $attributes->get('id', 'modal-' . md5($action)) }}"
        {{ $attributes->except(['action', 'title', 'message', 'confirm-label', 'confirm-class']) }}>
    {{ $slot ?? $confirmLabel }}
</button>

<div class="modal-overlay" id="{{ $attributes->get('id', 'modal-' . md5($action)) }}" role="dialog" aria-modal="true" aria-labelledby="{{ $attributes->get('id', 'modal-' . md5($action)) }}-title">
    <div class="modal">
        <h3 id="{{ $attributes->get('id', 'modal-' . md5($action)) }}-title">{{ $title }}</h3>
        <p>{{ $message ?? 'This action cannot be undone. Are you sure you want to continue?' }}</p>

        <form method="POST" action="{{ $action }}">
            @csrf
            @foreach ($hiddenFields as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="btn {{ $confirmClass }}">{{ $confirmLabel }}</button>
            </div>
        </form>
    </div>
</div>
