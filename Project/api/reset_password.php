<?php
require "bootstrap.php";

$email = strtolower(trim($_POST['email'] ?? ''));
$code = trim($_POST['code'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $code === '' || $password === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields", "message" => "Completeaza emailul, codul si parola noua."]);
    exit;
}

$stmt = $conn->prepare("
SELECT id
FROM password_resets
WHERE email=? AND code=? AND used_at IS NULL AND expires_at >= NOW()
ORDER BY id DESC
LIMIT 1
");
$stmt->bind_param("ss", $email, $code);
$stmt->execute();
$reset = $stmt->get_result()->fetch_assoc();

if (!$reset) {
    http_response_code(400);
    echo json_encode(["error" => "invalid_code", "message" => "Cod invalid sau expirat."]);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$update->bind_param("ss", $hash, $email);
$update->execute();

$resetId = (int)$reset['id'];
$used = $conn->prepare("UPDATE password_resets SET used_at=NOW() WHERE id=?");
$used->bind_param("i", $resetId);
$used->execute();

echo json_encode(["ok" => true, "message" => "Parola a fost schimbata."]);
?>