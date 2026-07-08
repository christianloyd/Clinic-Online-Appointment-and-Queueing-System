<?php
include_once(__DIR__ . "/../config/email.php");

function send_email_notification($to_email, $to_name, $subject, $body_html) {
    if (!defined('SMTP_USER') || empty(SMTP_USER) || SMTP_USER === 'yourname@gmail.com') {
        return ['status' => 'error', 'message' => 'Gmail SMTP email address not configured. Please paste your Gmail address in config/email.php.'];
    }
    if (!defined('SMTP_PASS') || empty(SMTP_PASS) || SMTP_PASS === 'your-app-password') {
        return ['status' => 'error', 'message' => 'Gmail SMTP App Password not configured. Please paste your 16-character Google App Password in config/email.php.'];
    }

    $host = SMTP_HOST;
    $port = SMTP_PORT;
    $username = SMTP_USER;
    $password = SMTP_PASS;
    $timeout = 10;

    $socket = @fsockopen($host, $port, $errno, $errstr, $timeout);
    if (!$socket) {
        return ['status' => 'error', 'message' => "SMTP Connection error: $errstr ($errno)"];
    }

    // Read banner
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // EHLO
    fputs($socket, "EHLO localhost\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // AUTH LOGIN
    fputs($socket, "AUTH LOGIN\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // Username
    fputs($socket, base64_encode($username) . "\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // Password
    fputs($socket, base64_encode($password) . "\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    if (strpos($response, '235') === false) {
        fclose($socket);
        return ['status' => 'error', 'message' => 'SMTP Authentication failed. Please check your Gmail App Password.'];
    }

    // MAIL FROM
    fputs($socket, "MAIL FROM:<" . $username . ">\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // RCPT TO
    fputs($socket, "RCPT TO:<" . $to_email . ">\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // DATA
    fputs($socket, "DATA\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    // Compile body headers
    $headers = "From: " . EMAIL_FROM_NAME . " <" . $username . ">\r\n";
    $headers .= "To: " . $to_name . " <" . $to_email . ">\r\n";
    $headers .= "Subject: " . $subject . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "\r\n";

    fputs($socket, $headers . $body_html . "\r\n.\r\n");
    $response = "";
    while (($line = fgets($socket, 512)) !== false) {
        $response .= $line;
        if (substr($line, 3, 1) === ' ') break;
    }

    fputs($socket, "QUIT\r\n");
    fclose($socket);

    if (strpos($response, '250') !== false) {
        return ['status' => 'success'];
    } else {
        return ['status' => 'error', 'message' => 'Failed to queue message: ' . $response];
    }
}
?>
