<?php
session_start();
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Compass</title>

  <!-- font awesome cdn link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- css file link -->
  <link rel="stylesheet" href="index.css">

</head>

<body>

  <video src="videos/vid-1.mp4" id="video-slider" pause></video>
  <!-- SIGNUP SECTION STARTS -->

  <div class="container-signup" id="signup" style="display:none;">
    <h1 class="form-title">Signup</h1>
    <form method="post" action="user.php" id="signupForm">

      <div class="input-row">
        <div class="input-group half-width">
          <i class="fas fa-user"></i>
          <input type="text" name="firstName" id="firstName" placeholder="First Name" required>
          <label for="firstName">First Name<span class="required-star">*</span></label>
          <small class="error-message" id="firstNameError">First name is required.</small>
        </div>

        <div class="input-group half-width">
          <i class="fas fa-user"></i>
          <input type="text" name="lastName" id="lastName" placeholder="Last Name" required>
          <label for="lastName">Last Name<span class="required-star">*</span></label>
          <small class="error-message" id="lastNameError">Last name is required.</small>
        </div>
      </div>

      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="middleName" id="middleName" placeholder="Middle Name">
        <label for="middleName">Middle Name <span class="optional-note">(optional)</span></label>
      </div>

      <div class="input-row">
        <div class="input-group half-width">
          <i class="fas fa-calendar"></i>
          <input type="date" name="bday" id="bdayInput" required>
          <label for="bdayInput">Birthday<span class="required-star">*</span></label>
          <small class="error-message" id="bdayInputError">Birthday is required.</small>
        </div>

        <div class="input-group half-width">
          <i class="fas fa-venus-mars"></i>
          <select name="gender" id="gender" required>
            <option value="" disabled selected hidden>Choose gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
          </select>
          <label class="gender" for="gender">‎</label>
          <small class="error-message" id="genderError">Gender is required.</small>
        </div>
      </div>

      <div class="input-group">
        <i class="fas fa-phone"></i>
        <input type="text" name="contactNumber" id="contactNumber" placeholder="Contact Number" required>
        <label for="contactNumber">Contact Number<span class="required-star">*</span></label>
        <small class="error-message" id="contactNumberError">Contact number is required.</small>
      </div>

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <label for="email">Email<span class="required-star">*</span></label>
        <small class="error-message" id="emailError">Email is required.</small>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password_hash" id="password" placeholder="Password" required>
        <label for="password">Password<span class="required-star">*</span></label>
        <small id="passwordError" class="error-message" style="padding-bottom: 1rem;">Password must be at least 8
          characters, include a number and a special character.</small>
      </div>

      <div class="input-group">
        <small class="small-note">
          Password must be at least 8 characters long and include at least one number and one special character.
        </small>
      </div>

      <div class="input-group">
        <p>
          By clicking Sign Up, you agree to our
          <a href="terms-and-privacy.php">Terms of Service</a> and
          <a href="terms-and-privacy.php">Privacy Policy</a>.
        </p>
      </div>

      <br>
      <input type="submit" class="btn" value="Sign Up" name="signUp">
    </form>

    <p class="or">----------or-----------</p>

    <div class="icons">
      <i class="fab fa-google"></i>
      <i class="fab fa-facebook"></i>
    </div>

    <div class="links">
      <p>Already Have an Account?</p>
      <button id="signInButton">Login</button>
    </div>
  </div>

  <!-- SIGNUP SECTION ENDS -->

  <!-- FORGOT PASSWORD SECTION STARTS -->

  <div class="container" id="forgotPassword" style="display:none;">
    <h1 class="form-title">Forgot Password</h1>
    <form method="post" action="send-password-reset.php">

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <label for="email">Email</label>
      </div>

      <input type="submit" class="btn" value="Submit" name="forgotPassword">
    </form>

    <div class="links">
      <p>Already Have an Account ?</p>
      <button id="forgotToLoginButton">Login</button>
    </div>

  </div>

  <!-- FORGOT PASSWORD SECTION ENDS -->

  <!-- LOGIN SECTION STARTS -->

  <div class="container" id="signIn">

    <h1 class="form-title">Login</h1>

    <?php
    if (isset($_SESSION['login_error'])) {
      echo '<p class="error-message" style="display:block; text-align:center; margin-bottom:1rem;">' . htmlspecialchars($_SESSION['login_error']) . '</p>';
      unset($_SESSION['login_error']);  // Clear the message after showing
    }
    ?>

    <form method="post" action="user.php">

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <label for="email">Email</label>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password_hash" id="loginPassword" placeholder="Password" required>
        <i class="fas fa-eye-slash password-hide" data-toggle="#loginPassword"></i>
        <label for="loginPassword">Password</label>
      </div>

      <p class="recover">
        <a href="#" id="forgotPasswordLink">Forgot Password?</a>
      </p>
      <input type="submit" class="btn" value="Sign In" name="signIn">
    </form>
    <p class="or">
      ----------or-----------
    </p>

    <div class="icons">
      <i class="fab fa-google"></i>
      <i class="fab fa-facebook"></i>
    </div>

    <div class="links">
      <p>Don't have an account yet?</p>
      <button id="signUpButton">Sign Up</button>
    </div>
  </div>

  <!-- LOGIN SECTION ENDS -->

  <script src="index.js"></script>
</body>

</html>