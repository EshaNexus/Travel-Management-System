<?php
session_start();
require __DIR__ . "/member3_db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT username, password_hash FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $account = mysqli_fetch_assoc($result);

    if ($account && password_verify($password, $account["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $account["username"];
        $_SESSION["login_time"] = time();
        header("Location: packages.html");
        exit;
    }
    $error = "Incorrect username or password.";
}
