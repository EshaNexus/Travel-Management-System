<?php
header("Content-Type: application/json");   // tell the browser: this is JSON
session_start();
require "../Model/db.php";

$timeout = 1800; // session lifetime in seconds (30 minutes)

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Guard: only a logged in customer can get the data
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    echo json_encode(array("error" => "Please sign in again."));
    exit;
}

if (time() - $_SESSION["login_time"] > $timeout) {
    echo json_encode(array("error" => "Your session expired. Please sign in again."));
    exit;
}

$allowedTypes = ["All", "Beach", "Hills", "Tea garden", "Forest", "Island"];

// Same rules as destination.php: search text and type
$search = $_GET["search"] ?? "";
$type = $_GET["type"] ?? "All";

if (!is_string($search) || !is_string($type)) {
    echo json_encode(array("error" => "Please type a valid search."));
    exit;
}

$search = trim($search);

if ($search !== "" && strlen($search) < 2) {
    echo json_encode(array("error" => "Destination name must be at least 2 letters."));
    exit;
}

if ($search !== "" && !preg_match("/^[a-zA-Z ]+$/", $search)) {
    echo json_encode(array("error" => "Destination name can contain only letters and spaces."));
    exit;
}

if (!in_array($type, $allowedTypes, true)) {
    echo json_encode(array("error" => "Please choose a valid destination type."));
    exit;
}

// prepared statement = safe from SQL injection
$like = "%" . $search . "%";
$stmt = $conn->prepare("SELECT name, type, description, image FROM destinations WHERE name LIKE ? AND (type = ? OR ? = 'All') ORDER BY id");
$stmt->bind_param("sss", $like, $type, $type);
$stmt->execute();
$result = $stmt->get_result();

// every text is escaped with e(), so JavaScript can put it into the page safely
$list = array();
while ($row = $result->fetch_assoc()) {
    $list[] = array(
        "name" => e($row["name"]),
        "type" => e($row["type"]),
        "type_upper" => e(strtoupper($row["type"])),
        "description" => e($row["description"]),
        "image" => e($row["image"]),
        "link" => urlencode($row["name"])
    );
}

echo json_encode(array("count" => count($list), "destinations" => $list));   // PHP array -> JSON text
