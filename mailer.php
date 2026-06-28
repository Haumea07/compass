<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/config.php";

$mail = new PHPMailer(true);

// Enable verbose debug output if needed
// $mail->SMTPDebug = SMTP::DEBUG_SERVER;

$mail->isSMTP();
$mail->SMTPAuth = true;
$mail->Host       = SMTP_HOST;
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = SMTP_PORT;
$mail->Username   = SMTP_USER;
$mail->Password   = SMTP_PASS;
$mail->isHtml(true);

return $mail;
?>