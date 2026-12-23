<?php
header("Content-Type: application/json");   
session_start();
require "../Model/db.php";

$timeout = 1800; 
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}


if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    echo json_encode(array("error" => "Please sign in again."));
    exit;
}

if (time() - $_SESSION["login_time"] > $timeout) {
    echo json_encode(array("error" => "Your session expired. Please sign in again."));
    exit;
}


$extraPrices = ["Riding" => 1000, "Bungee jumping" => 2500, "Paragliding" => 3000];

$id = (int) ($_GET["id"] ?? 0);
$extras = $_GET["extra"] ?? [];


$stmt = $conn->prepare("SELECT name, price, activities FROM packages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$package = $stmt->get_result()->fetch_assoc();

if (!$package) {
    echo json_encode(array("error" => "Package is not valid."));
    exit;
}

if (!is_array($extras)) {
    echo json_encode(array("error" => "Please choose valid extra activities only."));
    exit;
}

$packageActivities = explode(",", $package["activities"]);
$extraTotal = 0;

foreach ($extras as $x) {
    if (!in_array($x, $packageActivities, true) || !isset($extraPrices[$x])) {
        echo json_encode(array("error" => "Please choose valid extra activities only."));
        exit;
    }
    $extraTotal = $extraTotal + $extraPrices[$x];
}

$total = $package["price"] + $extraTotal;

echo json_encode(array(
    "package" => e($package["name"]),
    "base" => (float)$package["price"],
    "extras" => $extraTotal,
    "total" => (float)$total,
    "base_text" => number_format($package["price"]),
    "extras_text" => number_format($extraTotal),
    "total_text" => number_format($total)
));   