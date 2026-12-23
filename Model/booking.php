<?php
header("Content-Type: application/json; charset=utf-8");
require "session/booking.php";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prices = json_decode(file_get_contents("json/booking.json"), true);
    $id = $_POST["id"] ?? "";
    $date = trim($_POST["date"] ?? "");
    $travelers = trim($_POST["travelers"] ?? "");
    $room = $_POST["room"] ?? "";
    $meal = $_POST["meal"] ?? "";
    $transport = $_POST["transport"] ?? "";
    $extras = $_POST["extras"] ?? [];

    if (!isset($prices["packages"][$id])) {
        $errors["id"] = "Package not found.";
    }
    $d = DateTime::createFromFormat("Y-m-d", $date);
    if (!$d || $d->format("Y-m-d") !== $date || $date < date("Y-m-d")) {
        $errors["date"] = "Select today or a future date.";
    }
    $options = ["options" => ["min_range" => 1, "max_range" => 20]];
    if (filter_var($travelers, FILTER_VALIDATE_INT, $options) === false) {
        $errors["travelers"] = "Travelers must be 1 to 20.";
    }
    if (!isset($prices["room"][$room])) {
        $errors["room"] = "Please choose a room.";
    }
    if (!isset($prices["meal"][$meal])) {
        $errors["meal"] = "Please choose a meal plan.";
    }
    if (!isset($prices["transport"][$transport])) {
        $errors["transport"] = "Please choose a transport.";
    }
    $extraPrice = 0;
    foreach ($extras as $x) {
        if (!isset($prices["extras"][$x])) {
            $errors["extras"] = "Invalid extra selected.";
        } else {
            $extraPrice = $extraPrice + $prices["extras"][$x];
        }
    }

    if (empty($errors)) {
        $lines = array(
            "Package" => $prices["packages"][$id]["price"] * $travelers,
            "Hotel and room" => $prices["room"][$room],
            "Meals" => $prices["meal"][$meal] * $travelers,
            "Transport" => $prices["transport"][$transport] * $travelers,
            "Extras" => $extraPrice * $travelers
        );
        $sum = array_sum($lines);
        $lines["Discount"] = 0;
        if ($travelers >= 4) {
            $lines["Discount"] = -round($sum * 0.10);
        }
        require "cookie/booking.php";
        $_SESSION["booking"] = array(
            "package" => $prices["packages"][$id]["name"],
            "travel_date" => $date,
            "travelers" => $travelers,
            "details" => $lines,
            "total" => array_sum($lines)
        );
    }
}
echo json_encode(array("errors" => $errors));
