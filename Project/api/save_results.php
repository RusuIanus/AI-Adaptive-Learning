<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "auth"]);
    exit;
}

$user = (int)$_SESSION['user'];
$subject = $_POST['subject'] ?? '';
$theta = max(-3, min(3, (float)($_POST['theta'] ?? 0)));
$score = (float)($_POST['score'] ?? 0);
$mode = $_POST['mode'] ?? 'test';
$totalQuestions = (int)($_POST['total_questions'] ?? 0);
$correctAnswers = (int)($_POST['correct_answers'] ?? 0);
$assignmentId = isset($_POST['assignment_id']) && $_POST['assignment_id'] !== '' ? (int)$_POST['assignment_id'] : null;

if ($mode !== 'test' && $mode !== 'practice') {
    $mode = 'test';
}

$stmt = $conn->prepare("
INSERT INTO results(user_id, subject, theta, score, mode, total_questions, correct_answers, assignment_id)
VALUES(?,?,?,?,?,?,?,?)
");
$stmt->bind_param("isddsiii", $user, $subject, $theta, $score, $mode, $totalQuestions, $correctAnswers, $assignmentId);
$stmt->execute();

$resultId = $conn->insert_id;
$mistakes = json_decode($_POST['mistakes'] ?? '[]', true);

if (is_array($mistakes) && count($mistakes) > 0) {
    $mistakeStmt = $conn->prepare("
    INSERT INTO mistakes(result_id, user_id, subject, topic, question, correct_answer, explanation)
    VALUES(?,?,?,?,?,?,?)
    ");

    foreach ($mistakes as $mistake) {
        $topic = $mistake['topic'] ?? 'General';
        $question = $mistake['question'] ?? '';
        $correct = $mistake['correct'] ?? '';
        $explanation = $mistake['explanation'] ?? '';

        $mistakeStmt->bind_param(
            "iisssss",
            $resultId,
            $user,
            $subject,
            $topic,
            $question,
            $correct,
            $explanation
        );
        $mistakeStmt->execute();
    }
}

$attempts = json_decode($_POST['attempts'] ?? '[]', true);
if (is_array($attempts) && count($attempts) > 0) {
    $attemptStmt = $conn->prepare("
    INSERT INTO question_attempts(result_id, question_id, user_id, subject, selected_answer, is_correct)
    VALUES(?,?,?,?,?,?)
    ");

    foreach ($attempts as $attempt) {
        $questionId = isset($attempt['question_id']) ? (int)$attempt['question_id'] : null;
        $selected = substr((string)($attempt['selected_answer'] ?? ''), 0, 1000);
        $isCorrect = !empty($attempt['is_correct']) ? 1 : 0;
        $attemptStmt->bind_param("iiissi", $resultId, $questionId, $user, $subject, $selected, $isCorrect);
        $attemptStmt->execute();
    }
}

echo json_encode(["saved" => true, "result_id" => $resultId]);
?>