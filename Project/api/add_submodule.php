<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$moduleId = (int)($_POST['module_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($moduleId <= 0 || $title === '' || $content === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields"]);
    exit;
}

$orderRes = $conn->query("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM knowledge_submodules WHERE module_id=" . $moduleId);
$sortOrder = (int)$orderRes->fetch_assoc()['next_order'];

$stmt = $conn->prepare("
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
VALUES(?,?,?,?)
");
$stmt->bind_param("issi", $moduleId, $title, $content, $sortOrder);
$stmt->execute();

echo json_encode(["ok" => true, "id" => $stmt->insert_id]);
?>