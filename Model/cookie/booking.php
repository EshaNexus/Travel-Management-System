<?php
setcookie("last_package", $id, [
    "expires" => time() + (86400 * 30),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);
