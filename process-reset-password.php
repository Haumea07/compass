<?php
session_start();
if (!isset($_SESSION["password_reset_email"])) {
    die("Unauthorized access.");
}

$email = $_SESSION["password_reset_email"];

if (strlen($_POST["password_hash"]) < 8) {
    die("Password must be at least 8 characters.");
}

if (
    !preg_match("/[a-z]/i", $_POST["password_hash"]) ||
    !preg_match("/[0-9]/", $_POST["password_hash"])
) {
    die("Password must include letters and numbers.");
}

if ($_POST["password_hash"] !== $_POST["password_confirmation"]) {
    die("Passwords do not match.");
}

$password_hash = password_hash($_POST["password_hash"], PASSWORD_DEFAULT);

$mysqli = require __DIR__ . "/database.php";
$sql = "UPDATE users
        SET password_hash = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $password_hash, $email);
$stmt->execute();

unset($_SESSION["password_reset_email"]);

echo "<script>
alert('Password updated. You can now login.');
window.location.href = 'index.php';
</script>";
