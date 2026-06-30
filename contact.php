<?php
/* ═══════════════════════════════════════════════════════════════════
   contact.php
   Reads success / error data written by send-contact.php via session.
   Uses the same PRG (Post → Redirect → Get) pattern as log_service.php.
═══════════════════════════════════════════════════════════════════ */
session_start();

$message_sent  = false;
$error_message = '';

if (!empty($_SESSION['contact_success'])) {
    $message_sent = true;
    unset($_SESSION['contact_success']);
}

if (!empty($_SESSION['contact_error'])) {
    $error_message = $_SESSION['contact_error'];
    unset($_SESSION['contact_error']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Ark Canton Enterprises</title>
    <meta name="description" content="Contact Ark Canton Enterprises for IT services, print solutions, hardware sales and rental printers in Chennai.">
    <link rel="icon" href="images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════
           DESIGN TOKENS
        ═══════════════════════════════════ */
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
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 8px 28px rgba(0, 0, 0, 0.10);
            --shadow-teal: 0 12px 40px rgba(0, 179, 169, 0.20);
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
            background: radial-gradient(circle, rgba(10, 128, 124, 0.36) 0%, transparent 65%);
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .g-text {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        /* ── Scroll reveal ── */
        .sr {
            opacity: 0;
            transition: opacity .85s var(--ease), transform .85s var(--ease);
        }

        .sr-up {
            transform: translateY(44px);
        }

        .sr-left {
            transform: translateX(-50px);
        }

        .sr-right {
            transform: translateX(50px);
        }

        .sr-scale {
            transform: scale(.94);
        }

        .sr.visible {
            opacity: 1 !important;
            transform: none !important;
        }

        /* ── Page hero ── */
        .page-hero {
            height: 550px;
            position: relative;
            background: var(--ink);
            padding: 50px 0 80px;
            text-align: center;
            overflow: hidden;
        }

        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px),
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
                opacity: 1
            }

            50% {
                opacity: .3
            }
        }

        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.02em;
            color: #fff;
            margin-bottom: 18px;
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp .8s var(--ease) .38s forwards;
        }

        .page-hero p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .5);
            max-width: 540px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .8s var(--ease) .54s forwards;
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
                transform: scaleY(1)
            }

            50% {
                opacity: 1;
                transform: scaleY(.55)
            }
        }

        /* ── Contact section ── */
        .contact-section {
            padding: 88px 0 100px;
            position: relative;
            z-index: 1;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 64px;
        }

        .info-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            padding: 32px;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            transition: transform .4s var(--ease), box-shadow .4s ease;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .4s var(--ease);
        }

        .info-card:hover::before {
            transform: scaleX(1);
        }

        .info-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-teal);
        }

        .info-card__icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(0, 78, 92, .1), rgba(0, 179, 169, .15));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .info-card__icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--teal-2);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .info-card h3 {
            font-family: var(--font-display);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-1);
            margin-bottom: 16px;
        }

        .contact-line {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
            font-size: .92rem;
            line-height: 1.65;
            color: var(--text-body);
        }

        .contact-line svg {
            width: 16px;
            height: 16px;
            stroke: var(--teal-3);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
            margin-top: 3px;
        }

        .contact-line a {
            color: var(--teal-1);
            text-decoration: none;
            transition: color .2s;
        }

        .contact-line a:hover {
            color: var(--teal-3);
        }

        /* ── Form card ── */
        .form-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            padding: 48px;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            max-width: 860px;
            margin: 0 auto;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 32px;
            right: 32px;
            height: 3px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            border-radius: 0 0 3px 3px;
        }

        .form-card__header {
            margin-bottom: 32px;
        }

        .form-card__header h2 {
            font-family: var(--font-display);
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 800;
            color: var(--ink);
            margin-top: 10px;
            line-height: 1.15;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        @media(max-width:600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }

        .form-field label {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .form-input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .95rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            transition: border-color .25s, box-shadow .25s, transform .2s;
        }

        .form-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .13);
            transform: scale(1.005);
        }

        .form-input::placeholder {
            color: #b0bec8;
        }

        textarea.form-input {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 36px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: .05em;
            cursor: pointer;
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
            box-shadow: 0 12px 30px rgba(0, 96, 112, .3);
        }

        .submit-btn:active {
            transform: scale(.98);
        }

        .submit-btn svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Success / error banners */
        .form-success,
        .form-error {
            padding: 20px 28px;
            border-radius: var(--radius-md);
            margin-bottom: 28px;
            text-align: center;
            font-family: var(--font-display);
            font-weight: 600;
        }

        .form-success {
            background: rgba(0, 179, 169, .08);
            border: 1.5px solid rgba(0, 179, 169, .3);
            color: var(--teal-1);
        }

        .form-error {
            background: rgba(200, 55, 13, .07);
            border: 1.5px solid rgba(200, 55, 13, .25);
            color: var(--ember-1);
        }

        .form-success h3 {
            font-size: 1.1rem;
            margin-bottom: 6px;
        }

        .form-success p,
        .form-error p {
            font-size: .9rem;
            font-weight: 400;
            opacity: .85;
        }

        /* ── Map ── */
        .map-section {
            position: relative;
            z-index: 1;
        }

        .map-wrap {
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            overflow: hidden;
            box-shadow: 0 -8px 40px rgba(0, 0, 0, .07);
        }

        .map-wrap iframe {
            display: block;
        }

        /* ── Quick-message modal ── */
        .qm-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(10, 15, 20, .55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .3s ease, visibility .3s ease;
        }

        .qm-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .qm-card {
            background: var(--surface);
            width: 100%;
            max-width: 500px;
            border-radius: var(--radius-xl);
            box-shadow: 0 24px 80px rgba(0, 0, 0, .18), 0 0 0 1px rgba(0, 179, 169, .1);
            transform: translateY(24px) scale(.97);
            opacity: 0;
            transition: transform .38s var(--ease), opacity .38s ease;
            padding: 38px 38px 36px;
            position: relative;
            max-height: 92vh;
            overflow-y: auto;
        }

        .qm-overlay.open .qm-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .qm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 24px;
            right: 24px;
            height: 3px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            border-radius: 0 0 3px 3px;
        }

        .qm-close {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 18px;
            line-height: 1;
            transition: background .2s, transform .28s, color .2s;
        }

        .qm-close:hover {
            background: var(--surface-3);
            transform: rotate(90deg);
            color: var(--ink);
        }

        .qm-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: 100px;
            padding: 4px 14px;
            font-family: var(--font-display);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-2);
            margin-bottom: 14px;
        }

        .qm-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-3);
        }

        .qm-card h2 {
            font-family: var(--font-display);
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 5px;
            line-height: 1.15;
        }

        .qm-card>p {
            font-size: .88rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .qm-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .qm-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media(max-width:480px) {
            .qm-row {
                grid-template-columns: 1fr;
            }
        }

        .qm-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .qm-field label {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .qm-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .92rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            transition: border-color .25s, box-shadow .25s, transform .2s;
        }

        .qm-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .13);
            transform: scale(1.008);
        }

        .qm-input::placeholder {
            color: #b0bec8;
        }

        textarea.qm-input {
            resize: vertical;
            min-height: 88px;
        }

        .qm-sep {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: .75rem;
        }

        .qm-sep::before,
        .qm-sep::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--surface-3);
        }

        .qm-submit {
            width: 100%;
            padding: 13px 28px;
            margin-top: 2px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .92rem;
            font-weight: 700;
            letter-spacing: .05em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .3s;
        }

        .qm-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .qm-submit:hover::after {
            transform: translateX(100%);
        }

        .qm-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 96, 112, .32);
        }

        .qm-submit:active {
            transform: scale(.98);
        }

        .qm-submit svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Back to top ── */
        .back-to-top {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 1000;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 96, 112, .3);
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
    </style>
</head>

<body>
    <?php require_once("header.php"); ?>

    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <main>

        <!-- PAGE HERO -->
        <section class="page-hero">
            <div class="page-hero__inner container">
                <div class="hero-pill">Reach Out</div>
                <h1 class="g-text">Get In Touch</h1>
                <p>We're here to help and answer any question you might have. We look forward to hearing from you!</p>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue__bar"></div>
                Scroll
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" class="contact-section">
            <div class="container">

                <!-- Info cards -->
                <div class="info-grid">

                    <div class="info-card sr sr-left">
                        <div class="info-card__icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                            </svg>
                        </div>
                        <h3>Corporate Office</h3>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Ark Canton Enterprises Pvt Ltd.,<br>Rayala Towers, Tower 2, Old No. 781, New No. 158,<br>First Floor, Office 2, Chennai – 600 002</span>
                        </div>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.13 12 19.79 19.79 0 0 1 1.06 3.38 2 2 0 0 1 3 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <a href="tel:+919092474751">+91 9092474751</a>
                        </div>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            <a href="mailto:info@arkcanton.com">info@arkcanton.com</a>&nbsp;(General)
                        </div>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            <a href="mailto:sales@arkcanton.com">sales@arkcanton.com</a>&nbsp;(Sales)
                        </div>
                    </div>

                    <div class="info-card sr sr-right" style="transition-delay:.1s">
                        <div class="info-card__icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 21v-13l9-4 9 4v13" />
                                <path d="M13 13h4v8H7v-6h6v-2Z" />
                                <path d="M13 13V9h-2v4Z" />
                            </svg>
                        </div>
                        <h3>Registered Office &amp; Warehouse</h3>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Ark Canton Enterprises Pvt Ltd.,<br>#106/147, Redhills Road, Villivakkam,<br>Chennai – 600 049</span>
                        </div>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.13 12 19.79 19.79 0 0 1 1.06 3.38 2 2 0 0 1 3 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <a href="tel:+919092474751">+91 9092474751</a>
                        </div>
                        <div class="contact-line">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            <a href="mailto:info@arkcanton.com">info@arkcanton.com</a>
                        </div>
                    </div>

                </div><!-- /info-grid -->

                <!-- Contact form -->
                <div class="form-card sr sr-up" style="transition-delay:.08s">
                    <div class="form-card__header">
                        <div class="eyebrow">Send a Message</div>
                        <h2>We'd love to <span class="g-text">hear from you</span></h2>
                    </div>

                    <?php if ($message_sent): ?>
                        <!-- ── SUCCESS STATE ── -->
                        <div class="form-success">
                            <h3>&#10003; Message Sent!</h3>
                            <p>Thank you for reaching out. We've received your message and will get back to you shortly. A confirmation has been sent to your inbox.</p>
                        </div>

                    <?php else: ?>
                        <!-- ── ERROR BANNER (if any) ── -->
                        <?php if (!empty($error_message)): ?>
                            <div class="form-error">
                                <p><?php echo htmlspecialchars($error_message); ?></p>
                            </div>
                        <?php endif; ?>

                        <!-- ── FORM — posts to send-contact.php ── -->
                        <form action="send-contact.php" method="POST">
                            <div class="form-row">
                                <div class="form-field">
                                    <label for="c_name">Full Name *</label>
                                    <input type="text" id="c_name" name="name" class="form-input"
                                        placeholder="John Doe" required>
                                </div>
                                <div class="form-field">
                                    <label for="c_company">Company Name *</label>
                                    <input type="text" id="c_company" name="company" class="form-input"
                                        placeholder="Your Company" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-field">
                                    <label for="c_email">Email Address *</label>
                                    <input type="email" id="c_email" name="email" class="form-input"
                                        placeholder="john@company.com" required>
                                </div>
                                <div class="form-field">
                                    <label for="c_phone">Phone Number *</label>
                                    <input type="tel" id="c_phone" name="phone" class="form-input"
                                        placeholder="+91 98765 43210" required>
                                </div>
                            </div>
                            <div class="form-field">
                                <label for="c_msg">Your Message *</label>
                                <textarea id="c_msg" name="message" class="form-input"
                                    rows="5" placeholder="How can we help you?" required></textarea>
                            </div>
                            <button type="submit" name="submit_contact" class="submit-btn">
                                Send Message
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </button>
                        </form>

                    <?php endif; ?>
                </div>

            </div>
        </section>

        <!-- MAP -->
        <section class="map-section">
            <div class="map-wrap">
                <iframe
                    src="https://maps.google.com/maps?q=Ark%20Canton%20Enterprises%20Pvt%20Ltd.,%20Rayala%20Towers,%20Chennai&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="450" style="border:0;"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>

    </main>

    <!-- QUICK-MESSAGE MODAL -->
    <div id="quoteModal" class="qm-overlay" role="dialog" aria-modal="true" aria-labelledby="qmTitle">
        <div class="qm-card">
            <button class="qm-close" id="qmClose" aria-label="Close">&times;</button>
            <div class="qm-badge">Get a Quote</div>
            <h2 id="qmTitle">Request a Quote</h2>
            <p>Fill out the form and our team will get back to you within 24 hours.</p>
            <form action="submit-quote.php" method="POST" class="qm-form">
                <div class="qm-row">
                    <div class="qm-field">
                        <label for="qm_name">Full Name *</label>
                        <input type="text" id="qm_name" name="name" class="qm-input" placeholder="John Doe" required>
                    </div>
                    <div class="qm-field">
                        <label for="qm_email">Email Address *</label>
                        <input type="email" id="qm_email" name="email" class="qm-input" placeholder="john@company.com" required>
                    </div>
                </div>
                <div class="qm-row">
                    <div class="qm-field">
                        <label for="qm_phone">Phone Number</label>
                        <input type="tel" id="qm_phone" name="phone" class="qm-input" placeholder="+91 98765 43210">
                    </div>
                    <div class="qm-field">
                        <label for="qm_company">Company Name</label>
                        <input type="text" id="qm_company" name="company" class="qm-input" placeholder="Your Company">
                    </div>
                </div>
                <div class="qm-sep">Your Message</div>
                <div class="qm-field">
                    <label for="qm_msg">Tell Us What You Need *</label>
                    <textarea id="qm_msg" name="message" class="qm-input"
                        placeholder="Describe your requirements…" required></textarea>
                </div>
                <button type="submit" class="qm-submit">
                    Send Request
                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

   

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

            /* ── Quick-message modal ── */
            const overlay = document.getElementById('quoteModal');
            const closeBtn = document.getElementById('qmClose');

            const openModal = () => {
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
            };
            const closeModal = () => {
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            };

            document.querySelectorAll('[data-open-modal]').forEach(b => b.addEventListener('click', openModal));
            closeBtn?.addEventListener('click', closeModal);
            overlay?.addEventListener('click', e => {
                if (e.target === overlay) closeModal();
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') closeModal();
            });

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

            /* ── Button ripple ── */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.qm-submit, .submit-btn').forEach(btn => {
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
        });
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ContactPage",
            "@id": "https://www.arkcanton.com/contact.php#webpage",
            "url": "https://www.arkcanton.com/contact.php",
            "name": "Contact Ark Canton Enterprises",
            "description": "Contact Ark Canton Enterprises for IT services, print solutions, hardware sales and rental printers in Chennai.",
            "inLanguage": "en-IN",
            "isPartOf": {
                "@id": "https://www.arkcanton.com/#website"
            },
            "mainEntity": {
                "@type": "LocalBusiness",
                "@id": "https://www.arkcanton.com/#organization",
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+91 9092474751",
                    "contactType": "customer service",
                    "areaServed": "IN",
                    "availableLanguage": ["en"]
                }
            }
        }
    </script>

    <?php require_once('footer.php'); ?>

</body>

</html>