<?php
/**
 * Outgoing e-mail (2FA codes, password reset links, appointment reminders...).
 *
 * - SMTP_HOST set in .env      -> sent over SMTP with PHPMailer (Gmail, Brevo, Mailtrap, ...)
 * - otherwise, APP_ENV=local   -> appended to logs/email.log (the folder is blocked from the web)
 * - otherwise                  -> PHP's mail() function (needs a configured sendmail)
 */

use PHPMailer\PHPMailer\Exception as MailerException;
use PHPMailer\PHPMailer\PHPMailer;

function mailSetting(string $key, string $default = ''): string {
    $value = $_ENV[$key] ?? getenv($key);
    return ($value === false || $value === null || $value === '') ? $default : (string) $value;
}

/**
 * Send a plain-text e-mail. Returns true when the message was handed over successfully.
 * Failures are logged (without the message body, which may contain codes or links).
 */
function sendMail(string $to, string $subject, string $body): bool {
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        error_log("sendMail: invalid recipient address");
        return false;
    }

    $fromEmail = mailSetting('MAIL_FROM', 'no-reply@example.com');
    $fromName = mailSetting('MAIL_FROM_NAME', 'Salt & Pepper Care');
    $smtpHost = mailSetting('SMTP_HOST');

    if ($smtpHost !== '') {
        if (!class_exists(PHPMailer::class)) {
            error_log('sendMail: SMTP_HOST is set but PHPMailer is not installed (run composer install)');
            return false;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->Port = (int) mailSetting('SMTP_PORT', '587');
            $user = mailSetting('SMTP_USER');
            if ($user !== '') {
                $mail->SMTPAuth = true;
                $mail->Username = $user;
                $mail->Password = mailSetting('SMTP_PASS');
            }
            $encryption = strtolower(mailSetting('SMTP_ENCRYPTION', 'tls'));
            if ($encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }
            $mail->Timeout = 15;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false);
            $mail->send();
            return true;
        } catch (MailerException $e) {
            error_log('sendMail: SMTP error: ' . $mail->ErrorInfo);
            return false;
        }
    }

    if (appEnv() === 'local') {
        $logFile = __DIR__ . '/../logs/email.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }
        $written = file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . "] To: $to | $subject\n$body\n\n", FILE_APPEND | LOCK_EX);
        return $written !== false;
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . " <$fromEmail>",
    ];
    $sent = @mail($to, mb_encode_mimeheader($subject, 'UTF-8'), $body, implode("\r\n", $headers));
    if (!$sent) {
        error_log('sendMail: mail() failed. Set SMTP_HOST in .env to send through an SMTP server.');
    }
    return $sent;
}
