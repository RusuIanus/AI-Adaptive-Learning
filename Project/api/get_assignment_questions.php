<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "auth"]);
    exit;
}

$userId = (int)$_SESSION['user'];
$assignmentId = (int)($_GET['assignment_id'] ?? 0);

$stmt = $conn->prepare("
SELECT a.id, a.title, a.subject, a.time_limit, a.question_count, a.due_at, g.name AS group_name
FROM assigned_tests a
JOIN class_groups g ON g.id = a.group_id
JOIN group_students gs ON gs.group_id = g.id
WHERE a.id=? AND gs.user_id=? AND a.status='published'
LIMIT 1
");
$stmt->bind_param("ii", $assignmentId, $userId);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();

if (!$assignment) {
    http_response_code(404);
    echo json_encode(["error" => "assignment_not_found"]);
    exit;
}

$subject = $assignment['subject'];
$limit = max(1, min(50, (int)$assignment['question_count']));

$questionsStmt = $conn->prepare("
SELECT id, subject, difficulty, question, a1, a2, a3, correct, explanation, topic, question_type, acceptable_answers, points
FROM questions
WHERE subject=?
ORDER BY RAND()
LIMIT ?
");
$questionsStmt->bind_param("si", $subject, $limit);
$questionsStmt->execute();
$questionsRes = $questionsStmt->get_result();
$questions = [];

while ($row = $questionsRes->fetch_assoc()) {
    $questions[] = $row;
}

echo json_encode([
    "assignment" => $assignment,
    "questions" => $questions
]);
?>