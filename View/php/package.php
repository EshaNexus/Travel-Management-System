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

// Allowed values (whitelist)
$allowedDestinations = [];
$result = $conn->query("SELECT name FROM destinations ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $allowedDestinations[] = $row["name"];
}
$allowedPrices = ["Low", "Medium", "High"];
$allowedDurations = ["2 days", "3 days", "4 days or more"];
$allowedActivities = ["Riding", "Bungee jumping", "Paragliding"];

// 1. read the filters (GET, so the search can be bookmarked)
$destination = $_GET["destination"] ?? "";
$price = $_GET["price"] ?? "";
$duration = $_GET["duration"] ?? "";
$activities = $_GET["activity"] ?? [];
$errors = [];

// 2. validate the filters
if ($destination !== "" && !in_array($destination, $allowedDestinations, true)) {
    $errors["destination"] = "Please choose a valid destination.";
}

if ($price !== "" && !in_array($price, $allowedPrices, true)) {
    $errors["price"] = "Please choose a valid price range.";
}

if ($duration !== "" && !in_array($duration, $allowedDurations, true)) {
    $errors["duration"] = "Please choose a valid duration.";
}

if (!is_array($activities)) {
    $errors["activity"] = "Please choose valid activities only.";
    $activities = [];
} else {
    foreach ($activities as $a) {
        if (!in_array($a, $allowedActivities, true)) {
            $errors["activity"] = "Please choose valid activities only.";
        }
    }
}

// 3. read all packages from the database
$allPackages = [];
$result = $conn->query("SELECT id, name, destination, days, price, activities, images FROM packages ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $allPackages[] = $row;
}

// 4. keep only the packages that match the filters (only when there is no error)
$packages = [];
foreach ($allPackages as $p) {

    if (!empty($errors)) {
        $packages[] = $p;
        continue;
    }

    if ($destination !== "" && $p["destination"] != $destination) {
        continue;
    }

    if ($price == "Low" && $p["price"] >= 10000) {
        continue;
    }
    if ($price == "Medium" && ($p["price"] < 10000 || $p["price"] > 18000)) {
        continue;
    }
    if ($price == "High" && $p["price"] <= 18000) {
        continue;
    }

    if ($duration == "2 days" && $p["days"] != 2) {
        continue;
    }
    if ($duration == "3 days" && $p["days"] != 3) {
        continue;
    }
    if ($duration == "4 days or more" && $p["days"] < 4) {
        continue;
    }

    // every ticked activity must be in the package
    $packageActivities = explode(",", $p["activities"]);
    $hasAll = true;
    foreach ($activities as $a) {
        if (!in_array($a, $packageActivities, true)) {
            $hasAll = false;
        }
    }
    if (!$hasAll) {
        continue;
    }

    $packages[] = $p;
}

$errorText = "";
if (!empty($errors)) {
    $errorText = reset($errors);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | Packages</title>

    <link rel="stylesheet" href="../css/package.css">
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
        <a href="index.php">Home</a>
        <a href="destination.php">Destinations</a>
        <a href="package.php" class="active">Packages</a>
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
            <button type="button" class="back-btn" onclick="goBack('destination.php')">&larr; Back</button>
        </div>

        <h2>Tour packages</h2>

        <p id="countText" class="count">Showing <?php echo count($packages); ?> of <?php echo count($allPackages); ?> packages</p>


        <!-- Filters: destination, price, duration and activities (sticky form) -->
        <form class="filter-box" action="package.php" method="get" id="filterForm" novalidate>

            <div class="filter-item">
                <label for="destination" class="filter-title">DESTINATION</label>
                <select id="destination" name="destination">
                    <option value="">All</option>
                    <?php foreach ($allowedDestinations as $d): ?>
                    <option value="<?php echo e($d); ?>" <?php if ($destination == $d) echo "selected"; ?>><?php echo e($d); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-item">
                <label for="price" class="filter-title">PRICE RANGE</label>
                <select id="price" name="price">
                    <option value="">Any</option>
                    <?php foreach ($allowedPrices as $pr): ?>
                    <option value="<?php echo $pr; ?>" <?php if ($price == $pr) echo "selected"; ?>><?php echo $pr; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-item">
                <label for="duration" class="filter-title">DURATION</label>
                <select id="duration" name="duration">
                    <option value="">Any</option>
                    <?php foreach ($allowedDurations as $du): ?>
                    <option value="<?php echo $du; ?>" <?php if ($duration == $du) echo "selected"; ?>><?php echo $du; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-item">
                <span class="filter-title">ACTIVITIES</span>
                <div class="activities">
                    <?php foreach ($allowedActivities as $ac): ?>
                    <label class="check"><input type="checkbox" name="activity[]" value="<?php echo $ac; ?>" <?php if (in_array($ac, $activities, true)) echo "checked"; ?>><?php echo $ac; ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="button" class="btn btn-outline" onclick="window.location.href='package.php'">Clear filters</button>

            <button type="submit" class="btn">Search</button>

        </form>


        <!-- Error message -->
        <p id="message" class="message error"><?php echo e($errorText); ?></p>


        <!-- Package cards (printed from the database) -->
        <section class="card-grid" id="cardGrid">

            <?php if (count($packages) == 0): ?>
            <p class="message">No package matches your filters. Try other filters.</p>
            <?php endif; ?>

            <?php foreach ($packages as $p): ?>
            <?php $photos = explode(",", $p["images"]); ?>
            <article class="card">

                <figure class="photo">
                    <figcaption>Photo</figcaption>

                    <img src="../images/<?php echo e($photos[0]); ?>" alt="<?php echo e($p["name"] . " in " . $p["destination"]); ?>" onerror="this.style.display='none'">
                </figure>

                <h3><?php echo e($p["name"]); ?></h3>

                <p><?php echo e($p["destination"]); ?> | <?php echo e($p["days"]); ?> days, hotel + meals</p>

                <p>Tk <?php echo number_format($p["price"]); ?> per person</p>

                <div class="actions">
                    <a href="package-details.php?id=<?php echo e($p["id"]); ?>" class="btn btn-outline">Details</a>
                    <a href="package-details.php?id=<?php echo e($p["id"]); ?>#bookingForm" class="btn">Book now</a>
                </div>

            </article>
            <?php endforeach; ?>

        </section>

    </main>


    <script src="../js/package.js"></script>

</body>

</html>
