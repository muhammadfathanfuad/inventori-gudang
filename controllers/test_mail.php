<?php
require_once 'MailHelper.php';

// SMTP configuration for Gmail - replace with your actual credentials
$smtpHost = 'smtp.gmail.com';
$smtpPort = 587;
$smtpUser = 'punyaku.ini.ok@gmail.com'; // Replace with your Gmail address
$smtpPass = 'rjgk irab nitn tkvl'; // Replace with your Gmail app password

try {
    $mailHelper = new MailHelper($smtpHost, $smtpPort, $smtpUser, $smtpPass);

    $to = 'programmer.pomalaa@gmail.com'; // Replace with the email you want to test sending to
    $subject = 'Test Email from MailHelper';
    $body = "This is a test email sent using PHPMailer via Gmail SMTP.";

    if ($mailHelper->sendMail($to, $subject, $body)) {
        echo "Test email sent successfully to $to";
    } else {
        echo "Failed to send test email.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
