<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$res = $conn->query("
SELECT u.name, u.email, r.subject, r.theta, r.score, r.mode, r.total_questions, r.correct_answers, r.created_at
FROM results r
JOIN users u ON u.id = r.user_id
ORDER BY r.created_at DESC, r.id DESC
");

$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>