<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM questions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["deleted" => true]);
?>