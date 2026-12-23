<?php
// Run this file ONE time: http://localhost/Travel_Management_PHP/php/setup.php
// It creates the database, the tables and the sample data.

$host = "localhost";
$user = "root";
$password = "";
$dbName = "travel_db";

// Connect to MySQL
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbName";
if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
mysqli_select_db($conn, $dbName);


//CREATE users TABLE

$userTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    city VARCHAR(50),
    role ENUM('customer', 'manager', 'admin') NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($userTable) !== TRUE) {
    die("Error creating users table: " . $conn->error);
}


//CREATE destinations TABLE

$destinationTable = "CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    type ENUM('Beach', 'Hills', 'Tea garden', 'Forest', 'Island') NOT NULL,
    description VARCHAR(255),
    image VARCHAR(100)
)";

if ($conn->query($destinationTable) !== TRUE) {
    die("Error creating destinations table: " . $conn->error);
}


//CREATE packages TABLE

$packageTable = "CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    destination VARCHAR(100) NOT NULL,
    days INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    max_people INT NOT NULL,
    hotel VARCHAR(100),
    meals VARCHAR(100),
    transport VARCHAR(100),
    activities VARCHAR(255),
    images VARCHAR(255)
)";

if ($conn->query($packageTable) !== TRUE) {
    die("Error creating packages table: " . $conn->error);
}


//CREATE itinerary TABLE (one row = one activity of one day)

$itineraryTable = "CREATE TABLE IF NOT EXISTS itinerary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    day_no INT NOT NULL,
    day_title VARCHAR(100) NOT NULL,
    time_text VARCHAR(10) NOT NULL,
    title VARCHAR(100) NOT NULL,
    note VARCHAR(255),
    UNIQUE (package_id, day_no, time_text)
)";

if ($conn->query($itineraryTable) !== TRUE) {
    die("Error creating itinerary table: " . $conn->error);
}


//CREATE services TABLE (hotels, transport and meals)

$serviceTable = "CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('hotel', 'transport', 'meal') NOT NULL,
    name VARCHAR(100) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    price_unit VARCHAR(20) NOT NULL,
    description VARCHAR(255),
    features VARCHAR(255),
    image VARCHAR(100)
)";

if ($conn->query($serviceTable) !== TRUE) {
    die("Error creating services table: " . $conn->error);
}


//INSERT DATA INTO users (passwords are saved as a hash)

$insertUsers = "INSERT IGNORE INTO users
(full_name, email, phone, city, role, password)
VALUES
('Esha Maria', 'esha@travel.com', '01700000000', 'Dhaka', 'customer', '" . password_hash("Esha@123", PASSWORD_DEFAULT) . "'),
('Manager User', 'manager@travel.com', '01700000002', 'Dhaka', 'manager', '" . password_hash("Manager@123", PASSWORD_DEFAULT) . "'),
('Admin User', 'admin@travel.com', '01700000001', 'Dhaka', 'admin', '" . password_hash("Admin@123", PASSWORD_DEFAULT) . "')
";

$conn->query($insertUsers);


//INSERT DATA INTO destinations

$insertDestinations = "INSERT IGNORE INTO destinations
(name, type, description, image)
VALUES
('Cox Bazar', 'Beach', 'The longest sea beach in the world.', 'cox-bazar.jpg'),
('Sajek', 'Hills', 'Beautiful hills above the clouds.', 'sajek.jpg'),
('Sylhet', 'Tea garden', 'Green tea gardens and waterfalls.', 'sylhet.jpg'),
('Bandarban', 'Hills', 'Hills, lakes and tribal culture.', 'bandarban.jpg'),
('Sundarbans', 'Forest', 'The largest mangrove forest.', 'sundarbans.jpg'),
('Saint Martin', 'Island', 'A small coral island in the sea.', 'saint-martin.jpg')
";

$conn->query($insertDestinations);


//INSERT DATA INTO packages

$insertPackages = "INSERT IGNORE INTO packages
(name, destination, days, price, max_people, hotel, meals, transport, activities, images)
VALUES
('Beach weekend', 'Cox Bazar', 3, 12000, 20, 'Hotel A (Deluxe)', 'Breakfast, dinner', 'AC bus', 'Riding', 'beach1.jpg,beach2.jpg,beach3.jpg,beach4.jpg'),
('Hill adventure', 'Sajek', 3, 15000, 15, 'Hotel B (Standard)', 'Breakfast, dinner', 'AC bus', 'Paragliding,Bungee jumping', 'hill1.jpg,hill2.jpg,hill3.jpg,hill4.jpg'),
('Tea garden trip', 'Sylhet', 2, 7000, 25, 'Hotel B (Standard)', 'Breakfast only', 'Train', 'Riding', 'tea1.jpg,tea2.jpg,tea3.jpg,tea4.jpg'),
('Island escape', 'Saint Martin', 4, 22000, 20, 'Hotel C (Suite)', 'Full board', 'AC bus and ship', 'Riding', 'island1.jpg,island2.jpg,island3.jpg,island4.jpg')
";

$conn->query($insertPackages);


//INSERT DATA INTO itinerary

$insertItinerary = "INSERT IGNORE INTO itinerary
(package_id, day_no, day_title, time_text, title, note)
VALUES
(1, 1, 'Journey and check-in', '07:00', 'Departure from Dhaka', 'AC bus from pickup point'),
(1, 1, 'Journey and check-in', '14:00', 'Hotel check-in', 'Room allotment and rest'),
(1, 1, 'Journey and check-in', '17:00', 'Sunset at the beach', 'Free time and photos'),
(1, 2, 'Beach and activities', '08:00', 'Breakfast', 'Included at the hotel'),
(1, 2, 'Beach and activities', '10:00', 'Sightseeing', 'Local spots with the guide'),
(1, 2, 'Beach and activities', '15:00', 'Horse riding', 'Optional extra activity'),
(1, 3, 'Check-out and return', '08:00', 'Breakfast', 'Included at the hotel'),
(1, 3, 'Check-out and return', '10:00', 'Hotel check-out', 'Collect luggage'),
(1, 3, 'Check-out and return', '11:00', 'Return journey', 'Back to Dhaka by bus'),
(2, 1, 'Journey to the hills', '06:00', 'Departure from Dhaka', 'AC bus to Khagrachari'),
(2, 1, 'Journey to the hills', '15:00', 'Jeep to Sajek', 'Hotel check-in'),
(2, 2, 'Hills and activities', '06:00', 'Sunrise above the clouds', 'Konglak hill'),
(2, 2, 'Hills and activities', '11:00', 'Paragliding', 'Optional extra activity'),
(2, 3, 'Check-out and return', '10:00', 'Hotel check-out', 'Back to Dhaka by bus'),
(3, 1, 'Tea gardens', '07:00', 'Train from Dhaka', 'Intercity train'),
(3, 1, 'Tea gardens', '15:00', 'Tea garden walk', 'Guided tour'),
(3, 2, 'Waterfall and return', '09:00', 'Waterfall visit', 'Short hike'),
(3, 2, 'Waterfall and return', '16:00', 'Return journey', 'Back to Dhaka by train'),
(4, 1, 'Journey to the island', '06:00', 'Bus to Teknaf', 'AC bus'),
(4, 2, 'Island day', '09:00', 'Ship to Saint Martin', 'Hotel check-in'),
(4, 3, 'Beach and coral', '10:00', 'Coral beach walk', 'Free time and photos'),
(4, 4, 'Return', '10:00', 'Ship and bus back', 'Back to Dhaka')
";

$conn->query($insertItinerary);


//INSERT DATA INTO services

$insertServices = "INSERT IGNORE INTO services
(category, name, price, price_unit, description, features, image)
VALUES
('hotel', 'Hotel A - Deluxe', 3500, 'night', 'Comfortable deluxe room with a sea view.', 'AC room with sea view|Breakfast included|Free Wi-Fi|Check-in 2 PM, check-out 11 AM', 'hotel-a.jpg'),
('hotel', 'Hotel B - Standard', 2200, 'night', 'Simple and clean room at a good price.', 'AC twin bed room|Near the main road|Free Wi-Fi|Check-in 2 PM, check-out 11 AM', 'hotel-b.jpg'),
('hotel', 'Hotel C - Suite', 5500, 'night', 'Large suite for families and small groups.', 'Living area and balcony|Breakfast included|Free Wi-Fi|Up to 4 guests', 'hotel-c.jpg'),
('transport', 'Bus - AC / Non-AC', 1200, 'person', 'Road trip by bus from Dhaka.', 'AC bus has reclining seats|Non-AC is cheaper|20 kg baggage|Pickup from fixed point', 'bus.jpg'),
('transport', 'Train - seat class', 900, 'person', 'Intercity train, comfortable and on time.', 'Choose shovan, snigdha or AC seat|Seat number on ticket|Baggage allowed as per rail rules', 'train.jpg'),
('transport', 'Air - economy', 6500, 'person', 'Fastest way to reach your destination.', 'One way economy ticket|20 kg baggage|Airport pickup not included', 'air.jpg'),
('meal', 'Breakfast only', 400, 'day', 'Start your day with local breakfast.', 'Served every morning|Tea or coffee included', 'breakfast.jpg'),
('meal', 'Half board', 1000, 'day', 'Breakfast and dinner every day.', 'Breakfast and dinner|Tea or coffee included|Lunch not included', 'half.jpg'),
('meal', 'Full board', 1600, 'day', 'All three meals every day.', 'Breakfast, lunch and dinner|Tea or coffee included|Best value for long trips', 'full.jpg')
";

$conn->query($insertServices);

echo "Database, tables, and sample data created successfully!<br>";
echo "Demo customer: esha@travel.com / Esha@123<br>";
echo "<a href='../View/php/signin.php'>Go to sign in page</a>";
?>
