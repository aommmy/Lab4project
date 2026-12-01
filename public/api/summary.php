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
    return strcmp($b["created_at"] ?? "", $a["created_at"] ?? "");
});

$totalRegistrations = count($registrations);
$totalTickets = 0;
$confirmedCount = 0;
$pendingCount = 0;

foreach ($registrations as $record) {
    $totalTickets += (int)($record["tickets"] ?? 0);

    $status = $record["status"] ?? "Pending";
    if ($status === "Confirmed") {
        $confirmedCount++;
    } elseif ($status === "Pending") {
        $pendingCount++;
    }
}

send_json([
    "success" => true,
    "data" => [
        "total_registrations" => $totalRegistrations,
        "total_tickets" => $totalTickets,
        "confirmed_count" => $confirmedCount,
        "pending_count" => $pendingCount,
        "recent_registrations" => array_slice($registrations, 0, 5)
    ]
]);