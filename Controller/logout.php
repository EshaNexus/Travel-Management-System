<?php
session_start();

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// keep the name for the goodbye message, then end the session
$name = $_SESSION["user_name"] ?? "";

session_unset();
session_destroy();

// "Forget my email" link: delete the Remember Me cookie too
$forgotten = isset($_GET["forget"]);
if ($forgotten) {
    setcookie("remember_email", "", time() - 3600, "/");
}

// show the note only when an email is remembered on this device
$remembered = isset($_COOKIE["remember_email"]) && !$forgotten;

// the page must not be kept in the browser cache after logout
header("Cache-Control: no-store");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logged Out | Travel Manager</title>
  <link rel="stylesheet" href="../View/css/logout.css">
</head>
<body>

  <main class="card">

    <div class="brand">Travel Manager<small>Tour and trip management system</small></div>

    <div class="tick">&#10003;</div>

    <h1>You have been logged out</h1>

    <p class="subtitle">
      <?php if ($name !== ""): ?>
      Goodbye, <?php echo e($name); ?>! Thank you for visiting.
      <?php else: ?>
      Thank you for visiting.
      <?php endif; ?>
    </p>

    <p class="message success">Your session has ended safely.</p>

    <?php if ($forgotten): ?>
    <p class="message info">Your email is forgotten on this device.</p>
    <?php endif; ?>

    <p class="count" id="countText">Taking you to the sign in page in <b id="count">5</b> seconds...</p>

    <div class="actions">
      <a href="../View/php/signin.php" class="btn" id="signinLink">Sign in again</a>
      <button type="button" class="btn btn-secondary" id="stopBtn">Stay on this page</button>
    </div>

    <?php if ($remembered): ?>
    <p class="note">Your email is remembered on this device. <a href="logout.php?forget=1">Forget my email</a></p>
    <?php endif; ?>

  </main>

  <script src="../View/js/logout.js"></script>
</body>
</html>
