<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
  echo "<script>alert('You must be logged in to sign up.'); window.location.href='index.php';</script>";
  exit();
}

include 'connect.php'; // database connection file

$email = $_SESSION['email'];
$username = trim($_POST['username']);

// Validate username
if (empty($username)) {
  echo "<script>alert('Username is required.'); window.history.back();</script>";
  exit();
}

// Check if the email is already registered
$check = $conn->prepare("SELECT id FROM members WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
  echo "<script>alert('An account with this email already exists.'); window.location.href='Travelog.php';</script>";
  $check->close();
  $conn->close();
  exit();
}
$check->close();

// Check if the username is already taken
$checkUsername = $conn->prepare("SELECT id FROM members WHERE username = ?");
$checkUsername->bind_param("s", $username);
$checkUsername->execute();
$checkUsername->store_result();

if ($checkUsername->num_rows > 0) {
  echo "<script>alert('Username already exists. Please choose another.'); window.location.href='member-signup.php';</script>";
  $checkUsername->close();
  $conn->close();
  exit();
}
$checkUsername->close();

// Insert new user (email + username only)
$stmt = $conn->prepare("INSERT INTO members (email, username) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $username);

try {
  $stmt->execute();
  echo "<script>alert('Signup completed successfully.'); window.location.href='member.php';</script>";
} catch (mysqli_sql_exception $e) {
  echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "'); window.location.href='member-signup.php';</script>";
}

$stmt->close();
$conn->close();
?>