<?php require __DIR__ . "/../Model/member3_login.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Login</title>
<link rel="stylesheet" href="booking.css"></head>
<body style="padding:30px">
<h2>Customer Login</h2>
<?php if ($error !== ""): ?>
<p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<form method="post" action="login.php">
<label>Username <input name="username" required></label><br><br>
<label>Password <input type="password" name="password" required></label><br><br>
<button type="submit">Login</button>
</form>
<p>Demo: rahim / web123</p>
<p>New customer? <a href="register.php">Create Account</a></p>
</body></html>
