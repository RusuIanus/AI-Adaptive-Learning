<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$q = $_POST['question'] ?? '';

$stmt = $conn->prepare("UPDATE questions SET question=? WHERE id=?");
$stmt->bind_param("si", $q, $id);
$stmt->execute();

echo json_encode(["updated" => true]);
?>