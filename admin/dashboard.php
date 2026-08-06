<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pageTitle = 'Dashboard';
$pageSubtitle = 'Overview of BJMP-CAR recruitment activity and review queue.';
$activePage = 'dashboard';

$totalApplicants = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'applicant'")->fetchColumn();
$forReview = (int) $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'For Admin Review'")->fetchColumn();
$approved = (int) $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'Approved'")->fetchColumn();
$files = (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="stats">
  <div class="stat"><span>Total Applicants</span><strong><?= $totalApplicants ?></strong></div>
  <div class="stat"><span>For Review</span><strong><?= $forReview ?></strong></div>
  <div class="stat"><span>Approved</span><strong><?= $approved ?></strong></div>
  <div class="stat"><span>Files Uploaded</span><strong><?= $files ?></strong></div>
</div>
<div class="grid-2">
  <article class="card">
    <span>Recruitment Overview</span>
    <h3>Admin Dashboard</h3>
    <p>Monitor the current BJMP-CAR recruitment intake, applicant submissions, document completion, and pending review queue.</p>
    <div class="actions">
      <a class="button" href="applicants.php">View Applicants</a>
      <a class="button secondary" href="analytics.php">View Analytics</a>
    </div>
  </article>
  <article class="card">
    <span>Quick Status</span>
    <h3><?= $forReview ?> application(s) waiting for review</h3>
    <p><?= $totalApplicants ?> registered applicant(s), <?= $approved ?> approved applicant(s), and <?= $files ?> uploaded file record(s).</p>
  </article>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
