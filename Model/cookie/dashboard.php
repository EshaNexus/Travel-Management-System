<?php
setcookie("last_visit", date("Y-m-d H:i"), [
    "expires" => time() + (86400 * 30),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);
