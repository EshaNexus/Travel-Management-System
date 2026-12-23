<?php
setcookie("last_method", $method, [
    "expires" => time() + (86400 * 30),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);
