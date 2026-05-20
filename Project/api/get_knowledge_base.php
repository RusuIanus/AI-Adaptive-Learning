<?php
require "bootstrap.php";

$subject = $_GET['subject'] ?? '';
$data = [];

$sql = "
SELECT
    s.slug,
    s.title AS subject_title,
    km.id AS module_id,
    km.title AS module_title,
    ks.id AS submodule_id,
    ks.title AS submodule_title,
    ks.content
FROM subjects s
LEFT JOIN knowledge_modules km ON km.subject_id = s.id
LEFT JOIN knowledge_submodules ks ON ks.module_id = km.id
";

if ($subject !== '') {
    $sql .= " WHERE s.slug = ?";
}

$sql .= " ORDER BY s.title, km.sort_order, km.id, ks.sort_order, ks.id";

if ($subject !== '') {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $subject);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

while ($row = $res->fetch_assoc()) {
    $slug = $row['slug'];

    if (!isset($data[$slug])) {
        $data[$slug] = [];
    }

    if (!$row['module_id']) {
        continue;
    }

    $moduleId = (int)$row['module_id'];
    if (!isset($data[$slug][$moduleId])) {
        $data[$slug][$moduleId] = [
            "id" => $moduleId,
            "title" => $row['module_title'],
            "topics" => []
        ];
    }

    if ($row['submodule_id']) {
        $data[$slug][$moduleId]["topics"][] = [
            "id" => (int)$row['submodule_id'],
            "name" => $row['submodule_title'],
            "content" => $row['content']
        ];
    }
}

$out = [];
foreach ($data as $slug => $modules) {
    $out[$slug] = array_values($modules);
}

if ($subject !== '') {
    echo json_encode($out[$subject] ?? []);
} else {
    echo json_encode($out);
}
?>