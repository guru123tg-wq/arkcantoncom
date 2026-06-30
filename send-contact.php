<?php
// ═══════════════════════════════════════════════════════════════════
//  send-contact.php
//  ✅ Same SMTP-over-socket pattern as sendlogservice.php
//  ✅ STARTTLS on port 587 — no external libraries required
//  ✅ Dual email: admin alert → sales@arkcanton.com
//                customer confirmation → submitter's email
//  ✅ PRG redirect back to contact.php with session-based result
// ═══════════════════════════════════════════════════════════════════

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'guru123tg@gmail.com');   // Gmail account that sends
define('SMTP_PASS', 'zifognhbmcvdswgb');      // Gmail App Password, no spaces
define('MAIL_TO',   'guru123tg@gmail.com');   // Admin alert recipient

// ── Suppress stray output ─────────────────────────────────────────
ob_start();

// ── Catch PHP errors gracefully ───────────────────────────────────
set_error_handler(function ($no, $str) {
    ob_clean();
    session_start();
    $_SESSION['contact_error'] = "Server error — please try again later.";
    error_log("[send-contact.php] PHP error ($no): $str");
    header('Location: contact.php#contact');
    exit;
});
set_exception_handler(function ($e) {
    ob_clean();
    session_start();
    $_SESSION['contact_error'] = "Server error — please try again later.";
    error_log("[send-contact.php] Exception: " . $e->getMessage());
    header('Location: contact.php#contact');
    exit;
});

// ── Only accept POST with our submit flag ─────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit_contact'])) {
    header('Location: contact.php');
    exit;
}

// ── Sanitise ──────────────────────────────────────────────────────
function clean($v)
{
    return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name']    ?? '');
$company = clean($_POST['company'] ?? '');
$email   = clean($_POST['email']   ?? '');
$phone   = clean($_POST['phone']   ?? '');
$message = clean($_POST['message'] ?? '');

// ── Validate ──────────────────────────────────────────────────────
$missing = [];
if (!$name)    $missing[] = 'Full Name';
if (!$company) $missing[] = 'Company Name';
if (!$email)   $missing[] = 'Email Address';
if (!$phone)   $missing[] = 'Phone Number';
if (!$message) $missing[] = 'Message';

if (!empty($missing)) {
    session_start();
    $_SESSION['contact_error'] = 'Please fill in: ' . implode(', ', $missing) . '.';
    header('Location: contact.php#contact');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    session_start();
    $_SESSION['contact_error'] = 'Please enter a valid email address.';
    header('Location: contact.php#contact');
    exit;
}

$now = date('d-M-Y  H:i') . ' IST';

// ── Build plain-text body (admin alert) ───────────────────────────
$plainAdmin =
    "ARK Canton — New Contact Message\n"
    . str_repeat('-', 46) . "\n"
    . "Received   : $now\n"
    . str_repeat('-', 46) . "\n"
    . "Name       : $name\n"
    . "Company    : $company\n"
    . "Email      : $email\n"
    . "Phone      : $phone\n"
    . str_repeat('-', 46) . "\n"
    . "Message    :\n$message\n"
    . str_repeat('-', 46) . "\n"
    . "Reply to customer: $email";

// ── Build HTML body (admin alert) ─────────────────────────────────
$htmlAdmin = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<style>
  body{margin:0;padding:0;background:#f0f2f5;font-family:Arial,sans-serif;color:#0d1520}
  .wrap{max-width:620px;margin:28px auto;background:#fff;border-radius:14px;
        overflow:hidden;box-shadow:0 4px 28px rgba(0,0,0,.10)}
  .hdr{background:linear-gradient(135deg,#006070,#00b3a9);padding:28px 36px}
  .hdr h1{color:#fff;margin:0 0 4px;font-size:1.15rem;font-weight:700}
  .hdr p{color:rgba(255,255,255,.65);margin:0;font-size:.82rem}
  .sec{padding:22px 36px 0}
  .sec-title{font-size:.68rem;font-weight:700;text-transform:uppercase;
             letter-spacing:.12em;color:#00a899;margin:0 0 10px;
             padding-bottom:7px;border-bottom:1px solid #e8f4f3}
  table{width:100%;border-collapse:collapse}
  td{padding:9px 0;border-bottom:1px solid #f0f6f8;font-size:.88rem;vertical-align:top}
  td:last-child{border-bottom:none}
  .lbl{width:110px;color:#637585;font-size:.75rem;font-weight:700;
       text-transform:uppercase;letter-spacing:.04em;padding-right:12px}
  .val{color:#0d1520;line-height:1.5}
  .msg-box{background:#f4f9fb;border:1px solid rgba(0,179,169,.2);border-radius:8px;
           padding:14px 16px;color:#0d1520;font-size:.88rem;line-height:1.7;margin-top:6px}
  .ftr{background:#f0f2f5;padding:14px 36px;font-size:.73rem;color:#8a9baa;
       text-align:center;border-top:1px solid #e5eef3;margin-top:22px}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr">
    <h1>&#128233; New Contact Message</h1>
    <p>Submitted via arkcanton.com &nbsp;&bull;&nbsp; ' . $now . '</p>
  </div>

  <div class="sec" style="padding-top:24px">
    <div class="sec-title">Sender Details</div>
    <table>
      <tr><td class="lbl">Name</td><td class="val">' . $name . '</td></tr>
      <tr><td class="lbl">Company</td><td class="val">' . $company . '</td></tr>
      <tr><td class="lbl">Email</td>
          <td class="val"><a href="mailto:' . $email . '" style="color:#007a8a">' . $email . '</a></td></tr>
      <tr><td class="lbl">Phone</td>
          <td class="val"><a href="tel:' . $phone . '" style="color:#007a8a">' . $phone . '</a></td></tr>
    </table>
  </div>

  <div class="sec" style="padding-top:18px;padding-bottom:24px">
    <div class="sec-title">Message</div>
    <div class="msg-box">' . nl2br($message) . '</div>
  </div>

  <div class="ftr">
    ARK Canton Enterprises &nbsp;&bull;&nbsp; sales@arkcanton.com
    &nbsp;&bull;&nbsp; +91 9092474751<br>
    <small>Reply to this email to respond directly to the sender</small>
  </div>
</div>
</body></html>';

// ── Build plain-text body (customer confirmation) ──────────────────
$plainCustomer =
    "Dear $name,\n\n"
    . "Thank you for contacting Ark Canton Enterprises.\n"
    . "We've received your message and will get back to you within 24 hours.\n\n"
    . "Your message:\n"
    . str_repeat('-', 46) . "\n"
    . $message . "\n"
    . str_repeat('-', 46) . "\n\n"
    . "For urgent queries:\n"
    . "Phone: +91 9092474751\n"
    . "Email: sales@arkcanton.com\n"
    . "https://www.arkcanton.com\n\n"
    . "Warm regards,\n"
    . "Ark Canton Enterprises";

// ── Build HTML body (customer confirmation) ────────────────────────
$htmlCustomer = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<style>
  body{margin:0;padding:0;background:#f0f2f5;font-family:Arial,sans-serif;color:#0d1520}
  .wrap{max-width:600px;margin:28px auto;background:#fff;border-radius:14px;
        overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.09)}
  .hdr{background:linear-gradient(135deg,#006070,#00b3a9);padding:30px 36px;text-align:center}
  .hdr h1{color:#fff;margin:0 0 6px;font-size:1.2rem;font-weight:700}
  .hdr p{color:rgba(255,255,255,.7);margin:0;font-size:.85rem}
  .body{padding:30px 36px}
  .msg{font-size:.9rem;line-height:1.72;color:#4a5568;margin-bottom:16px}
  .quote-box{background:linear-gradient(135deg,#f4f9fb,#eef5f7);
             border:1.5px solid rgba(0,179,169,.22);border-left:4px solid #00b3a9;
             border-radius:0 10px 10px 0;padding:14px 18px;
             font-size:.88rem;color:#2d3f4e;line-height:1.7;margin:18px 0}
  .contact-row{display:flex;align-items:center;gap:10px;
               font-size:.86rem;color:#4a5568;margin-bottom:10px}
  .contact-row a{color:#007a8a;text-decoration:none}
  .ftr{background:#f0f2f5;padding:14px 36px;font-size:.74rem;
       color:#8a9baa;text-align:center;border-top:1px solid #e5eef3}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr">
    <h1>&#10003; Message Received!</h1>
    <p>Thank you for reaching out — Ark Canton Enterprises</p>
  </div>
  <div class="body">
    <p class="msg">Dear <strong>' . $name . '</strong>,<br><br>
    Thank you for contacting <strong>Ark Canton Enterprises</strong>. We have received
    your message and a member of our team will get back to you within
    <strong>24 business hours</strong>.</p>

    <div class="quote-box">
      <strong style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;
                     color:#637585;display:block;margin-bottom:6px">Your Message</strong>
      ' . nl2br($message) . '
    </div>

    <p class="msg">For urgent assistance, please reach us directly:</p>
    <div class="contact-row">
      &#128222;&nbsp;<a href="tel:+919092474751">+91 9092474751</a>
    </div>
    <div class="contact-row">
      &#128172;&nbsp;<a href="https://wa.me/919092474751">WhatsApp Support</a>
    </div>
    <div class="contact-row">
      &#128233;&nbsp;<a href="mailto:sales@arkcanton.com">sales@arkcanton.com</a>
    </div>
  </div>
  <div class="ftr">
    Ark Canton Enterprises &nbsp;&bull;&nbsp; support@arkcanton.com<br>
    <a href="https://www.arkcanton.com" style="color:#007a8a">www.arkcanton.com</a>
  </div>
</div>
</body></html>';

// ═══════════════════════════════════════════════════════════════════
//  SMTP SEND FUNCTION — native PHP sockets, STARTTLS port 587
//  Identical implementation to sendlogservice.php
// ═══════════════════════════════════════════════════════════════════
function sendViaSMTP($toAddr, $fromName, $replyTo, $replyName, $subject, $html, $plain)
{

    $boundary = 'b_' . md5(uniqid());

    $msg  = "Date: "     . date('r')                                          . "\r\n";
    $msg .= "From: $fromName <" . SMTP_USER . ">"                             . "\r\n";
    $msg .= "To: $toAddr"                                                      . "\r\n";
    $msg .= "Reply-To: $replyName <$replyTo>"                                  . "\r\n";
    $msg .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?="            . "\r\n";
    $msg .= "MIME-Version: 1.0"                                                . "\r\n";
    $msg .= "Content-Type: multipart/alternative; boundary=\"$boundary\""      . "\r\n";
    $msg .= "X-Mailer: ARKCanton-Contact-Mailer/1.0"                          . "\r\n";
    $msg .= "\r\n";
    $msg .= "--$boundary\r\n";
    $msg .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $msg .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $msg .= chunk_split(base64_encode($plain)) . "\r\n";
    $msg .= "--$boundary\r\n";
    $msg .= "Content-Type: text/html; charset=UTF-8\r\n";
    $msg .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $msg .= chunk_split(base64_encode($html)) . "\r\n";
    $msg .= "--$boundary--\r\n";

    // Step 1: open plain TCP socket on port 587
    $sock = @stream_socket_client(
        'tcp://' . SMTP_HOST . ':' . SMTP_PORT,
        $errno,
        $errstr,
        20
    );
    if (!$sock) {
        return "Cannot connect to SMTP (" . SMTP_HOST . ":" . SMTP_PORT . "): $errstr ($errno).";
    }
    stream_set_timeout($sock, 20);

    $read = function () use ($sock) {
        $buf = '';
        while (!feof($sock)) {
            $line = fgets($sock, 1024);
            if ($line === false) break;
            $buf .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') break;
        }
        return $buf;
    };

    $cmd = function ($c) use ($sock, $read) {
        fwrite($sock, $c . "\r\n");
        return $read();
    };

    // Step 2: greeting
    $r = $read();
    if (strpos($r, '220') === false) {
        fclose($sock);
        return "No SMTP greeting. Got: " . trim($r);
    }

    $cmd('EHLO ' . (gethostname() ?: 'localhost'));

    // Step 3: STARTTLS
    $r = $cmd('STARTTLS');
    if (strpos($r, '220') === false) {
        fclose($sock);
        return "STARTTLS failed: " . trim($r);
    }

    // Step 4: upgrade to TLS
    $ok = @stream_socket_enable_crypto(
        $sock,
        true,
        STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
            | STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT
            | STREAM_CRYPTO_METHOD_TLS_CLIENT
    );
    if (!$ok) {
        fclose($sock);
        return "TLS handshake failed. Check that openssl extension is enabled in php.ini.";
    }

    $cmd('EHLO ' . (gethostname() ?: 'localhost'));

    // Step 5: AUTH LOGIN
    $cmd('AUTH LOGIN');
    $cmd(base64_encode(SMTP_USER));
    $r = $cmd(base64_encode(SMTP_PASS));

    if (strpos($r, '235') === false) {
        fclose($sock);
        if (strpos($r, '534') !== false || strpos($r, '535') !== false) {
            return "Gmail rejected the App Password (535). Verify SMTP_PASS has no spaces.";
        }
        return "Auth failed: " . trim($r);
    }

    // Step 6: send
    $r = $cmd('MAIL FROM:<' . SMTP_USER . '>');
    if (strpos($r, '250') === false) {
        fclose($sock);
        return "MAIL FROM rejected: " . trim($r);
    }

    $r = $cmd('RCPT TO:<' . $toAddr . '>');
    if (strpos($r, '250') === false) {
        fclose($sock);
        return "RCPT TO rejected: " . trim($r);
    }

    $cmd('DATA');
    fwrite($sock, $msg . "\r\n.\r\n");
    $r = $read();

    $cmd('QUIT');
    fclose($sock);

    if (strpos($r, '250') !== false) return true;
    return "Server rejected message: " . trim($r);
}

// ── Send admin alert ──────────────────────────────────────────────
$r1 = sendViaSMTP(
    MAIL_TO,
    'ARK Canton Website',
    $email,
    $name,
    "New Contact Message from $name — $company | Ark Canton",
    $htmlAdmin,
    $plainAdmin
);

// ── Send customer confirmation ────────────────────────────────────
$r2 = sendViaSMTP(
    $email,
    'Ark Canton Enterprises',
    'sales@arkcanton.com',
    'Ark Canton Support',
    "We received your message — Ark Canton Enterprises",
    $htmlCustomer,
    $plainCustomer
);

// ── Log errors silently ───────────────────────────────────────────
if ($r1 !== true) error_log('[send-contact.php] Admin email error: '    . $r1);
if ($r2 !== true) error_log('[send-contact.php] Customer email error: ' . $r2);

// ── If BOTH failed, redirect with error ──────────────────────────
if ($r1 !== true && $r2 !== true) {
    session_start();
    $_SESSION['contact_error'] = 'Sorry, the message could not be sent. Please try again or call us directly on +91 9092474751.';
    header('Location: contact.php#contact');
    exit;
}

// ── Success ───────────────────────────────────────────────────────
session_start();
$_SESSION['contact_success'] = true;
header('Location: contact.php#contact');
exit;
