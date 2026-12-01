{{-- Animated Arabic-inspired geometric background.
    Slow-moving magenta diamond lattice + two rotating 8-point stars.
    Fixed, pointer-events:none, behind all content (z-index 0).
    Respects prefers-reduced-motion (animation disabled via CSS below). --}}
<div class="anim-bg" aria-hidden="true">
    <div class="anim-bg-layer anim-lattice"></div>
    <div class="anim-bg-layer anim-star anim-star--a"></div>
    <div class="anim-bg-layer anim-star anim-star--b"></div>
    <div class="anim-bg-layer anim-diamonds"></div>
    <div class="anim-bg-layer anim-lines"></div>
</div>

<style>
    .anim-bg {
        position: fixed;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .anim-bg-layer { position: absolute; inset: 0; }

    /* Layer 1 — drifting stepped-diamond lattice (Arabic geometry) */
    .anim-lattice {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%23C21875' stroke-opacity='.10'%3E%3Cpath d='M48 8 88 48 48 88 8 48Z'/%3E%3Cpath d='M48 26 70 48 48 70 26 48Z'/%3E%3Cpath d='M48 40 56 48 48 56 40 48Z'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 96px 96px;
        animation: animDrift 60s linear infinite;
    }

    /* Layers 2/3 — slowly rotating 8-point stars */
    .anim-star {
        background-repeat: no-repeat;
        opacity: .10;
    }
    .anim-star--a {
        width: 420px; height: 420px;
        top: -140px; right: -120px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cg fill='none' stroke='%23C21875' stroke-width='1.4'%3E%3Cpath d='M50 4 62 38 96 50 62 62 50 96 38 62 4 50 38 38Z'/%3E%3Cpath d='M50 22 66 50 50 78 34 50Z'/%3E%3C/g%3E%3C/svg%3E");
        background-size: contain;
        position: absolute;
        animation: animSpin 90s linear infinite;
    }
    .anim-star--b {
        width: 320px; height: 320px;
        bottom: -120px; left: -100px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cg fill='none' stroke='%238E1558' stroke-width='1.4'%3E%3Cpath d='M50 4 62 38 96 50 62 62 50 96 38 62 4 50 38 38Z'/%3E%3Cpath d='M50 22 66 50 50 78 34 50Z'/%3E%3C/g%3E%3C/svg%3E");
        background-size: contain;
        position: absolute;
        animation: animSpin 120s linear infinite reverse;
    }

    /* Layer 4 — gently floating small diamonds */
    .anim-diamonds {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='%23C21875' fill-opacity='.06'%3E%3Cpath d='M40 20 46 26 40 32 34 26Z'/%3E%3Cpath d='M120 60 126 66 120 72 114 66Z'/%3E%3Cpath d='M70 120 76 126 70 132 64 126Z'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 160px 160px;
        animation: animFloat 26s ease-in-out infinite alternate;
    }

    /* Layer 5 — delicate horizontal ornamental lines */
    .anim-lines {
        background-image:
            linear-gradient(90deg, transparent 0, rgba(194, 24, 117, .04) 50%, transparent 100%);
        background-size: 100% 1px;
        background-position: 0 22%;
        animation: animLine 14s ease-in-out infinite alternate;
    }

    @keyframes animDrift {
        from { background-position: 0 0; }
        to   { background-position: 96px 96px; }
    }
    @keyframes animSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes animFloat {
        from { transform: translateY(0); }
        to   { transform: translateY(-22px); }
    }
    @keyframes animLine {
        from { background-position: 0 18%; opacity: .6; }
        to   { background-position: 100% 30%; opacity: 1; }
    }

    /* Page-load fade-in for content blocks */
    .anim-fade-up {
        animation: animFadeUp .45s ease-out both;
    }
    @keyframes animFadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        .anim-lattice,
        .anim-star,
        .anim-diamonds,
        .anim-lines,
        .anim-fade-up {
            animation: none !important;
        }
    }
</style>
