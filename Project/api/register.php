<?php
require "bootstrap.php";

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$rawPass = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $rawPass === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields"]);
    exit;
}

$pass = password_hash($rawPass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
INSERT INTO users(name,email,password,role)
VALUES(?,?,?,'student')
");

$stmt->bind_param("sss", $name, $email, $pass);

if (!$stmt->execute()) {
    http_response_code(409);
    echo json_encode(["error" => "register"]);
    exit;
}

echo json_encode(["ok" => true]);
?>