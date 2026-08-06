<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pageTitle = 'Analytics';
$pageSubtitle = 'View applicant status totals for BJMP-CAR recruitment.';
$activePage = 'analytics';

$totalApplicants = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'applicant'")->fetchColumn();
$documents = (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();
$statusStmt = $pdo->query('SELECT status, COUNT(*) AS total FROM applications GROUP BY status');
$statuses = ['Draft' => 0, 'For Admin Review' => 0, 'Approved' => 0, 'Needs Correction' => 0, 'Rejected' => 0];
foreach ($statusStmt->fetchAll() as $row) {
    $statuses[$row['status']] = (int) $row['total'];
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="grid-2">
  <div class="table-card">
    <div class="table-head">
      <div>
        <h3>Applicant Status Analytics</h3>
        <p>Summary of applicant statuses for BJMP-CAR recruitment only.</p>
      </div>
    </div>
    <table>
      <thead><tr><th>Metric</th><th>Value</th></tr></thead>
      <tbody>
        <tr><td>Total applicants</td><td><?= $totalApplicants ?></td></tr>
        <tr><td>Submitted applications</td><td><?= $totalApplicants - $statuses['Draft'] ?></td></tr>
        <?php foreach ($statuses as $label => $value): ?>
          <tr><td><?= e($label) ?></td><td><?= $value ?></td></tr>
        <?php endforeach; ?>
        <tr><td>Uploaded file records</td><td><?= $documents ?></td></tr>
      </tbody>
    </table>
  </div>
  <div class="detail-panel">
    <h3>Status Breakdown</h3>
    <div class="steps">
      <?php foreach ($statuses as $label => $value): ?>
        <div class="step"><strong><?= e($label) ?></strong><p><?= $value ?> applicant(s)</p></div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
