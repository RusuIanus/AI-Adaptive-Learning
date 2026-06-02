<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$groupId = (int)($_POST['group_id'] ?? 0);
$email = strtolower(trim($_POST['email'] ?? ''));
$teacherId = (int)$_SESSION['user'];

if ($groupId <= 0 || $email === '') {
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

$userStmt = $conn->prepare("SELECT id FROM users WHERE email=? AND role='student'");
$userStmt->bind_param("s", $email);
$userStmt->execute();
$student = $userStmt->get_result()->fetch_assoc();

if (!$student) {
    http_response_code(404);
    echo json_encode(["error" => "student_not_found", "message" => "Nu exista student cu acest email."]);
    exit;
}

$studentId = (int)$student['id'];
$insert = $conn->prepare("INSERT IGNORE INTO group_students(group_id,user_id) VALUES(?,?)");
$insert->bind_param("ii", $groupId, $studentId);
$insert->execute();

echo json_encode(["ok" => true]);
?>