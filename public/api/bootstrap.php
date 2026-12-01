<?php
header("Content-Type: application/json; charset=UTF-8");

define(
    "DATA_FILE",
    dirname(__DIR__, 2) . "/data/registrations.json"
);

function send_json($data, $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
    exit;
}

function read_registrations()
{
    if (!file_exists(DATA_FILE)) {
        return [];
    }

    $content = file_get_contents(DATA_FILE);
    $registrations = json_decode($content, true);

    return is_array($registrations) ? $registrations : [];
}

function save_registrations($registrations)
{
    $json = json_encode(
        $registrations,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents(
        DATA_FILE,
        $json,
        LOCK_EX
    ) !== false;
}