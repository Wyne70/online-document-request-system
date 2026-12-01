{{-- Signature motif A: sweeping botanical vine with magenta trumpet blossoms.
    Dark-brown curved stems, olive-bronze and warm-tan leaves, magenta trumpets.
    Props: class (extra classes), width, height. Decorative only — always
    aria-hidden, never placed behind form fields. --}}
@props(['class' => '', 'width' => 220, 'height' => 150])
<svg {{ $attributes->merge(['class' => "dsg-vine $class"]) }} width="{{ $width }}" height="{{ $height }}"
     viewBox="0 0 220 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    {{-- main sweeping stem --}}
    <path d="M8 142 C 46 120, 58 84, 88 66 C 118 48, 150 52, 176 34 C 190 24, 202 12, 212 4"
          stroke="#4A3320" stroke-width="2.4" stroke-linecap="round"/>
    {{-- secondary branch --}}
    <path d="M74 92 C 96 96, 116 108, 138 104 C 156 100, 168 88, 182 84"
          stroke="#4A3320" stroke-width="1.8" stroke-linecap="round"/>
    {{-- tertiary sprays --}}
    <path d="M110 60 C 118 48, 128 42, 140 40" stroke="#4A3320" stroke-width="1.4" stroke-linecap="round"/>
    <path d="M88 66 C 84 54, 86 44, 94 36" stroke="#4A3320" stroke-width="1.4" stroke-linecap="round"/>

    {{-- leaves: olive-bronze --}}
    <path d="M52 116 C 62 108, 74 108, 82 116 C 74 124, 62 124, 52 116 Z" fill="#8E1558"/>
    <path d="M118 58 C 128 50, 140 50, 148 58 C 140 66, 128 66, 118 58 Z" fill="#8B8A56"/>
    <path d="M160 40 C 170 34, 180 34, 188 40 C 180 46, 170 46, 160 40 Z" fill="#8E1558"/>
    <path d="M96 98 C 104 92, 114 92, 120 98 C 114 104, 104 104, 96 98 Z" fill="#8E1558"/>
    {{-- leaves: warm tan --}}
    <path d="M66 100 C 74 92, 86 92, 92 100 C 86 108, 74 108, 66 100 Z" fill="#C9A572"/>
    <path d="M142 72 C 150 66, 160 66, 166 72 C 160 78, 150 78, 142 72 Z" fill="#C9A572"/>
    <path d="M186 26 C 194 20, 204 20, 210 26 C 204 32, 194 32, 186 26 Z" fill="#C9A572"/>
    {{-- leaf veins --}}
    <path d="M58 116 L 78 116 M126 58 L 144 58" stroke="#5B5A34" stroke-width=".8" opacity=".7"/>

    {{-- trumpet blossoms: magenta with bronze throat --}}
    <g>
        <path d="M132 30 c 5 -8 14 -8 18 -1 c 4 7 -1 14 -9 14 c -6 0 -10 -5 -9 -13 Z" fill="#C21875"/>
        <circle cx="141" cy="35" r="2.6" fill="#8E1558"/>
    </g>
    <g>
        <path d="M92 22 c 4 -7 12 -7 15 -1 c 3 6 -1 12 -8 12 c -5 0 -8 -4 -7 -11 Z" fill="#C21875"/>
        <circle cx="100" cy="26" r="2.2" fill="#8E1558"/>
    </g>
    <g>
        <path d="M170 62 c 4 -6 11 -6 13 0 c 2 6 -2 10 -7 10 c -5 0 -7 -4 -6 -10 Z" fill="#C21875"/>
        <circle cx="177" cy="66" r="1.9" fill="#8E1558"/>
    </g>
    <g>
        <path d="M46 76 c 4 -6 10 -6 12 -1 c 2 5 -1 10 -7 10 c -4 0 -6 -4 -5 -9 Z" fill="#C21875"/>
        <circle cx="53" cy="80" r="1.8" fill="#8E1558"/>
    </g>
    {{-- buds --}}
    <circle cx="206" cy="14" r="3" fill="#C21875"/>
    <circle cx="196" cy="40" r="2.4" fill="#C21875"/>
    <circle cx="120" cy="112" r="2.2" fill="#C21875"/>
</svg>
