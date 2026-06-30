<?php
require_once('header.php');
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
<style>
    /* ═══════════════════════════════════════════════════════════
   DESIGN SYSTEM — ARK CANTON "ABOUT" PAGE
   Aesthetic Direction: Premium Dark-Teal Editorial
   Distinctive Feature: Glassmorphic cards + magnetic hover
   ═══════════════════════════════════════════════════════════ */

    :root {
        --ink: #0a0f14;
        --ink-soft: #111820;
        --ink-mid: #1a2632;
        --surface: #ffffff;
        --surface-2: #f4f7f9;
        --surface-3: #e8eef3;
        --teal-1: #004e5c;
        --teal-2: #007a8a;
        --teal-3: #00b3a9;
        --teal-4: #00ddd0;
        --teal-5: #aff5f0;
        --ember-1: #c8370d;
        --ember-2: #e8612a;
        --ember-3: #f5a06a;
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
        --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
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

    /* ── Utility ── */
    .container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .g-teal {
        background: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .g-ember {
        background: linear-gradient(135deg, var(--ember-1), var(--ember-2), var(--ember-3));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ═══════════════════════════════════════════════════════════
   NOISE GRAIN OVERLAY
   ═══════════════════════════════════════════════════════════ */
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
        pointer-events: none;
        z-index: 9998;
        opacity: 0.4;
    }

    /* ═══════════════════════════════════════════════════════════
   CURSOR GLOW
   ═══════════════════════════════════════════════════════════ */
    #cursorGlow {
        position: fixed;
        width: 440px;
        height: 440px;
            background: radial-gradient(circle, rgba(10, 128, 124, 0.36) 0%, transparent 65%);
        border-radius: 50%;
        pointer-events: none;
        z-index: 9997;
        transform: translate(-50%, -50%);
        will-change: left, top;
        transition: left 0.1s ease, top 0.1s ease;
    }

    /* ═══════════════════════════════════════════════════════════
   FLOATING ORBS
   ═══════════════════════════════════════════════════════════ */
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
        width: 600px;
        height: 600px;
        background: var(--teal-3);
        top: -150px;
        right: -200px;
        animation-duration: 26s;
    }

    .orb-2 {
        width: 450px;
        height: 450px;
        background: var(--ember-2);
        bottom: 5%;
        left: -150px;
        animation-duration: 32s;
        animation-delay: -10s;
    }

    .orb-3 {
        width: 350px;
        height: 350px;
        background: var(--teal-4);
        top: 45%;
        left: 35%;
        animation-duration: 21s;
        animation-delay: -16s;
    }

    @keyframes orbFloat {
        0% {
            transform: translateY(0) rotate(0deg);
        }

        33% {
            transform: translateY(-60px) rotate(120deg);
        }

        66% {
            transform: translateY(30px) rotate(240deg);
        }

        100% {
            transform: translateY(0) rotate(360deg);
        }
    }

    /* ═══════════════════════════════════════════════════════════
   HERO — CINEMATIC BANNER
   ═══════════════════════════════════════════════════════════ */
    .about-hero {
        
        position: relative;
        height: 60vh;
        min-height: 460px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ink);

    }

    .about-hero__bg {
        background-image: url('ACE-Logo.png');
  position: absolute; inset: 0;
    background-size: cover; background-position: center;
    transform: scale(1.08);
    animation: heroBgReveal 1.4s var(--ease-out) forwards; 
}
@keyframes heroBgReveal {
    to { transform: scale(1); }

    }

    /* Dark cinematic gradient */
    .about-hero__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(160deg,
                rgba(0, 14, 20, 0.82) 0%,
                rgba(0, 78, 92, 0.55) 50%,
                rgba(10, 15, 20, 0.75) 100%);
    }

    /* Grid lines decoration */
    .about-hero__grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(0, 179, 169, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 179, 169, 0.06) 1px, transparent 1px);
        background-size: 60px 60px;
        opacity: 0;
        animation: gridFadeIn 1s ease 0.5s forwards;
    }

    @keyframes gridFadeIn {
        to {
            opacity: 1;
        }
    }

    .about-hero__content {

        position: relative;
        z-index: 5;
        text-align: center;
        padding: 0 24px;
    }

    /* Tag pill above headline */
    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(0, 179, 169, 0.15);
        border: 1px solid rgba(0, 179, 169, 0.3);
        border-radius: 100px;
        padding: 6px 18px;
        font-family: var(--font-display);
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--teal-4);
        margin-bottom: 24px;
        margin-top: 50px;
        opacity: 0;
        transform: translateY(12px);
        animation: slideUp 0.7s var(--ease-spring) 0.3s forwards;
    }

    .hero-tag::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--teal-4);
        animation: pulse 2s ease infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
            transform: scale(1)
        }

        50% {
            opacity: 0.4;
            transform: scale(0.7)
        }
    }

    .about-hero__title {
        font-family: var(--font-display);
        font-size: clamp(2.0rem, 5vw, 4.5rem);
        font-weight: 800;
        line-height: 1.05;
        color: #fff;
        /* margin-top: 50px; */
        /* margin-bottom: 20px; */
        letter-spacing: -0.02em;
    }

    .about-hero__title .line {
        display: block;
        opacity: 0;
        transform: translateY(32px);
        animation: slideUp 0.8s var(--ease-spring) forwards;
    }

    .about-hero__title .line:nth-child(1) {
        animation-delay: 0.45s;
    }

    .about-hero__title .line:nth-child(2) {
        animation-delay: 0.6s;
    }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .about-hero__sub {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.65);
        letter-spacing: 0.02em;
        font-weight: 300;
        opacity: 0;
        transform: translateY(16px);
        animation: slideUp 0.8s var(--ease-spring) 0.75s forwards;
    }

    /* Scroll indicator */
    .scroll-hint {
        position: absolute;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.7rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-family: var(--font-display);
        opacity: 0;
        animation: slideUp 0.6s ease 1.2s forwards;
        z-index: 5;
    }

    .scroll-hint__line {
        width: 1px;
        height: 40px;
        background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, 0.6));
        animation: scrollPulse 2s ease-in-out infinite;
    }

    @keyframes scrollPulse {

        0%,
        100% {
            opacity: 0.3;
            transform: scaleY(1)
        }

        50% {
            opacity: 1;
            transform: scaleY(0.6)
        }
    }

    /* ═══════════════════════════════════════════════════════════
   SCROLL REVEAL SYSTEM
   ═══════════════════════════════════════════════════════════ */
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

    .sr-scale {
        transform: scale(0.90);
    }

    .sr-fade {
        transform: none;
    }

    .sr.visible {
        opacity: 1;
        transform: none !important;
    }

    /* ═══════════════════════════════════════════════════════════
   SECTION WRAPPER
   ═══════════════════════════════════════════════════════════ */
    .section {
        padding: 100px 0;
        position: relative;
    }

    .section--alt {
        background: var(--surface-2);
    }

    .section--dark {
        background: var(--ink);
        color: #fff;
    }

    /* Section eyebrow label */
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
        margin-bottom: 14px;
    }

    .eyebrow::before {
        content: '';
        display: block;
        width: 28px;
        height: 2px;
        /* background: linear-gradient(to right, var(--teal-2), var(--teal-4)); */
        border-radius: 1px;
    }

    /* Section heading */
    .section-title {
        font-family: var(--font-display);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 16px;
    }

    .section--dark .section-title {
        color: #fff;
    }

    /* Animated underline on headings */
    .underline-sweep {
        position: relative;
        display: inline-block;
    }

    .underline-sweep::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        height: 3px;
        width: 0;
        background: linear-gradient(90deg, var(--teal-2), var(--teal-4));
        border-radius: 2px;
        transition: width 1s var(--ease-spring);
    }

    .underline-sweep.visible::after {
        width: 100%;
    }

    /* ═══════════════════════════════════════════════════════════
   INTRO SECTION — TWO-COLUMN
   ═══════════════════════════════════════════════════════════ */
    .intro-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    @media (max-width: 860px) {
        .intro-grid {
            grid-template-columns: 1fr;
            gap: 48px;
        }
    }

    .intro-image-wrap {
        position: relative;
    }

    .intro-image-wrap::before {
        content: '';
        position: absolute;
        inset: -16px;
        border: 2px solid rgba(0, 179, 169, 0.18);
        border-radius: var(--radius-lg);
        transform: rotate(-2deg);
        transition: transform 0.5s var(--ease-spring);
    }

    .intro-image-wrap:hover::before {
        transform: rotate(0deg) scale(1.02);
    }

    .intro-image-wrap img {
        display: block;
        width: 100%;
        border-radius: var(--radius-md);
        position: relative;
        z-index: 1;
        box-shadow: var(--shadow-lg);
    }

    /* Floating badge on image */
    .image-badge {
        position: absolute;
        bottom: -20px;
        right: -20px;
        z-index: 2;
        background: var(--ink);
        border: 1px solid rgba(0, 179, 169, 0.3);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        text-align: center;
        backdrop-filter: blur(12px);
        box-shadow: var(--shadow-teal);
        min-width: 130px;
    }

    .image-badge__number {
        font-family: var(--font-display);
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--teal-3), var(--teal-4));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
    }

    .image-badge__label {
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.5);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-top: 4px;
        display: block;
    }

    .intro-text p {
        font-size: 1.05rem;
        line-height: 1.75;
        color: var(--text-body);
        margin-bottom: 18px;
    }

    .intro-text p:last-child {
        margin-bottom: 0;
    }

    /* ═══════════════════════════════════════════════════════════
   COMMITMENT SECTION — REVERSED GRID
   ═══════════════════════════════════════════════════════════ */
    .commitment-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    @media (max-width: 860px) {
        .commitment-grid {
            grid-template-columns: 1fr;
            gap: 48px;
        }
    }

    .commitment-text p {
        font-size: 1.05rem;
        line-height: 1.75;
        color: var(--text-body);
        margin-bottom: 18px;
    }

    .video-frame {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .video-frame video {
        display: block;
        width: 100%;
        transition: transform 0.6s var(--ease-spring);
    }

    .video-frame:hover video {
        transform: scale(1.03);
    }

    /* Teal corner accent */
    .video-frame::after {
        content: '';
        position: absolute;
        top: 12px;
        right: 12px;
        width: 48px;
        height: 48px;
        border-top: 3px solid var(--teal-3);
        border-right: 3px solid var(--teal-3);
        border-radius: 0 var(--radius-sm) 0 0;
        opacity: 0.6;
    }

    /* ═══════════════════════════════════════════════════════════
   SERVICES — HORIZONTAL SCROLL
   ═══════════════════════════════════════════════════════════ */
    .services-section {
        position: relative;
        height: 300vh;
        background: var(--ink);
    }

    .services-pin {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .services-header {
        position: relative;
        z-index: 2;
        padding: 0 0 40px 0;
        text-align: center;
    }

    .services-header .eyebrow {
        color: var(--teal-3);
        justify-content: center;
    }

    .services-header .section-title {
        color: #fff;
    }

    .services-header p {
        color: rgba(255, 255, 255, 0.5);
        font-size: 1rem;
        margin-top: 8px;
    }

    .h-scroll-track {
        display: flex;
        flex-wrap: nowrap;
        width: max-content;
        padding: 0 80px;
        gap: 28px;
    }

    /* Service card — glassmorphic dark */
    .s-card {
        width: 320px;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--radius-lg);
        padding: 36px 32px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(16px);
        transition: transform 0.45s var(--ease-spring),
            box-shadow 0.45s ease,
            border-color 0.35s ease;
        cursor: default;
    }

    /* Number watermark */
    .s-card::before {
        content: attr(data-num);
        position: absolute;
        top: -10px;
        right: 16px;
        font-family: var(--font-display);
        font-size: 6rem;
        font-weight: 800;
        color: rgba(0, 179, 169, 0.06);
        line-height: 1;
        pointer-events: none;
    }

    /* Shimmer */
    .s-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.06), transparent);
        transform: skewX(-20deg);
        transition: left 0.6s ease;
    }

    .s-card:hover::after {
        left: 160%;
    }

    .s-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 32px 64px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(0, 221, 208, 0.2);
        border-color: rgba(0, 221, 208, 0.25);
    }

    .s-card__icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-sm);
        background: linear-gradient(135deg, var(--teal-1), var(--teal-2));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        font-size: 1.4rem;
        transition: transform 0.4s var(--ease-spring);
    }

    .s-card:hover .s-card__icon {
        transform: scale(1.12) rotate(-4deg);
    }

    .s-card h3 {
        font-family: var(--font-display);
        font-size: 1.2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }

    .s-card p {
        font-size: 0.92rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.48);
    }

    /* ═══════════════════════════════════════════════════════════
   CORE PRINCIPLES
   ═══════════════════════════════════════════════════════════ */
    .principles-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
        margin-top: 56px;
    }

    @media (max-width: 860px) {
        .principles-grid {
            grid-template-columns: 1fr;
        }
    }

    .p-card {
        background: var(--surface);
        border: 1px solid var(--surface-3);
        border-radius: var(--radius-lg);
        padding: 44px 36px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.45s var(--ease-spring), box-shadow 0.45s ease;
        will-change: transform;
    }

    /* Top accent bar */
    .p-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.5s var(--ease-spring);
    }

    .p-card:hover::before {
        transform: scaleX(1);
    }

    /* Glow orb */
    .p-card::after {
        content: '';
        position: absolute;
        bottom: -80px;
        right: -80px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(0, 221, 208, 0.12) 0%, transparent 70%);
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .p-card:hover::after {
        opacity: 1;
        transform: translate(-14px, -14px);
    }

    .p-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-teal);
    }


    .p-card:hover {
        transform: scale(1.15) rotate(-8deg);
    }

    .p-card__img {
        width: 100%;
        max-width: 240px;
        margin: 0 auto 24px;
        display: block;
        transition: transform 0.5s var(--ease-spring);
    }

    .p-card:hover .p-card__img {
        transform: translateY(-8px) scale(1.04);
    }

    .p-card h3 {
        font-family: var(--font-display);
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 12px;
    }

    .p-card p {
        font-size: 0.92rem;
        line-height: 1.75;
        color: var(--text-muted);
    }

    /* ═══════════════════════════════════════════════════════════
   STAT STRIP
   ═══════════════════════════════════════════════════════════ */
    .stat-strip {
        background: linear-gradient(135deg, var(--teal-1) 0%, var(--ink-mid) 100%);
        padding: 60px 0;
    }

    .stat-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
        divide-x: 1px solid rgba(255, 255, 255, 0.1);
    }

    @media (max-width: 680px) {
        .stat-row {
            grid-template-columns: 1fr;
        }
    }

    .stat-item {
        text-align: center;
        padding: 20px 40px;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-item:last-child {
        border-right: none;
    }

    .stat-item__number {
        font-family: var(--font-display);
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--teal-4), #fff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
    }

    .stat-item__label {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 8px;
        letter-spacing: 0.06em;
    }

    /* ═══════════════════════════════════════════════════════════
   QUOTE MODAL — REDESIGNED
   ═══════════════════════════════════════════════════════════ */
    .qm-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(10, 15, 20, 0.75);
        backdrop-filter: blur(10px);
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
        max-width: 560px;
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.35);
        transform: translateY(32px) scale(0.97);
        opacity: 0;
        transition: transform 0.4s var(--ease-spring), opacity 0.4s ease;
        position: relative;
    }

    .qm-overlay.open .qm-panel {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    /* Teal header band */
    .qm-header {
        background: linear-gradient(135deg, var(--teal-1), var(--ink-mid));
        padding: 32px 36px 28px;
        position: relative;
        overflow: hidden;
    }

    .qm-header::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(0, 221, 208, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .qm-header__eyebrow {
        font-family: var(--font-display);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--teal-4);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .qm-header__eyebrow::before {
        content: '';
        width: 20px;
        height: 2px;
        background: var(--teal-4);
        border-radius: 1px;
    }

    .qm-header h2 {
        font-family: var(--font-display);
        font-size: 1.7rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
    }

    .qm-header p {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .qm-close {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: rgba(255, 255, 255, 0.7);
        font-size: 18px;
        transition: background 0.2s, transform 0.25s, color 0.2s;
        line-height: 1;
    }

    .qm-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
        color: #fff;
    }

    .qm-body {
        padding: 32px 36px 36px;
    }

    .qm-form {
        display: flex;
        flex-direction: column;
        gap: 16px;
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
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--text-muted);
    }

    .qm-input {
        width: 100%;
        padding: 11px 16px;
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
        box-shadow: 0 0 0 3px rgba(0, 179, 169, 0.15);
        transform: scale(1.01);
    }

    textarea.qm-input {
        resize: vertical;
        min-height: 100px;
    }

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
        letter-spacing: 0.04em;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.3s;
        margin-top: 6px;
    }

    .qm-submit::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
        transform: translateX(-100%);
        transition: transform 0.55s ease;
    }

    .qm-submit:hover::after {
        transform: translateX(100%);
    }

    .qm-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(0, 96, 112, 0.35);
    }

    .qm-submit:active {
        transform: scale(0.98);
    }

    /* ═══════════════════════════════════════════════════════════
   BACK TO TOP
   ═══════════════════════════════════════════════════════════ */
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
</style>

<!-- Decorative orbs -->
<div class="orb-stage">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<main>

    <!-- ══════════════════════════════════════
         HERO
         ══════════════════════════════════════ -->
    <section class="about-hero">
        <div class="about-hero__bg"></div>
        <div class="about-hero__overlay"></div>
        <div class="about-hero__grid"></div>
        <div class="about-hero__content">
            <div class="hero-tag">Our Story &amp; Values</div>
            <h1 class="about-hero__title">
                <span class="line g-teal">About</span>
                <span class="line" style="color:#fff;">Ark Canton</span>
            </h1>
            <p class="about-hero__sub">Reliable IT Sales &nbsp;·&nbsp; Resilient Service &nbsp;·&nbsp; Robust Solutions</p>
        </div>
        <div class="scroll-hint">
            <div class="scroll-hint__line"></div>
            Scroll
        </div>
    </section>

    <!-- ══════════════════════════════════════
         INTRO
         ══════════════════════════════════════ -->
    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-image-wrap sr sr-left">
                    <img src="images/ACE-Logo.png" alt="Ark Canton Enterprises Logo">
                    <div class="image-badge">
                        <div class="image-badge__number">8+</div>
                        <span class="image-badge__label">Years Active</span>
                    </div>
                </div>
                <div class="intro-text sr sr-right">
                    <div class="eyebrow">Who We Are</div>
                    <h2 class="section-title underline-sweep">Ark Canton Enterprises Pvt Ltd.</h2>
                    <p style="margin-top:20px;">We help businesses manage their IT assets and meet temporary technology demands by providing the latest hardware on flexible rental contracts with unsurpassed installation and engineering support.</p>
                    <p>Our dynamic technicians are experienced with various brands to ensure your job is delivered promptly. We provide complete printing solutions tailored to your business needs. Just call us, and we'll recommend the best product or photocopier for your requirements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════
         STAT STRIP
         ══════════════════════════════════════ -->
    <div class="stat-strip">
        <div class="container">
            <div class="stat-row">
                <div class="stat-item sr sr-up" style="--d:0s">
                    <div class="stat-item__number" data-final="1500 ">0 </div>
                    <div class="stat-item__label">Projects Completed</div>
                </div>
                <div class="stat-item sr sr-up" style="--d:0.12s">
                    <div class="stat-item__number" data-final="99">0</div>
                    <div class="stat-item__label">% Client Satisfaction</div>
                </div>
                <div class="stat-item sr sr-up" style="--d:0.24s">
                    <div class="stat-item__number" data-final="8">0</div>
                    <div class="stat-item__label">+ Years of Experience</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════
         COMMITMENT
         ══════════════════════════════════════ -->
    <section class="section section--alt">
        <div class="container">
            <div class="commitment-grid">
                <div class="commitment-text sr sr-left">
                    <div class="eyebrow">Our Promise</div>
                    <h2 class="section-title underline-sweep">Our Commitment</h2>
                    <p style="margin-top:20px;">ACE Private Limited does more than just service and support; we provide IT products through our service models which include proactive support without any capital investment. We help our clients solve their business challenges with technology.</p>
                    <p>We also offer a diverse portfolio of strategic IT solutions. We design solutions in close cooperation with your team members to meet your needs and expectations, ensuring your processes and operations are smooth.</p>
                </div>
                <div class="video-frame sr sr-right">
                    <video src="videos/About_ACE.mp4" autoplay muted loop playsinline></video>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════
         SERVICES — HORIZONTAL SCROLL
         ══════════════════════════════════════ -->
    <section class="services-section" id="services-overview">
        <div class="services-pin">
            <div class="services-header container">
                <div class="eyebrow">What We Offer</div>
                <h2 class="section-title">Our Services</h2>
                <p>Stand-alone services to maintain, grow, and transform your IT solutions.</p>
            </div>
            <div id="hScrollTrack" style="overflow:hidden; width:100%;">
                <div class="h-scroll-track" id="hScrollInner">
                    <div class="s-card" data-num="01">
                        <div class="s-card__icon">🖨️</div>
                        <h3>Managed Print Services</h3>
                        <p>Our rental fleet consists of a wide range of products from the industry's leading manufacturers.</p>
                    </div>
                    <div class="s-card" data-num="02">
                        <div class="s-card__icon">🗂️</div>
                        <h3>Cartridges</h3>
                        <p>Using our compatible cartridges reduces pollution and emissions from landfilling and incineration.</p>
                    </div>
                    <div class="s-card" data-num="03">
                        <div class="s-card__icon">💻</div>
                        <h3>IT Products</h3>
                        <p>We are a top supplier for all major brand IT products, serving businesses of all sizes.</p>
                    </div>
                    <div class="s-card" data-num="04">
                        <div class="s-card__icon">🔧</div>
                        <h3>Printer Services</h3>
                        <p>We supply spare parts and consumables, including compatible toners for all brands at reasonable prices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════
         CORE PRINCIPLES
         ══════════════════════════════════════ -->
    <section class="section">
        <div class="container">
            <div style="text-align:center;" class="sr sr-up">
                <div class="eyebrow" style="justify-content:center;"></div>
                <h2 class="section-title underline-sweep" style="display:inline-block;">Our Core Principles</h2>
                <p style="color:var(--text-muted);margin-top:16px;max-width:560px;margin-left:auto;margin-right:auto;">We aim to provide our customers with the best possible support and value through our services.</p>
            </div>
            <div class="principles-grid">

                <div class="p-card sr sr-scale">
                    <img class="p-card__img" src="images/Mission.png" alt="Mission">
                    <h3>Mission</h3>
                    <p>To deliver creative Print &amp; Marketing Solutions that make our clients successful. We provide high-quality services, technical expertise, and industry specialization.</p>
                </div>

                <div class="p-card sr sr-scale" style="transition-delay:0.14s;">
                    <img class="p-card__img" src="images/Vision.png" alt="Vision">
                    <h3>Vision</h3>
                    <p>To become the most recognized and trusted Print &amp; Marketing Solutions provider, widely known for innovation, client loyalty, and unwavering integrity.</p>
                </div>

                <div class="p-card sr sr-scale" style="transition-delay:0.28s;">
                    <img class="p-card__img" src="images/Philosphy.png" alt="Philosophy">
                    <h3>Philosophy</h3>
                    <p>Our primary objective is to make you happy through Trust, Value, Speed, and Quality. We tell the truth, earn your loyalty, and inspect every project meticulously.</p>
                </div>

            </div>
        </div>
    </section>

</main>

<!-- ══════════════════════════════════════
     QUOTE MODAL — REDESIGNED
     ══════════════════════════════════════ -->
<div id="quoteModal" class="qm-overlay" role="dialog" aria-modal="true" aria-labelledby="qmTitle">
    <div class="qm-panel">
        <div class="qm-header">
            <div class="qm-header__eyebrow">Get Started</div>
            <h2 id="qmTitle">Request a Quote</h2>
            <p>Fill out the form and we'll get back to you shortly.</p>
            <button class="qm-close" id="qmClose" aria-label="Close modal">&times;</button>
        </div>
        <div class="qm-body">
            <form action="submit-quote.php" method="POST" class="qm-form">
                <div class="qm-row">
                    <div class="qm-field">
                        <label for="qm_name">Your Name</label>
                        <input type="text" id="qm_name" name="name" class="qm-input" placeholder="John Doe" required>
                    </div>
                    <div class="qm-field">
                        <label for="qm_email">Email Address</label>
                        <input type="email" id="qm_email" name="email" class="qm-input" placeholder="john@company.com" required>
                    </div>
                </div>
                <div class="qm-row">
                    <div class="qm-field">
                        <label for="qm_phone">Phone Number</label>
                        <input type="tel" id="qm_phone" name="phone" class="qm-input" placeholder="+91 98765 43210">
                    </div>
                    <div class="qm-field">
                        <label for="qm_service">Service Required</label>
                        <input type="text" id="qm_service" name="service" class="qm-input" placeholder="e.g. Managed Print">
                    </div>
                </div>
                <div class="qm-field">
                    <label for="qm_message">Tell Us More</label>
                    <textarea id="qm_message" name="message" class="qm-input" placeholder="Describe your requirements…" required></textarea>
                </div>
                <button type="submit" class="qm-submit">Send Request →</button>
            </form>
        </div>
    </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        /* ── 1. CURSOR GLOW ── */
        const glow = document.getElementById('cursorGlow');
        if (glow) {
            document.addEventListener('mousemove', e => {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            });
        }

        /* ── 2. SCROLL REVEAL ── */
        const srEls = document.querySelectorAll('.sr');
        const srObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = el.style.getPropertyValue('--d') || '0s';
                el.style.transitionDelay = delay;
                el.classList.add('visible');
                // fire heading underlines
                el.querySelectorAll('.underline-sweep').forEach(h => h.classList.add('visible'));
                if (el.classList.contains('underline-sweep')) el.classList.add('visible');
                srObs.unobserve(el);
            });
        }, {
            threshold: 0.12
        });
        srEls.forEach(el => srObs.observe(el));

        /* ── 3. STAT COUNTERS ── */
        const statNumbers = document.querySelectorAll('[data-final]');
        const statObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const final = parseInt(el.dataset.final);
                let cur = 0;
                const inc = Math.ceil(final / (3000 / 16));
                const t = setInterval(() => {
                    cur = Math.min(cur + inc, final);
                    el.textContent = cur;
                    if (cur >= final) clearInterval(t);
                }, 16);
                statObs.unobserve(el);
            });
        }, {
            threshold: 0.5
        });
        statNumbers.forEach(el => statObs.observe(el));

        /* ── 4. GSAP HORIZONTAL SCROLL ── */
        gsap.registerPlugin(ScrollTrigger);
        const sSection = document.querySelector('.services-section');
        const sPin = document.querySelector('.services-pin');
        const sInner = document.getElementById('hScrollInner');
        const sCards = gsap.utils.toArray('.s-card');

        if (sSection && sPin && sInner && sCards.length) {
            window.addEventListener('load', () => {
                const lastCard = sCards[sCards.length - 1];
                const endPos = lastCard.offsetLeft + (lastCard.offsetWidth / 2) - (window.innerWidth / 2);

                gsap.to(sInner, {
                    x: -endPos,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: sSection,
                        start: 'top top',
                        end: () => `+=${sPin.offsetWidth}`,
                        scrub: 1.2,
                        pin: sPin,
                        invalidateOnRefresh: true,
                        anticipatePin: 1
                    }
                });

                sCards.forEach((card, i) => {
                    gsap.from(card, {
                        opacity: 0,
                        y: 60,
                        duration: 0.8,
                        delay: i * 0.1,
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 90%'
                        }
                    });
                });
            });
        }

        /* ── 5. PRINCIPLE CARD 3D TILT ── */
        document.querySelectorAll('.p-card').forEach(card => {
            card.style.transformStyle = 'preserve-3d';
            card.style.perspective = '800px';
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `translateY(-10px) rotateX(${-y*7}deg) rotateY(${x*7}deg)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        /* ── 6. QUOTE MODAL ── */
        const modal = document.getElementById('quoteModal');
        const openBtns = document.querySelectorAll('[data-open-quote]');
        const closeBtn = document.getElementById('qmClose');

        const openModal = e => {
            if (e) e.preventDefault();
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        };
        const closeModal = () => {
            modal.classList.remove('open');
            document.body.style.overflow = '';
        };

        openBtns.forEach(b => b.addEventListener('click', openModal));
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) {
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
            });
        }

        /* ── 7. BACK TO TOP ── */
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

        /* ── 8. BUTTON RIPPLE ── */
        const ks = document.createElement('style');
        ks.textContent = '@keyframes rpl{to{transform:scale(3.8);opacity:0}}';
        document.head.appendChild(ks);
        document.querySelectorAll('.qm-submit').forEach(btn => {
            btn.addEventListener('click', e => {
                const r = btn.getBoundingClientRect();
                const sz = Math.max(r.width, r.height);
                const rpl = document.createElement('span');
                rpl.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,0.25);transform:scale(0);pointer-events:none;animation:rpl .7s linear forwards;`;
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
        "@type": "AboutPage",
        "@id": "https://www.arkcanton.com/about-us.php#webpage",
        "url": "https://www.arkcanton.com/about-us.php",
        "name": "About Ark Canton Enterprises Private Limited",
        "description": "Learn about Ark Canton Enterprises, our vision, experience and commitment to delivering reliable IT and print solutions in Chennai.",
        "inLanguage": "en-IN",
        "isPartOf": {
            "@id": "https://www.arkcanton.com/#website"
        },
        "about": {
            "@id": "https://www.arkcanton.com/#organization"
        }
    }
</script>

<?php require_once('footer.php'); ?>