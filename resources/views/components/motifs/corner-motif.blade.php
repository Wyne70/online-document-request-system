{{-- Signature motif C: L-shaped corner folk-embroidery motif.
    Symmetrical star and diamond medallions in magenta, charcoal and white.
    Positioned absolute lower-right by .dsg-corner-motif in design-identity.css.
    Props: size (px), class. --}}
@props(['size' => 96, 'class' => ''])
<div {{ $attributes->merge(['class' => "dsg-corner-motif $class"]) }} aria-hidden="true">
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 96 96"
         xmlns="http://www.w3.org/2000/svg">
        <defs>
            <g id="corner-medallion">
                <path d="M14 0 L28 14 L14 28 L0 14 Z" fill="#C21875"/>
                <path d="M14 4 L24 14 L14 24 L4 14 Z" fill="#FFFFFF"/>
                <path d="M14 9 V19 M9 14 H19" stroke="#29232A" stroke-width="2"/>
            </g>
        </defs>
        {{-- medallion chain along the L arms (fading toward centre) --}}
        <use href="#corner-medallion" x="62" y="62"/>
        <use href="#corner-medallion" x="62" y="34" opacity=".55"/>
        <use href="#corner-medallion" x="34" y="62" opacity=".55"/>
        {{-- star medallion at the corner --}}
        <path d="M78 50 L86 58 L78 66 L70 58 Z" fill="#C21875" opacity=".35"/>
        <path d="M50 78 L58 86 L50 94 L42 86 Z" fill="#C21875" opacity=".35"/>
        <g opacity=".85">
            <path d="M78 78 L84 84 L78 90 L72 84 Z" fill="#C21875"/>
            <path d="M78 81 L81 84 L78 87 L75 84 Z" fill="#29232A"/>
        </g>
    </svg>
</div>
