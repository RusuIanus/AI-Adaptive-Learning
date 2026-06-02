<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$teacherId = (int)$_SESSION['user'];

if ($name === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_name", "message" => "Completeaza numele grupei."]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO class_groups(name,description,created_by) VALUES(?,?,?)");
$stmt->bind_param("ssi", $name, $description, $teacherId);
$stmt->execute();

echo json_encode(["ok" => true, "group_id" => $conn->insert_id]);
?>