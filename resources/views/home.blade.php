<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $contact['university_name'] }} | Online Academic Document Request System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-identity.css') }}">
    <style>
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 5%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
            flex-wrap: wrap;
            gap: 10px;
        }
        .navbar .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 16px; color: var(--magenta-dark); }
        .navbar .brand-logo {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--magenta) 0%, var(--magenta-dark) 100%);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px;
        }
        .navbar .brand small { display: block; font-size: 11px; color: var(--text-muted); font-weight: 500; }
        .navbar .links { display: flex; gap: 22px; align-items: center; flex-wrap: wrap; }
        .navbar .links > a:not(.btn) { color: var(--text-muted); font-size: 13.5px; font-weight: 600; }
        .navbar .links > a:not(.btn):hover { color: var(--magenta); }
        .nav-toggle { display: none; background: none; border: none; font-size: 22px; cursor: pointer; color: var(--magenta-dark); }

        /* =========================================
           HERO — MSU-TCTO campus entrance photograph
           Subtle neutral overlay keeps the gate
           recognizable while making text readable.
           ========================================= */
        .hero {
            background:
                linear-gradient(180deg, rgba(20, 8, 14, .52) 0%, rgba(20, 8, 14, .38) 45%, rgba(20, 8, 14, .62) 100%),
                url('{{ asset('images/msu-tcto-campus.jpg') }}') center center / cover no-repeat;
            color: #fff;
            min-height: clamp(520px, 78vh, 780px);
            display: flex;
            align-items: center;
            padding: 96px 6% 110px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-inner {
            position: relative;
            z-index: 1;
            max-width: 880px;
            margin: 0 auto;
            width: 100%;
        }
        /* Botanical vine, bottom-left of the hero photo (motif A) */
        .hero-vine {
            position: absolute;
            left: 2%;
            bottom: 46px;
            opacity: .55;
            pointer-events: none;
            z-index: 0;
        }
        .hero .dsg-tri-ribbon {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: .92;
        }
        .hero-eyebrow {
            display: inline-block;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.3);
            backdrop-filter: blur(4px);
            padding: 7px 18px;
            border-radius: 999px;
            font-size: clamp(11px, 1.4vw, 13px);
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }
        .hero .hero-brand {
            font-family: "Manrope", "Inter", sans-serif;
            font-size: clamp(15px, 2vw, 18px);
            font-weight: 800;
            letter-spacing: 3px;
            color: rgba(255,255,255,.85);
            margin-bottom: 10px;
        }
        .hero .hero-system {
            font-size: clamp(13px, 1.7vw, 16px);
            font-weight: 500;
            color: rgba(255,255,255,.85);
            margin-bottom: 26px;
        }
        .hero h1 {
            font-family: "Manrope", "Inter", sans-serif;
            font-size: clamp(30px, 4.6vw, 52px);
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.15;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 14px rgba(0,0,0,.35);
        }
        .hero p {
            font-size: clamp(14.5px, 1.8vw, 17.5px);
            color: rgba(255,255,255,.92);
            max-width: 680px;
            margin: 0 auto 34px;
            line-height: 1.7;
            text-shadow: 0 1px 8px rgba(0,0,0,.35);
        }
        body { font-family: "Inter", system-ui, -apple-system, "Segoe UI", Arial, sans-serif; }
        .hero-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .hero-actions .btn-lg {
            min-width: 180px;
            box-shadow: 0 6px 20px rgba(0,0,0,.28);
        }
        .hero-actions .btn-lg.btn-white { background: #fff; color: var(--magenta-dark); }
        .hero-actions .btn-lg.btn-white:hover { background: var(--magenta-light); color: var(--magenta-dark); }
        .hero-actions .btn-lg.btn-outline { color: #fff; border-color: rgba(255,255,255,.55); background: rgba(255,255,255,.1); backdrop-filter: blur(4px); }
        .hero-actions .btn-lg.btn-outline:hover { background: rgba(255,255,255,.22); border-color: #fff; }
        .hero-stats {
            display: flex;
            gap: clamp(24px, 4vw, 52px);
            justify-content: center;
            margin-top: 48px;
            flex-wrap: wrap;
        }
        .hero-stats div {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(6px);
            border-radius: 14px;
            padding: 14px 26px;
        }
        .hero-stats div strong { display: block; font-size: clamp(20px, 2.6vw, 26px); font-weight: 800; }
        .hero-stats div span { font-size: 12px; color: rgba(255,255,255,.85); }

        section.section { padding: clamp(48px, 8vw, 68px) 6%; }
        section.section.soft { background: var(--surface-alt); }
        .section-title { text-align: center; margin-bottom: clamp(32px, 5vw, 44px); }
        .section-title .eyebrow {
            color: var(--magenta);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            display: block;
            margin-bottom: 8px;
        }
        .section-title h2 { font-size: clamp(22px, 3.4vw, 28px); font-weight: 800; color: var(--magenta-dark); margin-bottom: 8px; letter-spacing: -0.02em; }
        .section-title p { color: var(--text-muted); font-size: 14.5px; }

        /* ==========================================================
           Features & benefits — editorial numbered list
           Hairline dividers + one hairline outline per item; no cards.
           ========================================================== */
        .features {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: clamp(36px, 6vw, 84px);
            row-gap: clamp(26px, 4vw, 40px);
            max-width: 1120px;
            margin: 0 auto;
        }
        .feature-item {
            position: relative;
            display: grid;
            grid-template-columns: 44px 1fr;
            column-gap: 18px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }
        /* Numeric marker — quiet charcoal, not crimson */
        .feature-item::after {
            content: counter(step, decimal-leading-zero);
            counter-increment: step;
            position: absolute;
            top: 22px;
            right: 0;
            font-family: "Manrope", "Inter", sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            color: var(--text-faint);
        }
        .features { counter-reset: step; }
        /* Icon tile — single thin outline, consistent sizing/stroke */
        .feature-icon {
            width: 44px; height: 44px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: var(--white);
            color: var(--magenta);
            display: flex; align-items: center; justify-content: center;
        }
        .feature-icon svg { width: 20px; height: 20px; }
        .feature-item h3 {
            font-family: "Manrope", "Inter", sans-serif;
            color: var(--charcoal);
            font-size: 15.5px;
            margin: 0 0 7px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        /* Crimson keyline under each heading — small, rhythmic accent */
        .feature-item h3::after {
            content: "";
            display: block;
            width: 26px;
            height: 2px;
            margin-top: 8px;
            background: var(--magenta);
        }
        .feature-item p { font-size: 13px; color: var(--text-muted); line-height: 1.7; max-width: 40ch; }

        @media (max-width: 860px) {
            .features { grid-template-columns: 1fr; column-gap: 0; }
            .feature-item { max-width: 480px; }
        }

        .doc-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; max-width: 1120px; margin: 0 auto; }
        .doc-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 26px;
            box-shadow: var(--shadow-sm);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            position: relative;
        }
        .doc-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); border-color: var(--magenta-soft); }
        .doc-icon {
            width: 48px; height: 48px;
            border-radius: 13px;
            background: var(--magenta-light);
            color: var(--magenta-dark);
            display: flex; align-items: center; justify-content: center;
            font-size: 21px;
            margin-bottom: 16px;
        }
        .doc-card h3 { color: var(--magenta-dark); font-size: 16.5px; margin-bottom: 9px; font-weight: 700; }
        .doc-card p { font-size: 13px; color: var(--text-muted); margin-bottom: 16px; min-height: 38px; }
        .doc-meta { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: var(--magenta-dark); border-top: 1px dashed var(--border-strong); padding-top: 14px; }
        .doc-meta span:last-child { color: var(--text-muted); font-weight: 600; }

        .steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; max-width: 1120px; margin: 0 auto; counter-reset: step; }
        .step {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px 22px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: transform .18s, box-shadow .18s;
        }
        .step:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .step-num {
            width: 50px; height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--magenta) 0%, var(--magenta-dark) 100%);
            color: #fff;
            font-weight: 800; font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 3px 10px rgba(165, 34, 50, .28);
        }
        .step h3 { font-size: 14.5px; color: var(--magenta-dark); margin-bottom: 8px; font-weight: 700; }
        .step p { font-size: 13px; color: var(--text-muted); }

        .faq { max-width: 780px; margin: 0 auto; }
        .faq-item {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            margin-bottom: 12px;
            overflow: hidden;
        }
        .faq-item summary {
            padding: 17px 20px;
            font-size: 14.5px;
            font-weight: 600;
            color: var(--magenta-dark);
            cursor: pointer;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { content: "+"; color: var(--magenta); font-size: 20px; font-weight: 400; transition: transform .2s; flex-shrink: 0; }
        .faq-item[open] summary::after { transform: rotate(45deg); }
        .faq-item .faq-answer { padding: 0 20px 18px; color: var(--text-muted); font-size: 13.5px; }

        .cta-band {
            margin: 0 6%;
            background: linear-gradient(135deg, var(--magenta-dark) 0%, var(--magenta) 100%);
            border-radius: 20px;
            padding: 46px 40px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .cta-band img.dsg-diamond-accent {
            right: 0;
            top: 0;
            height: 100%;
            max-width: 26%;
            opacity: .35;
            mix-blend-mode: multiply;
        }
        .cta-band-content { position: relative; z-index: 1; }
        .cta-band-corner { position: absolute; right: 0; bottom: 0; opacity: .35; pointer-events: none; z-index: 0; }
        @media (max-width: 700px) { .cta-band-corner { display: none; } }
        .cta-band h2 { font-size: 25px; font-weight: 800; margin-bottom: 10px; }
        .cta-band p { color: rgba(255,255,255,.85); margin-bottom: 24px; font-size: 14.5px; }

        .announcement {
            max-width: 900px; margin: -26px auto 34px;
            background: var(--warning-bg);
            border: 1px solid #F5DCB4;
            border-left: 4px solid var(--warning);
            padding: 15px 20px;
            border-radius: var(--radius);
            color: var(--warning-text);
            font-size: 13.5px;
            position: relative;
            z-index: 10;
        }
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; max-width: 1020px; margin: 0 auto; }
        .contact-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .contact-card h3 { color: var(--magenta-dark); font-size: 12px; text-transform: uppercase; letter-spacing: .8px; margin-bottom: 10px; }
        .contact-card p { font-size: 13.5px; color: var(--text); }

        footer { background: var(--magenta-dark); color: rgba(255,255,255,.65); text-align: center; padding: 30px 6% 0; font-size: 13px; margin-top: 64px; }
        footer strong { color: #fff; }
        footer .dsg-tri-ribbon {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin-bottom: 22px;
            opacity: .9;
        }
        footer .dsg-tri-ribbon .dsg-tri-band {
            flex: 1;
            max-width: 240px;
            border-radius: 999px;
        }
        footer .dsg-weave {
            display: block;
            width: 46px;
            border-radius: 10px;
        }

        @media (max-width: 860px) {
            .navbar .links { display: none; }
            .navbar .links.open {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                padding: 12px 0 6px;
                gap: 4px;
            }
            .navbar .links.open a:not(.btn) { padding: 11px 6px; border-bottom: 1px solid var(--border); }
            .navbar .links.open .btn { margin-top: 8px; }
            .nav-toggle { display: block; margin-left: auto; }
            .hero {
                min-height: 460px;
                padding: 56px 6% 92px;
                /* Lighter neutral overlay on small screens — the photo is
                   zoomed in more, so it needs less darkening to stay visible. */
                background:
                    linear-gradient(180deg, rgba(20, 8, 14, .42) 0%, rgba(20, 8, 14, .30) 45%, rgba(20, 8, 14, .52) 100%),
                    url('{{ asset('images/msu-tcto-campus.jpg') }}') center 30% / cover no-repeat;
            }
            .hero p { max-width: 92%; }
            .hero-stats div { padding: 10px 18px; }
            .hero-vine { display: none; }
            .cta-band img.dsg-diamond-accent { display: none; }
            footer .dsg-weave { display: none; }
            footer .dsg-tri-ribbon .dsg-tri-band { max-width: 130px; }
            .hero-stats { gap: 26px; }
            .cta-band { padding: 34px 22px; }
        }
        @media (max-width: 480px) {
            .hero {
                min-height: 430px;
                padding: 48px 6% 84px;
            }
            .hero-actions .btn-lg { width: 100%; max-width: 320px; }
            .hero-stats { gap: 12px; }
            .hero-stats div { flex: 1; min-width: 96px; padding: 12px 10px; }
        }
        @media (max-width: 340px) {
            .hero { min-height: 390px; }
            .hero-stats { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>

<x-animated-bg />

<nav class="navbar" aria-label="Main navigation">
    <a href="{{ route('home') }}" class="brand">
        @php $logoPath = 'images/msu-tcto-logo.png'; @endphp
        @if (file_exists(public_path($logoPath)))
            <img src="{{ asset($logoPath) }}" alt="MSU-TCTO Official Logo"
                 style="width:42px;height:46px;object-fit:contain">
        @else
            <span class="brand-logo" aria-hidden="true"
                  style="font-size:13px;font-weight:800">MSU</span>
        @endif
        <span>{{ $contact['university_name'] }}<small>Online Document Request</small></span>
    </a>
    <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <div class="links" id="navLinks">
        <a href="#documents">Documents</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#faq">FAQ</a>
        <a href="#contact">Contact</a>
        <a href="{{ route('login') }}" class="btn btn-outline">Student Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Create Student Account</a>
    </div>
</nav>

<header class="hero">
    <div class="hero-inner">
        <span class="hero-eyebrow">Official Online Service</span>
        <div class="hero-brand">MSU-TCTO</div>
        <div class="hero-system">Online Academic Document Request and Processing System</div>
        <h1>Your Academic Documents,<br>Just a Few Clicks Away.</h1>
        <p>
            Request academic documents online, upload payment receipts, and conveniently
            monitor your request status through the official online portal.
        </p>
        <div class="hero-actions">
            <a href="{{ route('login') }}" class="btn btn-lg btn-white">Student Login</a>
            <a href="{{ route('register') }}" class="btn btn-lg btn-outline">Get Started</a>
        </div>

        <div class="hero-stats">
            <div><strong>{{ $documentTypes->count() }}</strong><span>Documents Available</span></div>
            <div><strong>Mon–Fri</strong><span>7:30 AM – 5:00 PM Requests</span></div>
            <div><strong>Secure</strong><span>Payment Verification</span></div>
        </div>
    </div>

    <!-- Botanical vine along the hero's bottom-left (motif A) -->
    <div class="hero-vine" aria-hidden="true">
        <x-motifs.vine :width="300" :height="180" />
    </div>

    <!-- Institutional triangular ribbon along the hero bottom edge -->
    <div class="dsg-tri-ribbon" aria-hidden="true">
        <div class="dsg-tri-band"></div>
    </div>
</header>

<div style="position:relative; z-index:1">

<div style="padding: 0 6%;">
    @if ($contact['announcement'])
        <div class="announcement" role="status">
            📢 <strong>Announcement:</strong> {{ $contact['announcement'] }}
        </div>
    @endif
</div>

<section class="section soft" id="documents">
    <div class="section-title">
        <span class="eyebrow">Our Services</span>
        <h2>Available Academic Documents</h2>
        <p>Documents currently offered through the online request system.</p>
    </div>

    <div class="doc-grid">
        @forelse($documentTypes as $documentType)
            <article class="doc-card">
                <div class="doc-icon" aria-hidden="true">📄</div>
                <h3>{{ $documentType->name }}</h3>
                <p>{{ $documentType->description ?? 'Official academic document issued by the university.' }}</p>
                <div class="doc-meta">
                    <span>₱{{ number_format((float) $documentType->processing_fee, 2) }}</span>
                    <span>{{ $documentType->processing_days }} working day{{ $documentType->processing_days == 1 ? '' : 's' }}</span>
                </div>
            </article>
        @empty
            <div class="doc-card" style="text-align:center">
                <h3>No documents available</h3>
                <p>Please check back soon.</p>
            </div>
        @endforelse
    </div>
</section>

<section class="section" id="features">
    <div class="section-title">
        <span class="eyebrow">Why Use the Portal</span>
        <h2>System Features &amp; Benefits</h2>
        <p>Built to make requesting academic documents simple, transparent, and secure.</p>
    </div>
    <div class="features">
        <div class="feature-item">
            <div class="feature-icon" aria-hidden="true"><x-icon name="globe" /></div>
            <div>
                <h3>Request Online During Office Hours</h3>
                <p>No more long queues — submit your document requests online, Monday to Friday from 7:30 AM to 5:00 PM (Philippine Time).</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon" aria-hidden="true"><x-icon name="route" /></div>
            <div>
                <h3>Real-Time Status Tracking</h3>
                <p>Follow every request from submission to release using your reference number and dashboard.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon" aria-hidden="true"><x-icon name="shieldcheck" /></div>
            <div>
                <h3>Secure Payment Verification</h3>
                <p>Upload payment receipts safely. Every payment is reviewed and verified by the registrar's office.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon" aria-hidden="true"><x-icon name="bellring" /></div>
            <div>
                <h3>Instant Notifications</h3>
                <p>Get notified the moment your payment is verified, your document is processed, or it is ready for release.</p>
            </div>
        </div>
    </div>
</section>

<section class="section soft" id="how-it-works">
    <div class="section-title">
        <span class="eyebrow">Simple Process</span>
        <h2>How the System Works</h2>
        <p>Six simple steps to request and receive your academic documents.</p>
    </div>
    <div class="steps">
        <div class="step"><div class="step-num">1</div><h3>Create an Account or Log In</h3><p>Register as a student with your student number and academic details, or log in to an existing account.</p></div>
        <div class="step"><div class="step-num">2</div><h3>Select a Document</h3><p>Choose the academic document you need, such as a Transcript of Records or Certificate.</p></div>
        <div class="step"><div class="step-num">3</div><h3>Submit Request &amp; Payment Receipt</h3><p>Indicate the quantity and purpose, then upload your payment receipt for verification.</p></div>
        <div class="step"><div class="step-num">4</div><h3>Verification &amp; Processing</h3><p>The administrator verifies your payment and processes your document.</p></div>
        <div class="step"><div class="step-num">5</div><h3>Track the Request Status</h3><p>Follow your request's progress in real time through your dashboard.</p></div>
        <div class="step"><div class="step-num">6</div><h3>Claim the Document</h3><p>Claim your document at the designated office once it is released.</p></div>
    </div>
</section>

<section class="section" id="faq">
    <div class="section-title">
        <span class="eyebrow">Help Center</span>
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers about the online document request process.</p>
    </div>
    <div class="faq">
        <details class="faq-item" open>
            <summary>How long does document processing take?</summary>
            <div class="faq-answer">Processing time depends on the document type and is shown on each document card (e.g. 3 working days for a Transcript of Records). The countdown starts after your payment has been verified.</div>
        </details>
        <details class="faq-item">
            <summary>How do I pay for my document request?</summary>
            <div class="faq-answer">After submitting a request, upload your payment receipt through the Payment Receipts page. The administrator will verify your payment before processing begins.</div>
        </details>
        <details class="faq-item">
            <summary>What file formats are accepted for receipts?</summary>
            <div class="faq-answer">Receipts may be uploaded as JPG, PNG, WEBP images or PDF files, with a maximum size of 5&nbsp;MB.</div>
        </details>
        <details class="faq-item">
            <summary>How will I know when my document is ready?</summary>
            <div class="faq-answer">You will receive a notification in your student portal when your document is ready for release. You can also track the status of any request using its reference number.</div>
        </details>
        <details class="faq-item">
            <summary>Where do I claim my document?</summary>
            <div class="faq-answer">Documents are claimed at the designated registrar's office on campus. See the contact section below for office details.</div>
        </details>
        <details class="faq-item">
            <summary>Can I request more than one copy?</summary>
            <div class="faq-answer">Yes. You can specify the number of copies when submitting a request. The total fee is the document's processing fee multiplied by your chosen quantity.</div>
        </details>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="cta-band">
        <img src="{{ asset('images/design/design-pattern-3.jpg') }}" alt="" aria-hidden="true" class="dsg-diamond-accent">
        <div class="cta-band-corner" aria-hidden="true">
            <x-motifs.corner-motif :size="110" />
        </div>
        <div class="cta-band-content">
        <h2>Ready to request your academic documents?</h2>
        <p>Create your student account or log in to get started — it only takes a minute.</p>
        <div class="hero-actions" style="margin-top:6px">
            <a href="{{ route('register') }}" class="btn btn-lg btn-white">Create Student Account</a>
            <a href="{{ route('login') }}" class="btn btn-lg btn-outline">Student Login</a>
        </div>
        </div>
    </div>
</section>
</div><!-- /content wrapper -->

<section class="section soft" id="contact">
    <div class="section-title">
        <span class="eyebrow">Get in Touch</span>
        <h2>Contact Information</h2>
        <p>Questions about your request? Reach out to the registrar's office.</p>
    </div>
    <div class="contact-grid">
        <div class="contact-card"><h3>Office</h3><p>{{ $contact['registrar_office'] }}<br>{{ $contact['university_name'] }}</p></div>
        <div class="contact-card"><h3>Office Hours</h3><p>{{ $contact['office_hours'] }}</p></div>
        <div class="contact-card"><h3>Email</h3><p>{{ $contact['contact_email'] }}</p></div>
        <div class="contact-card"><h3>Phone</h3><p>{{ $contact['contact_number'] }}</p></div>
    </div>
</section>

<footer>
    <div class="dsg-tri-ribbon" aria-hidden="true">
        <img src="{{ asset('images/design/design-pattern-2.jpg') }}" alt="" class="dsg-weave">
        <div class="dsg-tri-band"></div>
    </div>
    <p><strong>{{ $contact['university_name'] }}</strong></p>
    <p style="margin-top:6px">Online Academic Document Request and Processing System</p>
    <p style="margin-top:10px; opacity:.75">&copy; {{ date('Y') }} All rights reserved.</p>
</footer>

<script>
    (function () {
        var toggle = document.getElementById('navToggle');
        var links = document.getElementById('navLinks');
        if (toggle && links) {
            toggle.addEventListener('click', function () {
                var open = links.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    })();
</script>

</body>
</html>
