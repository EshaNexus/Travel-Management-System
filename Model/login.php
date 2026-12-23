<?php
session_start();
require "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$stmt = $conn->prepare("SELECT password_hash FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
if ($row && password_verify($password, $row["password_hash"])) {
session_regenerate_id(true);
$_SESSION["user"] = $username;
$_SESSION["login_time"] = time();
header("Location: ../View/dashboard.php");
exit;
}
$_SESSION["error"] = "Wrong username or password";
}
header("Location: ../View/login.php");
exit;
