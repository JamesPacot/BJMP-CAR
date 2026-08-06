<?php
require_once __DIR__ . '/includes/auth.php';
require_applicant();

$pageTitle = 'Application Status';
$pageSubtitle = 'Track your progress through the recruitment process.';
$activePage = 'status';
$user = current_user();
ensure_application($pdo, $user['id']);
$application = applicant_application($pdo, $user['id']);
$uploadedCount = uploaded_count($pdo, $user['id']);

require_once __DIR__ . '/includes/header.php';
?>
<div class="grid-2">
  <div class="card">
    <span>Applicant Tracker</span>
    <h3><?= e($user['full_name']) ?></h3>
    <p><?= e($application['position'] ?: 'Jail Officer 1') ?> - <?= e($application['status']) ?>. <?= $uploadedCount ?>/<?= count(DOCUMENT_REQUIREMENTS) ?> document file record(s) saved.</p>
    <?php if ($application['status'] === 'Needs Correction' && !empty($application['correction_message'])): ?>
      <div class="correction-box">
        <strong>Correction Required</strong>
        <p><?= nl2br(e($application['correction_message'])) ?></p>
      </div>
    <?php endif; ?>
    <div class="steps">
      <div class="step"><strong>Account Created</strong><p>Applicant has a verified email recruitment account.</p></div>
      <div class="step"><strong>Profile Completed</strong><p><?= $application['education'] && $application['eligibility'] ? 'Information is ready for review.' : 'Complete education and eligibility details.' ?></p></div>
      <div class="step"><strong>Documents Uploaded</strong><p><?= $uploadedCount ? "{$uploadedCount} document file record(s) saved." : 'Upload required PDF documents.' ?></p></div>
      <div class="step"><strong>Admin Review</strong><p><?= $application['status'] !== 'Draft' ? 'Application has reached admin monitoring.' : 'Submit application when ready.' ?></p></div>
      <div class="step"><strong>Final Notice</strong><p><?= $application['status'] === 'Approved' ? 'Applicant marked approved by admin.' : ($application['status'] === 'Needs Correction' ? 'Review the correction message and update your application or documents.' : 'Await admin decision.') ?></p></div>
    </div>
  </div>
  <div class="card">
    <span>Reminders to Applicants</span>
    <h3>Before Assessment</h3>
    <p>Bring original documents and one photocopy set in a properly tabbed and labelled folder during scheduled interview and assessment.</p>
    <p>Always transact with authorized personnel only. No fees shall be charged during the application except personal expenses for required private examinations.</p>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
