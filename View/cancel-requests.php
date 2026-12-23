<?php require "../Model/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Requests - Manager</title>
    <link rel="stylesheet" href="cancel-requests.css">
</head>
<body>
    <div class="page-heading">
        <span>MANAGER PANEL</span> |
        <strong>Cancel requests</strong>
    </div>
    <div class="page">
        <header class="topbar">
            <h2>Travel Manager</h2>
            <span class="admin-text">Manager panel</span>
            <a href="#" class="logout" onclick="logout(); return false;">Logout</a>
        </header>
        <nav class="sidebar">
            <a href="manager-bookings.php">Bookings</a>
            <a href="traveler-details.php">Traveler details</a>
            <a href="trip-schedule.php">Trip schedule</a>
            <a href="cancel-requests.php" class="active">Cancel requests</a>
            <a href="manager-profile.php">My profile</a>
        </nav>
        <main class="main-content">
            <section class="content-box">
                <h3>Cancel requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Date</th>
                            <th>Reason</th>
                            <th>Paid</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#03</td>
                            <td>Valentina</td>
                            <td>Island escape</td>
                            <td>10.04.2026</td>
                            <td>Travel</td>
                            <td>15000</td>
                            <td>
                                <button class="approve-button" onclick="confirmRequest('approve')">Approve</button>
                                <button class="reject-button" onclick="confirmRequest('reject')">Reject</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#07</td>
                            <td>Lily</td>
                            <td>Hill adventure</td>
                            <td>12.09.2026</td>
                            <td>Trip</td>
                            <td>15000</td>
                            <td>
                                <button class="approve-button" onclick="confirmRequest('approve')">Approve</button>
                                <button class="reject-button" onclick="confirmRequest('reject')">Reject</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#09</td>
                            <td>Arian</td>
                            <td>Beach weekend</td>
                            <td>14.05.2025</td>
                            <td>Boating</td>
                            <td>Unpaid</td>
                            <td>
                                <button class="approve-button" onclick="confirmRequest('approve')">Approve</button>
                                <button class="reject-button" onclick="confirmRequest('reject')">Reject</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
            <div class="info-row">
                <section class="content-box info-box">
                    <h3>If approved</h3>
                    <div class="info-item">
                        <span>Booking status</span>
                        <span class="status cancelled">Cancelled</span>
                    </div>
                    <div class="info-item">
                        <span>Payment status</span>
                        <span class="status refund">Refund due</span>
                    </div>
                </section>
                <section class="content-box info-box">
                    <h3>If rejected</h3>
                    <div class="info-item">
                        <span>Booking status</span>
                        <span>Returns to earlier status</span>
                    </div>
                    <div class="info-item">
                        <span>Payment status</span>
                        <span>No change</span>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <script src="../Controller/cancel-requests.js"></script>
</body>
</html>
