<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['error' => 'Only POST method allowed in this request']);
    return;
}

date_default_timezone_set('Asia/Jakarta');
$body = file_get_contents("php://input");

$filename = date('His') . '-request.txt';

if (!is_dir("logs")) {
    mkdir("logs");
}

file_put_contents("logs/$filename", $body);

echo json_encode(['message' => 'success']);
http_response_code(200);
