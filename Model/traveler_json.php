<?php
header("Content-Type: application/json");
$travelers = array(
    1 => array("id" => 1, "name" => "Valentina Lily", "phone" => "017XXXXXXXX", "people" => 2, "hotel" => "Hotel A - Deluxe", "meal" => "Half board", "transport" => "Bus | 8:00 AM", "activities" => "Riding", "requirements" => "Window seat"),
    4 => array("id" => 4, "name" => "Rahim Sarker", "phone" => "018XXXXXXXX", "people" => 3, "hotel" => "Hotel B - Standard", "meal" => "Breakfast only", "transport" => "Train | 7:30 AM", "activities" => "Paragliding", "requirements" => "None"),
    6 => array("id" => 6, "name" => "Lily Berry", "phone" => "019XXXXXXXX", "people" => 1, "hotel" => "Hotel C - Suite", "meal" => "Full board", "transport" => "Air | 10:00 AM", "activities" => "Bungee jumping", "requirements" => "Vegetarian meal")
);
$id = (int) ($_GET["id"] ?? 0);
if (isset($travelers[$id])) {
    echo json_encode($travelers[$id]);
} else {
    echo json_encode(array("error" => "Traveler not found"));
}
