<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

$subject = trim($_POST['subject'] ?? '');
$q = trim($_POST['question'] ?? '');
$a1 = trim($_POST['a1'] ?? '');
$a2 = trim($_POST['a2'] ?? '');
$a3 = trim($_POST['a3'] ?? '');
$c = (int)($_POST['correct'] ?? 0);
$topic = trim($_POST['topic'] ?? '');
$difficulty = $_POST['difficulty'] ?? 'easy';
$explanation = trim($_POST['explanation'] ?? '');
$questionType = $_POST['question_type'] ?? 'single';
$acceptableAnswers = trim($_POST['acceptable_answers'] ?? '');

$allowedTypes = ['single', 'true_false', 'short'];
if (!in_array($questionType, $allowedTypes, true)) {
    $questionType = 'single';
}

if ($subject === '' || $q === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_fields"]);
    exit;
}

if ($questionType === 'true_false') {
    $a1 = $a1 !== '' ? $a1 : 'Adevarat';
    $a2 = $a2 !== '' ? $a2 : 'Fals';
    $a3 = '';
    $c = $c === 1 ? 1 : 0;
}

if ($questionType === 'short') {
    $a1 = $acceptableAnswers !== '' ? $acceptableAnswers : $a1;
    $a2 = '';
    $a3 = '';
    $c = 0;
    $acceptableAnswers = $acceptableAnswers !== '' ? $acceptableAnswers : $a1;
}

$stmt = $conn->prepare("
INSERT INTO questions(subject,difficulty,question,a1,a2,a3,correct,explanation,topic,question_type,acceptable_answers)
VALUES(?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param("ssssssissss", $subject, $difficulty, $q, $a1, $a2, $a3, $c, $explanation, $topic, $questionType, $acceptableAnswers);
$stmt->execute();

echo json_encode(["ok" => true]);
?>