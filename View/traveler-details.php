<?php require "../Model/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Details - Manager</title>
    <link rel="stylesheet" href="traveler-details.css">
</head>
<body>
    <div class="page">
        <header class="topbar">
            <h2>Travel Manager</h2>
            <span class="admin-text">Manager panel</span>
            <button class="logout" onclick="logout()">Logout</button>
        </header>
        <nav class="sidebar">
            <a href="manager-bookings.php">Bookings</a>
            <a href="traveler-details.php" class="active">Traveler details</a>
            <a href="trip-schedule.php">Trip schedule</a>
            <a href="cancel-requests.php">Cancel requests</a>
            <a href="manager-profile.php">My profile</a>
        </nav>
        <main class="main-content">
            <section class="details-box">
                <h3>Traveler details</h3>
                <label for="booking">Select booking</label>
                <select id="booking" onchange="getTraveler()">
                    <option value="0">-- choose --</option>
                    <option value="1">Booking #01 - Beach weekend</option>
                    <option value="4">Booking #04 - Tea garden trip</option>
                    <option value="6">Booking #06 - Hill adventure</option>
                </select>
                <p id="msg" class="error"></p>
                <div class="details">
                    <div class="detail-row">
                        <span>Traveler name</span>
                        <span id="tName">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Phone</span>
                        <span id="tPhone">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Number of people</span>
                        <span id="tPeople">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Hotel and room</span>
                        <span id="tHotel">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Meal plan</span>
                        <span id="tMeal">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Transport and pickup</span>
                        <span id="tTransport">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Extra activities</span>
                        <span id="tActivities">--</span>
                    </div>
                    <div class="detail-row">
                        <span>Special requirements</span>
                        <span id="tRequirements">--</span>
                    </div>
                </div>
            </section>
            <section class="checklist-box">
                <h3>Arrangement checklist</h3>
                <div class="check-item">
                    <input type="checkbox" id="hotel" checked>
                    <label for="hotel">Hotel and room reserved</label>
                </div>
                <div class="check-item">
                    <input type="checkbox" id="meals" checked>
                    <label for="meals">Meals arranged</label>
                </div>
                <div class="check-item">
                    <input type="checkbox" id="transport">
                    <label for="transport">Transport booked</label>
                </div>
                <div class="check-item">
                    <input type="checkbox" id="pickup">
                    <label for="pickup">Pickup time informed</label>
                </div>
                <div class="check-item">
                    <input type="checkbox" id="activities">
                    <label for="activities">Activities arranged</label>
                </div>
                <button class="save-button" onclick="saveChecklist()">  Save checklist </button>
            </section>
        </main>
    </div>
    <script src="../Controller/traveler-details.js"></script>
</body>
</html>
