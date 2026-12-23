<?php
session_start();
require "../../Model/db.php";
require "../../Model/User.php";

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// returns the trimmed text, or "" if the value is not text (example: name[]=x)
function clean($value) {
    return is_string($value) ? trim($value) : "";
}

// Already logged in as a customer: no need to register again
if (isset($_SESSION["user_id"]) && $_SESSION["role"] == "customer") {
    header("Location: index.php");
    exit;
}

// default values, so the form can print them on the first load
$name = "";
$phone = "";
$email = "";
$errors = [];
$message = "";
$messageType = "";

// one-time message after the account is saved (see the redirect below)
if (isset($_SESSION["account_created"])) {
    $message = "Account created successfully! You can sign in now.";
    $messageType = "success";
    unset($_SESSION["account_created"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. read the input
    $name = clean($_POST["name"] ?? "");
    $phone = clean($_POST["phone"] ?? "");
    $email = clean($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";      // do not trim passwords
    $confirmPassword = $_POST["confirm-password"] ?? "";

    if (!is_string($password)) {
        $password = "";
    }
    if (!is_string($confirmPassword)) {
        $confirmPassword = "";
    }

    // 2. validate every field (same rules as the profile page)
    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    } elseif (strlen($name) < 3 || strlen($name) > 50) {
        $errors["name"] = "Name must be 3 to 50 characters.";
    } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
        $errors["name"] = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";
    }

    if ($phone === "") {
        $errors["phone"] = "Please enter your phone number.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Phone must be 11 digits and start with 013 to 019.";
    }

    if ($email === "") {
        $errors["email"] = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email is not valid (example: name@gmail.com).";
    } else {
        // the email must not belong to another user
        $email = strtolower($email);
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $errors["email"] = "This email is already registered. Please sign in.";
        }
    }

    if ($password === "") {
        $errors["password"] = "Please enter a password.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors["password"] = "Password needs at least one capital letter.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $errors["password"] = "Password needs at least one small letter.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password needs at least one number.";
    } elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {
        $errors["password"] = "Password needs at least one special character.";
    }

    if ($confirmPassword === "") {
        $errors["confirm"] = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $errors["confirm"] = "Passwords do not match.";
    }

    // 3. no errors: keep the valid data in a User object and save it
    if (empty($errors)) {
        $user = new User(0, $name, $phone, $email, "customer");

        $newName = $user->getName();
        $newPhone = $user->getPhone();
        $newEmail = $user->getEmail();
        $newRole = $user->getRole();

        // the password is saved as a hash, never as plain text
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // prepared statement = safe from SQL injection
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, role, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $newName, $newEmail, $newPhone, $newRole, $hash);
        $stmt->execute();

        $_SESSION["account_created"] = true;

        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account | Travel Manager</title>
  <link rel="stylesheet" href="../css/register.css">
</head>
<body>

  <main class="card">

    <section class="side">
      <div class="brand">Travel Manager<small>Tour and trip management system</small></div>
      <h2 class="headline">Join Us,<br>Travel More!</h2>
      <p class="lead">Create your customer account and book packages, hotels and transport in one place.</p>
      <ul class="features">
        <li>Easy Booking</li>
        <li>Trusted Packages</li>
        <li>Secure Payment</li>
      </ul>
    </section>

    <section class="main">
      <h1>Create your account</h1>
      <p class="subtitle">Please fill in the form to sign up as a customer</p>

      <div class="message <?php echo e($messageType); ?>" id="formMessage" <?php if ($message === "") echo "hidden"; ?>><?php echo e($message); ?></div>

      <form action="register.php" method="post" id="registerForm" novalidate>

        <div class="field">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" value="<?php echo e($name); ?>" placeholder="Enter your full name" autocomplete="name">
          <span class="error" id="nameError"><?php echo e($errors["name"] ?? ""); ?></span>
        </div>

        <div class="field">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone" value="<?php echo e($phone); ?>" placeholder="01XXXXXXXXX" autocomplete="tel">
          <span class="error" id="phoneError"><?php echo e($errors["phone"] ?? ""); ?></span>
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>" placeholder="Enter your email" autocomplete="email">
          <span class="error" id="emailError"><?php echo e($errors["email"] ?? ""); ?></span>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="pass-wrap">
            <input type="password" id="password" name="password" placeholder="Create a password" autocomplete="new-password">
            <button type="button" class="toggle-pass" id="togglePass">Show</button>
          </div>
          <span class="hint">At least 8 characters with a capital letter, a small letter, a number and a special character.</span>
          <span class="error" id="passwordError"><?php echo e($errors["password"] ?? ""); ?></span>
        </div>

        <div class="field">
          <label for="confirm-password">Confirm password</label>
          <div class="pass-wrap">
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Enter the password again" autocomplete="new-password">
            <button type="button" class="toggle-pass" id="toggleConfirm">Show</button>
          </div>
          <span class="error" id="confirmError"><?php echo e($errors["confirm"] ?? ""); ?></span>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Create Account</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form>

      <p class="switch">Already have an account? <a href="signin.php">Sign in</a></p>
    </section>

  </main>

  <script src="../js/register.js"></script>
</body>
</html>
