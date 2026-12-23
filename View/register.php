<?php require __DIR__ . "/../Model/member3_register.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account | Travel Manager</title>
  <link rel="stylesheet" href="register.css">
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

      <p class="switch">Already have an account? <a href="login.php">Sign in</a></p>
    </section>

  </main>

  <script src="../Controller/register.js"></script>
</body>
</html>
