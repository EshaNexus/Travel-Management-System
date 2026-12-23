<?php
header("Content-Type: application/json");   // tell the browser: this is JSON
session_start();
require "../Model/db.php";

$timeout = 1800; // session lifetime in seconds (30 minutes)

// Guard: only a logged in customer can get the data
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    echo json_encode(array("error" => "Please sign in again."));
    exit;
}

if (time() - $_SESSION["login_time"] > $timeout) {
    echo json_encode(array("error" => "Your session expired. Please sign in again."));
    exit;
}

$userId = (int) $_SESSION["user_id"];
$email = $_GET["email"] ?? "";

// same rules as my-profile.php
if (!is_string($email) || trim($email) === "") {
    echo json_encode(array("error" => "Please enter your email."));
    exit;
}

$email = strtolower(trim($email));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(array("error" => "Email is not valid (example: name@gmail.com)."));
    exit;
}

// the email must not belong to another user
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

echo json_encode(array("available" => !$row));   // true = nobody else uses this email
