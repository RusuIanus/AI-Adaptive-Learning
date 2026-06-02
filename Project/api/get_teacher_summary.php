<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$studentsRes = $conn->query("
SELECT
    u.id,
    u.name,
    u.email,
    COUNT(r.id) AS tests,
    COALESCE(AVG(r.score), 0) AS avg_score,
    COALESCE(AVG(r.theta), -0.5) AS avg_theta,
    MAX(r.created_at) AS last_test
FROM users u
LEFT JOIN results r ON r.user_id = u.id
WHERE u.role = 'student'
GROUP BY u.id, u.name, u.email
ORDER BY avg_score DESC, tests DESC, u.name
");

$students = [];
while ($row = $studentsRes->fetch_assoc()) {
    $students[] = $row;
}

$subjectsRes = $conn->query("
SELECT subject, COUNT(*) AS tests, AVG(score) AS avg_score, AVG(theta) AS avg_theta
FROM results
GROUP BY subject
ORDER BY subject
");

$subjects = [];
while ($row = $subjectsRes->fetch_assoc()) {
    $subjects[] = $row;
}

$weakRes = $conn->query("
SELECT m.subject, m.topic, COUNT(*) AS total
FROM mistakes m
GROUP BY m.subject, m.topic
ORDER BY total DESC, m.subject, m.topic
LIMIT 12
");

$weakTopics = [];
while ($row = $weakRes->fetch_assoc()) {
    $weakTopics[] = $row;
}

echo json_encode([
    "students" => $students,
    "subjects" => $subjects,
    "weak_topics" => $weakTopics
]);
?>