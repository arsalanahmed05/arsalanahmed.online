<?php
/* ==========================================================
   Tiny SMTP sender (no library needed).
   Used only when the private SMTP config file exists.
   ========================================================== */

function smtp_send($cfg, $to, $subject, $html, $replyTo = '', $replyName = '') {
  $host = ($cfg['port'] == 465 ? 'ssl://' : '') . $cfg['host'];
  $fp = @stream_socket_client("$host:{$cfg['port']}", $errno, $errstr, 15);
  if (!$fp) return false;

  $read = function () use ($fp) {
    $data = '';
    while ($line = fgets($fp, 515)) {
      $data .= $line;
      if (isset($line[3]) && $line[3] === ' ') break;
    }
    return $data;
  };
  $cmd = function ($c, $ok) use ($fp, $read) {
    fwrite($fp, $c . "\r\n");
    $r = $read();
    return strpos($r, (string)$ok) === 0;
  };

  $read();
  if (!$cmd('EHLO arsalanahmed.online', 250)) return false;
  if (!$cmd('AUTH LOGIN', 334)) return false;
  if (!$cmd(base64_encode($cfg['user']), 334)) return false;
  if (!$cmd(base64_encode($cfg['pass']), 235)) return false;
  if (!$cmd("MAIL FROM:<{$cfg['user']}>", 250)) return false;
  if (!$cmd("RCPT TO:<$to>", 250)) return false;
  if (!$cmd('DATA', 354)) return false;

  $headers  = "From: Arsalan Ahmed <{$cfg['user']}>\r\n";
  $headers .= "To: <$to>\r\n";
  if ($replyTo) $headers .= "Reply-To: " . ($replyName ? "\"$replyName\" " : '') . "<$replyTo>\r\n";
  $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
  $headers .= "Date: " . date('r') . "\r\n";
  $headers .= "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
  $headers .= "Content-Transfer-Encoding: base64\r\n";

  $body = chunk_split(base64_encode($html));
  if (!$cmd($headers . "\r\n" . $body . "\r\n.", 250)) return false;
  $cmd('QUIT', 221);
  fclose($fp);
  return true;
}
