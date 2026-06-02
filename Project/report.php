<?php
session_start();
require_once __DIR__ . "/api/db.php";

if (!isset($_SESSION['user'])) {
    die("Trebuie sa faci login pentru raport.");
}

$userId = (int)$_SESSION['user'];
$role = $_SESSION['role'] ?? 'student';
$resultId = (int)($_GET['result_id'] ?? 0);

if ($resultId <= 0) {
    die("Raport invalid.");
}

$sql = "
SELECT r.*, u.name, u.email
FROM results r
JOIN users u ON u.id = r.user_id
WHERE r.id=?
";
if ($role !== 'teacher') {
    $sql .= " AND r.user_id=?";
}

$stmt = $conn->prepare($sql);
if ($role !== 'teacher') {
    $stmt->bind_param("ii", $resultId, $userId);
} else {
    $stmt->bind_param("i", $resultId);
}
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if (!$result) {
    die("Raportul nu a fost gasit.");
}

$mistakeStmt = $conn->prepare("SELECT topic, question, correct_answer, explanation FROM mistakes WHERE result_id=? ORDER BY id");
$mistakeStmt->bind_param("i", $resultId);
$mistakeStmt->execute();
$mistakesRes = $mistakeStmt->get_result();
$mistakes = [];
while ($row = $mistakesRes->fetch_assoc()) {
    $mistakes[] = $row;
}

$score = round(((float)$result['score']) * 100);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Raport rezultat</title>
<link rel="stylesheet" href="style.css?v=10">
</head>
<body>
<main class="print-page">
 <section class="print-hero">
  <p class="eyebrow">Raport de evaluare</p>
  <h1><?php echo htmlspecialchars($result['name']); ?></h1>
  <p><?php echo htmlspecialchars($result['email']); ?></p>
 </section>

 <div class="result-grid print-grid">
  <div><strong>Materie</strong><span><?php echo htmlspecialchars(strtoupper($result['subject'])); ?></span></div>
  <div><strong>Scor</strong><span><?php echo $score; ?>%</span></div>
  <div><strong>Theta</strong><span><?php echo number_format((float)$result['theta'], 2); ?></span></div>
  <div><strong>Corecte</strong><span><?php echo (int)$result['correct_answers']; ?>/<?php echo (int)$result['total_questions']; ?></span></div>
  <div><strong>Data</strong><span><?php echo htmlspecialchars($result['created_at']); ?></span></div>
 </div>

 <h2>Greseli si recomandari</h2>
 <?php if (count($mistakes) === 0): ?>
  <p>Nu exista greseli salvate pentru acest test.</p>
 <?php else: ?>
  <?php foreach ($mistakes as $mistake): ?>
   <article class="mistake-card">
    <strong><?php echo htmlspecialchars($mistake['topic']); ?></strong>
    <p><?php echo htmlspecialchars($mistake['question']); ?></p>
    <p>Raspuns corect: <?php echo htmlspecialchars($mistake['correct_answer']); ?></p>
    <small><?php echo htmlspecialchars($mistake['explanation']); ?></small>
   </article>
  <?php endforeach; ?>
 <?php endif; ?>

 <div class="toolbar no-print">
  <button onclick="window.print()">Export PDF / Print</button>
  <button class="secondary" onclick="history.back()">Back</button>
 </div>
</main>
</body>
</html>