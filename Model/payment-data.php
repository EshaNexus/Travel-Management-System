<?php
header("Content-Type: application/json; charset=utf-8");
require "session/payment.php";

$data = array("draft" => $_SESSION["booking"] ?? null);
$data["last_method"] = $_COOKIE["last_method"] ?? "Card";
echo json_encode($data);
