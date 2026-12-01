<?php
require_once "bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    send_json([
        "success" => false,
        "message" => "Method not allowed"
    ], 405);
}

$registrations = read_registrations();

usort($registrations, function ($a, $b) {
    return strcmp($b["created_at"], $a["created_at"]);
});

send_json([
    "success" => true,
    "data" => $registrations
]);