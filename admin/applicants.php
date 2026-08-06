<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pageTitle = 'Applicants';
$pageSubtitle = 'Monitor applicant details, uploaded files, and review status.';
$activePage = 'applicants';
$gender = $_GET['gender'] ?? 'All';
$allowedGender = ['All', 'Male', 'Female'];
if (!in_array($gender, $allowedGender, true)) {
    $gender = 'All';
}

$sql = "SELECT users.id, users.full_name, users.email, applications.gender, applications.region, applications.status,
  COUNT(documents.id) AS document_count
  FROM users
  LEFT JOIN applications ON applications.user_id = users.id
  LEFT JOIN documents ON documents.user_id = users.id
  WHERE users.role = 'applicant'";
$params = [];
if ($gender !== 'All') {
    $sql .= ' AND applications.gender = ?';
    $params[] = $gender;
}
$sql .= ' GROUP BY users.id, users.full_name, users.email, applications.gender, applications.region, applications.status ORDER BY users.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applicants = $stmt->fetchAll();

$statusLabels = [
    'Draft' => 'Draft',
    'For Admin Review' => 'Review',
    'Approved' => 'Approved',
    'Needs Correction' => 'Correction',
    'Rejected' => 'Rejected',
];

$selectedId = (int) ($_GET['id'] ?? ($applicants[0]['id'] ?? 0));
$selected = null;
$documents = [];
$clearCorrectionBox = ($_GET['sent'] ?? '') === 'correction';
if ($selectedId) {
    $stmt = $pdo->prepare('SELECT users.*, applications.* FROM users LEFT JOIN applications ON applications.user_id = users.id WHERE users.id = ? AND users.role = "applicant"');
    $stmt->execute([$selectedId]);
    $selected = $stmt->fetch();

    $stmt = $pdo->prepare('SELECT * FROM documents WHERE user_id = ? ORDER BY uploaded_at DESC');
    $stmt->execute([$selectedId]);
    $documents = $stmt->fetchAll();
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
  <div class="table-card">
    <div class="table-head">
      <div>
        <h3>Applicant Monitoring</h3>
        <p>View registered applicants, submitted information, uploaded files, and review status.</p>
      </div>
      <a class="button secondary" href="export.php">Export CSV</a>
    </div>
    <div class="filter-bar" aria-label="Applicant gender filter">
      <?php foreach (['All' => 'All', 'Male' => 'Men', 'Female' => 'Women'] as $value => $label): ?>
        <a class="filter-button <?= $gender === $value ? 'active' : '' ?>" href="applicants.php?gender=<?= e($value) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </div>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Documents</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$applicants): ?>
          <tr><td colspan="5" class="empty">No applicants found.</td></tr>
        <?php endif; ?>
        <?php foreach ($applicants as $applicant): ?>
          <tr class="<?= (int) $applicant['id'] === $selectedId ? 'selected' : '' ?>">
            <td><?= e($applicant['full_name']) ?></td>
            <td><?= e($applicant['email']) ?></td>
            <td><?= (int) $applicant['document_count'] ?>/<?= count(DOCUMENT_REQUIREMENTS) ?></td>
            <td><span class="status-badge <?= e(status_class($applicant['status'])) ?>"><?= e($statusLabels[$applicant['status'] ?: 'Draft'] ?? ($applicant['status'] ?: 'Draft')) ?></span></td>
            <td><a class="button secondary" href="applicants.php?gender=<?= e($gender) ?>&id=<?= (int) $applicant['id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <aside class="detail-panel">
    <h3>Applicant Details</h3>
    <?php if (!$selected): ?>
      <div class="empty">Select an applicant to view details.</div>
    <?php else: ?>
      <dl>
        <div><dt>Name</dt><dd><?= e($selected['full_name']) ?></dd></div>
        <div><dt>Email</dt><dd><?= e($selected['email']) ?></dd></div>
        <div><dt>Gender</dt><dd><?= e($selected['gender'] ?: '-') ?></dd></div>
        <div><dt>Contact</dt><dd><?= e($selected['phone'] ?: '-') ?></dd></div>
        <div><dt>Education</dt><dd><?= e($selected['education'] ?: '-') ?></dd></div>
        <div><dt>Eligibility</dt><dd><?= e($selected['eligibility'] ?: '-') ?></dd></div>
        <div><dt>Physical Profile</dt><dd><?= e(($selected['height'] ?: '-') . ' / ' . ($selected['weight'] ?: '-')) ?></dd></div>
        <div><dt>Status</dt><dd><?= e($selected['status'] ?: 'Draft') ?></dd></div>
        <?php if (!empty($selected['correction_message'])): ?>
          <div><dt>Correction Message</dt><dd><?= nl2br(e($selected['correction_message'])) ?></dd></div>
        <?php endif; ?>
        <div>
          <dt>Documents</dt>
          <dd>
            <div class="admin-doc-list">
              <?php if (!$documents): ?><p class="empty">No uploaded files yet.</p><?php endif; ?>
              <?php foreach ($documents as $document): ?>
                <div class="admin-doc-row">
                  <div>
                    <strong><?= e($document['requirement_name']) ?></strong>
                    <small><?= e($document['original_name']) ?> - <?= number_format($document['file_size'] / 1024, 1) ?> KB</small>
                  </div>
                  <a class="button secondary" target="_blank" href="view_document.php?id=<?= (int) $document['id'] ?>">View</a>
                </div>
              <?php endforeach; ?>
            </div>
          </dd>
        </div>
      </dl>
      <form class="review-form" action="update_status.php" method="post">
        <input type="hidden" name="user_id" value="<?= (int) $selected['user_id'] ?>">
        <div class="field">
          <label for="correctionMessage">Message to applicant if correction is needed</label>
          <textarea id="correctionMessage" name="correction_message" rows="4" placeholder="<?= $clearCorrectionBox ? 'Message sent. Write another correction message here if needed.' : 'Example: Please re-upload your PSA Birth Certificate as a clear PDF copy.' ?>"><?= $clearCorrectionBox ? '' : e($selected['correction_message'] ?? '') ?></textarea>
        </div>
        <div class="actions">
          <button class="button" name="status" value="Approved">Approve</button>
          <button class="button secondary" name="status" value="Needs Correction">Needs Correction</button>
          <button class="button danger" name="status" value="Rejected">Reject</button>
        </div>
      </form>
    <?php endif; ?>
  </aside>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
