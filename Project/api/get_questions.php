<?php
require "bootstrap.php";

$subject = $_GET['subject'] ?? '';

if ($subject === '') {
    $res = $conn->query("
    SELECT id, subject, difficulty, question, a1, a2, a3, correct, explanation, topic, question_type, acceptable_answers, points
    FROM questions
    ORDER BY subject, id
    ");
} else {
    $stmt = $conn->prepare("
    SELECT id, subject, difficulty, question, a1, a2, a3, correct, explanation, topic, question_type, acceptable_answers, points
    FROM questions
    WHERE subject=?
    ORDER BY id
    ");
    $stmt->bind_param("s", $subject);
    $stmt->execute();
    $res = $stmt->get_result();
}

$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>