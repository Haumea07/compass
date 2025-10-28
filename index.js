const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const forgotToLoginButton = document.getElementById('forgotToLoginButton');
const forgotPasswordLink = document.getElementById('forgotPasswordLink');

const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signup');
const forgotPasswordForm = document.getElementById('forgotPassword');

const today = new Date().toISOString().split('T')[0];
document.getElementById("bdayInput").setAttribute("max", today);
document.getElementById("bdayInput").setAttribute("min", "1900-01-01");

signUpButton.addEventListener('click', function() {
  signInForm.style.display = "none";
  forgotPasswordForm.style.display = "none";
  signUpForm.style.display = "block";
});

signInButton.addEventListener('click', function() {
  signUpForm.style.display = "none";
  forgotPasswordForm.style.display = "none";
  signInForm.style.display = "block";
});

forgotPasswordLink.addEventListener('click', function(e) {
  e.preventDefault();
  signUpForm.style.display = "none";
  signInForm.style.display = "none";
  forgotPasswordForm.style.display = "block";
});

forgotToLoginButton.addEventListener('click', function() {
  forgotPasswordForm.style.display = "none";
  signInForm.style.display = "block";
});

const togglePasswordVisibility = (eyeIcon, passwordInput) => {
  eyeIcon.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      eyeIcon.classList.toggle('fa-eye-slash');
      eyeIcon.classList.toggle('fa-eye'); 
  });
};

const passwordInputs = document.querySelectorAll('.input-group #loginPassword');
const eyeIcons = document.querySelectorAll('.input-group i.password-hide');

passwordInputs.forEach((input, index) => {
  togglePasswordVisibility(eyeIcons[index], input);
});

const form = document.getElementById('signupForm');
const passwordInput = document.getElementById('password');
const passwordError = document.getElementById('passwordError');

function validatePassword(password) {
  const hasNumber = /\d/.test(password);
  const hasSymbol = /[^A-Za-z0-9]/.test(password);
  return password.length >= 8 && hasNumber && hasSymbol;
}

form.addEventListener('submit', function(e) {
  passwordError.style.display = 'none';

  const password = passwordInput.value;
  let isValid = true;

  if (!form.checkValidity()) {
    form.reportValidity();
    isValid = false;
  }

  if (!validatePassword(password)) {
    passwordError.style.display = 'block';
    isValid = false;
  }

  if (!isValid) {
    e.preventDefault(); // Prevent submission only if invalid
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const inputs = document.querySelectorAll("#signupForm input[required]");

  inputs.forEach(input => {
    input.addEventListener("blur", () => {
      const errorElement = document.getElementById(input.id + "Error");
      if (input.value.trim() === "") {
        if (errorElement) {
          errorElement.style.display = "block";
        }
      } else {
        if (errorElement) {
          errorElement.style.display = "none";
        }
      }
    });

    input.addEventListener("input", () => {
      const errorElement = document.getElementById(input.id + "Error");
      if (input.value.trim() !== "") {
        if (errorElement) {
          errorElement.style.display = "none";
        }
      }
    });
  });
});