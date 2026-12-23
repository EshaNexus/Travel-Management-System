<?php
session_start();
require "../../Model/db.php";
require "../../Model/User.php";

$timeout = 1800; // session lifetime in seconds (30 minutes)

// Guard: only a logged in customer can open this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: signin.php");
    exit;
}

$age = time() - $_SESSION["login_time"];

if ($age > $timeout) {
    session_unset();
    session_destroy();
    header("Location: signin.php?expired=1");
    exit;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$userId = $_SESSION["user_id"];
$errors = [];
$profileSuccess = "";
$passwordSuccess = "";

// Read the logged in user from the database
$stmt = $conn->prepare("SELECT id, full_name, phone, email, role, password FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: ../../Controller/logout.php");
    exit;
}

$user = new User($row["id"], $row["full_name"], $row["phone"], $row["email"], $row["role"]);

// default values, so the form can print them on the first load
$name = $user->getName();
$phone = $user->getPhone();
$email = $user->getEmail();

if (isset($_GET["profile"])) {
    $profileSuccess = "Profile updated successfully!";
}
if (isset($_GET["password"])) {
    $passwordSuccess = "Password updated successfully!";
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- Form 1: profile ----------
    if (isset($_POST["saveProfile"])) {

        // 1. read the input
        $name = trim($_POST["name"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $email = trim($_POST["email"] ?? "");

        // 2. validate every field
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
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->fetch_assoc()) {
                $errors["email"] = "This email is already used by another account.";
            }
        }

        // 3. no errors: keep the valid data in a User object and save it
        if (empty($errors)) {
            $user = new User($userId, $name, $phone, $email, $row["role"]);

            $newName = $user->getName();
            $newPhone = $user->getPhone();
            $newEmail = $user->getEmail();
            $id = $user->getId();

            $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, email = ? WHERE id = ?");
            $stmt->bind_param("sssi", $newName, $newPhone, $newEmail, $id);
            $stmt->execute();

            $_SESSION["user_name"] = $user->getName();

            header("Location: my-profile.php?profile=1");
            exit;
        }
    }


    // ---------- Form 2: change password ----------
    if (isset($_POST["savePassword"])) {

        // do not trim passwords
        $currentPassword = $_POST["current-password"] ?? "";
        $newPassword = $_POST["new-password"] ?? "";
        $confirmPassword = $_POST["confirm-password"] ?? "";

        if ($currentPassword === "") {
            $errors["current"] = "Please enter your current password.";
        } elseif (!password_verify($currentPassword, $row["password"])) {
            $errors["current"] = "Current password is wrong.";
        }

        if ($newPassword === "") {
            $errors["new"] = "Please enter your new password.";
        } elseif (strlen($newPassword) < 8) {
            $errors["new"] = "Password must be at least 8 characters.";
        } elseif (!preg_match("/[A-Z]/", $newPassword)) {
            $errors["new"] = "Password needs at least one capital letter.";
        } elseif (!preg_match("/[a-z]/", $newPassword)) {
            $errors["new"] = "Password needs at least one small letter.";
        } elseif (!preg_match("/[0-9]/", $newPassword)) {
            $errors["new"] = "Password needs at least one number.";
        } elseif (!preg_match("/[^A-Za-z0-9]/", $newPassword)) {
            $errors["new"] = "Password needs at least one special character.";
        } elseif ($newPassword === $currentPassword) {
            $errors["new"] = "New password must be different from the current password.";
        }

        if ($confirmPassword === "") {
            $errors["confirm"] = "Please confirm your new password.";
        } elseif ($newPassword !== $confirmPassword) {
            $errors["confirm"] = "Passwords do not match.";
        }

        // no errors: save the new password as a hash
        if (empty($errors)) {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hash, $userId);
            $stmt->execute();

            header("Location: my-profile.php?password=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | My profile</title>

    <link rel="stylesheet" href="../css/my-profile.css">
</head>

<body>


    <!-- Top bar: logo, panel name and logout button -->
    <header class="page-header">
        <h2>Travel Manager</h2><span>Customer panel</span>
        <button type="button" onclick="logout()">Logout</button>
    </header>


    <!-- Left side menu -->
    <nav class="sidebar">

        <p class="menu-title">MENU</p>
        <a href="index.php">Home</a>
        <a href="destination.php">Destinations</a>
        <a href="package.php">Packages</a>
        <a href="services.php">Services</a>

        <div class="sub-menu">
            <a href="services.php#hotels">Hotels</a>
            <a href="services.php#transport">Transport</a>
            <a href="services.php#meals">Meals</a>
        </div>

        <a href="my-profile.php" class="active">My profile</a>

    </nav>


    <main>

        <!-- Back button -->
        <div>
            <button type="button" class="back-btn" onclick="goBack('index.php')">&larr; Back</button>
        </div>


        <!-- Profile card (the two cards must stay side by side without a space between them) -->
        <section class="card">

            <h3>Profile</h3>

            <p class="sub">Your personal details</p>

            <!-- Avatar (first letters of the name), name and role badge -->
            <div class="profile-top">
                <div class="avatar" id="avatar"><?php echo e($user->getInitials()); ?></div>
                <div class="who">
                    <p class="who-name" id="whoName"><?php echo e($user->getName()); ?></p>
                    <span class="badge"><?php echo e(ucfirst($user->getRole())); ?></span>
                </div>
            </div>

            <form action="my-profile.php" method="post" id="profileForm" novalidate>

                <fieldset class="form-section">

                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo e($name); ?>" autocomplete="name">
                    <span class="error"><?php echo e($errors["name"] ?? ""); ?></span>

                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo e($phone); ?>" autocomplete="tel">
                    <span class="error"><?php echo e($errors["phone"] ?? ""); ?></span>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo e($email); ?>" autocomplete="email">
                    <span class="error" id="emailError"><?php echo e($errors["email"] ?? ""); ?></span>

                    <label for="role">Role</label>
                    <input type="text" id="role" value="<?php echo e(ucfirst($user->getRole())); ?>" readonly>

                    <p class="note">Your role is set by the system and can't be changed here.</p>

                </fieldset>

                <p class="error" id="profileError"></p>

                <?php if ($profileSuccess !== ""): ?>
                <p class="success"><?php echo e($profileSuccess); ?></p>
                <?php endif; ?>

                <button type="submit" name="saveProfile" class="save-btn">Save changes</button>

            </form>

        </section><section class="card">

            <h3>Change password</h3>

            <p class="sub">Use at least 8 characters.</p>

            <!-- Change password card: current, new and confirm password (never printed back) -->
            <form action="my-profile.php" method="post" id="passwordForm" novalidate>

                <fieldset class="form-section">

                    <label for="current-password">Current password</label>
                    <input type="password" id="current-password" name="current-password" placeholder="Enter current password" autocomplete="current-password">
                    <span class="error"><?php echo e($errors["current"] ?? ""); ?></span>

                    <label for="new-password">New password</label>
                    <input type="password" id="new-password" name="new-password" placeholder="Enter new password" autocomplete="new-password">
                    <span class="error"><?php echo e($errors["new"] ?? ""); ?></span>

                    <label for="confirm-password">Confirm password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Repeat new password" autocomplete="new-password">
                    <span class="error"><?php echo e($errors["confirm"] ?? ""); ?></span>

                </fieldset>

                <p class="error" id="passwordError"></p>

                <?php if ($passwordSuccess !== ""): ?>
                <p class="success"><?php echo e($passwordSuccess); ?></p>
                <?php endif; ?>

                <button type="submit" name="savePassword" class="save-btn password-btn">Update password</button>

            </form>

        </section>

    </main>


    <script src="../js/my-profile.js"></script>

</body>

</html>
