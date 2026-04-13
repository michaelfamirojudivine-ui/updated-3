<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $farm_name = trim($_POST["farm_name"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $terms = isset($_POST["terms"]);

    if (
        $full_name === "" ||
        $email === "" ||
        $phone === "" ||
        $role === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $message = "Please fill in all fields.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $full_name)) {
        $message = "Full name must contain only letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $message = "Phone number must be exactly 11 digits.";
    } elseif ($role === "farmer" && $farm_name === "") {
        $message = "Please enter the farm or producer name.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $message = "Password must be at least 8 characters and include uppercase, lowercase and a number.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (!$terms) {
        $message = "You must agree to the terms and privacy policy.";
    } else {
        $message = "Registration successful.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Greenfield Local Hub | Register</title>
  <link rel="stylesheet" href="register.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
  />
</head>
<body>
  <header class="site-header">
    <nav class="navbar">
      <div class="logo">
        <img src="../images/logo.png" alt="Greenfield Local Hub logo" />
        <span class="logo-text">Greenfield Local Hub</span>
      </div>

      <ul class="nav-links">
        <li><a href="../home/index.html">Home</a></li>
        <li><a href="../produce/produce.html">Produce</a></li>
        <li><a href="../about/about.html">About</a></li>
        <li><a href="../contact/contact.html">Contact</a></li>
        <li><a href="../faq/faq.html">FAQ</a></li>
      </ul>

      <div class="nav-actions">
        <a href="../login/login.php" class="login-nav-btn">Log in</a>
      </div>
    </nav>
  </header>

  <main class="register-main">
    <section class="register-card">
      <div class="register-image-panel">
        <img src="../images/register-produce.jpg" alt="Local farm goods" />
      </div>

      <div class="register-form-panel">
        <div class="form-wrapper">
          <h1>Create an Account</h1>
          <p class="intro-text">
            Register to browse produce, place orders, or manage produce records
            through Greenfield Local Hub.
          </p>

          <?php if ($message !== ""): ?>
            <p class="form-message"><?php echo htmlspecialchars($message); ?></p>
          <?php endif; ?>

          <form method="POST" action="">
            <div class="form-grid">
              <div class="input-group">
                <label for="fullName">Full Name</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-regular fa-user"></i></span>
                  <input
                    type="text"
                    id="fullName"
                    name="full_name"
                    placeholder="Enter full name"
                    value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                    required
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="email">Email Address</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-regular fa-envelope"></i></span>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter email address"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                    required
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="phone">Phone Number</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter phone number"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                    required
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="role">Register As</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-user-tag"></i></span>
                  <select id="role" name="role" required>
                    <option value="">Select account type</option>
                    <option value="customer" <?php echo (($_POST["role"] ?? "") === "customer") ? "selected" : ""; ?>>Customer</option>
                    <option value="farmer" <?php echo (($_POST["role"] ?? "") === "farmer") ? "selected" : ""; ?>>Farmer / Producer</option>
                  </select>
                </div>
              </div>

              <div class="input-group full-width <?php echo (($_POST["role"] ?? "") === "farmer") ? "" : "hidden"; ?>" id="farmNameGroup">
                <label for="farmName">Farm / Producer Name</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-seedling"></i></span>
                  <input
                    type="text"
                    id="farmName"
                    name="farm_name"
                    placeholder="Enter farm or producer name"
                    value="<?php echo htmlspecialchars($_POST["farm_name"] ?? ""); ?>"
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="password">Password</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create password"
                    required
                  />
                  <button type="button" id="togglePassword" class="toggle-password">Show</button>
                </div>
              </div>

              <div class="input-group">
                <label for="confirmPassword">Confirm Password</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input
                    type="password"
                    id="confirmPassword"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                  />
                  <button type="button" id="toggleConfirmPassword" class="toggle-password">Show</button>
                </div>
              </div>
            </div>

            <label class="checkbox-row">
              <input type="checkbox" id="termsCheck" name="terms" <?php echo isset($_POST["terms"]) ? "checked" : ""; ?> />
              <span>I agree to the terms of service and privacy policy.</span>
            </label>

            <button type="submit" class="register-btn">Create Account</button>

            <p class="bottom-link">
              Already have an account? <a href="../login/login.php">Log in here</a>
            </p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-top-links">
      <a href="../contact/contact.html">Contact us</a>
      <a href="../privacy/privacy.html">Privacy policy</a>
      <a href="../terms/terms.html">Terms of service</a>
      <a href="../faq/faq.html">FAQ</a>
    </div>

    <div class="footer-bottom">
      <div class="footer-item">
        <i class="fa-solid fa-phone"></i>
        <span>1223 455 7890</span>
      </div>
      <div class="footer-item">
        <i class="fa-solid fa-location-dot"></i>
        <span>19 Greenfield Lane, Countryside CF12 4JA</span>
      </div>
      <div class="footer-item">
        <i class="fa-regular fa-envelope"></i>
        <span>support@glhmail.com</span>
      </div>
    </div>
  </footer>

  <script>
    const roleSelect = document.getElementById("role");
    const farmNameGroup = document.getElementById("farmNameGroup");

    roleSelect.addEventListener("change", function () {
      if (roleSelect.value === "farmer") {
        farmNameGroup.classList.remove("hidden");
      } else {
        farmNameGroup.classList.add("hidden");
      }
    });

    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        togglePassword.textContent = "Hide";
      } else {
        passwordInput.type = "password";
        togglePassword.textContent = "Show";
      }
    });

    const confirmPasswordInput = document.getElementById("confirmPassword");
    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");

    toggleConfirmPassword.addEventListener("click", function () {
      if (confirmPasswordInput.type === "password") {
        confirmPasswordInput.type = "text";
        toggleConfirmPassword.textContent = "Hide";
      } else {
        confirmPasswordInput.type = "password";
        toggleConfirmPassword.textContent = "Show";
      }
    });
  </script>
</body>
</html>