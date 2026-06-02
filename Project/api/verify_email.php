<?php
require "bootstrap.php";

$email = strtolower(trim($_POST['email'] ?? ''));
$code = trim($_POST['code'] ?? '');

if ($email === '' || $code === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields", "message" => "Completeaza emailul si codul."]);
    exit;
}

$stmt = $conn->prepare("
SELECT ev.id, ev.user_id
FROM email_verifications ev
JOIN users u ON u.id = ev.user_id
WHERE ev.email=? AND ev.code=? AND ev.used_at IS NULL AND ev.expires_at >= NOW()
ORDER BY ev.id DESC
LIMIT 1
");
$stmt->bind_param("ss", $email, $code);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    http_response_code(400);
    echo json_encode(["error" => "invalid_code", "message" => "Cod invalid sau expirat."]);
    exit;
}

$userId = (int)$row['user_id'];
$verificationId = (int)$row['id'];

$updateUser = $conn->prepare("UPDATE users SET email_verified=1 WHERE id=?");
$updateUser->bind_param("i", $userId);
$updateUser->execute();

$updateCode = $conn->prepare("UPDATE email_verifications SET used_at=NOW() WHERE id=?");
$updateCode->bind_param("i", $verificationId);
$updateCode->execute();

echo json_encode(["ok" => true, "message" => "Email confirmat. Acum poti face login."]);
?>