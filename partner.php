<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Partners | Ark Canton Enterprises</title>
    <meta name="description" content="Ark Canton Enterprises partners with world-leading technology brands to deliver best-in-class IT solutions, hardware, and services in Chennai.">

    <link rel="icon" type="image/svg+xml" href="images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F0F2F5;
            --surface: #FFFFFF;
            --ink: #08111c;
            --text: #253342;
            --muted: #60748a;
            --border: #dde4ec;
            --teal-2: #006070;
            --teal-3: #00a99e;
            --teal-4: #00d4c8;
            --grad: linear-gradient(90deg, #005f6e, #00b3a9, #00e0c6);
            --grad-135: linear-gradient(135deg, #004e5c 0%, #00a99e 100%);
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
            --radius-pill: 999px;
            --shadow-card: 0 2px 12px rgba(0, 60, 80, .06), 0 1px 3px rgba(0, 60, 80, .04);
            --shadow-hover: 0 20px 48px rgba(0, 100, 120, .16), 0 4px 12px rgba(0, 100, 120, .08);
            --speed: .38s;
            --ez: cubic-bezier(0.22, 1, 0.36, 1);
            --font-display: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: var(--font-display);
        }

        /* Noise overlay */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 9990;
            pointer-events: none;
            opacity: .11;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }

        /* Orbs */
        .orb-stage {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .055;
            animation: orbDrift linear infinite;
        }

        .orb-1 {
            width: 600px;
            height: 600px;
            background: #00b3a9;
            top: -200px;
            right: -200px;
            animation-duration: 30s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: #e8612a;
            bottom: 0;
            left: -120px;
            animation-duration: 38s;
            animation-delay: -14s;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            background: #00ddd0;
            top: 38%;
            left: 40%;
            animation-duration: 24s;
            animation-delay: -18s;
        }

        @keyframes orbDrift {
            0% {
                transform: translateY(0) rotate(0deg)
            }

            33% {
                transform: translateY(-60px) rotate(120deg)
            }

            66% {
                transform: translateY(30px) rotate(240deg)
            }

            100% {
                transform: translateY(0) rotate(360deg)
            }
        }

        /* Cursor glow */
        #cursor-glow {
            position: fixed;
            z-index: 9989;
            pointer-events: none;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 179, 169, .05) 0%, transparent 65%);
            transform: translate(-50%, -50%);
            transition: left .1s ease, top .1s ease;
        }

        /* HERO */
        .page-hero {
            background: var(--ink);
            min-height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            padding-top: 68px;
        }

        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 64px 64px;
            opacity: 0;
            animation: gridIn 1s ease .3s forwards;
        }

        @keyframes gridIn {
            to {
                opacity: 1;
            }
        }

        .page-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, transparent, var(--bg));
            z-index: 2;
        }

        .hero-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 60% 55% at 50% 50%, rgba(0, 179, 169, .12) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 3;
            padding: 50px 24px 100px;
            max-width: 820px;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 179, 169, .15);
            border: 1px solid rgba(0, 179, 169, .3);
            border-radius: var(--radius-pill);
            padding: 6px 20px;
            font-family: var(--font-body);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 24px;
            opacity: 0;
            transform: translateY(12px);
            animation: heroUp .7s var(--ez) .4s forwards;
        }

        .hero-pill::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2.2s ease infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .25
            }
        }

        .hero-inner h1 {
            font-size: clamp(2.6rem, 4vw, 4.6rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.05;
            letter-spacing: -.025em;
            margin-bottom: 18px;
            opacity: 0;
            transform: translateY(30px);
            animation: heroUp .9s var(--ez) .55s forwards;
        }

        .hero-inner h1 span {
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-inner p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .48);
            max-width: 540px;
            margin: 0 auto;
            line-height: 1.75;
            opacity: 0;
            transform: translateY(16px);
            animation: heroUp .8s var(--ez) .7s forwards;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 48px;
            flex-wrap: wrap;
            margin-top: 40px;
            opacity: 0;
            transform: translateY(14px);
            animation: heroUp .8s var(--ez) .88s forwards;
        }

        .hero-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .hero-stat__n {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            color: var(--teal-4);
            line-height: 1;
        }

        .hero-stat__l {
            font-family: var(--font-body);
            font-size: .65rem;
            color: rgba(255, 255, 255, .32);
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        @keyframes heroUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ─────────────────────────────────────────
           SECTION HEADLINE  ← NEW
        ───────────────────────────────────────── */
        .partners-head {
            text-align: center;
            margin-bottom: 52px;
        }

        .ph-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-body);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 14px;
        }

        .ph-eyebrow::before,
        .ph-eyebrow::after {
            content: '';
            width: 28px;
            height: 1.5px;
            background: linear-gradient(90deg, #005f6e, #00e0c6);
            border-radius: 1px;
            flex-shrink: 0;
        }

        .ph-title {
            font-family: var(--font-display);
            font-size: clamp(1.9rem, 3.2vw, 2.8rem);
            font-weight: 800;
            letter-spacing: -.025em;
            line-height: 1.08;
            color: var(--ink);
            margin-bottom: 14px;
        }

        /* Gradient on the key words */
        .ph-title span {
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .ph-sub {
            font-family: var(--font-body);
            font-size: .96rem;
            color: var(--muted);
            line-height: 1.75;
            max-width: 480px;
            margin: 0 auto;
        }

        /* PARTNERS SECTION */
        .partners-section {
            padding: 52px 5% 100px;
            position: relative;
            z-index: 1;
        }

        .partners-inner {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* GRID */
        .partners-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 18px;
        }

        @media(max-width:1280px) {
            .partners-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        @media(max-width:1024px) {
            .partners-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media(max-width:768px) {
            .partners-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width:480px) {
            .partners-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* CARD */
        .partner-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px 16px 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: default;
            position: relative;
            overflow: hidden;
            min-height: 116px;
            box-shadow: var(--shadow-card);
            transition: transform var(--speed) var(--ez), box-shadow var(--speed) var(--ez), border-color .3s;
        }

        .partner-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--grad);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .35s var(--ez);
        }

        .partner-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 179, 169, .06) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .3s;
            border-radius: var(--radius-lg);
        }

        .partner-card:hover {
            transform: translateY(-8px) scale(1.015);
            box-shadow: var(--shadow-hover);
            border-color: rgba(0, 169, 158, .32);
        }

        .partner-card:hover::before {
            transform: scaleX(1);
        }

        .partner-card:hover::after {
            opacity: 1;
        }

        .partner-logo-text {
            font-family: var(--font-display);
            font-size: clamp(.7rem, 1.3vw, 1.05rem);
            font-weight: 800;
            letter-spacing: -.01em;
            text-align: center;
            line-height: 1.25;
            transition: transform .3s var(--ez);
            position: relative;
            z-index: 1;
        }

        .partner-card:hover .partner-logo-text {
            transform: scale(1.07);
        }

        .partner-badge {
            position: absolute;
            top: 11px;
            right: 11px;
            background: rgba(0, 169, 158, .1);
            border: 1px solid rgba(0, 169, 158, .22);
            border-radius: var(--radius-pill);
            padding: 2px 9px;
            font-family: var(--font-body);
            font-size: .54rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--teal-2);
            opacity: 0;
            transform: translateY(-4px) scale(.85);
            transition: opacity .25s, transform .25s var(--ez);
        }

        .partner-card:hover .partner-badge {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .partner-cat-dot {
            position: absolute;
            bottom: 10px;
            left: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: var(--font-body);
            font-size: .5rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
            opacity: 0;
            transition: opacity .25s;
        }

        .partner-cat-dot::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--teal-3);
            flex-shrink: 0;
        }

        .partner-card:hover .partner-cat-dot {
            opacity: 1;
        }

        /* CTA */
        .partner-cta {
            background: var(--ink);
            padding: 88px 5%;
            position: relative;
            overflow: hidden;
            text-align: center;
            z-index: 1;
        }

        .partner-cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: .5;
        }

        .partner-cta-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 50% 60% at 50% 50%, rgba(0, 179, 169, .1) 0%, transparent 70%);
            pointer-events: none;
        }

        .partner-cta-inner {
            position: relative;
            z-index: 2;
            max-width: 640px;
            margin: 0 auto;
        }

        .partner-cta h2 {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 14px;
            letter-spacing: -.02em;
        }

        .partner-cta h2 span {
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .partner-cta p {
            color: rgba(255, 255, 255, .5);
            font-size: .97rem;
            line-height: 1.7;
            margin-bottom: 36px;
        }

        .partner-cta-btns {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn-main {
            padding: 15px 36px;
            background: var(--grad-135);
            border: none;
            border-radius: var(--radius-pill);
            color: white;
            font-family: var(--font-body);
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: transform .2s, box-shadow .3s;
        }

        .cta-btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(0, 96, 112, .38);
        }

        .cta-btn-outline {
            padding: 14px 32px;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, .25);
            border-radius: var(--radius-pill);
            color: rgba(255, 255, 255, .68);
            font-family: var(--font-body);
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: border-color .2s, color .2s;
        }

        .cta-btn-outline:hover {
            border-color: var(--teal-4);
            color: var(--teal-4);
        }

        /* FOOTER */
        footer {
            padding: 72px 5% 28px;
            background: var(--bg);
            border-top: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #006070, #00b3a9, #00e0c6, #00b3a9, #006070);
            background-size: 200% 100%;
            animation: footerBorder 6s linear infinite;
        }

        @keyframes footerBorder {
            to {
                background-position: 200% 50%;
            }
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 44px;
            margin-bottom: 52px;
            position: relative;
            z-index: 1;
        }

        .footer-col h4 {
            margin-bottom: 18px;
            font-size: 1rem;
            background: var(--grad);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .footer-col p,
        .footer-col li {
            font-size: .9rem;
            line-height: 1.85;
            color: var(--text);
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col a {
            color: var(--text);
            text-decoration: none;
            transition: color .3s, padding-left .22s var(--ez);
        }

        .footer-col a:hover {
            color: var(--teal-3);
            padding-left: 4px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            font-size: .86rem;
            color: var(--muted);
        }

        /* FABs */
        .floating-action-buttons {
            position: fixed;
            bottom: 28px;
            left: 28px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .fab {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            color: white;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .22);
            transition: transform .3s var(--ez), box-shadow .3s;
            text-decoration: none;
            position: relative;
        }

        .fab::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: inherit;
            z-index: -1;
            animation: fabPulse 2.8s ease-out infinite;
        }

        @keyframes fabPulse {
            0% {
                transform: scale(1);
                opacity: .5
            }

            70% {
                transform: scale(1.7);
                opacity: 0
            }

            100% {
                transform: scale(1.7);
                opacity: 0
            }
        }

        .fab:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .3);
        }

        .fab svg {
            width: 26px;
            height: 26px;
        }

        .fab.whatsapp {
            background: #25D366;
        }

        .fab.mail {
            background: #EA4335;
        }

        #btt {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 999;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--grad-135);
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 96, 112, .32);
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .4s, transform .4s var(--ez);
        }

        #btt.show {
            opacity: 1;
            transform: translateY(0);
        }

        #btt:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 32px rgba(0, 96, 112, .42);
        }

        #btt svg {
            width: 18px;
            height: 18px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
        }

        /* Scroll reveal */
        .sr {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity .8s var(--ez), transform .8s var(--ez);
        }

        .sr.in {
            opacity: 1 !important;
            transform: none !important;
        }

        /* Responsive */
        @media(max-width:768px) {
            .hero-stats {
                gap: 28px;
            }

            .partners-section {
                padding: 40px 16px 80px;
            }
        }
    </style>
</head>

<body>

    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <?php require_once("header.php") ?>

    <!-- HERO -->
    <section class="page-hero">
        <div class="hero-glow"></div>
        <div class="hero-inner">
            <div class="hero-pill">Technology Ecosystem</div>
            <h1>Our Trusted <span>Partners</span></h1>
            <p>We collaborate with the world's leading technology brands to deliver best-in-class IT solutions, hardware, and managed services across Chennai and beyond.</p>
            <div class="hero-stats">
                <div class="hero-stat"><span class="hero-stat__n">30+</span><span class="hero-stat__l">Global Brands</span></div>
                <div class="hero-stat"><span class="hero-stat__n">7</span><span class="hero-stat__l">Categories</span></div>
                <div class="hero-stat"><span class="hero-stat__n">8+</span><span class="hero-stat__l">Years Alliance</span></div>
            </div>
        </div>
    </section>

    <!-- PARTNERS GRID — all 30 cards, no filter -->
    <section class="partners-section">
        <div class="partners-inner">

            <!-- ── SECTION HEADLINE ── -->
            <div class="partners-head sr">
                <div class="ph-eyebrow">Our Partners</div>
                <h2 class="ph-title">Trusted <span>Brands</span> We Work With</h2>
                <p class="ph-sub">30+ world-leading technology brands  — all under one roof.</p>
            </div>

            <div class="partners-grid sr" id="partners-grid">

                <!-- MPS -->
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#0096D6;font-size:1.7rem;">HP</div>
                    <div class="partner-badge">Authorized</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#CC0000;font-size:1.4rem;">Canon</div>
                    <div class="partner-badge">Authorized</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#0E5EA7;letter-spacing:.06em;">Epson</div>
                    <div class="partner-badge">Service Partner</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#E60012;letter-spacing:.04em;font-size:.9rem;">Kyocera</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#E4002B;letter-spacing:.05em;">Xerox</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>
                <div class="partner-card" data-category="mps">
                    <div class="partner-logo-text" style="color:#E4002B;font-size:.78rem;text-align:center;line-height:1.5;">KONICA<br>MINOLTA</div>
                    <div class="partner-badge">MPS Partner</div>
                    <div class="partner-cat-dot">Managed Print</div>
                </div>

                <!-- DaaS -->
                <div class="partner-card" data-category="daas">
                    <div class="partner-logo-text" style="color:#0096D6;font-size:1.2rem;">Microsoft</div>
                    <div class="partner-badge">DaaS Provider</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>
                <div class="partner-card" data-category="daas">
                    <div class="partner-logo-text" style="color:#007DB8;font-size:1.2rem;line-height:1.3;">DELL<br><span style="font-size:.65em;letter-spacing:.12em;"></span></div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>
                <div class="partner-card" data-category="daas">
                    <div class="partner-logo-text" style="color:#E2231A;font-size:1.15rem;">Lenovo</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>
                <div class="partner-card" data-category="daas">
<div class="partner-logo-text" style="font-size:1.2rem; color:#555;">
  <i class="fa fa-apple" style="color:black; margin-right:6px;"></i>MAC
</div>                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>
                <div class="partner-card" data-category="daas">
                    <div class="partner-logo-text" style="color:#00539B;letter-spacing:.08em;">ASUS</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>
                <div class="partner-card" data-category="daas">
                    <div class="partner-logo-text" style="color:#1428A0;letter-spacing:.06em;font-size:.82rem;">SAMSUNG</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">DaaS</div>
                </div>

                <!-- Hardware -->
                <div class="partner-card" data-category="hardware">
                    <div class="partner-logo-text" style="color:#007DB8;font-size:.92rem;line-height:1.3;">OPTAMA<br><span style="font-size:.65em;letter-spacing:.12em;"></span></div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Hardware</div>
                </div>
                <div class="partner-card" data-category="hardware">
                    <div class="partner-logo-text" style="color:#00B140;font-size:.88rem;">ADOBE</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">Hardware</div>
                </div>
                <div class="partner-card" data-category="hardware">
                    <div class="partner-logo-text" style="color:#83B81A;font-size:1.2rem;">Acer</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">Hardware</div>
                </div>
                <div class="partner-card" data-category="hardware">
                    <div class="partner-logo-text" style="color:#1B1464;font-size:1.2rem;font-weight:800;">Zebra</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Hardware</div>
                </div>

                <!-- Server -->
                <div class="partner-card" data-category="server">
                    <div class="partner-logo-text" style="color:#01A982;font-size:1.3rem;font-weight:800;text-align:center;line-height:1.5;">CAT<br><span style="font-size:.9em;letter-spacing:.06em;"></span></div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Server &amp; Storage</div>
                </div>
                <div class="partner-card" data-category="server">
                    <div class="partner-logo-text" style="color:#607078;font-size:1.0rem;font-weight:800;">Bio Max</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Server &amp; Storage</div>
                </div>

                <!-- Networking -->
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#1BA0D7;letter-spacing:.08em;font-size:1.15rem;">Cisco</div>
                    <div class="partner-badge">Reseller</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#007DC5;letter-spacing:.04em;">D-Link</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#EF6C00;font-size:.9rem;font-weight:800;">Aruba</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#003087;letter-spacing:.06em;font-size:.9rem;">Gopix</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#0077C8;font-size:.9rem;font-weight:800;">Applus</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>
                <div class="partner-card" data-category="networking">
                    <div class="partner-logo-text" style="color:#009639;font-size:1.0rem;font-weight:800;">Sony</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Networking</div>
                </div>

                <!-- Security -->
                <div class="partner-card" data-category="security">
                    <div class="partner-logo-text" style="color:#EE3124;font-size:.98rem;font-weight:800;">Fortinet</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Security</div>
                </div>
                <div class="partner-card" data-category="security">
                    <div class="partner-logo-text" style="color:#0086C8;font-size:.98rem;font-weight:800;">Sophos</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">Security</div>
                </div>
                <div class="partner-card" data-category="security">
                    <div class="partner-logo-text" style="color:#E00000;font-size:.92rem;font-weight:800;">Hikvision</div>
                    <div class="partner-badge">Installer</div>
                    <div class="partner-cat-dot">Security</div>
                </div>
                <div class="partner-card" data-category="security">
                    <div class="partner-logo-text" style="color:#03569A;font-size:.92rem;font-weight:800;">IABRA</div>
                    <div class="partner-badge">Installer</div>
                    <div class="partner-cat-dot">Security</div>
                </div>

                <!-- AV -->
                <div class="partner-card" data-category="av">
                    <div class="partner-logo-text" style="color:#A50034;font-size:1.5rem;font-weight:800;">LG</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">AV Solutions</div>
                </div>
                <div class="partner-card" data-category="av">
                    <div class="partner-logo-text" style="color:#1A5C9C;font-size:.95rem;font-weight:800;">BenQ</div>
                    <div class="partner-badge">Partner</div>
                    <div class="partner-cat-dot">AV Solutions</div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="partner-cta">
        <div class="partner-cta-glow"></div>
        <div class="partner-cta-inner sr">
            <h2>Become Our <span>Technology Partner</span></h2>
            <p>Are you a technology vendor looking to expand your reach in Chennai and Tamil Nadu? Partner with Ark Canton Enterprises and reach our growing base of SMB and enterprise clients.</p>
            <div class="partner-cta-btns">
                <a href="contact.php" class="cta-btn-main">Partner With Us</a>
                <a href="about-us.php" class="cta-btn-outline">Learn About Us</a>
            </div>
        </div>
    </section>

    <?php require_once("footer.php") ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* Cursor glow */
            const cg = document.getElementById('cursor-glow');
            if (cg) document.addEventListener('mousemove', e => {
                cg.style.left = e.clientX + 'px';
                cg.style.top = e.clientY + 'px';
            });

            /* Navbar scroll + back-to-top */
            const mainNav = document.getElementById('main-nav');
            const btt = document.getElementById('btt');
            const onScroll = () => {
                if (mainNav) mainNav.classList.toggle('scrolled', window.scrollY > 10);
                if (btt) btt.classList.toggle('show', window.scrollY > 400);
            };
            window.addEventListener('scroll', onScroll, {
                passive: true
            });
            onScroll();
            if (btt) btt.addEventListener('click', e => {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            /* Scroll reveal */
            const ro = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('in');
                    ro.unobserve(en.target);
                });
            }, {
                threshold: .06
            });
            document.querySelectorAll('.sr').forEach(el => ro.observe(el));

        });
    </script>
</body>

</html>