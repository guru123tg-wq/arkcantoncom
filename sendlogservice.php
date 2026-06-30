<?php
// ═══════════════════════════════════════════════════════════════════
//  sendlogservice.php
//  ✅ Works on XAMPP localhost — Gmail SMTP via STARTTLS (port 587)
//  ✅ Zero external libraries — all built into PHP
//  ✅ Saves ticket data to tickets.json for tracking
//  ✅ Sends ticket details to guru123tg@gmail.com
//  ✅ Sends confirmation email to the customer
// ═══════════════════════════════════════════════════════════════════
  //sales@arkcanton.com  === gtzq zyoi ixsv brvv

  
define('SMTP_HOST',   'smtp.gmail.com');
define('SMTP_PORT',   587);
define('SMTP_USER',   'guru123tg@gmail.com');   // ← your Gmail (sends FROM)
define('SMTP_PASS',   'zifognhbmcvdswgb');      // ← App Password, NO spaces
define('MAIL_TO',     'guru123tg@gmail.com');   // ← where ticket alerts go

// Path to the JSON file that stores all tickets for tracking
define('TICKETS_FILE', __DIR__ . '/tickets.json');

// ── Suppress any stray output ────────────────────────────────────
ob_start();

// ── Catch PHP errors gracefully ──────────────────────────────────
set_error_handler(function ($no, $str) {
  ob_clean();
  session_start();
  $_SESSION['ticket_error'] = "PHP Error: $str";
  header('Location: log_service.php');
  exit;
});
set_exception_handler(function ($e) {
  ob_clean();
  session_start();
  $_SESSION['ticket_error'] = $e->getMessage();
  header('Location: log_service.php');
  exit;
});

// ── Only accept POST ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit_ticket'])) {
  header('Location: log_service.php');
  exit;
}

// ── Sanitise ─────────────────────────────────────────────────────
function clean($v)
{
  return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8');
}

$segment     = clean($_POST['segment']     ?? '');
$name        = clean($_POST['name']        ?? '');
$phone       = clean($_POST['phone']       ?? '');
$email       = clean($_POST['email']       ?? '');
$address     = clean($_POST['address']     ?? '');
$brand       = clean($_POST['brand']       ?? '');
$model       = clean($_POST['model']       ?? '');
$serial      = clean($_POST['serial']      ?? '');
$description = clean($_POST['description'] ?? '');
$remarks     = clean($_POST['remarks']     ?? '');

// ── Validate ──────────────────────────────────────────────────────
$missing = [];
if (!$segment)     $missing[] = 'Service Segment';
if (!$name)        $missing[] = 'Contact Name';
if (!$phone)       $missing[] = 'Phone Number';
if (!$email)       $missing[] = 'Email Address';
if (!$address)     $missing[] = 'Location / Address';
if (!$brand)       $missing[] = 'Brand';
if (!$model)       $missing[] = 'Product Model';
if (!$serial)      $missing[] = 'Serial Number';
if (!$description) $missing[] = 'Issue Description';

if (!empty($missing)) {
  session_start();
  $_SESSION['ticket_error'] = 'Please fill in: ' . implode(', ', $missing) . '.';
  header('Location: log_service.php');
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  session_start();
  $_SESSION['ticket_error'] = 'Please enter a valid email address.';
  header('Location: log_service.php');
  exit;
}

// ── Generate Ticket ID ────────────────────────────────────────────
$segCode  = strtoupper(substr(preg_replace('/[^A-Z]/i', '', $segment), 0, 3));
$ticketId = 'ACE/' . $segCode . '/TCID' . strtoupper(substr(md5(uniqid()), 0, 6));
$nowTs    = time();
$now      = date('d-M-Y  H:i', $nowTs) . ' IST';

// ── Build WhatsApp URL ────────────────────────────────────────────
$waText = urlencode(
  "New Service Ticket - Ark Canton\n\n"
    . "Ticket ID: $ticketId\n"
    . "Logged: $now\n\n"
    . "Name: $name\n"
    . "Phone: $phone\n"
    . "Email: $email\n"
    . "Address: $address\n\n"
    . "Brand: $brand\n"
    . "Model: $model\n"
    . "Serial: $serial\n"
    . "Segment: $segment\n\n"
    . "Issue:\n$description\n\n"
    . "Remarks: $remarks"
);
$whatsappUrl = "https://wa.me/919092474751?text=$waText";

// ════════════════════════════════════════════════════════════
//  SAVE TICKET TO JSON FILE FOR TRACKING
//  Each ticket is stored with a 4-step workflow:
//   Step 1: Ticket Received      (auto-set on creation)
//   Step 2: Engineer Assigned    (admin updates manually or via admin panel)
//   Step 3: Work In Progress     (admin updates)
//   Step 4: Resolved / Closed   (admin updates)
// ════════════════════════════════════════════════════════════
$ticketData = [
  'id'          => $ticketId,
  'created_at'  => $nowTs,
  'created_str' => $now,
  'segment'     => $segment,
  'name'        => $name,
  'phone'       => $phone,
  'email'       => $email,
  'address'     => $address,
  'brand'       => $brand,
  'model'       => $model,
  'serial'      => $serial,
  'description' => $description,
  'remarks'     => $remarks,
  // Tracking workflow — steps are updated by admin
  'current_step' => 1,   // 1 = Received, 2 = Assigned, 3 = In Progress, 4 = Resolved
  'steps' => [
    [
      'step'        => 1,
      'title'       => 'Ticket Received',
      'description' => 'Your service request has been registered and is being reviewed by our team.',
      'status'      => 'done',      // done | active | pending
      'timestamp'   => $nowTs,
      'timestamp_str' => $now,
      'engineer'    => ''
    ],
    [
      'step'        => 2,
      'title'       => 'Engineer Assigned',
      'description' => 'A certified engineer will be assigned based on your service segment and location.',
      'status'      => 'pending',
      'timestamp'   => null,
      'timestamp_str' => '',
      'engineer'    => ''
    ],
    [
      'step'        => 3,
      'title'       => 'Work In Progress',
      'description' => 'The assigned engineer is actively working on resolving your issue.',
      'status'      => 'pending',
      'timestamp'   => null,
      'timestamp_str' => '',
      'engineer'    => ''
    ],
    [
      'step'        => 4,
      'title'       => 'Issue Resolved',
      'description' => 'Your issue has been resolved. A closure report will be sent to your email.',
      'status'      => 'pending',
      'timestamp'   => null,
      'timestamp_str' => '',
      'engineer'    => ''
    ]
  ]
];

// Load existing tickets, append, save
$allTickets = [];
if (file_exists(TICKETS_FILE)) {
  $raw = file_get_contents(TICKETS_FILE);
  if ($raw) {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
      $allTickets = $decoded;
    }
  }
}
$allTickets[$ticketId] = $ticketData;
file_put_contents(TICKETS_FILE, json_encode($allTickets, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

// ── Build plain-text body (ticket alert to admin) ─────────────────
$plainAdmin =
  "ARK Canton — New Service Ticket\n"
  . str_repeat('-', 46) . "\n"
  . "Ticket ID  : $ticketId\n"
  . "Logged     : $now\n"
  . str_repeat('-', 46) . "\n"
  . "Name       : $name\n"
  . "Phone      : $phone\n"
  . "Email      : $email\n"
  . "Address    : $address\n"
  . str_repeat('-', 46) . "\n"
  . "Segment    : $segment\n"
  . "Brand      : $brand\n"
  . "Model      : $model\n"
  . "Serial     : $serial\n"
  . str_repeat('-', 46) . "\n"
  . "Issue      :\n$description\n\n"
  . "Remarks    : $remarks\n"
  . str_repeat('-', 46) . "\n"
  . "Reply to customer: $email";

// ── Build HTML body (ticket alert to admin) ───────────────────────
$htmlAdmin = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<style>
  body{margin:0;padding:0;background:#f0f2f5;font-family:Arial,sans-serif;color:#0d1520}
  .wrap{max-width:640px;margin:28px auto;background:#fff;border-radius:14px;
        overflow:hidden;box-shadow:0 4px 28px rgba(0,0,0,.10)}
  .hdr{background:linear-gradient(135deg,#006070,#00b3a9);padding:28px 36px}
  .hdr h1{color:#fff;margin:0 0 5px;font-size:1.2rem;font-weight:700}
  .hdr p{color:rgba(255,255,255,.65);margin:0;font-size:.82rem}
  .tid{display:inline-block;background:rgba(255,255,255,.18);border:1px solid
       rgba(255,255,255,.32);border-radius:100px;padding:5px 16px;
       font-size:.88rem;font-weight:700;color:#fff;margin-top:10px;
       letter-spacing:.04em}
  .sec{padding:20px 36px 0}
  .sec-title{font-size:.68rem;font-weight:700;text-transform:uppercase;
             letter-spacing:.12em;color:#00a899;margin:0 0 10px;
             padding-bottom:7px;border-bottom:1px solid #e8f4f3}
  table{width:100%;border-collapse:collapse}
  td{padding:9px 0;border-bottom:1px solid #f0f6f8;font-size:.88rem;vertical-align:top}
  td:last-child{border-bottom:none}
  .lbl{width:130px;color:#637585;font-size:.75rem;font-weight:700;
       text-transform:uppercase;letter-spacing:.04em;padding-right:12px}
  .val{color:#0d1520;line-height:1.5}
  .issue-box{background:#f4f9fb;border:1px solid rgba(0,179,169,.2);border-radius:8px;
             padding:12px 15px;color:#0d1520;font-size:.88rem;line-height:1.65;
             margin-top:6px}
  .ftr{background:#f0f2f5;padding:14px 36px;font-size:.73rem;
       color:#8a9baa;text-align:center;border-top:1px solid #e5eef3;margin-top:22px}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr">
    <h1>&#128203; New Service Ticket</h1>
    <p>Submitted via arkcanton.com &nbsp;&bull;&nbsp; ' . $now . '</p>
    <div class="tid">' . $ticketId . '</div>
  </div>
  <div class="sec" style="padding-top:24px">
    <div class="sec-title">Contact Information</div>
    <table>
      <tr><td class="lbl">Name</td><td class="val">' . $name . '</td></tr>
      <tr><td class="lbl">Phone</td><td class="val">' . $phone . '</td></tr>
      <tr><td class="lbl">Email</td>
          <td class="val"><a href="mailto:' . $email . '" style="color:#007a8a">' . $email . '</a></td></tr>
      <tr><td class="lbl">Address</td><td class="val">' . nl2br($address) . '</td></tr>
    </table>
  </div>
  <div class="sec" style="padding-top:18px">
    <div class="sec-title">Asset Details</div>
    <table>
      <tr><td class="lbl">Segment</td><td class="val">' . $segment . '</td></tr>
      <tr><td class="lbl">Brand</td><td class="val">' . $brand . '</td></tr>
      <tr><td class="lbl">Model</td><td class="val">' . $model . '</td></tr>
      <tr><td class="lbl">Serial No.</td><td class="val">' . $serial . '</td></tr>
    </table>
  </div>
  <div class="sec" style="padding-top:18px;padding-bottom:24px">
    <div class="sec-title">Issue Details</div>
    <div class="issue-box">' . nl2br($description) . '</div>
    ' . ($remarks ? '<div style="margin-top:10px;font-size:.82rem;color:#637585"><strong>Remarks:</strong> ' . $remarks . '</div>' : '') . '
  </div>
  <div class="ftr">
    ARK Canton Enterprises &nbsp;&bull;&nbsp; sales@arkcanton.com
    &nbsp;&bull;&nbsp; +91 9092474751<br>
    <small>Reply to this email to respond directly to the customer</small>
  </div>
</div>
</body></html>';

// ── Build confirmation email (to customer) ────────────────────────
$plainCustomer =
  "Dear $name,\n\n"
  . "Your service ticket has been registered successfully.\n\n"
  . "Ticket ID  : $ticketId\n"
  . "Logged     : $now\n\n"
  . "Our engineer will contact you within the SLA window.\n"
  . "Keep this Ticket ID for any follow-up communication.\n"
  . "You can track your ticket at: https://www.arkcanton.com/log_service.php\n\n"
  . "ARK Canton Support\n"
  . "Phone: +91 9092474751\n"
  . "Email: support@arkcanton.com\n"
  . "https://www.arkcanton.com";

$htmlCustomer = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8">
<style>
  body{margin:0;padding:0;background:#f0f2f5;font-family:Arial,sans-serif;color:#0d1520}
  .wrap{max-width:600px;margin:28px auto;background:#fff;border-radius:14px;
        overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.09)}
  .hdr{background:linear-gradient(135deg,#006070,#00b3a9);padding:30px 36px;text-align:center}
  .hdr h1{color:#fff;margin:0 0 6px;font-size:1.25rem;font-weight:700}
  .hdr p{color:rgba(255,255,255,.7);margin:0;font-size:.85rem}
  .body{padding:30px 36px}
  .tid-box{background:linear-gradient(135deg,#f4f9fb,#eef5f7);
           border:1.5px solid rgba(0,179,169,.22);border-radius:12px;
           padding:16px 20px;margin:18px 0;text-align:center}
  .tid-label{font-size:.68rem;font-weight:700;text-transform:uppercase;
             letter-spacing:.1em;color:#637585;margin-bottom:6px}
  .tid-value{font-size:1.1rem;font-weight:700;color:#006070;
             letter-spacing:.05em;font-family:monospace}
  .msg{font-size:.9rem;line-height:1.72;color:#4a5568;margin-bottom:16px}
  .steps{background:#f8fbfc;border-radius:10px;padding:16px 20px;margin:18px 0}
  .step{display:flex;gap:12px;align-items:flex-start;font-size:.85rem;
        color:#4a5568;padding:6px 0}
  .step-num{width:22px;height:22px;border-radius:50%;background:linear-gradient(135deg,#006070,#00b3a9);
            color:#fff;font-size:.7rem;font-weight:700;display:inline-flex;
            align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
  .track-btn{display:inline-block;background:linear-gradient(135deg,#006070,#00b3a9);
             color:#fff;text-decoration:none;border-radius:8px;padding:12px 24px;
             font-weight:700;font-size:.88rem;margin:8px 0 16px;letter-spacing:.03em}
  .ftr{background:#f0f2f5;padding:14px 36px;font-size:.74rem;
       color:#8a9baa;text-align:center;border-top:1px solid #e5eef3}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr">
    <h1>&#10003; Ticket Registered!</h1>
    <p>Your service request has been received — ARK Canton Support</p>
  </div>
  <div class="body">
    <p class="msg">Dear <strong>' . $name . '</strong>,<br><br>
    Thank you for contacting ARK Canton Enterprises. Your service ticket has been
    successfully registered and assigned to our support team.</p>
    <div class="tid-box">
      <div class="tid-label">Your Ticket ID</div>
      <div class="tid-value">' . $ticketId . '</div>
    </div>
    <p class="msg">Please save this Ticket ID. Use it to track your request live on our website.</p>
    <div style="text-align:center">
      <a href="http://localhost/_public_html/log_service.php" class="track-btn">&#128269; Track My Ticket</a>
    </div>
    <div class="steps">
      <div class="step">
        <span class="step-num">1</span>
        <span><strong>Ticket Received</strong> — Already done &#10003;</span>
      </div>
      <div class="step">
        <span class="step-num">2</span>
        <span>Engineer assigned based on your service segment.</span>
      </div>
      <div class="step">
        <span class="step-num">3</span>
        <span>Engineer contacts you on <strong>' . $phone . '</strong> and begins work.</span>
      </div>
      <div class="step">
        <span class="step-num">4</span>
        <span>Issue resolved. Closure confirmation sent to your email.</span>
      </div>
    </div>
    <p class="msg" style="margin-bottom:4px">For urgent support, reach us directly:</p>
    <p class="msg">
      &#128222; <a href="tel:+919092474751" style="color:#007a8a">+91 9092474751</a><br>
      &#128172; <a href="https://wa.me/919092474751" style="color:#007a8a">WhatsApp Support</a>
    </p>
  </div>
  <div class="ftr">
    ARK Canton Enterprises &nbsp;&bull;&nbsp; support@arkcanton.com<br>
    <a href="https://www.arkcanton.com" style="color:#007a8a">www.arkcanton.com</a>
  </div>
</div>
</body></html>';

// ═══════════════════════════════════════════════════════════════════
//  SMTP SEND FUNCTION — native PHP sockets, STARTTLS port 587
// ═══════════════════════════════════════════════════════════════════
function sendViaSMTP($toAddr, $fromName, $replyTo, $replyName, $subject, $html, $plain)
{
  $boundary = 'b_' . md5(uniqid());
  $msg  = "Date: "     . date('r')                                          . "\r\n";
  $msg .= "From: $fromName <" . SMTP_USER . ">"                             . "\r\n";
  $msg .= "To: $toAddr"                                                     . "\r\n";
  $msg .= "Reply-To: $replyName <$replyTo>"                                 . "\r\n";
  $msg .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?="           . "\r\n";
  $msg .= "MIME-Version: 1.0"                                               . "\r\n";
  $msg .= "Content-Type: multipart/alternative; boundary=\"$boundary\""     . "\r\n";
  $msg .= "X-Mailer: ARKCanton-Ticket-Mailer/1.0"                          . "\r\n";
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

  $sock = @stream_socket_client('tcp://' . SMTP_HOST . ':' . SMTP_PORT, $errno, $errstr, 20);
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

  $r = $read();
  if (strpos($r, '220') === false) {
    fclose($sock);
    return "No SMTP greeting. Got: " . trim($r);
  }

  $cmd('EHLO ' . (gethostname() ?: 'localhost'));

  $r = $cmd('STARTTLS');
  if (strpos($r, '220') === false) {
    fclose($sock);
    return "STARTTLS failed: " . trim($r);
  }

  $ok = @stream_socket_enable_crypto(
    $sock,
    true,
    STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT | STREAM_CRYPTO_METHOD_TLS_CLIENT
  );
  if (!$ok) {
    fclose($sock);
    return "TLS handshake failed. Enable openssl in php.ini.";
  }

  $cmd('EHLO ' . (gethostname() ?: 'localhost'));
  $cmd('AUTH LOGIN');
  $cmd(base64_encode(SMTP_USER));
  $r = $cmd(base64_encode(SMTP_PASS));

  if (strpos($r, '235') === false) {
    fclose($sock);
    return "Auth failed: " . trim($r) . " — check your Gmail App Password.";
  }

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

// ── Send ticket alert to admin ────────────────────────────────────
$r1 = sendViaSMTP(
  MAIL_TO,
  'ARK Canton Service Desk',
  $email,
  $name,
  "New Service Ticket: $ticketId — $name",
  $htmlAdmin,
  $plainAdmin
);

// ── Send confirmation to customer ─────────────────────────────────
$r2 = sendViaSMTP(
  $email,
  'ARK Canton Support',
  'support@arkcanton.com',
  'ARK Canton Support',
  "Your Service Request — $ticketId | Ark Canton",
  $htmlCustomer,
  $plainCustomer
);

if ($r1 !== true) error_log('[sendlogservice.php] Admin email error: ' . $r1);
if ($r2 !== true) error_log('[sendlogservice.php] Customer email error: ' . $r2);

if ($r1 !== true && $r2 !== true) {
  session_start();
  $_SESSION['ticket_error'] = strip_tags($r1);
  header('Location: log_service.php');
  exit;
}

// ── Success ───────────────────────────────────────────────────────
session_start();
$_SESSION['ticket_success'] = true;
$_SESSION['ticket_id']      = $ticketId;
$_SESSION['ticket_email']   = $email;
$_SESSION['ticket_wa_url']  = $whatsappUrl;
header('Location: log_service.php');
exit;
