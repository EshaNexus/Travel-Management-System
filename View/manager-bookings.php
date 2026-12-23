<?php require "../Model/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Bookings - Manager</title>
    <link rel="stylesheet" href="manager-bookings.css">
</head>
<body>
    <div class="page-heading">
        <span>MANAGER PANEL</span> |
        <strong>Customer bookings</strong>
    </div>
    <div class="page">
        <header class="topbar">
            <h2>Travel Manager</h2>
            <span class="admin-text">Manager panel</span>
            <a href="#" class="logout" onclick="logout(); return false;"> Logout </a>
        </header>
        <nav class="sidebar">
            <a href="manager-bookings.php" class="active">Bookings</a>
            <a href="traveler-details.php">Traveler details</a>
            <a href="trip-schedule.php">Trip schedule</a>
            <a href="cancel-requests.php">Cancel requests</a>
            <a href="manager-profile.php">My profile</a>
        </nav>
        <main class="main-content">
            <section class="content-box">
                <h3>Customer bookings</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Date</th>
                            <th>Booking</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#02</td>
                            <td>Lily Berry</td>
                            <td>Hill adventure</td>
                            <td>12 Dec 2026</td>
                            <td>
                                <span class="status pending">Pending</span>
                            </td>
                            <td>
                                <span class="status unpaid">Unpaid</span>
                            </td>
                            <td class="actions">
                                <button class="view-button" type="button" onclick="viewBooking(this)">View</button>
                                <button class="confirm-button" type="button" onclick="confirmBooking(this)">Confirm</button>
                                <button class="remove-button" type="button" onclick="removeBooking(this)">Remove</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#05</td>
                            <td>Rahim Sarker</td>
                            <td>Beach weekend</td>
                            <td>15 Dec 2026</td>
                            <td>
                                <span class="status pending">Pending</span>
                            </td>
                            <td>
                                <span class="status paid">Paid</span>
                            </td>
                            <td class="actions">
                                <button class="view-button" type="button" onclick="viewBooking(this)">View</button>
                                <button class="confirm-button" type="button" onclick="confirmBooking(this)">Confirm</button>
                                <button class="remove-button" type="button" onclick="removeBooking(this)">Remove</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#01</td>
                            <td>Valentina Lily</td>
                            <td>Beach weekend</td>
                            <td>18 Dec 2026</td>
                            <td>
                                <span class="status confirmed">Confirmed</span>
                            </td>
                            <td>
                                <span class="status paid">Paid</span>
                            </td>
                            <td class="actions">
                                <button class="view-button" type="button" onclick="viewBooking(this)">View</button>
                                <button class="confirm-button" type="button" onclick="confirmBooking(this)">Confirm</button>
                                <button class="remove-button" type="button" onclick="removeBooking(this)">Remove</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#03</td>
                            <td>Elowen Ianthe</td>
                            <td>Island escape</td>
                            <td>20 Dec 2026</td>
                            <td>
                                <span class="status cancel-requested">Cancel requested</span>
                            </td>
                            <td>
                                <span class="status paid">Paid</span>
                            </td>
                            <td class="actions">
                                <button class="view-button" type="button" onclick="viewBooking(this)">View</button>
                                <button class="confirm-button" type="button" onclick="confirmBooking(this)">Confirm</button>
                                <button class="remove-button" type="button" onclick="removeBooking(this)">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
    <script src="../Controller/manager-bookings.js"></script>
</body>
</html>
