<?php
header("Content-Type: application/json; charset=utf-8");
require "session/dashboard.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"] ?? "";
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancel requested' WHERE id = ? AND username = ?");
    $stmt->bind_param("is", $id, $user);
    $stmt->execute();
}
echo json_encode(array("ok" => true));
