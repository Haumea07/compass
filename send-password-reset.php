<?php

if (!isset($_POST["email"])) {
    exit("Email is required.");
}

$email = $_POST["email"];

// 6-digit numeric OTP
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$otp_hash = hash("sha256", $otp);
$expiry = date("Y-m-d H:i:s", time() + 60 * 10); // OTP valid for 10 minutes

$mysqli = require __DIR__ . "/database.php";

// Ensure email exists first
$sqlCheck = "SELECT id FROM users WHERE email = ?";
$stmtCheck = $mysqli->prepare($sqlCheck);
$stmtCheck->bind_param("s", $email);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('No user found with that email.'); window.location.href = 'index.php';</script>";
    exit;
}

// Store OTP hash and expiry
$sql = "UPDATE users
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("SQL error: " . $mysqli->error);
}

$stmt->bind_param("sss", $otp_hash, $expiry, $email);
$stmt->execute();

if ($mysqli->affected_rows > 0) {
    try {
        $mail = require __DIR__ . "/mailer.php";

        $mail->setFrom("noreply@example.com", "Compass");
        $mail->addAddress($email);
        $mail->Subject = "Your OTP for Password Reset";

        $mail->Body = <<<HTML
        <p>Hello,</p>
        <p>Your OTP for resetting your password is: <strong>$otp</strong></p>
        <p>This code will expire in 10 minutes.</p>
        HTML;

        $mail->send();

        // Redirect to OTP verification form
        echo "<script>
        alert('OTP sent to your email.');
        window.location.href = 'reset-password.php?email=$email';
        </script>";

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
    }
} else {
    echo "Failed to set OTP.";
}
