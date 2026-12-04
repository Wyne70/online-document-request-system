<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MSU-TCTO | Online Academic Document Request</title>

    <meta name="description" content="Request and track your academic documents online through the MSU-TCTO Online Academic Document Request and Processing System.">

    <style>
        :root {
            --primary: #c21875;
            --primary-dark: #861052;
            --primary-light: #fce7f3;
            --background: #fff7fb;
            --white: #ffffff;
            --text: #292333;
            --muted: #777383;
            --border: #f0dce8;
            --success: #16a36a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* NAVIGATION */

        .navbar {
            width: 100%;
            background: var(--white);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(70, 10, 45, 0.06);
        }

        .nav-container {
            max-width: 1250px;
            margin: auto;
            padding: 14px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: linear-gradient(
                135deg,
                var(--primary-dark),
                var(--primary)
            );
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 21px;
        }

        .brand-text h3 {
            color: var(--primary-dark);
            font-size: 17px;
            line-height: 1.3;
        }

        .brand-text p {
            color: var(--muted);
            font-size: 11px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #555064;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-login {
            border: 1px solid var(--primary);
            color: var(--primary) !important;
            padding: 10px 17px;
            border-radius: 9px;
        }

        .nav-register {
            background: var(--primary);
            color: white !important;
            padding: 11px 18px;
            border-radius: 9px;
        }

        .nav-register:hover {
            background: var(--primary-dark);
        }

        .menu-toggle {
            display: none;
            border: none;
            background: none;
            font-size: 27px;
            color: var(--primary-dark);
            cursor: pointer;
        }

        /* HERO SECTION */

        .hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    120deg,
                    rgba(90, 5, 53, 0.90),
                    rgba(194, 24, 117, 0.78)
                ),
                url('/images/hero-background.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            color: white;
            padding: 80px 25px;
        }

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 25px;
            backdrop-filter: blur(8px);
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 52px);
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero-description {
            color: rgba(255, 255, 255, 0.85);
            font-size: 16px;
            max-width: 700px;
            margin: auto;
        }

        .hero-buttons {
            margin-top: 32px;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-white {
            background: white;
            color: var(--primary-dark);
        }

        .btn-white:hover {
            background: var(--primary-light);
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 1px solid rgba(255,255,255,0.6);
            color: white;
            background: rgba(255,255,255,0.08);
        }

        .btn-outline:hover {
            background: white;
            color: var(--primary-dark);
        }

        .hero-stats {
            margin-top: 48px;
            display: flex;
            justify-content: center;
            gap: 55px;
            flex-wrap: wrap;
        }

        .stat h2 {
            font-size: 24px;
            color: white;
        }

        .stat p {
            font-size: 12px;
            color: rgba(255,255,255,0.8);
        }

        /* GENERAL SECTIONS */

        .section {
            padding: 85px 25px;
        }

        .section-container {
            max-width: 1150px;
            margin: auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-label {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            color: var(--primary-dark);
            font-size: 31px;
            margin-top: 8px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 8px;
        }

        /* DOCUMENT CARDS */

        .documents-section {
            background: #fff7fb;
        }

        .document-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .document-card {
            background: white;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 17px;
            transition: 0.3s;
        }

        .document-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(134, 16, 82, 0.09);
            border-color: #e9b5d0;
        }

        .document-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .document-card h3 {
            font-size: 16px;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .document-card p {
            color: var(--muted);
            font-size: 13px;
        }

        /* HOW IT WORKS */

        .steps-section {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            padding: 25px;
            text-align: center;
        }

        .step-number {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 21px;
            font-weight: 800;
        }

        .step-card h3 {
            color: var(--primary-dark);
            font-size: 16px;
            margin-bottom: 9px;
        }

        .step-card p {
            font-size: 13px;
            color: var(--muted);
        }

        /* BENEFITS */

        .benefits-section {
            background: #fff7fb;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .benefit-card {
            display: flex;
            gap: 16px;
            padding: 23px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .benefit-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .benefit-card h3 {
            color: var(--primary-dark);
            font-size: 15px;
            margin-bottom: 5px;
        }

        .benefit-card p {
            color: var(--muted);
            font-size: 13px;
        }

        /* FAQ */

        .faq-section {
            background: white;
        }

        .faq-container {
            max-width: 800px;
            margin: auto;
        }

        .faq-item {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 19px 22px;
            border: none;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
            cursor: pointer;
            color: var(--primary-dark);
            font-size: 14px;
            font-weight: 700;
        }

        .faq-question:hover {
            background: var(--primary-light);
        }

        .faq-answer {
            display: none;
            padding: 0 22px 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        /* CALL TO ACTION */

        .cta-section {
            padding: 75px 25px;
            text-align: center;
            color: white;
            background: linear-gradient(
                120deg,
                var(--primary-dark),
                var(--primary)
            );
        }

        .cta-section h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .cta-section p {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* FOOTER */

        .footer {
            background: #26091d;
            color: white;
            padding: 45px 25px 20px;
        }

        .footer-container {
            max-width: 1150px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            gap: 35px;
            flex-wrap: wrap;
        }

        .footer-brand {
            max-width: 350px;
        }

        .footer-brand h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .footer-brand p {
            color: #d7c3d0;
            font-size: 13px;
        }

        .footer-links h4 {
            margin-bottom: 12px;
        }

        .footer-links a {
            display: block;
            color: #d7c3d0;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            max-width: 1150px;
            margin: 35px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
            text-align: center;
            color: #c9b4c2;
            font-size: 12px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 900px) {

            .document-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                gap: 13px;
            }
        }

        @media (max-width: 700px) {

            .nav-container {
                padding: 12px 18px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                padding: 20px;
                background: white;
                flex-direction: column;
                align-items: stretch;
                gap: 18px;
                box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                text-align: center;
            }

            .hero {
                min-height: 540px;
                padding: 65px 20px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-stats {
                gap: 25px;
            }

            .section {
                padding: 65px 20px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .document-grid,
            .steps-grid,
            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .footer-container {
                flex-direction: column;
            }

            .cta-section h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 380px) {

            .brand-text h3 {
                font-size: 14px;
            }

            .brand-text p {
                font-size: 10px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .btn {
                width: 100%;
            }
        }

    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->

    <header class="navbar">

        <div class="nav-container">

            <a href="{{ route('home') }}" class="brand">

                <div class="brand-logo">
                    🎓
                </div>

                <div class="brand-text">
                    <h3>MSU-TCTO</h3>
                    <p>Online Document Request</p>
                </div>

            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Open navigation menu">
                ☰
            </button>

            <nav class="nav-links" id="navLinks">

                <a href="#documents">Documents</a>

                <a href="#how-it-works">How It Works</a>

                <a href="#faq">FAQ</a>

                <a href="#contact">Contact</a>

                <a href="{{ route('login') }}" class="nav-login">
                    Student Login
                </a>

                <a href="{{ route('register') }}" class="nav-register">
                    Create Student Account
                </a>

            </nav>

        </div>

    </header>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="hero-content">

            <span class="hero-badge">
                Academic Document Request Portal
            </span>

            <h1>
                Online Academic Document
                Request & Processing System
            </h1>

            <p class="hero-description">
                Request your Transcript of Records, Certificates,
                and other academic documents online. Submit requests,
                upload payment receipts, and track your documents
                conveniently — Monday to Friday, 7:30 AM to 5:00 PM (Philippine Time).
            </p>

            <div class="hero-buttons">

                <a href="{{ route('login') }}" class="btn btn-white">
                    Student Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-outline">
                    Create Student Account
                </a>

            </div>

            <div class="hero-stats">

                <div class="stat">
                    <h2>3</h2>
                    <p>Document Types</p>
                </div>

                <div class="stat">
                    <h2>Online</h2>
                    <p>Request Submission</p>
                </div>

                <div class="stat">
                    <h2>Secure</h2>
                    <p>Payment Verification</p>
                </div>

            </div>

        </div>

    </section>


    <!-- AVAILABLE DOCUMENTS -->

    <section class="section documents-section" id="documents">

        <div class="section-container">

            <div class="section-heading">

                <span class="section-label">
                    Our Services
                </span>

                <h2>Available Academic Documents</h2>

                <p>
                    Documents currently offered through the online request system.
                </p>

            </div>


            <div class="document-grid">

                <div class="document-card">

                    <div class="document-icon">
                        📄
                    </div>

                    <h3>Certificate of Good Moral Character</h3>

                    <p>
                        Request an official certificate documenting
                        your good moral standing as a student.
                    </p>

                </div>


                <div class="document-card">

                    <div class="document-icon">
                        📄
                    </div>

                    <h3>Certificate of Registration (COR)</h3>

                    <p>
                        Request a copy of your Certificate of Registration
                        for academic and other official purposes.
                    </p>

                </div>


                <div class="document-card">

                    <div class="document-icon">
                        📄
                    </div>

                    <h3>Transcript of Records (TOR)</h3>

                    <p>
                        Request your academic transcript containing
                        your recorded academic information.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- HOW IT WORKS -->

    <section class="section steps-section" id="how-it-works">

        <div class="section-container">

            <div class="section-heading">

                <span class="section-label">
                    Simple Process
                </span>

                <h2>How It Works</h2>

                <p>
                    Follow these simple steps to request your academic documents.
                </p>

            </div>


            <div class="steps-grid">

                <div class="step-card">

                    <div class="step-number">01</div>

                    <h3>Create an Account</h3>

                    <p>
                        Register using your student information
                        to access the online platform.
                    </p>

                </div>


                <div class="step-card">

                    <div class="step-number">02</div>

                    <h3>Submit a Request</h3>

                    <p>
                        Choose the academic document you need
                        and submit your request online.
                    </p>

                </div>


                <div class="step-card">

                    <div class="step-number">03</div>

                    <h3>Upload Payment Receipt</h3>

                    <p>
                        Submit your payment receipt for
                        administrator verification.
                    </p>

                </div>


                <div class="step-card">

                    <div class="step-number">04</div>

                    <h3>Wait for Verification</h3>

                    <p>
                        The administrator reviews your request
                        and verifies the submitted information.
                    </p>

                </div>


                <div class="step-card">

                    <div class="step-number">05</div>

                    <h3>Track Your Request</h3>

                    <p>
                        Monitor the progress and receive
                        notifications about your request.
                    </p>

                </div>


                <div class="step-card">

                    <div class="step-number">06</div>

                    <h3>Claim Your Document</h3>

                    <p>
                        Once processing is complete, claim
                        your physical document at the designated office.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- BENEFITS -->

    <section class="section benefits-section">

        <div class="section-container">

            <div class="section-heading">

                <span class="section-label">
                    Why Use Our System?
                </span>

                <h2>A More Convenient Way to Request Documents</h2>

                <p>
                    Experience a simpler and more organized academic document request process.
                </p>

            </div>


            <div class="benefits-grid">

                <div class="benefit-card">

                    <div class="benefit-icon">⚡</div>

                    <div>
                        <h3>Easy Online Requests</h3>

                        <p>
                            Submit academic document requests
                            through an accessible online platform.
                        </p>
                    </div>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">📱</div>

                    <div>
                        <h3>Convenient Access</h3>

                        <p>
                            Access your account using a computer,
                            tablet, or mobile phone.
                        </p>
                    </div>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">🔎</div>

                    <div>
                        <h3>Request Tracking</h3>

                        <p>
                            Check the status and progress of
                            your submitted document requests.
                        </p>
                    </div>

                </div>


                <div class="benefit-card">

                    <div class="benefit-icon">🔔</div>

                    <div>
                        <h3>Request Notifications</h3>

                        <p>
                            Receive updates regarding request
                            processing and payment verification.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FAQ -->

    <section class="section faq-section" id="faq">

        <div class="section-container">

            <div class="section-heading">

                <span class="section-label">
                    Frequently Asked Questions
                </span>

                <h2>How Can We Help You?</h2>

                <p>
                    Find answers to common questions about the system.
                </p>

            </div>


            <div class="faq-container">

                <div class="faq-item">

                    <button class="faq-question">
                        How can I request an academic document?
                        <span>＋</span>
                    </button>

                    <div class="faq-answer">
                        Create a student account, log in,
                        select the document you need, and
                        submit your request through the system.
                    </div>

                </div>


                <div class="faq-item">

                    <button class="faq-question">
                        Can I track my document request?
                        <span>＋</span>
                    </button>

                    <div class="faq-answer">
                        Yes. You can log in to your student
                        account and check the current status
                        of your submitted requests.
                    </div>

                </div>


                <div class="faq-item">

                    <button class="faq-question">
                        How do I submit my payment receipt?
                        <span>＋</span>
                    </button>

                    <div class="faq-answer">
                        After submitting your document request,
                        use the payment receipt upload feature
                        available in your student dashboard.
                    </div>

                </div>


                <div class="faq-item">

                    <button class="faq-question">
                        Can I receive my physical document online?
                        <span>＋</span>
                    </button>

                    <div class="faq-answer">
                        No. The system supports online request
                        submission and tracking. Physical documents
                        must still be claimed at the designated office.
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta-section">

        <h2>Ready to Request Your Academic Documents?</h2>

        <p>
            Create your student account today and experience
            a more convenient document request process.
        </p>

        <a href="{{ route('register') }}" class="btn btn-white">
            Register Now
        </a>

    </section>


    <!-- FOOTER -->

    <footer class="footer" id="contact">

        <div class="footer-container">

            <div class="footer-brand">

                <h3>MSU-TCTO</h3>

                <p>
                    Online Academic Document Request and Processing System.

                    A web-based platform designed to make academic
                    document requests more convenient and organized.
                </p>

            </div>


            <div class="footer-links">

                <h4>Quick Links</h4>

                <a href="{{ route('home') }}">Home</a>

                <a href="#documents">Available Documents</a>

                <a href="#how-it-works">How It Works</a>

                <a href="#faq">FAQs</a>

            </div>


            <div class="footer-links">

                <h4>Account</h4>

                <a href="{{ route('login') }}">Student Login</a>

                <a href="{{ route('register') }}">Create Account</a>

            </div>

        </div>


        <div class="footer-bottom">

            &copy; {{ date('Y') }} MSU-TCTO Online Academic Document Request and Processing System.

            All rights reserved.

        </div>

    </footer>


    <!-- JAVASCRIPT -->

    <script>

        // Mobile Navigation

        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {

            navLinks.classList.toggle('active');

            menuToggle.textContent =
                navLinks.classList.contains('active') ? '✕' : '☰';

        });


        // Close mobile menu after clicking a link

        document.querySelectorAll('.nav-links a').forEach(function (link) {

            link.addEventListener('click', function () {

                navLinks.classList.remove('active');
                menuToggle.textContent = '☰';

            });

        });


        // FAQ Accordion

        document.querySelectorAll('.faq-question').forEach(function (button) {

            button.addEventListener('click', function () {

                const currentItem = button.parentElement;

                currentItem.classList.toggle('active');

                const icon = button.querySelector('span');

                icon.textContent = currentItem.classList.contains('active')
                    ? '−'
                    : '＋';

            });

        });

    </script>

</body>
</html>