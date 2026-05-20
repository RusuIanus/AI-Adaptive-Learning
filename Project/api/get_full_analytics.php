<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode([
        "results" => [],
        "subject_summary" => [],
        "weak_topics" => [],
        "badges" => [],
        "plan" => []
    ]);
    exit;
}

$user = (int)$_SESSION['user'];

$stmt = $conn->prepare("
SELECT id, subject, theta, score, mode, total_questions, correct_answers, created_at
FROM results
WHERE user_id=?
ORDER BY created_at, id
");
$stmt->bind_param("i", $user);
$stmt->execute();
$res = $stmt->get_result();
$results = [];

while ($row = $res->fetch_assoc()) {
    $results[] = $row;
}

$stmt = $conn->prepare("
SELECT subject, COUNT(*) AS tests, AVG(score) AS avg_score, AVG(theta) AS avg_theta, MAX(created_at) AS last_test
FROM results
WHERE user_id=? AND mode='test'
GROUP BY subject
ORDER BY subject
");
$stmt->bind_param("i", $user);
$stmt->execute();
$res = $stmt->get_result();
$summary = [];

while ($row = $res->fetch_assoc()) {
    $summary[] = $row;
}

$stmt = $conn->prepare("
SELECT subject, topic, COUNT(*) AS total
FROM mistakes
WHERE user_id=?
GROUP BY subject, topic
ORDER BY total DESC, subject, topic
LIMIT 8
");
$stmt->bind_param("i", $user);
$stmt->execute();
$res = $stmt->get_result();
$weakTopics = [];

while ($row = $res->fetch_assoc()) {
    $weakTopics[] = $row;
}

$badges = [];
$testCount = count($results);

if ($testCount >= 1) {
    $badges[] = "Primul test finalizat";
}
if ($testCount >= 5) {
    $badges[] = "5 teste completate";
}
if ($testCount >= 10) {
    $badges[] = "10 teste completate";
}

$avgScore = 0;
$bestTheta = -99;
$subjectsDone = [];

foreach ($results as $result) {
    $avgScore += (float)$result['score'];
    $bestTheta = max($bestTheta, (float)$result['theta']);
    $subjectsDone[$result['subject']] = true;
}

if ($testCount > 0) {
    $avgScore = $avgScore / $testCount;
}

if ($avgScore >= 0.8 && $testCount > 0) {
    $badges[] = "Scor mediu peste 80%";
}
if ($bestTheta > 0.5) {
    $badges[] = "Nivel Advanced atins";
}
if (count($subjectsDone) >= 3) {
    $badges[] = "3 materii incercate";
}

$plan = [];

if (count($weakTopics) > 0) {
    foreach (array_slice($weakTopics, 0, 3) as $weak) {
        $plan[] = "Repeta topicul " . $weak['topic'] . " la " . strtoupper($weak['subject']) . " si fa Practice Mode.";
    }
    $plan[] = "Dupa practice, repeta testul adaptiv pentru materia cu cele mai multe greseli.";
} else if ($testCount === 0) {
    $plan[] = "Incepe cu lectiile Frontend sau SQL.";
    $plan[] = "Fa un Practice Mode scurt, apoi primul test adaptiv.";
} else {
    $plan[] = "Continua cu o materie noua sau incearca un test mai dificil.";
}

echo json_encode([
    "results" => $results,
    "subject_summary" => $summary,
    "weak_topics" => $weakTopics,
    "badges" => $badges,
    "plan" => $plan
]);
?>