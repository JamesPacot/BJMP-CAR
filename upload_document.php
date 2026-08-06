<?php
require_once __DIR__ . '/includes/auth.php';
require_applicant();

$user = current_user();
$uploadDir = __DIR__ . '/uploads/' . $user['id'];
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$saved = 0;
foreach ($_FILES['files']['name'] ?? [] as $requirement => $originalName) {
    if (!$originalName || ($_FILES['files']['error'][$requirement] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        continue;
    }

    $tmpName = $_FILES['files']['tmp_name'][$requirement];
    $mimeType = mime_content_type($tmpName) ?: 'application/octet-stream';
    $isFlexible = str_contains($requirement, 'Resume') || str_contains($requirement, 'Additional');
    $allowed = $isFlexible
        ? ['application/pdf', 'image/jpeg', 'image/png']
        : ['application/pdf'];

    if (!in_array($mimeType, $allowed, true)) {
        flash('error', "{$requirement} must be a PDF" . ($isFlexible ? ' or image file.' : '.'));
        redirect_to('documents.php');
    }

    $extension = pathinfo($originalName, PATHINFO_EXTENSION) ?: 'file';
    $storedName = uniqid('doc_', true) . '.' . strtolower($extension);
    $target = $uploadDir . '/' . $storedName;

    if (!move_uploaded_file($tmpName, $target)) {
        flash('error', 'Upload failed. Please try again.');
        redirect_to('documents.php');
    }

    $stmt = $pdo->prepare('DELETE FROM documents WHERE user_id = ? AND requirement_name = ?');
    $stmt->execute([$user['id'], $requirement]);

    $stmt = $pdo->prepare('INSERT INTO documents (user_id, requirement_name, original_name, stored_name, mime_type, file_size) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $user['id'],
        $requirement,
        $originalName,
        $storedName,
        $mimeType,
        (int) $_FILES['files']['size'][$requirement],
    ]);
    $saved++;
}

flash($saved ? 'success' : 'error', $saved ? "{$saved} file(s) uploaded successfully." : 'No files were selected.');
redirect_to('documents.php');
