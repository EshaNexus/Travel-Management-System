<?php
session_start();
require __DIR__ . "/member3_db.php";

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// returns the trimmed text, or "" if the value is not text (example: name[]=x)
function clean($value) {
    return is_string($value) ? trim($value) : "";
}

// Already logged in as a customer: no need to register again
if (isset($_SESSION["user"])) {
    header("Location: packages.html");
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
    $message = "Account created successfully! Sign in using your email as the username.";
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
    } elseif (strlen($email) > 50) {
        // the email is used as the username, which holds 50 characters
        $errors["email"] = "Email must be 50 characters or fewer.";
    } else {
        // the email must not belong to another user
        $email = strtolower($email);
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $email);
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
        // the password is saved as a hash, never as plain text
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // prepared statement = safe from SQL injection
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $email, $hash, $name, $phone, $email);
        $stmt->execute();

        $_SESSION["account_created"] = true;

        header("Location: register.php");
        exit;
    }
}
