<?php
/**
 * Contact Form Mail Handler — Bill Onyoni Portfolio
 * Uses PHPMailer (bundled) via SMTP (Gmail/any provider)
 *
 * ─────────────────────────────────────────────
 * SETUP INSTRUCTIONS:
 * 1. Fill in SMTP credentials below
 * 2. For Gmail: enable 2FA → generate App Password
 *    → https://myaccount.google.com/apppasswords
 * 3. Make sure PHPMailer/ folder is in same dir
 * ─────────────────────────────────────────────
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ── Load PHPMailer ──────────────────────────────────────────
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

// ── Only accept POST ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// ── Sanitize & validate inputs ──────────────────────────────
$name    = trim(strip_tags($_POST['name']    ?? ''));
$email   = trim(strip_tags($_POST['email']   ?? ''));
$subject = trim(strip_tags($_POST['subject'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));

$errors = [];
if (empty($name))    $errors[] = 'Name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($subject)) $errors[] = 'Subject is required.';
if (empty($message)) $errors[] = 'Message is required.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ══════════════════════════════════════════════════════════════
//  ⚙️  SMTP CONFIGURATION  — edit these values
// ══════════════════════════════════════════════════════════════
define('SMTP_HOST',     'smtp.gmail.com');       // e.g. smtp.gmail.com | smtp.zoho.com
define('SMTP_USERNAME', 'billonyoni@gmail.com'); // ← your Gmail / SMTP login
define('SMTP_PASSWORD', 'evvvrnletmdpgizl');    // ← Gmail App Password (16 chars, no spaces)
define('SMTP_PORT',     587);                    // 587 = TLS | 465 = SSL
define('SMTP_SECURE',   'tls');                  // 'tls' or 'ssl'
define('MAIL_TO',       'billonyoni@gmail.com');// ← where you want to receive messages
define('MAIL_FROM',     'billonyoni@gmail.com'); // ← must match SMTP_USERNAME for Gmail
define('MAIL_FROM_NAME','Bill Onyoni Portfolio');
// ══════════════════════════════════════════════════════════════

// ── Build and send email ────────────────────────────────────
$mail = new PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    // From / To
    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress(MAIL_TO, 'Bill Onyoni');
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "Portfolio Contact: {$subject}";

    // HTML email body
    $mail->Body = <<<HTML
    <!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8">
    <style>
      body{font-family:'Segoe UI',Arial,sans-serif;background:#050a10;margin:0;padding:0}
      .wrap{max-width:580px;margin:32px auto;background:#0d1a2e;border:1px solid rgba(0,229,255,.2);border-radius:10px;overflow:hidden}
      .header{background:linear-gradient(135deg,#0a1220,#0d2040);padding:28px 32px;border-bottom:2px solid #00e5ff}
      .header h1{margin:0;font-size:1.4rem;color:#00e5ff;letter-spacing:2px;font-family:monospace}
      .header p{margin:4px 0 0;color:#7a98b8;font-size:.82rem;font-family:monospace;letter-spacing:1px}
      .body{padding:28px 32px}
      .field{margin-bottom:20px}
      .label{font-family:monospace;font-size:.68rem;color:#00e5ff;letter-spacing:2px;text-transform:uppercase;display:block;margin-bottom:5px}
      .value{color:#e8f4fd;font-size:.95rem;line-height:1.6;background:rgba(0,229,255,.04);border:1px solid rgba(0,229,255,.12);padding:10px 14px;border-radius:5px}
      .msg-value{white-space:pre-wrap;min-height:80px}
      .footer{border-top:1px solid rgba(255,255,255,.06);padding:16px 32px;text-align:center}
      .footer p{color:#7a98b8;font-size:.72rem;font-family:monospace;margin:0;letter-spacing:1px}
      .footer span{color:#00e5ff}
    </style>
    </head>
    <body>
    <div class="wrap">
      <div class="header">
        <h1>// New Message</h1>
        <p>via bill.dev portfolio contact form</p>
      </div>
      <div class="body">
        <div class="field"><span class="label">From</span><div class="value">{$name}</div></div>
        <div class="field"><span class="label">Email</span><div class="value">{$email}</div></div>
        <div class="field"><span class="label">Subject</span><div class="value">{$subject}</div></div>
        <div class="field"><span class="label">Message</span><div class="value msg-value">{$message}</div></div>
      </div>
      <div class="footer"><p>Sent from <span>bill.dev</span> · Bill Onyoni Portfolio · {$_SERVER['SERVER_NAME']}</p></div>
    </div>
    </body></html>
    HTML;

    // Plain-text fallback
    $mail->AltBody = "New message from: {$name} <{$email}>\n\nSubject: {$subject}\n\n{$message}";

    // Prepare headers & body for the built-in mailer
    $mail->uniqueid  = md5(uniqid((string)mt_rand(), true));
    $mail->boundary  = [];
    $mail->MIMEHeader= $mail->createHeader();
    $mail->MIMEBody  = $mail->createBody();

    $sent = $mail->postSend();

    if ($sent) {
        echo json_encode(['success' => true, 'message' => "Thanks {$name}! Your message was sent. I'll reply within 24 hours."]);
    } else {
        throw new \Exception($mail->ErrorInfo ?: 'Send failed — check SMTP config.');
    }

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Mail error: ' . $e->getMessage()
    ]);
}
