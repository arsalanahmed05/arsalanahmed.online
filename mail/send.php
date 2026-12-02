<?php
/* ==========================================================
   Contact form -> leads to info@arsalanahmed.online

   1. Every lead is saved to a private CSV OUTSIDE public_html
      (domains/arsalanahmed.online/private/leads.csv), so no lead
      is ever lost even if email fails.
   2. Lead email goes to info@arsalanahmed.online (Reply-To = client).
   3. Client gets an automatic "brief received" reply.

   Sending: uses SMTP if private/smtp-config.php exists,
   otherwise Hostinger's built-in PHP mail().
   ========================================================== */

header('Content-Type: application/json');

$to      = 'info@arsalanahmed.online';
$private = dirname(__DIR__, 2) . '/private';   // outside public_html

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => false, 'msg' => 'Invalid request.']);
  exit;
}

// Spam traps: hidden field filled, or form sent too fast (< 3 sec)
$started = (int)($_POST['ts'] ?? 0);
if (!empty($_POST['website']) || ($started && (time() * 1000 - $started) < 3000)) {
  echo json_encode(['ok' => true, 'msg' => 'Thanks! Your brief is in.']);
  exit;
}

function clean($v) {
  return trim(str_replace(["\r", "\n"], ' ', strip_tags($v ?? '')));
}
function e($v) {
  return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$name     = clean($_POST['name'] ?? '');
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$company  = clean($_POST['company'] ?? '');
$market   = clean($_POST['market'] ?? '');
$message  = trim(strip_tags($_POST['message'] ?? ''));
$services = isset($_POST['services']) && is_array($_POST['services'])
  ? implode(', ', array_map('clean', $_POST['services']))
  : 'Not selected';

if ($name === '' || !$email || $message === '') {
  echo json_encode(['ok' => false, 'msg' => 'Please fill in your name, a valid email and project details.']);
  exit;
}

$when = date('Y-m-d H:i');
$ip   = $_SERVER['REMOTE_ADDR'] ?? '';

/* ---------- 1. save lead (private CSV) ---------- */
if (!is_dir($private)) { @mkdir($private, 0750, true); }
$csv = "$private/leads.csv";
$new = !file_exists($csv);
$saved = false;
if ($fh = @fopen($csv, 'a')) {
  if ($new) fputcsv($fh, ['Date', 'Name', 'Email', 'Company', 'Market', 'Services', 'Message', 'IP']);
  fputcsv($fh, [$when, $name, $email, $company, $market, $services, $message, $ip]);
  fclose($fh);
  $saved = true;
}

/* ---------- 2. lead email to info@ ---------- */
$subject = "New lead: $name" . ($company ? " ($company)" : '') . " - $services";
$row = function ($k, $v) {
  return "<tr><td style=\"padding:10px 14px;color:#777;width:130px;border-bottom:1px solid #eee\">$k</td>"
       . "<td style=\"padding:10px 14px;color:#111;border-bottom:1px solid #eee\">$v</td></tr>";
};
$leadHtml = '<div style="font-family:Arial,sans-serif;max-width:620px;margin:auto">'
  . '<div style="background:#0b0b0b;color:#efefec;padding:22px 24px;font-size:20px;font-weight:bold">New lead from arsalanahmed.online</div>'
  . '<table style="width:100%;border-collapse:collapse;font-size:15px">'
  . $row('Name', e($name))
  . $row('Email', '<a href="mailto:' . e($email) . '">' . e($email) . '</a>')
  . $row('Company', e($company ?: '-'))
  . $row('Market', e($market))
  . $row('Services', e($services))
  . $row('Received', e($when))
  . '</table>'
  . '<div style="padding:18px 14px;font-size:15px;line-height:1.6;color:#111"><b>Project details</b><br>' . nl2br(e($message)) . '</div>'
  . '<div style="padding:12px 14px;color:#888;font-size:12px">Hit Reply to answer the client directly.</div></div>';

/* ---------- 3. auto-reply to client ---------- */
$first = e(explode(' ', $name)[0]);
$replySubject = 'Thanks ' . explode(' ', $name)[0] . ', your brief is in';
$replyHtml = '<div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;color:#111;font-size:15px;line-height:1.6">'
  . "<p>Hi $first,</p>"
  . '<p>Thanks for reaching out. I have received your project brief and will get back to you with next steps soon.</p>'
  . '<p style="color:#666">Your request: ' . e($services) . ' &middot; ' . e($market) . '</p>'
  . '<p>Best regards,<br><b>Arsalan Ahmed</b><br>Global Sourcing &amp; Supply Chain Partner<br>'
  . '<a href="https://arsalanahmed.online">arsalanahmed.online</a> &middot; info@arsalanahmed.online</p>'
  . '<p style="color:#999;font-size:12px">Source it. Make it. Ship it. Sell it.</p></div>';

/* ---------- send ---------- */
$smtpFile = "$private/smtp-config.php";
if (file_exists($smtpFile)) {
  require __DIR__ . '/smtp.php';
  $cfg  = require $smtpFile;
  $sent = smtp_send($cfg, $to, $subject, $leadHtml, $email, $name);
  smtp_send($cfg, $email, $replySubject, $replyHtml, $to, 'Arsalan Ahmed');
} else {
  $h  = "From: Arsalan Ahmed <$to>\r\nMIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n";
  $sent = @mail($to, $subject, $leadHtml, $h . "Reply-To: $name <$email>\r\n");
  @mail($email, $replySubject, $replyHtml, $h . "Reply-To: $to\r\n");
}

echo json_encode(($saved || $sent)
  ? ['ok' => true,  'msg' => 'Thanks! Your brief is in. I will get back to you soon.']
  : ['ok' => false, 'msg' => 'Could not send right now. Please email info@arsalanahmed.online directly.']);
