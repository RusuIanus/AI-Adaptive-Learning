<?php
$conn = new mysqli("localhost", "root", "", "ai_learning");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

$conn->set_charset("utf8mb4");
?>