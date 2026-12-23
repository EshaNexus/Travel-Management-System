<?php
header("Content-Type: application/json; charset=utf-8");
require "session/invoice.php";

if (isset($_GET["id"]) && $_GET["id"] != "") {
    require "cookie/invoice.php";
}
$stmt = $conn->prepare("SELECT * FROM bookings WHERE username = ? ORDER BY id DESC");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
$bookings = array();
while ($row = $result->fetch_assoc()) {
    $row["details"] = json_decode($row["details"], true);
    $bookings[] = $row;
}

$data = array("bookings" => $bookings);
$data["headings"] = json_decode(file_get_contents("json/invoice.json"), true);
$data["last_invoice"] = $_COOKIE["last_invoice"] ?? "";
echo json_encode($data);
