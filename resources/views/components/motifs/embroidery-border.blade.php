{{-- Signature motif B: vertical geometric folk-embroidery border.
    Repeating symmetrical stepped-diamond medallions in magenta, charcoal
    and white, arranged vertically. Props: height (px), class. --}}
@props(['height' => 300, 'class' => ''])
@php
    // each medallion tile is 26px wide; repeat to fill the requested height
    $tiles = max(2, (int) ceil($height / 26));
@endphp
<div {{ $attributes->merge(['class' => "dsg-emb-border $class"]) }} aria-hidden="true">
    <svg width="26" height="{{ $height }}" viewBox="0 0 26 {{ $height }}"
         xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <defs>
            <g id="emb-medallion">
                {{-- outer diamond --}}
                <path d="M13 1 L25 13 L13 25 L1 13 Z" fill="#C21875"/>
                {{-- white inner diamond --}}
                <path d="M13 5 L21 13 L13 21 L5 13 Z" fill="#FFFFFF"/>
                {{-- charcoal cross --}}
                <path d="M13 8 V18 M8 13 H18" stroke="#29232A" stroke-width="2"/>
                {{-- stepped corners --}}
                <rect x="2" y="2" width="4" height="4" fill="#29232A"/>
                <rect x="20" y="2" width="4" height="4" fill="#29232A"/>
                <rect x="2" y="20" width="4" height="4" fill="#29232A"/>
                <rect x="20" y="20" width="4" height="4" fill="#29232A"/>
            </g>
        </defs>
        @for ($i = 0; $i < $tiles; $i++)
            <use href="#emb-medallion" y="{{ $i * 26 }}"/>
        @endfor
    </svg>
</div>
