<?php
require_once __DIR__ . '/includes/auth.php';
require_applicant();

$pageTitle = 'Document Uploads';
$pageSubtitle = 'Attach scanned PDF files for admin verification.';
$activePage = 'documents';
$user = current_user();

$stmt = $pdo->prepare('SELECT * FROM documents WHERE user_id = ? ORDER BY uploaded_at DESC');
$stmt->execute([$user['id']]);
$documents = [];
foreach ($stmt->fetchAll() as $document) {
    $documents[$document['requirement_name']] = $document;
}

require_once __DIR__ . '/includes/header.php';
?>
<form class="form-card" action="upload_document.php" method="post" enctype="multipart/form-data">
  <h3>Resume and File Uploads</h3>
  <p>Upload scanned PDF requirements, your resume, and any additional supporting files requested by recruitment staff. Admin users can view these files from the applicant monitoring page.</p>
  <div class="document-list">
    <?php foreach (DOCUMENT_REQUIREMENTS as $requirement): ?>
      <?php $document = $documents[$requirement] ?? null; ?>
      <div class="document-item">
        <div>
          <strong><?= e($requirement) ?></strong>
          <small><?= $document ? e($document['original_name']) : 'No file selected yet' ?></small>
        </div>
        <input type="file" name="files[<?= e($requirement) ?>]" <?= str_contains($requirement, 'Resume') || str_contains($requirement, 'Additional') ? '' : 'accept="application/pdf"' ?>>
        <span class="status-badge <?= $document ? '' : 'dark' ?>"><?= $document ? 'Uploaded' : 'Pending' ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="status-row">
    <p class="hint">PDF is required for documentary requirements. Resume and additional files may be PDF or image files.</p>
    <button class="button" type="submit">Save Uploaded Files</button>
  </div>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
