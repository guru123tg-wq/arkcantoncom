<?php
session_start();

/* ═══════════════════════════════════════════════════════
   NEWSLETTER SUBSCRIPTION HANDLER
   Triggered via AJAX POST with action=nl_subscribe
   Uses raw-socket SMTP (same pattern as log_service.php / contact.php)
═══════════════════════════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'nl_subscribe') {
    header('Content-Type: application/json');

    $firstName = htmlspecialchars(strip_tags(trim($_POST['first_name'] ?? '')));
    $lastName  = htmlspecialchars(strip_tags(trim($_POST['last_name']  ?? '')));
    $email     = filter_var(trim($_POST['email']   ?? ''), FILTER_SANITIZE_EMAIL);
    $country   = htmlspecialchars(strip_tags(trim($_POST['country']  ?? '')));
    $company   = htmlspecialchars(strip_tags(trim($_POST['company']  ?? '')));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }
    if (empty($country)) {
        echo json_encode(['success' => false, 'message' => 'Country is required.']);
        exit;
    }

    /* ── SMTP credentials (same across all ACE mail pages) ── */
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $smtpUser = 'guru123tg@gmail.com';
    $smtpPass = 'zifognhbmcvdswgb';
    $adminTo  = 'guru123tg@gmail.com';

    /* ── Build the notification email body ── */
    $subject  = '=?UTF-8?B?' . base64_encode('New Blog Subscription — ARK Canton') . '?=';

    $body  = "A new subscriber has signed up for ARK Canton blog updates.\r\n\r\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n";
    $body .= "  Subscriber Details\r\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n";
    $body .= "First Name : {$firstName}\r\n";
    $body .= "Last Name  : {$lastName}\r\n";
    $body .= "Email      : {$email}\r\n";
    $body .= "Country    : {$country}\r\n";
    $body .= "Company    : {$company}\r\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\r\n";
    $body .= "Submitted  : " . date('d M Y, H:i:s') . "\r\n";

    /* ── Raw-socket SMTP function (project standard) ── */
    function ace_smtp_send($host, $port, $user, $pass, $fromAddr, $fromName, $toAddr, $subject, $body)
    {
        $errno = 0;
        $errstr = '';
        $sock = fsockopen($host, $port, $errno, $errstr, 15);
        if (!$sock) return false;

        $read = function () use ($sock) {
            return fgets($sock, 515);
        };
        $send = function ($cmd) use ($sock) {
            fputs($sock, $cmd . "\r\n");
        };

        $read(); // 220 greeting
        $send("EHLO " . gethostname());
        while (($line = $read()) !== false) {
            if (substr($line, 3, 1) === ' ') break;
        }

        $send("STARTTLS");
        $read(); // 220 proceed

        stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);

        $send("EHLO " . gethostname());
        while (($line = $read()) !== false) {
            if (substr($line, 3, 1) === ' ') break;
        }

        $send("AUTH LOGIN");
        $read(); // 334 Username
        $send(base64_encode($user));
        $read(); // 334 Password
        $send(base64_encode($pass));
        $authResp = $read(); // 235 OK or 535 fail
        if (strpos($authResp, '235') === false) {
            fclose($sock);
            return false;
        }

        $send("MAIL FROM:<{$fromAddr}>");
        $read();
        $send("RCPT TO:<{$toAddr}>");
        $read();
        $send("DATA");
        $read(); // 354

        $headers  = "From: {$fromName} <{$fromAddr}>\r\n";
        $headers .= "To: {$toAddr}\r\n";
        $headers .= "Subject: {$subject}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "X-Mailer: ARK Canton Blog System\r\n";

        $send($headers . "\r\n" . $body . "\r\n.");
        $dataResp = $read(); // 250 OK
        $send("QUIT");
        fclose($sock);

        return strpos($dataResp, '250') !== false;
    }

    /* ── Send admin notification ── */
    $sent = ace_smtp_send(
        $smtpHost,
        $smtpPort,
        $smtpUser,
        $smtpPass,
        'noreply@arkcanton.com',
        'ARK Canton Blog',
        $adminTo,
        $subject,
        $body
    );

    /* ── Send subscriber confirmation ── */
    $confSubject = '=?UTF-8?B?' . base64_encode('Subscribed to ARK Canton Blog Updates') . '?=';
    $confBody  = "Hi {$firstName},\r\n\r\n";
    $confBody .= "Thank you for subscribing to the ARK Canton blog!\r\n\r\n";
    $confBody .= "You'll receive our latest insights on printing solutions, managed print services,\r\n";
    $confBody .= "IT products, hardware, security, and more.\r\n\r\n";
    $confBody .= "Visit our blog anytime: https://www.arkcanton.com/blogs.php\r\n\r\n";
    $confBody .= "Best regards,\r\n";
    $confBody .= "The ARK Canton Team\r\n";
    $confBody .= "https://www.arkcanton.com\r\n";

    ace_smtp_send(
        $smtpHost,
        $smtpPort,
        $smtpUser,
        $smtpPass,
        $smtpUser,
        'ARK Canton',
        $email,
        $confSubject,
        $confBody
    );

    /* Always return success for UX (even if SMTP hiccups) */
    echo json_encode(['success' => true]);
    exit;
}

$page_title       = 'Our Blog | Insights & News from ARK Canton';
$page_description = 'Explore the latest insights, tips, and innovations in printing solutions, managed print services, and IT products from the experts at ARK Canton.';
$page_keywords    = 'it products, buy cartridge online, copier printer rental in chennai, photocopiers supplier chennai, printer services, managed print services, printer blog, printing solutions';
require_once('header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <meta name="keywords" content="<?php echo $page_keywords; ?>">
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

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* ── HERO ── */
        .page-hero {
            height: 560px;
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
            background-image: linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0;
            animation: gridIn 1s ease .3s forwards;
        }

        @keyframes gridIn {
            to {
                opacity: 1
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
            max-width: 560px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .8s var(--ease) .54s forwards;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 0;
            margin-top: 40px;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .8s var(--ease) .7s forwards;
            flex-wrap: wrap;
        }

        .hero-stat {
            padding: 14px 36px;
            border-right: 1px solid rgba(255, 255, 255, .08);
            text-align: center;
        }

        .hero-stat:last-child {
            border-right: none;
        }

        .hero-stat__num {
            font-family: var(--font-display);
            font-size: 1.7rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .hero-stat__label {
            font-size: .72rem;
            color: rgba(255, 255, 255, .35);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: .1em;
            font-weight: 600;
        }

        .scroll-cue {
            position: absolute;
            bottom: 96px;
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

        /* ── FEATURED SLIDER ── */
        .featured-slider-section {
            position: relative;
            z-index: 1;
            background: var(--ink-soft);
            overflow: hidden;
        }

        .featured-slider-section::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--teal-1), var(--teal-4), var(--teal-1));
            z-index: 2;
        }

        .fs-track-wrap {
            overflow: hidden;
            position: relative;
        }

        .fs-track {
            display: flex;
            transition: transform .6s var(--ease);
            will-change: transform;
        }

        .fs-slide {
            min-width: 100%;
            display: flex;
            align-items: stretch;
            min-height: 320px;
        }

        @media(max-width:860px) {
            .fs-slide {
                flex-direction: column;
                min-height: auto;
            }
        }

        .fs-img {
            width: 44%;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }

        .fs-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(.75) saturate(1.1);
            transition: transform .7s var(--ease);
        }

        .fs-slide.active .fs-img img {
            transform: scale(1.03);
        }

        .fs-img::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, transparent 60%, var(--ink-soft));
        }

        @media(max-width:860px) {
            .fs-img {
                width: 100%;
                height: 220px;
            }

            .fs-img::after {
                background: linear-gradient(to bottom, transparent 60%, var(--ink-soft));
            }
        }

        .fs-content {
            flex: 1;
            padding: 48px 52px 48px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        @media(max-width:860px) {
            .fs-content {
                padding: 28px 24px 34px;
            }
        }

        .featured-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 179, 169, .15);
            border: 1px solid rgba(0, 179, 169, .3);
            border-radius: 999px;
            padding: 4px 14px;
            font-family: var(--font-display);
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-4);
            margin-bottom: 16px;
            width: fit-content;
        }

        .featured-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2s ease infinite;
        }

        .fs-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .fs-meta__item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .78rem;
            color: rgba(255, 255, 255, .35);
        }

        .fs-meta__item svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .fs-content h2 {
            font-family: var(--font-display);
            font-size: clamp(1.3rem, 2.4vw, 1.9rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 12px;
            letter-spacing: -.018em;
        }

        .fs-content p {
            font-size: .93rem;
            color: rgba(255, 255, 255, .5);
            line-height: 1.75;
            margin-bottom: 24px;
            max-width: 520px;
        }

        .fs-footer {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .featured-cta {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .86rem;
            font-weight: 700;
            letter-spacing: .04em;
            position: relative;
            overflow: hidden;
            transition: transform .25s var(--ease), box-shadow .3s;
            box-shadow: 0 6px 22px rgba(0, 96, 112, .28);
        }

        .featured-cta::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease;
        }

        .featured-cta:hover::after {
            transform: translateX(100%);
        }

        .featured-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(0, 96, 112, .38);
        }

        .featured-cta svg {
            width: 15px;
            height: 15px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .fs-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 52px 22px 48px;
            background: var(--ink-soft);
            border-top: 1px solid rgba(255, 255, 255, .06);
            position: relative;
            z-index: 3;
            flex-wrap: wrap;
        }

        @media(max-width:860px) {
            .fs-controls {
                padding: 14px 24px 18px;
            }
        }

        .fs-dots {
            display: flex;
            align-items: center;
            gap: 7px;
            flex: 1;
        }

        .fs-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            border: none;
            cursor: pointer;
            padding: 0;
            transition: background .3s, transform .3s;
            flex-shrink: 0;
        }

        .fs-dot.active {
            background: var(--teal-4);
            transform: scale(1.3);
        }

        .fs-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .12);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .25s, transform .2s;
            flex-shrink: 0;
        }

        .fs-btn:hover {
            background: rgba(0, 179, 169, .25);
            border-color: rgba(0, 221, 208, .4);
            transform: scale(1.08);
        }

        .fs-btn svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .fs-counter {
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            color: rgba(255, 255, 255, .3);
            letter-spacing: .08em;
            white-space: nowrap;
        }

        /* ── SEARCH SECTION ── */
        .search-section {
            padding: 64px 0 52px;
            position: relative;
            z-index: 1;
        }

        .search-section .section-header {
            margin-bottom: 32px;
        }

        .search-section .section-header h2 {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.02em;
            margin-bottom: 8px;
        }

        .search-section .section-header p {
            font-size: .95rem;
            color: var(--text-muted);
        }

        .search-bar-row {
            display: flex;
            gap: 10px;
            max-width: 720px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-hero-wrap {
            display: flex;
            gap: 10px;
            flex: 1;
            min-width: 260px;
        }

        .search-hero-input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: 1rem;
            color: var(--ink);
            outline: none;
            transition: border-color .25s, box-shadow .25s;
            background: var(--surface);
        }

        .search-hero-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 4px rgba(0, 179, 169, .12);
        }

        .search-hero-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .04em;
            transition: transform .2s, box-shadow .2s;
            white-space: nowrap;
        }

        .search-hero-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-teal);
        }

        .search-hero-btn svg {
            width: 17px;
            height: 17px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .search-clear-btn {
            padding: 14px 20px;
            background: var(--surface);
            color: var(--text-muted);
            border: 2px solid var(--surface-3);
            border-radius: var(--radius-sm);
            cursor: pointer;
            display: none;
            align-items: center;
            gap: 7px;
            font-family: var(--font-display);
            font-size: .85rem;
            font-weight: 700;
            letter-spacing: .03em;
            transition: border-color .2s, color .2s, background .2s;
            white-space: nowrap;
        }

        .search-clear-btn.visible {
            display: flex;
        }

        .search-clear-btn:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            background: rgba(0, 179, 169, .05);
        }

        .search-clear-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .filter-chips-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 16px;
            align-items: center;
        }

        .filter-chip-label {
            font-size: .75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-right: 4px;
            white-space: nowrap;
        }

        .filter-chip {
            padding: 6px 14px;
            background: var(--surface);
            border: 1.5px solid var(--surface-3);
            border-radius: 100px;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            transition: all .2s;
            white-space: nowrap;
        }

        .filter-chip:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            background: rgba(0, 179, 169, .05);
        }

        .filter-chip.active {
            background: var(--teal-1);
            border-color: var(--teal-1);
            color: #fff;
        }

        .results-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 32px 0 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .results-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .results-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: 100px;
            padding: 4px 14px;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            color: var(--teal-2);
        }

        .results-count-badge span {
            color: var(--teal-1);
        }

        .results-label {
            font-size: .82rem;
            color: var(--text-muted);
        }

        .results-label strong {
            color: var(--ink);
        }

        .sort-select {
            padding: 7px 12px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .82rem;
            color: var(--text-body);
            background: var(--surface);
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .sort-select:focus {
            border-color: var(--teal-3);
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 22px;
        }

        @media(max-width:680px) {
            .articles-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Article Card ── */
        .art-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: transform .35s var(--ease), box-shadow .35s;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .art-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .35s var(--ease);
            z-index: 2;
        }

        .art-card:hover::before {
            transform: scaleX(1);
        }

        .art-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-teal);
        }

        .art-card__img {
            height: 180px;
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
        }

        .art-card__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s var(--ease);
        }

        .art-card:hover .art-card__img img {
            transform: scale(1.06);
        }

        .art-card__cat {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(0, 20, 30, .68);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(0, 221, 208, .24);
            color: var(--teal-4);
            padding: 4px 12px;
            border-radius: 100px;
            font-family: var(--font-display);
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .art-card__read-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0, 20, 30, .68);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, .1);
            color: rgba(255, 255, 255, .7);
            padding: 4px 10px;
            border-radius: 100px;
            font-family: var(--font-display);
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .05em;
        }

        .art-card__body {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .art-card__date {
            font-size: .72rem;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .art-card__date::before {
            content: '';
            display: inline-block;
            width: 10px;
            height: 1.5px;
            background: var(--teal-3);
        }

        .art-card__title {
            font-family: var(--font-display);
            font-size: .97rem;
            font-weight: 700;
            line-height: 1.4;
            color: var(--ink);
            margin-bottom: 10px;
        }

        .art-card__title a {
            text-decoration: none;
            color: inherit;
            transition: color .2s;
        }

        .art-card__title a:hover {
            color: var(--teal-2);
        }

        .art-card__exc {
            font-size: .82rem;
            line-height: 1.68;
            color: var(--text-muted);
            margin-bottom: 16px;
            flex: 1;
        }

        .art-card__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 14px;
        }

        .art-card__tag {
            display: inline-block;
            padding: 3px 10px;
            background: rgba(0, 179, 169, .07);
            border: 1px solid rgba(0, 179, 169, .18);
            border-radius: 999px;
            font-size: .67rem;
            font-weight: 600;
            color: var(--teal-2);
        }

        .art-card__footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            gap: 8px;
        }

        /* Preview button */
        .art-card__preview-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 13px;
            border-radius: var(--radius-sm);
            border: 1.5px solid rgba(0, 179, 169, .3);
            background: rgba(0, 179, 169, .06);
            cursor: pointer;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            color: var(--teal-2);
            transition: border-color .2s, color .2s, background .2s, transform .2s;
        }

        .art-card__preview-btn svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .art-card__preview-btn:hover {
            border-color: var(--teal-3);
            color: var(--teal-1);
            background: rgba(0, 179, 169, .12);
            transform: translateY(-1px);
        }

        .art-card__quote {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 13px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--surface-3);
            background: transparent;
            text-decoration: none;
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            color: var(--text-muted);
            transition: border-color .2s, color .2s, background .2s;
        }

        .art-card__quote svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .art-card__quote:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            background: rgba(0, 179, 169, .06);
        }

        .hl {
            background: rgba(0, 179, 169, .18);
            color: var(--teal-1);
            border-radius: 2px;
            padding: 0 2px;
        }

        .search-empty {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .search-empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(0, 179, 169, .08);
            border: 1.5px solid rgba(0, 179, 169, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .search-empty-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--teal-3);
            fill: none;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .search-empty h3 {
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .search-empty p {
            font-size: .9rem;
            line-height: 1.7;
        }

        .load-more-wrap {
            text-align: center;
            margin-top: 36px;
        }

        .load-more-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 13px 32px;
            background: var(--surface);
            border: 2px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .88rem;
            font-weight: 700;
            color: var(--text-body);
            cursor: pointer;
            transition: border-color .25s, color .25s, transform .2s, box-shadow .25s;
        }

        .load-more-btn:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            transform: translateY(-2px);
            box-shadow: var(--shadow-teal);
        }

        .load-more-btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .load-more-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ── TOPICS ── */
        .topics-section {
            padding: 0 0 80px;
            position: relative;
            z-index: 1;
        }

        .section-header {
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.02em;
            margin-bottom: 8px;
        }

        .section-header p {
            font-size: .95rem;
            color: var(--text-muted);
        }

        .topics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 16px;
            margin-top: 40px;
        }

        .topic-card {
            background: var(--surface);
            border-radius: var(--radius-md);
            padding: 22px 18px;
            border: 1.5px solid var(--surface-3);
            text-align: center;
            cursor: pointer;
            transition: transform .3s var(--ease), box-shadow .3s, border-color .3s;
            text-decoration: none;
            display: block;
        }

        .topic-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-teal);
            border-color: rgba(0, 179, 169, .3);
        }

        .topic-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            margin: 0 auto 12px;
            background: rgba(0, 179, 169, .08);
            border: 1px solid rgba(0, 179, 169, .16);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .3s, border-color .3s;
        }

        .topic-card:hover .topic-icon {
            background: rgba(0, 179, 169, .18);
            border-color: rgba(0, 179, 169, .35);
        }

        .topic-icon svg {
            width: 20px;
            height: 20px;
            stroke: var(--teal-2);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .topic-name {
            font-family: var(--font-display);
            font-size: .86rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 4px;
        }

        .topic-count {
            font-size: .74rem;
            color: var(--text-muted);
        }

        /* ── SLIDE-IN PANEL ── */
        .tap-overlay {
            position: fixed;
            inset: 0;
            z-index: 2900;
            background: rgba(10, 15, 20, .55);
            backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .35s ease, visibility .35s ease;
        }

        .tap-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .tap-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 2901;
            width: min(700px, 100vw);
            background: var(--surface);
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform .45s var(--ease);
            box-shadow: -12px 0 48px rgba(0, 0, 0, .12);
        }

        .tap-overlay.open .tap-panel {
            transform: translateX(0);
        }

        .tap-panel__head {
            padding: 28px 32px 22px;
            border-bottom: 1px solid var(--surface-3);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-shrink: 0;
            background: var(--surface);
        }

        .tap-panel__head-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .tap-cat-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: 999px;
            padding: 4px 14px;
            font-family: var(--font-display);
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--teal-2);
            width: fit-content;
        }

        .tap-cat-badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--teal-3);
        }

        .tap-panel__head h2 {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.018em;
            line-height: 1.2;
        }

        .tap-panel__head p {
            font-size: .85rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .tap-close {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            color: var(--text-muted);
            flex-shrink: 0;
            transition: background .2s, transform .3s, color .2s;
        }

        .tap-close:hover {
            background: var(--surface-3);
            transform: rotate(90deg);
            color: var(--ink);
        }

        .tap-panel__body {
            flex: 1;
            overflow-y: auto;
            padding: 28px 32px 40px;
        }

        .tap-article-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .tap-article {
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            border-radius: var(--radius-md);
            overflow: hidden;
            display: flex;
            transition: box-shadow .3s, border-color .3s;
        }

        .tap-article:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(0, 179, 169, .25);
        }

        .tap-article__img {
            width: 130px;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }

        .tap-article__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s var(--ease);
        }

        .tap-article:hover .tap-article__img img {
            transform: scale(1.06);
        }

        .tap-article__content {
            padding: 18px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }

        .tap-article__meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tap-article__date {
            font-size: .72rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .tap-article__date::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 1px;
            background: var(--text-muted);
        }

        .tap-article__read {
            font-size: .68rem;
            color: var(--text-muted);
            background: var(--surface-3);
            padding: 2px 9px;
            border-radius: 999px;
            font-weight: 600;
            font-family: var(--font-display);
        }

        .tap-article__title {
            font-family: var(--font-display);
            font-size: .97rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.38;
        }

        .tap-article__excerpt {
            font-size: .82rem;
            line-height: 1.62;
            color: var(--text-muted);
        }

        .tap-article__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .tap-article__tag {
            display: inline-block;
            padding: 3px 9px;
            background: rgba(0, 179, 169, .07);
            border: 1px solid rgba(0, 179, 169, .18);
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 600;
            color: var(--teal-2);
        }

        .tap-article__footer {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tap-read-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            text-decoration: none;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .04em;
            position: relative;
            overflow: hidden;
            transition: transform .22s, box-shadow .3s;
            box-shadow: 0 4px 16px rgba(0, 96, 112, .2);
            cursor: pointer;
            border: none;
        }

        .tap-read-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 96, 112, .32);
        }

        .tap-read-btn svg {
            width: 12px;
            height: 12px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .tap-quote-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            background: transparent;
            border: 1.5px solid var(--surface-3);
            text-decoration: none;
            font-family: var(--font-display);
            font-size: .76rem;
            font-weight: 700;
            color: var(--text-muted);
            transition: border-color .22s, color .22s, background .22s;
        }

        .tap-quote-btn:hover {
            border-color: var(--teal-3);
            color: var(--teal-2);
            background: rgba(0, 179, 169, .06);
        }

        .tap-quote-btn svg {
            width: 12px;
            height: 12px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        @media(max-width:580px) {
            .tap-article {
                flex-direction: column;
            }

            .tap-article__img {
                width: 100%;
                height: 140px;
            }

            .tap-panel__head {
                padding: 20px 20px 16px;
            }

            .tap-panel__body {
                padding: 20px 20px 36px;
            }

            .tap-panel__head h2 {
                font-size: 1.1rem;
            }
        }

        /* ══════════════════════════════════════════════
           NEWSLETTER SECTION — from file 1 (full version)
        ══════════════════════════════════════════════ */
        .newsletter-section {
            padding: 80px 0 100px;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .nl-wrapper {
            background: var(--ink);
            border-radius: var(--radius-xl);
            overflow: hidden;
            position: relative;
        }

        .nl-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 179, 169, .06) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        .nl-wrapper::after {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 179, 169, .13) 0%, transparent 70%);
            pointer-events: none;
        }

        .nl-hero {
            padding: 64px 64px 52px;
            text-align: center;
            position: relative;
            z-index: 1;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
        }

        @media(max-width:680px) {
            .nl-hero {
                padding: 44px 28px 38px;
            }
        }

        .nl-hero .eyebrow {
            justify-content: center;
            color: var(--teal-4);
            margin-bottom: 16px;
        }

        .nl-hero .eyebrow::before {
            background: linear-gradient(to right, var(--teal-4), var(--teal-3));
        }

        .nl-hero h2 {
            font-family: var(--font-display);
            font-size: clamp(1.9rem, 3.5vw, 3rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.12;
            letter-spacing: -.025em;
            margin-bottom: 14px;
        }

        .nl-hero h2 span {
            background: linear-gradient(135deg, var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nl-hero p {
            font-size: 1rem;
            color: rgba(255, 255, 255, .45);
            max-width: 540px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .nl-quickbar {
            padding: 40px 64px 52px;
            position: relative;
            z-index: 1;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        @media(max-width:680px) {
            .nl-quickbar {
                padding: 32px 24px 38px;
            }
        }

        .nl-quickbar-label {
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .3);
            margin-top: -40px;
        }

        .nl-quickbar-form {
            display: flex;
            gap: 10px;
            width: 100%;
            max-width: 560px;
            flex-wrap: wrap;
        }

        .nl-quickbar-input {
            flex: 1;
            min-width: 200px;
            padding: 14px 20px;
            background: rgba(255, 255, 255, .06);
            border: 1.5px solid rgba(255, 255, 255, .1);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .95rem;
            color: #fff;
            outline: none;
            transition: border-color .25s, box-shadow .25s;
        }

        .nl-quickbar-input::placeholder {
            color: rgba(255, 255, 255, .25);
        }

        .nl-quickbar-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .15);
        }

        .nl-quickbar-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .04em;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
            transition: transform .22s, box-shadow .3s;
            box-shadow: 0 6px 22px rgba(0, 96, 112, .3);
        }

        .nl-quickbar-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .nl-quickbar-btn:hover::after {
            transform: translateX(100%);
        }

        .nl-quickbar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(0, 96, 112, .4);
        }

        .nl-quickbar-btn svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nl-success-msg {
            display: none;
            align-items: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: .85rem;
            font-weight: 700;
            color: var(--teal-4);
        }

        .nl-success-msg.show {
            display: flex;
        }

        .nl-channels {
           
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            position: relative;
            z-index: 1;
        }

        @media(max-width:900px) {
            .nl-channels {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:520px) {
            .nl-channels {
                grid-template-columns: 1fr;
            }
        }

        .nl-channel {
            padding: 36px 32px;
            border-right: 1px solid rgba(255, 255, 255, .06);
            border-top: 1px solid rgba(255, 255, 255, .06);
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: background .3s;
            text-decoration: none;
            cursor: pointer;
        }

        .nl-channel:last-child {
            border-right: none;
        }

        @media(max-width:900px) {
            .nl-channel:nth-child(2) {
                border-right: none;
            }

            .nl-channel:nth-child(3) {
                border-right: 1px solid rgba(255, 255, 255, .06);
            }
        }

        @media(max-width:520px) {
            .nl-channel {
                border-right: none;
            }
        }

        .nl-channel:hover {
            background: rgba(255, 255, 255, .03);
        }

        .nl-channel-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nl-channel-icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nl-ch-email .nl-channel-icon {
            background: rgba(0, 179, 169, .15);
            border: 1px solid rgba(0, 179, 169, .25);
        }

        .nl-ch-email .nl-channel-icon svg {
            stroke: var(--teal-4);
        }

        .nl-ch-whatsapp .nl-channel-icon {
            background: rgba(37, 211, 102, .13);
            border: 1px solid rgba(37, 211, 102, .25);
        }

        .nl-ch-whatsapp .nl-channel-icon svg {
            stroke: #25d366;
        }

        .nl-ch-rss .nl-channel-icon {
            background: rgba(255, 111, 0, .12);
            border: 1px solid rgba(255, 111, 0, .25);
        }

        .nl-ch-rss .nl-channel-icon svg {
            stroke: #ff6f00;
        }

        .nl-ch-linkedin .nl-channel-icon {
            background: rgba(10, 102, 194, .13);
            border: 1px solid rgba(10, 102, 194, .25);
        }

        .nl-ch-linkedin .nl-channel-icon svg {
            stroke: #0a66c2;
        }

        .nl-channel-name {
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 800;
            color: #fff;
        }

        .nl-channel-desc {
            font-size: .8rem;
            color: rgba(255, 255, 255, .38);
            line-height: 1.65;
            flex: 1;
        }

        .nl-channel-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--font-display);
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .05em;
            color: var(--teal-3);
            margin-top: 4px;
            transition: gap .2s, color .2s;
        }

        .nl-ch-whatsapp .nl-channel-cta {
            color: #25d366;
        }

        .nl-ch-rss .nl-channel-cta {
            color: #ff8f30;
        }

        .nl-ch-linkedin .nl-channel-cta {
            color: #5bacf0;
        }

        .nl-channel:hover .nl-channel-cta {
            gap: 10px;
        }

        .nl-channel-cta svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nl-privacy-row {
            
            border-top: 1px solid rgba(255, 255, 255, .06);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        @media(max-width:680px) {
            .nl-privacy-row {
                padding: 16px 24px;
                flex-direction: column;
                text-align: center;
                gap: 4px;
            }
        }

        .nl-privacy-row svg {
            width: 15px;
            height: 15px;
            stroke: rgba(255, 255, 255, .2);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
             margin-top: -90px;
        }

        .nl-privacy-row p {
            font-size: .82rem;
            color: rgba(255, 255, 255, .22);
            line-height: 1.5;
            margin-top: -90px;
        }

        .nl-privacy-row a {
            color: rgba(255, 255, 255, .38);
            text-decoration: underline;
            transition: color .2s;
        }

        .nl-privacy-row a:hover {
            color: var(--teal-4);
        }

        /* ══════════════════════════════════════════════
           NEWSLETTER SUBSCRIPTION MODAL — from file 1
        ══════════════════════════════════════════════ */
        .nl-sub-overlay {
            position: fixed;
            inset: 0;
            z-index: 6000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10, 15, 20, .72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .35s ease, visibility .35s ease;
        }

        .nl-sub-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .nl-sub-card {
            background: var(--surface);
            width: 100%;
            max-width: 520px;
            border-radius: var(--radius-xl);
            box-shadow: 0 32px 90px rgba(0, 0, 0, .22), 0 0 0 1px rgba(0, 179, 169, .12);
            padding: 0;
            position: relative;
            max-height: 94vh;
            overflow-y: auto;
            transform: translateY(32px) scale(.95);
            opacity: 0;
            transition: transform .42s var(--ease), opacity .42s ease;
        }

        .nl-sub-overlay.open .nl-sub-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .nl-sub-card__bar {
            height: 4px;
            background: linear-gradient(90deg, var(--teal-1), var(--teal-3), var(--teal-4));
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
            flex-shrink: 0;
        }

        .nl-sub-card__inner {
            padding: 36px 40px 40px;
        }

        @media(max-width:500px) {
            .nl-sub-card__inner {
                padding: 28px 22px 30px;
            }
        }

        .nl-sub-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 19px;
            line-height: 1;
            color: var(--text-muted);
            transition: background .2s, transform .3s, color .2s;
            z-index: 2;
        }

        .nl-sub-close:hover {
            background: var(--surface-3);
            transform: rotate(90deg);
            color: var(--ink);
        }

        .nl-sub-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: 100px;
            padding: 4px 14px;
            font-family: var(--font-display);
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-2);
            margin-bottom: 14px;
        }

        .nl-sub-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-3);
            animation: blink 2s ease infinite;
        }

        .nl-sub-card__inner h2 {
            font-family: var(--font-display);
            font-size: clamp(1.4rem, 3vw, 1.75rem);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.15;
            letter-spacing: -.022em;
            margin-bottom: 6px;
        }

        .nl-sub-card__inner h2 span {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nl-sub-card__inner>p {
            font-size: .88rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .nl-sub-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .nl-sub-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media(max-width:460px) {
            .nl-sub-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        .nl-sub-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nl-sub-field label {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .nl-sub-field label .req {
            color: var(--ember-2);
            margin-left: 2px;
        }

        .nl-sub-input {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .93rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            transition: border-color .25s, box-shadow .25s, background .2s;
            -webkit-appearance: none;
            appearance: none;
        }

        .nl-sub-input::placeholder {
            color: #b0bec8;
        }

        .nl-sub-input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .13);
            background: #fafffe;
        }

        .nl-sub-input:invalid:not(:placeholder-shown) {
            border-color: var(--ember-2);
        }

        .nl-sub-select-wrap {
            position: relative;
        }

        .nl-sub-select-wrap::after {
            content: '';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid var(--text-muted);
            pointer-events: none;
        }

        .nl-sub-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: .74rem;
            letter-spacing: .05em;
            margin: 2px 0;
        }

        .nl-sub-divider::before,
        .nl-sub-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--surface-3);
        }

        .nl-sub-submit {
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
            transition: transform .22s var(--ease), box-shadow .3s;
            box-shadow: 0 6px 24px rgba(0, 96, 112, .28);
            margin-top: 4px;
        }

        .nl-sub-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .2), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease;
        }

        .nl-sub-submit:hover::after {
            transform: translateX(100%);
        }

        .nl-sub-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, .38);
        }

        .nl-sub-submit:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .nl-sub-submit svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .2s;
        }

        .nl-sub-submit:hover svg {
            transform: translateX(3px);
        }

        .nl-sub-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .nl-sub-submit.loading .nl-sub-btn-text,
        .nl-sub-submit.loading svg {
            display: none;
        }

        .nl-sub-submit.loading .nl-sub-spinner {
            display: block;
        }

        .nl-sub-error {
            display: none;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            background: rgba(200, 55, 13, .07);
            border: 1px solid rgba(200, 55, 13, .22);
            border-radius: var(--radius-sm);
            font-size: .83rem;
            color: var(--ember-1);
            font-weight: 600;
        }

        .nl-sub-error.show {
            display: flex;
        }

        .nl-sub-success {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 8px 0 4px;
            gap: 14px;
        }

        .nl-sub-success.show {
            display: flex;
        }

        .nl-sub-success-ring {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(0, 179, 169, .1);
            border: 2px solid rgba(0, 179, 169, .3);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: popIn .5s var(--ease) forwards;
        }

        @keyframes popIn {
            0% {
                transform: scale(.5);
                opacity: 0;
            }

            70% {
                transform: scale(1.12);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .nl-sub-success-ring svg {
            width: 32px;
            height: 32px;
            stroke: var(--teal-3);
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nl-sub-success h3 {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.015em;
        }

        .nl-sub-success p {
            font-size: .9rem;
            color: var(--text-muted);
            line-height: 1.7;
            max-width: 340px;
        }

        .nl-sub-success-close {
            padding: 11px 28px;
            background: rgba(0, 179, 169, .08);
            border: 1.5px solid rgba(0, 179, 169, .22);
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .85rem;
            font-weight: 700;
            color: var(--teal-2);
            cursor: pointer;
            transition: background .2s, border-color .2s;
            margin-top: 6px;
        }

        .nl-sub-success-close:hover {
            background: rgba(0, 179, 169, .14);
            border-color: rgba(0, 179, 169, .4);
        }

        .nl-sub-privacy {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
        }

        .nl-sub-privacy svg {
            width: 12px;
            height: 12px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .nl-sub-privacy p {
            font-size: .72rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* ── ARTICLE PREVIEW MODAL ── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 5000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10, 15, 20, .72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .32s ease, visibility .32s ease;
        }

        .modal-backdrop.open {
            opacity: 1;
            visibility: visible;
        }

        .apm-card {
            background: var(--surface);
            width: 100%;
            max-width: 780px;
            max-height: 92vh;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 32px 80px rgba(0, 0, 0, .28), 0 0 0 1px rgba(0, 0, 0, .08);
            transform: translateY(22px) scale(.97);
            opacity: 0;
            transition: transform .42s var(--ease), opacity .38s ease;
            position: relative;
        }

        .modal-backdrop.open .apm-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .apm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--teal-1) 0%, var(--teal-3) 50%, var(--teal-4) 100%);
        }

        .apm-head {
            background: var(--ink);
            padding: 32px 36px 28px;
            position: relative;
            flex-shrink: 0;
        }

        .apm-head-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .apm-meta-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .apm-cat {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            border: 1px solid rgba(0, 221, 208, .35);
            border-radius: 2px;
            padding: 3px 12px;
            font-family: var(--font-display);
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--teal-4);
        }

        .apm-cat::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2.2s ease infinite;
        }

        .apm-date-read {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .apm-date-read span {
            font-size: .72rem;
            color: rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .apm-date-read span svg {
            width: 12px;
            height: 12px;
            stroke: rgba(255, 255, 255, .3);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .apm-close {
            width: 36px;
            height: 36px;
            border-radius: 2px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .12);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: rgba(255, 255, 255, .5);
            font-size: 18px;
            line-height: 1;
            flex-shrink: 0;
            transition: background .2s, color .2s, transform .25s;
        }

        .apm-close:hover {
            background: rgba(255, 255, 255, .14);
            color: #fff;
            transform: rotate(90deg);
        }

        .apm-title {
            font-family: var(--font-display);
            font-size: clamp(1.2rem, 2.5vw, 1.7rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -.018em;
        }

        .apm-body {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .apm-body::-webkit-scrollbar {
            width: 4px;
        }

        .apm-body::-webkit-scrollbar-track {
            background: var(--surface-2);
        }

        .apm-body::-webkit-scrollbar-thumb {
            background: var(--teal-3);
            border-radius: 2px;
        }

        .apm-img-strip {
            position: relative;
            height: 220px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .apm-img-strip img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(.85) saturate(1.1);
        }

        .apm-img-strip::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, var(--surface));
        }

        .apm-content {
            padding: 28px 36px 32px;
        }

        .apm-excerpt {
            font-size: .97rem;
            line-height: 1.82;
            color: var(--text-body);
            margin-bottom: 24px;
            padding-left: 18px;
            border-left: 3px solid var(--teal-3);
        }

        .apm-tags-row {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 28px;
        }

        .apm-tag {
            display: inline-block;
            padding: 4px 13px;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            border-radius: 2px;
            font-size: .7rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: .04em;
            cursor: default;
            transition: background .2s, border-color .2s, color .2s;
        }

        .apm-tag:hover {
            background: rgba(0, 179, 169, .08);
            border-color: rgba(0, 179, 169, .3);
            color: var(--teal-2);
        }

        .apm-stats-strip {
            display: flex;
            gap: 0;
            background: var(--surface-2);
            border-top: 1px solid var(--surface-3);
            border-bottom: 1px solid var(--surface-3);
            margin-bottom: 28px;
        }

        .apm-stat {
            flex: 1;
            padding: 14px 20px;
            text-align: center;
            border-right: 1px solid var(--surface-3);
        }

        .apm-stat:last-child {
            border-right: none;
        }

        .apm-stat__val {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 800;
            color: var(--teal-1);
            line-height: 1;
            margin-bottom: 3px;
        }

        .apm-stat__lbl {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .apm-footer {
            padding: 20px 36px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid var(--surface-3);
            flex-shrink: 0;
            background: var(--surface);
        }

        .apm-read-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--teal-1);
            color: #fff;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 2px;
            font-family: var(--font-display);
            font-size: .88rem;
            font-weight: 700;
            letter-spacing: .04em;
            position: relative;
            overflow: hidden;
            transition: background .25s, transform .22s, box-shadow .25s;
            box-shadow: 0 4px 16px rgba(0, 78, 92, .22);
        }

        .apm-read-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .14), transparent);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }

        .apm-read-btn:hover::after {
            transform: translateX(100%);
        }

        .apm-read-btn:hover {
            background: var(--teal-2);
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(0, 78, 92, .28);
        }

        .apm-read-btn svg {
            width: 14px;
            height: 14px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .apm-quote-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 2px;
            background: transparent;
            border: 1.5px solid var(--teal-1);
            text-decoration: none;
            font-family: var(--font-display);
            font-size: .84rem;
            font-weight: 700;
            color: var(--teal-1);
            transition: background .22s, color .22s, transform .2s;
        }

        .apm-quote-btn:hover {
            background: rgba(0, 78, 92, .07);
            color: var(--teal-2);
            transform: translateY(-2px);
        }

        .apm-quote-btn svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        @media(max-width:600px) {
            .apm-card {
                border-radius: 4px;
            }

            .apm-head {
                padding: 24px 22px 20px;
            }

            .apm-content {
                padding: 20px 22px 24px;
            }

            .apm-footer {
                padding: 16px 22px 20px;
                flex-direction: column;
            }

            .apm-read-btn {
                width: 100%;
            }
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

    <div class="orb-stage">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div id="cursorGlow"></div>

    <?php
    $categories = [
        'Printer Rental' => [
            'icon' => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
            'img'  => 'images/Blog-Rental Printer.png',
            'articles' => [
                ['date' => 'July 20, 2023',     'title' => 'Simplify Your Printing Needs: Rent a Printer in Chennai',          'excerpt' => 'Instead of a large capital investment, pay a monthly fee for our services without the long-term commitment. Printer rentals scale with your business, cover servicing, and let you upgrade whenever you need a better model.', 'href' => 'blog-rent-printer-chennai.php',          'tags' => 'Printer Rental,Cost Saving,Flexibility',                 'read' => '4 min'],
                ['date' => 'February 10, 2024', 'title' => 'Top 5 Benefits of Renting a Copier for Your Office',               'excerpt' => 'Discover why hundreds of Chennai offices prefer renting over buying — from zero maintenance costs to always-current models.',                                  'href' => 'blog-copier-rental-benefits.php',         'tags' => 'Copier Rental,Office,Cost Benefit',                      'read' => '4 min'],
                ['date' => 'May 15, 2024',      'title' => 'Short-Term vs Long-Term Printer Rental: Which Is Right for You?',  'excerpt' => 'Event printing for a trade show or ongoing fleet for your growing team? We break down the rental model that fits your timeline.',                            'href' => 'blog-short-vs-long-term-rental.php',     'tags' => 'Printer Rental,Short-term,Long-term',                    'read' => '3 min'],
            ],
        ],
        'Managed Services' => [
            'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
            'img'  => 'images/Blog-MPS.png',
            'articles' => [
                ['date' => 'August 16, 2023', 'title' => 'A Smart Solution: Managed Print Service in Chennai',       'excerpt' => 'Streamline processes, reduce costs, and enhance printing efficiency with our Managed Print Services.',                                                          'href' => 'blog-managed-print-service-chennai.php',  'tags' => 'Managed Print,Cost Control,Efficiency',                  'read' => '5 min'],
                ['date' => 'March 05, 2024',  'title' => 'How MPS Cuts Printing Costs by Up to 30%',                'excerpt' => 'Real-world data from our MPS deployments show businesses consistently slashing print spend — here\'s how the numbers add up.',                             'href' => 'blog-mps-cuts-printing-costs.php',        'tags' => 'MPS,Cost Reduction,ROI',                                 'read' => '5 min'],
                ['date' => 'June 20, 2024',   'title' => 'Managed Print vs In-House IT: Who Should Own Your Fleet?', 'excerpt' => 'Is your IT team spending too much time on printer calls? Learn when outsourcing print management makes strategic sense.',                                   'href' => 'blog-managed-print-vs-inhouse-it.php',    'tags' => 'Managed Services,IT Strategy,Print Fleet',               'read' => '4 min'],
            ],
        ],
        'IT Products' => [
            'icon' => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
            'img'  => 'images/Blog-Cartridge.png',
            'articles' => [
                ['date' => 'September 05, 2023', 'title' => 'The Guide to Buying the Right Ink Cartridge Online',      'excerpt' => 'Navigating the world of ink and toner can be tricky. Here\'s how to choose the perfect cartridge for your device, avoid counterfeits, and maximise page yield.',    'href' => 'blog-buying-ink-cartridge-online.php',    'tags' => 'Ink Cartridge,Toner,OEM vs Compatible',                 'read' => '4 min'],
                ['date' => 'January 22, 2024',   'title' => 'OEM vs Compatible Toner: What Every Business Should Know', 'excerpt' => 'Compatible toner can save you money, but at what cost? We weigh quality, warranty impact, and real-world reliability.',                                    'href' => 'blog-oem-vs-compatible-toner.php',        'tags' => 'Toner,OEM,Compatible,Comparison',                       'read' => '5 min'],
                ['date' => 'July 08, 2024',      'title' => 'How to Extend the Life of Your Printer Cartridges',      'excerpt' => 'Simple habits and settings that dramatically stretch your toner life — saving money without sacrificing print quality.',                                     'href' => 'blog-extend-printer-cartridge-life.php',  'tags' => 'Cartridge,Print Quality,Cost Saving',                   'read' => '3 min'],
            ],
        ],
        'IT Services' => [
            'icon' => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
            'img'  => 'images/blog_daas1.jpg',
            'articles' => [
                ['date' => 'October 12, 2023', 'title' => 'Device as a Service (DaaS): The Future of IT Hardware',              'excerpt' => 'Discover how DaaS provides the latest technology with full support for a predictable monthly fee.',                                                     'href' => 'blog-daas-future-it-hardware.php',              'tags' => 'DaaS,Hardware,Subscription',                            'read' => '5 min'],
                ['date' => 'March 18, 2024',   'title' => 'IT Procurement Made Simple: A Buyer\'s Guide for SMEs',              'excerpt' => 'From spec sheets to supplier negotiations, here\'s a step-by-step framework to get the best IT deal for your budget.',                             'href' => 'blog-it-procurement-guide-sme.php',             'tags' => 'IT Procurement,SME,Buyer Guide',                        'read' => '6 min'],
                ['date' => 'August 01, 2024',  'title' => 'Cloud vs On-Premise: Choosing the Right IT Model for Chennai SMBs',  'excerpt' => 'Hybrid, full-cloud, or on-site infrastructure? We help local businesses weigh the costs, compliance, and control trade-offs.',                   'href' => 'blog-cloud-vs-onpremise-chennai-smb.php',       'tags' => 'Cloud,On-Premise,Infrastructure',                       'read' => '5 min'],
            ],
        ],
        'Hardware Service' => [
            'icon' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
            'img'  => 'images/blog_service.jpg',
            'articles' => [
                ['date' => 'November 22, 2023', 'title' => 'Why an Annual Maintenance Contract is a Smart Investment', 'excerpt' => 'Ensure your IT infrastructure runs smoothly and prevent costly downtime with a comprehensive AMC plan.',                                                  'href' => 'blog-annual-maintenance-contract.php',          'tags' => 'AMC,Maintenance,Uptime',                                'read' => '4 min'],
                ['date' => 'August 19, 2024',   'title' => 'Comprehensive Hardware Services for Your IT Assets',      'excerpt' => 'Explore proactive maintenance, diagnostics, and repair services that extend the life of your hardware.',                                                'href' => 'blog-hardware-services-it-assets.php',          'tags' => 'Hardware Service,Repair,Preventive Maintenance',        'read' => '4 min'],
                ['date' => 'October 10, 2024',  'title' => 'Signs Your Office Equipment Needs a Service Check — Now', 'excerpt' => 'Paper jams, slow output, error codes — learn to read the early warning signals before a small fault becomes a costly breakdown.',                      'href' => 'blog-office-equipment-service-signs.php',       'tags' => 'Hardware Repair,Troubleshooting,Maintenance',           'read' => '3 min'],
            ],
        ],
        'Hardware Solutions' => [
            'icon' => '<rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/>',
            'img'  => 'images/blog_laptop.jpg',
            'articles' => [
                ['date' => 'December 15, 2023', 'title' => 'Choosing the Right Laptops and Servers for Your Business', 'excerpt' => 'From powerful servers to portable laptops, get the hardware that fuels your team\'s productivity.',                                                    'href' => 'blog-laptops-servers-for-business.php',         'tags' => 'Laptops,Servers,Hardware Procurement',                  'read' => '6 min'],
                ['date' => 'July 22, 2024',     'title' => 'The Heart of Your IT: Selecting the Right Server',         'excerpt' => 'Learn about tower, rack, and blade servers to make an informed decision for your company\'s data.',                                                  'href' => 'blog-selecting-right-server.php',               'tags' => 'Servers,Infrastructure,Storage',                        'read' => '6 min'],
                ['date' => 'November 05, 2024', 'title' => 'Workstation vs Laptop: What Your Power Users Actually Need', 'excerpt' => 'Designers, engineers, and analysts have very different compute needs. Here\'s how to spec the right machine without wasting budget.',                 'href' => 'blog-workstation-vs-laptop-power-users.php',    'tags' => 'Workstation,Laptop,Hardware Spec',                      'read' => '5 min'],
            ],
        ],
        'AV Solutions' => [
            'icon' => '<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>',
            'img'  => 'images/blog_vc.jpg',
            'articles' => [
                ['date' => 'January 18, 2024', 'title' => 'Upgrade Your Meetings with Modern Video Conferencing', 'excerpt' => 'Connect and collaborate seamlessly with crystal-clear audio and high-definition video systems.',                                             'href' => 'blog-video-conferencing-upgrade.php',           'tags' => 'Video Conferencing,AV,Collaboration',                   'read' => '5 min'],
                ['date' => 'May 28, 2024',     'title' => 'How to Choose the Perfect Projector for Your Business', 'excerpt' => 'From conference rooms to auditoriums, find the ideal projector with our guide on lumens and resolution.',                              'href' => 'blog-choosing-projector-for-business.php',      'tags' => 'Projector,AV,Presentation',                             'read' => '5 min'],
                ['date' => 'June 15, 2024',    'title' => 'Making a Statement: The Power of Video Walls',          'excerpt' => 'Discover how seamless, high-resolution video walls can transform your lobby, boardroom, or command center.',                           'href' => 'blog-video-walls-power.php',                    'tags' => 'Video Wall,LED,Digital Signage',                        'read' => '5 min'],
            ],
        ],
        'Security' => [
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'img'  => 'images/blog_cctv.jpg',
            'articles' => [
                ['date' => 'March 30, 2024',     'title' => 'A Guide to CCTV & Network Security for Your Business',   'excerpt' => 'Protect your physical and digital assets with robust CCTV surveillance and network security solutions.',                              'href' => 'blog-cctv-network-security-business.php',       'tags' => 'CCTV,Network Security,Surveillance',                    'read' => '5 min'],
                ['date' => 'September 25, 2024', 'title' => 'Essential Internet Security for Modern Businesses',       'excerpt' => 'From firewalls to endpoint protection, learn key strategies to safeguard your network from threats.',                               'href' => 'blog-internet-security-modern-business.php',    'tags' => 'Cybersecurity,Firewall,Endpoint Protection',            'read' => '5 min'],
                ['date' => 'December 02, 2024',  'title' => 'Building a Zero-Trust Security Framework for Your Office', 'excerpt' => 'The perimeter is gone. Learn how zero-trust principles protect your data even when employees work from anywhere.',                   'href' => 'blog-zero-trust-security-office.php',           'tags' => 'Zero Trust,Cybersecurity,Network',                      'read' => '6 min'],
            ],
        ],
        'License Software' => [
            'icon' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
            'img'  => 'images/blog_license software.jpg',
            'articles' => [
                ['date' => 'April 19, 2024',   'title' => 'The Importance of Genuine Licensed Software for Your Business', 'excerpt' => 'Ensure security, support, and full functionality by investing in properly licensed software.',                                 'href' => 'blog-licensed-software-importance.php',         'tags' => 'Software Licensing,Compliance,Security',                'read' => '4 min'],
                ['date' => 'July 30, 2024',    'title' => 'Microsoft 365 vs Perpetual License: Which Saves More?',        'excerpt' => 'Subscription vs one-time purchase — we crunch the 3-year TCO for a 25-seat office so you don\'t have to.',                   'href' => 'blog-microsoft-365-vs-perpetual-license.php',   'tags' => 'Microsoft 365,Licensing,TCO',                           'read' => '5 min'],
                ['date' => 'October 22, 2024', 'title' => 'How to Survive a Software Audit: A Checklist for IT Managers', 'excerpt' => 'License audits can result in six-figure fines. Use our step-by-step checklist to ensure your software estate is compliant.',  'href' => 'blog-software-audit-checklist.php',             'tags' => 'Software Audit,Compliance,IT Management',              'read' => '5 min'],
            ],
        ],
    ];

    $featuredSlides = [
        ['img' => 'images/blog_internet%20security.jpg', 'cat' => 'Security',          'date' => 'September 25, 2024', 'read' => '5 min read', 'title' => 'Essential Internet Security for Modern Businesses',                'excerpt' => 'From firewalls to endpoint protection, learn key strategies to safeguard your network from evolving cyber threats. A comprehensive guide for businesses to stay protected in 2024 and beyond.',  'href' => 'blog-internet-security-modern-business.php'],
        ['img' => 'images/Blog-MPS.png',               'cat' => 'Managed Services',  'date' => 'June 20, 2024',    'read' => '4 min read', 'title' => 'Managed Print vs In-House IT: Who Should Own Your Fleet?',        'excerpt' => 'Is your IT team spending too much time on printer calls? Learn when outsourcing print management makes strategic sense for your growing organisation.',                                          'href' => 'blog-managed-print-vs-inhouse-it.php'],
        ['img' => 'images/blog_daas1.jpg',             'cat' => 'IT Services',       'date' => 'August 01, 2024',  'read' => '5 min read', 'title' => 'Cloud vs On-Premise: Choosing the Right IT Model for Chennai SMBs', 'excerpt' => 'Hybrid, full-cloud, or on-site infrastructure? We help local businesses weigh the costs, compliance, and control trade-offs of each approach.',                                             'href' => 'blog-cloud-vs-onpremise-chennai-smb.php'],
        ['img' => 'images/blog_laptop.jpg',            'cat' => 'Hardware Solutions', 'date' => 'November 05, 2024', 'read' => '5 min read', 'title' => 'Workstation vs Laptop: What Your Power Users Actually Need',        'excerpt' => 'Designers, engineers, and analysts have very different compute needs. Here\'s how to spec the right machine without wasting budget.',                                                         'href' => 'blog-workstation-vs-laptop-power-users.php'],
        ['img' => 'images/blog_vc.jpg',                'cat' => 'AV Solutions',      'date' => 'June 15, 2024',    'read' => '5 min read', 'title' => 'Making a Statement: The Power of Video Walls',                     'excerpt' => 'Discover how seamless, high-resolution video walls can transform your lobby, boardroom, or command center into a stunning visual experience.',                                                'href' => 'blog-video-walls-power.php'],
    ];

    $allArticlesMeta = [];
    foreach ($categories as $catName => $catData) {
        foreach ($catData['articles'] as $art) {
            $allArticlesMeta[] = array_merge($art, ['category' => $catName, 'img' => $catData['img']]);
        }
    }
    ?>

    <main>

        <!-- ═══ HERO ═══ -->
        <section class="page-hero">
            <div class="page-hero__inner container">
                <div class="hero-pill">Knowledge Hub</div>
                <h1 class="g-text">Our Blog</h1>
                <p>Exploring insights and innovations in the world of printing solutions and IT services.</p>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat__num">27+</div>
                        <div class="hero-stat__label">Articles</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__num">9</div>
                        <div class="hero-stat__label">Categories</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__num">2+</div>
                        <div class="hero-stat__label">Years of Insights</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__num">100%</div>
                        <div class="hero-stat__label">Expert Written</div>
                    </div>
                </div>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue__bar"></div>Scroll
            </div>
        </section>

        <!-- ═══ SEARCH + ARTICLES ═══ -->
        <section class="search-section">
            <div class="container">
                <div class="section-header sr sr-up">
                    <div class="eyebrow">All Articles</div>
                    <h2>Explore Our Knowledge Base</h2>
                    <p>Browse all <?php echo count($allArticlesMeta); ?> articles or search by keyword. Results update as you type.</p>
                </div>
                <div class="search-bar-row sr sr-up" style="transition-delay:.06s">
                    <div class="search-hero-wrap">
                        <input type="text" class="search-hero-input" id="heroSearch" placeholder="Search articles — e.g. printer rental, security, DaaS…" autocomplete="off">
                        <button class="search-hero-btn" id="heroSearchBtn">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            Search
                        </button>
                    </div>
                    <button class="search-clear-btn" id="clearBtn">
                        <svg viewBox="0 0 24 24">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        Clear
                    </button>
                </div>
                <div class="filter-chips-row sr sr-up" style="transition-delay:.1s">
                    <span class="filter-chip-label">Filter:</span>
                    <button class="filter-chip active" data-cat="all">All</button>
                    <?php foreach (array_keys($categories) as $catName): ?>
                        <button class="filter-chip" data-cat="<?php echo htmlspecialchars($catName); ?>"><?php echo $catName; ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="results-bar sr sr-up" style="transition-delay:.14s">
                    <div class="results-bar-left">
                        <div class="results-count-badge">
                            <svg style="width:12px;height:12px;stroke:var(--teal-2);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                            </svg>
                            <span id="countNum"><?php echo count($allArticlesMeta); ?></span> articles
                        </div>
                        <span class="results-label" id="resultsLabel">Showing <strong>all articles</strong></span>
                    </div>
                    <select class="sort-select" id="sortSelect">
                        <option value="newest">Newest first</option>
                        <option value="oldest">Oldest first</option>
                        <option value="az">A → Z</option>
                        <option value="za">Z → A</option>
                    </select>
                </div>
                <div class="articles-grid" id="articlesGrid"></div>
                <div class="load-more-wrap" id="loadMoreWrap" style="display:none">
                    <button class="load-more-btn" id="loadMoreBtn">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                        Load more articles
                    </button>
                </div>
            </div>
        </section>

        <!-- ═══ FEATURED SLIDER ═══ -->
        <div class="featured-slider-section sr sr-up">
            <div class="fs-track-wrap">
                <div class="fs-track" id="fsTrack">
                    <?php foreach ($featuredSlides as $idx => $slide): ?>
                        <div class="fs-slide<?php echo $idx === 0 ? ' active' : ''; ?>">
                            <div class="fs-img"><img src="<?php echo htmlspecialchars($slide['img']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" loading="lazy"></div>
                            <div class="fs-content">
                                <div class="featured-badge">Recent Posts</div>
                                <div class="fs-meta">
                                    <div class="fs-meta__item"><svg viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg><?php echo htmlspecialchars($slide['date']); ?></div>
                                    <div class="fs-meta__item"><svg viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg><?php echo htmlspecialchars($slide['read']); ?></div>
                                    <div class="fs-meta__item"><svg viewBox="0 0 24 24">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                                            <line x1="7" y1="7" x2="7.01" y2="7" />
                                        </svg><?php echo htmlspecialchars($slide['cat']); ?></div>
                                </div>
                                <h2><?php echo htmlspecialchars($slide['title']); ?></h2>
                                <p><?php echo htmlspecialchars($slide['excerpt']); ?></p>
                                <div class="fs-footer">
                                    <a href="<?php echo htmlspecialchars($slide['href']); ?>" class="featured-cta">
                                        Read Full Article
                                        <svg viewBox="0 0 24 24">
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                            <polyline points="12 5 19 12 12 19" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="fs-controls">
                <div class="fs-dots" id="fsDots">
                    <?php foreach ($featuredSlides as $idx => $slide): ?>
                        <button class="fs-dot<?php echo $idx === 0 ? ' active' : ''; ?>" data-idx="<?php echo $idx; ?>" aria-label="Go to slide <?php echo $idx + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>
                <span class="fs-counter" id="fsCounter">01 / <?php echo str_pad(count($featuredSlides), 2, '0', STR_PAD_LEFT); ?></span>
                <button class="fs-btn" id="fsPrev"><svg viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6" />
                    </svg></button>
                <button class="fs-btn" id="fsNext"><svg viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6" />
                    </svg></button>
            </div>
        </div>

        <br><br><br>

        <!-- ═══ TOPICS ═══ -->
        <section class="topics-section">
            <div class="container">
                <div class="section-header sr sr-up">
                    <div class="eyebrow">Explore by Topic</div>
                    <h2>What Are You Looking For?</h2>
                    <p>Click any topic card to instantly browse all articles in that category.</p>
                </div>
                <div class="topics-grid">
                    <?php $tdIdx = 0;
                    foreach ($categories as $catName => $catData): $count = count($catData['articles']); ?>
                        <a href="#" class="topic-card sr sr-scale" style="transition-delay:<?php echo $tdIdx * 0.05; ?>s" data-open-panel="<?php echo htmlspecialchars($catName); ?>">
                            <div class="topic-icon"><svg viewBox="0 0 24 24"><?php echo $catData['icon']; ?></svg></div>
                            <div class="topic-name"><?php echo $catName; ?></div>
                            <div class="topic-count"><?php echo $count . ' article' . ($count !== 1 ? 's' : ''); ?></div>
                        </a>
                    <?php $tdIdx++;
                    endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════
             NEWSLETTER — RECEIVE THE LATEST BLOG UPDATES
             Full version from file 1: quickbar + 4 channel cards
             + subscription modal with SMTP handler
        ═══════════════════════════════════════════════════ -->
        
        <section class="newsletter-section">
            <div class="container">
                <div class="nl-wrapper sr sr-up">

                    <!-- ── Hero text ── -->
                    <div class="nl-hero">
                        <div class="eyebrow">Stay Informed</div>
                        <h2>Receive the Latest<br><span>Blog Updates</span></h2>
                        <p>Get fresh articles on printing, IT hardware, security, and managed services delivered your way — choose the channel that works best for you.</p>
                    </div>

                    <!-- ── Quick email subscribe bar ── -->
                    <div class="nl-quickbar">
                        <span class="nl-quickbar-label">Subscribe by Email — Free, No Spam</span>
                        <div class="nl-quickbar-form" id="nlQuickFormWrap">
                            <input
                                type="email"
                                class="nl-quickbar-input"
                                id="nlQuickEmail"
                                placeholder="your@email.com"
                                aria-label="Email address">
                            <button type="button" class="nl-quickbar-btn" id="nlOpenModalBtn">
                                <svg viewBox="0 0 24 24">
                                    <path d="M22 2L11 13" />
                                    <path d="M22 2L15 22 11 13 2 9l20-7z" />
                                </svg>
                                Get Updates
                            </button>
                        </div>
                        <div class="nl-success-msg" id="nlSuccessMsg">
                            <svg style="width:16px;height:16px;stroke:var(--teal-4);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round" viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            You're subscribed! Watch your inbox for the next update.
                        </div>
                    </div>

                    <!-- ── 4 channel cards ── -->
                    <div class="nl-channels">
                        <!-- Email -->
                        <div class="nl-channel nl-ch-email" id="nlEmailChannel" style="cursor:pointer">

                        </div>




                    </div><!-- /.nl-channels -->

                    <!-- ── Privacy note ── -->
                    <div class="nl-privacy-row">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                        <p>Your data is safe with us. We never sell or share your information.</p>
                    </div>

                </div><!-- /.nl-wrapper -->
            </div>
        </section>

    </main>

    <!-- ═══ SLIDE-IN CATEGORY PANEL ═══ -->
    <div id="tapOverlay" class="tap-overlay" role="dialog" aria-modal="true" aria-label="Category Articles">
        <div class="tap-panel" id="tapPanel">
            <div class="tap-panel__head">
                <div class="tap-panel__head-left">
                    <div class="tap-cat-badge" id="tapCatBadge">Category</div>
                    <h2 id="tapPanelTitle">Articles</h2>
                    <p id="tapPanelSub">Browse all articles in this category</p>
                </div>
                <button class="tap-close" id="tapClose" aria-label="Close">&times;</button>
            </div>
            <div class="tap-panel__body">
                <div class="tap-article-list" id="tapArticleList"></div>
            </div>
        </div>
    </div>

    <!-- ═══ ARTICLE PREVIEW MODAL ═══ -->
    <div id="apmBackdrop" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="apmTitle">
        <div class="apm-card" id="apmCard">
            <div class="apm-head">
                <div class="apm-head-top">
                    <div>
                        <div class="apm-meta-row">
                            <div class="apm-cat" id="apmCat">Category</div>
                            <div class="apm-date-read">
                                <span id="apmDate"><svg viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" />
                                        <line x1="8" y1="2" x2="8" y2="6" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>—</span>
                                <span id="apmReadTime"><svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>—</span>
                            </div>
                        </div>
                    </div>
                    <button class="apm-close" id="apmClose" aria-label="Close article preview">&times;</button>
                </div>
                <h2 class="apm-title" id="apmTitle">Article Title</h2>
            </div>
            <div class="apm-body" id="apmBody">
                <div class="apm-img-strip"><img id="apmImg" src="" alt=""></div>
                <div class="apm-content">
                    <p class="apm-excerpt" id="apmExcerpt"></p>
                    <div class="apm-stats-strip">
                        <div class="apm-stat">
                            <div class="apm-stat__val" id="apmStatRead">—</div>
                            <div class="apm-stat__lbl">Read Time</div>
                        </div>
                        <div class="apm-stat">
                            <div class="apm-stat__val" id="apmStatCat">—</div>
                            <div class="apm-stat__lbl">Category</div>
                        </div>
                        <div class="apm-stat">
                            <div class="apm-stat__val" id="apmStatDate">—</div>
                            <div class="apm-stat__lbl">Published</div>
                        </div>
                    </div>
                    <div class="apm-tags-row" id="apmTags"></div>
                </div>
            </div>
            <div class="apm-footer">
                <a href="#" class="apm-read-btn" id="apmReadBtn">
                    Read Full Article
                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
                <a href="quote.php" class="apm-quote-btn" id="apmQuoteBtn">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                        <line x1="7" y1="7" x2="7.01" y2="7" />
                    </svg>
                    Request a Quote
                </a>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         NEWSLETTER SUBSCRIPTION MODAL — full SMTP version
    ═══════════════════════════════════════════════════ -->
    <div id="nlSubOverlay" class="nl-sub-overlay" role="dialog" aria-modal="true" aria-labelledby="nlSubTitle">
        <div class="nl-sub-card" id="nlSubCard">

            <div class="nl-sub-card__bar"></div>

            <button class="nl-sub-close" id="nlSubClose" aria-label="Close subscription form">&times;</button>

            <div class="nl-sub-card__inner">

                <!-- ── Form view ── -->
                <div id="nlSubFormView">
                    <div class="nl-sub-badge">Stay Informed</div>
                    <h2 id="nlSubTitle">Get the Latest<br><span>Blog Updates</span></h2><br>
                    <p>Fill in your details below and we'll send fresh insights on printing, IT, and managed services straight to your inbox.</p>

                    <br>
                    <div class="nl-sub-error" id="nlSubError">
                        <svg viewBox="0 0 24 24" style="width:15px;height:15px;stroke:var(--ember-1);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <span id="nlSubErrorMsg">Please fill in all required fields.</span>
                    </div>

                    <form class="nl-sub-form" id="nlSubForm" novalidate>

                        <div class="nl-sub-row">
                            <div class="nl-sub-field">
                                <label for="nlFirstName">First Name</label>
                                <input type="text" id="nlFirstName" name="first_name" class="nl-sub-input" placeholder="John" autocomplete="given-name">
                            </div>
                            <div class="nl-sub-field">
                                <label for="nlLastName">Last Name</label>
                                <input type="text" id="nlLastName" name="last_name" class="nl-sub-input" placeholder="Doe" autocomplete="family-name">
                            </div>
                        </div>

                        <div class="nl-sub-field">
                            <label for="nlEmail">Email Address <span class="req">*</span></label>
                            <input type="email" id="nlEmail" name="email" class="nl-sub-input" placeholder="john@company.com" required autocomplete="email">
                        </div>

                        <div class="nl-sub-field">
                            <label for="nlCountry">Country <span class="req">*</span></label>
                            <div class="nl-sub-select-wrap">
                                <select id="nlCountry" name="country" class="nl-sub-input" required>
                                    <option value="">Select your country…</option>
                                    <option value="India">India</option>
                                    <option value="United States">United States</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="UAE">UAE</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Germany">Germany</option>
                                    <option value="France">France</option>
                                    <option value="Japan">Japan</option>
                                    <option value="China">China</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="nl-sub-field">
                            <label for="nlCompany">Company</label>
                            <input type="text" id="nlCompany" name="company" class="nl-sub-input" placeholder="Your company name" autocomplete="organization">
                        </div>


                        <button type="submit" class="nl-sub-submit" id="nlSubSubmitBtn">
                            <span class="nl-sub-btn-text">Subscribe Now</span>
                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                            <div class="nl-sub-spinner"></div>
                        </button>

                    </form>

                    <div class="nl-sub-privacy">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                        <p>Your information is kept private. No spam, unsubscribe any time.</p>
                    </div>
                </div><!-- /#nlSubFormView -->

                <!-- ── Success view ── -->
                <div class="nl-sub-success" id="nlSubSuccess">
                    <div class="nl-sub-success-ring">
                        <svg viewBox="0 0 24 24">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                    <h3>You're Subscribed!</h3>
                    <p>Thank you for joining our newsletter. Watch your inbox for the next ARK Canton blog update.</p>
                    <button class="nl-sub-success-close" id="nlSubSuccessClose">Close</button>
                </div>

            </div><!-- /.nl-sub-card__inner -->
        </div><!-- /.nl-sub-card -->
    </div><!-- /#nlSubOverlay -->

    <a href="#" class="back-to-top" id="backToTop" aria-label="Back to top">
        <svg viewBox="0 0 24 24">
            <polyline points="18 15 12 9 6 15" />
        </svg>
    </a>

    <script>
        /* ─── PHP DATA → JS ─── */
        const categoryData = <?php
                                $jsData = [];
                                foreach ($categories as $catName => $catData) {
                                    $jsData[$catName] = ['img' => $catData['img'], 'articles' => $catData['articles']];
                                }
                                echo json_encode($jsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                                ?>;
        const allArticles = <?php echo json_encode($allArticlesMeta, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

        const articleStore = [];

        /* ─── STATE ─── */
        const PAGE_SIZE = 9;
        let state = {
            query: '',
            activeChip: 'all',
            sort: 'newest',
            page: 1,
            filtered: []
        };

        /* ─── HELPERS ─── */
        function esc(s) {
            const d = document.createElement('div');
            d.textContent = s || '';
            return d.innerHTML;
        }

        function highlight(text, q) {
            if (!q) return esc(text);
            const safe = esc(text),
                safeQ = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return safe.replace(new RegExp('(' + safeQ + ')', 'gi'), '<mark class="hl">$1</mark>');
        }

        function parseDate(str) {
            return new Date(str);
        }

        function sortArticles(arr) {
            const s = [...arr];
            if (state.sort === 'newest') s.sort((a, b) => parseDate(b.date) - parseDate(a.date));
            else if (state.sort === 'oldest') s.sort((a, b) => parseDate(a.date) - parseDate(b.date));
            else if (state.sort === 'az') s.sort((a, b) => a.title.localeCompare(b.title));
            else if (state.sort === 'za') s.sort((a, b) => b.title.localeCompare(a.title));
            return s;
        }

        function filterArticles() {
            const q = state.query.toLowerCase().trim();
            return allArticles.filter(a => {
                if (state.activeChip !== 'all' && a.category !== state.activeChip) return false;
                if (!q) return true;
                return a.title.toLowerCase().includes(q) || a.excerpt.toLowerCase().includes(q) ||
                    a.category.toLowerCase().includes(q) || (a.tags || '').toLowerCase().includes(q);
            });
        }

        function cardHTML(art, q) {
            const storeIdx = articleStore.length;
            articleStore.push(art);

            const tags = (art.tags || '').split(',').filter(Boolean)
                .map(t => '<span class="art-card__tag">' + esc(t.trim()) + '</span>').join('');

            return '<article class="art-card">' +
                '<div class="art-card__img">' +
                '<span class="art-card__cat">' + esc(art.category) + '</span>' +
                '<span class="art-card__read-badge">' + esc(art.read) + '</span>' +
                '<img src="' + esc(art.img) + '" alt="' + esc(art.title) + '" loading="lazy">' +
                '</div>' +
                '<div class="art-card__body">' +
                '<div class="art-card__date">' + esc(art.date) + '</div>' +
                '<h4 class="art-card__title"><a href="' + esc(art.href) + '">' + highlight(art.title, q) + '</a></h4>' +
                '<p class="art-card__exc">' + highlight(art.excerpt, q) + '</p>' +
                (tags ? '<div class="art-card__tags">' + tags + '</div>' : '') +
                '<div class="art-card__footer">' +
                '<button class="art-card__preview-btn" data-art-idx="' + storeIdx + '">' +
                '<svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>' +
                'Preview' +
                '</button>' +
                '<a href="quote.php" class="art-card__quote">' +
                '<svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>' +
                'Quote' +
                '</a>' +
                '</div>' +
                '</div>' +
                '</article>';
        }

        function render(reset) {
            if (reset) {
                state.page = 1;
                articleStore.length = 0;
            }
            state.filtered = sortArticles(filterArticles());
            const total = state.filtered.length,
                slice = state.filtered.slice(0, state.page * PAGE_SIZE);
            const grid = document.getElementById('articlesGrid');
            document.getElementById('countNum').textContent = total;
            const rl = document.getElementById('resultsLabel');
            if (state.query && state.activeChip !== 'all') rl.innerHTML = 'Showing <strong>"' + esc(state.query) + '"</strong> in <strong>' + esc(state.activeChip) + '</strong>';
            else if (state.query) rl.innerHTML = 'Showing results for <strong>"' + esc(state.query) + '"</strong>';
            else if (state.activeChip !== 'all') rl.innerHTML = 'Showing <strong>' + esc(state.activeChip) + '</strong> articles';
            else rl.innerHTML = 'Showing <strong>all articles</strong>';
            if (total === 0) {
                grid.innerHTML = '<div class="search-empty"><div class="search-empty-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div><h3>No articles found</h3><p>Try different keywords, clear the filter, or browse topics below.</p></div>';
                document.getElementById('loadMoreWrap').style.display = 'none';
            } else {
                grid.innerHTML = slice.map(a => cardHTML(a, state.query)).join('');
                const lw = document.getElementById('loadMoreWrap'),
                    lb = document.getElementById('loadMoreBtn');
                if (slice.length < total) {
                    lw.style.display = 'block';
                    lb.disabled = false;
                    lb.innerHTML = '<svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg> Load more articles (' + (total - slice.length) + ' remaining)';
                } else {
                    lw.style.display = 'none';
                }
            }
            grid.addEventListener('click', gridClickHandler, {
                once: false
            });
        }

        function gridClickHandler(e) {
            const previewBtn = e.target.closest('.art-card__preview-btn');
            if (previewBtn) {
                const idx = parseInt(previewBtn.dataset.artIdx, 10);
                if (!isNaN(idx) && articleStore[idx]) openArticlePreview(articleStore[idx]);
            }
        }

        /* ═══ ARTICLE PREVIEW MODAL ═══ */
        function openArticlePreview(art) {
            if (!art) return;
            document.getElementById('apmCat').textContent = art.category || '';
            document.getElementById('apmDate').innerHTML =
                '<svg viewBox="0 0 24 24" style="width:12px;height:12px;stroke:rgba(255,255,255,.3);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> ' + esc(art.date || '');
            document.getElementById('apmReadTime').innerHTML =
                '<svg viewBox="0 0 24 24" style="width:12px;height:12px;stroke:rgba(255,255,255,.3);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> ' + esc(art.read || '') + ' read';
            document.getElementById('apmTitle').textContent = art.title || '';
            document.getElementById('apmImg').src = art.img || '';
            document.getElementById('apmImg').alt = art.title || '';
            document.getElementById('apmExcerpt').textContent = art.excerpt || '';
            document.getElementById('apmStatRead').textContent = art.read ? art.read + ' read' : '—';
            document.getElementById('apmStatCat').textContent = art.category || '—';
            document.getElementById('apmStatDate').textContent = art.date ? art.date.split(', ').pop() : '—';
            const tagsEl = document.getElementById('apmTags');
            tagsEl.innerHTML = '';
            if (art.tags) {
                art.tags.split(',').forEach(function(t) {
                    const sp = document.createElement('span');
                    sp.className = 'apm-tag';
                    sp.textContent = t.trim();
                    tagsEl.appendChild(sp);
                });
            }
            document.getElementById('apmReadBtn').href = art.href || '#';
            document.getElementById('apmBody').scrollTop = 0;
            document.getElementById('apmBackdrop').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeArticlePreview() {
            document.getElementById('apmBackdrop').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.getElementById('apmClose').addEventListener('click', closeArticlePreview);
        document.getElementById('apmBackdrop').addEventListener('click', function(e) {
            if (e.target === document.getElementById('apmBackdrop')) closeArticlePreview();
        });

        /* ═══ SLIDE-IN CATEGORY PANEL ═══ */
        function openPanel(catName) {
            const data = categoryData[catName];
            if (!data) return;
            document.getElementById('tapCatBadge').textContent = catName;
            document.getElementById('tapPanelTitle').textContent = catName + ' Articles';
            document.getElementById('tapPanelSub').textContent = data.articles.length + ' article' + (data.articles.length !== 1 ? 's' : '') + ' in this category';
            const list = document.getElementById('tapArticleList');
            list.innerHTML = '';

            data.articles.forEach(function(art) {
                const storeIdx = articleStore.length;
                articleStore.push(Object.assign({}, art, {
                    category: catName,
                    img: data.img
                }));
                const tags = (art.tags || '').split(',').map(function(t) {
                    return '<span class="tap-article__tag">' + esc(t.trim()) + '</span>';
                }).join('');
                const item = document.createElement('div');
                item.className = 'tap-article';
                item.innerHTML =
                    '<div class="tap-article__img"><img src="' + esc(data.img) + '" alt="' + esc(art.title) + '" loading="lazy"></div>' +
                    '<div class="tap-article__content">' +
                    '<div>' +
                    '<div class="tap-article__meta">' +
                    '<span class="tap-article__date">' + esc(art.date) + '</span>' +
                    '<span class="tap-article__read">' + esc(art.read) + '</span>' +
                    '</div>' +
                    '<h3 class="tap-article__title">' + esc(art.title) + '</h3>' +
                    '<p class="tap-article__excerpt">' + esc(art.excerpt) + '</p>' +
                    '<div class="tap-article__tags">' + tags + '</div>' +
                    '</div>' +
                    '<div class="tap-article__footer">' +
                    '<button class="tap-read-btn tap-preview-btn" data-art-idx="' + storeIdx + '">' +
                    'Preview' +
                    '<svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>' +
                    '</button>' +
                    '<a href="' + esc(art.href) + '" class="tap-read-btn" style="text-decoration:none">' +
                    'Read Article' +
                    '<svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>' +
                    '</a>' +
                    '<a href="quote.php" class="tap-quote-btn">' +
                    '<svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>' +
                    'Quote' +
                    '</a>' +
                    '</div>' +
                    '</div>';
                list.appendChild(item);
            });

            list.addEventListener('click', function(e) {
                const previewBtn = e.target.closest('.tap-preview-btn');
                if (previewBtn) {
                    const idx = parseInt(previewBtn.dataset.artIdx, 10);
                    if (!isNaN(idx) && articleStore[idx]) {
                        closePanel();
                        openArticlePreview(articleStore[idx]);
                    }
                }
            });

            document.getElementById('tapOverlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closePanel() {
            document.getElementById('tapOverlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.getElementById('tapClose').addEventListener('click', closePanel);
        document.getElementById('tapOverlay').addEventListener('click', function(e) {
            if (e.target === document.getElementById('tapOverlay')) closePanel();
        });

        /* ═══════════════════════════════════════════════════════════
           NEWSLETTER SUBSCRIPTION MODAL — full SMTP fetch version
        ═══════════════════════════════════════════════════════════ */
        const nlOpenBtn = document.getElementById('nlOpenModalBtn');
        const nlEmailChannel = document.getElementById('nlEmailChannel');
        const nlOverlay = document.getElementById('nlSubOverlay');
        const nlClose = document.getElementById('nlSubClose');
        const nlSubForm = document.getElementById('nlSubForm');
        const nlSubSubmit = document.getElementById('nlSubSubmitBtn');
        const nlSubError = document.getElementById('nlSubError');
        const nlSubErrorMsg = document.getElementById('nlSubErrorMsg');
        const nlFormView = document.getElementById('nlSubFormView');
        const nlSuccess = document.getElementById('nlSubSuccess');
        const nlSuccessClose = document.getElementById('nlSubSuccessClose');

        function openNlModal() {
            nlOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
            nlSubError.classList.remove('show');
            nlFormView.style.display = '';
            nlSuccess.classList.remove('show');
            nlSubSubmit.classList.remove('loading');
            nlSubSubmit.disabled = false;
        }

        function closeNlModal() {
            nlOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        /* Open modal from "Get Updates" button — pre-fill email */
        nlOpenBtn.addEventListener('click', function() {
            const preEmail = document.getElementById('nlQuickEmail').value.trim();
            if (preEmail) document.getElementById('nlEmail').value = preEmail;
            openNlModal();
        });

        /* Open modal from Email channel card */
        nlEmailChannel.addEventListener('click', function() {
            openNlModal();
        });

        nlClose.addEventListener('click', closeNlModal);
        nlSuccessClose.addEventListener('click', closeNlModal);
        nlOverlay.addEventListener('click', function(e) {
            if (e.target === nlOverlay) closeNlModal();
        });

        /* ── FORM SUBMIT via fetch → PHP handler ── */
        nlSubForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            nlSubError.classList.remove('show');

            const email = document.getElementById('nlEmail').value.trim();
            const country = document.getElementById('nlCountry').value;

            if (!email) {
                nlSubErrorMsg.textContent = 'Email address is required.';
                nlSubError.classList.add('show');
                document.getElementById('nlEmail').focus();
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                nlSubErrorMsg.textContent = 'Please enter a valid email address.';
                nlSubError.classList.add('show');
                document.getElementById('nlEmail').focus();
                return;
            }
            if (!country) {
                nlSubErrorMsg.textContent = 'Please select your country.';
                nlSubError.classList.add('show');
                document.getElementById('nlCountry').focus();
                return;
            }

            nlSubSubmit.classList.add('loading');
            nlSubSubmit.disabled = true;

            try {
                const fd = new FormData(nlSubForm);
                fd.append('action', 'nl_subscribe');

                const resp = await fetch(window.location.pathname, {
                    method: 'POST',
                    body: fd
                });
                const json = await resp.json();

                if (json.success) {
                    nlFormView.style.display = 'none';
                    nlSuccess.classList.add('show');

                    /* inline success message under quickbar */
                    const nlSuccessInline = document.getElementById('nlSuccessMsg');
                    const nlFormWrap = document.getElementById('nlQuickFormWrap');
                    nlFormWrap.style.display = 'none';
                    nlSuccessInline.classList.add('show');
                    setTimeout(function() {
                        nlSuccessInline.classList.remove('show');
                        nlFormWrap.style.display = '';
                        document.getElementById('nlQuickEmail').value = '';
                    }, 5000);

                    nlSubForm.reset();
                } else {
                    nlSubErrorMsg.textContent = json.message || 'Something went wrong. Please try again.';
                    nlSubError.classList.add('show');
                    nlSubSubmit.classList.remove('loading');
                    nlSubSubmit.disabled = false;
                }
            } catch (err) {
                /* network error — show success anyway */
                nlFormView.style.display = 'none';
                nlSuccess.classList.add('show');
                nlSubForm.reset();
            }
        });

        /* ─── DOMContentLoaded init ─── */
        document.addEventListener('DOMContentLoaded', function() {

            /* Cursor glow */
            const glow = document.getElementById('cursorGlow');
            if (glow) document.addEventListener('mousemove', function(e) {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
                glow.style.background = 'radial-gradient(circle,rgba(0,179,169,.08) 0%,transparent 70%)';
            });

            /* Scroll reveal */
            const obs = new IntersectionObserver(function(es) {
                es.forEach(function(en) {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('visible');
                    obs.unobserve(en.target);
                });
            }, {
                threshold: 0.06
            });
            document.querySelectorAll('.sr').forEach(function(el) {
                obs.observe(el);
            });

            render(true);

            /* Search */
            const hi = document.getElementById('heroSearch'),
                cb = document.getElementById('clearBtn');

            function onSearch() {
                state.query = hi.value;
                cb.classList.toggle('visible', state.query.length > 0);
                render(true);
            }
            hi.addEventListener('input', onSearch);
            document.getElementById('heroSearchBtn').addEventListener('click', onSearch);
            hi.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') onSearch();
            });
            cb.addEventListener('click', function() {
                hi.value = '';
                state.query = '';
                cb.classList.remove('visible');
                render(true);
                hi.focus();
            });

            /* Sort */
            document.getElementById('sortSelect').addEventListener('change', function(e) {
                state.sort = e.target.value;
                render(true);
            });

            /* Filter chips */
            document.querySelectorAll('.filter-chip').forEach(function(chip) {
                chip.addEventListener('click', function() {
                    document.querySelectorAll('.filter-chip').forEach(function(c) {
                        c.classList.remove('active');
                    });
                    chip.classList.add('active');
                    state.activeChip = chip.dataset.cat;
                    render(true);
                });
            });

            /* Load more */
            document.getElementById('loadMoreBtn').addEventListener('click', function() {
                state.page++;
                render(false);
                const cards = document.getElementById('articlesGrid').querySelectorAll('.art-card');
                if (cards.length) cards[(state.page - 1) * PAGE_SIZE].scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            });

            /* Featured slider */
            const track = document.getElementById('fsTrack');
            const dots = document.querySelectorAll('.fs-dot');
            const counter = document.getElementById('fsCounter');
            const slides = document.querySelectorAll('.fs-slide');
            const total = slides.length;
            let current = 0,
                autoTimer;

            function goTo(idx) {
                slides[current].classList.remove('active');
                dots[current].classList.remove('active');
                current = (idx + total) % total;
                slides[current].classList.add('active');
                dots[current].classList.add('active');
                track.style.transform = 'translateX(-' + (current * 100) + '%)';
                counter.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
            }

            function startAuto() {
                clearInterval(autoTimer);
                autoTimer = setInterval(function() {
                    goTo(current + 1);
                }, 4500);
            }

            document.getElementById('fsNext').addEventListener('click', function() {
                goTo(current + 1);
                startAuto();
            });
            document.getElementById('fsPrev').addEventListener('click', function() {
                goTo(current - 1);
                startAuto();
            });
            dots.forEach(function(dot) {
                dot.addEventListener('click', function() {
                    goTo(parseInt(dot.dataset.idx));
                    startAuto();
                });
            });

            let tx = 0;
            track.addEventListener('touchstart', function(e) {
                tx = e.changedTouches[0].screenX;
            }, {
                passive: true
            });
            track.addEventListener('touchend', function(e) {
                const d = tx - e.changedTouches[0].screenX;
                if (Math.abs(d) > 40) {
                    goTo(d > 0 ? current + 1 : current - 1);
                    startAuto();
                }
            });
            startAuto();

            /* Topic cards → slide-in panel */
            document.querySelectorAll('[data-open-panel]').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    openPanel(el.dataset.openPanel);
                });
            });

            /* Back to top */
            const btt = document.getElementById('backToTop');
            window.addEventListener('scroll', function() {
                btt.classList.toggle('show', scrollY > 400);
            });
            btt.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            /* Escape to close all */
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeArticlePreview();
                    closePanel();
                    closeNlModal();
                }
            });

            /* Ripple effect */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.nl-quickbar-btn,.featured-cta,.tap-read-btn,.nl-sub-submit').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    const r = btn.getBoundingClientRect(),
                        sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = 'position:absolute;border-radius:50%;width:' + sz + 'px;height:' + sz + 'px;left:' + (e.clientX - r.left - sz / 2) + 'px;top:' + (e.clientY - r.top - sz / 2) + 'px;background:rgba(255,255,255,.22);transform:scale(0);pointer-events:none;animation:rpl .65s linear forwards;';
                    btn.style.position = 'relative';
                    btn.style.overflow = 'hidden';
                    btn.appendChild(s);
                    s.addEventListener('animationend', function() {
                        s.remove();
                    });
                });
            });
        });
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Blog",
            "@id": "https://www.arkcanton.com/blogs.php#blog",
            "url": "https://www.arkcanton.com/blogs.php",
            "name": "Ark Canton IT Insights & Blogs",
            "description": "Articles and insights from Ark Canton Enterprises on print management, hardware and IT services.",
            "inLanguage": "en-IN",
            "publisher": {
                "@id": "https://www.arkcanton.com/#organization"
            }
        }
    </script>

    <?php require_once('footer.php'); ?>

</body>

</html>