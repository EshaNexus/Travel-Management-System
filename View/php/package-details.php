<?php
session_start();
require "../../Model/db.php";

$timeout = 1800; 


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


$extraPrices = ["Riding" => 1000, "Bungee jumping" => 2500, "Paragliding" => 3000];

$errors = [];
$extras = [];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST["id"] ?? "");
} else {
    $id = trim($_GET["id"] ?? "");
}

$options = ["options" => ["min_range" => 1]];
$package = null;

if (filter_var($id, FILTER_VALIDATE_INT, $options) !== false) {
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $package = $result->fetch_assoc();
}

if ($package) {

    $photos = explode(",", $package["images"]);
    $packageActivities = explode(",", $package["activities"]);

    $days = [];
    $stmt = $conn->prepare("SELECT day_no, day_title, time_text, title, note FROM itinerary WHERE package_id = ? ORDER BY day_no, time_text");
    $stmt->bind_param("i", $package["id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $days[$row["day_no"]]["title"] = $row["day_title"];
        $days[$row["day_no"]]["items"][] = $row;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $extras = $_POST["extras"] ?? [];

        if (!is_array($extras)) {
            $errors["extras"] = "Please choose valid extra activities only.";
            $extras = [];
        } else {
            foreach ($extras as $x) {
                if (!in_array($x, $packageActivities, true) || !isset($extraPrices[$x])) {
                    $errors["extras"] = "Please choose valid extra activities only.";
                }
            }
        }

        if (empty($errors)) {
            $_SESSION["trip"] = [
                "package_id" => $package["id"],
                "package_name" => $package["name"],
                "extras" => $extras
            ];
            header("Location: services.php?added=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Manager | Package details</title>

    <link rel="stylesheet" href="../css/package-details.css">
</head>

<body>


    <header class="page-header">
        <h2>Travel Manager</h2><span>Customer panel</span>
        <button type="button" onclick="logout()">Logout</button>
    </header>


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

        <div>
            <button type="button" class="back-btn" onclick="goBack('package.php')">&larr; Back</button>
        </div>

        <?php if (!$package): ?>

        <p class="error">Package is not valid. Please go back and <a href="package.php">choose a package</a>.</p>

        <?php else: ?>

        <section class="left">

            <figure class="gallery">
                <figcaption class="gallery-text">Photo</figcaption>
                <img src="../images/<?php echo e($photos[0]); ?>" alt="<?php echo e($package["name"]); ?> view" onerror="this.style.display='none'">
            </figure>

            <p class="caption"><?php echo e($package["name"]); ?> view</p>

            <div class="thumbs">
                <?php foreach ($photos as $i => $photo): ?>
                <div class="thumb">
                    Photo <?php echo $i + 1; ?>
                    <img src="../images/<?php echo e($photo); ?>" alt="<?php echo e($package["name"]); ?> photo <?php echo $i + 1; ?>" onerror="this.style.display='none'">
                </div>
                <?php endforeach; ?>
            </div>

            <div class="box">

                <h3>Itinerary</h3>

                <div>
                    <?php foreach ($days as $dayNo => $day): ?>
                    <details class="day" <?php if ($dayNo == 1) echo "open"; ?>>
                        <summary class="day-head">
                            <span class="day-no">Day <?php echo e($dayNo); ?></span>
                            <span class="day-title"><?php echo e($day["title"]); ?></span>
                            <span class="day-sign"></span>
                        </summary>
                        <div class="day-body">
                            <ul class="timeline">
                            <?php foreach ($day["items"] as $item): ?>
                            <li><time><?php echo e($item["time_text"]); ?></time><b><?php echo e($item["title"]); ?></b><span><?php echo e($item["note"]); ?></span></li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    </details>
                    <?php endforeach; ?>
                </div>

            </div>

        </section><aside class="right">

            <h2><?php echo e($package["name"]); ?></h2>

            <p class="meta"><?php echo e($package["days"]); ?> days, <?php echo e($package["days"] - 1); ?> nights &nbsp;|&nbsp; Tk <?php echo number_format($package["price"]); ?> per person</p>

            <ul class="facts">
                <li><?php echo e($package["destination"]); ?></li>
                <li><?php echo e($package["transport"]); ?></li>
                <li>Max <?php echo e($package["max_people"]); ?> people</li>
            </ul>

            <div class="box">
                <h3>Included</h3>
                <ul class="included">
                    <li><span class="tick">&#10003;</span>Hotel: <?php echo e($package["hotel"]); ?></li>
                    <li><span class="tick">&#10003;</span>Meals: <?php echo e($package["meals"]); ?></li>
                    <li><span class="tick">&#10003;</span>Transport: <?php echo e($package["transport"]); ?></li>
                    <li class="last"><span class="tick">&#10003;</span>Guide</li>
                </ul>
            </div>

            <form action="package-details.php" method="post" id="bookingForm" novalidate>

                <input type="hidden" id="packageId" name="id" value="<?php echo e($package["id"]); ?>">

                <div class="box">
                    <h3>Extra activities</h3>
                    <div>
                        <?php foreach ($packageActivities as $act): ?>
                        <label class="check"><input type="checkbox" name="extras[]" value="<?php echo e($act); ?>" <?php if (in_array($act, $extras, true)) echo "checked"; ?>> <?php echo e($act); ?> (+Tk <?php echo number_format($extraPrices[$act] ?? 0); ?>)</label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <p class="total" id="totalText">Package price: Tk <?php echo number_format($package["price"]); ?> per person</p>

                <p class="error" id="bookingError"><?php echo e($errors["extras"] ?? ""); ?></p>

                <button type="submit" class="btn btn-block">Book this package</button>

            </form>

        </aside>

        <?php endif; ?>

    </main>


    <script src="../js/package-details.js"></script>

</body>

</html>
