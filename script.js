document.addEventListener("DOMContentLoaded", () => {
  const regForm = document.querySelector("#registerForm");
  const loginForm = document.querySelector("#loginForm");

  if (regForm) {
    regForm.addEventListener("submit", validateRegister);
    regForm.querySelectorAll("input").forEach(input => {
      input.addEventListener("input", () => validateInput(input));
      input.addEventListener("blur", () => validateInput(input));
    });
  }

  if (loginForm) {
    loginForm.addEventListener("submit", validateLogin);
    loginForm.querySelectorAll("input").forEach(input => {
      input.addEventListener("input", () => validateInput(input));
      input.addEventListener("blur", () => validateInput(input));
    });
  }
});

function validateInput(input) {
  const id = input.id;
  const errorSpan = document.getElementById(`${id}-error`);
  const value = input.value.trim();
  let error = "";

  if (!value) {
    error = "This field is required.";
  } else {
    // Email validation
    if (id.includes("email")) {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      if (!emailPattern.test(value)) error = "Enter a valid email address.";
    }

    // Phone number validation
    if (id.includes("phone")) {
      if (!/^[6-9]\d{9}$/.test(value)) error = "Enter a valid 10-digit Indian phone number.";
    }

    // Register password strength validation
    if (id === "register-password") {
      if (value.length < 6) {
        error = "Password must be at least 6 characters.";
      } else if (!/[A-Z]/.test(value) || !/[0-9]/.test(value)) {
        error = "Use at least 1 number and 1 capital letter.";
      }

      // 🔍 Password strength meter (only for registration)
      checkPasswordStrength(input);
    }

    // Confirm password match
    if (id === "confirm-password") {
      const mainPass = document.getElementById("register-password").value.trim();
      if (value !== mainPass) error = "Passwords do not match.";
    }

    // Login password minimal check (only required length)
    if (id === "login-password") {
      if (value.length < 6) error = "Password must be at least 6 characters.";
    }
  }

  errorSpan.innerText = error;
  errorSpan.style.display = error ? "block" : "none";
}

function checkPasswordStrength(passwordField) {
  const strengthText = document.getElementById("password-strength");
  const val = passwordField.value.trim();
  let strength = "Weak";
  let color = "red";

  const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/;
  const mediumRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/;

  if (strongRegex.test(val)) {
    strength = "Strong";
    color = "green";
  } else if (mediumRegex.test(val)) {
    strength = "Medium";
    color = "orange";
  }

  strengthText.innerText = val ? `Strength: ${strength}` : "";
  strengthText.style.color = color;
}

function validateRegister(e) {
  const inputs = document.querySelectorAll("#registerForm input");
  let valid = true;

  inputs.forEach(input => {
    validateInput(input);
    if (document.getElementById(`${input.id}-error`).innerText) valid = false;
  });

  if (!valid) e.preventDefault();
}

function validateLogin(e) {
  const email = document.getElementById("login-email");
  const password = document.getElementById("login-password");

  validateInput(email);
  validateInput(password);

  const emailErr = document.getElementById("login-email-error").innerText;
  const passErr = document.getElementById("login-password-error").innerText;

  if (emailErr || passErr) e.preventDefault();
}

// Toggle password visibility
function togglePassword(fieldId, iconElement) {
  const input = document.getElementById(fieldId);
  const icon = iconElement.querySelector("i");

  input.type = input.type === "password" ? "text" : "password";
  icon.classList.toggle("fa-eye");
  icon.classList.toggle("fa-eye-slash");
}
function openForgotModal() {
  document.getElementById("forgotModal").style.display = "flex";
  document.getElementById("forgotStep1").style.display = "block";
  document.getElementById("forgotStep2").style.display = "none";
  document.getElementById("forgotEmail").value = "";
  document.getElementById("emailError").innerText = "";
}

function closeForgotModal() {
  document.getElementById("forgotModal").style.display = "none";
}

function checkEmail() {
  const email = document.getElementById("forgotEmail").value;
  fetch("check_email.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data === "found") {
        document.getElementById("forgotStep1").style.display = "none";
        document.getElementById("forgotStep2").style.display = "block";
        sessionStorage.setItem("resetEmail", email);
      } else {
        document.getElementById("emailError").innerText = "Email not found!";
      }
    });
}

function resetPassword() {
  const email = sessionStorage.getItem("resetEmail");
  const pass = document.getElementById("newPassword").value;
  const confirm = document.getElementById("confirmPassword").value;

  if (pass !== confirm) {
    document.getElementById("resetError").innerText = "Passwords do not match!";
    return;
  }

  fetch("reset_password.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(pass)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data === "success") {
        document.getElementById("resetSuccess").innerText = "Password reset successful!";
        document.getElementById("resetError").innerText = "";
        setTimeout(() => {
          closeForgotModal();
        }, 2000);
      } else {
        document.getElementById("resetError").innerText = "Error resetting password!";
      }
    });
}
function resetPassword() {
  const email = sessionStorage.getItem("resetEmail");
  const pass = document.getElementById("newPassword").value;
  const confirm = document.getElementById("confirmPassword").value;

  if (pass !== confirm) {
    document.getElementById("resetError").innerText = "Passwords do not match!";
    return;
  }

  fetch("reset_password.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(pass)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data === "success") {
        document.getElementById("resetSuccess").innerText = "Password reset successful!";
        document.getElementById("resetError").innerText = "";
        setTimeout(() => {
          closeForgotModal();
        }, 2000);
      } else {
        document.getElementById("resetError").innerText = "Error resetting password!";
      }
    });
}
function resetPassword() {
  const email = sessionStorage.getItem("resetEmail");
  const pass = document.getElementById("newPassword").value;
  const confirm = document.getElementById("confirmPassword").value;

  if (pass !== confirm) {
    document.getElementById("resetError").innerText = "Passwords do not match!";
    return;
  }

  fetch("reset_password.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(pass)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data === "success") {
        document.getElementById("resetSuccess").innerText = "Password reset successful!";
        document.getElementById("resetError").innerText = "";
        setTimeout(() => {
          closeForgotModal();
          window.location.href = "login.html";  // ✅ Go to login page
        }, 2000);
      } else {
        document.getElementById("resetError").innerText = "Error resetting password!";
      }
    });
}
function openForgotModal() {
  document.getElementById("forgotModal").style.display = "flex";
}

function closeForgotModal() {
  document.getElementById("forgotModal").style.display = "none";
  document.getElementById("forgotStep1").style.display = "block";
  document.getElementById("forgotStep2").style.display = "none";
  document.getElementById("resetSuccess").textContent = "";
  document.getElementById("resetError").textContent = "";
  document.getElementById("emailError").textContent = "";
}

function checkVendorEmail() {
  const email = document.getElementById("forgotEmail").value.trim();
  const emailError = document.getElementById("emailError");

  emailError.textContent = "";
  if (!email) {
    emailError.textContent = "Please enter your email.";
    return;
  }

  const formData = new URLSearchParams();
  formData.append("email", email);

  fetch("vendor_check_email.php", {
    method: "POST",
    body: formData
  })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "found") {
        document.getElementById("forgotStep1").style.display = "none";
        document.getElementById("forgotStep2").style.display = "block";
      } else {
        emailError.textContent = "Email not found in vendor records.";
      }
    });
}

function resetVendorPassword() {
  const email = document.getElementById("forgotEmail").value.trim();
  const newPass = document.getElementById("newPassword").value.trim();
  const confirmPass = document.getElementById("confirmPassword").value.trim();
  const error = document.getElementById("resetError");
  const success = document.getElementById("resetSuccess");

  error.textContent = "";
  success.textContent = "";

  if (!newPass || !confirmPass) {
    error.textContent = "Please fill in all fields.";
    return;
  }

  if (newPass !== confirmPass) {
    error.textContent = "Passwords do not match.";
    return;
  }

  const formData = new URLSearchParams();
  formData.append("email", email);
  formData.append("password", newPass);

  fetch("vendor_reset_password.php", {
    method: "POST",
    body: formData
  })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "success") {
        success.textContent = "Password updated successfully!";
        error.textContent = "";
        setTimeout(closeForgotModal, 2000);
      } else {
        error.textContent = "Error updating password.";
      }
    });
}
// 🌙 Light / Dark Theme Toggle
document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("theme-toggle");
  const icon = toggleBtn.querySelector("i");

  // Check saved mode
  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
    icon.classList.remove("fa-moon");
    icon.classList.add("fa-sun");
  }

  toggleBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
      icon.classList.remove("fa-moon");
      icon.classList.add("fa-sun");
      localStorage.setItem("theme", "dark");
    } else {
      icon.classList.remove("fa-sun");
      icon.classList.add("fa-moon");
      localStorage.setItem("theme", "light");
    }
  });
});
// 🌄 Enhanced Hero Slideshow
document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll(".slider img");
  let current = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove("active");
      if (i === index) {
        slide.classList.add("active");
      }
    });
  }

  showSlide(current); // Show first

  setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
  }, 5000); // 5 seconds per slide
});
// Shadow on sticky navbar scroll
window.addEventListener("scroll", function () {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 30) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});
