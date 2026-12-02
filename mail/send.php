<?php
/* ==========================================================
   Contact form handler -> info@arsalanahmed.online
   Uses PHP mail() (works on most cPanel hosting).
   Returns JSON for the fetch() call in main.js.
   ========================================================== */

header('Content-Type: application/json');

$to = 'info@arsalanahmed.online';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => false, 'msg' => 'Invalid request.']);
  exit;
}

// Honeypot: bots fill this hidden field
if (!empty($_POST['website'])) {
  echo json_encode(['ok' => true, 'msg' => 'Thanks!']);
  exit;
}

function clean($v) {
  return trim(str_replace(["\r", "\n"], ' ', strip_tags($v ?? '')));
}

$name    = clean($_POST['name'] ?? '');
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$company = clean($_POST['company'] ?? '');
$market  = clean($_POST['market'] ?? '');
$message = trim(strip_tags($_POST['message'] ?? ''));
$services = isset($_POST['services']) && is_array($_POST['services'])
  ? implode(', ', array_map('clean', $_POST['services']))
  : 'Not selected';

if ($name === '' || !$email || $message === '') {
  echo json_encode(['ok' => false, 'msg' => 'Please fill in your name, a valid email and project details.']);
  exit;
}

$subject = "New project brief from $name";
$body  = "Name: $name\n";
$body .= "Email: $email\n";
$body .= "Company: $company\n";
$body .= "Market: $market\n";
$body .= "Services: $services\n\n";
$body .= "Message:\n$message\n";

$headers  = "From: Arsalan Ahmed Website <info@arsalanahmed.online>\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = @mail($to, $subject, $body, $headers);

echo json_encode($sent
  ? ['ok' => true,  'msg' => 'Thanks! Your brief is in. I will get back to you soon.']
  : ['ok' => false, 'msg' => 'Could not send right now. Please email info@arsalanahmed.online directly.']);
