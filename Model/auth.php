<?php
session_start();
$timeout = 60;
if (!isset($_SESSION["user"])) {
header("Location: login.php");
exit;
}
$age = time() - $_SESSION["login_time"];
if ($age > $timeout) {
session_unset();
session_destroy();
header("Location: login.php?expired=1");
exit;
}
$remaining = $timeout - $age;
