<?php
require "bootstrap.php";

if (($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    echo json_encode(["error" => "forbidden"]);
    exit;
}

function slugify($value) {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    $value = trim($value, '-');
    return $value ?: 'subject-' . time();
}

$title = trim($_POST['title'] ?? '');
$slug = slugify($_POST['slug'] ?? $title);
$code = strtoupper(trim($_POST['code'] ?? substr($title, 0, 2)));
$description = trim($_POST['description'] ?? '');
$createdBy = (int)($_SESSION['user'] ?? 0);

if ($title === '') {
    http_response_code(400);
    echo json_encode(["error" => "missing_title"]);
    exit;
}

$stmt = $conn->prepare("
INSERT INTO subjects(slug, title, code, description, created_by)
VALUES(?,?,?,?,?)
");
$stmt->bind_param("ssssi", $slug, $title, $code, $description, $createdBy);

if (!$stmt->execute()) {
    http_response_code(409);
    echo json_encode(["error" => "subject_exists"]);
    exit;
}

echo json_encode(["ok" => true, "id" => $stmt->insert_id, "slug" => $slug]);
?>