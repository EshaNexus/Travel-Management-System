<?php
require __DIR__ . "/member3_db.php";

// Create users table
$userTable = "CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $userTable)) {
    die("Error creating users table: " . mysqli_error($conn));
}

// Create bookings table
$bookingTable = "CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    package VARCHAR(100) NOT NULL,
    travel_date DATE NOT NULL,
    travelers INT NOT NULL,
    details TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    method VARCHAR(20) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (username)
)";
if (!mysqli_query($conn, $bookingTable)) {
    die("Error creating bookings table: " . mysqli_error($conn));
}

// Add a demo account only if it does not already exist
$username = "rahim";
$hash = password_hash("web123", PASSWORD_DEFAULT);
$fullName = "Rahim Uddin";
$phone = "01712345678";
$email = "rahim@gmail.com";
$stmt = mysqli_prepare($conn, "INSERT IGNORE INTO users
    (username, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $username, $hash, $fullName, $phone, $email);
mysqli_stmt_execute($stmt);

echo "Setup complete!<br>Demo login: rahim / web123<br>";
echo "<a href='../View/index.html'>Go to Login</a>";
?>
