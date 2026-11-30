@props(['status', 'label' => null])

@php
    $key  = strtolower(str_replace(' ', '_', (string) $status));
    $text = $label ?? ucfirst(str_replace('_', ' ', $key));
@endphp

<span class="status-badge st-{{ $key }}">{{ $text }}</span>
