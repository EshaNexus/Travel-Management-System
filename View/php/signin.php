<?php
session_start();
require "../../Model/db.php";

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Already logged in as a customer: go to the home page
if (isset($_SESSION["user_id"]) && $_SESSION["role"] == "customer") {
    header("Location: index.php");
    exit;
}

// default values, so the form can print them on the first load
$email = $_COOKIE["remember_email"] ?? "";
$role = "customer";
$errors = [];
$message = "";
$messageType = "";

if (isset($_GET["expired"])) {
    $message = "Your session expired. Please sign in again.";
    $messageType = "info";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. read the input
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";      // do not trim passwords
    $role = $_POST["role"] ?? "";

    // 2. validate every field
    if (!in_array($role, ["customer", "manager", "admin"], true)) {
        $errors["role"] = "Please select a valid role.";
    }

    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    }

    // 3. no errors: find the user in the database
    if (empty($errors)) {

        $email = strtolower($email);

        // prepared statement = safe from SQL injection
        $stmt = $conn->prepare("SELECT id, full_name, email, role, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row || !password_verify($password, $row["password"])) {
            $message = "Incorrect email or password.";
            $messageType = "error-box";
        } elseif ($row["role"] != $role) {
            $message = "This account does not have the " . ucfirst($role) . " role. Please select the correct role.";
            $messageType = "error-box";
        } else {

            // Remember Me: keep the email in a cookie for 30 days
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, time() + (86400 * 30), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            session_regenerate_id(true);
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["user_name"] = $row["full_name"];
            $_SESSION["role"] = $row["role"];
            $_SESSION["login_time"] = time();   // remember WHEN the user logged in

            if ($row["role"] == "customer") {
                header("Location: index.php");
                exit;
            }

            // Admin and manager panels are not made in PHP yet
            $message = "Welcome, " . $row["full_name"] . "! The " . $row["role"] . " panel is not available in PHP yet.";
            $messageType = "info";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In | Travel Manager</title>
  <link rel="stylesheet" href="../css/signin.css">
</head>
<body>

  <main class="card">

    <section class="side">
      <div class="brand">Travel Manager<small>Tour and trip management system</small></div>
      <h2 class="headline">Plan Together,<br>Travel Better!</h2>
      <p class="lead">Simple, affordable and convenient trips. Book packages, hotels and transport in one place.</p>
      <ul class="features">
        <li>Easy Booking</li>
        <li>Trusted Packages</li>
        <li>Secure Payment</li>
      </ul>
    </section>

    <section class="main">
      <h1>Welcome back</h1>
      <p class="subtitle">Please sign in to your account</p>

      <div class="message <?php echo e($messageType); ?>" id="formMessage" <?php if ($message === "") echo "hidden"; ?>><?php echo e($message); ?></div>

      <form action="signin.php" method="post" id="signinForm" novalidate>

        <fieldset class="role-group">
          <legend>Sign in as</legend>
          <div class="role-options">
            <label class="role-option">
              <input type="radio" name="role" value="customer" <?php if ($role == "customer") echo "checked"; ?>>
              <span>Customer</span>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="manager" <?php if ($role == "manager") echo "checked"; ?>>
              <span>Manager</span>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="admin" <?php if ($role == "admin") echo "checked"; ?>>
              <span>Admin</span>
            </label>
          </div>
          <span class="error"><?php echo e($errors["role"] ?? ""); ?></span>
        </fieldset>

        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>" placeholder="Enter your email" autocomplete="email">
          <span class="error" id="emailError"><?php echo e($errors["email"] ?? ""); ?></span>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="pass-wrap">
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password">
            <button type="button" class="toggle-pass" id="togglePass">Show</button>
          </div>
          <span class="error" id="passwordError"><?php echo e($errors["password"] ?? ""); ?></span>
        </div>

        <div class="row-between">
          <label class="check" for="remember">
            <input type="checkbox" id="remember" name="remember" <?php if (isset($_COOKIE["remember_email"]) || isset($_POST["remember"])) echo "checked"; ?>> Remember Me
          </label>
          <a href="#" id="forgotLink">Forgot Password?</a>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Sign In</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form>

      <p class="switch">Don't have an account? <a href="register.php">Create an account</a></p>

      <details class="demo">
        <summary>Demo accounts (for testing)</summary>
        <p>Esha (customer): esha@travel.com / Esha@123</p>
        <p>Manager: manager@travel.com / Manager@123</p>
        <p>Admin: admin@travel.com / Admin@123</p>
      </details>
    </section>

  </main>

  <script src="../js/signin.js"></script>
</body>
</html>
