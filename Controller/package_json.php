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


$allowedDestinations = [];
$result = $conn->query("SELECT name FROM destinations ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $allowedDestinations[] = $row["name"];
}
$allowedPrices = ["Low", "Medium", "High"];
$allowedDurations = ["2 days", "3 days", "4 days or more"];
$allowedActivities = ["Riding", "Bungee jumping", "Paragliding"];


$destination = $_GET["destination"] ?? "";
$price = $_GET["price"] ?? "";
$duration = $_GET["duration"] ?? "";
$activities = $_GET["activity"] ?? [];


if (!is_string($destination) || ($destination !== "" && !in_array($destination, $allowedDestinations, true))) {
    echo json_encode(array("error" => "Please choose a valid destination."));
    exit;
}

if (!is_string($price) || ($price !== "" && !in_array($price, $allowedPrices, true))) {
    echo json_encode(array("error" => "Please choose a valid price range."));
    exit;
}

if (!is_string($duration) || ($duration !== "" && !in_array($duration, $allowedDurations, true))) {
    echo json_encode(array("error" => "Please choose a valid duration."));
    exit;
}

if (!is_array($activities)) {
    echo json_encode(array("error" => "Please choose valid activities only."));
    exit;
}

foreach ($activities as $a) {
    if (!in_array($a, $allowedActivities, true)) {
        echo json_encode(array("error" => "Please choose valid activities only."));
        exit;
    }
}


$allPackages = [];
$result = $conn->query("SELECT id, name, destination, days, price, activities, images FROM packages ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $allPackages[] = $row;
}


$list = array();
foreach ($allPackages as $p) {

    if ($destination !== "" && $p["destination"] != $destination) {
        continue;
    }

    if ($price == "Low" && $p["price"] >= 10000) {
        continue;
    }
    if ($price == "Medium" && ($p["price"] < 10000 || $p["price"] > 18000)) {
        continue;
    }
    if ($price == "High" && $p["price"] <= 18000) {
        continue;
    }

    if ($duration == "2 days" && $p["days"] != 2) {
        continue;
    }
    if ($duration == "3 days" && $p["days"] != 3) {
        continue;
    }
    if ($duration == "4 days or more" && $p["days"] < 4) {
        continue;
    }

    $packageActivities = explode(",", $p["activities"]);
    $hasAll = true;
    foreach ($activities as $a) {
        if (!in_array($a, $packageActivities, true)) {
            $hasAll = false;
        }
    }
    if (!$hasAll) {
        continue;
    }

   
    $photos = explode(",", $p["images"]);
    $list[] = array(
        "id" => (int)$p["id"],
        "name" => e($p["name"]),
        "destination" => e($p["destination"]),
        "days" => (int)$p["days"],
        "price_text" => number_format($p["price"]),
        "image" => e($photos[0])
    );
}

echo json_encode(array("count" => count($list), "total" => count($allPackages), "packages" => $list));   
