<?php
/* Mail sender — uses the real PHPMailer library (vendored under api/vendor/phpmailer/,
   no Composer needed) for actual SMTP delivery.

   MAIL_TRANSPORT in config.php chooses the mode:
     'smtp' — real delivery via PHPMailer, using the MAIL_SMTP_* settings (recommended)
     'log'  — writes to the mail_log table only, sends nothing (local testing only)

   Every attempt is recorded in mail_log for troubleshooting. That table stores the
   generated message body, which is necessary for support, but no HTTP endpoint
   returns that body to anyone — not even HR (see the mail-log API route) — and no
   OTP code is ever included in an API response under any circumstance. */

// Loaded defensively: if any of these three files did not survive the upload
// (PHPMailer.php is ~200KB and some File Manager tools silently truncate large
// files), this reports a clear, specific error instead of a fatal crash that
// would otherwise take down the entire request.
define('PHPMAILER_AVAILABLE',
  file_exists(__DIR__ . '/vendor/phpmailer/Exception.php') &&
  file_exists(__DIR__ . '/vendor/phpmailer/PHPMailer.php') &&
  file_exists(__DIR__ . '/vendor/phpmailer/SMTP.php')
);
if(PHPMAILER_AVAILABLE){
  require_once __DIR__ . '/vendor/phpmailer/Exception.php';
  require_once __DIR__ . '/vendor/phpmailer/PHPMailer.php';
  require_once __DIR__ . '/vendor/phpmailer/SMTP.php';
  if(class_exists('PHPMailer\\PHPMailer\\PHPMailer')){
    class_alias('PHPMailer\\PHPMailer\\PHPMailer', 'FDV_PHPMailer');
    class_alias('PHPMailer\\PHPMailer\\Exception', 'FDV_PHPMailerException');
  }
}

function logMail($to, $subject, $body, $sent, $error = null){
  try{
    db()->prepare("INSERT INTO mail_log (ts, to_email, subject, body, sent, error) VALUES (?,?,?,?,?,?)")
        ->execute([nowMs(), $to, $subject, $body, $sent ? 1 : 0, $error]);
  }catch(Throwable $e){ /* logging must never block a request */ }
}

function sendMail($to, $subject, $bodyText){
  $transport = defined('MAIL_TRANSPORT') ? MAIL_TRANSPORT : 'log';

  if($transport === 'log'){
    logMail($to, $subject, $bodyText, true);
    return true;
  }

  if(!PHPMAILER_AVAILABLE || !class_exists('FDV_PHPMailer')){
    // The library did not load — almost always an incomplete upload of
    // api/vendor/phpmailer/. Reported clearly instead of crashing the request.
    logMail($to, $subject, $bodyText, false,
      'PHPMailer library not found under api/vendor/phpmailer/ — check all three files (PHPMailer.php, SMTP.php, Exception.php) uploaded completely.');
    return false;
  }

  // 'smtp' — real delivery via PHPMailer
  $mail = new FDV_PHPMailer(true);
  try{
    $mail->isSMTP();
    $mail->Host       = MAIL_SMTP_HOST;
    $mail->Port       = MAIL_SMTP_PORT;
    $mail->SMTPAuth   = (bool)MAIL_SMTP_USER;
    $mail->Username   = MAIL_SMTP_USER;
    $mail->Password   = MAIL_SMTP_PASS;
    $mail->CharSet    = 'UTF-8';
    $mail->Timeout    = 12;
    $mail->SMTPAutoTLS = true;
    if(MAIL_SMTP_SECURE === 'ssl'){
      $mail->SMTPSecure = FDV_PHPMailer::ENCRYPTION_SMTPS;
    } elseif(MAIL_SMTP_SECURE === 'tls'){
      $mail->SMTPSecure = FDV_PHPMailer::ENCRYPTION_STARTTLS;
    } else {
      $mail->SMTPAutoTLS = false;
    }

    $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body    = $bodyText;
    $mail->isHTML(false);

    $mail->send();
    logMail($to, $subject, $bodyText, true);
    return true;
  }catch(FDV_PHPMailerException $e){
    logMail($to, $subject, $bodyText, false, $mail->ErrorInfo ?: $e->getMessage());
    return false;
  }catch(Throwable $e){
    logMail($to, $subject, $bodyText, false, $e->getMessage());
    return false;
  }
}
