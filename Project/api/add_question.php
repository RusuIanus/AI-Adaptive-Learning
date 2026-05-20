<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$subject = $_POST['subject'] ?? '';
$q = $_POST['question'] ?? '';
$a1 = $_POST['a1'] ?? '';
$a2 = $_POST['a2'] ?? '';
$a3 = $_POST['a3'] ?? '';
$c = (int)($_POST['correct'] ?? 0);
$topic = $_POST['topic'] ?? '';
$difficulty = $_POST['difficulty'] ?? 'easy';
$explanation = $_POST['explanation'] ?? '';

$stmt = $conn->prepare("
INSERT INTO questions(subject,difficulty,question,a1,a2,a3,correct,explanation,topic)
VALUES(?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param("ssssssiss", $subject, $difficulty, $q, $a1, $a2, $a3, $c, $explanation, $topic);
$stmt->execute();

echo json_encode(["ok" => true]);
?>