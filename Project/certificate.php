<?php
session_start();
require_once __DIR__ . "/api/db.php";

if (!isset($_SESSION['user'])) {
    die("Trebuie sa faci login pentru certificat.");
}

$userId = (int)$_SESSION['user'];
$subject = trim($_GET['subject'] ?? '');

if ($subject === '') {
    die("Certificat invalid.");
}

$userStmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

$scoreStmt = $conn->prepare("
SELECT COUNT(*) AS tests, AVG(score) AS avg_score
FROM results
WHERE user_id=? AND subject=? AND mode='test'
");
$scoreStmt->bind_param("is", $userId, $subject);
$scoreStmt->execute();
$score = $scoreStmt->get_result()->fetch_assoc();

$tests = (int)$score['tests'];
$avg = (float)$score['avg_score'];

if ($tests < 1 || $avg < 0.8) {
    die("Certificatul devine disponibil dupa cel putin un test cu media peste 80% la aceasta materie.");
}

$code = strtoupper(substr(hash('sha256', $userId . '|' . $subject . '|RusuIanus'), 0, 12));
$insert = $conn->prepare("
INSERT IGNORE INTO certificates(user_id, subject, certificate_code)
VALUES(?,?,?)
");
$insert->bind_param("iss", $userId, $subject, $code);
$insert->execute();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificat</title>
<link rel="stylesheet" href="style.css?v=10">
</head>
<body>
<main class="certificate-page">
 <section class="certificate-card">
  <p class="eyebrow">Certificat de finalizare</p>
  <h1><?php echo htmlspecialchars($user['name']); ?></h1>
  <p>a demonstrat cunostinte solide la</p>
  <h2><?php echo htmlspecialchars(strtoupper($subject)); ?></h2>
  <div class="certificate-score"><?php echo round($avg * 100); ?>% scor mediu</div>
  <p>Cod certificat: <strong><?php echo htmlspecialchars($code); ?></strong></p>
  <p>Rusu Ianus вЂў AI Adaptive Learning</p>
 </section>
 <div class="toolbar no-print">
  <button onclick="window.print()">Export PDF / Print</button>
  <button class="secondary" onclick="history.back()">Back</button>
 </div>
</main>
</body>
</html>