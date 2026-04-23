<?php
// Manually include PHPMailer classes without Composer
require_once __DIR__ . '/Exception.php';
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailHelper {
    private $mail;

    public function __construct($smtpHost, $smtpPort, $smtpUser, $smtpPass, $smtpSecure = 'tls') {
        $this->mail = new PHPMailer(true);

        try {
            //Server settings
            $this->mail->isSMTP();
            $this->mail->SMTPDebug = 0; // Disable debug output to avoid PSR-3 LoggerInterface error
            $this->mail->Host       = $smtpHost;
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $smtpUser;
            $this->mail->Password   = $smtpPass;
            $this->mail->SMTPSecure = $smtpSecure;
            $this->mail->Port       = $smtpPort;

            //Recipients
            $this->mail->setFrom($smtpUser, 'Your Website Team');
        } catch (Exception $e) {
            error_log("Mailer Error: " . $e->getMessage());
            throw new Exception("Mailer setup failed.");
        }
    }

    public function sendMail($to, $subject, $body) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            $this->mail->isHTML(false);
            $this->mail->Subject = $subject;
            $this->mail->Body    = $body;

            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: " . $e->getMessage());
            return false;
        }
    }
}
