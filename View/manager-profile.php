<?php require "../Model/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Manager</title>
    <link rel="stylesheet" href="manager-profile.css">
</head>
<body>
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
            <a href="cancel-requests.php">Cancel requests</a>
            <a href="manager-profile.php" class="active">My profile</a>
        </nav>
        <main class="main-content">
            <div class="profile-container">
                <section class="content-box">
                    <h3>Profile</h3>
                    <p class="subtitle">Update your personal information</p>
                    <div class="user-info">
                        <div class="user-circle">M</div>
                        <div>
                            <strong><?php echo htmlspecialchars($_SESSION["user"]); ?></strong>
                            <span class="admin-badge">Travel Manager</span>
                        </div>
                    </div>
                    <form id="profileForm" method="post" action="manager-profile.php">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" placeholder="Your name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" id="email" name="email" placeholder="Your email">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <input type="text" id="role" value="Travel Manager" readonly>
                        </div>
                        <p class="error" id="profileError"></p>
                        <button type="submit" class="save-button">Save changes</button>
                    </form>
                </section>
                <section class="content-box">
                    <h3>Change password</h3>
                    <p class="subtitle">Use a strong password</p>
                    <form id="passwordForm" method="post" action="manager-profile.php">
                        <div class="form-group">
                            <label for="currentPassword">Current password</label>
                            <input type="password" id="currentPassword" placeholder="********">
                        </div>
                        <div class="form-group">
                            <label for="newPassword">New password</label>
                            <input type="password" id="newPassword" placeholder="********">
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword">Confirm password</label>
                            <input type="password" id="confirmPassword" placeholder="********">
                        </div>
                        <p class="error" id="passwordError"></p>
                        <button type="submit" class="save-button">Update password</button>
                    </form>
                </section>
            </div>
        </main>
    </div>
    <script src="../Controller/manager-profile.js"></script>
</body>
</html>
