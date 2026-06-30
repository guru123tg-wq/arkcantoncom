<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Ark Canton Enterprises</title>
    <meta name="description" content="Explore Ark Canton's services including Managed Print Services (MPS), Device as a Service (DaaS), AMC, Adoption Services, and Hardware Service to support your business.">
    <link rel="icon" type="image/svg+xml" href="images/favicon.png">
    
   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM TOKENS
           ═══════════════════════════════════════════ */
        :root {
            --teal-1: #004e5c;
            --teal-2: #007a8a;
            --teal-3: #00b3a9;
            --teal-4: #00ddd0;
            --ember-1: #c8370d;
            --ember-2: #e8612a;
            --ink: #0a0f14;
            --ink-soft: #111820;
            --surface: #ffffff;
            --surface-2: #f4f7f9;
            --surface-3: #e8eef3;
            --text-body: #2d3f4e;
            --text-muted: #637585;
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 36px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 8px 32px rgba(0, 0, 0, 0.10);
            --shadow-lg: 0 24px 64px rgba(0, 0, 0, 0.14);
            --shadow-teal: 0 16px 48px rgba(0, 179, 169, 0.22);
            --font-display: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
            --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
            --g-teal: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
            --g-ember: linear-gradient(135deg, var(--ember-1), var(--ember-2));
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
            background: var(--surface);
            overflow-x: hidden;
        }

        /* ── Noise grain ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9998;
            opacity: 0.35;
        }

        /* ── Cursor glow ── */
        #cursorGlow {
            position: fixed;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(10, 128, 124, 0.36) 0%, transparent 65%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9997;
            transform: translate(-50%, -50%);
            will-change: left, top;
            transition: left 0.1s ease, top 0.1s ease;
        }

        /* ── Floating orbs ── */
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
            opacity: 0.07;
            animation: orbFloat linear infinite;
        }

        .orb-1 {
            width: 550px;
            height: 550px;
            background: var(--teal-3);
            top: -120px;
            right: -180px;
            animation-duration: 24s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: var(--ember-2);
            bottom: 8%;
            left: -120px;
            animation-duration: 30s;
            animation-delay: -9s;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            background: var(--teal-4);
            top: 50%;
            left: 38%;
            animation-duration: 20s;
            animation-delay: -15s;
        }

        @keyframes orbFloat {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            33% {
                transform: translateY(-55px) rotate(120deg);
            }

            66% {
                transform: translateY(28px) rotate(240deg);
            }

            100% {
                transform: translateY(0) rotate(360deg);
            }
        }

        .container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── Gradient text ── */
        .g-text {
            background: var(--g-teal);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Eyebrow label ── */
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 12px;
        }

        .eyebrow::before {
            content: '';
            display: block;
            width: 28px;
            height: 2px;
            background: linear-gradient(to right, var(--teal-2), var(--teal-4));
            border-radius: 1px;
        }

        /* ═══════════════════════════════════════════
           PAGE HERO
           ═══════════════════════════════════════════ */
        .page-hero {

            position: relative;
            background: var(--ink);
            padding: 50px 0 80px;
            text-align: center;
            overflow: hidden;

        }

        /* Animated grid lines */
        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 179, 169, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 179, 169, 0.07) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0;
            animation: gridIn 1s ease 0.3s forwards;
        }

        @keyframes gridIn {
            to {
                opacity: 1;
            }
        }

        /* Bottom fade */
        .page-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, var(--surface));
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
            background: rgba(0, 179, 169, 0.12);
            border: 1px solid rgba(0, 179, 169, 0.28);
            border-radius: 100px;
            padding: 6px 18px;
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 22px;


            opacity: 0;
            transform: translateY(10px);
            animation: fadeUp 0.7s var(--ease-spring) 0.2s forwards;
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
                opacity: 0.3
            }
        }

        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -0.02em;
            color: #fff;
            margin-bottom: 18px;
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp 0.8s var(--ease-spring) 0.38s forwards;
        }

        .page-hero p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.5);
            max-width: 540px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp 0.8s var(--ease-spring) 0.54s forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scroll arrow */
        .scroll-cue {
            position: absolute;
            bottom: 90px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            color: rgba(255, 255, 255, 0.3);
            font-family: var(--font-display);
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            z-index: 3;
            opacity: 0;
            animation: fadeUp 0.6s ease 1s forwards;
        }

        .scroll-cue__bar {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, 0.7));
            animation: barPulse 2s ease-in-out infinite;
        }

        @keyframes barPulse {

            0%,
            100% {
                opacity: 0.3;
                transform: scaleY(1)
            }

            50% {
                opacity: 1;
                transform: scaleY(0.55)
            }
        }

        /* ═══════════════════════════════════════════
           SCROLL REVEAL
           ═══════════════════════════════════════════ */
        .sr {
            opacity: 0;
            transition: opacity 0.9s var(--ease-spring), transform 0.9s var(--ease-spring);
        }

        .sr-up {
            transform: translateY(50px);
        }

        .sr-left {
            transform: translateX(-60px);
        }

        .sr-right {
            transform: translateX(60px);
        }

        .sr.visible {
            opacity: 1 !important;
            transform: none !important;
        }

        /* Underline sweep on headings */
        .us {
            position: relative;
            display: inline-block;
        }

        .us::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 0;
            height: 3px;
            width: 0;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            border-radius: 2px;
            transition: width 1s var(--ease-spring);
        }

        .us.visible::after {
            width: 100%;
        }

        /* ═══════════════════════════════════════════
           SERVICE SECTIONS
           ═══════════════════════════════════════════ */
        .svc-section {
            padding: 96px 0;
            position: relative;
        }

        .svc-section--alt {
            background: var(--surface-2);
        }

        .svc-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .svc-grid--rev {
            direction: rtl;
        }

        .svc-grid--rev>* {
            direction: ltr;
        }

        @media (max-width: 860px) {

            .svc-grid,
            .svc-grid--rev {
                grid-template-columns: 1fr;
                direction: ltr;
                gap: 48px;
            }
        }

        /* Image column */
        .svc-img-wrap {
            position: relative;
        }

        /* Decorative tilt frame */
        .svc-img-wrap::before {
            content: '';
            position: absolute;
            inset: -14px;
            border: 2px solid rgba(0, 179, 169, 0.16);
            border-radius: var(--radius-lg);
            transform: rotate(-1.5deg);
            transition: transform 0.5s var(--ease-spring);
        }

        .svc-img-wrap:hover::before {
            transform: rotate(0deg) scale(1.02);
        }

        .svc-img-wrap img {
            display: block;
            width: 100%;
            height: 450px;
            border-radius: var(--radius-md);
            position: relative;
            z-index: 1;
            box-shadow: var(--shadow-lg);
            transition: transform 0.5s var(--ease-spring), box-shadow 0.5s ease;
        }

        .svc-img-wrap:hover img {
            transform: scale(1.02);
            box-shadow: var(--shadow-teal);
        }

        /* Service number badge */
        .svc-num {
            position: absolute;
            top: -18px;
            left: -18px;
            z-index: 2;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 0.8rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 0.04em;
            box-shadow: 0 8px 20px rgba(0, 179, 169, 0.4);
            transition: transform 0.4s var(--ease-spring);
        }

        .svc-img-wrap:hover .svc-num {
            transform: scale(1.12) rotate(-6deg);
        }

        /* Text column */
        .svc-body h2 {
            font-family: var(--font-display);
            font-size: clamp(1.7rem, 3vw, 2.4rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--ink);
            margin-bottom: 16px;
            margin-top: 10px;
        }

        .svc-body p {
            font-size: 1.02rem;
            line-height: 1.78;
            color: var(--text-body);
            margin-bottom: 28px;
        }

        /* CTA Button */
        .svc-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 28px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            text-decoration: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.3s;
            border: none;
            cursor: pointer;
        }

        .svc-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.18), transparent);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
        }

        .svc-btn:hover::after {
            transform: translateX(100%);
        }

        .svc-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 96, 112, 0.3);
        }

        .svc-btn:active {
            transform: scale(0.97);
        }

        .svc-btn svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* Section divider line */
        .svc-section::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--teal-2), var(--teal-4));
            border-radius: 2px;
            margin: 0 auto;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0.3;
        }

        .svc-section:last-of-type::after {
            display: none;
        }

        /* ═══════════════════════════════════════════
           QUOTE MODAL — NEW DESIGN
           ═══════════════════════════════════════════ */
        .qm-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(10, 15, 20, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }

        .qm-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .qm-panel {
            background: var(--surface);
            width: 100%;
            max-width: 580px;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(0, 179, 169, 0.12);
            transform: translateY(36px) scale(0.96);
            opacity: 0;
            transition: transform 0.42s var(--ease-spring), opacity 0.42s ease;
            position: relative;
            max-height: 92vh;
            overflow-y: auto;
        }

        .qm-overlay.open .qm-panel {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        /* Header band */
        .qm-head {
            background: linear-gradient(135deg, var(--teal-1) 0%, var(--ink-soft) 100%);
            padding: 34px 38px 30px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles in header */
        .qm-head::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(0, 221, 208, 0.14) 0%, transparent 68%);
            border-radius: 50%;
        }

        .qm-head::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(0, 122, 138, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .qm-head__tag {
            position: relative;
            z-index: 1;
            font-family: var(--font-display);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qm-head__tag::before {
            content: '';
            width: 18px;
            height: 2px;
            background: var(--teal-4);
            border-radius: 1px;
            flex-shrink: 0;
        }

        .qm-head h2 {
            position: relative;
            z-index: 1;
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 5px;
            line-height: 1.15;
        }

        .qm-head p {
            position: relative;
            z-index: 1;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.48);
        }

        /* Service label that populates the modal header */
        .qm-head__service {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0, 179, 169, 0.15);
            border: 1px solid rgba(0, 179, 169, 0.25);
            border-radius: 100px;
            padding: 4px 12px;
            font-size: 0.75rem;
            color: var(--teal-4);
            font-weight: 600;
            margin-top: 10px;
        }

        /* Close button */
        .qm-close {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 10;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: rgba(255, 255, 255, 0.65);
            font-size: 20px;
            line-height: 1;
            transition: background 0.2s, transform 0.28s, color 0.2s;
        }

        .qm-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
            color: #fff;
        }

        /* Form body */
        .qm-body {
            padding: 32px 38px 38px;
        }

        .qm-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .qm-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 500px) {
            .qm-row {
                grid-template-columns: 1fr;
            }
        }

        .qm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .qm-field label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .qm-input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: 0.95rem;
            color: var(--ink);
            background: var(--surface);
            transition: border-color 0.25s, box-shadow 0.25s, transform 0.2s;
            outline: none;
        }

        .qm-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, 0.14);
            transform: scale(1.008);
        }

        textarea.qm-input {
            resize: vertical;
            min-height: 100px;
        }

        /* Submit */
        .qm-submit {
            width: 100%;
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.3s;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .qm-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.18), transparent);
            transform: translateX(-100%);
            transition: transform 0.55s ease;
        }

        .qm-submit:hover::before {
            transform: translateX(100%);
        }

        .qm-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(0, 96, 112, 0.35);
        }

        .qm-submit:active {
            transform: scale(0.98);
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

        /* Form divider */
        .qm-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .qm-divider::before,
        .qm-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--surface-3);
        }

        /* ═══════════════════════════════════════════
           BACK TO TOP
           ═══════════════════════════════════════════ */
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
            box-shadow: 0 6px 20px rgba(0, 96, 112, 0.3);
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.4s, transform 0.4s, box-shadow 0.3s;
        }

        .back-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, 0.4);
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
        .buttons {
            display: inline-block;
            padding: 4px 28px;
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.3s;
        }
    </style>
</head>

<body>

    <!-- Orbs + cursor -->
    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <?php require_once('header.php'); ?>

    <main>

        <!-- ══════════════════════════════════════
         PAGE HERO
         ══════════════════════════════════════ -->
        <section class="page-hero">
            <div class="page-hero__inner container">
                <div class="hero-pill">What We Do</div>
                <h1 class="g-text">Our Services</h1>
                <p>Solutions tailored to optimize, protect, and elevate your business infrastructure.</p>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue__bar"></div>
                Scroll
            </div>
        </section>

        <!-- ══════════════════════════════════════
         MPS
         ══════════════════════════════════════ -->
        <section id="mps" class="svc-section">
            <div class="container">
                <div class="svc-grid">
                    <div class="svc-img-wrap sr sr-left">
                        <div class="svc-num">01</div>
                        <img src="images/Services-MPS.png" alt="Office with a modern managed printer">
                    </div>
                    <div class="svc-body sr sr-right">
                        <div class="eyebrow">Print Management</div>
                        <h2 class="us">Managed Print Service <span class="g-text">(MPS)</span></h2>
                        <p>Managed Print Service is the end-to-end service for rental printers with a software solution to maintain them centrally. We streamline your printing operations, reduce costs, and handle all maintenance and supplies.</p>
                        <button class="svc-btn"  data-service="Managed Print Service (MPS)">
                            <a class="buttons" href="quote.php">Get a Quote</a>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══════════════════════════════════════
         DaaS
         ══════════════════════════════════════ -->
        <section id="daas" class="svc-section svc-section--alt">
            <div class="container">
                <div class="svc-grid svc-grid--rev">
                    <div class="svc-img-wrap sr sr-right">
                        <div class="svc-num">02</div>
                        <img src="images/Services-DAAS.png" alt="Rental laptops, desktops, and tablets">
                    </div>
                    <div class="svc-body sr sr-left">
                        <div class="eyebrow">Hardware Rental</div>
                        <h2 class="us">Device as a Service <span class="g-text">(DaaS)</span></h2>
                        <p>Device as a Service is the concept of renting products like laptops, desktops, tablets, and scanners under a simple agreement. Get the hardware you need without the upfront cost, including full support and lifecycle management.</p>
                        <button class="svc-btn"  data-service="Device as a Service (DaaS)">
                            <a class="buttons" href="quote.php">Explore Devices</a>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══════════════════════════════════════
         AMC
         ══════════════════════════════════════ -->
        <section id="amc" class="svc-section">
            <div class="container">
                <div class="svc-grid">
                    <div class="svc-img-wrap sr sr-left">
                        <div class="svc-num">03</div>
                        <img src="images/service31.png" alt="Technician performing maintenance on computer hardware">
                    </div>
                    <div class="svc-body sr sr-right">
                        <div class="eyebrow">Maintenance</div>
                        <h2 class="us">Annual Maintenance Contract <span class="g-text">(AMC)</span></h2>
                        <p>An Annual Maintenance Contract is our agreement to maintain your customer's assets with limited services. We provide proactive support to ensure your equipment runs smoothly and reliably, minimizing downtime.</p>
                        <button class="svc-btn"  data-service="Annual Maintenance Contract (AMC)">
                           <a class="buttons" href="quote.php">Learn More</a>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══════════════════════════════════════
         ADOPTION
         ══════════════════════════════════════ -->
        <section id="adoption" class="svc-section svc-section--alt">
            <div class="container">
                <div class="svc-grid svc-grid--rev">
                    <div class="svc-img-wrap sr sr-right">
                        <div class="svc-num">04</div>
                        <img src="images/adoption1.png" alt="Handshake sealing an adoption agreement">
                    </div>
                    <div class="svc-body sr sr-left">
                        <div class="eyebrow">Service Partnership</div>
                        <h2 class="us">Adoption <span class="g-text">Services</span></h2>
                        <p>Adoption is the concept of taking over the end-to-end maintenance, spares, and service for your customers' assets under a comprehensive agreement. We become your dedicated service partner, managing all technical aspects for you.</p>
                        <button class="svc-btn" data-service="Adoption Services">
                            <a class="buttons" href="quote.php">Discuss Adoption</a>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══════════════════════════════════════
         HARDWARE
         ══════════════════════════════════════ -->
        <section id="hardware" class="svc-section">
            <div class="container">
                <div class="svc-grid">
                    <div class="svc-img-wrap sr sr-left">
                        <div class="svc-num">05</div>
                        <img src="images/Services-Service.png" alt="Technician repairing a computer motherboard">
                    </div>
                    <div class="svc-body sr sr-right">
                        <div class="eyebrow">On-Demand Repair</div>
                        <h2 class="us">Hardware <span class="g-text">Service</span></h2>
                        <p>Hardware Service is a one-time service performed as per the customer's requirement. From diagnostics and repairs to upgrades and installations, our expert technicians are ready to solve your hardware challenges.</p>
                        <button class="svc-btn"  data-service="Hardware Service">
                            <a class="buttons" href="quote.php">Request Service</a>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

    </main>

   

    

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ── Cursor glow ── */
            const glow = document.getElementById('cursorGlow');
            if (glow) {
                document.addEventListener('mousemove', e => {
                    glow.style.left = e.clientX + 'px';
                    glow.style.top = e.clientY + 'px';
                });
            }

            /* ── Scroll reveal ── */
            const srEls = document.querySelectorAll('.sr');
            const srObs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    // fire underline sweeps inside
                    entry.target.querySelectorAll('.us').forEach(h => {
                        setTimeout(() => h.classList.add('visible'), 120);
                    });
                    if (entry.target.classList.contains('us')) {
                        setTimeout(() => entry.target.classList.add('visible'), 120);
                    }
                    srObs.unobserve(entry.target);
                });
            }, {
                threshold: 0.13
            });
            srEls.forEach(el => srObs.observe(el));

            /* ── Quote Modal ── */
            const modal = document.getElementById('quoteModal');
            const qmClose = document.getElementById('qmClose');
            const qmServiceLbl = document.getElementById('qmServiceLabel');
            const qmServiceInp = document.getElementById('qmServiceInput');
            const openBtns = document.querySelectorAll('[data-open-modal]');

            const openModal = (serviceName) => {
                // Populate service label in header
                if (serviceName) {
                    qmServiceLbl.innerHTML = `<svg width="10" height="10" viewBox="0 0 10 10" style="fill:var(--teal-4);flex-shrink:0;"><circle cx="5" cy="5" r="5"/></svg>${serviceName}`;
                    qmServiceInp.value = serviceName;
                }
                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
            };
            const closeModal = () => {
                modal.classList.remove('open');
                document.body.style.overflow = '';
            };

            openBtns.forEach(btn => {
                btn.addEventListener('click', () => openModal(btn.dataset.service || ''));
            });
            if (qmClose) qmClose.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', e => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', e => {
                    if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
                });
            }

            /* ── Back to top ── */
            const btt = document.getElementById('backToTop');
            if (btt) {
                window.addEventListener('scroll', () => btt.classList.toggle('show', scrollY > 400));
                btt.addEventListener('click', e => {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            /* ── Ripple on submit button ── */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.qm-submit, .svc-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect();
                    const sz = Math.max(r.width, r.height);
                    const rpl = document.createElement('span');
                    rpl.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX - r.left - sz/2}px;top:${e.clientY - r.top - sz/2}px;background:rgba(255,255,255,0.22);transform:scale(0);pointer-events:none;animation:rpl .7s linear forwards;`;
                    if (getComputedStyle(btn).position === 'static') btn.style.position = 'relative';
                    btn.style.overflow = 'hidden';
                    btn.appendChild(rpl);
                    rpl.addEventListener('animationend', () => rpl.remove());
                });
            });

        });
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "@id": "https://www.arkcanton.com/services.php#webpage",
            "url": "https://www.arkcanton.com/services.php",
            "name": "IT Services – Managed Print, DaaS, AMC and More",
            "description": "Overview of Ark Canton services including Managed Print Service, Device as a Service, Annual Maintenance Contracts and hardware support.",
            "inLanguage": "en-IN",
            "isPartOf": {
                "@id": "https://www.arkcanton.com/#website"
            },
            "mainEntity": {
                "@type": "ItemList",
                "itemListElement": [{
                        "@type": "Service",
                        "name": "Managed Print Service (MPS)",
                        "url": "https://www.arkcanton.com/services.php#mps"
                    },
                    {
                        "@type": "Service",
                        "name": "Device as a Service (DaaS)",
                        "url": "https://www.arkcanton.com/services.php#daas"
                    },
                    {
                        "@type": "Service",
                        "name": "Annual Maintenance Contract (AMC)",
                        "url": "https://www.arkcanton.com/services.php#amc"
                    },
                    {
                        "@type": "Service",
                        "name": "Adoption Services",
                        "url": "https://www.arkcanton.com/services.php#adoption"
                    },
                    {
                        "@type": "Service",
                        "name": "Hardware Service",
                        "url": "https://www.arkcanton.com/services.php#hardware"
                    }
                ]
            }
        }
    </script>

    <?php require_once('footer.php'); ?>

</body>

</html>