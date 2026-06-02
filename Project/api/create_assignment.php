<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$teacherId = (int)$_SESSION['user'];
$groupId = (int)($_POST['group_id'] ?? 0);
$subject = trim($_POST['subject'] ?? '');
$title = trim($_POST['title'] ?? '');
$dueAt = trim($_POST['due_at'] ?? '');
$timeLimit = max(30, (int)($_POST['time_limit'] ?? 120));
$questionCount = max(1, min(50, (int)($_POST['question_count'] ?? 10)));

if ($groupId <= 0 || $subject === '' || $title === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields"]);
    exit;
}

$groupStmt = $conn->prepare("SELECT id FROM class_groups WHERE id=? AND created_by=?");
$groupStmt->bind_param("ii", $groupId, $teacherId);
$groupStmt->execute();
if (!$groupStmt->get_result()->fetch_assoc()) {
    http_response_code(404);
    echo json_encode(["error" => "group_not_found"]);
    exit;
}

$dueSql = $dueAt !== '' ? date('Y-m-d H:i:s', strtotime($dueAt)) : null;

$stmt = $conn->prepare("
INSERT INTO assigned_tests(teacher_id,group_id,subject,title,due_at,time_limit,question_count,status)
VALUES(?,?,?,?,?,?,?,'published')
");
$stmt->bind_param("iisssii", $teacherId, $groupId, $subject, $title, $dueSql, $timeLimit, $questionCount);
$stmt->execute();

echo json_encode(["ok" => true, "assignment_id" => $conn->insert_id]);
?>