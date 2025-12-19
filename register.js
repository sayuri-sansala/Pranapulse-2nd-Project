document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registerForm');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirm_password');
  const email = document.getElementById('email');

  // Password match validation
  function validatePasswordMatch() {
    if (password.value !== confirmPassword.value) {
      confirmPassword.setCustomValidity("Passwords do not match.");
    } else {
      confirmPassword.setCustomValidity("");
    }
  }

  password.addEventListener('input', validatePasswordMatch);
  confirmPassword.addEventListener('input', validatePasswordMatch);

  // Gmail-only validation
  email.addEventListener('input', () => {
    const emailValue = email.value.trim();
    if (!emailValue.endsWith("@gmail.com")) {
      email.setCustomValidity("Email must be a valid @gmail.com address.");
    } else {
      email.setCustomValidity("");
    }
  });

  // Form submit handler
  form.addEventListener('submit', (event) => {
    event.preventDefault(); // prevent default form submission
    validatePasswordMatch(); // re-validate passwords

    if (!form.checkValidity()) {
      form.reportValidity(); // shows validation messages
      return;
    }

    // Get form values
    const name = form.name.value.trim();
    const emailValue = form.email.value.trim();
    const passwordValue = form.password.value;
    const company = form.company_name ? form.company_name.value.trim() : "";

    // Simulate saving to localStorage (for demo only)
    localStorage.setItem('user_name', name);
    localStorage.setItem('user_email', emailValue);
    localStorage.setItem('user_password', passwordValue);
    localStorage.setItem('user_company', company);

    // Show success alert
    alert("Registration successful!");

    // Redirect to login page
    window.location.href = "login.html";
  });
});
