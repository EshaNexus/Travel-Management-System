<?php
session_start();
require "../../Model/db.php";

$timeout = 1800; // session lifetime in seconds (30 minutes)

// Guard: only a logged in customer can open this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: signin.php");
    exit;
}

$age = time() - $_SESSION["login_time"];

if ($age > $timeout) {
    session_unset();
    session_destroy();
    header("Location: signin.php?expired=1");
    exit;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Popular destinations (first 3 from the database)
$destinations = [];
$result = $conn->query("SELECT name, type, image FROM destinations ORDER BY id LIMIT 3");
while ($row = $result->fetch_assoc()) {
    $destinations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | Home</title>

    <link rel="stylesheet" href="../css/Home.css">
</head>

<body>


    <!-- Top bar: logo, panel name and logout button -->
    <header class="page-header">
        <h2>Travel Manager</h2><span>Customer panel</span>
        <button type="button" onclick="logout()">Logout</button>
    </header>


    <!-- Left side menu -->
    <nav class="sidebar">

        <p class="menu-title">MENU</p>
        <a href="index.php" class="active">Home</a>
        <a href="destination.php">Destinations</a>
        <a href="package.php">Packages</a>
        <a href="services.php">Services</a>

        <div class="sub-menu">
            <a href="services.php#hotels">Hotels</a>
            <a href="services.php#transport">Transport</a>
            <a href="services.php#meals">Meals</a>
        </div>

        <a href="my-profile.php">My profile</a>

    </nav>


    <main>

        <!-- Back button -->
        <div>
            <button type="button" class="back-btn" onclick="goBack('index.php')">&larr; Back</button>
        </div>


        <!-- Hero: heading, search box and main photo -->
        <section class="hero">

            <div class="hero-text">

                <p>Welcome, <?php echo e($_SESSION["user_name"]); ?>!</p>

                <h1>Plan your next trip in one place</h1>

                <p>Hotel, transport, meals and activities in one package.</p>

                <!-- The search is checked by PHP on destination.php -->
                <form action="destination.php" method="get" id="searchForm" novalidate>

                    <label for="searchText">Where to?</label>

                    <div class="search-box">
                        <input type="text" id="searchText" name="search" placeholder="Search destination">

                        <button type="submit" class="btn">Search</button>
                    </div>

                    <p id="error" class="error"></p>

                </form>

            </div>

            <figure class="photo hero-photo">

                <figcaption>Hero photo</figcaption>

                <img src="../images/hero.jpg" alt="A sunny beach with palm trees and a red umbrella" onerror="this.style.display='none'">

            </figure>

        </section>


        <!-- Popular destinations (printed from the database) -->
        <section class="section">

            <h3>Popular destinations</h3>

            <div class="card-row">

                <?php foreach ($destinations as $d): ?>
                <article class="card">

                    <figure class="photo">
                        <figcaption><?php echo e($d["type"]); ?></figcaption>

                        <img src="../images/<?php echo e($d["image"]); ?>" alt="<?php echo e($d["name"]); ?>" onerror="this.style.display='none'">
                    </figure>

                    <h4><?php echo e($d["name"]); ?></h4>

                    <a href="destination.php?search=<?php echo urlencode($d["name"]); ?>" class="btn">Explore</a>

                </article>
                <?php endforeach; ?>

            </div>

        </section>


        <!-- Special offers -->
        <section class="section">

            <h3>Special offers</h3>

            <div class="offer-row">

                <article class="card">

                    <figure class="photo">
                        <figcaption>Cox Bazar</figcaption>

                        <img src="../images/cox-bazar.jpg" alt="Cox Bazar beach for the beach weekend offer" onerror="this.style.display='none'">
                    </figure>

                    <h4>Beach Weekend - 10% off</h4>

                    <p>3 days trip with hotel and meals at a special price.</p>

                    <a href="package-details.php?id=1" class="btn">Book now</a>

                </article>

                <article class="card">

                    <figure class="photo">
                        <figcaption>Sajek</figcaption>

                        <img src="../images/sajek.jpg" alt="Sajek hills for the hill adventure offer" onerror="this.style.display='none'">
                    </figure>

                    <h4>Hill Adventure - 15% off</h4>

                    <p>Enjoy the hills with riding and paragliding.</p>

                    <a href="package-details.php?id=2" class="btn">Book now</a>

                </article>

            </div>

        </section>


        <!-- About and contact -->
        <footer class="contact-box">

            <h3>About and contact</h3>

            <p>About: Travel Manager helps you plan trips easily.</p>

            <p>Contact: info@travelmanager.com | 01700000000</p>

            <p class="links">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">YouTube</a>
            </p>

        </footer>

    </main>


    <script src="../js/Home.js"></script>

</body>

</html>
