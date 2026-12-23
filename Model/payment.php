<?php
header("Content-Type: application/json; charset=utf-8");
require "session/payment.php";
$errors = [];
$id = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method = $_POST["method"] ?? "";
    if (!isset($_SESSION["booking"])) {
        $errors["booking"] = "No booking found. Book a package first.";
    }
    if (!in_array($method, json_decode(file_get_contents("json/payment.json"), true)["methods"], true)) {
        $errors["method"] = "Choose a payment method.";
    }
    if ($method == "bKash") {
        if (!preg_match("/^01[3-9][0-9]{8}$/", trim($_POST["bkash"] ?? ""))) {
            $errors["bkash"] = "Enter a valid 11 digit bKash number.";
        }
        if (!preg_match("/^[A-Za-z0-9]{8,12}$/", trim($_POST["trx"] ?? ""))) {
            $errors["trx"] = "Transaction ID must be 8 to 12 letters or numbers.";
        }
    }
    if ($method == "Card") {
        if (!preg_match("/^[a-zA-Z .'-]{3,50}$/", trim($_POST["holder"] ?? ""))) {
            $errors["holder"] = "Enter the card holder name.";
        }
        if (!preg_match("/^[0-9]{4} ?[0-9]{4} ?[0-9]{4} ?[0-9]{4}$/", trim($_POST["card"] ?? ""))) {
            $errors["card"] = "Card number must be 16 digits.";
        }
        $expiry = str_replace(" ", "", $_POST["expiry"] ?? "");
        if (!preg_match("/^(0[1-9]|1[0-2])\/[0-9]{2}$/", $expiry) || "20" . substr($expiry, 3) . substr($expiry, 0, 2) < date("Ym")) {
            $errors["expiry"] = "Expiry must be MM/YY and not expired.";
        }
        if (!preg_match("/^[0-9]{3}$/", $_POST["cvv"] ?? "")) {
            $errors["cvv"] = "CVV must be 3 digits.";
        }
    }

    if (empty($errors)) {
        $b = $_SESSION["booking"];
        $details = json_encode($b["details"]);
        $status = "Confirmed";
        if ($method == "Cash") {
            $status = "Pending";
        }
        $today = date("Y-m-d");
        $stmt = $conn->prepare("INSERT INTO bookings (username, package, travel_date, travelers, details, total, method, status, created) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisisss", $user, $b["package"], $b["travel_date"], $b["travelers"], $details, $b["total"], $method, $status, $today);
        $stmt->execute();
        $id = $conn->insert_id;
        require "cookie/payment.php";
        unset($_SESSION["booking"]);
    }
}
echo json_encode(array("errors" => $errors, "id" => $id));
