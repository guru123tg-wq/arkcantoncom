<?php
/* ══════════════════════════════════════════════════════════════════
   community-qa.php  —  Ark Canton Community Q&A Page
   Storage  : data/community_qa.json  (auto-created, no DB needed)
   Admin    : Session-based login — Reply/Delete hidden from customers
   Email    : Gmail SMTP
   Roles    : Customer = post question only
              Master Admin = login → reply + delete (full control)
══════════════════════════════════════════════════════════════════ */

session_start();

// ── CONFIG ─────────────────────────────────────────────────────────
define('QA_FILE',      __DIR__ . '/data/community_qa.json');
define('ADMIN_PASS',   'arkcanton2024');        // ← change this
define('ADMIN_USER',   'arkcanton');      // ← change this username
define('SMTP_HOST',    'smtp.gmail.com');
define('SMTP_PORT',    587);
define('SMTP_USER',    'guru123tg@gmail.com');
define('SMTP_PASS',    'zifognhbmcvdswgb');
define('NOTIFY_EMAIL', 'guru123tg@gmail.com');
define('SITE_URL',     'https://www.arkcanton.com/community-qa.php');

// ── ADMIN SESSION CHECK ────────────────────────────────────────────
$isAdmin = isset($_SESSION['qa_admin_logged_in']) && $_SESSION['qa_admin_logged_in'] === true;

// ── HELPERS ────────────────────────────────────────────────────────
function clean($v)
{
    return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8');
}

function loadQA(): array
{
    if (!file_exists(QA_FILE)) return [];
    $raw = file_get_contents(QA_FILE);
    return json_decode($raw, true) ?: [];
}

function saveQA(array $data): void
{
    $dir = dirname(QA_FILE);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents(QA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function sendSMTP($to, $subject, $html, $plain): bool
{
    $b   = 'b_' . md5(uniqid());
    $msg = "Date: " . date('r') . "\r\n"
        . "From: Ark Canton Community <" . SMTP_USER . ">\r\n"
        . "To: $to\r\n"
        . "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: multipart/alternative; boundary=\"$b\"\r\n\r\n"
        . "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($plain)) . "\r\n"
        . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($html)) . "\r\n--$b--\r\n";

    $sock = @stream_socket_client('tcp://' . SMTP_HOST . ':' . SMTP_PORT, $errno, $errstr, 20);
    if (!$sock) return false;
    stream_set_timeout($sock, 20);
    $read = function () use ($sock) {
        $buf = '';
        while (!feof($sock)) {
            $l = fgets($sock, 1024);
            if ($l === false) break;
            $buf .= $l;
            if (strlen($l) >= 4 && $l[3] === ' ') break;
        }
        return $buf;
    };
    $cmd = function ($c) use ($sock, $read) {
        fwrite($sock, $c . "\r\n");
        return $read();
    };
    $read();
    $cmd('EHLO ' . (gethostname() ?: 'localhost'));
    if (strpos($cmd('STARTTLS'), '220') === false) {
        fclose($sock);
        return false;
    }
    if (!@stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($sock);
        return false;
    }
    $cmd('EHLO ' . (gethostname() ?: 'localhost'));
    $cmd('AUTH LOGIN');
    $cmd(base64_encode(SMTP_USER));
    if (strpos($cmd(base64_encode(SMTP_PASS)), '235') === false) {
        fclose($sock);
        return false;
    }
    $cmd('MAIL FROM:<' . SMTP_USER . '>');
    $cmd('RCPT TO:<' . $to . '>');
    $cmd('DATA');
    fwrite($sock, $msg . "\r\n.\r\n");
    $r = $read();
    $cmd('QUIT');
    fclose($sock);
    return strpos($r, '250') !== false;
}

// ── PROCESS ACTIONS ────────────────────────────────────────────────
$flash = $_SESSION['qa_flash'] ?? null;
unset($_SESSION['qa_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Admin Login ───────────────────────────────────────────────
    if (($_POST['action'] ?? '') === 'admin_login') {
        $u = trim($_POST['admin_user'] ?? '');
        $p = trim($_POST['admin_pass'] ?? '');
        if ($u === ADMIN_USER && $p === ADMIN_PASS) {
            $_SESSION['qa_admin_logged_in'] = true;
            $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => '✓ Welcome back, Admin! You now have full access.'];
        } else {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Incorrect username or password.'];
        }
        header('Location: community-qa.php#qa-section');
        exit;
    }

    // ── Admin Logout ──────────────────────────────────────────────
    if (($_POST['action'] ?? '') === 'admin_logout') {
        unset($_SESSION['qa_admin_logged_in']);
        $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => 'You have been logged out.'];
        header('Location: community-qa.php#qa-section');
        exit;
    }

    // ── Post new question (customer) ──────────────────────────────
    if (($_POST['action'] ?? '') === 'post_question') {
        $name     = clean($_POST['q_name']     ?? '');
        $email    = clean($_POST['q_email']    ?? '');
        $company  = clean($_POST['q_company']  ?? '');
        $topic    = clean($_POST['q_topic']    ?? '');
        $title    = clean($_POST['q_title']    ?? '');
        $body     = clean($_POST['q_body']     ?? '');

        if (!$name || !$email || !$title || !$body) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Please fill in all required fields.'];
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Please enter a valid email address.'];
        } else {
            $all = loadQA();
            $id  = 'q_' . uniqid();
            $all[] = [
                'id'       => $id,
                'name'     => $name,
                'email'    => $email,
                'company'  => $company,
                'topic'    => $topic,
                'title'    => $title,
                'body'     => $body,
                'date'     => date('d M Y, H:i'),
                'ts'       => time(),
                'status'   => 'pending',
                'replies'  => []
            ];
            saveQA($all);

            // Notify admin
            $html = "<div style='font-family:sans-serif;max-width:560px;margin:0 auto'>"
                . "<div style='background:#004e5c;padding:18px 24px;border-radius:8px 8px 0 0'>"
                . "<img src='https://www.arkcanton.com/images/Logo%20V2.png' alt='Ark Canton' style='height:40px'></div>"
                . "<div style='background:#f4f7f9;padding:24px;border:1px solid #e8eef3;border-radius:0 0 8px 8px'>"
                . "<h2 style='color:#0a0f14;font-size:1.1rem;margin:0 0 12px'>New Community Question</h2>"
                . "<p style='color:#637585;font-size:.9rem;margin:0 0 16px'>From: <strong style='color:#0a0f14'>$name</strong>" . ($company ? " &mdash; $company" : "") . " ($email)</p>"
                . "<p style='color:#637585;font-size:.85rem;margin:0 0 4px'><strong>Topic:</strong> $topic</p>"
                . "<p style='color:#637585;font-size:.85rem;margin:0 0 16px'><strong>Question:</strong> $title</p>"
                . "<blockquote style='border-left:4px solid #00b3a9;margin:0 0 20px;padding:12px 16px;background:#fff;border-radius:0 6px 6px 0;color:#2d3f4e;font-size:.9rem;line-height:1.7'>$body</blockquote>"
                . "<a href='" . SITE_URL . "#qa-section' style='display:inline-block;padding:10px 22px;background:#004e5c;color:#fff;border-radius:6px;text-decoration:none;font-size:.88rem;font-weight:700'>View &amp; Reply on Site</a>"
                . "</div></div>";
            sendSMTP(NOTIFY_EMAIL, "New Community Question from $name", $html, strip_tags($html));

            $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => '✓ Your question has been posted! Ark Canton will reply within 24 hours and notify you by email.'];
        }
        header('Location: community-qa.php#qa-section');
        exit;
    }

    // ── Master admin reply (session required) ─────────────────────
    if (($_POST['action'] ?? '') === 'post_reply') {
        if (!$isAdmin) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Unauthorized. Please log in as admin.'];
            header('Location: community-qa.php#qa-section');
            exit;
        }
        $qid       = clean($_POST['q_id']   ?? '');
        $replyBody = clean($_POST['r_body'] ?? '');

        if (!$qid || !$replyBody) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Reply cannot be empty.'];
        } else {
            $all = loadQA();
            foreach ($all as &$q) {
                if ($q['id'] === $qid) {
                    $q['replies'][] = [
                        'id'   => 'r_' . uniqid(),
                        'body' => $replyBody,
                        'date' => date('d M Y, H:i'),
                        'ts'   => time()
                    ];
                    $q['status'] = 'answered';

                    // Email the questioner
                    $html = "<div style='font-family:sans-serif;max-width:560px;margin:0 auto'>"
                        . "<div style='background:#004e5c;padding:18px 24px;border-radius:8px 8px 0 0'>"
                        . "<img src='https://www.arkcanton.com/images/Logo%20V2.png' alt='Ark Canton' style='height:40px'></div>"
                        . "<div style='background:#f4f7f9;padding:24px;border:1px solid #e8eef3;border-radius:0 0 8px 8px'>"
                        . "<h2 style='color:#0a0f14;font-size:1.1rem;margin:0 0 8px'>Ark Canton replied to your question</h2>"
                        . "<p style='color:#637585;font-size:.9rem;margin:0 0 16px'>Hi <strong style='color:#0a0f14'>" . $q['name'] . "</strong>, we've answered your community question.</p>"
                        . "<p style='color:#637585;font-size:.85rem;font-weight:700;margin:0 0 4px'>Your Question:</p>"
                        . "<blockquote style='border-left:4px solid #e8eef3;margin:0 0 16px;padding:10px 16px;background:#fff;border-radius:0 6px 6px 0;color:#2d3f4e;font-size:.9rem;line-height:1.7'>" . $q['body'] . "</blockquote>"
                        . "<p style='color:#637585;font-size:.85rem;font-weight:700;margin:0 0 4px'>Ark Canton's Official Reply:</p>"
                        . "<blockquote style='border-left:4px solid #00b3a9;margin:0 0 20px;padding:12px 16px;background:#fff;border-radius:0 6px 6px 0;color:#2d3f4e;font-size:.9rem;line-height:1.7'>" . nl2br($replyBody) . "</blockquote>"
                        . "<a href='" . SITE_URL . "#qa-section' style='display:inline-block;padding:10px 22px;background:#004e5c;color:#fff;border-radius:6px;text-decoration:none;font-size:.88rem;font-weight:700'>View on Community Page</a>"
                        . "<p style='color:#b0bec5;font-size:.75rem;margin-top:20px'>Ark Canton Enterprises Pvt. Ltd. | hello@arkcanton.com</p>"
                        . "</div></div>";
                    sendSMTP($q['email'], "Ark Canton replied to your question", $html, strip_tags($html));
                    break;
                }
            }
            saveQA($all);
            $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => '✓ Reply posted and email notification sent to the customer.'];
        }
        header('Location: community-qa.php#qa-section');
        exit;
    }

    // ── Delete reply (admin session required) ─────────────────────
    if (($_POST['action'] ?? '') === 'delete_reply') {
        if (!$isAdmin) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Unauthorized. Please log in as admin.'];
            header('Location: community-qa.php#qa-section');
            exit;
        }
        $qid = clean($_POST['q_id'] ?? '');
        $rid = clean($_POST['r_id'] ?? '');
        if ($qid && $rid) {
            $all = loadQA();
            foreach ($all as &$q) {
                if ($q['id'] === $qid) {
                    $q['replies'] = array_values(array_filter($q['replies'], fn($r) => $r['id'] !== $rid));
                    if (empty($q['replies'])) $q['status'] = 'pending';
                    break;
                }
            }
            saveQA($all);
            $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => '✓ Reply deleted.'];
        }
        header('Location: community-qa.php#qa-section');
        exit;
    }

    // ── Delete question (admin session required) ──────────────────
    if (($_POST['action'] ?? '') === 'delete_question') {
        if (!$isAdmin) {
            $_SESSION['qa_flash'] = ['type' => 'error', 'msg' => 'Unauthorized. Please log in as admin.'];
            header('Location: community-qa.php#qa-section');
            exit;
        }
        $qid = clean($_POST['q_id'] ?? '');
        if ($qid) {
            $all = loadQA();
            $all = array_values(array_filter($all, fn($q) => $q['id'] !== $qid));
            saveQA($all);
            $_SESSION['qa_flash'] = ['type' => 'success', 'msg' => '✓ Question and all replies deleted.'];
        }
        header('Location: community-qa.php#qa-section');
        exit;
    }
}

// ── LOAD & SORT ────────────────────────────────────────────────────
$allQA = loadQA();
usort($allQA, fn($a, $b) => ($b['ts'] ?? 0) <=> ($a['ts'] ?? 0));
$totalQ    = count($allQA);
$answered  = count(array_filter($allQA, fn($q) => $q['status'] === 'answered'));
$pending   = $totalQ - $answered;

// ── PAGE META ──────────────────────────────────────────────────────
$page_title       = 'Community Q&A | Ask Ark Canton Enterprises';
$page_description = 'Have questions about IT services, managed print, hardware, or solutions? Ask our expert team directly on the Ark Canton Community Q&A page.';
$page_keywords    = 'ask ark canton, it support chennai, printer service questions, community help, managed print service faq, hardware support';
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
        /* ═══════════════════════════════════════════
       DESIGN TOKENS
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
            --ease: cubic-bezier(.22, 1, .36, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: var(--font-body);
            color: var(--text-body);
            background: var(--surface-2);
            overflow-x: hidden
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 9998;
            pointer-events: none;
            opacity: .3;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E")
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
            filter: blur(90px);
            opacity: .06;
            animation: orbFloat linear infinite
        }

        .orb-1 {
            width: 460px;
            height: 460px;
            background: var(--teal-3);
            top: -120px;
            right: -140px;
            animation-duration: 24s
        }

        .orb-2 {
            width: 340px;
            height: 340px;
            background: var(--ember-2);
            bottom: 6%;
            left: -90px;
            animation-duration: 30s;
            animation-delay: -9s
        }

        .orb-3 {
            width: 240px;
            height: 240px;
            background: var(--teal-4);
            top: 50%;
            left: 42%;
            animation-duration: 20s;
            animation-delay: -14s
        }

        @keyframes orbFloat {
            0% {
                transform: translateY(0) rotate(0deg)
            }

            33% {
                transform: translateY(-50px) rotate(120deg)
            }

            66% {
                transform: translateY(25px) rotate(240deg)
            }

            100% {
                transform: translateY(0) rotate(360deg)
            }
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px
        }

        .g-text {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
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
            margin-bottom: 12px
        }

        .eyebrow::before {
            content: '';
            width: 28px;
            height: 2px;
            background: linear-gradient(to right, var(--teal-2), var(--teal-4));
            border-radius: 1px
        }

        .sr {
            opacity: 0;
            transition: opacity .85s var(--ease), transform .85s var(--ease)
        }

        .sr-up {
            transform: translateY(44px)
        }

        .sr-scale {
            transform: scale(.93)
        }

        .sr.visible {
            opacity: 1 !important;
            transform: none !important
        }

        /* ══ ADMIN LOGOUT BUTTON (bottom-right, only when logged in) ══ */
        .admin-logout-fab {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px 0 6px;
            height: 50px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--ink), var(--ink-mid));
            border: 1.5px solid rgba(200, 55, 13, .45);
            color: #e07060;
            font-family: var(--font-display);
            font-size: .78rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .35);
            transition: all .3s var(--ease);
            white-space: nowrap
        }

        .admin-logout-fab:hover {
            background: linear-gradient(135deg, #b02020, #e85d26);
            border-color: rgba(200, 55, 13, .8);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 14px 36px rgba(176, 32, 32, .35)
        }

        .admin-logout-fab__icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(200, 55, 13, .15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background .3s
        }

        .admin-logout-fab:hover .admin-logout-fab__icon {
            background: rgba(255, 255, 255, .15)
        }

        .admin-logout-fab svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .admin-active-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2s ease infinite;
            flex-shrink: 0
        }

        /* ══ PAGE HERO ══ */
        .page-hero {
            position: relative;
            background: var(--ink);
            padding: 110px 0 90px;
            text-align: center;
            overflow: hidden
        }

        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(0, 179, 169, .07) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 179, 169, .07) 1px, transparent 1px);
            background-size: 56px 56px;
            opacity: 0;
            animation: gridIn 1s ease .3s forwards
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
            z-index: 2
        }

        .page-hero__inner {
            position: relative;
            z-index: 3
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
            animation: fadeUp .7s var(--ease) .2s forwards
        }

        .hero-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-4);
            animation: blink 2s ease infinite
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
            animation: fadeUp .8s var(--ease) .38s forwards
        }

        .page-hero p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .5);
            max-width: 560px;
            margin: 0 auto 32px;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .8s var(--ease) .54s forwards
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .hero-stats {
            display: inline-flex;
            gap: 0;
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: var(--radius-lg);
            overflow: hidden;
            opacity: 0;
            animation: fadeUp .8s var(--ease) .68s forwards
        }

        .hero-stat {
            padding: 16px 32px;
            text-align: center;
            border-right: 1px solid rgba(0, 179, 169, .15);
            position: relative;
            z-index: 3
        }

        .hero-stat:last-child {
            border-right: none
        }

        .hero-stat__n {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
            color: #fff;
            margin-bottom: 4px
        }

        .hero-stat__n.teal {
            color: var(--teal-4)
        }

        .hero-stat__l {
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .45)
        }

        .scroll-cue {
            position: absolute;
            bottom: 50px;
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
            animation: fadeUp .6s ease 1s forwards
        }
       

        .scroll-cue__bar {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, rgba(0, 221, 208, .7));
            animation: barPulse 2s ease-in-out infinite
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

        /* ══ ADMIN LOGIN PANEL (shown when not logged in, hidden below page) ══ */
        .admin-login-panel {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9999;
            width: 320px;
            background: var(--ink-mid);
            border: 1.5px solid rgba(0, 179, 169, .3);
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
            overflow: hidden;
            transform: translateY(20px) scale(.95);
            opacity: 0;
            pointer-events: none;
            transition: all .35s var(--ease)
        }

        .admin-login-panel.open {
            transform: translateY(0) scale(1);
            opacity: 1;
            pointer-events: all
        }

        .admin-login-panel__head {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-2));
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .admin-login-panel__head h4 {
            font-family: var(--font-display);
            font-size: .88rem;
            font-weight: 800;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .admin-login-panel__head h4 svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .admin-close-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(255, 255, 255, .6);
            padding: 4px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            transition: color .2s
        }

        .admin-close-btn:hover {
            color: #fff
        }

        .admin-close-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .admin-login-panel__body {
            padding: 20px
        }

        .admin-login-panel__body label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .45);
            margin-bottom: 5px
        }

        .admin-login-panel__body input {
            width: 100%;
            padding: 10px 13px;
            background: rgba(255, 255, 255, .07);
            border: 1.5px solid rgba(255, 255, 255, .12);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .88rem;
            color: #fff;
            outline: none;
            margin-bottom: 12px;
            transition: border-color .25s, box-shadow .25s
        }

        .admin-login-panel__body input::placeholder {
            color: rgba(255, 255, 255, .25)
        }

        .admin-login-panel__body input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .15)
        }

        .admin-login-submit {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            border: none;
            border-radius: var(--radius-sm);
            color: #fff;
            font-family: var(--font-display);
            font-size: .84rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            letter-spacing: .04em
        }

        .admin-login-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-teal)
        }

        .admin-login-note {
            text-align: center;
            font-size: .7rem;
            color: rgba(255, 255, 255, .3);
            margin-top: 12px
        }

        /* ══ Admin toggle trigger (floating lock icon) ══ */
        .admin-trigger {
            position: fixed;
            bottom: 24px;
            right: 90px;
            z-index: 9998;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--ink);
            border: 1.5px solid rgba(0, 179, 169, .3);
            color: rgba(255, 255, 255, .5);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .3);
            transition: all .3s var(--ease)
        }

        .admin-trigger:hover {
            border-color: var(--teal-3);
            color: var(--teal-4);
            transform: translateY(-3px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, .3);
        }

        .admin-trigger svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .admin-trigger.panel-open {
            opacity: 0;
            pointer-events: none
        }

        /* ══ FILTER BAR ══ */
        .filter-bar {
            background: var(--surface);
            border-bottom: 1px solid var(--surface-3);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 90;
            box-shadow: var(--shadow-sm)
        }

        .filter-bar__inner {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap
        }

        .filter-label {
            font-family: var(--font-display);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
            white-space: nowrap
        }

        .ftag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 15px;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            border-radius: 100px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            transition: all .22s var(--ease);
            text-decoration: none;
            white-space: nowrap;
            font-family: var(--font-body)
        }

        .ftag:hover {
            background: rgba(0, 179, 169, .08);
            border-color: rgba(0, 179, 169, .25);
            color: var(--teal-1);
            transform: translateY(-1px)
        }

        .ftag.active {
            background: rgba(0, 179, 169, .14);
            border-color: var(--teal-3);
            color: var(--teal-1);
            font-weight: 700
        }

        .ftag.active.answered {
            background: rgba(0, 179, 169, .14);
            border-color: var(--teal-3);
            color: var(--teal-1)
        }

        .ftag.active.pending {
            background: rgba(232, 97, 42, .1);
            border-color: var(--ember-2);
            color: var(--ember-1)
        }

        .filter-sep {
            width: 1px;
            height: 20px;
            background: var(--surface-3)
        }

        .filter-search {
            position: relative;
            margin-left: auto;
            flex-shrink: 0
        }

        .filter-search input {
            padding: 8px 14px 8px 36px;
            background: var(--surface-2);
            border: 1px solid var(--surface-3);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: .85rem;
            color: var(--ink);
            outline: none;
            width: 220px;
            transition: all .25s
        }

        .filter-search input:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .12);
            background: var(--surface);
            width: 260px
        }

        .filter-search svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none
        }

        /* ══ MAIN LAYOUT ══ */
        .qa-main {
            padding: 60px 0 100px;
            position: relative;
            z-index: 1
        }

        .qa-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 48px;
            align-items: start
        }

        @media(max-width:1024px) {
            .qa-layout {
                grid-template-columns: 1fr
            }
        }

        /* ── Flash ── */
        .qa-flash {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: flashIn .45s var(--ease)
        }

        @keyframes flashIn {
            from {
                opacity: 0;
                transform: translateY(-8px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .qa-flash.success {
            background: rgba(0, 179, 169, .08);
            border: 1.5px solid rgba(0, 179, 169, .28);
            color: var(--teal-1)
        }

        .qa-flash.error {
            background: rgba(200, 55, 13, .07);
            border: 1.5px solid rgba(200, 55, 13, .24);
            color: #b02020
        }

        .qa-flash svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0
        }

        /* Thread header */
        .thread-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px
        }

        .qa-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: .78rem;
            font-weight: 700;
            color: var(--teal-2)
        }

        .qa-count-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal-3);
            animation: blink 2s ease infinite
        }

        .sort-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .78rem;
            color: var(--text-muted)
        }

        .sort-wrap select {
            background: var(--surface);
            border: 1px solid var(--surface-3);
            border-radius: var(--radius-sm);
            padding: 5px 10px;
            font-family: var(--font-body);
            font-size: .78rem;
            color: var(--text-body);
            outline: none;
            cursor: pointer
        }

        /* ══ Q&A CARD ══ */
        .qa-thread {
            display: flex;
            flex-direction: column;
            gap: 20px
        }

        .qa-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 1.5px solid var(--surface-3);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: border-color .3s, box-shadow .3s;
            position: relative
        }

        .qa-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .4s var(--ease);
            z-index: 2
        }

        .qa-card.answered::before {
            background: linear-gradient(90deg, var(--teal-1), var(--teal-4));
            transform: scaleX(1)
        }

        .qa-card.pending::before {
            background: linear-gradient(90deg, var(--ember-1), var(--ember-2));
            transform: scaleX(0)
        }

        .qa-card:hover {
            border-color: rgba(0, 179, 169, .25);
            box-shadow: var(--shadow-teal)
        }

        .qa-card.pending:hover::before {
            transform: scaleX(1);
            background: linear-gradient(90deg, var(--ember-1), var(--ember-2))
        }

        .qa-card__head {
            padding: 20px 24px 0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px
        }

        .qa-card__meta {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            flex: 1
        }

        .qa-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0
        }

        .qa-card__info .qa-card__name {
            font-family: var(--font-display);
            font-size: .95rem;
            font-weight: 700;
            color: var(--ink)
        }

        .qa-card__info .qa-card__sub {
            font-size: .74rem;
            color: var(--text-muted);
            margin-top: 2px
        }

        .qa-card__badges {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap
        }

        .topic-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: 999px;
            padding: 3px 11px;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--teal-2)
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border-radius: 999px;
            padding: 3px 11px;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .status-badge.answered {
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .22);
            color: var(--teal-2)
        }

        .status-badge.answered::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--teal-3)
        }

        .status-badge.pending {
            background: rgba(232, 97, 42, .08);
            border: 1px solid rgba(232, 97, 42, .22);
            color: var(--ember-1)
        }

        .status-badge.pending::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--ember-2);
            animation: blink 1.5s ease infinite
        }

        .qa-card__title {
            padding: 14px 24px 0;
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.38
        }

        .qa-card__body {
            padding: 10px 24px 16px;
            font-size: .92rem;
            line-height: 1.75;
            color: var(--text-body)
        }

        /* Admin-only actions area — hidden from customers via PHP */
        .qa-card__actions {
            padding: 0 24px 18px;
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--surface-3)
        }

        .qa-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .78rem;
            font-weight: 700;
            border-radius: 999px;
            padding: 6px 15px;
            cursor: pointer;
            transition: all .22s var(--ease);
            font-family: var(--font-body);
            border: none;
            background: none
        }

        .qa-btn svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .qa-btn-reply {
            color: var(--teal-2);
            background: rgba(0, 179, 169, .08);
            border: 1px solid rgba(0, 179, 169, .2)
        }

        .qa-btn-reply:hover {
            background: rgba(0, 179, 169, .18);
            color: var(--teal-1);
            transform: translateY(-1px)
        }

        .qa-btn-delete {
            color: #b02020;
            background: rgba(200, 55, 13, .06);
            border: 1px solid rgba(200, 55, 13, .18)
        }

        .qa-btn-delete:hover {
            background: rgba(200, 55, 13, .14);
            transform: translateY(-1px)
        }

        .qa-btn-del-reply {
            color: var(--text-muted);
            background: transparent;
            border: 1px solid var(--surface-3);
            font-size: .72rem;
            padding: 4px 10px
        }

        .qa-btn-del-reply:hover {
            color: #b02020;
            border-color: rgba(200, 55, 13, .3);
            background: rgba(200, 55, 13, .06)
        }

        .reply-count {
            font-size: .75rem;
            color: var(--text-muted);
            margin-left: auto
        }

        /* Reply count for customers (no action buttons) */
        .qa-card__reply-info {
            padding: 0 24px 16px;
            font-size: .78rem;
            color: var(--text-muted);
            border-bottom: 1px solid var(--surface-3)
        }

        /* Admin inline forms */
        .qa-admin-form {
            display: none;
            margin: 0 24px 20px;
            background: var(--surface-2);
            border: 1.5px solid rgba(0, 179, 169, .2);
            border-radius: var(--radius-md);
            padding: 20px
        }

        .qa-admin-form.open {
            display: block;
            animation: flashIn .3s var(--ease)
        }

        .qa-admin-form.delete-form {
            border-color: rgba(200, 55, 13, .22);
            background: rgba(200, 55, 13, .03)
        }

        .qa-admin-form label {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 6px
        }

        .qa-admin-form textarea,
        .qa-admin-form input[type=password] {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .9rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            margin-bottom: 12px;
            transition: border-color .25s, box-shadow .25s
        }

        .qa-admin-form textarea {
            resize: vertical;
            min-height: 90px
        }

        .qa-admin-form textarea:focus,
        .qa-admin-form input[type=password]:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .12)
        }

        .qa-admin-form__row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap
        }

        .qa-submit-btn {
            padding: 10px 22px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .82rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s
        }

        .qa-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-teal)
        }

        .qa-submit-btn.danger {
            background: linear-gradient(135deg, #b02020, #e85d26)
        }

        .qa-submit-btn.danger:hover {
            box-shadow: 0 8px 24px rgba(176, 32, 32, .3)
        }

        .qa-cancel-btn {
            padding: 10px 18px;
            background: transparent;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-display);
            font-size: .82rem;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            transition: border-color .2s, color .2s
        }

        .qa-cancel-btn:hover {
            border-color: var(--teal-3);
            color: var(--teal-2)
        }

        /* Official replies */
        .qa-replies {
            border-top: 1px solid var(--surface-3)
        }

        .qa-reply {
            padding: 18px 24px 18px 44px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            background: linear-gradient(135deg, rgba(0, 78, 92, .025) 0%, transparent 70%)
        }

        .qa-reply+.qa-reply {
            border-top: 1px solid var(--surface-3)
        }

        .qa-reply__badge {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            display: flex;
            align-items: center;
            justify-content: center
        }

        .qa-reply__badge svg {
            width: 17px;
            height: 17px;
            stroke: #fff;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .qa-reply__content {
            flex: 1
        }

        .qa-reply__who {
            font-family: var(--font-display);
            font-size: .82rem;
            font-weight: 800;
            color: var(--teal-1);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap
        }

        .qa-reply__who span {
            background: linear-gradient(90deg, var(--teal-1), var(--teal-3), var(--teal-4));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text
        }

        .qa-reply__verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: var(--font-body);
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #fff;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            border-radius: 999px;
            padding: 2px 9px;
            -webkit-text-fill-color: #fff
        }

        .qa-reply__verified svg {
            width: 10px;
            height: 10px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .qa-reply__date {
            font-size: .72rem;
            color: var(--text-muted);
            margin-bottom: 7px
        }

        .qa-reply__body {
            font-size: .92rem;
            line-height: 1.75;
            color: var(--text-body)
        }

        .qa-reply__footer {
            margin-top: 10px
        }

        /* Empty state */
        .qa-empty {
            text-align: center;
            padding: 60px 20px;
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 1.5px dashed var(--surface-3)
        }

        .qa-empty svg {
            width: 52px;
            height: 52px;
            stroke: rgba(0, 179, 169, .3);
            fill: none;
            stroke-width: 1.4;
            display: block;
            margin: 0 auto 16px;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .qa-empty h3 {
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px
        }

        .qa-empty p {
            font-size: .88rem;
            color: var(--text-muted);
            max-width: 360px;
            margin: 0 auto
        }

        .qa-card.hidden {
            display: none
        }

        /* ══ ASK FORM (sidebar) ══ */
        .qa-ask-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 1.5px solid var(--surface-3);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            position: relative;
            position: sticky;
            top: 20px
        }

        .qa-ask-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #004e5c, #00b3a9, #00ddd0, #00b3a9, #004e5c);
            background-size: 200% 100%;
            animation: qaBarFlow 3s linear infinite
        }

        @keyframes qaBarFlow {
            to {
                background-position: 200% 50%
            }
        }

        .qa-ask-head {
            padding: 28px 28px 20px;
            border-bottom: 1px solid var(--surface-3)
        }

        .qa-ask-head h3 {
            font-family: var(--font-display);
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 6px
        }

        .qa-ask-head p {
            font-size: .85rem;
            color: var(--text-muted);
            line-height: 1.65
        }

        .qa-ask-body {
            padding: 24px 28px 28px
        }

        .qa-form-field {
            margin-bottom: 16px
        }

        .qa-form-field label {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 6px;
            transition: color .25s
        }

        .qa-form-field:focus-within label {
            color: var(--teal-2)
        }

        .qa-form-field input,
        .qa-form-field select,
        .qa-form-field textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid var(--surface-3);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: .9rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            transition: border-color .25s, box-shadow .25s, transform .2s var(--ease)
        }

        .qa-form-field input:hover:not(:focus),
        .qa-form-field select:hover:not(:focus),
        .qa-form-field textarea:hover:not(:focus) {
            border-color: rgba(0, 179, 169, .35)
        }

        .qa-form-field input:focus,
        .qa-form-field select:focus,
        .qa-form-field textarea:focus {
            border-color: var(--teal-3);
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .12);
            transform: translateY(-1px)
        }

        .qa-form-field textarea {
            resize: vertical;
            min-height: 100px
        }

        .qa-form-field select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2300b3a9' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }

        @media(max-width:480px) {
            .form-row-2 {
                grid-template-columns: 1fr
            }
        }

        .field-note {
            font-size: .72rem;
            color: var(--text-muted);
            margin-top: 4px;
            display: block
        }

        .qa-post-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3), var(--teal-4));
            background-size: 200% auto;
            border: none;
            border-radius: var(--radius-sm);
            color: #fff;
            font-family: var(--font-display);
            font-size: .92rem;
            font-weight: 700;
            letter-spacing: .04em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .25s var(--ease), box-shadow .25s;
            box-shadow: 0 6px 22px rgba(0, 96, 112, .22)
        }

        .qa-post-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .2), transparent);
            transform: translateX(-100%);
            transition: transform .55s ease
        }

        .qa-post-btn:hover::after {
            transform: translateX(100%)
        }

        .qa-post-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(0, 96, 112, .3)
        }

        .qa-tip {
            margin-top: 16px;
            padding: 13px 16px;
            background: rgba(0, 179, 169, .05);
            border: 1px solid rgba(0, 179, 169, .16);
            border-radius: var(--radius-sm);
            font-size: .8rem;
            color: var(--text-muted);
            line-height: 1.65
        }

        .qa-tip strong {
            color: var(--teal-1)
        }

        /* Back to top */
        .back-to-top {
            position: fixed;
            bottom: 90px;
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
            transition: opacity .4s, transform .4s, box-shadow .3s
        }

        .back-to-top.show {
            opacity: 1;
            transform: translateY(0)
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(0, 96, 112, .4)
        }

        .back-to-top svg {
            width: 20px;
            height: 20px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        @media(max-width:768px) {
            .hero-stats {
                flex-direction: column;
                gap: 0;
                border: none
            }

            .hero-stat {
                border-right: none;
                border-bottom: 1px solid rgba(0, 179, 169, .15);
                padding: 12px 20px
            }

            .filter-bar__inner {
                gap: 6px
            }

            .qa-card__head {
                flex-direction: column;
                gap: 10px
            }

            .qa-layout {
                grid-template-columns: 1fr
            }

            .qa-ask-card {
                position: static
            }

            .admin-login-panel {
                width: calc(100vw - 40px);
                right: 20px;
                bottom: 20px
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

    <!-- ══ ADMIN LOGOUT FAB (bottom-right, only when logged in) ══ -->
    <?php if ($isAdmin): ?>
        <form method="POST" action="community-qa.php" style="position:fixed;bottom:28px;right:28px;z-index:9999;margin:0">
            <input type="hidden" name="action" value="admin_logout">
            <button type="submit" class="admin-logout-fab" title="Logout Admin">
                <div class="admin-logout-fab__icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </div>
                <div class="admin-active-dot"></div>
                Logout Admin
            </button>
        </form>
    <?php endif; ?>

    <main>

        <!-- ══ HERO ══ -->
        <section class="page-hero">
            <div class="page-hero__inner container">
                <div class="hero-pill">Community Support</div>
                <h1 class="g-text">Ask Ark Canton</h1>
                <p>Have a question about our IT services, products, or solutions? Our expert team personally replies to every question posted here.</p>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat__n teal"><?php echo $totalQ; ?></div>
                        <div class="hero-stat__l">Questions Posted</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__n teal"><?php echo $answered; ?></div>
                        <div class="hero-stat__l">Answered</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__n"><?php echo $pending; ?></div>
                        <div class="hero-stat__l">Awaiting Reply</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat__n teal">24h</div>
                        <div class="hero-stat__l">Response Time</div>
                    </div>
                </div>
            </div>
            <div class="scroll-cue">
                <div class="scroll-cue__bar"></div>Scroll
            </div>
        </section>

        <!-- ══ FILTER BAR ══ -->
        <div class="filter-bar" id="qa-section">
            <div class="container">
                <div class="filter-bar__inner">
                    <span class="filter-label">Filter:</span>
                    <a class="ftag active" data-filter="all" href="#">All</a>
                    <a class="ftag answered" data-filter="answered" href="#">&#10003; Answered</a>
                    <a class="ftag pending" data-filter="pending" href="#">&#9679; Pending</a>
                    <div class="filter-sep"></div>
                    <a class="ftag" data-filter="topic:Printer Rental" href="#">Printer Rental</a>
                    <a class="ftag" data-filter="topic:Managed Print Service" href="#">Managed Print</a>
                    <a class="ftag" data-filter="topic:Network Security" href="#">Network Security</a>
                    <a class="ftag" data-filter="topic:Hardware Sales" href="#">Hardware</a>
                    <a class="ftag" data-filter="topic:Device as a Service" href="#">DaaS</a>
                    <a class="ftag" data-filter="topic:Annual Maintenance Contract" href="#">AMC</a>
                    <div class="filter-search">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input type="text" id="qaSearch" placeholder="Search questions…">
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ MAIN Q&A ══ -->
        <section class="qa-main">
            <div class="container">

                <!-- Flash -->
                <?php if ($flash): ?>
                    <div class="qa-flash <?php echo $flash['type']; ?>">
                        <?php if ($flash['type'] === 'success'): ?>
                            <svg viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        <?php else: ?>
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                        <?php endif; ?>
                        <?php echo htmlspecialchars($flash['msg']); ?>
                    </div>
                <?php endif; ?>

                <div class="qa-layout">

                    <!-- ── LEFT: Thread ── -->
                    <div>
                        <div class="thread-header">
                            <div class="qa-count-badge" id="qaCountBadge">
                                <?php echo $totalQ; ?> question<?php echo $totalQ !== 1 ? 's' : ''; ?> in the community
                            </div>
                            <div class="sort-wrap">
                                Sort:
                                <select id="sortSelect">
                                    <option value="newest">Newest First</option>
                                    <option value="oldest">Oldest First</option>
                                    <option value="answered">Answered First</option>
                                    <option value="pending">Pending First</option>
                                </select>
                            </div>
                        </div>

                        <div class="qa-thread" id="qaThread">

                            <?php if (empty($allQA)): ?>
                                <div class="qa-empty sr sr-up">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                    </svg>
                                    <h3>No questions yet</h3>
                                    <p>Be the first to ask! Our team will reply within 24 hours. Your email is kept private.</p>
                                </div>

                                <?php else: foreach ($allQA as $q):
                                    $initials   = strtoupper(mb_substr($q['name'], 0, 1));
                                    $replyCount = count($q['replies'] ?? []);
                                    $status     = $q['status'] ?? 'pending';
                                ?>

                                    <div class="qa-card <?php echo $status; ?> sr sr-up"
                                        data-status="<?php echo $status; ?>"
                                        data-topic="<?php echo htmlspecialchars($q['topic'] ?? ''); ?>"
                                        data-title="<?php echo strtolower(htmlspecialchars($q['title'] ?? '')); ?>"
                                        data-body="<?php echo strtolower(htmlspecialchars($q['body'] ?? '')); ?>"
                                        data-name="<?php echo strtolower(htmlspecialchars($q['name'] ?? '')); ?>"
                                        data-ts="<?php echo $q['ts'] ?? 0; ?>"
                                        id="card-<?php echo $q['id']; ?>">

                                        <!-- Head -->
                                        <div class="qa-card__head">
                                            <div class="qa-card__meta">
                                                <div class="qa-avatar"><?php echo $initials; ?></div>
                                                <div class="qa-card__info">
                                                    <div class="qa-card__name"><?php echo $q['name']; ?><?php if (!empty($q['company'])): ?> <span style="font-weight:400;color:var(--text-muted);font-family:var(--font-body)">· <?php echo $q['company']; ?></span><?php endif; ?></div>
                                                    <div class="qa-card__sub"><?php echo $q['date']; ?></div>
                                                </div>
                                                <div class="qa-card__badges">
                                                    <?php if (!empty($q['topic'])): ?>
                                                        <span class="topic-badge"><?php echo $q['topic']; ?></span>
                                                    <?php endif; ?>
                                                    <span class="status-badge <?php echo $status; ?>">
                                                        <?php echo $status === 'answered' ? 'Answered' : 'Pending Reply'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Title + body -->
                                        <div class="qa-card__title"><?php echo $q['title']; ?></div>
                                        <div class="qa-card__body"><?php echo nl2br($q['body']); ?></div>

                                        <?php if ($isAdmin): ?>
                                            <!-- ══ ADMIN ACTIONS — only rendered when admin is logged in ══ -->
                                            <div class="qa-card__actions">
                                                <button class="qa-btn qa-btn-reply" onclick="toggleForm('reply-form-<?php echo $q['id']; ?>', 'delete-form-<?php echo $q['id']; ?>')">
                                                    <svg viewBox="0 0 24 24">
                                                        <polyline points="9 17 4 12 9 7" />
                                                        <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                                    </svg>
                                                    Reply
                                                </button>
                                                <button class="qa-btn qa-btn-delete" onclick="toggleForm('delete-form-<?php echo $q['id']; ?>', 'reply-form-<?php echo $q['id']; ?>')">
                                                    <svg viewBox="0 0 24 24">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        <path d="M10 11v6" />
                                                        <path d="M14 11v6" />
                                                    </svg>
                                                    Delete Question
                                                </button>
                                                <span class="reply-count">
                                                    <?php if ($replyCount > 0): ?>
                                                        &#128172; <?php echo $replyCount; ?> official repl<?php echo $replyCount !== 1 ? 'ies' : 'y'; ?>
                                                    <?php else: ?>
                                                        No replies yet
                                                    <?php endif; ?>
                                                </span>
                                            </div>

                                            <!-- ADMIN REPLY FORM -->
                                            <form class="qa-admin-form" id="reply-form-<?php echo $q['id']; ?>"
                                                method="POST" action="community-qa.php#qa-section">
                                                <input type="hidden" name="action" value="post_reply">
                                                <input type="hidden" name="q_id" value="<?php echo $q['id']; ?>">
                                                <label>Official Reply <span style="color:var(--ember-2)">*</span></label>
                                                <textarea name="r_body" placeholder="Type your official reply — the customer will be notified by email…" required></textarea>
                                                <div class="qa-admin-form__row">
                                                    <button type="submit" class="qa-submit-btn">&#10003; Post Reply &amp; Notify Customer</button>
                                                    <button type="button" class="qa-cancel-btn" onclick="toggleForm('reply-form-<?php echo $q['id']; ?>')">Cancel</button>
                                                </div>
                                            </form>

                                            <!-- ADMIN DELETE QUESTION FORM -->
                                            <form class="qa-admin-form delete-form" id="delete-form-<?php echo $q['id']; ?>"
                                                method="POST" action="community-qa.php#qa-section">
                                                <input type="hidden" name="action" value="delete_question">
                                                <input type="hidden" name="q_id" value="<?php echo $q['id']; ?>">
                                                <label style="color:#b02020">⚠ Permanently delete this question and all <?php echo $replyCount; ?> repl<?php echo $replyCount !== 1 ? 'ies' : 'y'; ?>?</label>
                                                <div class="qa-admin-form__row" style="margin-top:8px">
                                                    <button type="submit" class="qa-submit-btn danger">&#128465; Yes, Delete Permanently</button>
                                                    <button type="button" class="qa-cancel-btn" onclick="toggleForm('delete-form-<?php echo $q['id']; ?>')">Cancel</button>
                                                </div>
                                            </form>

                                        <?php else: ?>
                                            <!-- ══ CUSTOMER VIEW — reply count only, no buttons ══ -->
                                            <?php if ($replyCount > 0): ?>
                                                <div class="qa-card__reply-info">
                                                    &#128172; <?php echo $replyCount; ?> official repl<?php echo $replyCount !== 1 ? 'ies' : 'y'; ?> from Ark Canton
                                                </div>
                                            <?php elseif ($status === 'pending'): ?>
                                                <div class="qa-card__reply-info">&#8987; Awaiting reply — usually within 24 hours</div>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <!-- OFFICIAL REPLIES (visible to everyone) -->
                                        <?php if (!empty($q['replies'])): ?>
                                            <div class="qa-replies">
                                                <?php foreach ($q['replies'] as $r): ?>
                                                    <div class="qa-reply">
                                                        <div class="qa-reply__badge">
                                                            <svg viewBox="0 0 24 24">
                                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                                                <circle cx="12" cy="7" r="4" />
                                                            </svg>
                                                        </div>
                                                        <div class="qa-reply__content">
                                                            <div class="qa-reply__who">
                                                                <span>Ark Canton Enterprises</span>
                                                                <div class="qa-reply__verified">
                                                                    <svg viewBox="0 0 24 24">
                                                                        <polyline points="20 6 9 17 4 12" />
                                                                    </svg>
                                                                    Official Reply
                                                                </div>
                                                            </div>
                                                            <div class="qa-reply__date"><?php echo $r['date']; ?></div>
                                                            <div class="qa-reply__body"><?php echo nl2br($r['body']); ?></div>

                                                            <?php if ($isAdmin): ?>
                                                                <!-- Delete individual reply — admin only -->
                                                                <div class="qa-reply__footer">
                                                                    <button class="qa-btn qa-btn-del-reply"
                                                                        onclick="toggleDeleteReply('<?php echo $q['id']; ?>','<?php echo $r['id']; ?>')">
                                                                        <svg viewBox="0 0 24 24" style="width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round">
                                                                            <polyline points="3 6 5 6 21 6" />
                                                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                                        </svg>
                                                                        Delete this reply
                                                                    </button>
                                                                </div>
                                                                <form class="qa-admin-form delete-form"
                                                                    id="del-reply-form-<?php echo $r['id']; ?>"
                                                                    method="POST" action="community-qa.php#qa-section"
                                                                    style="margin:10px 0 0;padding:14px">
                                                                    <input type="hidden" name="action" value="delete_reply">
                                                                    <input type="hidden" name="q_id" value="<?php echo $q['id']; ?>">
                                                                    <input type="hidden" name="r_id" value="<?php echo $r['id']; ?>">
                                                                    <label style="color:#b02020;font-size:.68rem">⚠ Permanently delete this reply?</label>
                                                                    <div class="qa-admin-form__row" style="margin-top:8px">
                                                                        <button type="submit" class="qa-submit-btn danger" style="padding:8px 16px;font-size:.78rem">Delete Reply</button>
                                                                        <button type="button" class="qa-cancel-btn" style="padding:8px 14px;font-size:.78rem"
                                                                            onclick="toggleDeleteReply('<?php echo $q['id']; ?>','<?php echo $r['id']; ?>')">Cancel</button>
                                                                    </div>
                                                                </form>
                                                            <?php endif; ?>

                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                    </div><!-- /qa-card -->
                            <?php endforeach;
                            endif; ?>

                            <div id="noResults" style="display:none" class="qa-empty">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                                <h3>No questions found</h3>
                                <p>Try a different filter or search term.</p>
                            </div>

                        </div><!-- /qa-thread -->
                    </div>

                    <!-- ── RIGHT: Ask form ── -->
                    <div>
                        <div class="qa-ask-card sr sr-up" style="transition-delay:.12s">
                            <div class="qa-ask-head">
                                <h3>&#128172; Ask a Question</h3>
                                <p>Our expert team personally reviews and replies to every question. You'll receive an email notification when Ark Canton responds.</p>
                            </div>
                            <div class="qa-ask-body">
                                <form method="POST" action="community-qa.php#qa-section">
                                    <input type="hidden" name="action" value="post_question">

                                    <div class="form-row-2">
                                        <div class="qa-form-field">
                                            <label for="q_name">Your Name <span style="color:var(--ember-2)">*</span></label>
                                            <input type="text" id="q_name" name="q_name" placeholder="e.g. Ramesh Kumar" required>
                                        </div>
                                        <div class="qa-form-field">
                                            <label for="q_email">Email <span style="color:var(--ember-2)">*</span></label>
                                            <input type="email" id="q_email" name="q_email" placeholder="you@company.com" required>
                                        </div>
                                    </div>

                                    <div class="qa-form-field">
                                        <label for="q_company">Company Name <span style="font-weight:400;color:var(--text-muted);text-transform:none;letter-spacing:0">(optional)</span></label>
                                        <input type="text" id="q_company" name="q_company" placeholder="Your Organisation">
                                    </div>

                                    <div class="qa-form-field">
                                        <label for="q_topic">Topic / Category</label>
                                        <select id="q_topic" name="q_topic">
                                            <option value="">Select a topic…</option>
                                            <option>Printer Rental</option>
                                            <option>Managed Print Service</option>
                                            <option>Device as a Service</option>
                                            <option>Annual Maintenance Contract</option>
                                            <option>Hardware Sales</option>
                                            <option>Server &amp; Storage</option>
                                            <option>Network Security</option>
                                            <option>AV Solutions</option>
                                            <option>CCTV &amp; Surveillance</option>
                                            <option>Software &amp; Licensing</option>
                                            <option>General Inquiry</option>
                                        </select>
                                    </div>

                                    <div class="qa-form-field">
                                        <label for="q_title">Question Title <span style="color:var(--ember-2)">*</span></label>
                                        <input type="text" id="q_title" name="q_title" placeholder="Brief summary of your question…" required>
                                    </div>

                                    <div class="qa-form-field">
                                        <label for="q_body">Question Details <span style="color:var(--ember-2)">*</span></label>
                                        <textarea id="q_body" name="q_body" placeholder="Be as specific as possible — include product model, error message, or what you've already tried…" required></textarea>
                                    </div>

                                    <button type="submit" class="qa-post-btn">
                                        &#128203;&nbsp; Post Your Question
                                    </button>
                                </form>

                                <div class="qa-tip">
                                    <strong>&#128274; Privacy:</strong> Your email address is never displayed publicly. Only your name and question are visible to other community members.
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /qa-layout -->
            </div>
        </section>

    </main>

   

    <?php if (!$isAdmin): ?>
        <!-- ══ FLOATING ADMIN LOGIN (only shown when NOT logged in) ══ -->
        <button class="admin-trigger" id="adminTrigger" title="Admin Login" aria-label="Admin Login">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
        </button>

        <div class="admin-login-panel" id="adminLoginPanel">
            <div class="admin-login-panel__head">
                <h4>
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    Admin Login
                </h4>
                <button class="admin-close-btn" id="adminCloseBtn" aria-label="Close">
                    <svg viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
            <div class="admin-login-panel__body">
                <form method="POST" action="community-qa.php#qa-section">
                    <input type="hidden" name="action" value="admin_login">
                    <label>Username</label>
                    <input type="text" name="admin_user" placeholder="Admin username…" autocomplete="username" required>
                    <label>Password</label>
                    <input type="password" name="admin_pass" placeholder="Admin password…" autocomplete="current-password" required>
                    <button type="submit" class="admin-login-submit">&#128274; Login as Admin</button>
                </form>
                <p class="admin-login-note">This panel is only visible to site owners.</p>
            </div>
        </div>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ── Scroll reveal ── */
            const obs = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('visible');
                    obs.unobserve(en.target);
                });
            }, {
                threshold: 0.08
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

            /* ── Admin login panel toggle ── */
            const trigger = document.getElementById('adminTrigger');
            const panel = document.getElementById('adminLoginPanel');
            const closeBtn = document.getElementById('adminCloseBtn');

            trigger?.addEventListener('click', () => {
                panel.classList.add('open');
                trigger.classList.add('panel-open');
                panel.querySelector('input')?.focus();
            });
            closeBtn?.addEventListener('click', () => {
                panel.classList.remove('open');
                trigger.classList.remove('panel-open');
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    panel?.classList.remove('open');
                    trigger?.classList.remove('panel-open');
                }
            });

            /* ── Filter + Search + Sort ── */
            const cards = Array.from(document.querySelectorAll('.qa-card'));
            const noResults = document.getElementById('noResults');
            const searchEl = document.getElementById('qaSearch');
            const sortEl = document.getElementById('sortSelect');
            const countBadge = document.getElementById('qaCountBadge');
            const thread = document.getElementById('qaThread');
            let activeFilter = 'all';
            let searchQuery = '';

            function applyFilters() {
                let visible = 0;
                const sorted = [...cards].sort((a, b) => {
                    const v = sortEl.value;
                    if (v === 'newest') return (b.dataset.ts || 0) - (a.dataset.ts || 0);
                    if (v === 'oldest') return (a.dataset.ts || 0) - (b.dataset.ts || 0);
                    if (v === 'answered') {
                        if (a.dataset.status === b.dataset.status) return 0;
                        return a.dataset.status === 'answered' ? -1 : 1;
                    }
                    if (v === 'pending') {
                        if (a.dataset.status === b.dataset.status) return 0;
                        return a.dataset.status === 'pending' ? -1 : 1;
                    }
                    return 0;
                });
                sorted.forEach(c => thread.appendChild(c));

                cards.forEach(card => {
                    const status = card.dataset.status;
                    const topic = (card.dataset.topic || '').toLowerCase();
                    const title = card.dataset.title || '';
                    const body = card.dataset.body || '';
                    const name = card.dataset.name || '';

                    let matchFilter = true;
                    if (activeFilter === 'answered') matchFilter = status === 'answered';
                    else if (activeFilter === 'pending') matchFilter = status === 'pending';
                    else if (activeFilter.startsWith('topic:')) {
                        const t = activeFilter.slice(6).toLowerCase();
                        matchFilter = topic.includes(t);
                    }

                    const matchSearch = !searchQuery ||
                        title.includes(searchQuery) || body.includes(searchQuery) ||
                        name.includes(searchQuery) || topic.includes(searchQuery);

                    const show = matchFilter && matchSearch;
                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                noResults.style.display = visible === 0 ? 'block' : 'none';
                const total = <?php echo $totalQ; ?>;
                countBadge.textContent = visible + ' question' + (visible !== 1 ? 's' : '') + (visible < total ? ' shown' : ' in the community');
            }

            document.querySelectorAll('.ftag').forEach(tag => {
                tag.addEventListener('click', e => {
                    e.preventDefault();
                    document.querySelectorAll('.ftag').forEach(t => t.classList.remove('active'));
                    tag.classList.add('active');
                    activeFilter = tag.dataset.filter;
                    applyFilters();
                });
            });
            searchEl?.addEventListener('input', () => {
                searchQuery = searchEl.value.trim().toLowerCase();
                applyFilters();
            });
            sortEl?.addEventListener('change', applyFilters);

            /* ── Button ripple ── */
            const ks = document.createElement('style');
            ks.textContent = '@keyframes rpl{to{transform:scale(4);opacity:0}}';
            document.head.appendChild(ks);
            document.querySelectorAll('.qa-post-btn,.qa-submit-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    const r = btn.getBoundingClientRect();
                    const sz = Math.max(r.width, r.height);
                    const s = document.createElement('span');
                    s.style.cssText = `position:absolute;border-radius:50%;width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px;background:rgba(255,255,255,.22);transform:scale(0);pointer-events:none;animation:rpl .65s linear forwards;`;
                    btn.style.position = 'relative';
                    btn.style.overflow = 'hidden';
                    btn.appendChild(s);
                    s.addEventListener('animationend', () => s.remove());
                });
            });
        });

        /* ── Toggle admin inline forms (reply / delete) ── */
        function toggleForm(showId, hideId) {
            const showEl = document.getElementById(showId);
            const hideEl = hideId ? document.getElementById(hideId) : null;
            if (hideEl) hideEl.classList.remove('open');
            showEl.classList.toggle('open');
            if (showEl.classList.contains('open')) {
                showEl.querySelector('textarea,input')?.focus();
                showEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }

        function toggleDeleteReply(qId, rId) {
            const f = document.getElementById('del-reply-form-' + rId);
            if (!f) return;
            f.classList.toggle('open');
            if (f.classList.contains('open')) f.querySelector('input')?.focus();
        }
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "url": "<?php echo SITE_URL; ?>",
            "name": "Ark Canton Community Q&A",
            "description": "Community Q&A for Ark Canton Enterprises — IT services, managed print, hardware and solutions support.",
            "publisher": {
                "@id": "https://www.arkcanton.com/#organization"
            }
        }
    </script>

    <?php require_once('footer.php'); ?>
</body>

</html>