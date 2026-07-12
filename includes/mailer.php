<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__.'/../vendor/autoload.php';

function send_verification_email(string $email, string $name, string $url, string $accountType = 'customer'): bool
{
    $configPath = __DIR__.'/../config/mail.local.php';
    if (!is_file($configPath)) {
        error_log('Mail configuration missing: config/mail.local.php');
        return false;
    }

    $config = require $configPath;
    $requiredKeys = ['host', 'port', 'username', 'password', 'from_email', 'from_name'];
    if (!is_array($config) || array_diff($requiredKeys, array_keys($config))) {
        error_log('Invalid mail configuration: config/mail.local.php must return a complete settings array.');
        return false;
    }

    if (!filter_var($config['username'], FILTER_VALIDATE_EMAIL)
        || !filter_var($config['from_email'], FILTER_VALIDATE_EMAIL)) {
        error_log('Invalid mail configuration: username and from_email must be valid email addresses.');
        return false;
    }

    $config['password'] = str_replace(' ', '', (string)$config['password']);
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)$config['port'];
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Verify your Admiral Motors account';

        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        $safeAccountType = htmlspecialchars($accountType, ENT_QUOTES, 'UTF-8');
        $mail->Body = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#152238">'
            .'<h1 style="color:#0b1f3a">Welcome to Admiral Motors</h1>'
            .'<p>Hello '.$safeName.',</p>'
            .'<p>Click the button below to verify your '.$safeAccountType.' account:</p>'
            .'<p style="margin:30px 0"><a href="'.$safeUrl.'" target="_blank" '
            .'style="display:inline-block;background:#0b1f3a;color:#ffffff;text-decoration:none;'
            .'font-weight:bold;padding:14px 24px;border-radius:6px">Verify my email</a></p>'
            .'<p>This link expires in 24 hours.</p></div>';
        $mail->AltBody = "Verify your Admiral Motors account:\n".$url
            ."\n\nThis link expires in 24 hours.";
        $mail->send();
        return true;
    } catch (Exception $exception) {
        error_log('Verification email failed: '.$mail->ErrorInfo);
        return false;
    }
}
