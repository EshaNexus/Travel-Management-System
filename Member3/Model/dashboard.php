<?php
header("Content-Type: application/json; charset=utf-8");
require "session/dashboard.php";
require "cookie/dashboard.php";

$stmt = $conn->prepare("SELECT full_name, phone, email FROM users WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT * FROM bookings WHERE username = ? ORDER BY id DESC");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
$bookings = array();
while ($row = $result->fetch_assoc()) {
    $row["details"] = json_decode($row["details"], true);
    $bookings[] = $row;
}

$data = array("profile" => $profile, "bookings" => $bookings);
$data["canCancel"] = json_decode(file_get_contents("json/dashboard.json"), true)["canCancel"];
$data["last_visit"] = $_COOKIE["last_visit"] ?? "";
echo json_encode($data);
