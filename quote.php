<?php
require_once('header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get a Quote | ARK Canton Enterprises</title>
    <meta name="description" content="Request a personalized quote for IT services, hardware solutions, and printer rentals from ARK Canton Enterprises, Chennai.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal-1: #004e5c;
            --teal-2: #007a8a;
            --teal-3: #00b3a9;
            --teal-4: #00ddd0;
            --ember-1: #c8370d;
            --ember-2: #e8612a;
            --ink: #0a0f14;
            --ink-soft: #111820;
            --ink-mid: #1a2632;
            --surface: #ffffff;
            --surface-2: #f4f7f9;
            --surface-3: #e8eef3;
            --text-body: #2d3f4e;
            --text-muted: #637585;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 22px;
            --radius-xl: 32px;
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, .06);
            --shadow-md: 0 8px 28px rgba(0, 0, 0, .10);
            --shadow-teal: 0 12px 40px rgba(0, 179, 169, .20);
            --font-display: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            color: var(--text-body);
            background: var(--surface-2);
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 9998;
            pointer-events: none;
            opacity: .3;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
        }

        #cursorGlow {
            position: fixed;
            z-index: 9997;
            pointer-events: none;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(10, 128, 124, 0.12) 0%, transparent 65%);
            transform: translate(-50%, -50%);
            transition: left .1s ease, top .1s ease;
        }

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
            filter: blur(90px);
            opacity: .06;
            animation: orbFloat linear infinite;
        }

        .orb-1 {
            width: 460px;
            height: 460px;
            background: var(--teal-3);
            top: -120px;
            right: -140px;
            animation-duration: 24s;
        }

        .orb-2 {
            width: 340px;
            height: 340px;
            background: var(--ember-2);
            bottom: 6%;
            left: -90px;
            animation-duration: 30s;
            animation-delay: -9s;
        }

        .orb-3 {
            width: 240px;
            height: 240px;
            background: var(--teal-4);
            top: 50%;
            left: 42%;
            animation-duration: 20s;
            animation-delay: -14s;
        }

        @keyframes orbFloat {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            33% {
                transform: translateY(-50px) rotate(120deg);
            }

            66% {
                transform: translateY(25px) rotate(240deg);
            }

            100% {
                transform: translateY(0) rotate(360deg);
            }
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .g-text {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scroll-cue {
            position: absolute;
            bottom: 90px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            color: rgba(255, 255, 255, .3);
            font-family: var(--font-display);
            font-size: .65rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            z-index: 3;
            opacity: 0;
            animation: fadeUp .6s ease 1s forwards;
        }

        .scroll-cue__bar {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, .7));
            animation: barPulse 2s ease-in-out infinite;
        }

        @keyframes barPulse {

            0%,
            100% {
                opacity: .3;
                transform: scaleY(1);
            }

            50% {
                opacity: 1;
                transform: scaleY(.55);
            }
        }

        .page-hero {
            height: 500px;
            position: relative;
            background: var(--ink);
            padding: 100px 0 80px;
            text-align: center;
            overflow: hidden;
        }

        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 56px 56px;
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
            height: 80px;
            background: linear-gradient(to bottom, transparent, var(--surface-2));
            z-index: 2;
        }

        .page-hero__inner {
            position: relative;
            z-index: 3;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 179, 169, .12);
            border: 1px solid rgba(0, 179, 169, .28);
            border-radius: 100px;
            padding: 6px 18px;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 22px;
            margin-top: 30px;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeUp .7s var(--ease) .2s forwards;
        }

        .hero-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2s ease infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .3;
            }
        }

        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.4rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.02em;
            color: #fff;
            margin-bottom: 16px;
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp .8s var(--ease) .38s forwards;
        }

        .page-hero p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .5);
            max-width: 520px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .8s var(--ease) .54s forwards;
        }

        .sr {
            opacity: 0;
            transition: opacity .85s var(--ease), transform .85s var(--ease);
        }

        .sr-up {
            transform: translateY(44px);
        }

        .sr-scale {
            transform: scale(.93);
        }

        .sr.visible {
            opacity: 1 !important;
            transform: none !important;
        }

        .quote-section {
            padding: 80px 0 100px;
            position: relative;
            z-index: 1;
        }

        .quote-layout {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 56px;
            align-items: start;
        }

        @media(max-width:1024px) {
            .quote-layout {
                grid-template-columns: 1fr;
            }
        }

        .quote-info {
            position: sticky;
            top: 100px;
        }

        @media(max-width:1024px) {
            .quote-info {
                position: static;
            }
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 12px;
        }

        .eyebrow::before {
            content: '';
            width: 28px;
            height: 2px;
            background: linear-gradient(to right, var(--teal-2), var(--teal-4));
            border-radius: 1px;
        }

        .quote-info h2 {
            font-family: var(--font-display);
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.02em;
            color: var(--ink);
            margin-bottom: 16px;
        }

        .quote-info>p {
            font-size: .97rem;
            line-height: 1.75;
            color: var(--text-muted);
            margin-bottom: 36px;
        }

        .benefit-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 40px;
        }

        .benefit-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            font-size: .92rem;
            color: var(--text-body);
            line-height: 1.5;
        }

        .benefit-icon {
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .benefit-icon svg {
            width: 18px;
            height: 18px;
            stroke: var(--teal-2);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .benefit-list strong {
            display: block;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 2px;
            font-size: .93rem;
        }

        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .trust-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--surface);
            border: 1px solid var(--surface-3);
            border-radius: 100px;
            padding: 7px 16px;
            font-size: .78rem;
            font-weight: 600;
            color: var(--text-body);
            box-shadow: var(--shadow-sm);
        }

        .trust-badge span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal-3);
        }

        .quote-card {
            width: 580px;
            background: var(--surface);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            position: relative;
        }

        .quote-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
        }

        .card-head {
            padding: 32px 36px 24px;
            background: linear-gradient(160deg, rgba(0, 78, 92, .04) 0%, transparent 60%);
            border-bottom: 1px solid var(--surface-3);
        }

        .card-head-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: 100px;
            padding: 4px 13px;
            font-family: var(--font-display);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-2);
            margin-bottom: 10px;
        }

        .card-head-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-3);
            animation: blink 2s ease infinite;
        }

        .card-head h3 {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
        }

        .card-head p {
            font-size: .85rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .card-body {
            padding: 28px 36px 36px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media(max-width:600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-full-width {
            grid-column: 1 / -1;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-field label {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .92rem;
            color: var(--ink);
            background: var(--surface-2);
            outline: none;
            transition: border-color .25s, box-shadow .25s, background .25s, transform .2s;
        }

        .form-input::placeholder {
            color: var(--text-muted);
            opacity: .7;
        }

        .form-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .13);
            background: var(--surface);
            transform: scale(1.006);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 110px;
        }

        .form-sep {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: .75rem;
            margin: 4px 0;
        }

        .form-sep::before,
        .form-sep::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--surface-3);
        }

        .submit-btn {
            width: 100%;
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: .05em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .3s;
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .submit-btn:hover::after {
            transform: translateX(100%);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 96, 112, .32);
        }

        .submit-btn:active {
            transform: scale(.98);
        }

        .submit-btn:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .submit-btn svg {
            width: 17px;
            height: 17px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .form-response-message {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .form-success-message {
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .25);
            color: var(--teal-1);
        }

        .form-error-message {
            background: rgba(200, 55, 13, .08);
            border: 1px solid rgba(200, 55, 13, .22);
            color: var(--ember-1);
        }

        .success-screen {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 40px 20px 20px;
        }

        .success-screen.show {
            display: flex;
        }

        .success-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            box-shadow: var(--shadow-teal);
            animation: popIn .5s var(--ease) forwards;
        }

        @keyframes popIn {
            from {
                transform: scale(0);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .success-icon svg {
            width: 32px;
            height: 32px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-screen h4 {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .success-screen p {
            font-size: .9rem;
            color: var(--text-muted);
            line-height: 1.65;
            max-width: 300px;
        }

        .back-to-top {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 1000;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 96, 112, .3);
            text-decoration: none;
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .4s, transform .4s, box-shadow .3s;
        }

        .back-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, .4);
        }

        .back-to-top svg {
            width: 20px;
            height: 20px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Product Picker ── */
        .product-picker {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .pp-group-label {
            font-family: var(--font-display);
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal-2);
            padding: 6px 4px 2px;
            border-bottom: 1px solid var(--surface-3);
            margin-top: 4px;
        }

        .pp-group-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            padding: 2px 0 4px;
        }

        .pp-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border: 1.5px solid var(--surface-3);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: .82rem;
            font-weight: 500;
            color: var(--text-muted);
            background: var(--surface-2);
            cursor: pointer;
            user-select: none;
            transition: border-color .22s, background .22s, color .22s, box-shadow .22s, transform .18s;
            position: relative;
            white-space: nowrap;
        }

        .pp-pill:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            background: rgba(0, 179, 169, .05);
            transform: translateY(-1px);
        }

        .pp-pill__check {
            width: 0;
            height: 16px;
            overflow: hidden;
            transition: width .2s var(--ease);
            display: flex;
            align-items: center;
        }

        .pp-pill__check svg {
            width: 14px;
            height: 14px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .pp-pill.selected {
            border-color: var(--teal-2);
            background: linear-gradient(135deg, var(--teal-1), var(--teal-2));
            color: #fff;
            box-shadow: 0 4px 14px rgba(0, 122, 138, .28);
            transform: translateY(-1px);
        }

        .pp-pill.selected .pp-pill__check {
            width: 18px;
        }

        .pp-selection-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            background: rgba(0, 179, 169, .08);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: var(--radius-sm);
            margin-top: 4px;
        }

        .pp-selection-bar.show {
            display: flex;
        }

        .pp-selection-text {
            font-size: .8rem;
            font-weight: 600;
            color: var(--teal-1);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .pp-selection-text::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal-3);
            animation: blink 2s ease infinite;
        }

        .pp-clear-btn {
            font-size: .74rem;
            font-weight: 700;
            color: var(--text-muted);
            background: none;
            border: none;
            cursor: pointer;
            letter-spacing: .04em;
            transition: color .2s;
            font-family: var(--font-body);
        }

        .pp-clear-btn:hover {
            color: var(--ember-1);
        }

        @keyframes ppShake {
            0% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-5px);
            }

            40% {
                transform: translateX(5px);
            }

            60% {
                transform: translateX(-3px);
            }

            80% {
                transform: translateX(3px);
            }

            100% {
                transform: translateX(0);
            }
        }

        .product-picker.shake {
            animation: ppShake .4s ease;
        }

        .pp-validation {
            display: none;
            font-size: .78rem;
            color: var(--ember-1);
            font-weight: 600;
            padding: 2px 2px 0;
        }

        .pp-validation.show {
            display: block;
        }
    </style>
</head>

<body>

    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <main>

        <section class="page-hero">
            <div class="page-hero__inner container">
                <div class="hero-pill">Quick &amp; Easy</div>
                <h1 class="g-text">Get a Custom Quote</h1>
                <p>Tell us what you need — our team will respond within 24 hours with a tailored solution.</p>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue__bar"></div>
                Scroll
            </div>
        </section>

        <section class="quote-section">
            <div class="container">
                <div class="quote-layout">

                    <div class="quote-info sr sr-up">
                        <div class="eyebrow">Why Choose Us</div>
                        <h2 class="g-text">Let's Build the Right<br>Solution Together</h2>
                        <p>Whether you need printer rentals, managed IT services, hardware procurement, or AV solutions — we tailor every quote to your exact requirements.</p>

                        <ul class="benefit-list">
                            <li>
                                <div class="benefit-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg>
                                </div>
                                <div>
                                    <strong>Guaranteed Response in 24 hrs</strong>
                                    Our team reviews every request same business day.
                                </div>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                </div>
                                <div>
                                    <strong>No Obligation, Zero Commitment</strong>
                                    A quote is just information — no pressure, no lock-in.
                                </div>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <svg viewBox="0 0 24 24">
                                        <line x1="12" y1="1" x2="12" y2="23" />
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                    </svg>
                                </div>
                                <div>
                                    <strong>Competitive &amp; Transparent Pricing</strong>
                                    We break down every line item — no hidden charges.
                                </div>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div>
                                    <strong>Dedicated Account Manager</strong>
                                    One point of contact from quote to delivery.
                                </div>
                            </li>
                        </ul>

                        <div class="trust-row">
                            <div class="trust-badge"><span></span> Response in 24 hrs</div>
                            <div class="trust-badge"><span></span> Premium Products</div>
                            <div class="trust-badge"><span></span>8+ Years Experience</div>
                            <div class="trust-badge"><span></span> Pan-India Delivery</div>
                        </div>
                    </div>

                    <div class="quote-card sr sr-scale" style="transition-delay:.1s">

                        <div class="card-head">
                            <div class="card-head-pill">Request a Quote</div>
                            <h3>Your Details</h3>
                            <p>All fields marked * are required.</p>
                        </div>

                        <div class="card-body">

                            <div id="form-messages"></div>

                            <div class="success-screen" id="successScreen">
                                <div class="success-icon">
                                    <svg viewBox="0 0 24 24">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                                <h4>Request Sent!</h4>
                                <p>Thank you — we'll get back to you within 24 hours with a personalised quote.</p>
                            </div>

                            <form id="quote-form">
                                <div class="form-grid">

                                    <div class="form-field">
                                        <label for="companyName">Company Name *</label>
                                        <input type="text" id="companyName" name="companyName" class="form-input" placeholder="Acme Pvt. Ltd." required>
                                    </div>

                                    <div class="form-field">
                                        <label for="contactPerson">Your Name *</label>
                                        <input type="text" id="contactPerson" name="contactPerson" class="form-input" placeholder="Ravi Kumar" required>
                                    </div>

                                    <div class="form-field">
                                        <label for="mobileNumber">Mobile Number *</label>
                                        <input type="tel" id="mobileNumber" name="mobileNumber" class="form-input" placeholder="+91 98765 43210" required>
                                    </div>

                                    <div class="form-field">
                                        <label for="emailId">Email Address *</label>
                                        <input type="email" id="emailId" name="emailId" class="form-input" placeholder="ravi@company.com" required>
                                    </div>

                                    <div class="form-field">
                                        <label for="jobTitle">Job Title</label>
                                        <input type="text" id="jobTitle" name="jobTitle" class="form-input" placeholder="IT Manager (optional)">
                                    </div>

                                    <div class="form-field">
                                        <label for="city">City *</label>
                                        <input type="text" id="city" name="city" class="form-input" placeholder="Chennai" required>
                                    </div>

                                    <div class="form-field form-full-width">
                                        <label for="state">State *</label>
                                        <input type="text" id="state" name="state" class="form-input" placeholder="Tamil Nadu" required>
                                    </div>

                                    <div class="form-sep form-full-width">What do you need?</div>

                                    <div class="form-field form-full-width" id="picker-field">
                                        <label>Service / Product *</label>
                                        <input type="hidden" id="serviceRequired" name="serviceRequired">

                                        <div class="product-picker" id="productPicker">

                                            <div class="pp-group-label">Services</div>
                                            <div class="pp-group-pills">
                                                <button type="button" class="pp-pill" data-value="Managed Print Service">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Managed Print Service
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Device As a Service">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Device As a Service
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Annual Maintenance Contract">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Annual Maintenance Contract
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Adoption">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Adoption
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Hardware Service">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Hardware Service
                                                </button>
                                            </div>

                                            <div class="pp-group-label">Products</div>
                                            <div class="pp-group-pills">
                                                <button type="button" class="pp-pill" data-value="Laptop & Desktop">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Laptop &amp; Desktop
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Hardware Sales">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Hardware Sales
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Server">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Server
                                                </button>
                                            </div>

                                            <div class="pp-group-label">Solutions</div>
                                            <div class="pp-group-pills">
                                                <button type="button" class="pp-pill" data-value="Video Conferencing">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Video Conferencing
                                                </button>
                                                <button type="button" class="pp-pill" data-value="AV Solutions">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    AV Solutions
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Surveillance Camera">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Surveillance Camera
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Passive & Active">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Passive &amp; Active
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Network Security">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Network Security
                                                </button>
                                                <button type="button" class="pp-pill" data-value="Software Installation">
                                                    <span class="pp-pill__check"><svg viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg></span>
                                                    Software Installation
                                                </button>

                                                
                                            </div>

                                            <div class="pp-selection-bar" id="ppSelectionBar">
                                                <span class="pp-selection-text" id="ppSelectionText">0 selected</span>
                                                <button type="button" class="pp-clear-btn" id="ppClearBtn">Clear all</button>
                                            </div>

                                            <div class="pp-validation" id="ppValidation">Please select at least one service or product.</div>

                                        </div>
                                    </div>

                                    <button type="button" class="submit-btn form-full-width" id="submitBtn">
                                        Send My Request
                                        <svg viewBox="0 0 24 24">
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                            <polyline points="12 5 19 12 12 19" />
                                        </svg>
                                    </button>

                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

   

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ── Cursor glow ── */
            const glow = document.getElementById('cursorGlow');
            if (glow) document.addEventListener('mousemove', e => {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            });

            /* ── Scroll reveal ── */
            const obs = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('visible');
                    obs.unobserve(en.target);
                });
            }, {
                threshold: 0.1
            });
            document.querySelectorAll('.sr').forEach(el => obs.observe(el));

            /* ── Back to top ── */
            const btt = document.getElementById('backToTop');
            window.addEventListener('scroll', () => btt?.classList.toggle('show', scrollY > 400));
            btt?.addEventListener('click', e => {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            /* ── Submit ripple ── */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.submit-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect();
                    const sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,.22);transform:scale(0);pointer-events:none;animation:rpl .7s linear forwards;`;
                    btn.style.position = 'relative';
                    btn.appendChild(s);
                    s.addEventListener('animationend', () => s.remove());
                });
            });

            /* ── Product Picker ── */
            const pills = document.querySelectorAll('.pp-pill');
            const hiddenInput = document.getElementById('serviceRequired');
            const selBar = document.getElementById('ppSelectionBar');
            const selText = document.getElementById('ppSelectionText');
            const clearBtn = document.getElementById('ppClearBtn');
            const picker = document.getElementById('productPicker');
            const ppValidation = document.getElementById('ppValidation');
            const selected = new Set();

            function syncHidden() {
                hiddenInput.value = [...selected].join(', ');
            }

            function updateBar() {
                const n = selected.size;
                if (n === 0) {
                    selBar.classList.remove('show');
                    selText.textContent = '';
                } else {
                    selBar.classList.add('show');
                    selText.textContent = `${n} selected: ${[...selected].join(' · ')}`;
                }
                syncHidden();
            }

            pills.forEach(pill => {
                pill.addEventListener('click', () => {
                    const val = pill.dataset.value;
                    if (selected.has(val)) {
                        selected.delete(val);
                        pill.classList.remove('selected');
                    } else {
                        selected.add(val);
                        pill.classList.add('selected');
                    }
                    updateBar();
                    if (selected.size > 0) {
                        ppValidation.classList.remove('show');
                        picker.classList.remove('shake');
                    }
                });
            });

            clearBtn.addEventListener('click', () => {
                selected.clear();
                pills.forEach(p => p.classList.remove('selected'));
                updateBar();
            });

            /* ════════════════════════════════════════
               SEND MY REQUEST
            ════════════════════════════════════════ */
            const submitBtn = document.getElementById('submitBtn');
            const messages = document.getElementById('form-messages');
            const form = document.getElementById('quote-form');
            const success = document.getElementById('successScreen');

            function showError(msg) {
                messages.innerHTML = '';
                const el = document.createElement('div');
                el.className = 'form-response-message form-error-message';
                el.textContent = msg;
                messages.appendChild(el);
                messages.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

            submitBtn.addEventListener('click', function() {

                messages.innerHTML = '';

                /* ── Client validation ── */
                const companyName = document.getElementById('companyName').value.trim();
                const contactPerson = document.getElementById('contactPerson').value.trim();
                const mobileNumber = document.getElementById('mobileNumber').value.trim();
                const emailId = document.getElementById('emailId').value.trim();
                const city = document.getElementById('city').value.trim();
                const state = document.getElementById('state').value.trim();

                const missing = [];
                if (!companyName) missing.push('Company Name');
                if (!contactPerson) missing.push('Your Name');
                if (!mobileNumber) missing.push('Mobile Number');
                if (!emailId) missing.push('Email Address');
                if (!city) missing.push('City');
                if (!state) missing.push('State');

                if (missing.length > 0) {
                    showError('Please fill in: ' + missing.join(', ') + '.');
                    return;
                }

                if (selected.size === 0) {
                    ppValidation.classList.add('show');
                    picker.classList.remove('shake');
                    void picker.offsetWidth;
                    picker.classList.add('shake');
                    picker.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return;
                }

                /* ── Loading state ── */
                const origHTML = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = `Sending&hellip; <svg viewBox="0 0 24 24" style="width:17px;height:17px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;animation:spin .8s linear infinite;"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.18-4.5"/></svg>`;

                if (!document.getElementById('_spin_kf')) {
                    const kf = document.createElement('style');
                    kf.id = '_spin_kf';
                    kf.textContent = '@keyframes spin{to{transform:rotate(360deg)}}';
                    document.head.appendChild(kf);
                }

                /* ── POST via fetch ── */
                fetch('send_quote_email.php', {
                        method: 'POST',
                        body: new FormData(form)
                    })
                    .then(response => {
                        /* If the server returned non-200 or non-JSON (e.g. PHP error / 404),
                           grab the raw text so we can show a useful message */
                        const contentType = response.headers.get('content-type') || '';
                        if (!contentType.includes('application/json')) {
                            return response.text().then(text => {
                                throw new Error(
                                    response.status === 404 ?
                                    'send_quote_email.php not found. Please upload the file to the same folder.' :
                                    'Server returned an unexpected response (HTTP ' + response.status + '). Check that PHP is enabled on your server.'
                                );
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            form.style.display = 'none';
                            success.classList.add('show');
                        } else {
                            showError(data.message || 'Something went wrong. Please try again.');
                        }
                    })
                    .catch(err => {
                        /* Show the real reason instead of a generic network message */
                        showError(err.message || 'Unable to reach the server. Please ensure the site is running on a PHP-enabled web server, not opened as a local file.');
                    })
                    .finally(() => {
                        submitBtn.innerHTML = origHTML;
                        submitBtn.disabled = false;
                    });
            });

        });
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "@id": "https://www.arkcanton.com/quote.php#webpage",
            "url": "https://www.arkcanton.com/quote.php",
            "name": "Request a Quote – Ark Canton Enterprises",
            "description": "Request pricing for IT services, hardware, and rental printers from Ark Canton Enterprises.",
            "inLanguage": "en-IN",
            "isPartOf": {
                "@id": "https://www.arkcanton.com/#website"
            },
            "mainEntity": {
                "@type": "Service",
                "name": "IT Solutions and Rental Printer Quotation",
                "provider": {
                    "@id": "https://www.arkcanton.com/#organization"
                }
            }
        }
    </script>

    <?php require_once('footer.php'); ?>
</body>

</html>