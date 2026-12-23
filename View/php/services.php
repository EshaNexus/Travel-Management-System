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

$errors = [];
$success = "";

// Names of all services of one category (used as the whitelist)
function serviceNames($conn, $category) {
    $names = [];
    $stmt = $conn->prepare("SELECT name FROM services WHERE category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $names[] = $row["name"];
    }
    return $names;
}

// Message after a package was added on the package details page
if (isset($_GET["added"]) && isset($_SESSION["trip"])) {
    $success = $_SESSION["trip"]["package_name"] . " is added to your trip. Now choose a hotel, transport and meal.";
}


// ---------- 1. Search (GET) ----------
$search = trim($_GET["search"] ?? "");

if ($search !== "" && strlen($search) < 2) {
    $errors["search"] = "Search text must be at least 2 characters.";
} elseif ($search !== "" && !preg_match("/^[a-zA-Z0-9 \/-]+$/", $search)) {
    $errors["search"] = "Search text can contain only letters, numbers and spaces.";
}


// ---------- 2. Save selection (POST) ----------
$hotel = $_SESSION["selection"]["hotel"] ?? "";
$transport = $_SESSION["selection"]["transport"] ?? "";
$meal = $_SESSION["selection"]["meal"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hotel = $_POST["hotel"] ?? "";
    $transport = $_POST["transport"] ?? "";
    $meal = $_POST["meal"] ?? "";

    if ($hotel === "" && $transport === "" && $meal === "") {
        $errors["selection"] = "Please select at least one hotel, transport or meal.";
    }

    if ($hotel !== "" && !in_array($hotel, serviceNames($conn, "hotel"), true)) {
        $errors["selection"] = "Please select a valid hotel.";
    }

    if ($transport !== "" && !in_array($transport, serviceNames($conn, "transport"), true)) {
        $errors["selection"] = "Please select a valid transport.";
    }

    if ($meal !== "" && !in_array($meal, serviceNames($conn, "meal"), true)) {
        $errors["selection"] = "Please select a valid meal plan.";
    }

    // no errors: keep the selection in the session (like a cart)
    if (empty($errors)) {
        $_SESSION["selection"] = [
            "hotel" => $hotel,
            "transport" => $transport,
            "meal" => $meal
        ];
        header("Location: services.php?saved=1");
        exit;
    }
}

if (isset($_GET["saved"])) {
    $success = "Your selection is saved successfully!";
}


// ---------- 3. Read the service cards from the database ----------
if ($search !== "" && empty($errors["search"])) {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM services WHERE name LIKE ? OR description LIKE ? ORDER BY id");
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM services ORDER BY id");
}

$stmt->execute();
$result = $stmt->get_result();

$cards = ["hotel" => [], "transport" => [], "meal" => []];
while ($row = $result->fetch_assoc()) {
    $cards[$row["category"]][] = $row;
}

// column title, section id and the chosen value for each category
$columns = [
    "hotel" => ["title" => "Hotels and rooms", "id" => "hotels", "chosen" => $hotel],
    "transport" => ["title" => "Transport", "id" => "transport", "chosen" => $transport],
    "meal" => ["title" => "Meals", "id" => "meals", "chosen" => $meal]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | Services</title>

    <link rel="stylesheet" href="../css/services.css">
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
        <a href="package.php">Packages</a>
        <a href="services.php" class="active">Services</a>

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
            <button type="button" class="back-btn" onclick="goBack('package.php')">&larr; Back</button>
        </div>

        <h2>Services</h2>

        <p class="sub-text">Choose a hotel, transport and meal plan for your trip.</p>

        <?php if ($success !== ""): ?>
        <p class="success"><?php echo e($success); ?></p>
        <?php endif; ?>


        <!-- Search box (the input and the button must stay side by side without a space) -->
        <form action="services.php" method="get" id="searchForm" novalidate>
            <div class="search-row">
                <input type="text" id="searchBox" name="search" value="<?php echo e($search); ?>" placeholder="Search hotels, transport or meals"><button type="submit" class="btn">Search</button>
            </div>
            <p class="error" id="searchError"><?php echo e($errors["search"] ?? ""); ?></p>
        </form>


        <!-- Select one hotel, transport and meal (cards are printed from the database) -->
        <form action="services.php" method="post" id="servicesForm" novalidate>

            <div class="services-row">

                <?php foreach ($columns as $category => $col): ?>
                <section class="column" id="<?php echo $col["id"]; ?>">

                    <h3><?php echo $col["title"]; ?></h3>

                    <div>

                    <?php if (count($cards[$category]) == 0): ?>
                    <p>Nothing found.</p>
                    <?php endif; ?>

                    <?php foreach ($cards[$category] as $s): ?>
                    <article class="card">

                        <figure class="photo">
                            <figcaption>Photo</figcaption>
                            <img src="../images/<?php echo e($s["image"]); ?>" alt="<?php echo e($s["name"]); ?>" onerror="this.style.display='none'">
                        </figure>

                        <h4><?php echo e($s["name"]); ?></h4>

                        <p>Tk <?php echo number_format($s["price"]); ?> / <?php echo e($s["price_unit"]); ?></p>

                        <details>
                            <summary>details</summary>
                            <div class="detail">
                                <p><?php echo e($s["description"]); ?></p>
                                <ul>
                                    <?php foreach (explode("|", $s["features"]) as $f): ?>
                                    <li><?php echo e($f); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </details>

                        <label class="pick"><input type="radio" name="<?php echo $category; ?>" value="<?php echo e($s["name"]); ?>" <?php if ($col["chosen"] == $s["name"]) echo "checked"; ?>> Select</label>

                    </article>
                    <?php endforeach; ?>

                    </div>

                </section>
                <?php endforeach; ?>

            </div>


            <!-- Selected items (kept in the session) -->
            <section class="summary">

                <h3>Your selection</h3>

                <?php if (isset($_SESSION["trip"])): ?>
                <p>Package: <?php echo e($_SESSION["trip"]["package_name"]); ?>
                    <?php if (count($_SESSION["trip"]["extras"]) > 0) echo " (Extras: " . e(implode(", ", $_SESSION["trip"]["extras"])) . ")"; ?></p>
                <?php endif; ?>

                <?php if (isset($_SESSION["selection"])): ?>
                <p>Hotel: <?php echo e($_SESSION["selection"]["hotel"] !== "" ? $_SESSION["selection"]["hotel"] : "---"); ?>
                    | Transport: <?php echo e($_SESSION["selection"]["transport"] !== "" ? $_SESSION["selection"]["transport"] : "---"); ?>
                    | Meal: <?php echo e($_SESSION["selection"]["meal"] !== "" ? $_SESSION["selection"]["meal"] : "---"); ?></p>
                <?php else: ?>
                <p>Click Select on a card, then save your selection.</p>
                <?php endif; ?>

                <p class="error" id="selectionError"><?php echo e($errors["selection"] ?? ""); ?></p>

                <button type="submit" class="btn">Save selection</button>

                <button type="reset" class="btn btn-outline">Clear selection</button>

            </section>

        </form>

    </main>


    <script src="../js/services.js"></script>

</body>

</html>
