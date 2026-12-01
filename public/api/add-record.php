<?php
require_once "bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    send_json([
        "success" => false,
        "message" => "Method not allowed"
    ], 405);
}

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    send_json([
        "success" => false,
        "message" => "Invalid JSON payload"
    ], 400);
}

$name = trim($input["participant_name"] ?? "");
$email = trim($input["email"] ?? "");
$phone = trim($input["phone"] ?? "");
$eventName = trim($input["event_name"] ?? "");
$tickets = filter_var($input["tickets"] ?? 0, FILTER_VALIDATE_INT);

$allowedEvents = [
    "UCL Watch Party: PSG vs Real Madrid",
    "PSG Thailand Fan Meetup & Jersey Swap",
];

$errors = [];

if ($name === "") {
    $errors[] = "Participant name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{9,10}$/", $phone)) {
    $errors[] = "Phone number must be 9 to 10 digits.";
}

if (!in_array($eventName, $allowedEvents, true)) {
    $errors[] = "Please select a valid PSG event.";
}

if ($tickets === false || $tickets < 1 || $tickets > 5) {
    $errors[] = "Tickets must be between 1 and 5.";
}

if (!empty($errors)) {
    send_json([
        "success" => false,
        "message" => implode(" ", $errors)
    ], 422);
}

$registrations = read_registrations();

$newRecord = [
    "id" => "REG-" . strtoupper(substr(uniqid(), -6)),
    "participant_name" => htmlspecialchars($name, ENT_QUOTES, "UTF-8"),
    "email" => $email,
    "phone" => $phone,
    "event_name" => $eventName,
    "tickets" => $tickets,
    "status" => "Pending",
    "created_at" => date("Y-m-d H:i:s")
];

$registrations[] = $newRecord;

if (!save_registrations($registrations)) {
    send_json([
        "success" => false,
        "message" => "Failed to save registration data."
    ], 500);
}

send_json([
    "success" => true,
    "message" => "Registration completed successfully!",
    "data" => $newRecord
], 201);