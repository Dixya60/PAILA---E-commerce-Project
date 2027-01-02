<?php
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function sendWelcomeEmail($to) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ce6b06d5dacf9b';
        $mail->Password   = '785febb8aac928';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 2525;

        $mail->setFrom('pailastore0@gmail.com', 'PAILA');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to PAILA !';
        $mail->Body = '
        <div style="max-width:500px;margin:auto;font-family:Arial,sans-serif;border:1px solid #eee;">
          <div style="background:#6b2e2e;color:#fff;padding:25px;text-align:center;">
            <h1 style="margin:0;">PAILA</h1><p style="margin:5px 0 0;">Find Your Sole</p>
          </div>
          <div style="padding:25px;text-align:center;color:#444;">
            <h2>Welcome!</h2>
            <p>Thank you for subscribing. You will hear about our new arrivals and offers.</p>
          </div>
        </div>';
        $mail->AltBody = 'Welcome to PAILA! Thank you for subscribing.';

        return $mail->send();
    } catch (Exception $e) {
        error_log($mail->ErrorInfo);
        return false;
    }
}