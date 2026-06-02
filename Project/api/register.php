<?php
require "bootstrap.php";

function respond($status, $payload) {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function emailDomainExists($email) {
    $atPosition = strrpos($email, '@');
    if ($atPosition === false) return false;

    $domain = substr($email, $atPosition + 1);
    if ($domain === '') return false;

    if (function_exists('dns_get_record')) {
        $records = @dns_get_record($domain, DNS_MX);
        return is_array($records) && count($records) > 0;
    }

    if (function_exists('checkdnsrr')) {
        return checkdnsrr($domain, 'MX');
    }

    return false;
}

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$rawPass = $_POST['password'] ?? '';
$testEmail = 'example@gmail.com';

if ($name === '' || $email === '' || $rawPass === '') {
    respond(400, ["error" => "missing_fields", "message" => "Completeaza numele, emailul si parola."]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, ["error" => "invalid_email", "message" => "Emailul nu are format corect."]);
}

if ($email !== $testEmail && !emailDomainExists($email)) {
    respond(400, [
        "error" => "email_domain_not_found",
        "message" => "Nu am gasit domeniul acestui email. Pentru teste poti folosi example@gmail.com."
    ]);
}

$checkStmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$existingUser = $checkStmt->get_result()->fetch_assoc();

if ($existingUser) {
    respond(409, ["error" => "email_exists", "message" => "Acest email este deja folosit."]);
}

$pass = password_hash($rawPass, PASSWORD_DEFAULT);
$verified = $email === $testEmail ? 1 : 0;

$stmt = $conn->prepare("
INSERT INTO users(name,email,password,role,email_verified)
VALUES(?,?,?,'student',?)
");
$stmt->bind_param("sssi", $name, $email, $pass, $verified);

if (!$stmt->execute()) {
    if ($conn->errno === 1062) {
        respond(409, ["error" => "email_exists", "message" => "Acest email este deja folosit."]);
    }
    respond(500, ["error" => "register", "message" => "Nu am putut crea profilul."]);
}

$payload = [
    "ok" => true,
    "requires_verification" => $verified === 0,
    "message" => $verified ? "Profilul a fost creat. Acum poti face login." : "Profilul a fost creat. Confirma emailul cu codul generat."
];

if (!$verified) {
    $userId = $conn->insert_id;
    $code = (string)random_int(100000, 999999);
    $verifyStmt = $conn->prepare("
    INSERT INTO email_verifications(user_id,email,code,expires_at)
    VALUES(?,?,?,DATE_ADD(NOW(), INTERVAL 15 MINUTE))
    ");
    $verifyStmt->bind_param("iss", $userId, $email, $code);
    $verifyStmt->execute();

    $payload["verification_code"] = $code;
    $payload["message"] .= " Pentru proiect, codul este afisat local: " . $code;
}

echo json_encode($payload);
?>