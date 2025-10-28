<?php
session_start();

// Check if the email is passed in the URL (from the redirect in send-password-reset.php)
if (isset($_GET['email']) && !isset($_SESSION['password_reset_email'])) {
  $_SESSION['password_reset_email'] = $_GET['email']; // Store email in session
}

if (!isset($_SESSION["password_reset_email"])) {
  die("Unauthorized access.");
}

$email = $_SESSION["password_reset_email"];
$mysqli = require __DIR__ . "/database.php";

// Check if reset token exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
  die("User not found.");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
  die("OTP expired.");
}

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST["otp"])) {
    exit("Missing OTP.");
  }

  $otp = $_POST["otp"];
  $otp_hash = hash("sha256", $otp);

  // Check if the OTP matches the stored hash in the database
  if (hash_equals($user["reset_token_hash"], $otp_hash)) {
    // OTP is valid - redirect to password reset form
    $_SESSION["password_reset_email"] = $email; // Ensure email is in session
    header("Location: reset-password.php?verified=true"); // Add flag to indicate OTP verified
    exit;
  } else {
    $otp_error = "Invalid OTP.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="index.css">
  <style>
    .hidden {
      display: none;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1 class="form-title">Verify OTP</h1>

    <!-- OTP FORM -->
    <?php if (!isset($_GET['verified'])): ?>
      <form method="POST" id="otp-form">
        <div class="input-group">
          <i class="fas fa-key"></i>
          <input type="text" name="otp" id="otp" placeholder="Enter OTP" required>
          <label for="otp">OTP</label>
        </div>
        <input type="submit" class="btn">Verify OTP</input>
      </form>

      <?php if (isset($otp_error)): ?>
        <p style="color: red;"><?php echo $otp_error; ?></p>
      <?php endif; ?>
    <?php else: ?>

      <!-- RESET PASSWORD FORM -->
      <form method="post" action="process-reset-password.php" id="reset-form">
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password_hash" id="password" placeholder="New Password" required>
          <i class="fas fa-eye-slash password-hide" data-toggle="#password"></i>
          <label for="password_hash">New Password</label>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password"
            required>
          <i class="fas fa-eye-slash password-hide" data-toggle="#password_confirmation"></i>
          <label for="password_confirmation">Confirm Password</label>
        </div>

        <input type="submit" class="btn" value="Reset Password">
      </form>
    <?php endif; ?>
  </div>

  <script>
    // Toggle password visibility
    const togglePasswordVisibility = (eyeIcon, passwordInput) => {
      eyeIcon.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye-slash');
        eyeIcon.classList.toggle('fa-eye');
      });
    };

    const passwordInputs = document.querySelectorAll('#reset-form input[type="password"]');
    const eyeIcons = document.querySelectorAll('#reset-form i.password-hide');

    passwordInputs.forEach((input, index) => {
      togglePasswordVisibility(eyeIcons[index], input);
    });
  </script>
</body>

</html>