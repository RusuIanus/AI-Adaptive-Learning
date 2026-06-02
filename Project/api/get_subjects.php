<?php
require "bootstrap.php";

$res = $conn->query("
SELECT slug AS id, title AS label, code, description
FROM subjects
ORDER BY title
");

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>