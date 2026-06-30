
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & FAQs - Ark Canton</title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════
           DESIGN TOKENS
        ═══════════════════════════════════════════ */
        :root {
            --teal-1: #004e5c;
            --teal-2: #007a8a;
            --teal-3: #00b3a9;
            --teal-4: #00ddd0;
            --ink: #0a0f14;
            --ink-mid: #111820;
            --surface: #ffffff;
            --bg: #F1F1F1;
            --text: #2c3e50;
            --muted: #637585;
            --border: #e8eef3;
            --ez: cubic-bezier(0.22, 1, 0.36, 1);

            /* from original pages */
            --gradient-primary: linear-gradient(90deg, #006070, #00b3a9, #00e0c6);
            --gradient-accent: linear-gradient(90deg, #f5764d, #e11e64, #462368);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Exo 2', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── Grain overlay ── */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 9997;
            pointer-events: none;
            opacity: .2;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
        }

        /* ── Cursor glow ── */
        #faq-glow {
            position: fixed;
            z-index: 9996;
            pointer-events: none;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 179, 169, .07) 0%, transparent 65%);
            transform: translate(-50%, -50%);
            transition: left .12s ease, top .12s ease;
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
            filter: blur(90px);
            opacity: .065;
            animation: orbDrift linear infinite;
        }

        .orb-1 {
            width: 460px;
            height: 460px;
            background: #00b3a9;
            top: -100px;
            right: -120px;
            animation-duration: 28s;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: #e8612a;
            bottom: 10%;
            left: -80px;
            animation-duration: 34s;
            animation-delay: -12s;
        }

        .orb-3 {
            width: 220px;
            height: 220px;
            background: #00ddd0;
            top: 55%;
            left: 50%;
            animation-duration: 22s;
            animation-delay: -7s;
        }

        @keyframes orbDrift {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            33% {
                transform: translateY(-48px) rotate(120deg);
            }

            66% {
                transform: translateY(24px) rotate(240deg);
            }

            100% {
                transform: translateY(0) rotate(360deg);
            }
        }

        /* ── Scroll reveal ── */
        .sr {
            opacity: 0;
            transition: opacity .85s var(--ez), transform .85s var(--ez);
        }

        .sr-up {
            transform: translateY(44px);
        }

        .sr-left {
            transform: translateX(-48px);
        }

        .sr-right {
            transform: translateX(48px);
        }

        .sr-sc {
            transform: scale(.93);
        }

        .sr.in {
            opacity: 1 !important;
            transform: none !important;
        }

        /* ═══════════════════════════════════════════
           HERO — dark cinematic with animated grid
        ═══════════════════════════════════════════ */
        .faq-hero {
            position: relative;
            background: var(--ink);
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            padding: 120px 24px 100px;
        }

        /* animated teal grid */
        .faq-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0;
            animation: gridIn 1.2s ease .3s forwards;
        }

        @keyframes gridIn {
            to {
                opacity: 1;
            }
        }

        /* bottom fade into page bg */
        .faq-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 90px;
            background: linear-gradient(to bottom, transparent, var(--bg));
            z-index: 2;
        }

        /* radial center glow */
        .faq-hero-glow {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: radial-gradient(ellipse 60% 80% at 50% 50%, rgba(0, 179, 169, .13) 0%, transparent 70%);
        }

        .faq-hero-inner {
            position: relative;
            z-index: 3;
        }

        /* animated pill */
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 179, 169, .14);
            border: 1px solid rgba(0, 179, 169, .3);
            border-radius: 100px;
            padding: 6px 18px;
            font-family: 'Exo 2', sans-serif;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 22px;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeUp .7s var(--ez) .35s forwards;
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

        .faq-hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.6rem, 5.5vw, 4.4rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.025em;
            color: #fff;
            margin-bottom: 18px;
            opacity: 0;
            transform: translateY(28px);
            animation: fadeUp .9s var(--ez) .5s forwards;
        }

        .faq-hero h1 .g {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .faq-hero p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .5);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.75;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .85s var(--ez) .66s forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* hero stats strip */
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 44px;
            flex-wrap: wrap;
            margin-top: 38px;
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp .8s var(--ez) .82s forwards;
        }

        .hero-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .hero-stat__n {
            font-family: 'Syne', sans-serif;
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--teal-4);
            line-height: 1;
        }

        .hero-stat__l {
            font-size: .7rem;
            color: rgba(255, 255, 255, .38);
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        /* scroll cue */
        .scroll-cue {
            position: absolute;
            bottom: 52px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            color: rgba(255, 255, 255, .25);
            font-size: .62rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            z-index: 3;
            opacity: 0;
            animation: fadeUp .6s ease 1.3s forwards;
        }

        .scroll-cue-bar {
            width: 1px;
            height: 34px;
            background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, .65));
            animation: scBar 2.2s ease-in-out infinite;
        }

        @keyframes scBar {

            0%,
            100% {
                opacity: .3;
                transform: scaleY(1)
            }

            50% {
                opacity: 1;
                transform: scaleY(.5)
            }
        }

        /* ═══════════════════════════════════════════
           CATEGORY CHIPS
        ═══════════════════════════════════════════ */
        .cat-section {
            padding: 52px 24px 0;
            position: relative;
            z-index: 1;
        }

        .cat-inner {
            max-width: 860px;
            margin: 0 auto;
        }

        .cat-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 14px;
        }

        .cat-label::before {
            content: '';
            width: 24px;
            height: 2px;
            background: linear-gradient(to right, var(--teal-1), var(--teal-3));
            border-radius: 1px;
        }

        .cat-chips {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cat-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 100px;
            cursor: pointer;
            font-family: 'Exo 2', sans-serif;
            font-size: .8rem;
            font-weight: 700;
            color: var(--muted);
            letter-spacing: .03em;
            transition: border-color .22s, color .22s, background .22s, transform .22s var(--ez), box-shadow .22s;
            user-select: none;
        }

        .cat-chip svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .cat-chip:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 179, 169, .12);
        }

        .cat-chip.active {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 22px rgba(0, 96, 112, .25);
        }

        .cat-chip.active svg {
            stroke: #fff;
        }

        /* ═══════════════════════════════════════════
           FAQ ACCORDION — redesigned
        ═══════════════════════════════════════════ */
        .faq-section {
            padding: 44px 24px 80px;
            position: relative;
            z-index: 1;
        }

        .faq-inner {
            max-width: 860px;
            margin: 0 auto;
        }

        /* Section eyebrow + heading */
        .faq-heading-block {
            margin-bottom: 36px;
        }

        .sec-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 10px;
        }

        .sec-eyebrow::before {
            content: '';
            width: 24px;
            height: 2px;
            background: linear-gradient(to right, var(--teal-1), var(--teal-3));
            border-radius: 1px;
        }

        .sec-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.7rem, 3.2vw, 2.4rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.02em;
            color: var(--ink);
        }

        .sec-title span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* accordion container */
        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* each FAQ item */
        .faq-item {
            background: var(--surface);
            border-radius: 16px;
            border: 1.5px solid var(--border);
            overflow: hidden;
            transition: border-color .3s, box-shadow .3s var(--ez);
            position: relative;
        }

        /* left teal accent bar (hidden by default, shown on active) */
        .faq-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--teal-1), var(--teal-3));
            border-radius: 4px 0 0 4px;
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform .4s var(--ez);
        }

        .faq-item:hover {
            border-color: rgba(0, 179, 169, .35);
            box-shadow: 0 8px 28px rgba(0, 179, 169, .1);
        }

        .faq-item.active {
            border-color: rgba(0, 179, 169, .4);
            box-shadow: 0 12px 36px rgba(0, 179, 169, .14);
        }

        .faq-item.active::before {
            transform: scaleY(1);
        }

        /* question button */
        .faq-question {
            width: 100%;
            padding: 22px 24px 22px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            background: none;
            border: none;
            text-align: left;
            transition: background .2s;
        }

        .faq-question:hover {
            background: rgba(0, 179, 169, .03);
        }

        /* category icon badge */
        .fq-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            flex-shrink: 0;
            background: linear-gradient(135deg, rgba(0, 78, 92, .08), rgba(0, 179, 169, .14));
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .3s var(--ez), background .3s;
        }

        .fq-icon svg {
            width: 19px;
            height: 19px;
            stroke: var(--teal-2);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .faq-item.active .fq-icon {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            transform: scale(1.08) rotate(-4deg);
        }

        .faq-item.active .fq-icon svg {
            stroke: #fff;
        }

        .fq-text {
            flex: 1;
            min-width: 0;
        }

        .fq-tag {
            display: inline-block;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--teal-3);
            margin-bottom: 3px;
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity .25s, transform .25s;
        }

        .faq-item.active .fq-tag,
        .faq-item:hover .fq-tag {
            opacity: 1;
            transform: translateX(0);
        }

        .fq-q-text {
            font-family: 'Syne', sans-serif;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.3;
        }

        .faq-item.active .fq-q-text {
            color: var(--teal-1);
        }

        /* toggle icon — animated + to × */
        .fq-toggle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            flex-shrink: 0;
            background: var(--bg);
            border: 1.5px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .25s, border-color .25s, transform .35s var(--ez);
            position: relative;
        }

        .fq-toggle::before,
        .fq-toggle::after {
            content: '';
            position: absolute;
            background: var(--teal-3);
            border-radius: 2px;
            transition: transform .35s var(--ez), opacity .25s;
        }

        .fq-toggle::before {
            width: 14px;
            height: 2px;
        }

        .fq-toggle::after {
            width: 2px;
            height: 14px;
        }

        .faq-item.active .fq-toggle {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            border-color: transparent;
            transform: rotate(45deg);
        }

        .faq-item.active .fq-toggle::before,
        .faq-item.active .fq-toggle::after {
            background: #fff;
        }

        /* answer panel */
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height .55s var(--ez), padding .45s var(--ez);
            padding: 0 24px 0 28px;
        }

        .faq-item.active .faq-answer {
            max-height: 400px;
            padding: 0 24px 26px 28px;
        }

        .faq-answer-inner {
            padding-top: 4px;
            border-top: 1px solid var(--border);
            padding-left: 58px;
            /* align with question text */
        }

        .faq-answer-inner p {
            font-size: .94rem;
            color: var(--muted);
            line-height: 1.8;
            margin-top: 16px;
        }

        .faq-answer-inner p strong {
            color: var(--ink);
        }

        .faq-answer-inner .ans-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            font-size: .83rem;
            font-weight: 700;
            color: var(--teal-2);
            text-decoration: none;
            letter-spacing: .03em;
            transition: gap .2s, color .2s;
        }

        .faq-answer-inner .ans-link svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .faq-answer-inner .ans-link:hover {
            gap: 10px;
            color: var(--teal-1);
        }

        /* ═══════════════════════════════════════════
           CONTACT CTA SECTION  
        ═══════════════════════════════════════════ */
        .cta-section {
            position: relative;
            z-index: 1;
            padding: 0 24px 100px;
        }

        .cta-inner {
            max-width: 860px;
            margin: 0 auto;
            background: var(--ink);
            border-radius: 26px;
            padding: 64px 56px;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        /* animated grid inside CTA */
        .cta-inner::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 26px;
            background-image:
                linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: .6;
        }

        /* top-right radial glow */
        .cta-inner::after {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 221, 208, .15) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-inner>* {
            position: relative;
            z-index: 1;
        }

        .cta-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 221, 208, .14);
            border: 1px solid rgba(0, 221, 208, .3);
            border-radius: 100px;
            padding: 4px 14px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 16px;
        }

        .cta-eyebrow::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2s ease infinite;
        }

        .cta-inner h2 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.7rem, 3.5vw, 2.5rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 12px;
            letter-spacing: -.02em;
            line-height: 1.1;
        }

        .cta-inner h2 span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-inner p {
            font-size: .97rem;
            color: rgba(255, 255, 255, .5);
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .cta-buttons {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 30px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'Exo 2', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .3s;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .btn-primary:hover::after {
            transform: translateX(100%);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 96, 112, .35);
        }

        .btn-primary svg {
            width: 15px;
            height: 15px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 30px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .2);
            color: rgba(255, 255, 255, .8);
            border-radius: 10px;
            font-family: 'Exo 2', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-decoration: none;
            transition: background .25s, border-color .25s, color .25s;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, .14);
            border-color: rgba(255, 255, 255, .4);
            color: #fff;
        }

        .btn-ghost svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ═══════════════════════════════════════════
           SEARCH BAR (bonus UX)
        ═══════════════════════════════════════════ */
        .search-wrap {
            max-width: 560px;
            margin: 32px auto 0;
            position: relative;
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp .8s var(--ez) .98s forwards;
        }

        .search-input {
            width: 100%;
            padding: 14px 52px 14px 20px;
            background: rgba(255, 255, 255, .08);
            border: 1.5px solid rgba(255, 255, 255, .18);
            border-radius: 100px;
            font-family: 'Exo 2', sans-serif;
            font-size: .92rem;
            color: #fff;
            outline: none;
            transition: border-color .25s, background .25s, box-shadow .25s;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, .35);
        }

        .search-input:focus {
            border-color: rgba(0, 221, 208, .55);
            background: rgba(255, 255, 255, .12);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .15);
        }

        .search-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-icon svg {
            width: 18px;
            height: 18px;
            stroke: rgba(255, 255, 255, .4);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ═══════════════════════════════════════════
           NO RESULTS state
        ═══════════════════════════════════════════ */
        .no-results {
            display: none;
            text-align: center;
            padding: 44px 20px;
            font-family: 'Exo 2', sans-serif;
            font-size: .95rem;
            color: var(--muted);
        }

        .no-results svg {
            width: 44px;
            height: 44px;
            stroke: var(--border);
            fill: none;
            stroke-width: 1.5;
            display: block;
            margin: 0 auto 14px;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ═══════════════════════════════════════════
           BACK TO TOP
        ═══════════════════════════════════════════ */
        #faq-btt {
            position: fixed;
            bottom: 26px;
            right: 26px;
            z-index: 1100;
            width: 48px;
            height: 48px;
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

        #faq-btt.show {
            opacity: 1;
            transform: translateY(0);
        }

        #faq-btt:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, .4);
        }

        #faq-btt svg {
            width: 19px;
            height: 19px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Ripple ── */
        @keyframes rpl {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ── Responsive ── */
        @media(max-width: 600px) {
            .faq-hero {
                padding: 100px 20px 90px;
            }

            .hero-stats {
                gap: 24px;
            }

            .cta-inner {
                padding: 40px 24px;
            }

            .faq-answer-inner {
                padding-left: 0;
            }

            .fq-icon {
                display: none;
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
    <div id="faq-glow"></div>

    <main>

    <?php require_once('header.php'); ?>

        <!-- ═══════════════════════════════════════════
         HERO
    ═══════════════════════════════════════════ -->
        <section class="faq-hero">
            <div class="faq-hero-glow"></div>
            <div class="faq-hero-inner">
                <div class="hero-pill">Knowledge Base · IT Support</div>
                <h1>Help &amp; <span class="g">FAQs</span></h1>
                <p>Find answers to common questions about our products, services, and solutions. Everything you need, in one place.</p>

                <!-- inline search -->
                <div class="search-wrap">
                    <input type="text" id="faqSearchInput" class="search-input" placeholder="Search questions… e.g. printer rental, AMC, DaaS">
                    <div class="search-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </div>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat"><span class="hero-stat__n">6+</span><span class="hero-stat__l">Topics Covered</span></div>
                    <div class="hero-stat"><span class="hero-stat__n">24hr</span><span class="hero-stat__l">Support Response</span></div>
                    <div class="hero-stat"><span class="hero-stat__n">98%</span><span class="hero-stat__l">Resolution Rate</span></div>
                </div>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue-bar"></div>Scroll
            </div>
        </section>

        <!-- ═══════════════════════════════════════════
         CATEGORY FILTER CHIPS
    ═══════════════════════════════════════════ -->
        <div class="cat-section sr sr-up">
            <div class="cat-inner">
                <div class="cat-label">Filter by Topic</div>
                <div class="cat-chips">
                    <div class="cat-chip active" data-cat="all">
                        <svg viewBox="0 0 24 24">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                        </svg>
                        All Questions
                    </div>
                    <div class="cat-chip" data-cat="general">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        General
                    </div>
                    <div class="cat-chip" data-cat="products">
                        <svg viewBox="0 0 24 24">
                            <rect x="2" y="3" width="20" height="14" rx="2" />
                            <line x1="8" y1="21" x2="16" y2="21" />
                            <line x1="12" y1="17" x2="12" y2="21" />
                        </svg>
                        Products
                    </div>
                    <div class="cat-chip" data-cat="services">
                        <svg viewBox="0 0 24 24">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                        </svg>
                        Services
                    </div>
                    <div class="cat-chip" data-cat="billing">
                        <svg viewBox="0 0 24 24">
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                        Pricing
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════
         FAQ ACCORDION — original content, redesigned
    ═══════════════════════════════════════════ -->
        <section class="faq-section">
            <div class="faq-inner">

                <div class="faq-heading-block sr sr-up" style="transition-delay:.06s">
                    <div class="sec-eyebrow">Frequently Asked</div>
                    <h2 class="sec-title">Common <span>Questions</span></h2>
                </div>

                <div class="faq-list" id="faqList">

                    <!-- Q1 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.08s" data-cat="general">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">General</span>
                                <div class="fq-q-text">What kind of businesses does Ark Canton serve?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p>We serve a wide range of businesses, from small and medium-sized enterprises (SMEs) to large corporations. Our IT solutions are scalable and tailored to meet the specific needs of any organization.</p>
                                <a href="contact.php" class="ans-link">
                                    Talk to our team
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.12s" data-cat="products">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <rect x="2" y="3" width="20" height="14" rx="2" />
                                    <line x1="8" y1="21" x2="16" y2="21" />
                                    <line x1="12" y1="17" x2="12" y2="21" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">Products</span>
                                <div class="fq-q-text">What brands of laptops and servers do you sell?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p>We offer a comprehensive selection of laptops, desktops, and servers from all leading brands in the industry. We can source specific models based on your requirements for performance, reliability, and budget.</p>
                                <a href="products.php" class="ans-link">
                                    Browse all products
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.16s" data-cat="services">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3" />
                                    <rect x="9" y="11" width="14" height="10" rx="1" />
                                    <line x1="13" y1="16" x2="17" y2="16" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">Services</span>
                                <div class="fq-q-text">What is the difference between DaaS and buying hardware?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p><strong>Device as a Service (DaaS)</strong> is a rental model where you pay a periodic fee for hardware, support, and lifecycle management. This avoids a large upfront cost. <strong>Buying hardware</strong> involves a one-time capital expenditure to own the equipment outright.</p>
                                <a href="services.php#daas" class="ans-link">
                                    Learn about DaaS
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.20s" data-cat="services">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">Services</span>
                                <div class="fq-q-text">What is covered under an Annual Maintenance Contract (AMC)?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p>Our AMC provides proactive and preventative maintenance for your IT assets. This typically includes regular check-ups, troubleshooting, and limited repair services to minimize downtime and ensure your equipment runs smoothly.</p>
                                <a href="services.php#amc" class="ans-link">
                                    View AMC plans
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Q5 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.24s" data-cat="services">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M23 7l-7 5 7 5V7z" />
                                    <rect x="1" y="5" width="15" height="14" rx="2" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">Services</span>
                                <div class="fq-q-text">Do you provide installation for surveillance and AV systems?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p>Yes, absolutely. We provide end-to-end solutions, which include professional design, sourcing of equipment, complete installation, and configuration for all our surveillance, video conferencing, and AV solutions.</p>
                                <a href="solutions.php#surveillance" class="ans-link">
                                    Explore AV &amp; surveillance
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Q6 -->
                    <div class="faq-item sr sr-up" style="transition-delay:.28s" data-cat="billing">
                        <button class="faq-question" aria-expanded="false">
                            <div class="fq-icon">
                                <svg viewBox="0 0 24 24">
                                    <line x1="12" y1="1" x2="12" y2="23" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                            <div class="fq-text">
                                <span class="fq-tag">Pricing</span>
                                <div class="fq-q-text">How can I get a quote for a product or service?</div>
                            </div>
                            <div class="fq-toggle" aria-hidden="true"></div>
                        </button>
                        <div class="faq-answer" role="region">
                            <div class="faq-answer-inner">
                                <p>You can request a quote by clicking the "Request a Quote" buttons on any of our product, service, or solution pages. Alternatively, you can contact us directly via our Contact page or by calling our helpdesk.</p>
                                <a href="contact.php" class="ans-link">
                                    Request a quote
                                    <svg viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                </div><!-- /faq-list -->

                <!-- no results -->
                <div class="no-results" id="noResults">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    No questions match your search. Try a different keyword.
                </div>

            </div>
        </section>

        <!-- ═══════════════════════════════════════════
         CTA — "Can't Find Your Answer?"
    ═══════════════════════════════════════════ -->
        <section class="cta-section">
            <div class="cta-inner sr sr-up">
                <div class="cta-eyebrow">Still Need Help?</div>
                <h2>Can't Find Your <span>Answer?</span></h2>
                <p>Our certified support team is ready to help with any questions you may have — usually within 24 hours.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        Contact Us Now
                    </a>
                    <a href="tel:+919092474751" class="btn-ghost">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 3.18 2 2 0 0 1 4 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        +91 9092474751
                    </a>
                </div>
            </div>
        </section>

    </main>

  

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ── Cursor glow ── */
            const glow = document.getElementById('faq-glow');
            if (glow) document.addEventListener('mousemove', e => {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            });

            /* ── Scroll reveal ── */
            const ro = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('in');
                    ro.unobserve(en.target);
                });
            }, {
                threshold: 0.1
            });
            document.querySelectorAll('.sr').forEach(el => ro.observe(el));

            /* ── Back to top ── */
            const btt = document.getElementById('faq-btt');
            window.addEventListener('scroll', () => btt?.classList.toggle('show', scrollY > 400));
            btt?.addEventListener('click', e => {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            /* ── FAQ accordion ── */
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const btn = item.querySelector('.faq-question');
                btn.addEventListener('click', () => {
                    const wasActive = item.classList.contains('active');
                    faqItems.forEach(i => {
                        i.classList.remove('active');
                        i.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                    });
                    if (!wasActive) {
                        item.classList.add('active');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            /* ── Category filter chips ── */
            const chips = document.querySelectorAll('.cat-chip');
            const allItems = document.querySelectorAll('.faq-item');
            chips.forEach(chip => {
                chip.addEventListener('click', () => {
                    chips.forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    const cat = chip.dataset.cat;
                    let visible = 0;
                    allItems.forEach(item => {
                        const show = cat === 'all' || item.dataset.cat === cat;
                        item.style.display = show ? '' : 'none';
                        if (show) visible++;
                    });
                    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
                });
            });

            /* ── Search ── */
            const searchInput = document.getElementById('faqSearchInput');
            searchInput?.addEventListener('input', function() {
                const q = this.value.toLowerCase().trim();
                /* reset category chips */
                chips.forEach(c => c.classList.toggle('active', c.dataset.cat === 'all'));
                let visible = 0;
                allItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    const show = !q || text.includes(q);
                    item.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
            });

            /* ── Button ripple ── */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.btn-primary, .btn-ghost').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect(),
                        sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,.22);transform:scale(0);pointer-events:none;animation:rpl .7s linear forwards;`;
                    btn.style.position = 'relative';
                    btn.appendChild(s);
                    s.addEventListener('animationend', () => s.remove());
                });
            });

            /* ── Stagger accordion items on entry ── */
            const listObs = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (!en.isIntersecting) return;
                    en.target.querySelectorAll('.faq-item').forEach((item, i) => {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(18px)';
                        item.style.transition = `opacity .55s ease ${i * .07}s, transform .55s ease ${i * .07}s`;
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'none';
                        }, 60);
                    });
                    listObs.unobserve(en.target);
                });
            }, {
                threshold: 0.1
            });
            const faqList = document.getElementById('faqList');
            if (faqList) listObs.observe(faqList);

        });
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "@id": "https://www.arkcanton.com/faq.php#faqpage",
            "url": "https://www.arkcanton.com/faq.php",
            "inLanguage": "en-IN",
            "mainEntity": [{
                    "@type": "Question",
                    "name": "What kind of businesses does Ark Canton serve?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "We serve a wide range of businesses, from small and medium-sized enterprises (SMEs) to large corporations. Our IT solutions are scalable and tailored to meet the specific needs of any organization."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What brands of laptops and servers do you sell?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "We offer a comprehensive selection of laptops, desktops, and servers from all leading brands in the industry. We can source specific models based on your requirements for performance, reliability, and budget."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What is the difference between DaaS and buying hardware?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Device as a Service (DaaS) is a rental model where you pay a periodic fee for hardware, support, and lifecycle management. This avoids a large upfront cost. Buying hardware involves a one-time capital expenditure to own the equipment outright."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What is covered under an Annual Maintenance Contract (AMC)?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Our AMC provides proactive and preventative maintenance for your IT assets. This typically includes regular check-ups, troubleshooting, and limited repair services to minimize downtime and ensure your equipment runs smoothly."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you provide installation for surveillance and AV systems?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. We provide end-to-end solutions, which include professional design, sourcing of equipment, complete installation, and configuration for all our surveillance, video conferencing, and AV solutions."
                    }
                },
                {
                    "@type": "Question",
                    "name": "How can I get a quote for a product or service?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "You can request a quote by clicking the Request a Quote buttons on any of our product, service, or solution pages, or by contacting us directly via the Contact page or calling our helpdesk."
                    }
                }
            ]
        }
    </script>

    <?php
    // Include the footer file
    require_once('footer.php');
    ?>
</body>

</html>