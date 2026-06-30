<?php
$message_sent = false;
$error_message = '';
$contact_name = '';
$contact_email = '';
$contact_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    $contact_name = trim((string) ($_POST['name'] ?? ''));
    $contact_email = trim((string) ($_POST['email'] ?? ''));
    $contact_message = trim((string) ($_POST['message'] ?? ''));

    if ($contact_name === '' || $contact_email === '' || $contact_message === '') {
        $error_message = 'All fields are required. Please fill them out and try again.';
    } elseif (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $to = 'sales@arkcanton.com';
        $subject = 'New Contact Message from Ark Canton Website';
        $body = "You have received a new message from the homepage contact form.\n\n";
        $body .= "Name: {$contact_name}\n";
        $body .= "Email: {$contact_email}\n\n";
        $body .= "Message:\n{$contact_message}\n";
        $headers = "From: no-reply@arkcanton.com\r\n";
        $headers .= "Reply-To: {$contact_email}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (mail($to, $subject, $body, $headers)) {
            $message_sent = true;
            $contact_name = '';
            $contact_email = '';
            $contact_message = '';
        } else {
            $error_message = 'Sorry, the message could not be sent. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ark Canton Enterprises Private Limited | IT Sales & Service</title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.png">
    <meta name="description" content="Professional Printer Repair Service in Chennai specializing in laser and multifunction printers, along with affordable printer rental service.">
    <meta name="keywords" content="Ark canton enterprises copiers rental, lease printer service in chennai, Printer Repair Service in Chennai, printer repair, printer rental service, xerox machine rental in chennai, Printer rental in chennai, IT services, managed services, cloud solutions, cybersecurity, hardware sales, IT support Chennai, Ark Canton Enterprises">
    <meta name="author" content="Ark Canton Enterprises">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.arkcanton.com/">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.arkcanton.com/">
    <meta property="og:title" content="Ark Canton Enterprises Private Limited | IT Sales & Service">
    <meta property="og:description" content="Professional Printer Repair Service in Chennai.">
    <meta property="og:image" content="https://www.arkcanton.com/images/ACE_Logo-showcase.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [{
                "@type": "LocalBusiness",
                "@id": "https://www.arkcanton.com/#organization",
                "name": "Ark Canton Enterprises",
                "url": "https://www.arkcanton.com/",
                "telephone": "+91 9092474751",
                "email": "info@arkcanton.com",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "#106/147, Redhills Road, Villivakkam",
                    "addressLocality": "Chennai",
                    "postalCode": "600049",
                    "addressCountry": "IN"
                }
            }]
        }
    </script>

    <style>
        /* =============================================
           TOKENS
        ============================================= */
        :root {
            --bg-color: #F1F1F1;
            --card-bg: #FFFFFF;
            --text-color: #2c3e50;
            --text-muted: #7f8c8d;
            --teal-dark: #006070;
            --teal: #00b3a9;
            --teal-light: #00e0c6;
            --grad-teal: linear-gradient(90deg, #006070, #00b3a9, #00e0c6);
            --grad-accent: linear-gradient(90deg, #f5764d, #e11e64, #462368);
            --ease-std: cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
            --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --speed: 0.4s;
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
            font-family: 'Exo 2', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
        }

        /* NEW — subtle grain overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 9998;
            pointer-events: none;
            opacity: .22;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.88' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 0;
        }

        h1,
        h2,
        h3,
        h4 {
            font-weight: 600;
        }

        .gradient-text {
            background: var(--grad-teal);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* =============================================
           CURSOR GLOW
        ============================================= */
        #cursorGlow {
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

        /* =============================================
           PAGE LOADER  ← ORIGINAL, UNTOUCHED
        ============================================= */
        #page-loader {
            position: fixed;
            inset: 0;
            z-index: 99997;
            background: linear-gradient(160deg, rgba(18, 7, 2, .92) 0%, rgba(15, 6, 2, .65) 55%, rgba(15, 6, 2, .95) 100%),
                url('images/ACE_Logo-showcase.png') center/cover no-repeat;
            display: flex;

            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
            transition: opacity .6s ease, visibility .6s ease;
        }

        #page-loader.loaded {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo-text {
            font-family: 'Exo 2', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            background: var(--grad-teal);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 4px;
            animation: pulse-logo 1.5s ease-in-out infinite;
        }

        @keyframes pulse-logo {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .7;
                transform: scale(.97);
            }
        }

        .loader-bar-track {
            width: 240px;
            height: 3px;
            background: rgba(255, 255, 255, .1);
            border-radius: 99px;
            overflow: hidden;
        }

        .loader-bar-fill {
            height: 100%;
            width: 0%;
            background: var(--grad-teal);
            border-radius: 99px;
            animation: loader-fill 2s var(--ease-std) forwards;
        }

        @keyframes loader-fill {
            0% {
                width: 0%
            }

            60% {
                width: 70%
            }

            100% {
                width: 100%
            }
        }

        .loader-tagline {
            font-family: 'Space Mono', monospace;
            font-size: 1.65rem;
            color: rgba(255, 255, 255, .3);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* =============================================
           NAVIGATION  ✦ Enhanced
        ============================================= */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 0 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            height: 70px;
            transition: box-shadow var(--speed) ease, background var(--speed) ease, height var(--speed) ease;
            transform: translateY(-100%);
            animation: nav-slide-down .8s 0.5s var(--ease-std) forwards;
        }

        @keyframes nav-slide-down {
            to {
                transform: translateY(0);
            }
        }

        nav.scrolled {
            box-shadow: 0 4px 28px rgba(0, 0, 0, .09);
            background: rgba(255, 255, 255, .98);
            height: 70px;
        }

        .nav-logo {
            font-size: 1.8rem;
            font-weight: 700;
            z-index: 1001;
            text-decoration: none;
        }

        .nav-logo img {
            height: 80px;
            width: auto;
            vertical-align: middle;
        }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            height: 100%;
        }

        .nav-links li {
            position: relative;
            display: flex;
            align-items: center;
            height: 100%;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 100%;
            padding: 0 13px;
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            transition: color .3s ease;
        }

        .nav-links a:hover {
            color: var(--teal);
        }

        .nav-links .feather {
            transition: transform .3s ease;
        }

        .nav-links li.has-dropdown:hover .feather {
            transform: rotate(180deg);
        }

        .nav-links>li:not(:last-child)>a {
            position: relative;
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
            transition: width var(--speed) var(--ease-std);
        }

        .nav-links>li:not(:last-child)>a:hover::after {
            width: 60%;
        }

        /* Dropdown — slide-down entrance */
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
            border-radius: 0 0 12px 12px;
        }

        .nav-links li:hover>.dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            height: auto;
            padding: 10px 20px;
            width: 100%;
            white-space: nowrap;
            transition: color .2s ease, padding-left .22s var(--ease-std), background .2s ease;
        }

        .dropdown-menu a:hover {
            background: rgba(0, 179, 169, .04);
            color: var(--teal);
            padding-left: 28px;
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
            box-shadow: 0 4px 18px rgba(0, 179, 169, .22);
        }

        .nav-cta-button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .22), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease;
        }

        .nav-cta-button:hover::before {
            transform: translateX(100%);
        }

        .nav-cta-button:hover {
            background-position: right center;
            transform: translateY(-2px) scale(1.04) !important;
            box-shadow: 0 10px 26px rgba(0, 179, 169, .32) !important;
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
            z-index: 1001;
        }

        .hamburger-menu span {
            width: 100%;
            height: 3px;
            background: var(--text-color);
            border-radius: 5px;
            transition: all .3s ease-in-out;
        }

        /* =============================================
           HERO SLIDER  ✦ Enhanced
        ============================================= */
        .hero-slider-section {
            height: 100vh;
            position: relative;
            overflow: hidden;
            background: var(--bg-color);
        }

        /* NEW — animated diagonal lines */
        .hero-slider-section::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image: repeating-linear-gradient(58deg, transparent 0, transparent 78px, rgba(0, 179, 169, .022) 78px, rgba(0, 179, 169, .022) 79px);
            animation: heroDiag 22s linear infinite;
        }

        @keyframes heroDiag {
            to {
                background-position: 79px 0;
            }
        }

        .slides-container {
            width: 100%;
            height: 100%;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity .9s ease-in-out, visibility .9s ease-in-out;
        }

        .slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 1;
        }

        .slide-video {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: translate(-50%, -50%);
            z-index: 1;
            transition: transform 6s ease;
        }

        /* NEW — subtle Ken Burns zoom */
        .slide.active .slide-video {
            transform: translate(-50%, -50%) scale(1.04);
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, .55) 0%, rgba(0, 0, 0, .2) 100%);
            z-index: 2;
        }

        .slide-content {
            position: absolute;
            inset: 0;
            z-index: 3;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        .content-wrapper {
            overflow: hidden;
            padding: 4px 0;
        }

        .slide.active .content-wrapper>* {
            animation: slide-up-in .8s var(--ease-std) forwards;
        }

        .slide.active .content-wrapper:nth-child(1)>* {
            animation-delay: .1s;
        }

        .slide.active .content-wrapper:nth-child(2)>* {
            animation-delay: .25s;
        }

        .slide.active .content-wrapper:nth-child(3)>* {
            animation-delay: .4s;
        }

        @keyframes slide-up-in {
            from {
                opacity: 0;
                transform: translateY(40px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .slide-content h1,
        .slide-content h2 {
            font-size: clamp(2rem, 5.5vw, 4.5rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .slide-content p {
            font-size: clamp(1rem, 2vw, 1.4rem);
            font-weight: 300;
            max-width: 680px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        .slide:first-child .slide-content {
            color: var(--text-color);
        }

        .slide:first-child .slide-content p {
            color: var(--text-muted);
        }

        .hero-headline {
            font-size: clamp(2.5rem, 6vw, 5rem);
            line-height: 1.1;
        }

        .hero-headline span {
            display: inline-block;
            opacity: 0;
            transform: translateY(60px);
        }

        .slide-cta {
            display: inline-block;
            padding: 14px 36px;
            border: 2px solid white;
            border-radius: 50px;
            text-decoration: none;
            color: white;
            background: transparent;
            font-weight: 700;
            font-size: .95rem;
            letter-spacing: .5px;
            position: relative;
            overflow: hidden;
            transition: color .3s ease, transform .3s ease, box-shadow .3s ease;
        }

        .slide-cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background: white;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform .4s var(--ease-std);
            z-index: -1;
        }

        .slide-cta:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }

        .slide-cta:hover {
            color: var(--text-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(255, 255, 255, .2);
        }

        .slide:first-child .slide-cta {
            border-color: var(--teal);
            color: var(--text-color);
        }

        .slide:first-child .slide-cta::before {
            background: var(--grad-teal);
        }

        .slide:first-child .slide-cta:hover {
            color: white;
        }

        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 20;
            background: rgba(255, 255, 255, .1);
            border: 1.5px solid rgba(255, 255, 255, .3);
            color: white;
            border-radius: 50%;
            width: 52px;
            height: 52px;
            font-size: 22px;
            cursor: pointer;
            backdrop-filter: blur(8px);
            transition: all .3s var(--ease-bounce);
        }

        .slider-arrow.prev {
            left: 30px;
        }

        .slider-arrow.next {
            right: 30px;
        }

        .slider-arrow:hover {
            background: rgba(255, 255, 255, .25);
            transform: translateY(-50%) scale(1.12);
            border-color: rgba(255, 255, 255, .6);
            box-shadow: 0 0 20px rgba(0, 179, 169, .3);
        }

        /* NEW — slide dots */
        .slider-dots {
            position: absolute;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 20;
            display: flex;
            gap: 8px;
        }

        .slider-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .35);
            cursor: pointer;
            transition: background .3s ease, width .3s var(--ease-bounce);
            border: none;
            padding: 0;
        }

        .slider-dot.active {
            background: white;
            width: 24px;
            border-radius: 4px;
        }

        .slider-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, .2);
            z-index: 20;
        }

        .progress-bar {
            width: 0%;
            height: 100%;
            background-image: var(--grad-accent);
        }

        .progress-bar-animate {
            animation: progress-animation 5s linear forwards;
        }

        @keyframes progress-animation {
            from {
                width: 0%
            }

            to {
                width: 100%
            }
        }

        /* =============================================
           WAVE DIVIDERS  ✦ NEW
        ============================================= */
        .wave-divider {
            display: block;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            margin-bottom: -2px;
        }

        .wave-divider svg {
            display: block;
            width: 100%;
        }

        /* =============================================
           SERVICES  ✦ Enhanced
        ============================================= */
        .services-section {
            position: relative;
            height: 300vh;
            background-color: var(--card-bg);
        }

        .services-intro {
            padding: 100px 5%;
            text-align: center;
        }

        .services-intro h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .services-intro p {
            max-width: 600px;
            margin: 0 auto;
            color: var(--text-muted);
        }

        /* NEW — eyebrow label */
        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Space Mono', monospace;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 12px;
        }

        .section-eyebrow::before {
            content: '';
            width: 22px;
            height: 1.5px;
            background: var(--grad-teal);
        }

        .horizontal-scroll-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .horizontal-scroll-container {
            display: flex;
            flex-wrap: nowrap;
            width: max-content;
            padding: 20px 0;
        }

        .service-panel {
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Service card — 3D tilt + animated glow border */
        .service-card {
            margin-top: 150px;
            background: var(--bg-color);
            padding: 48px 40px;
            border-radius: 20px;
            width: 80%;
            max-width: 460px;
            border: 1px solid rgba(0, 179, 169, .15);
            border-top: 4px solid var(--teal);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .06);
            text-align: center;
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            will-change: transform;
            transition: box-shadow .5s var(--ease-std), border-color .45s ease;
        }

        /* Animated gradient ring */
        .service-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: inherit;
            background: linear-gradient(135deg, #006070, #00b3a9, #e11e64, #006070);
            background-size: 300% 300%;
            opacity: 0;
            z-index: -1;
            transition: opacity .45s ease;
            animation: cardGlow 4s linear infinite;
        }

        @keyframes cardGlow {
            0% {
                background-position: 0% 50%
            }

            50% {
                background-position: 100% 50%
            }

            100% {
                background-position: 0% 50%
            }
        }

        .service-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 179, 169, .05) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .4s ease;
            border-radius: inherit;
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card:hover::after {
            opacity: 1;
        }

        .service-card:hover {
            border-top-color: #e11e64;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .13);
        }

        .service-card h3 {
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .service-card p {
            color: var(--text-muted);
            line-height: 1.75;
        }

        .service-card .service-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
            filter: drop-shadow(0 4px 8px rgba(0, 179, 169, .2));
            transition: transform .4s var(--ease-bounce), filter .3s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.2) rotate(-6deg);
            filter: drop-shadow(0 6px 18px rgba(0, 179, 169, .4));
        }

        /* Card number badge */
        .card-badge {
            position: absolute;
            top: 18px;
            right: 22px;
            font-family: 'Space Mono', monospace;
            font-size: .65rem;
            letter-spacing: 2px;
            color: rgba(0, 179, 169, .28);
        }

        /* =============================================
           CONTENT SECTIONS  ✦ Enhanced
        ============================================= */
        .content-section {
            background-color: var(--bg-color);
        }

        .content-section.alt-bg {
            background-color: var(--card-bg);
        }

        .action-button {
            display: inline-block;
            margin-top: 20px;
            padding: 14px 36px;
            background-image: var(--grad-teal);
            background-size: 200% auto;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: all .4s var(--ease-std);
            box-shadow: 0 6px 20px rgba(0, 179, 169, .2);
        }

        .action-button::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .22), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease;
        }

        .action-button:hover::after {
            transform: translateX(100%);
        }

        .action-button:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(0, 179, 169, .35);
        }

        .layout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            text-align: left;
        }

        .grid-text-col h2 {
            margin-bottom: 20px;
            font-size: 2.5rem;
        }

        .grid-text-col p {
            line-height: 1.85;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        /* NEW — decorative offset frame */
        .grid-image-col {
            position: relative;
        }

        .grid-image-col::before {
            content: '';
            position: absolute;
            top: -18px;
            left: -18px;
            right: 18px;
            bottom: 18px;
            border-radius: 18px;
            z-index: 0;
            transition: transform .5s var(--ease-std);
        }

        .grid-image-col:hover::before {
            transform: translate(7px, 7px);
        }

        .grid-image-col img,
        .grid-video-col video {
            width: 100%;
            height: auto;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .12);
            object-fit: cover;
            transition: transform .5s var(--ease-std), box-shadow .5s ease;
            position: relative;
            z-index: 1;
        }

        .grid-image-col img:hover,
        .grid-video-col video:hover {
            transform: scale(1.025) rotate(.4deg);
            box-shadow: 0 28px 60px rgba(0, 0, 0, .16);
        }

        .grid-video-col {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
        }

        .video-volume-btn {
            position: absolute;
            bottom: 15px;
            right: 15px;
            z-index: 10;
            background: rgba(10, 10, 10, .6);
            border: 1px solid rgba(255, 255, 255, .4);
            border-radius: 50%;
            width: 42px;
            height: 42px;
            padding: 0;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background .2s ease, transform .25s var(--ease-bounce);
        }

        .video-volume-btn:hover {
            background: rgba(10, 10, 10, .9);
            transform: scale(1.12);
        }

        .video-volume-btn svg {
            width: 22px;
            height: 22px;
            fill: #fff;
        }

        /* =============================================
           ABOUT  ✦ Enhanced stats grid
        ============================================= */
        .about-section {
            background-color: var(--bg-color);
            position: relative;
            overflow: hidden;
        }

        /* NEW — radial glow */
        .about-section::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -100px;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 179, 169, .05) 0%, transparent 70%);
            pointer-events: none;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-text h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .about-text p {
            line-height: 1.85;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        /* Stats — grid layout */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: var(--card-bg);
            border-radius: 22px;
            box-shadow: 0 16px 50px rgba(0, 0, 0, .07);
            border: 1px solid rgba(0, 179, 169, .1);
            overflow: hidden;
        }

        .stat {
            text-align: center;
            padding: 42px 20px;
            position: relative;
            transition: background .3s ease;
        }

        .stat::after {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            bottom: 20%;
            width: 1px;
            background: rgba(0, 179, 169, .1);
        }

        .stat:last-child::after {
            display: none;
        }

        .stat:hover {
            background: rgba(0, 179, 169, .03);
        }

        .stat-number {
            font-size: 3.2rem;
            font-weight: 800;
            display: block;
            letter-spacing: -2px;
            line-height: 1;
            transition: transform .3s var(--ease-bounce);
        }

        .stat:hover .stat-number {
            transform: scale(1.08);
        }

        .stat-suffix {
            background: var(--grad-teal);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 2rem;
            font-weight: 800;
            vertical-align: super;
            line-height: 1;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: .88rem;
            margin-top: 6px;
            display: block;
        }

        /* =============================================
           CTA SECTION  ✦ Ticker + quote mark
        ============================================= */
        .cta-section {
            background-color: var(--bg-color);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* NEW — scrolling marquee */
        .ticker-bar {
            overflow: hidden;
            white-space: nowrap;
            background: linear-gradient(90deg, #006070, #00b3a9, #00e0c6, #006070);
            background-size: 200% 100%;
            animation: tickerBg 6s linear infinite;
            padding: 11px 0;
        }

        @keyframes tickerBg {
            to {
                background-position: 200% 50%
            }
        }

        .ticker-inner {
            display: inline-block;
            animation: tickerMove 28s linear infinite;
        }

        .ticker-inner span {
            color: rgba(255, 255, 255, .8);
            font-family: 'Space Mono', monospace;
            font-size: .68rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            padding: 0 44px;
        }

        .ticker-inner span::before {
            content: '✦';
            margin-right: 12px;
            color: rgba(255, 255, 255, .35);
        }

        @keyframes tickerMove {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-50%)
            }
        }

        .cta-section p {
            font-size: 1.8rem;
            font-weight: 300;
            color: var(--text-color);
            font-style: italic;
            max-width: 700px;
            margin: 0 auto;
            position: relative;
        }

        /* NEW — decorative quote mark */
        .cta-section p::before {
            content: '\201C';
            position: absolute;
            top: -22px;
            left: -24px;
            font-size: 6rem;
            line-height: 1;
            background: var(--grad-teal);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            opacity: .28;
            font-style: normal;
            pointer-events: none;
        }

        /* =============================================
           CONTACT  ✦ Enhanced
        ============================================= */
        .contact-section {
            text-align: center;
            background-color: var(--card-bg);
            position: relative;
            overflow: hidden;
        }

        /* NEW — radial glow bg */
        .contact-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(0, 179, 169, .045) 0%, transparent 65%);
            pointer-events: none;
        }

        .contact-section h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .contact-section>.container>p {
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        .contact-form {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        /* NEW — focus line wrapper */
        .input-wrap {
            position: relative;
        }

        .input-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--grad-teal);
            border-radius: 0 0 10px 10px;
            transition: width .35s var(--ease-expo), left .35s var(--ease-expo);
        }

        .input-wrap:focus-within::after {
            width: 100%;
            left: 0;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            background: var(--bg-color);
            border: 1.5px solid #e0e0e0;
            color: var(--text-color);
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Exo 2', sans-serif;
            transition: border-color .3s ease, box-shadow .3s ease, background .3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(0, 179, 169, .12);
            background: #fff;
        }

        .submit-button {
            padding: 16px 32px;
            background-image: var(--grad-teal);
            background-size: 200% auto;
            border: none;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            font-family: 'Exo 2', sans-serif;
            border-radius: 50px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all .4s var(--ease-std);
            box-shadow: 0 6px 20px rgba(0, 179, 169, .2);
        }

        .submit-button::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .2), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .submit-button:hover::after {
            transform: translateX(100%);
        }

        .submit-button:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 179, 169, .32);
        }

        /* =============================================
           FLOATING BUTTONS  ✦ Pulse rings
        ============================================= */
        .floating-action-buttons {
            position: fixed;
            bottom: 30px;
            left: 30px;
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
            box-shadow: 0 6px 20px rgba(0, 0, 0, .2);
            text-decoration: none;
            transition: transform .3s var(--ease-bounce), box-shadow .3s ease;
            position: relative;
        }

        /* NEW — pulse ring */
        .fab::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: inherit;
            animation: fabPulse 2.8s ease-out infinite;
            z-index: -1;
        }

        @keyframes fabPulse {
            0% {
                transform: scale(1);
                opacity: .5
            }

            70% {
                transform: scale(1.65);
                opacity: 0
            }

            100% {
                transform: scale(1.65);
                opacity: 0
            }
        }

        .fab:hover {
            transform: scale(1.15) translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .28);
        }

        .fab svg {
            width: 28px;
            height: 28px;
        }

        .fab.whatsapp {
            background: #25D366;
        }

        .fab.mail {
            background: #EA4335;
        }

        /* =============================================
           BACK TO TOP  ✦ Enhanced
        ============================================= */
        .back-to-top {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1000;
            width: 50px;
            height: 50px;
            background: var(--grad-teal);
            color: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(0, 179, 169, .3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(16px);
            transition: opacity .4s ease, visibility .4s ease, transform .4s var(--ease-bounce), box-shadow .3s ease;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 14px 30px rgba(0, 179, 169, .45);
        }

        /* =============================================
           SCROLL REVEAL  ✦ Expo easing
        ============================================= */
        .reveal {
            opacity: 0;
            transform: translateY(44px);
            transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-55px);
            transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
        }

        .reveal-left.revealed {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(55px);
            transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
        }

        .reveal-right.revealed {
            opacity: 1;
            transform: translateX(0);
        }

        /* =============================================
           CANVAS
        ============================================= */
        #particle-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* =============================================
           MODALS  (original + minor polish)
        ============================================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1050;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(10, 15, 26, 0);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            visibility: hidden;
            pointer-events: none;
            transition: background .4s ease, backdrop-filter .4s ease;
        }

        .modal-overlay.active {
            background: rgba(10, 15, 26, .65);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            visibility: visible;
            pointer-events: all;
        }

        .modal-content {
            background: #fff;
            width: 90%;
            max-width: 620px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 40px 100px rgba(0, 0, 0, .2);
            transform: scale(.88) translateY(30px);
            opacity: 0;
            transition: transform .45s var(--ease-bounce), opacity .35s ease;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .modal-header {
            padding: 32px 36px 24px;
            background: linear-gradient(135deg, #006070, #00b3a9);
            position: relative;
            overflow: hidden;
        }

        .modal-header::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            top: -80px;
            right: -80px;
        }

        .modal-header::after {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            bottom: -40px;
            left: 40px;
        }

        .modal-header h3 {
            color: white;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 6px;
            position: relative;
            z-index: 1;
        }

        .modal-header p {
            color: rgba(255, 255, 255, .75);
            font-size: .9rem;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .modal-close-btn {
            position: absolute;
            top: 18px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            z-index: 2;
            transition: background .2s ease, transform .25s var(--ease-bounce);
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, .35);
            transform: rotate(90deg) scale(1.1);
        }

        .modal-body {
            padding: 28px 36px 36px;
        }

        #quoteForm .form-row {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
        }

        #quoteForm .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        #quoteForm label {
            margin-bottom: 6px;
            font-weight: 600;
            font-size: .8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        #quoteForm .form-input {
            border-radius: 10px;
            font-size: .95rem;
            padding: 12px 16px;
        }

        #quoteForm .submit-button {
            width: 100%;
            margin-top: 8px;
            border-radius: 10px;
        }

        #form-messages {
            margin-top: 16px;
            text-align: center;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px;
        }

        .form-success-message {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .form-error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }



        .legal-modal {
            position: fixed;
            inset: 0;
            z-index: 1060;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(10, 15, 26, 0);
            backdrop-filter: blur(0px);
            visibility: hidden;
            pointer-events: none;
            transition: background .4s ease, backdrop-filter .4s ease;
        }

        .legal-modal.active {
            background: rgba(10, 15, 26, .7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            visibility: visible;
            pointer-events: all;
        }

        .legal-modal-content {
            background: #fff;
            width: 90%;
            max-width: 700px;
            max-height: 88vh;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 40px 100px rgba(0, 0, 0, .25);
            display: flex;
            flex-direction: column;
            transform: scale(.88) translateY(30px);
            opacity: 0;
            transition: transform .45s var(--ease-bounce), opacity .35s ease;
        }

        .legal-modal.active .legal-modal-content {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .legal-modal-header {
            padding: 28px 36px 24px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            position: relative;
        }

        .legal-modal-header::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background: var(--grad-teal);
        }

        .legal-modal-title-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .legal-modal-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #006070, #00b3a9);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .legal-modal-icon svg {
            width: 26px;
            height: 26px;
            fill: white;
        }

        .legal-modal-header h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-color);
            margin: 0 0 3px;
        }

        .legal-modal-header .legal-updated {
            font-size: .78rem;
            color: var(--text-muted);
        }

        .legal-modal-close {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f5f5f5;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--text-muted);
            flex-shrink: 0;
            transition: background .2s, color .2s, transform .2s ease;
        }

        .legal-modal-close:hover {
            background: #ffe0e0;
            color: #c62828;
            transform: rotate(90deg);
        }

        .legal-modal-body {
            padding: 28px 36px;
            overflow-y: auto;
            flex: 1;
        }

        .legal-modal-body h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-color);
            margin: 24px 0 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legal-modal-body h4::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal);
            flex-shrink: 0;
        }

        .legal-modal-body p,
        .legal-modal-body li {
            font-size: .9rem;
            line-height: 1.75;
            color: #555;
            margin-bottom: 8px;
        }

        .legal-modal-body a {
            color: var(--teal);
            text-decoration: none;
        }

        .legal-modal-body a:hover {
            text-decoration: underline;
        }

        .legal-modal-footer {
            padding: 20px 36px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .legal-modal-footer button {
            padding: 12px 28px;
            background: var(--grad-teal);
            border: none;
            color: white;
            font-weight: 700;
            font-size: .9rem;
            font-family: 'Exo 2', sans-serif;
            border-radius: 50px;
            cursor: pointer;
            transition: all .3s ease;
        }

        .legal-modal-footer button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 179, 169, .3);
        }

        

        /* =============================================
           RESPONSIVE
        ============================================= */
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
                transition: transform .4s ease;
            }

            .nav-links.nav-active {
                transform: translateX(0);
            }

            .nav-links li {
                width: 100%;
                height: auto;
            }

            .nav-links a {
                height: 55px;
                width: 100%;
                padding: 0 16px;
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
                transform: none;
            }

            li.has-dropdown.open>.dropdown-menu {
                display: block;
            }

            .dropdown-menu a {
                padding-left: 50px;
            }

            .nav-cta-button {
                margin: 20px 30px;
                text-align: center;
                display: inline-block;
                width: calc(100% - 60px);
            }

            .hamburger-menu {
                display: flex;
            }

            .hamburger-menu.active span:nth-child(1) {
                transform: rotate(45deg) translate(7px, 7px);
            }

            .hamburger-menu.active span:nth-child(2) {
                opacity: 0;
            }

            .hamburger-menu.active span:nth-child(3) {
                transform: rotate(-45deg) translate(7px, -7px);
            }
        }

        @media(max-width:768px) {

            .layout-grid,
            .about-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .layout-grid.reverse .grid-video-col,
            .layout-grid.reverse .grid-image-col {
                order: -1;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .stat::after {
                display: none;
            }

            .stat {
                border-bottom: 1px solid rgba(0, 179, 169, .1);
            }

            .stat:last-child {
                border-bottom: none;
            }

            #quoteForm .form-row {
                flex-direction: column;
            }

            .modal-body,
            .modal-header {
                padding: 20px;
            }

            .legal-modal-body {
                padding: 20px;
            }

            .grid-image-col::before {
                display: none;
            }
        }

        .service-para {
            padding-top: 30px;
        }
    </style>
</head>

<body>

    <!-- PAGE LOADER — ORIGINAL, UNTOUCHED -->
    <div id="page-loader">
        <div class="loader-logo-text">ARK CANTON</div>
        <div class="loader-bar-track">
            <div class="loader-bar-fill"></div>
        </div>
        <div class="loader-tagline">Engineering Your Digital Future</div>
    </div>
    <div id="cursorGlow"></div>


    <nav id="main-nav">
        <a href="#home" class="nav-logo">
            <img src="images/Logo%20V2.png" alt="Ark Canton Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:1.4rem;font-weight:800;background:linear-gradient(90deg,#006070,#00b3a9);-webkit-background-clip:text;background-clip:text;color:transparent;\'>ARK CANTON</span>'">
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
                    <li><a href="products.php#laptops-desktops">Laptop & Desktop</a></li>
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
                    <li><a href="solutions.php#networking">Passive & Active</a></li>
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
        <section class="hero-slider-section" id="home">
            <canvas id="particle-canvas"></canvas>
            <div class="slides-container">
                <div class="slide active">
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h1 class="hero-headline"><span>Ark</span> <span>Canton:</span> <span class="gradient-text">Engineering</span> <span class="gradient-text">Your</span> <span class="gradient-text">Digital</span> <span class="gradient-text">Future.</span></h1>
                        </div>
                        <div class="content-wrapper">
                            <p id="hero-typewriter"></p>
                        </div>
                        <div class="content-wrapper"><a href="#services-overview" class="slide-cta">Explore Our Services</a></div>
                    </div>
                </div>
                <div class="slide">
                    <video class="slide-video" src="videos/Managed_Printer_Service.mp4" autoplay muted loop playsinline></video>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h2>Managed IT Services</h2>
                        </div>
                        <div class="content-wrapper">
                            <p>Proactive monitoring, maintenance, and management of your IT infrastructure.</p>
                        </div>
                        <div class="content-wrapper"><a href="services.php#mps" class="slide-cta">Learn More</a></div>
                    </div>
                </div>
                <div class="slide">
                    <video class="slide-video" src="videos/Advanced_Cloud_Solutions.mp4" autoplay muted loop playsinline></video>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h2>Advanced Cloud Solutions</h2>
                        </div>
                        <div class="content-wrapper">
                            <p>Enhance scalability and efficiency with seamless cloud integration.</p>
                        </div>
                        <div class="content-wrapper"><a href="products.php#servers" class="slide-cta">Learn More</a></div>
                    </div>
                </div>
                <div class="slide">
                    <video class="slide-video" src="videos/Cyber_Security.mp4" autoplay muted loop playsinline></video>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h2>Robust Cybersecurity</h2>
                        </div>
                        <div class="content-wrapper">
                            <p>Safeguard your digital assets from all evolving cyber threats.</p>
                        </div>
                        <div class="content-wrapper"><a href="solutions.php#network-security" class="slide-cta">Learn More</a></div>
                    </div>
                </div>
                <div class="slide">
                    <video class="slide-video" src="videos/Device_as_a_Service.mp4" autoplay muted loop playsinline></video>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h2>Device as a Service</h2>
                        </div>
                        <div class="content-wrapper">
                            <p>Top-tier hardware procurement without the upfront capital investment.</p>
                        </div>
                        <div class="content-wrapper"><a href="services.php#daas" class="slide-cta">Learn More</a></div>
                    </div>
                </div>
                <div class="slide">
                    <video class="slide-video" src="videos/24x7_Support.mp4" autoplay muted loop playsinline></video>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="content-wrapper">
                            <h2>24/7 Expert Support</h2>
                        </div>
                        <div class="content-wrapper">
                            <p>Our dedicated team is here to support you whenever you need it.</p>
                        </div>
                        <div class="content-wrapper"><a href="#contact" class="slide-cta">Contact Us</a></div>
                    </div>
                </div>
            </div>
            <button class="slider-arrow prev" aria-label="Previous Slide">&#10094;</button>
            <button class="slider-arrow next" aria-label="Next Slide">&#10095;</button>
            <div class="slider-dots" id="sliderDots"></div>
            <div class="slider-progress">
                <div class="progress-bar" id="progressBar"></div>
            </div>
        </section>

        <!-- Wave divider -->
        <div class="wave-divider" style="background:var(--card-bg);"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 55" preserveAspectRatio="none" height="55">
                <path fill="#F1F1F1" d="M0,28 C360,55 1080,0 1440,28 L1440,55 L0,55 Z" />
            </svg></div>

        <section id="services-overview" class="services-section">
            <div class="services-intro container reveal">
                <div class="section-eyebrow">What We Do</div>
                <h2 class="gradient-text">Our Blueprint for Success</h2>
                <p class="service-para">We provide a comprehensive suite of IT services designed to protect, optimize, and elevate your business infrastructure.</p>
            </div>
            <div class="horizontal-scroll-wrapper">
                <div class="horizontal-scroll-container">
                    <div class="service-panel">
                        <div class="service-card"><span class="card-badge">01</span><span class="service-icon">🖥️</span>
                            <h3 class="gradient-text">Managed IT Services</h3>
                            <p>Proactive monitoring, maintenance, and management of your entire IT infrastructure, ensuring peak performance and minimal downtime.</p>
                        </div>
                    </div>
                    <div class="service-panel">
                        <div class="service-card"><span class="card-badge">02</span><span class="service-icon">☁️</span>
                            <h3 class="gradient-text">Cloud Solutions</h3>
                            <p>Seamless migration, integration, and management of cloud services (AWS, Azure) to enhance scalability and efficiency.</p>
                        </div>
                    </div>
                    <div class="service-panel">
                        <div class="service-card"><span class="card-badge">03</span><span class="service-icon">🔒</span>
                            <h3 class="gradient-text">Cybersecurity</h3>
                            <p>Robust security protocols, threat detection, and response strategies to safeguard your valuable digital assets from evolving threats.</p>
                        </div>
                    </div>
                    <div class="service-panel">
                        <div class="service-card"><span class="card-badge">04</span><span class="service-icon">⚙️</span>
                            <h3 class="gradient-text">Hardware Sales</h3>
                            <p>Procurement of top-tier servers, workstations, and networking equipment tailored to meet your specific business requirements.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="wave-divider" style="background:var(--bg-color);"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 55" preserveAspectRatio="none" height="55">
                <path fill="#FFFFFF" d="M0,0 C480,55 960,55 1440,0 L1440,55 L0,55 Z" />
            </svg></div>

        <section class="content-section">
            <div class="container">
                <div class="layout-grid">
                    <div class="grid-image-col reveal-left">
                        <img src="images/ACE_Logo-showcase.png" alt="Ark Canton Enterprises Logo Showcase" onerror="this.src='https://via.placeholder.com/560x400/e8f5f5/00b3a9?text=Ark+Canton'">
                    </div>
                    <div class="grid-text-col reveal-right">
                        <div class="section-eyebrow">Services</div>
                        <h2 class="gradient-text">Our Stream of Service</h2>
                        <p>We offer high-quality printer rentals on affordable terms from a wide range of top brands and models. Whether you need a laser, color, or wide-format printer, you'll receive not only the right equipment but also exceptional service and pricing.</p>
                        <a href="#" id="openQuoteModalBtnAlt" class="action-button">Get a Quote</a>
                    </div>
                </div>
            </div>
        </section>

        <div class="wave-divider" style="background:var(--card-bg);"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 55" preserveAspectRatio="none" height="55">
                <path fill="#F1F1F1" d="M0,28 C360,55 1080,0 1440,28 L1440,55 L0,55 Z" />
            </svg></div>

        <section class="content-section alt-bg">
            <div class="container">
                <div class="layout-grid reverse">
                    <div class="grid-text-col reveal-left">
                        <div class="section-eyebrow">Who We Are</div>
                        <h2 class="gradient-text">Introduction</h2>
                        <p>Ark Canton Enterprises Private Limited is driven by a commitment to becoming a premier worldwide provider of exceptional products, unparalleled services, and complete client satisfaction. As a dynamic and forward-thinking company, we offer a vast and diverse portfolio of brands and products, catering to a wide spectrum of market needs.</p>
                        <p>Delivering the best service and satisfaction in every interaction, making Ark Canton Enterprises the trusted partner for businesses seeking quality, variety, and expert support worldwide.</p>
                    </div>
                    <div class="grid-video-col reveal-right">
                        <video id="infoVideo" src="videos/Arkcanton_Info.mp4" autoplay muted loop playsinline style="border-radius:16px;"></video>
                        <button id="volumeToggleBtn" class="video-volume-btn" aria-label="Unmute">
                            <svg class="icon-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z" />
                            </svg>
                            <svg class="icon-unmuted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="display:none;">
                                <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c3.98-.91 7-4.49 7-8.77s-3.02-7.86-7-8.77z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="about-section">
            <div class="container about-content">
                <div class="about-text reveal-left">
                    <div class="section-eyebrow">Our Story</div>
                    <h2 class="gradient-text">The Architects Behind the Ark</h2>
                    <p>Ark Canton Enterprises was founded on the principle of providing resilient and reliable technology solutions. Our team of certified experts acts as an extension of your business, dedicated to navigating the complexities of the digital world so you can focus on growth.</p>
                    <p>We believe in building partnerships, not just client lists. Your success is our ultimate metric.</p>
                </div>
                <div class="stats-container reveal-right">
                    <div class="stat"><span class="stat-number gradient-text" data-final="1500">0</span><span class="stat-suffix">+</span><span class="stat-label">Projects Completed</span></div>
                    <div class="stat"><span class="stat-number gradient-text" data-final="99">0</span><span class="stat-suffix">%</span><span class="stat-label">Client Satisfaction</span></div>
                    <div class="stat"><span class="stat-number gradient-text" data-final="8">0</span><span class="stat-suffix">+</span><span class="stat-label">Years of Experience</span></div>
                </div>
            </div>
        </section>

        <!-- CTA + Ticker -->
        <section class="cta-section">
            <div class="ticker-bar">
                <div class="ticker-inner">
                    <span>Managed IT Services</span><span>Cloud Solutions</span><span>Cybersecurity</span><span>Hardware Sales</span><span>Printer Rental</span><span>Device as a Service</span><span>24/7 Support</span><span>AV Solutions</span>
                    <span>Managed IT Services</span><span>Cloud Solutions</span><span>Cybersecurity</span><span>Hardware Sales</span><span>Printer Rental</span><span>Device as a Service</span><span>24/7 Support</span><span>AV Solutions</span>
                </div>
            </div>
            <div class="container reveal">
                <p>"You don't have to be good to start... you just have to start to be good!"</p>
            </div>
        </section>

        <!-- <section id="contact" class="contact-section">
            <div class="container reveal">
                <div class="section-eyebrow" style="display:inline-flex;">Let's Talk</div>
                <h2 class="gradient-text">Embark With Us</h2>
                <p>Ready to build your digital stronghold? Let's start the conversation.</p>
                <form class="contact-form" action="index.php#contact" method="POST">
                    <?php if ($message_sent): ?>
                        <div class="form-success-message">Your message has been sent to sales@arkcanton.com.</div>
                    <?php elseif ($error_message !== ''): ?>
                        <div class="form-error-message"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <div class="input-wrap"><input type="text" name="name" class="form-input" placeholder="Your Name" value="<?php echo htmlspecialchars($contact_name, ENT_QUOTES, 'UTF-8'); ?>" required></div>
                    <div class="input-wrap"><input type="email" name="email" class="form-input" placeholder="Your Email" value="<?php echo htmlspecialchars($contact_email, ENT_QUOTES, 'UTF-8'); ?>" required></div>
                    <div class="input-wrap"><textarea class="form-input" name="message" rows="5" placeholder="Your Message" required><?php echo htmlspecialchars($contact_message, ENT_QUOTES, 'UTF-8'); ?></textarea></div>
                    <button type="submit" name="submit_form" class="submit-button">Send Message</button>
                </form>
            </div>
        </section> -->
    </main>

    <!-- Quote Modal -->
    <div id="quoteModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Request a Quote</h3>
                <p>Fill in your details and we'll get back to you shortly.</p>
                <button id="closeQuoteModalBtn" class="modal-close-btn" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="quoteForm">
                    <div class="form-row">
                        <div class="form-group"><label for="companyName">Company Name</label><input type="text" id="companyName" name="companyName" class="form-input" required placeholder="Your Company"></div>
                        <div class="form-group"><label for="contactPerson">Contact Person</label><input type="text" id="contactPerson" name="contactPerson" class="form-input" required placeholder="Full Name"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="mobileNumber">Mobile Number</label><input type="tel" id="mobileNumber" name="mobileNumber" class="form-input" required placeholder="+91 XXXXX XXXXX"></div>
                        <div class="form-group"><label for="emailId">Email Address</label><input type="email" id="emailId" name="emailId" class="form-input" required placeholder="you@company.com"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="jobTitle">Job Title</label><input type="text" id="jobTitle" name="jobTitle" class="form-input" placeholder="e.g. IT Manager"></div>
                        <div class="form-group"><label for="city">City</label><input type="text" id="city" name="city" class="form-input" required placeholder="Chennai"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="state">State</label><input type="text" id="state" name="state" class="form-input" required placeholder="Tamil Nadu"></div>
                        <div class="form-group"><label for="serviceRequired">Service Required</label><input type="text" id="serviceRequired" name="serviceRequired" class="form-input" required placeholder="e.g. Printer Rental"></div>
                    </div>
                    <button type="submit" class="submit-button">Send Request &rarr;</button>
                    <div id="form-messages"></div>
                </form>
            </div>
        </div>
    </div>

   

   

   <?php require_once("footer.php") ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/TextPlugin.min.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* Page Loader — original */
            const loader = document.getElementById('page-loader');
            setTimeout(() => loader.classList.add('loaded'), 2400);

            /* Cursor Glow */
            const glow = document.getElementById('cursorGlow');
            if (glow) document.addEventListener('mousemove', e => {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            });

            /* Particle Canvas */
            const canvas = document.getElementById('particle-canvas');
            const ctx = canvas.getContext('2d');

            function resizeCanvas() {
                canvas.width = canvas.offsetWidth;
                canvas.height = canvas.offsetHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            class Particle {
                constructor() {
                    this.reset();
                }
                reset() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2.5 + .5;
                    this.speedX = (Math.random() - .5) * .6;
                    this.speedY = (Math.random() - .5) * .6;
                    this.opacity = Math.random() * .5 + .1;
                    this.color = Math.random() > .5 ? '#00b3a9' : '#e11e64';
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = this.color;
                    ctx.globalAlpha = this.opacity;
                    ctx.fill();
                    ctx.globalAlpha = 1;
                }
            }
            const particles = Array.from({
                length: 80
            }, () => new Particle());
            (function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                requestAnimationFrame(animate);
            })();

            /* Nav */
            const nav = document.querySelector('nav');
            const hamburger = document.getElementById('hamburgerBtn');
            const navLinks = document.getElementById('navLinks');
            const btt = document.getElementById('backToTop');

            window.addEventListener('scroll', () => {
                nav.classList.toggle('scrolled', window.scrollY > 10);
                btt?.classList.toggle('visible', window.scrollY > 400);
            });
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navLinks.classList.toggle('nav-active');
            });
            document.querySelectorAll('.nav-links .has-dropdown > a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth <= 1024) {
                        e.preventDefault();
                        this.parentElement.classList.toggle('open');
                    }
                });
            });

            /* Typewriter */
            const twEl = document.getElementById('hero-typewriter');
            const phrases = ['Reliable IT Sales, Resilient Service, and Robust Solutions.', 'Your trusted technology partner in Chennai.', 'Managed Print · Cloud · Cybersecurity · Hardware.'];
            let pIdx = 0,
                cIdx = 0,
                del = false;

            function typeWriter() {
                const p = phrases[pIdx];
                if (del) {
                    twEl.textContent = p.substring(0, cIdx--);
                    if (cIdx < 0) {
                        del = false;
                        pIdx = (pIdx + 1) % phrases.length;
                        setTimeout(typeWriter, 500);
                        return;
                    }
                    setTimeout(typeWriter, 40);
                } else {
                    twEl.textContent = p.substring(0, ++cIdx);
                    if (cIdx === p.length) {
                        del = true;
                        setTimeout(typeWriter, 2200);
                        return;
                    }
                    setTimeout(typeWriter, 55);
                }
            }
            setTimeout(typeWriter, 2800);

            /* Slider + dots */
            const slides = document.querySelectorAll('.hero-slider-section .slide');
            const nextBtn = document.querySelector('.slider-arrow.next');
            const prevBtn = document.querySelector('.slider-arrow.prev');
            const progBar = document.getElementById('progressBar');
            const dotsWrap = document.getElementById('sliderDots');
            const DUR = 5000;
            let curIdx = 0,
                sliderInterval;

            slides.forEach((_, i) => {
                const d = document.createElement('button');
                d.className = 'slider-dot' + (i === 0 ? ' active' : '');
                d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
                d.addEventListener('click', () => {
                    showSlide(i);
                    startSlider();
                });
                dotsWrap.appendChild(d);
            });
            const dots = dotsWrap.querySelectorAll('.slider-dot');

            function showSlide(idx) {
                slides.forEach(s => s.classList.remove('active'));
                dots.forEach(d => d.classList.remove('active'));
                slides[idx].classList.add('active');
                dots[idx].classList.add('active');
                if (progBar) {
                    progBar.classList.remove('progress-bar-animate');
                    void progBar.offsetWidth;
                    progBar.classList.add('progress-bar-animate');
                }
            }

            function nextSlide() {
                curIdx = (curIdx + 1) % slides.length;
                showSlide(curIdx);
            }

            function prevSlide() {
                curIdx = (curIdx - 1 + slides.length) % slides.length;
                showSlide(curIdx);
            }

            function startSlider() {
                clearInterval(sliderInterval);
                sliderInterval = setInterval(nextSlide, DUR);
                showSlide(curIdx);
            }
            nextBtn?.addEventListener('click', () => {
                nextSlide();
                startSlider();
            });
            prevBtn?.addEventListener('click', () => {
                prevSlide();
                startSlider();
            });
            if (slides.length > 0) startSlider();

            /* Hero headline stagger */
            document.querySelectorAll('.hero-headline span').forEach((span, i) => {
                setTimeout(() => {
                    span.style.transition = 'opacity .6s ease, transform .6s cubic-bezier(0.34,1.56,0.64,1)';
                    span.style.opacity = '1';
                    span.style.transform = 'translateY(0)';
                }, 2500 + i * 100);
            });

            /* 3D tilt on service cards */
            document.querySelectorAll('.service-card').forEach(card => {
                card.addEventListener('mousemove', e => {
                    const r = card.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width - .5;
                    const y = (e.clientY - r.top) / r.height - .5;
                    card.style.transform = `perspective(900px) rotateY(${x*14}deg) rotateX(${-y*14}deg) translateY(-10px)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transition = 'transform .5s cubic-bezier(0.34,1.56,0.64,1),box-shadow .5s ease,border-color .45s ease';
                    card.style.transform = '';
                    setTimeout(() => card.style.transition = '', 600);
                });
            });

            /* Video volume */
            const video = document.getElementById('infoVideo');
            const volBtn = document.getElementById('volumeToggleBtn');
            if (video && volBtn) {
                const mi = volBtn.querySelector('.icon-muted');
                const ui = volBtn.querySelector('.icon-unmuted');
                volBtn.addEventListener('click', () => {
                    video.muted = !video.muted;
                    mi.style.display = video.muted ? 'block' : 'none';
                    ui.style.display = video.muted ? 'none' : 'block';
                });
            }

            /* Scroll reveal */
            const revObs = new IntersectionObserver((entries) => {
                entries.forEach((entry, i) => {
                    if (!entry.isIntersecting) return;
                    setTimeout(() => entry.target.classList.add('revealed'), i * 80);
                    revObs.unobserve(entry.target);
                });
            }, {
                threshold: .12
            });
            document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => revObs.observe(el));

            /* Section eyebrow fade-in */
            const eyeObs = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.style.transition = 'opacity .6s ease, transform .6s cubic-bezier(0.16,1,0.3,1)';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                    eyeObs.unobserve(entry.target);
                });
            }, {
                threshold: .2
            });
            document.querySelectorAll('.section-eyebrow').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateX(-18px)';
                eyeObs.observe(el);
            });

            /* Stats counter — eased */
            const statsEl = document.querySelector('.stats-container');
            if (statsEl) {
                const sObs = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        document.querySelectorAll('.stat-number').forEach((el, i) => {
                            const target = parseInt(el.dataset.final, 10);
                            const dur = 1600;
                            const start = performance.now();
                            setTimeout(() => {
                                (function tick(ts) {
                                    const p = Math.min((ts - start) / dur, 1);
                                    const eased = 1 - Math.pow(1 - p, 3);
                                    el.textContent = Math.floor(eased * target);
                                    if (p < 1) requestAnimationFrame(tick);
                                    else el.textContent = target;
                                })(performance.now());
                            }, i * 150);
                        });
                        sObs.unobserve(statsEl);
                    });
                }, {
                    threshold: .5
                });
                sObs.observe(statsEl);
            }

            /* Footer column stagger */
            const footerCols = document.querySelectorAll('.footer-column');
            const fObs = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    footerCols.forEach((col, i) => {
                        setTimeout(() => {
                            col.style.transition = 'opacity .6s ease, transform .6s cubic-bezier(0.16,1,0.3,1)';
                            col.style.opacity = '1';
                            col.style.transform = 'translateY(0)';
                        }, i * 100);
                    });
                    fObs.unobserve(entry.target);
                });
            }, {
                threshold: .15
            });
            footerCols.forEach(c => {
                c.style.opacity = '0';
                c.style.transform = 'translateY(28px)';
            });
            if (footerCols.length) fObs.observe(footerCols[0]);

            /* GSAP horizontal scroll */
            if (typeof gsap !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                const svcSection = document.querySelector('.services-section');
                const scrollWrap = document.querySelector('.horizontal-scroll-wrapper');
                const scrollCont = document.querySelector('.horizontal-scroll-container');
                const panels = gsap.utils.toArray('.service-panel');
                if (svcSection && scrollWrap && scrollCont && panels.length > 0) {
                    window.addEventListener('load', () => {
                        const last = panels[panels.length - 1];
                        const endPos = last.offsetLeft + last.offsetWidth / 2 - window.innerWidth / 2;
                        gsap.to(scrollCont, {
                            x: -endPos,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: svcSection,
                                start: 'top top',
                                end: () => `+=${scrollWrap.offsetWidth}`,
                                scrub: 1,
                                pin: scrollWrap,
                                invalidateOnRefresh: true,
                                anticipatePin: 1
                            }
                        });
                    });
                }
                gsap.utils.toArray('.content-section,.about-section,.cta-section,.contact-section').forEach(section => {
                    gsap.from(section, {
                        opacity: 0,
                        y: 30,
                        duration: .8,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: section,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        }
                    });
                });
                gsap.utils.toArray('.service-card').forEach(card => {
                    gsap.from(card, {
                        scale: .9,
                        opacity: 0,
                        duration: .6,
                        ease: 'back.out(1.5)',
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 80%',
                            toggleActions: 'play none none none'
                        }
                    });
                });
            }

            /* Quote modal */
            const quoteModal = document.getElementById('quoteModal');
            const closeQBtn = document.getElementById('closeQuoteModalBtn');
            const quoteForm = document.getElementById('quoteForm');
            const formMsgs = document.getElementById('form-messages');
            const openBtns = ['openQuoteModalBtn', 'openQuoteModalBtnAlt'].map(id => document.getElementById(id)).filter(Boolean);
            const openQM = e => {
                if (e) e.preventDefault();
                quoteModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };
            const closeQM = () => {
                quoteModal.classList.remove('active');
                document.body.style.overflow = '';
            };
            openBtns.forEach(b => b.addEventListener('click', openQM));
            closeQBtn?.addEventListener('click', closeQM);
            quoteModal.addEventListener('click', e => {
                if (e.target === quoteModal) closeQM();
            });
            quoteForm?.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = quoteForm.querySelector('.submit-button');
                btn.textContent = 'Sending…';
                btn.disabled = true;
                fetch('send_quote_email.php', {
                    method: 'POST',
                    body: new FormData(quoteForm)
                }).then(r => r.json()).then(data => {
                    formMsgs.className = data.status === 'success' ? 'form-success-message' : 'form-error-message';
                    formMsgs.textContent = data.message;
                    if (data.status === 'success') {
                        quoteForm.reset();
                        setTimeout(closeQM, 3000);
                    }
                }).catch(() => {
                    formMsgs.className = 'form-error-message';
                    formMsgs.textContent = 'An unexpected error occurred.';
                }).finally(() => {
                    btn.textContent = 'Send Request →';
                    btn.disabled = false;
                });
            });

            /* Legal modals */
            document.querySelectorAll('[data-modal-target]').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.preventDefault();
                    const m = document.querySelector(btn.dataset.modalTarget);
                    if (m) {
                        m.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });
            document.querySelectorAll('[data-modal-close]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const m = btn.closest('.legal-modal');
                    if (m) {
                        m.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                });
            });
            document.querySelectorAll('.legal-modal').forEach(m => {
                m.addEventListener('click', e => {
                    if (e.target === m) {
                        m.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                });
            });
            document.addEventListener('keydown', e => {
                if (e.key !== 'Escape') return;
                quoteModal.classList.remove('active');
                document.querySelectorAll('.legal-modal').forEach(m => m.classList.remove('active'));
                document.body.style.overflow = '';
            });

            /* Feather icons */
            if (typeof feather !== 'undefined') feather.replace();

            /* Button ripple */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.action-button,.submit-button,.slide-cta').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect();
                    const sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,.3);transform:scale(0);pointer-events:none;animation:rpl .6s linear forwards;`;
                    btn.style.position = 'relative';
                    btn.style.overflow = 'hidden';
                    btn.appendChild(s);
                    s.addEventListener('animationend', () => s.remove());
                });
            });

        });
    </script>
</body>

</html>
