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

$allowedTypes = ["All", "Beach", "Hills", "Tea garden", "Forest", "Island"];

// Search uses GET (it can be bookmarked)
$search = trim($_GET["search"] ?? "");
$type = $_GET["type"] ?? "All";
$errors = [];

// 1. validate the search text and the type
if ($search !== "" && strlen($search) < 2) {
    $errors["search"] = "Destination name must be at least 2 letters.";
} elseif ($search !== "" && !preg_match("/^[a-zA-Z ]+$/", $search)) {
    $errors["search"] = "Destination name can contain only letters and spaces.";
}

if (!in_array($type, $allowedTypes, true)) {
    $errors["type"] = "Please choose a valid destination type.";
}

// 2. no errors: search in the database, otherwise show all destinations
if (empty($errors)) {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT name, type, description, image FROM destinations WHERE name LIKE ? AND (type = ? OR ? = 'All') ORDER BY id");
    $stmt->bind_param("sss", $like, $type, $type);
} else {
    $stmt = $conn->prepare("SELECT name, type, description, image FROM destinations ORDER BY id");
}

$stmt->execute();
$result = $stmt->get_result();

$destinations = [];
while ($row = $result->fetch_assoc()) {
    $destinations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | Destinations</title>

    <link rel="stylesheet" href="../css/destination.css">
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
        <a href="destination.php" class="active">Destinations</a>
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

        <h2>Destinations</h2>


        <!-- Search box and type filter (sticky: the old values stay in the form) -->
        <form class="filter-box" action="destination.php" method="get" id="searchForm" novalidate>

            <div class="filter-item">
                <label for="searchBox">SEARCH</label>
                <input type="text" id="searchBox" name="search" value="<?php echo e($search); ?>" placeholder="Type destination name">
            </div>

            <button type="submit" class="btn">Search</button>

            <div class="filter-item">
                <label for="typeBox">FILTER</label>
                <select id="typeBox" name="type">
                    <?php foreach ($allowedTypes as $t): ?>
                    <option value="<?php echo e($t); ?>" <?php if ($type == $t) echo "selected"; ?>><?php echo ($t == "All") ? "All types" : e($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

        </form>


        <!-- Error message -->
        <p id="message" class="error"><?php echo e($errors["search"] ?? ($errors["type"] ?? "")); ?></p>


        <!-- Destination cards (printed from the database) -->
        <section class="card-row" id="cardRow">

            <?php if (count($destinations) == 0): ?>
            <p class="empty">No destination found. Try another name or type.</p>
            <?php endif; ?>

            <?php foreach ($destinations as $d): ?>
            <article class="card">

                <figure class="photo">
                    <figcaption><?php echo e($d["name"]); ?></figcaption>

                    <img src="../images/<?php echo e($d["image"]); ?>" alt="<?php echo e($d["name"] . " - " . $d["type"]); ?>" onerror="this.style.display='none'">
                </figure>

                <h3><?php echo e($d["name"]); ?></h3>

                <p class="type"><?php echo e(strtoupper($d["type"])); ?></p>

                <p><?php echo e($d["description"]); ?></p>

                <a href="package.php?destination=<?php echo urlencode($d["name"]); ?>" class="btn btn-outline">View packages</a>

            </article>
            <?php endforeach; ?>

        </section>

    </main>


    <script src="../js/destination.js"></script>

</body>

</html>
