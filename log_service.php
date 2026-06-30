<?php
/* ===============================================
   TICKET FORM HANDLER + TICKET TRACKER
   Email   -> guru123tg@gmail.com  (via sendlogservice.php)
   WhatsApp-> 9092474751
   Tracking -> reads from tickets.json
=============================================== */

session_start();

define('TICKETS_FILE', __DIR__ . '/tickets.json');

$submitSuccess = false;
$ticketId      = '';
$whatsappUrl   = '';
$ticketEmail   = '';
$errorMessage  = '';

// ── Read success data passed back from sendlogservice.php ─────────
if (!empty($_SESSION['ticket_success'])) {
    $submitSuccess = true;
    $ticketId      = $_SESSION['ticket_id']     ?? '';
    $ticketEmail   = $_SESSION['ticket_email']  ?? '';
    $whatsappUrl   = $_SESSION['ticket_wa_url'] ?? '';
    unset(
        $_SESSION['ticket_success'],
        $_SESSION['ticket_id'],
        $_SESSION['ticket_email'],
        $_SESSION['ticket_wa_url']
    );
}

if (!empty($_SESSION['ticket_error'])) {
    $errorMessage = $_SESSION['ticket_error'];
    unset($_SESSION['ticket_error']);
}

// ══════════════════════════════════════════════════════════
//  TICKET TRACKING — AJAX endpoint
//  Called by JS via: fetch('log_service.php?track=1&id=...')
//  Returns JSON with full ticket data
// ══════════════════════════════════════════════════════════
if (isset($_GET['track']) && isset($_GET['id'])) {
    header('Content-Type: application/json');
    $searchId = trim($_GET['id']);

    if (!$searchId) {
        echo json_encode(['found' => false, 'message' => 'Please enter a Ticket ID.']);
        exit;
    }

    $allTickets = [];
    if (file_exists(TICKETS_FILE)) {
        $raw = file_get_contents(TICKETS_FILE);
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) $allTickets = $decoded;
        }
    }

    if (isset($allTickets[$searchId])) {
        echo json_encode(['found' => true, 'ticket' => $allTickets[$searchId]]);
    } else {
        echo json_encode([
            'found'   => false,
            'message' => 'No ticket found with ID <strong>' . htmlspecialchars($searchId, ENT_QUOTES) . '</strong>. Please check and try again.'
        ]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Desk | Ark Canton Enterprises</title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.png">
    <meta name="description" content="Log and track service tickets for IT hardware, printers and managed services — Ark Canton Enterprises, Chennai.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.arkcanton.com/log_service.php">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Service Desk – Ark Canton",
            "url": "https://www.arkcanton.com/log_service.php",
            "inLanguage": "en-IN",
            "isPartOf": {
                "@id": "https://www.arkcanton.com/#website"
            }
        }
    </script>

    <style>
        /* ═══ TOKENS ═══ */
        :root {
            --teal: #00b3a9;
            --tl: #00e0c6;
            --td: #006070;
            --grad: linear-gradient(90deg, #006070, #00b3a9, #00e0c6);
            --grad135: linear-gradient(135deg, #006070, #00b3a9, #00e0c6);
            --ember: #e8612a;
            --bg: #F0F2F5;
            --tx: #0d1520;
            --mt: #5a7080;
            --bdr: #dde8ef;
            --ease: cubic-bezier(.25, .46, .45, .94);
            --eb: cubic-bezier(.34, 1.56, .64, 1);
            --ex: cubic-bezier(.16, 1, .3, 1);
            --r-sm: 8px;
            --r-md: 14px;
            --r-lg: 20px;
            --r-xl: 28px;
            --r-pill: 999px;
            --sh-sm: 0 2px 12px rgba(0, 50, 70, .06);
            --sh-md: 0 8px 32px rgba(0, 50, 70, .10);
            --sh-lg: 0 20px 56px rgba(0, 70, 90, .15);
            --sh-teal: 0 10px 30px rgba(0, 96, 112, .26);
            --nh: 70px;
            --speed: .3s;
            --ease-std: cubic-bezier(.25, .46, .45, .94);
            --ease-expo: cubic-bezier(.16, 1, .3, 1);
            --ease-bounce: cubic-bezier(.34, 1.56, .64, 1);
            --grad-teal: linear-gradient(135deg, #006070, #00b3a9, #00e0c6);
            --text-color: #0d1520;
            --bg-color: #fafbfc;
            --card-bg: #fff;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--tx);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased
        }

        body::after {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 9990;
            pointer-events: none;
            opacity: .07;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E")
        }

        #cursor-glow {
            position: fixed;
            z-index: 9996;
            pointer-events: none;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 179, 169, .07) 0%, transparent 65%);
            transform: translate(-50%, -50%);
            transition: left .12s ease, top .12s ease
        }

        .orb-stage {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .06;
            animation: orbDrift linear infinite
        }

        .orb-1 {
            width: 560px;
            height: 560px;
            background: var(--teal);
            top: -150px;
            right: -160px;
            animation-duration: 28s
        }

        .orb-2 {
            width: 360px;
            height: 360px;
            background: var(--ember);
            bottom: 4%;
            left: -90px;
            animation-duration: 34s;
            animation-delay: -12s
        }

        .orb-3 {
            width: 260px;
            height: 260px;
            background: var(--tl);
            top: 42%;
            left: 44%;
            animation-duration: 22s;
            animation-delay: -16s
        }

        @keyframes orbDrift {
            0% {
                transform: translateY(0) rotate(0)
            }

            33% {
                transform: translateY(-52px) rotate(120deg)
            }

            66% {
                transform: translateY(26px) rotate(240deg)
            }

            100% {
                transform: translateY(0) rotate(360deg)
            }
        }

        .gt {
            background: var(--grad);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent
        }

        @keyframes barFlow {
            to {
                background-position: 200% 50%
            }
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes bk {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .25
            }
        }

        /* NAV */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 0 5%;
            display: flex;
            font-family: 'Exo 2', sans-serif;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            height: 70px;
            transition: box-shadow var(--speed) ease, background var(--speed) ease;
            transform: translateY(-100%);
            animation: navDown .8s .5s var(--ease-std) forwards
        }

        @keyframes navDown {
            to {
                transform: translateY(0)
            }
        }

        nav.scrolled {
            box-shadow: 0 4px 28px rgba(0, 0, 0, .09);
            background: rgba(255, 255, 255, .98)
        }

        .nav-logo {
            font-size: 1.8rem;
            font-weight: 700;
            z-index: 1001;
            text-decoration: none
        }

        .nav-logo img {
            height: 80px;
            width: auto;
            vertical-align: middle
        }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            height: 100%
        }

        .nav-links li {
            position: relative;
            display: flex;
            align-items: center;
            height: 100%
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 100%;
            padding: 0 13px;
            color: var(--text-color);
            text-decoration: none;
            font-weight: 650;
            transition: color .3s ease
        }

        .nav-links a:hover {
            color: var(--teal)
        }

        .nav-links .feather {
            transition: transform .3s ease
        }

        .nav-links li.has-dropdown:hover .feather {
            transform: rotate(180deg)
        }

        .nav-links>li:not(:last-child)>a {
            position: relative
        }

        .nav-links>li:not(:last-child)>a::after {
            content: '';
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: 0%;
            height: 3px;
            background: var(--grad-teal);
            border-radius: 2px;
            transition: width var(--speed) var(--ease-std)
        }

        .nav-links>li:not(:last-child)>a:hover::after {
            width: 60%
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            list-style: none;
            background: var(--card-bg);
            border-top: 2px solid var(--teal);
            min-width: 240px;
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: opacity .22s ease, visibility .22s ease, transform .22s var(--ease-std);
            box-shadow: 0 14px 36px rgba(0, 0, 0, .09);
            border-radius: 0 0 12px 12px
        }

        .nav-links li:hover>.dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0)
        }

        .dropdown-menu a {
            height: auto;
            padding: 10px 20px;
            width: 100%;
            white-space: nowrap;
            transition: color .2s ease, padding-left .22s var(--ease-std), background .2s ease
        }

        .dropdown-menu a:hover {
            background: rgba(0, 179, 169, .04);
            color: var(--teal);
            padding-left: 28px
        }

        .nav-cta-button {
            height: auto !important;
            padding: 10px 22px !important;
            margin-left: 15px;
            border-radius: 50px;
            background: var(--grad-teal);
            background-size: 200% auto;
            color: white !important;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            transition: all var(--speed) ease !important;
            box-shadow: 0 4px 18px rgba(0, 179, 169, .22)
        }

        .nav-cta-button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .22), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease
        }

        .nav-cta-button:hover::before {
            transform: translateX(100%)
        }

        .nav-cta-button:hover {
            background-position: right center;
            transform: translateY(-2px) scale(1.04) !important;
            box-shadow: 0 10px 26px rgba(0, 179, 169, .32) !important
        }

        .hamburger-menu {
            display: none;
            flex-direction: column;
            justify-content: space-around;
            width: 30px;
            height: 25px;
            background: transparent;
            border: none;
            cursor: pointer;
            z-index: 1001
        }

        .hamburger-menu span {
            width: 100%;
            height: 3px;
            background: var(--text-color);
            border-radius: 5px;
            transition: all .3s ease-in-out
        }

        /* HERO */
        .page-hero {
            min-height: 580px;
            position: relative;
            background: #0a0f14;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden
        }

        .page-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .08) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 179, 169, .08) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0;
            animation: gin 1.1s ease .3s forwards
        }

        @keyframes gin {
            to {
                opacity: 1
            }
        }

        .page-hero::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, transparent, var(--bg));
            z-index: 3
        }

        .hero-glow {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: radial-gradient(ellipse 60% 70% at 50% 40%, rgba(0, 179, 169, .14) 0%, transparent 70%);
            animation: glowPulse 6s ease-in-out infinite
        }

        @keyframes glowPulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .55
            }
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            padding: calc(var(--nh)+60px) 24px 100px;
            max-width: 820px;
            margin: 0 auto
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 179, 169, .13);
            border: 1px solid rgba(0, 179, 169, .32);
            border-radius: var(--r-pill);
            padding: 7px 20px;
            font-family: 'Space Mono', monospace;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--tl);
            margin-bottom: 24px;
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp .7s var(--ease) .4s forwards
        }

        .hero-pill::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--tl);
            animation: bk 2.2s infinite
        }

        .hero-inner h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.6rem, 6vw, 4.6rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.025em;
            color: #fff;
            margin-bottom: 14px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp .95s var(--ex) .55s forwards
        }

        .hero-inner>p {
            font-size: 1.04rem;
            color: rgba(255, 255, 255, .46);
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.75;
            opacity: 0;
            transform: translateY(18px);
            animation: fadeUp .8s var(--ex) .72s forwards
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 44px;
            flex-wrap: wrap;
            margin-top: 40px;
            opacity: 0;
            transform: translateY(14px);
            animation: fadeUp .8s var(--ex) .9s forwards
        }

        .hstat {
            text-align: center
        }

        .hstat-n {
            display: block;
            font-family: 'Syne', sans-serif;
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--tl);
            line-height: 1
        }

        .hstat-l {
            font-size: .62rem;
            color: rgba(255, 255, 255, .35);
            letter-spacing: .1em;
            text-transform: uppercase;
            margin-top: 4px;
            display: block
        }

        .hero-chips {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 26px;
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp .8s var(--ex) 1.06s forwards
        }

        .h-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: var(--r-pill);
            padding: 7px 16px;
            font-size: .76rem;
            color: rgba(255, 255, 255, .65);
            font-weight: 600;
            transition: background .3s, border-color .3s
        }

        .h-chip:hover {
            background: rgba(0, 179, 169, .15);
            border-color: rgba(0, 179, 169, .35)
        }

        .h-chip svg {
            width: 13px;
            height: 13px;
            stroke: var(--tl);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0
        }

        .scroll-cue {
            position: absolute;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, .28);
            font-size: .62rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            z-index: 3;
            opacity: 0;
            animation: fadeUp .6s ease 1.45s forwards
        }

        .scroll-bar {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, .7));
            animation: scBar 2.4s ease-in-out infinite
        }

        @keyframes scBar {

            0%,
            100% {
                opacity: .3;
                transform: scaleY(1)
            }

            50% {
                opacity: 1;
                transform: scaleY(.45)
            }
        }

        /* SECTIONS */
        section.light-sec {
            padding: 72px 0;
            background: #fff;
            position: relative;
            z-index: 1
        }

        section.bg-sec {
            padding: 72px 0;
            background: var(--bg);
            position: relative;
            z-index: 1
        }

        section.dark-sec {
            padding: 80px 0;
            background: #0a0f14;
            position: relative;
            z-index: 1
        }

        .sec-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px
        }

        .sec-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 10px
        }

        .sec-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            background: var(--grad);
            border-radius: 1px
        }

        .sec-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.7rem, 3.2vw, 2.5rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.02em;
            color: var(--tx);
            margin-bottom: 12px
        }

        .sec-title.wh {
            color: #fff
        }

        .sec-sub {
            font-size: .95rem;
            color: var(--mt);
            line-height: 1.75;
            max-width: 520px
        }

        .sec-sub.wh {
            color: rgba(255, 255, 255, .5)
        }

        /* CHANNEL CARDS */
        .ch-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 48px
        }

        .ch-card {
            background: #fff;
            border-radius: var(--r-lg);
            padding: 34px 30px;
            border: 1.5px solid #e2edf5;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .4s var(--eb), box-shadow .4s, border-color .3s;
            box-shadow: var(--sh-sm)
        }

        .ch-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--grad);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .4s var(--ex)
        }

        .ch-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 179, 169, .04) 0%, transparent 55%);
            opacity: 0;
            transition: opacity .3s
        }

        .ch-card:hover {
            transform: translateY(-9px);
            box-shadow: var(--sh-lg);
            border-color: rgba(0, 179, 169, .3)
        }

        .ch-card:hover::before {
            transform: scaleX(1)
        }

        .ch-card:hover::after {
            opacity: 1
        }

        .ch-num {
            position: absolute;
            bottom: -10px;
            right: 16px;
            font-family: 'Syne', sans-serif;
            font-size: 5.5rem;
            font-weight: 800;
            color: rgba(0, 179, 169, .05);
            line-height: 1;
            user-select: none;
            transition: color .4s, transform .4s var(--eb)
        }

        .ch-card:hover .ch-num {
            color: rgba(0, 179, 169, .1);
            transform: translateY(-4px)
        }

        .ch-ico {
            width: 54px;
            height: 54px;
            border-radius: var(--r-md);
            background: linear-gradient(135deg, rgba(0, 78, 92, .1), rgba(0, 179, 169, .18));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            transition: transform .35s var(--eb), box-shadow .35s;
            position: relative;
            z-index: 1
        }

        .ch-card:hover .ch-ico {
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 8px 24px rgba(0, 96, 112, .2)
        }

        .ch-ico svg {
            width: 22px;
            height: 22px;
            stroke: #007a8a;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .ch-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--tx);
            margin-bottom: 9px;
            position: relative;
            z-index: 1
        }

        .ch-card p {
            font-size: .87rem;
            color: var(--mt);
            line-height: 1.75;
            margin-bottom: 22px;
            flex: 1;
            position: relative;
            z-index: 1
        }

        .ch-lnk {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: .8rem;
            font-weight: 700;
            color: #007a8a;
            text-decoration: none;
            transition: gap .25s var(--ex), color .22s;
            position: relative;
            z-index: 1
        }

        .ch-lnk svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .25s var(--ex)
        }

        .ch-lnk:hover {
            gap: 13px;
            color: var(--td)
        }

        .ch-lnk:hover svg {
            transform: translateX(3px)
        }

        /* HOW IT WORKS */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            margin-top: 56px;
            position: relative
        }

        .step-item {
            position: relative;
            text-align: center;
            padding: 0 20px
        }

        .step-item:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 34px;
            left: calc(50% + 36px);
            width: calc(100% - 72px);
            height: 2px;
            background: linear-gradient(to right, rgba(0, 179, 169, .45), rgba(0, 179, 169, .06))
        }

        .step-ico-wrap {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, #004e5c, #00b3a9);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: var(--sh-teal);
            transition: transform .35s var(--eb), box-shadow .35s;
            position: relative
        }

        .step-ico-wrap::before {
            content: "";
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px solid rgba(0, 179, 169, .24);
            animation: ringPulse 2.8s ease-out infinite
        }

        @keyframes ringPulse {
            0% {
                transform: scale(1);
                opacity: .6
            }

            70% {
                transform: scale(1.4);
                opacity: 0
            }

            100% {
                transform: scale(1.4);
                opacity: 0
            }
        }

        .step-item:hover .step-ico-wrap {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 20px 44px rgba(0, 96, 112, .38)
        }

        .step-ico-wrap svg {
            width: 27px;
            height: 27px;
            stroke: #fff;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .step-lbl {
            font-size: .66rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--tl);
            margin-bottom: 6px
        }

        .step-ttl {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 8px
        }

        .step-desc {
            font-size: .84rem;
            color: rgba(255, 255, 255, .44);
            line-height: 1.7
        }

        /* SERVICE REQUEST SECTION */
        .sr-section {
            padding: 84px 0;
            background: var(--bg);
            position: relative;
            z-index: 1
        }

        .sr-head {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 28px 60px;
            text-align: center
        }

        .sr-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 10px
        }

        .sr-eyebrow::before {
            content: "";
            width: 20px;
            height: 2px;
            background: var(--grad);
            border-radius: 1px
        }

        .sr-head h2 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.8rem, 3.8vw, 2.9rem);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -.028em;
            color: var(--tx);
            margin-bottom: 12px
        }

        .sr-head h2 span {
            background: var(--grad135);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent
        }

        .sr-head p {
            font-size: .97rem;
            color: var(--mt);
            line-height: 1.72;
            max-width: 500px;
            margin: 0 auto
        }

        .sr-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 28px
        }

        .sr-card {
            background: #fff;
            border-radius: 26px;
            padding: 40px 34px 34px;
            border: 1.5px solid rgba(0, 179, 169, .14);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform .42s var(--eb), box-shadow .42s, border-color .3s;
            box-shadow: var(--sh-sm);
            display: flex;
            flex-direction: column;
            gap: 0;
            -webkit-tap-highlight-color: transparent;
            outline: none
        }

        .sr-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--grad);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .48s var(--ex)
        }

        .sr-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 179, 169, .03) 0%, transparent 65%);
            opacity: 0;
            transition: opacity .3s;
            pointer-events: none
        }

        .sr-card:hover,
        .sr-card:focus {
            transform: translateY(-11px) scale(1.018);
            box-shadow: 0 32px 64px rgba(0, 70, 90, .14);
            border-color: rgba(0, 179, 169, .4)
        }

        .sr-card:hover::before,
        .sr-card:focus::before {
            transform: scaleX(1)
        }

        .sr-card:hover::after,
        .sr-card:focus::after {
            opacity: 1
        }

        .sr-card--primary {
            background: linear-gradient(148deg, #004e5c 0%, #006878 45%, #00b3a9 100%);
            border-color: transparent
        }

        .sr-card--primary::before {
            background: linear-gradient(90deg, rgba(255, 255, 255, .28), rgba(255, 255, 255, .1), rgba(255, 255, 255, .28))
        }

        .sr-card--primary:hover,
        .sr-card--primary:focus {
            box-shadow: 0 32px 64px rgba(0, 96, 112, .38)
        }

        .sr-bg-n {
            position: absolute;
            bottom: -16px;
            right: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 7.5rem;
            font-weight: 800;
            line-height: 1;
            user-select: none;
            pointer-events: none;
            color: rgba(0, 179, 169, .04);
            transition: color .42s, transform .42s var(--eb)
        }

        .sr-card:hover .sr-bg-n,
        .sr-card:focus .sr-bg-n {
            color: rgba(0, 179, 169, .1);
            transform: translateY(-6px)
        }

        .sr-card--primary .sr-bg-n {
            color: rgba(255, 255, 255, .05)
        }

        .sr-card--primary:hover .sr-bg-n,
        .sr-card--primary:focus .sr-bg-n {
            color: rgba(255, 255, 255, .1)
        }

        .sr-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Space Mono', monospace;
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--teal);
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: var(--r-pill);
            padding: 4px 12px;
            margin-bottom: 22px
        }

        .sr-card--primary .sr-tag {
            color: rgba(255, 255, 255, .92);
            background: rgba(255, 255, 255, .14);
            border-color: rgba(255, 255, 255, .24)
        }

        .sr-ico {
            width: 62px;
            height: 62px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            background: linear-gradient(135deg, rgba(0, 78, 92, .1), rgba(0, 179, 169, .2));
            transition: transform .38s var(--eb), box-shadow .32s
        }

        .sr-card--primary .sr-ico {
            background: rgba(255, 255, 255, .16)
        }

        .sr-card:hover .sr-ico,
        .sr-card:focus .sr-ico {
            transform: scale(1.14) rotate(-7deg);
            box-shadow: 0 10px 28px rgba(0, 96, 112, .26)
        }

        .sr-ico svg {
            width: 26px;
            height: 26px;
            stroke: #00a899;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .sr-card--primary .sr-ico svg {
            stroke: rgba(255, 255, 255, .96)
        }

        .sr-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.16rem;
            font-weight: 800;
            color: var(--tx);
            margin-bottom: 10px;
            letter-spacing: -.01em;
            line-height: 1.2
        }

        .sr-card--primary h3 {
            color: #fff
        }

        .sr-card p {
            font-size: .87rem;
            color: var(--mt);
            line-height: 1.73;
            flex: 1;
            margin-bottom: 26px
        }

        .sr-card--primary p {
            color: rgba(255, 255, 255, .72)
        }

        .sr-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .82rem;
            font-weight: 700;
            color: var(--td);
            transition: gap .28s var(--ex), color .22s;
            margin-top: auto
        }

        .sr-card--primary .sr-cta {
            color: rgba(255, 255, 255, .92)
        }

        .sr-cta svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .28s var(--ex)
        }

        .sr-card:hover .sr-cta,
        .sr-card:focus .sr-cta {
            gap: 14px
        }

        .sr-card:hover .sr-cta svg,
        .sr-card:focus .sr-cta svg {
            transform: translateX(4px)
        }

        /* MODAL SYSTEM */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(5, 8, 18, 0);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            visibility: hidden;
            pointer-events: none;
            transition: background .48s ease, backdrop-filter .48s ease, visibility .48s ease
        }

        .modal-backdrop.open {
            background: rgba(5, 8, 18, .82);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            visibility: visible;
            pointer-events: all
        }

        .modal-box {
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 60px 120px rgba(0, 0, 0, .3), 0 0 0 1px rgba(0, 179, 169, .1);
            transform: scale(.86) translateY(44px) rotateX(8deg);
            opacity: 0;
            transform-origin: center bottom;
            transition: transform .52s var(--eb), opacity .42s ease;
            max-height: 90vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 179, 169, .3) transparent;
            width: 100%
        }

        .modal-box::-webkit-scrollbar {
            width: 5px
        }

        .modal-box::-webkit-scrollbar-track {
            background: transparent
        }

        .modal-box::-webkit-scrollbar-thumb {
            background: rgba(0, 179, 169, .3);
            border-radius: 3px
        }

        .modal-backdrop.open .modal-box {
            transform: scale(1) translateY(0) rotateX(0);
            opacity: 1
        }

        .modal-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #004e5c, #00b3a9, #00ddd0, #00b3a9, #004e5c);
            background-size: 200% 100%;
            animation: barFlow 3s linear infinite;
            z-index: 5
        }

        .modal-hdr {
            padding: 36px 40px 28px;
            background: linear-gradient(135deg, #004e5c 0%, #00b3a9 100%);
            position: relative;
            overflow: hidden
        }

        .modal-hdr::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            top: -80px;
            right: -70px;
            pointer-events: none
        }

        .modal-hdr::after {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            bottom: -40px;
            left: 30px;
            pointer-events: none
        }

        .modal-hdr-inner {
            position: relative;
            z-index: 1
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 5px;
            letter-spacing: -.015em
        }

        .modal-hdr p {
            color: rgba(255, 255, 255, .7);
            font-size: .88rem;
            margin: 0
        }

        .modal-close {
            position: absolute;
            top: 16px;
            right: 18px;
            z-index: 10;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            line-height: 1;
            transition: background .22s, transform .34s var(--eb)
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, .36);
            transform: rotate(90deg) scale(1.12)
        }

        .modal-body {
            padding: 32px 40px 40px
        }

        .form-stepper {
            display: flex;
            align-items: center;
            margin-bottom: 32px
        }

        .fstep {
            display: flex;
            align-items: center;
            flex: 1;
            position: relative
        }

        .fstep-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #e8f4f3;
            border: 5px solid #c5dfe0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: .8rem;
            font-weight: 800;
            color: #9ab;
            transition: all .35s var(--eb);
            flex-shrink: 0
        }

        .fstep.active .fstep-ico {
            background: var(--grad135);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 16px rgba(0, 96, 112, .3);
            transform: scale(1.1)
        }

        .fstep.done .fstep-ico {
            background: var(--teal);
            border-color: var(--teal);
            color: #fff
        }

        .fstep-bar {
            flex: 1;
            height: 2px;
            background: #e8f4f3;
            margin: 0 8px;
            border-radius: 1px;
            position: relative;
            overflow: hidden
        }

        .fstep-bar::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--grad);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .5s var(--ex)
        }

        .fstep.done .fstep-bar::after {
            transform: scaleX(1)
        }

        .fstep-lbl {
            position: absolute;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9ab;
            white-space: nowrap
        }

        .fstep.active .fstep-lbl {
            color: var(--teal)
        }

        .fsec-label {
            font-size: .67rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--teal);
            margin: 28px 0 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e8f4f3;
            display: flex;
            align-items: center;
            gap: 9px
        }

        .fsec-label::before {
            content: "";
            width: 16px;
            height: 2px;
            background: var(--grad);
            border-radius: 1px
        }

        .f-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px
        }

        .f-full {
            grid-column: span 2
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #4a5568;
            font-size: .85rem;
            letter-spacing: .01em;
            transition: color .25s
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid var(--bdr);
            border-radius: var(--r-sm);
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            color: var(--tx);
            background: #fafbfc;
            transition: border-color .28s, box-shadow .28s, background .28s, transform .2s var(--eb)
        }

        input::placeholder,
        textarea::placeholder {
            color: #b0bec5
        }

        input:not(:focus):hover,
        select:not(:focus):hover,
        textarea:not(:focus):hover {
            border-color: rgba(0, 179, 169, .4);
            background: #fff
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--teal);
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 179, 169, .1);
            transform: translateY(-1px)
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2300b3a9' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px
        }

        textarea {
            resize: vertical;
            min-height: 84px
        }

        .fw {
            position: relative
        }

        .char-ct {
            position: absolute;
            bottom: 9px;
            right: 12px;
            font-size: .66rem;
            color: #b0bec5;
            pointer-events: none;
            transition: color .25s
        }

        .form-legend {
            font-size: .75rem;
            color: #9aabb8;
            margin: 0 0 22px
        }

        .form-legend span {
            color: var(--ember)
        }

        .file-zone {
            border: 2px dashed rgba(0, 179, 169, .3);
            border-radius: var(--r-md);
            padding: 22px 18px;
            background: rgba(0, 179, 169, .02);
            text-align: center;
            transition: border-color .28s, background .28s
        }

        .file-zone:hover {
            border-color: var(--teal);
            background: rgba(0, 179, 169, .05)
        }

        .file-zone__ico {
            font-size: 1.8rem;
            margin-bottom: 7px
        }

        .file-zone__lbl {
            font-size: .82rem;
            color: var(--mt);
            margin-bottom: 12px;
            line-height: 1.55
        }

        .file-zone__lbl strong {
            color: var(--td)
        }

        #file-upload-container {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-top: 10px
        }

        .file-input-group {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .file-input-group input[type=file] {
            padding: 7px;
            border: 1.5px solid var(--bdr);
            border-radius: var(--r-sm);
            width: 100%;
            background: #fff;
            font-size: .82rem
        }

        .remove-file {
            background: #ff5252;
            color: white;
            border: none;
            border-radius: var(--r-sm);
            padding: 6px 13px;
            cursor: pointer;
            font-size: .78rem;
            font-weight: 700;
            transition: opacity .2s, transform .2s;
            flex-shrink: 0
        }

        .remove-file:hover {
            opacity: .85;
            transform: scale(1.05)
        }

        .add-file-btn {
            background: var(--grad);
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: var(--r-sm);
            cursor: pointer;
            font-size: .82rem;
            font-weight: 700;
            margin-top: 9px;
            transition: opacity .22s, transform .22s var(--eb), box-shadow .22s;
            display: inline-flex;
            align-items: center;
            gap: 6px
        }

        .add-file-btn:hover {
            opacity: .9;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 179, 169, .28)
        }

        .btn-submit {
            background: var(--grad135);
            color: white;
            border: none;
            padding: 15px 28px;
            border-radius: var(--r-md);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .96rem;
            cursor: pointer;
            letter-spacing: .03em;
            transition: transform .28s var(--eb), box-shadow .28s;
            margin-top: 22px;
            width: 100%;
            position: relative;
            overflow: hidden
        }

        .btn-submit::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .22), transparent);
            transform: translateX(-100%);
            transition: transform .6s ease
        }

        .btn-submit:hover::before {
            transform: translateX(100%)
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: var(--sh-teal)
        }

        .btn-submit:active {
            transform: translateY(-1px)
        }

        .error-toast {
            display: none;
            background: rgba(232, 97, 42, .1);
            border: 1px solid rgba(232, 97, 42, .3);
            border-radius: var(--r-sm);
            padding: 12px 16px;
            font-size: .85rem;
            color: #c8370d;
            font-weight: 500;
            margin-bottom: 16px;
            line-height: 1.5
        }

        .error-toast.show {
            display: block
        }

        /* ══════════════════════════════════════════
           TRACK MODAL — FULL STEP-BY-STEP TRACKER
           ══════════════════════════════════════════ */
        #trackModal .modal-box {
            max-width: 580px
        }

        /* Search bar */
        .track-search {
            display: flex;
            gap: 10px;
            margin-bottom: 24px
        }

        .track-search input {
            flex: 1;
            border-radius: var(--r-md);
            padding: 13px 18px;
            font-size: .95rem
        }

        .track-btn-search {
            background: var(--grad135);
            color: #fff;
            border: none;
            border-radius: var(--r-md);
            padding: 13px 22px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .88rem;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: transform .25s var(--eb), box-shadow .25s;
            flex-shrink: 0
        }

        .track-btn-search svg {
            width: 15px;
            height: 15px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .track-btn-search:hover {
            transform: translateY(-2px);
            box-shadow: var(--sh-teal)
        }

        .track-btn-search:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none
        }

        /* Track result area */
        .track-result {
            display: none
        }

        .track-result.show {
            display: block;
            animation: fadeUp .5s var(--ex) forwards;
            opacity: 0
        }

        /* Not found state */
        .track-not-found {
            text-align: center;
            padding: 28px 0
        }

        .track-not-found__ico {
            font-size: 2.8rem;
            margin-bottom: 12px;
            display: block
        }

        .track-not-found h4 {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--tx);
            margin-bottom: 8px
        }

        .track-not-found p {
            font-size: .88rem;
            color: var(--mt);
            line-height: 1.65
        }

        /* Ticket info card */
        .trk-card {
            background: linear-gradient(135deg, #f4f9fb, #eef5f7);
            border: 1.5px solid rgba(0, 179, 169, .2);
            border-radius: var(--r-lg);
            padding: 20px 22px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden
        }

        .trk-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--grad)
        }

        .trk-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px
        }

        .trk-tid {
            font-family: 'Space Mono', monospace;
            font-size: .98rem;
            font-weight: 700;
            background: var(--grad135);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: .04em
        }

        .trk-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: var(--r-pill);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        .trk-badge--open {
            background: rgba(0, 179, 169, .1);
            color: #006070;
            border: 1px solid rgba(0, 179, 169, .25)
        }

        .trk-badge--resolved {
            background: rgba(37, 211, 102, .1);
            color: #1a6e3c;
            border: 1px solid rgba(37, 211, 102, .25)
        }

        .trk-badge--dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0
        }

        .trk-badge--open .trk-badge--dot {
            background: var(--teal);
            animation: bk 2s infinite
        }

        .trk-badge--resolved .trk-badge--dot {
            background: #25D366
        }

        .trk-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 16px
        }

        .trk-meta-item {
            font-size: .8rem
        }

        .trk-meta-item .lbl {
            color: var(--mt);
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            display: block;
            margin-bottom: 2px
        }

        .trk-meta-item .val {
            color: var(--tx);
            font-weight: 600;
            font-size: .85rem
        }

        /* Step-by-step progress */
        .trk-steps {
            position: relative;
            padding-left: 28px
        }

        .trk-steps-title {
            font-family: 'Syne', sans-serif;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .trk-steps-title::before {
            content: "";
            width: 16px;
            height: 2px;
            background: var(--grad);
            border-radius: 1px
        }

        /* Vertical timeline line */
        .trk-steps::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--teal), rgba(0, 179, 169, .1));
            border-radius: 1px
        }

        /* Each step row */
        .trk-step {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 20px;
            position: relative;
            padding-left: 4px
        }

        .trk-step:last-child {
            margin-bottom: 0
        }

        /* Step circle on the timeline */
        .trk-step__dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
            margin-left: -10px;
            transition: transform .3s var(--eb)
        }

        .trk-step--done .trk-step__dot {
            background: var(--grad135);
            box-shadow: 0 4px 12px rgba(0, 96, 112, .28)
        }

        .trk-step--active .trk-step__dot {
            background: #fff;
            border: 2px solid var(--teal);
            box-shadow: 0 0 0 4px rgba(0, 179, 169, .15);
            animation: activePulse 2s ease-in-out infinite
        }

        .trk-step--pending .trk-step__dot {
            background: #e8f0f3;
            border: 2px solid #c5d8e0
        }

        @keyframes activePulse {

            0%,
            100% {
                box-shadow: 0 0 0 4px rgba(0, 179, 169, .15)
            }

            50% {
                box-shadow: 0 0 0 8px rgba(0, 179, 169, .07)
            }
        }

        .trk-step__dot svg {
            width: 11px;
            height: 11px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .trk-step--active .trk-step__dot svg {
            stroke: var(--teal)
        }

        .trk-step--pending .trk-step__dot svg {
            stroke: #9ab
        }

        /* Step content */
        .trk-step__body {
            flex: 1;
            padding-top: 1px
        }

        .trk-step__title {
            font-family: 'Syne', sans-serif;
            font-size: .92rem;
            font-weight: 800;
            color: var(--tx);
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap
        }

        .trk-step--pending .trk-step__title {
            color: #9aabb8
        }

        .trk-step__done-tag {
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            background: rgba(0, 179, 169, .1);
            color: var(--td);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: var(--r-pill);
            padding: 2px 8px
        }

        .trk-step__active-tag {
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            background: rgba(0, 179, 169, .12);
            color: var(--td);
            border: 1px solid rgba(0, 179, 169, .3);
            border-radius: var(--r-pill);
            padding: 2px 8px;
            animation: bk 2s infinite
        }

        .trk-step__desc {
            font-size: .82rem;
            color: var(--mt);
            line-height: 1.6;
            margin-bottom: 4px
        }

        .trk-step__time {
            font-size: .72rem;
            color: var(--teal);
            font-weight: 600;
            font-family: 'Space Mono', monospace
        }

        .trk-step__engineer {
            font-size: .78rem;
            color: #006070;
            font-weight: 600;
            margin-top: 3px;
            background: rgba(0, 179, 169, .06);
            border: 1px solid rgba(0, 179, 169, .15);
            border-radius: 6px;
            padding: 4px 9px;
            display: inline-block
        }

        /* Tip at bottom */
        .track-tip {
            margin-top: 22px;
            background: rgba(0, 179, 169, .04);
            border: 1px solid rgba(0, 179, 169, .14);
            border-radius: var(--r-md);
            padding: 16px
        }

        .track-tip strong {
            font-family: 'Syne', sans-serif;
            font-size: .88rem;
            color: var(--td);
            display: block;
            margin-bottom: 7px
        }

        .track-tip p {
            font-size: .8rem;
            color: var(--mt);
            line-height: 1.65;
            margin-bottom: 10px
        }

        .track-tip a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .8rem;
            font-weight: 700;
            color: var(--td);
            text-decoration: none;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: var(--r-pill);
            padding: 6px 14px;
            transition: background .22s, transform .22s var(--eb)
        }

        .track-tip a:hover {
            background: rgba(0, 179, 169, .2);
            transform: translateY(-1px)
        }

        /* LOG MODAL */
        #logModal .modal-box {
            max-width: 700px
        }

        /* SUCCESS MODAL */
        #successModal .modal-box {
            max-width: 520px;
            text-align: center
        }

        .success-body {
            padding: 50px 44px 44px;
            position: relative;
            z-index: 1
        }

        .s-deco1,
        .s-deco2 {
            position: absolute;
            border-radius: 50%;
            pointer-events: none
        }

        .s-deco1 {
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(0, 179, 169, .08), transparent 70%);
            top: -90px;
            right: -80px
        }

        .s-deco2 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 96, 112, .06), transparent 70%);
            bottom: -60px;
            left: -60px
        }

        .s-ico-wrap {
            position: relative;
            width: 96px;
            height: 96px;
            margin: 0 auto 28px
        }

        .sring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2.5px solid rgba(0, 179, 169, .26);
            animation: sringExp 2.3s ease-out .3s infinite
        }

        .sring.r2 {
            animation-delay: .65s
        }

        @keyframes sringExp {
            0% {
                transform: scale(1);
                opacity: .85
            }

            100% {
                transform: scale(2.1);
                opacity: 0
            }
        }

        .s-ico {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: var(--grad135);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 22px 52px rgba(0, 96, 112, .36), 0 0 0 8px rgba(0, 179, 169, .1);
            position: relative;
            animation: icoBounce .7s cubic-bezier(.34, 1.56, .64, 1) .25s both
        }

        @keyframes icoBounce {
            0% {
                transform: scale(0) rotate(-28deg);
                opacity: 0
            }

            60% {
                transform: scale(1.12) rotate(4deg)
            }

            100% {
                transform: scale(1) rotate(0);
                opacity: 1
            }
        }

        .s-ico svg {
            width: 42px;
            height: 42px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .check-draw {
            stroke-dasharray: 44;
            stroke-dashoffset: 44;
            animation: drawChk .52s ease .92s forwards
        }

        @keyframes drawChk {
            to {
                stroke-dashoffset: 0
            }
        }

        #successModal h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--tx);
            margin-bottom: 8px;
            letter-spacing: -.025em
        }

        #successModal .s-intro {
            font-size: .93rem;
            color: var(--mt);
            line-height: 1.7;
            margin-bottom: 4px
        }

        .tid-box {
            background: linear-gradient(135deg, #f4f9fb, #eef5f7);
            border: 1.5px solid rgba(0, 179, 169, .22);
            border-radius: 16px;
            padding: 18px 20px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: relative;
            overflow: hidden;
            transition: border-color .3s, box-shadow .3s
        }

        .tid-box:hover {
            border-color: rgba(0, 179, 169, .48);
            box-shadow: 0 4px 22px rgba(0, 179, 169, .12)
        }

        .tid-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--grad)
        }

        .tid-inner {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 3px
        }

        .tid-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--mt)
        }

        .tid-value {
            font-family: 'Space Mono', monospace;
            font-size: 1.05rem;
            font-weight: 700;
            background: var(--grad135);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: .04em
        }

        .copy-btn {
            background: rgba(0, 179, 169, .12);
            border: 1.5px solid rgba(0, 179, 169, .3);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: .72rem;
            font-weight: 700;
            color: var(--td);
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background .22s, transform .22s var(--eb), border-color .22s, box-shadow .22s
        }

        .copy-btn:hover {
            background: rgba(0, 179, 169, .22);
            transform: scale(1.08);
            border-color: var(--teal);
            box-shadow: 0 4px 14px rgba(0, 179, 169, .2)
        }

        .copy-btn svg {
            width: 12px;
            height: 12px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .s-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 8px
        }

        .wa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #1aad3c, #25D366);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 15px 24px;
            width: 100%;
            font-family: 'Syne', sans-serif;
            font-size: .94rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 6px 24px rgba(37, 211, 102, .25);
            transition: transform .3s var(--eb), box-shadow .3s;
            position: relative;
            overflow: hidden
        }

        .wa-btn::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .2), transparent);
            transform: translateX(-100%);
            transition: transform .55s
        }

        .wa-btn:hover::after {
            transform: translateX(100%)
        }

        .wa-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(37, 211, 102, .38)
        }

        .wa-btn svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0
        }

        .cls-btn {
            background: transparent;
            color: var(--mt);
            border: 1.5px solid #e2ecf3;
            border-radius: 14px;
            padding: 13px 24px;
            width: 100%;
            font-family: 'Syne', sans-serif;
            font-size: .87rem;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .22s, color .22s, background .22s, transform .22s var(--eb)
        }

        .cls-btn:hover {
            border-color: var(--teal);
            color: var(--td);
            background: rgba(0, 179, 169, .04);
            transform: translateY(-1px)
        }

        .s-note {
            font-size: .73rem;
            color: #94a3b0;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #f0f4f6;
            line-height: 1.65
        }

        /* FABS + BTT */
        .fabs {
            position: fixed;
            bottom: 28px;
            left: 28px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 12px
        }

        .fab {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            color: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .2);
            text-decoration: none;
            position: relative;
            transition: transform .3s var(--eb), box-shadow .3s
        }

        .fab::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: inherit;
            z-index: -1;
            animation: fabPulse 2.8s ease-out infinite
        }

        @keyframes fabPulse {
            0% {
                transform: scale(1);
                opacity: .5
            }

            70% {
                transform: scale(1.68);
                opacity: 0
            }

            100% {
                transform: scale(1.68);
                opacity: 0
            }
        }

        .fab:hover {
            transform: scale(1.13) translateY(-3px)
        }

        .fab svg {
            width: 24px;
            height: 24px
        }

        .fab.wa {
            background: #25D366
        }

        .fab.ml {
            background: #EA4335
        }

        .btt {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1000;
            width: 46px;
            height: 46px;
            background: var(--grad);
            color: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            cursor: pointer;
            box-shadow: var(--sh-teal);
            opacity: 0;
            visibility: hidden;
            transform: translateY(14px) scale(.85);
            transition: opacity .4s, visibility .4s, transform .4s var(--eb), box-shadow .3s
        }

        .btt.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1)
        }

        .btt:hover {
            transform: translateY(-6px) scale(1.12);
            box-shadow: 0 18px 36px rgba(0, 179, 169, .48)
        }

        /* SCROLL REVEAL */
        .rv {
            opacity: 0;
            transform: translateY(36px);
            transition: opacity .9s var(--ex), transform .9s var(--ex)
        }

        .rvs {
            opacity: 0;
            transform: scale(.92) translateY(18px);
            transition: opacity .85s var(--ex), transform .85s var(--ex)
        }

        .rvs:nth-child(2) {
            transition-delay: .09s
        }

        .rvs:nth-child(3) {
            transition-delay: .18s
        }

        .rv.in,
        .rvs.in {
            opacity: 1;
            transform: none
        }

        /* RESPONSIVE */
        @media(max-width:1024px) {
            .nav-links {
                position: fixed;
                top: 0;
                right: 0;
                width: 300px;
                max-width: 80%;
                height: 100vh;
                background: var(--card-bg);
                box-shadow: -5px 0 25px rgba(0, 0, 0, .1);
                flex-direction: column;
                align-items: flex-start;
                justify-content: flex-start;
                padding-top: 100px;
                transform: translateX(100%);
                transition: transform .4s ease
            }

            .nav-links.nav-active {
                transform: translateX(0)
            }

            .nav-links li {
                width: 100%;
                height: auto
            }

            .nav-links a {
                height: 55px;
                width: 100%;
                padding: 0 16px
            }

            .dropdown-menu {
                position: static;
                box-shadow: none;
                min-width: 100%;
                padding: 0;
                background: #f9f9f9;
                display: none;
                opacity: 1;
                visibility: visible;
                border-top: none;
                transform: none
            }

            li.has-dropdown.open>.dropdown-menu {
                display: block
            }

            .dropdown-menu a {
                padding-left: 50px
            }

            .nav-cta-button {
                margin: 20px 30px;
                text-align: center;
                display: inline-block;
                width: calc(100% - 60px)
            }

            .hamburger-menu {
                display: flex
            }

            .hamburger-menu.active span:nth-child(1) {
                transform: rotate(45deg) translate(7px, 7px)
            }

            .hamburger-menu.active span:nth-child(2) {
                opacity: 0
            }

            .hamburger-menu.active span:nth-child(3) {
                transform: rotate(-45deg) translate(7px, -7px)
            }
        }

        @media(max-width:900px) {

            .ch-grid,
            .sr-cards {
                grid-template-columns: 1fr
            }

            .steps-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px
            }

            .step-item:not(:last-child)::after {
                display: none
            }
        }

        @media(max-width:768px) {
            .f-grid {
                grid-template-columns: 1fr
            }

            .f-full {
                grid-column: span 1
            }

            .modal-hdr,
            .modal-body {
                padding: 22px
            }

            .success-body {
                padding: 32px 22px 28px
            }

            .sr-head,
            .sr-cards {
                padding: 0 16px
            }

            .sr-head {
                padding-bottom: 40px
            }

            .trk-meta {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:500px) {
            .steps-grid {
                grid-template-columns: 1fr
            }

            .hero-stats {
                gap: 22px
            }

            .tid-value {
                font-size: .88rem
            }

            .track-search {
                flex-direction: column
            }
        }
         /* =============================================
           CURSOR GLOW
        ============================================= */
        #cursorGlow{
            position: fixed;
            width: 440px;
            height: 440px;
            background: radial-gradient(circle, rgba(10, 128, 124, 0.12) 0%, transparent 65%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9997;
            transform: translate(-50%, -50%);
            will-change: left, top;
            transition: left .1s ease, top .1s ease;
        }
    </style>
</head>

<body>

    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div id="cursorGlow"></div>

    <!-- SUCCESS MODAL -->
    <div class="modal-backdrop" id="successModal" role="dialog" aria-modal="true" aria-label="Ticket Registered">
        <div class="modal-box">
            <div class="s-deco1"></div>
            <div class="s-deco2"></div>
            <div class="success-body">
                <div class="s-ico-wrap">
                    <div class="sring"></div>
                    <div class="sring r2"></div>
                    <div class="s-ico">
                        <svg viewBox="0 0 24 24">
                            <polyline class="check-draw" points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                </div>
                <h2>Ticket Registered!</h2>
                <p class="s-intro">Your service request has been received.<br>Confirmation sent to&nbsp;<strong id="sEmailDisplay"></strong>.</p>
                <div class="tid-box">
                    <div class="tid-inner">
                        <div class="tid-label">Your Ticket ID</div>
                        <div class="tid-value" id="ticketIdDisplay"></div>
                    </div>
                    <button class="copy-btn" onclick="copyTicketId()">
                        <svg viewBox="0 0 24 24">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Copy
                    </button>
                </div>
                <div class="s-actions">
                    <a href="#" id="successWaLink" target="_blank" rel="noopener noreferrer" class="wa-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 12c0 1.77.46 3.45 1.28 4.92L2 22l5.25-1.38c1.41.79 3.02 1.25 4.79 1.25h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.44 13.38c-.28-.14-1.66-.82-1.92-.91-.26-.1-.45-.14-.64.14-.19.28-.73.91-.89 1.1-.16.19-.32.21-.6.07-.28-.14-1.18-.43-2.25-1.39-.83-.75-1.39-1.66-1.55-1.95-.16-.28-.02-.43.12-.57.13-.13.28-.32.42-.48.14-.16.19-.28.28-.47.1-.19.05-.36-.02-.51-.07-.14-.64-1.54-.87-2.11-.23-.57-.47-.49-.64-.5-.17-.01-.36-.01-.54-.01-.18 0-.47.07-.73.35-.26.28-.99.97-.99 2.37 0 1.4.99 2.75 1.15 2.94.16.19 1.99 3.04 4.83 4.25 2.84 1.2 2.84.81 3.36.75.52-.06 1.66-.68 1.89-1.34.24-.66.24-1.22.16-1.34-.06-.12-.24-.2-.52-.34z" />
                        </svg>
                        Send Details via WhatsApp
                    </a>
                    <button class="cls-btn" onclick="closeModal('successModal')">Close &amp; Return to Page</button>
                </div>
                <p class="s-note">&#128231; Confirmation sent to your email and to <strong>guru123tg@gmail.com</strong>. Save your Ticket ID for any follow-up.</p>
            </div>
        </div>
    </div>

    <!-- LOG TICKET MODAL -->
    <div class="modal-backdrop" id="logModal" role="dialog" aria-modal="true" aria-label="Log New Service Ticket">
        <div class="modal-box">
            <div class="modal-hdr">
                <button class="modal-close" onclick="closeModal('logModal')" aria-label="Close">&times;</button>
                <div class="modal-hdr-inner">
                    <h3>&#128221; Log New Ticket</h3>
                    <p>Fill in the details — we'll register your service request instantly.</p>
                </div>
            </div>
            <div class="modal-body">
                <p class="form-legend"><span>*</span> Required fields</p>
                <div class="error-toast" id="modalErrorToast"></div>
                <div class="form-stepper" id="formStepper">
                    <div class="fstep active">
                        <div class="fstep-ico">1</div>
                        <div class="fstep-bar"></div>
                        <div class="fstep-lbl">Service</div>
                    </div>
                    <div class="fstep">
                        <div class="fstep-ico">2</div>
                        <div class="fstep-bar"></div>
                        <div class="fstep-lbl">Contact</div>
                    </div>
                    <div class="fstep">
                        <div class="fstep-ico">3</div>
                        <div class="fstep-bar"></div>
                        <div class="fstep-lbl">Asset</div>
                    </div>
                    <div class="fstep">
                        <div class="fstep-ico">4</div>
                        <div class="fstep-bar" style="display:none"></div>
                        <div class="fstep-lbl">Issue</div>
                    </div>
                </div>
                <form action="sendlogservice.php" method="POST" enctype="multipart/form-data" id="ticketForm">
                    <div class="fsec-label">Service Type</div>
                    <div class="f-grid">
                        <div class="f-full">
                            <label for="segment">Service Segment <span style="color:var(--ember)">*</span></label>
                            <select name="segment" id="segment" required onchange="updateStepper(1)">
                                <option value="" disabled selected>Select Service Type</option>
                                <option value="MPS">Managed Print Service (MPS)</option>
                                <option value="DAAS">Device as a Service (DaaS)</option>
                                <option value="AMC">Annual Maintenance (AMC)</option>
                                <option value="OTS">One Time Service / Hardware Service</option>
                            </select>
                        </div>
                    </div>
                    <div class="fsec-label">Contact Information</div>
                    <div class="f-grid">
                        <div>
                            <label for="name">Contact Name <span style="color:var(--ember)">*</span></label>
                            <input type="text" name="name" id="name" placeholder="e.g. John Doe" required oninput="updateStepper(2)">
                        </div>
                        <div>
                            <label for="phone">Phone Number <span style="color:var(--ember)">*</span></label>
                            <input type="tel" name="phone" id="phone" placeholder="+91 9876543210" required>
                        </div>
                        <div class="f-full">
                            <label for="email">Email Address <span style="color:var(--ember)">*</span></label>
                            <input type="email" name="email" id="email" placeholder="john@company.com" required>
                        </div>
                        <div class="f-full">
                            <label for="address">Location / Address <span style="color:var(--ember)">*</span></label>
                            <textarea name="address" id="address" rows="2" placeholder="Building, Street, Area, City" required></textarea>
                        </div>
                    </div>
                    <div class="fsec-label">Asset Details</div>
                    <div class="f-grid">
                        <div>
                            <label for="brand">Brand <span style="color:var(--ember)">*</span></label>
                            <input type="text" name="brand" id="brand" placeholder="e.g. HP, Dell, Canon" required oninput="updateStepper(3)">
                        </div>
                        <div>
                            <label for="model">Product Model <span style="color:var(--ember)">*</span></label>
                            <input type="text" name="model" id="model" placeholder="e.g. LaserJet 1020" required>
                        </div>
                        <div class="f-full">
                            <label for="serial">Serial Number <span style="color:var(--ember)">*</span></label>
                            <input type="text" name="serial" id="serial" placeholder="Asset Serial No." required>
                        </div>
                    </div>
                    <div class="fsec-label">Issue Details</div>
                    <div class="f-grid">
                        <div class="f-full">
                            <label for="description">Issue Description <span style="color:var(--ember)">*</span></label>
                            <div class="fw">
                                <textarea name="description" id="description" rows="4" placeholder="Describe the problem in detail..." required maxlength="800" oninput="charCount(this,'descCt');updateStepper(4)"></textarea>
                                <span class="char-ct" id="descCt">0 / 800</span>
                            </div>
                        </div>
                        <div class="f-full">
                            <label for="remarks">Remarks <span style="font-weight:400;color:#9aabb8">(Optional)</span></label>
                            <div class="fw">
                                <textarea name="remarks" id="remarks" rows="2" placeholder="Special instructions, preferred time, etc." maxlength="400" oninput="charCount(this,'remCt')"></textarea>
                                <span class="char-ct" id="remCt">0 / 400</span>
                            </div>
                        </div>
                    </div>
                    <div class="fsec-label" style="margin-top:18px">
                        Attachments <span style="font-weight:400;color:#9aabb8;text-transform:none;font-size:.72rem;letter-spacing:0">(Optional)</span>
                    </div>
                    <div class="file-zone">
                        <div class="file-zone__ico">&#128206;</div>
                        <div class="file-zone__lbl">Attach images, PDFs, or documents<br><strong>JPG, PNG, PDF, DOC, DOCX</strong> accepted</div>
                        <div id="file-upload-container"></div>
                        <button type="button" id="add-file-btn" class="add-file-btn">&#65291; Add File</button>
                    </div>
                    <button type="submit" name="submit_ticket" class="btn-submit" id="submitBtn">
                        &#128203; Register Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════
         TRACK TICKET MODAL — FULL TRACKING UI
    ══════════════════════════════════════════ -->
    <div class="modal-backdrop" id="trackModal" role="dialog" aria-modal="true" aria-label="Track Ticket">
        <div class="modal-box">
            <div class="modal-hdr">
                <button class="modal-close" onclick="closeModal('trackModal')" aria-label="Close">&times;</button>
                <div class="modal-hdr-inner">
                    <h3>&#128269; Track Your Ticket</h3>
                    <p>Enter your Ticket ID to see real-time step-by-step status.</p>
                </div>
            </div>
            <div class="modal-body">

                <!-- Search bar -->
                <div class="track-search">
                    <input type="text" id="trackTicketInput"
                        placeholder="e.g. ACE/MPS/TCID000001"
                        onkeydown="if(event.key==='Enter'){event.preventDefault();doTrack()}">
                    <button class="track-btn-search" id="trackSearchBtn" onclick="doTrack()">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        Check
                    </button>
                </div>

                <!-- Dynamic result area -->
                <div class="track-result" id="trackResult"></div>

                <!-- Bottom tip -->
                <div class="track-tip">
                    <strong>&#128233; Didn't receive a Ticket ID?</strong>
                    <p>Check your spam folder, or contact us directly and we'll look it up by phone or email.</p>
                    <a href="tel:+919092474751">&#128222; Call +91 9092474751</a>
                </div>

            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav id="main-nav">
        <a href="index.php" class="nav-logo">
            <img src="images/Logo%20V2.png" alt="Ark Canton Logo"
                onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:1.4rem;font-weight:800;background:linear-gradient(90deg,#006070,#00b3a9);-webkit-background-clip:text;background-clip:text;color:transparent;\'>ARK CANTON</span>'">
        </a>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="about-us.php">About Us</a></li>
            <li class="has-dropdown">
                <a href="services.php">Services <i data-feather="chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="services.php#mps">Managed Print Service</a></li>
                    <li><a href="services.php#daas">Device As a Service</a></li>
                    <li><a href="services.php#amc">Annual Maintenance Contract</a></li>
                    <li><a href="services.php#adoption">Adoption</a></li>
                    <li><a href="services.php#hardware">Hardware Service</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="products.php">Products <i data-feather="chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="products.php#laptops-desktops">Laptop &amp; Desktop</a></li>
                    <li><a href="products.php#it-hardware">Hardware Sales</a></li>
                    <li><a href="products.php#servers">Server</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="solutions.php">Solutions <i data-feather="chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="solutions.php#video-conferencing">Video Conferencing</a></li>
                    <li><a href="solutions.php#av-solutions">AV Solutions</a></li>
                    <li><a href="solutions.php#surveillance">Surveillance Camera</a></li>
                    <li><a href="solutions.php#networking">Passive &amp; Active</a></li>
                    <li><a href="solutions.php#network-security">Network Security</a></li>
                    <li><a href="solutions.php#software-installation">Software Installation</a></li>
                </ul>
            </li>
            <li><a href="blogs.php">Blogs</a></li>
            <li><a href="partner.php">Partners</a></li>
                        <li><a href="community-qa.php">Community</a></li>

            <li><a href="contact.php">Contact</a></li>
            <li><a href="log_service.php">Log Service</a></li>
            <li><a href="quote.php" class="nav-cta-button">Get a Quote</a></li>
        </ul>
        <button class="hamburger-menu" id="hamburgerBtn" aria-label="Toggle Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <main>

        <!-- HERO -->
        <section class="page-hero">
            <div class="hero-glow"></div>
            <div class="hero-inner">
                <div class="hero-pill">IT Support &middot; Service Management</div>
                <h1 class="gt">Service Desk</h1>
                <p>Log a new service request or track the status of an existing ticket — fast, easy, and fully traceable.</p>
                <div class="hero-stats">
                    <div class="hstat"><span class="hstat-n">2 hr</span><span class="hstat-l">Avg Response</span></div>
                    <div class="hstat"><span class="hstat-n">98%</span><span class="hstat-l">SLA Rate</span></div>
                    <div class="hstat"><span class="hstat-n">1500+</span><span class="hstat-l">Tickets Closed</span></div>
                </div>
                <div class="hero-chips">
                    <div class="h-chip"><svg viewBox="0 0 24 24">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.13 12 19.79 19.79 0 0 1 1.06 3.38 2 2 0 0 1 3 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>+91 9092474751</div>
                    <div class="h-chip"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>Mon&ndash;Fri 9AM&ndash;6PM</div>
                    <div class="h-chip"><svg viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>sales@arkcanton.com</div>
                </div>
            </div>
            <div class="scroll-cue">
                <div class="scroll-bar"></div>Scroll
            </div>
        </section>

        <!-- SERVICE REQUEST CARDS -->
        <section class="sr-section" id="service-request">
            <div class="sr-head rv">
                <div class="sr-eyebrow">Service Request</div>
                <h2>What Would You <span>Like to Do?</span></h2>
                <p>Choose an option below — log a brand-new service ticket or check the status of an existing one.</p>
            </div>
            <div class="sr-cards">
                <div class="sr-card sr-card--primary rvs"
                    onclick="openModal('logModal')"
                    role="button" tabindex="0" aria-label="Open service ticket form"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openModal('logModal')}">
                    <div class="sr-bg-n">01</div>
                    <div class="sr-tag"><svg width="8" height="8" viewBox="0 0 8 8">
                            <circle cx="4" cy="4" r="4" fill="currentColor" opacity=".75" />
                        </svg>Most Common</div>
                    <div class="sr-ico"><svg viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="12" y1="18" x2="12" y2="12" />
                            <line x1="9" y1="15" x2="15" y2="15" />
                        </svg></div>
                    <h3>Log New Service Ticket</h3>
                    <p>Hardware issue, printer fault, or IT problem? Fill out a quick form — we'll assign a certified engineer within your SLA window.</p>
                    <div class="sr-cta">Open Request Form <svg viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg></div>
                </div>
                <div class="sr-card rvs"
                    onclick="openModal('trackModal')"
                    role="button" tabindex="0" aria-label="Track an existing ticket"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openModal('trackModal')}">
                    <div class="sr-bg-n">02</div>
                    <div class="sr-tag">Status Lookup</div>
                    <div class="sr-ico"><svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg></div>
                    <h3>Track Existing Ticket</h3>
                    <p>Already raised a request? Enter your Ticket ID to view real-time step-by-step status, assigned engineer, and resolution progress.</p>
                    <div class="sr-cta">Check Ticket Status <svg viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg></div>
                </div>
                <div class="sr-card rvs"
                    onclick="window.open('https://wa.me/919092474751','_blank')"
                    role="button" tabindex="0" aria-label="Open WhatsApp support"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.open('https://wa.me/919092474751','_blank')}">
                    <div class="sr-bg-n">03</div>
                    <div class="sr-tag">Instant Help</div>
                    <div class="sr-ico"><svg viewBox="0 0 24 24">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg></div>
                    <h3>WhatsApp Support</h3>
                    <p>Need a quick answer? Chat directly with our support team — share photos, error messages, or ask any technical question.</p>
                    <div class="sr-cta">Open WhatsApp <svg viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg></div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="dark-sec">
            <div class="sec-wrap">
                <div class="rv" style="text-align:center">
                    <div class="sec-eyebrow">Process</div>
                    <h2 class="sec-title wh" style="text-align:center">How It <span class="gt">Works</span></h2>
                    <p class="sec-sub wh" style="margin:0 auto;text-align:center">From the moment you log a ticket to final resolution — here's exactly what happens.</p>
                </div>
                <div class="steps-grid rv" style="transition-delay:.1s">
                    <div class="step-item">
                        <div class="step-ico-wrap"><svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="12" y1="18" x2="12" y2="12" />
                                <line x1="9" y1="15" x2="15" y2="15" />
                            </svg></div>
                        <div class="step-lbl">Step 01</div>
                        <div class="step-ttl">Log Your Ticket</div>
                        <div class="step-desc">Fill out the form with your device details and issue description. Takes under 2 minutes.</div>
                    </div>
                    <div class="step-item">
                        <div class="step-ico-wrap"><svg viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg></div>
                        <div class="step-lbl">Step 02</div>
                        <div class="step-ttl">Confirmation Sent</div>
                        <div class="step-desc">Instant email confirmation with your unique Ticket ID to track your request anytime.</div>
                    </div>
                    <div class="step-item">
                        <div class="step-ico-wrap"><svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg></div>
                        <div class="step-lbl">Step 03</div>
                        <div class="step-ttl">Engineer Assigned</div>
                        <div class="step-desc">A certified engineer is assigned based on your segment and contacts you within the SLA.</div>
                    </div>
                    <div class="step-item">
                        <div class="step-ico-wrap"><svg viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12" />
                            </svg></div>
                        <div class="step-lbl">Step 04</div>
                        <div class="step-ttl">Issue Resolved</div>
                        <div class="step-desc">Resolved on-site or remotely. You receive a closure confirmation and full service notes.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SUPPORT CHANNELS -->
        <section class="light-sec">
            <div class="sec-wrap">
                <div class="rv" style="text-align:center">
                    <div class="sec-eyebrow">How to Reach Us</div>
                    <h2 class="sec-title" style="text-align:center">Choose Your <span class="gt">Support Channel</span></h2>
                    <p class="sec-sub" style="margin:0 auto;text-align:center">Multiple ways to get help — pick what works best for your urgency.</p>
                </div>
                <div class="ch-grid">
                    <div class="ch-card rvs">
                        <div class="ch-num">01</div>
                        <div class="ch-ico"><svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="12" y1="18" x2="12" y2="12" />
                                <line x1="9" y1="15" x2="15" y2="15" />
                            </svg></div>
                        <h3>Log a Ticket</h3>
                        <p>Fill out the form with full issue details. Engineers respond within your SLA window and keep you updated at every stage.</p>
                        <a href="#service-request" class="ch-lnk">Raise a ticket <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg></a>
                    </div>
                    <div class="ch-card rvs">
                        <div class="ch-num">02</div>
                        <div class="ch-ico"><svg viewBox="0 0 24 24">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 3.18 2 2 0 0 1 4 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg></div>
                        <h3>Call Helpdesk</h3>
                        <p>For urgent issues, call us directly. Helpdesk engineers are available Mon&ndash;Sat, 9AM&ndash;6PM for immediate phone assistance.</p>
                        <a href="tel:+919092474751" class="ch-lnk">+91 9092474751 <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg></a>
                    </div>
                    <div class="ch-card rvs">
                        <div class="ch-num">03</div>
                        <div class="ch-ico"><svg viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg></div>
                        <h3>WhatsApp Support</h3>
                        <p>Message us on WhatsApp with photos of the issue, error codes or serial numbers. Quick responses during business hours.</p>
                        <a href="https://wa.me/919092474751" target="_blank" rel="noopener noreferrer" class="ch-lnk">Chat on WhatsApp <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg></a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once("footer.php"); ?>

   
   

    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        // ── Data passed from PHP session ──────────────────────────
        const PHP_SUCCESS = <?= json_encode($submitSuccess) ?>;
        const PHP_TICKET = <?= json_encode($ticketId) ?>;
        const PHP_WA_URL = <?= json_encode($whatsappUrl) ?>;
        const PHP_EMAIL = <?= json_encode($ticketEmail) ?>;
        const PHP_ERROR = <?= json_encode($errorMessage) ?>;

        document.addEventListener('DOMContentLoaded', function() {

           
            /* Cursor Glow */
            const glow = document.getElementById('cursorGlow');
            if (glow) document.addEventListener('mousemove', e => {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            });

            /* nav + btt */
            const nav = document.getElementById('main-nav');
            const btt = document.getElementById('bttBtn');
            window.addEventListener('scroll', () => {
                nav?.classList.toggle('scrolled', window.scrollY > 10);
                btt?.classList.toggle('show', window.scrollY > 400);
            }, {
                passive: true
            });
            btt?.addEventListener('click', () => window.scrollTo({
                top: 0,
                behavior: 'smooth'
            }));

            /* hamburger */
            const hb = document.getElementById('hamburgerBtn');
            const nl = document.getElementById('navLinks');
            hb?.addEventListener('click', () => {
                hb.classList.toggle('active');
                nl.classList.toggle('nav-active');
            });
            document.querySelectorAll('.has-dropdown > a').forEach(a => {
                a.addEventListener('click', function(e) {
                    if (window.innerWidth <= 1024) {
                        e.preventDefault();
                        this.parentElement.classList.toggle('open');
                    }
                });
            });

            /* scroll reveal */
            const ro = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (en.isIntersecting) {
                        en.target.classList.add('in');
                        ro.unobserve(en.target);
                    }
                });
            }, {
                threshold: .1
            });
            document.querySelectorAll('.rv, .rvs').forEach(el => ro.observe(el));

            /* file upload */
            const fc = document.getElementById('file-upload-container');
            const fab = document.getElementById('add-file-btn');
            const mkRow = (removable) => {
                const w = document.createElement('div');
                w.className = 'file-input-group';
                const i = document.createElement('input');
                i.type = 'file';
                i.name = 'attachments[]';
                i.accept = 'image/*,.pdf,.doc,.docx';
                w.appendChild(i);
                if (removable) {
                    const r = document.createElement('button');
                    r.type = 'button';
                    r.className = 'remove-file';
                    r.textContent = 'Remove';
                    r.onclick = () => fc.removeChild(w);
                    w.appendChild(r);
                }
                return w;
            };
            if (fc && fab) {
                fc.appendChild(mkRow(false));
                fab.addEventListener('click', () => fc.appendChild(mkRow(true)));
            }

            /* ripple */
            const rs = document.createElement('style');
            rs.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(rs);
            document.querySelectorAll('.btn-submit').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect(),
                        sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,.22);transform:scale(0);pointer-events:none;animation:rpl .7s linear forwards;`;
                    btn.appendChild(s);
                    s.addEventListener('animationend', () => s.remove());
                });
            });

            /* label colour on focus */
            document.querySelectorAll('input, select, textarea').forEach(f => {
                f.addEventListener('focus', () => {
                    const l = f.closest('div')?.querySelector('label');
                    if (l) l.style.color = '#006070';
                });
                f.addEventListener('blur', () => {
                    const l = f.closest('div')?.querySelector('label');
                    if (l) l.style.color = '';
                });
            });

            /* backdrop click to close */
            document.querySelectorAll('.modal-backdrop').forEach(bd => {
                bd.addEventListener('click', e => {
                    if (e.target === bd) closeModal(bd.id);
                });
            });

            /* escape key */
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') document.querySelectorAll('.modal-backdrop.open').forEach(bd => closeModal(bd.id));
            });

            /* PHP session results */
            if (PHP_ERROR) {
                openModal('logModal');
                const toast = document.getElementById('modalErrorToast');
                if (toast) {
                    toast.textContent = PHP_ERROR;
                    toast.classList.add('show');
                }
            }

            if (PHP_SUCCESS) {
                const tidEl = document.getElementById('ticketIdDisplay');
                const emEl = document.getElementById('sEmailDisplay');
                const waLink = document.getElementById('successWaLink');
                if (tidEl) tidEl.textContent = PHP_TICKET;
                if (emEl) emEl.textContent = PHP_EMAIL;
                if (waLink) waLink.href = PHP_WA_URL;
                openModal('successModal');
            }

            if (typeof feather !== 'undefined') feather.replace();
        });

        /* ─ Modal ─ */
        function openModal(id) {
            const bd = document.getElementById(id);
            if (!bd) return;
            bd.classList.add('open');
            document.body.style.overflow = 'hidden';
            if (id === 'trackModal') {
                // Clear previous results when reopening
                document.getElementById('trackResult').classList.remove('show');
                document.getElementById('trackResult').innerHTML = '';
                document.getElementById('trackTicketInput').value = '';
            }
            setTimeout(() => bd.querySelector('input,select,textarea')?.focus(), 350);
        }

        function closeModal(id) {
            const bd = document.getElementById(id);
            if (!bd) return;
            bd.classList.remove('open');
            if (!document.querySelector('.modal-backdrop.open')) document.body.style.overflow = '';
        }

        /* ─ Stepper (log form) ─ */
        function updateStepper(step) {
            document.querySelectorAll('#formStepper .fstep').forEach((el, i) => {
                el.classList.toggle('done', i < step - 1);
                el.classList.toggle('active', i === step - 1);
            });
        }

        /* ─ Char counter ─ */
        function charCount(ta, id) {
            const ct = document.getElementById(id);
            if (!ct) return;
            ct.textContent = ta.value.length + ' / ' + ta.maxLength;
            ct.style.color = ta.value.length > ta.maxLength * .85 ? '#e85d26' : '#b0bec5';
        }

        /* ─ Copy ticket ID ─ */
        function copyTicketId() {
            const txt = document.getElementById('ticketIdDisplay')?.textContent;
            if (!txt) return;
            navigator.clipboard.writeText(txt).then(() => {
                const btn = document.querySelector('.copy-btn');
                if (!btn) return;
                const orig = btn.innerHTML;
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Copied!`;
                btn.style.cssText = 'background:rgba(0,200,100,.15);border-color:rgba(0,200,100,.4)';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.cssText = '';
                }, 2400);
            });
        }

        /* ════════════════════════════════════════════════════
           TICKET TRACKING — FULL STEP-BY-STEP DISPLAY
           Called when user clicks "Check" in track modal.
           Fetches log_service.php?track=1&id=... (JSON)
           and renders a beautiful step-by-step timeline.
           ════════════════════════════════════════════════════ */
        function doTrack() {
            const input = document.getElementById('trackTicketInput');
            const result = document.getElementById('trackResult');
            const btn = document.getElementById('trackSearchBtn');
            const id = input.value.trim();

            if (!id) {
                input.focus();
                input.style.borderColor = '#e8612a';
                setTimeout(() => input.style.borderColor = '', 2000);
                return;
            }

            // Loading state
            btn.disabled = true;
            btn.innerHTML = '<svg class="spin-ico" viewBox="0 0 24 24" style="width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.18-4.5"/></svg> Searching…';

            // Add spin keyframe once
            if (!document.getElementById('_spinKf')) {
                const s = document.createElement('style');
                s.id = '_spinKf';
                s.textContent = '@keyframes spinR{to{transform:rotate(360deg)}} .spin-ico{animation:spinR .8s linear infinite}';
                document.head.appendChild(s);
            }

            result.classList.remove('show');

            fetch('log_service.php?track=1&id=' + encodeURIComponent(id))
                .then(r => r.json())
                .then(data => {
                    if (data.found) {
                        result.innerHTML = buildTrackingUI(data.ticket);
                    } else {
                        result.innerHTML = `
                            <div class="track-not-found">
                                <span class="track-not-found__ico">&#128270;</span>
                                <h4>Ticket Not Found</h4>
                                <p>${data.message || 'No ticket matches that ID. Double-check for typos.'}</p>
                            </div>`;
                    }
                    // Trigger animation
                    requestAnimationFrame(() => {
                        result.classList.add('show');
                    });
                })
                .catch(() => {
                    result.innerHTML = `
                        <div class="track-not-found">
                            <span class="track-not-found__ico">&#9888;</span>
                            <h4>Connection Error</h4>
                            <p>Could not reach the server. Please try again or call us directly.</p>
                        </div>`;
                    result.classList.add('show');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<svg viewBox="0 0 24 24" style="width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Check';
                });
        }

        /* ─ Build the step-by-step tracking UI from ticket JSON ─ */
        function buildTrackingUI(ticket) {
            const isResolved = ticket.current_step === 4 &&
                ticket.steps[3].status === 'done';

            const badgeHtml = isResolved ?
                `<span class="trk-badge trk-badge--resolved"><span class="trk-badge--dot"></span>Resolved</span>` :
                `<span class="trk-badge trk-badge--open"><span class="trk-badge--dot"></span>In Progress</span>`;

            // Progress bar percentage
            const pct = Math.round(((ticket.current_step - 1) / 3) * 100);

            let html = `
            <div class="trk-card">
                <div class="trk-card-top">
                    <div class="trk-tid">${escHtml(ticket.id)}</div>
                    ${badgeHtml}
                </div>
                <div class="trk-meta">
                    <div class="trk-meta-item">
                        <span class="lbl">Contact</span>
                        <span class="val">${escHtml(ticket.name)}</span>
                    </div>
                    <div class="trk-meta-item">
                        <span class="lbl">Segment</span>
                        <span class="val">${escHtml(ticket.segment)}</span>
                    </div>
                    <div class="trk-meta-item">
                        <span class="lbl">Device</span>
                        <span class="val">${escHtml(ticket.brand)} ${escHtml(ticket.model)}</span>
                    </div>
                    <div class="trk-meta-item">
                        <span class="lbl">Logged</span>
                        <span class="val">${escHtml(ticket.created_str)}</span>
                    </div>
                </div>
            </div>

            <div class="trk-steps">
                <div class="trk-steps-title">Step-by-Step Progress</div>`;

            ticket.steps.forEach((step, idx) => {
                const cls = step.status === 'done' ? 'trk-step--done' :
                    step.status === 'active' ? 'trk-step--active' :
                    'trk-step--pending';

                // Dot icon
                let dotIcon = '';
                if (step.status === 'done') {
                    dotIcon = `<svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`;
                } else if (step.status === 'active') {
                    dotIcon = `<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" fill="var(--teal)"/></svg>`;
                } else {
                    dotIcon = `<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/></svg>`;
                }

                // Status tag
                let tag = '';
                if (step.status === 'done') {
                    tag = `<span class="trk-step__done-tag">&#10003; Done</span>`;
                } else if (step.status === 'active') {
                    tag = `<span class="trk-step__active-tag">&#9679; Active</span>`;
                }

                // Timestamp
                const timeHtml = step.timestamp_str ?
                    `<div class="trk-step__time">&#128337; ${escHtml(step.timestamp_str)}</div>` :
                    '';

                // Engineer
                const engHtml = step.engineer ?
                    `<div class="trk-step__engineer">&#128101; Engineer: ${escHtml(step.engineer)}</div>` :
                    '';

                html += `
                <div class="trk-step ${cls}">
                    <div class="trk-step__dot">${dotIcon}</div>
                    <div class="trk-step__body">
                        <div class="trk-step__title">Step ${step.step}: ${escHtml(step.title)} ${tag}</div>
                        <div class="trk-step__desc">${escHtml(step.description)}</div>
                        ${timeHtml}
                        ${engHtml}
                    </div>
                </div>`;
            });

            html += `</div>`; // close trk-steps

            // Issue summary
            html += `
            <div style="margin-top:18px;background:#f8fbfc;border-radius:var(--r-md);padding:14px 16px;border:1px solid #e2edf5">
                <div style="font-size:.68rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--teal);margin-bottom:8px">Issue Reported</div>
                <div style="font-size:.84rem;color:var(--mt);line-height:1.65">${escHtml(ticket.description)}</div>
            </div>`;

            return html;
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }
    </script>
</body>

</html>