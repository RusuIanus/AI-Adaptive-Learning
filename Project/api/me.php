<?php
require "bootstrap.php";

if (isset($_SESSION['user'])) {
    $stmt = $conn->prepare("SELECT id, name, email, role, email_verified FROM users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['user']);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user) {
        echo json_encode([
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email'],
            "role" => $user['role'],
            "email_verified" => (int)$user['email_verified']
        ]);
        exit;
    }
}

echo json_encode(null);
?>