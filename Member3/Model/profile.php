<?php
header("Content-Type: application/json; charset=utf-8");
require "session/dashboard.php";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if (!preg_match("/^[a-zA-Z .'-]{3,50}$/", $name)) {
        $errors["name"] = "Name must be 3 to 50 letters.";
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Phone must be 11 digits and start with 013 to 019.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, email = ? WHERE username = ?");
        $stmt->bind_param("ssss", $name, $phone, $email, $user);
        $stmt->execute();
    }
}
echo json_encode(array("errors" => $errors));
