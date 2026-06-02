<?php
require "bootstrap.php";

$email = strtolower(trim($_POST['email'] ?? ''));
$pass = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, name, email, role, password, email_verified FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();

$res = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user && password_verify($pass, $user['password'])) {
    if ((int)$user['email_verified'] !== 1) {
        http_response_code(403);
        echo json_encode([
            "error" => "email_not_verified",
            "message" => "Confirma emailul inainte de login."
        ]);
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    echo json_encode([
        "id" => $user['id'],
        "name" => $user['name'],
        "email" => $user['email'],
        "role" => $user['role'],
        "email_verified" => (int)$user['email_verified']
    ]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "login", "message" => "Email sau parola incorecta."]);
}
?>