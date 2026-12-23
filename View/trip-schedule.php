<?php require "../Model/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Schedule - Manager</title>
    <link rel="stylesheet" href="trip-schedule.css">
</head>
<body>
    <div class="page-heading">
        <span>MANAGER PANEL</span> |
        <strong>Trip schedule</strong>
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
            <a href="trip-schedule.php" class="active">Trip schedule</a>
            <a href="cancel-requests.php">Cancel requests</a>
            <a href="manager-profile.php">My profile</a>
        </nav>
        <main class="main-content">
            <section class="content-box">
                <h3>Update trip schedule</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="booking">Trip (confirmed booking)</label>
                        <select id="booking">
                            <option value="">Select booking</option>
                            <option value="#01">#01 - Valentina Lily</option>
                            <option value="#04">#04 - Rahim Sarker</option>
                            <option value="#06">#06 - Lily Berry</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date">Date and time</label>
                        <input type="datetime-local" id="date">
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <input type="text" id="notes" placeholder="Pickup, hotel">
                    </div>
                </div>
                <button type="button" class="update-button" onclick="updateSchedule()">Update</button>
            </section>
            <section class="content-box">
                <h3>Upcoming trips</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Departure</th>
                            <th>Schedule</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-id="#01">
                            <td>#01</td>
                            <td>Valentina Lily</td>
                            <td>Beach weekend</td>
                            <td class="departure">12 Dec 2026 10:00 AM</td>
                            <td>
                                <span class="status updated">Updated</span>
                            </td>
                            <td>
                                <button class="edit-button" onclick="editSchedule(this)">Edit</button>
                            </td>
                        </tr>
                        <tr data-id="#04">
                            <td>#04</td>
                            <td>Rahim Sarker</td>
                            <td>Tea garden trip</td>
                            <td class="departure">15 Dec 2026 09:00 AM</td>
                            <td>
                                <span class="status updated">Updated</span>
                            </td>
                            <td>
                                <button class="edit-button" onclick="editSchedule(this)">Edit</button>
                            </td>
                        </tr>
                        <tr data-id="#06">
                            <td>#06</td>
                            <td>Lily Berry</td>
                            <td>Hill adventure</td>
                            <td class="departure">Not set</td>
                            <td>
                                <span class="status not-set">Not set</span>
                            </td>
                            <td>
                                <button class="edit-button" onclick="editSchedule(this)">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
    <script src="../Controller/trip-schedule.js"></script>
</body>
</html>
