<?php
// ═══════════════════════════════════════════════════════════════════
//  send_quote_email.php
//  ✅ Works on XAMPP localhost — Gmail SMTP via TLS (port 587)
//  ✅ Zero external libraries — all built into PHP
// ═══════════════════════════════════════════════════════════════════
//sales@arkcanton.com  === gtzqzyoiixsvbrvv

ob_start();

// ┌─────────────────────────────────────────────────────────────────┐
// │  SMTP CREDENTIALS                                               │
// └─────────────────────────────────────────────────────────────────┘
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'guru123tg@gmail.com');       // Gmail used to SEND
define('SMTP_PASS', 'zifognhbmcvdswgb');          // App Password — NO spaces
define('MAIL_TO',   'guru123tg@gmail.com');       // ← WHERE email is received

// ── Catch all PHP errors and return JSON ─────────────────────────
set_error_handler(function ($no, $str) {
    ob_clean();
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['status' => 'error', 'message' => "PHP Error: $str"]);
    exit;
});
set_exception_handler(function ($e) {
    ob_clean();
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
});

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// ── Sanitise ─────────────────────────────────────────────────────
function clean($v)
{
    return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8');
}

$companyName   = clean($_POST['companyName']     ?? '');
$contactPerson = clean($_POST['contactPerson']   ?? '');
$mobileNumber  = clean($_POST['mobileNumber']    ?? '');
$emailId       = clean($_POST['emailId']         ?? '');
$jobTitle      = clean($_POST['jobTitle']        ?? '');
$city          = clean($_POST['city']            ?? '');
$state         = clean($_POST['state']           ?? '');
$services      = clean($_POST['serviceRequired'] ?? '');

// ── Validate ──────────────────────────────────────────────────────
$missing = [];
if (!$companyName)   $missing[] = 'Company Name';
if (!$contactPerson) $missing[] = 'Your Name';
if (!$mobileNumber)  $missing[] = 'Mobile Number';
if (!$emailId)       $missing[] = 'Email Address';
if (!$city)          $missing[] = 'City';
if (!$state)         $missing[] = 'State';
if (!$services)      $missing[] = 'Service / Product';

if (!empty($missing)) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Please fill in: ' . implode(', ', $missing) . '.']);
    exit;
}
if (!filter_var($emailId, FILTER_VALIDATE_EMAIL)) {
    ob_clean();
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
    exit;
}

// ── Build email content ───────────────────────────────────────────
$timestamp    = date('d M Y, h:i A');
$jobLine      = $jobTitle ? "$contactPerson ($jobTitle)" : $contactPerson;
$subject      = "New Quote Request — $companyName";
$svcFormatted = str_replace(', ', ' &bull; ', $services);

$plainBody =
    "ARK Canton — New Quote Request\n"
    . str_repeat('-', 42) . "\n"
    . "Date     : $timestamp\n"
    . "Company  : $companyName\n"
    . "Contact  : $jobLine\n"
    . "Mobile   : $mobileNumber\n"
    . "Email    : $emailId\n"
    . "Location : $city, $state\n"
    . "Services : $services\n"
    . str_repeat('-', 42) . "\n"
    . "Reply to customer: $emailId";

$htmlBody = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<style>
  body{margin:0;padding:0;background:#f4f7f9;font-family:Arial,sans-serif;color:#2d3f4e}
  .wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:12px;
        overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.09)}
  .hdr{background:linear-gradient(135deg,#004e5c,#00b3a9);padding:28px 36px}
  .hdr h1{color:#fff;margin:0 0 4px;font-size:1.2rem;font-weight:700}
  .hdr p{color:rgba(255,255,255,.65);margin:0;font-size:.8rem}
  .body{padding:24px 36px}
  table{width:100%;border-collapse:collapse}
  td{padding:10px 0;border-bottom:1px solid #edf0f3;font-size:.9rem;vertical-align:top}
  td:last-child{border-bottom:none}
  .lbl{width:150px;color:#637585;font-size:.75rem;font-weight:700;
       text-transform:uppercase;letter-spacing:.05em;padding-right:12px}
  .val{color:#0a0f14}
  .svc{background:#f0fafa;border:1px solid rgba(0,179,169,.25);border-radius:8px;
       padding:10px 14px;color:#004e5c;font-weight:600;font-size:.88rem;
       display:inline-block;line-height:1.6}
  .ftr{background:#f4f7f9;padding:14px 36px;font-size:.73rem;
       color:#8a9baa;text-align:center;border-top:1px solid #edf0f3}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr">
    <h1>&#128203; New Quote Request</h1>
    <p>arkcanton.com &nbsp;&bull;&nbsp; ' . $timestamp . '</p>
  </div>
  <div class="body">
    <table>
      <tr>
        <td class="lbl">Company</td>
        <td class="val">' . $companyName . '</td>
      </tr>
      <tr>
        <td class="lbl">Contact</td>
        <td class="val">' . $jobLine . '</td>
      </tr>
      <tr>
        <td class="lbl">Mobile</td>
        <td class="val">' . $mobileNumber . '</td>
      </tr>
      <tr>
        <td class="lbl">Email</td>
        <td class="val">
          <a href="mailto:' . $emailId . '" style="color:#007a8a">' . $emailId . '</a>
        </td>
      </tr>
      <tr>
        <td class="lbl">Location</td>
        <td class="val">' . $city . ', ' . $state . '</td>
      </tr>
      <tr>
        <td class="lbl" style="padding-top:14px">Services</td>
        <td class="val" style="padding-top:14px">
          <span class="svc">' . $svcFormatted . '</span>
        </td>
      </tr>
    </table>
  </div>
  <div class="ftr">
    ARK Canton Enterprises &nbsp;&bull;&nbsp; sales@arkcanton.com
    &nbsp;&bull;&nbsp; arkcanton.com<br>
    <small>Hit Reply to respond directly to this customer</small>
  </div>
</div>
</body></html>';

// ═══════════════════════════════════════════════════════════════════
//  SMTP SEND — native PHP sockets, STARTTLS on port 587
// ═══════════════════════════════════════════════════════════════════
function sendViaSMTP($toAddr, $subject, $htmlBody, $plainBody, $replyTo, $replyName)
{

    $boundary = 'b_' . md5(uniqid());

    // ── Build MIME message ────────────────────────────────────────
    $email  = "Date: "     . date('r')                                      . "\r\n";
    $email .= "From: ARK Canton Website <" . SMTP_USER . ">"                . "\r\n";
    $email .= "To: "       . $toAddr                                         . "\r\n";
    $email .= "Reply-To: " . $replyName . " <" . $replyTo . ">"             . "\r\n";
    $email .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?="        . "\r\n";
    $email .= "MIME-Version: 1.0"                                            . "\r\n";
    $email .= "Content-Type: multipart/alternative; boundary=\"$boundary\""  . "\r\n";
    $email .= "X-Mailer: ARKCanton-PHP-Mailer/1.0"                          . "\r\n";
    $email .= "\r\n";
    $email .= "--$boundary\r\n";
    $email .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $email .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $email .= chunk_split(base64_encode($plainBody)) . "\r\n";
    $email .= "--$boundary\r\n";
    $email .= "Content-Type: text/html; charset=UTF-8\r\n";
    $email .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $email .= chunk_split(base64_encode($htmlBody)) . "\r\n";
    $email .= "--$boundary--\r\n";

    // ── Step 1: open plain TCP socket to port 587 ─────────────────
    $sock = @stream_socket_client(
        'tcp://' . SMTP_HOST . ':' . SMTP_PORT,
        $errno,
        $errstr,
        20
    );

    if (!$sock) {
        return "Cannot connect to Gmail SMTP (" . SMTP_HOST . ":" . SMTP_PORT . ").\n"
            . "Reason: $errstr ($errno)\n"
            . "Fix: Check that XAMPP Apache can reach the internet and Windows "
            . "Firewall / antivirus is not blocking PHP on port 587.";
    }

    stream_set_timeout($sock, 20);

    // Read one full server response (handles multi-line 250-)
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

    // ── Step 2: SMTP greeting ─────────────────────────────────────
    $r = $read();
    if (strpos($r, '220') === false) {
        fclose($sock);
        return "No SMTP greeting. Got: " . trim($r);
    }

    $cmd('EHLO ' . (gethostname() ?: 'localhost'));

    // ── Step 3: STARTTLS ──────────────────────────────────────────
    $r = $cmd('STARTTLS');
    if (strpos($r, '220') === false) {
        fclose($sock);
        return "STARTTLS failed: " . trim($r) . "\n"
            . "Fix: Open C:\\xampp\\php\\php.ini → find ';extension=openssl' "
            . "→ remove the semicolon → restart Apache.";
    }

    // ── Step 4: upgrade socket to TLS ────────────────────────────
    $ok = @stream_socket_enable_crypto(
        $sock,
        true,
        STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
            | STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT
            | STREAM_CRYPTO_METHOD_TLS_CLIENT
    );
    if (!$ok) {
        fclose($sock);
        return "TLS handshake failed.\n"
            . "Fix: Open C:\\xampp\\php\\php.ini → find ';extension=openssl' "
            . "→ remove the semicolon → restart Apache.";
    }

    $cmd('EHLO ' . (gethostname() ?: 'localhost')); // re-greet after TLS

    // ── Step 5: AUTH LOGIN ────────────────────────────────────────
    $cmd('AUTH LOGIN');
    $cmd(base64_encode(SMTP_USER));   // username
    $r = $cmd(base64_encode(SMTP_PASS)); // password (no spaces)

    if (strpos($r, '235') === false) {
        fclose($sock);
        if (strpos($r, '534') !== false || strpos($r, '535') !== false) {
            return "Gmail rejected the App Password (535).\n"
                . "Check that:\n"
                . "1. 2-Step Verification is ON for guru123tg@gmail.com\n"
                . "2. SMTP_PASS is the App Password with NO spaces (16 chars)\n"
                . "3. The App Password was generated for 'Mail'\n"
                . "Go to: myaccount.google.com/apppasswords";
        }
        return "Auth failed. Server replied: " . trim($r);
    }

    // ── Step 6: send the message ──────────────────────────────────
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
    fwrite($sock, $email . "\r\n.\r\n");
    $r = $read(); // expect 250 OK

    $cmd('QUIT');
    fclose($sock);

    if (strpos($r, '250') !== false) {
        return true; // ✅ success
    }

    return "Message rejected by server: " . trim($r);
}

// ── Fire & respond ────────────────────────────────────────────────
$result = sendViaSMTP(
    MAIL_TO,
    $subject,
    $htmlBody,
    $plainBody,
    $emailId,
    $contactPerson
);

ob_clean();

if ($result === true) {
    echo json_encode([
        'status'  => 'success',
        'message' => "Your request has been sent! We'll respond within 24 hours."
    ]);
} else {
    error_log('[send_quote_email.php] SMTP Error: ' . strip_tags($result));
    echo json_encode([
        'status'  => 'error',
        'message' => nl2br(htmlspecialchars($result))
    ]);
}
exit;
