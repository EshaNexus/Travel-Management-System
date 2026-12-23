<?php
session_start();
date_default_timezone_set("Asia/Dhaka");

// Session-based login protection (10-minute inactivity timeout)
if (!isset($_SESSION["user"]) ||
    !isset($_SESSION["login_time"]) ||
    (time() - $_SESSION["login_time"] > 600)) {

    session_unset();
    session_destroy();
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(array("login" => true));
    exit;
}

// Refresh activity time
$_SESSION["login_time"] = time();

// Database connection and current username
require __DIR__ . "/../member3_db.php";
$user = $_SESSION["user"];
?>
