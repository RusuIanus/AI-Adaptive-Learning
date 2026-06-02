<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$subject = $_GET['subject'] ?? '';

if ($subject === '') {
    $res = $conn->query("
    SELECT q.id, q.subject, q.topic, q.difficulty, q.question, q.question_type,
           COUNT(qa.id) AS attempts,
           COALESCE(SUM(qa.is_correct), 0) AS correct_count
    FROM questions q
    LEFT JOIN question_attempts qa ON qa.question_id = q.id
    GROUP BY q.id, q.subject, q.topic, q.difficulty, q.question, q.question_type
    ORDER BY attempts DESC, q.subject, q.id
    ");
} else {
    $stmt = $conn->prepare("
    SELECT q.id, q.subject, q.topic, q.difficulty, q.question, q.question_type,
           COUNT(qa.id) AS attempts,
           COALESCE(SUM(qa.is_correct), 0) AS correct_count
    FROM questions q
    LEFT JOIN question_attempts qa ON qa.question_id = q.id
    WHERE q.subject=?
    GROUP BY q.id, q.subject, q.topic, q.difficulty, q.question, q.question_type
    ORDER BY attempts DESC, q.id
    ");
    $stmt->bind_param("s", $subject);
    $stmt->execute();
    $res = $stmt->get_result();
}

$data = [];
while ($row = $res->fetch_assoc()) {
    $attempts = (int)$row['attempts'];
    $correct = (int)$row['correct_count'];
    $row['wrong_count'] = $attempts - $correct;
    $row['success_rate'] = $attempts > 0 ? round($correct / $attempts, 4) : null;
    $data[] = $row;
}

echo json_encode($data);
?>