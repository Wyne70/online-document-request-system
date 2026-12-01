{{-- Signature motif D: vertical sawtooth geometric embroidery border.
    Repeating triangular and diamond pattern in magenta, charcoal and white.
    Props: height (px), class. --}}
@props(['height' => 300, 'class' => ''])
@php
    // each sawtooth tile is 22px wide; repeat to fill the requested height
    $tiles = max(2, (int) ceil($height / 22));
@endphp
<div {{ $attributes->merge(['class' => "dsg-sawtooth $class"]) }} aria-hidden="true">
    <svg width="22" height="{{ $height }}" viewBox="0 0 22 {{ $height }}"
         xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <defs>
            <g id="sawtooth-tile">
                <path d="M0 0 L22 0 L22 11 L0 22 Z" fill="#C21875"/>
                <path d="M22 11 L0 22 L22 22 Z" fill="#29232A"/>
                <path d="M0 0 L22 11 L0 11 Z" fill="#FFFFFF"/>
                <path d="M11 11 L16 16 L11 21 L6 16 Z" fill="#C21875"/>
            </g>
        </defs>
        @for ($i = 0; $i < $tiles; $i++)
            <use href="#sawtooth-tile" y="{{ $i * 22 }}"/>
        @endfor
    </svg>
</div>
