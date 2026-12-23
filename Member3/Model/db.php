<?php
$host = "localhost";
$user = "root";
$password = "";
$dbName = "travel_manager";

// Connect to MySQL server
$conn = mysqli_connect($host, $user, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it does not exist
$sql = "CREATE DATABASE IF NOT EXISTS `$dbName`";
if (!mysqli_query($conn, $sql)) {
    die("Error creating database: " . mysqli_error($conn));
}

// Select database
if (!mysqli_select_db($conn, $dbName)) {
    die("Database selection failed: " . mysqli_error($conn));
}

// Use utf8mb4
mysqli_set_charset($conn, "utf8mb4");
?>
