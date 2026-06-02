<?php
require "bootstrap.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode([
        "results" => [],
        "subject_summary" => [],
        "weak_topics" => [],
        "badges" => [],
        "plan" => [],
        "assignments" => [],
        "certificates" => []
    ]);
    exit;
}

$user = (int)$_SESSION['user'];

$stmt = $conn->prepare("
SELECT id, subject, theta, score, mode, total_questions, correct_answers, assignment_id, created_at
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

$assignmentsStmt = $conn->prepare("
SELECT a.id, a.title, a.subject, a.due_at, a.time_limit, a.question_count, g.name AS group_name,
       r.id AS result_id, r.score, r.created_at AS completed_at
FROM assigned_tests a
JOIN class_groups g ON g.id = a.group_id
JOIN group_students gs ON gs.group_id = g.id
LEFT JOIN results r ON r.assignment_id = a.id AND r.user_id = gs.user_id
WHERE gs.user_id=? AND a.status='published'
ORDER BY COALESCE(a.due_at, '2999-12-31') ASC, a.created_at DESC
LIMIT 10
");
$assignmentsStmt->bind_param("i", $user);
$assignmentsStmt->execute();
$assignmentsRes = $assignmentsStmt->get_result();
$assignments = [];
while ($row = $assignmentsRes->fetch_assoc()) {
    $assignments[] = $row;
}

$certStmt = $conn->prepare("
SELECT subject, COUNT(*) AS tests, AVG(score) AS avg_score
FROM results
WHERE user_id=? AND mode='test'
GROUP BY subject
HAVING tests >= 1 AND avg_score >= 0.8
ORDER BY avg_score DESC
");
$certStmt->bind_param("i", $user);
$certStmt->execute();
$certRes = $certStmt->get_result();
$certificates = [];
while ($row = $certRes->fetch_assoc()) {
    $certificates[] = $row;
}

$badges = [];
$testResults = array_values(array_filter($results, fn($row) => $row['mode'] === 'test'));
$testCount = count($testResults);

if ($testCount >= 1) $badges[] = "Primul test finalizat";
if ($testCount >= 5) $badges[] = "5 teste completate";
if ($testCount >= 10) $badges[] = "10 teste completate";

$avgScore = 0;
$bestTheta = -99;
$subjectsDone = [];

foreach ($testResults as $result) {
    $avgScore += (float)$result['score'];
    $bestTheta = max($bestTheta, (float)$result['theta']);
    $subjectsDone[$result['subject']] = true;
}

if ($testCount > 0) $avgScore = $avgScore / $testCount;
if ($avgScore >= 0.8 && $testCount > 0) $badges[] = "Scor mediu peste 80%";
if ($bestTheta > 0.5) $badges[] = "Nivel Advanced atins";
if (count($subjectsDone) >= 3) $badges[] = "3 materii incercate";
if (count($certificates) > 0) $badges[] = "Certificat disponibil";

$plan = [];
$pendingAssignments = array_values(array_filter($assignments, fn($row) => empty($row['result_id'])));
if (count($pendingAssignments) > 0) {
    $first = $pendingAssignments[0];
    $plan[] = "Rezolva testul atribuit \"" . $first['title'] . "\" la " . strtoupper($first['subject']) . ".";
}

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

if (count($certificates) > 0) {
    $plan[] = "Genereaza certificatul pentru " . strtoupper($certificates[0]['subject']) . ".";
}

echo json_encode([
    "results" => $results,
    "subject_summary" => $summary,
    "weak_topics" => $weakTopics,
    "badges" => $badges,
    "plan" => $plan,
    "assignments" => $assignments,
    "certificates" => $certificates
]);
?>