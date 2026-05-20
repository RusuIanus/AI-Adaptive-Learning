<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "auth"]);
    exit;
}

$user = (int)$_SESSION['user'];
$subject = $_POST['subject'] ?? '';
$theta = (float)($_POST['theta'] ?? 0);
$score = (float)($_POST['score'] ?? 0);
$mode = $_POST['mode'] ?? 'test';
$totalQuestions = (int)($_POST['total_questions'] ?? 0);
$correctAnswers = (int)($_POST['correct_answers'] ?? 0);

if ($mode !== 'test' && $mode !== 'practice') {
    $mode = 'test';
}

$stmt = $conn->prepare("
INSERT INTO results(user_id, subject, theta, score, mode, total_questions, correct_answers)
VALUES(?,?,?,?,?,?,?)
");
$stmt->bind_param("isddsii", $user, $subject, $theta, $score, $mode, $totalQuestions, $correctAnswers);
$stmt->execute();

$resultId = $stmt->insert_id;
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

echo json_encode(["saved" => true, "result_id" => $resultId]);
?>