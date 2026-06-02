<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "auth"]);
    exit;
}

$userId = (int)$_SESSION['user'];
$role = $_SESSION['role'] ?? 'student';

if ($role === 'teacher') {
    $stmt = $conn->prepare("
    SELECT a.id, a.title, a.subject, a.due_at, a.time_limit, a.question_count, a.status,
           g.name AS group_name,
           COUNT(DISTINCT gs.user_id) AS student_count,
           COUNT(DISTINCT r.id) AS completed_count
    FROM assigned_tests a
    JOIN class_groups g ON g.id = a.group_id
    LEFT JOIN group_students gs ON gs.group_id = g.id
    LEFT JOIN results r ON r.assignment_id = a.id
    WHERE a.teacher_id=?
    GROUP BY a.id, a.title, a.subject, a.due_at, a.time_limit, a.question_count, a.status, g.name
    ORDER BY a.created_at DESC, a.id DESC
    ");
    $stmt->bind_param("i", $userId);
} else {
    $stmt = $conn->prepare("
    SELECT a.id, a.title, a.subject, a.due_at, a.time_limit, a.question_count, a.status,
           g.name AS group_name,
           r.id AS result_id,
           r.score,
           r.created_at AS completed_at
    FROM assigned_tests a
    JOIN class_groups g ON g.id = a.group_id
    JOIN group_students gs ON gs.group_id = g.id
    LEFT JOIN results r ON r.assignment_id = a.id AND r.user_id = gs.user_id
    WHERE gs.user_id=? AND a.status='published'
    ORDER BY COALESCE(a.due_at, '2999-12-31') ASC, a.created_at DESC
    ");
    $stmt->bind_param("i", $userId);
}

$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>