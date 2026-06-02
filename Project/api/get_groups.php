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
    SELECT id, name, description, created_at
    FROM class_groups
    WHERE created_by=?
    ORDER BY created_at DESC, id DESC
    ");
    $stmt->bind_param("i", $userId);
} else {
    $stmt = $conn->prepare("
    SELECT g.id, g.name, g.description, g.created_at
    FROM class_groups g
    JOIN group_students gs ON gs.group_id = g.id
    WHERE gs.user_id=?
    ORDER BY g.created_at DESC, g.id DESC
    ");
    $stmt->bind_param("i", $userId);
}

$stmt->execute();
$groupsRes = $stmt->get_result();
$groups = [];

while ($group = $groupsRes->fetch_assoc()) {
    $group['students'] = [];
    if ($role === 'teacher') {
        $studentsStmt = $conn->prepare("
        SELECT u.id, u.name, u.email
        FROM group_students gs
        JOIN users u ON u.id = gs.user_id
        WHERE gs.group_id=?
        ORDER BY u.name
        ");
        $studentsStmt->bind_param("i", $group['id']);
        $studentsStmt->execute();
        $studentsRes = $studentsStmt->get_result();
        while ($student = $studentsRes->fetch_assoc()) {
            $group['students'][] = $student;
        }
    }
    $groups[] = $group;
}

echo json_encode($groups);
?>