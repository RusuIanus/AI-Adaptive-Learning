<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$subject = $_POST['subject'] ?? '';
$title = trim($_POST['title'] ?? '');

if ($subject === '' || $title === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields"]);
    exit;
}

$subjectStmt = $conn->prepare("SELECT id FROM subjects WHERE slug=?");
$subjectStmt->bind_param("s", $subject);
$subjectStmt->execute();
$subjectRow = $subjectStmt->get_result()->fetch_assoc();

if (!$subjectRow) {
    http_response_code(404);
    echo json_encode(["error" => "subject_not_found"]);
    exit;
}

$subjectId = (int)$subjectRow['id'];
$orderRes = $conn->query("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM knowledge_modules WHERE subject_id=" . $subjectId);
$sortOrder = (int)$orderRes->fetch_assoc()['next_order'];

$stmt = $conn->prepare("INSERT INTO knowledge_modules(subject_id, title, sort_order) VALUES(?,?,?)");
$stmt->bind_param("isi", $subjectId, $title, $sortOrder);
$stmt->execute();

echo json_encode(["ok" => true, "id" => $stmt->insert_id]);
?>