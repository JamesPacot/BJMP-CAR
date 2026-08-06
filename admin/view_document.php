<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM documents WHERE id = ?');
$stmt->execute([$id]);
$document = $stmt->fetch();

if (!$document) {
    http_response_code(404);
    die('Document not found.');
}

$path = realpath(__DIR__ . '/../uploads/' . $document['user_id'] . '/' . $document['stored_name']);
$uploadRoot = realpath(__DIR__ . '/../uploads');
if (!$path || !$uploadRoot || !str_starts_with($path, $uploadRoot)) {
    http_response_code(404);
    die('Document file not found.');
}

header('Content-Type: ' . $document['mime_type']);
header('Content-Disposition: inline; filename="' . basename($document['original_name']) . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
