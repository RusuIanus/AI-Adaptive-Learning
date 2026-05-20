<?php
require __DIR__ . "/../api/db.php";

$jsonPath = __DIR__ . "/../questions_full_180.json";
$json = file_get_contents($jsonPath);
$data = json_decode($json, true);

if (!is_array($data)) {
    die("Invalid questions JSON");
}

$existing = $conn->query("SELECT COUNT(*) AS total FROM questions")->fetch_assoc();
if ((int)$existing['total'] > 0) {
    echo "Questions already imported";
    exit;
}

$stmt = $conn->prepare("
INSERT INTO questions
(subject,difficulty,question,a1,a2,a3,correct,explanation,topic)
VALUES
(?,?,?,?,?,?,?,?,?)
");

$count = 0;

foreach ($data as $subject => $levels) {
    foreach ($levels as $difficulty => $questions) {
        foreach ($questions as $q) {
            $question = $q['q'];
            $a1 = $q['a'][0];
            $a2 = $q['a'][1];
            $a3 = $q['a'][2];
            $correct = (int)$q['c'];
            $explanation = $q['ex'];
            $topic = $q['topic'];

            $stmt->bind_param(
                "ssssssiss",
                $subject,
                $difficulty,
                $question,
                $a1,
                $a2,
                $a3,
                $correct,
                $explanation,
                $topic
            );
            $stmt->execute();
            $count++;
        }
    }
}

echo "Import done: " . $count . " questions";
?>