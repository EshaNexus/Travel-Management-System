<?php
session_start();
require __DIR__ . "/db.php";
function e($value) {
return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
function clean($value) {
return is_string($value) ? trim($value) : "";
}
if (isset($_SESSION["user"])) {
header("Location: dashboard.php");
exit;
}
$name = "";
$phone = "";
$email = "";
$errors = [];
$message = "";
$messageType = "";
if (isset($_SESSION["account_created"])) {
$message = "Account created successfully! Sign in using your email as the username.";
$messageType = "success";
unset($_SESSION["account_created"]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = clean($_POST["name"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$email = clean($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm-password"] ?? "";
if (!is_string($password)) {
$password = "";
}
if (!is_string($confirmPassword)) {
$confirmPassword = "";
}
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
$errors["email"] = "Email must be 50 characters or fewer.";
} else {
$email = strtolower($email);
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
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
if (empty($errors)) {
$conn->query("CREATE TABLE IF NOT EXISTS customer_profiles (
user_id INT PRIMARY KEY,
full_name VARCHAR(50) NOT NULL,
phone VARCHAR(11) NOT NULL,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");
$hash = password_hash($password, PASSWORD_DEFAULT);
$conn->begin_transaction();
$stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $hash);
$stmt->execute();
$userId = $conn->insert_id;
$stmt = $conn->prepare("INSERT INTO customer_profiles (user_id, full_name, phone) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $userId, $name, $phone);
$stmt->execute();
$conn->commit();
$_SESSION["account_created"] = true;
header("Location: register.php");
exit;
}
}
