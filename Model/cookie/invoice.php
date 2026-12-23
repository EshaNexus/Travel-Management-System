<?php
$invoiceId = (string)($_GET["id"] ?? "");
setcookie("last_invoice", $invoiceId, [
    "expires" => time() + (86400 * 30),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);
