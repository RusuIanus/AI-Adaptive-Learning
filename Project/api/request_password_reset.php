<?php
require "bootstrap.php";

$email = strtolower(trim($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "invalid_email", "message" => "Email invalid."]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["ok" => true, "message" => "Daca emailul exista, codul de resetare va fi generat."]);
    exit;
}

$code = (string)random_int(100000, 999999);
$insert = $conn->prepare("
INSERT INTO password_resets(email,code,expires_at)
VALUES(?,?,DATE_ADD(NOW(), INTERVAL 15 MINUTE))
");
$insert->bind_param("ss", $email, $code);
$insert->execute();

echo json_encode([
    "ok" => true,
    "reset_code" => $code,
    "message" => "Cod resetare generat pentru proiect: " . $code
]);
?>