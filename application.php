<?php
require_once __DIR__ . '/includes/auth.php';
require_applicant();

$pageTitle = 'Applicant Information';
$pageSubtitle = 'Complete the recruitment profile used for screening and review.';
$activePage = 'application';
$user = current_user();
ensure_application($pdo, $user['id']);
$application = applicant_application($pdo, $user['id']);

require_once __DIR__ . '/includes/header.php';
?>
<div class="card">
  <span>Applicant Account</span>
  <h3><?= e($user['full_name']) ?></h3>
  <p>Email: <?= e($user['email']) ?>. Contact: <?= e($application['phone'] ?: 'Not provided') ?>. Education: <?= e($application['education'] ?: 'Not provided') ?>. Eligibility: <?= e($application['eligibility'] ?: 'Not provided') ?>.</p>
  <?php if ($application['status'] === 'Needs Correction' && !empty($application['correction_message'])): ?>
    <div class="correction-box">
      <strong>Correction Required</strong>
      <p><?= nl2br(e($application['correction_message'])) ?></p>
    </div>
  <?php endif; ?>
</div>

<form class="form-card" action="save_application.php" method="post">
  <h3>Applicant Information Form</h3>
  <p>Your account details are loaded here after login. You can update your information before submitting for admin review.</p>
  <div class="form-grid">
    <div class="section-label">Account and Contact</div>
    <div class="field"><label for="fullName">Full name</label><input id="fullName" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
    <div class="field"><label for="email">Email account</label><input id="email" value="<?= e($user['email']) ?>" readonly></div>
    <div class="field"><label for="phone">Mobile number</label><input id="phone" name="phone" value="<?= e($application['phone']) ?>" required></div>
    <div class="field"><label for="address">Complete address</label><input id="address" name="address" value="<?= e($application['address']) ?>"></div>

    <div class="section-label">Personal Information</div>
    <div class="field"><label for="birthDate">Date of birth</label><input id="birthDate" name="birth_date" type="date" value="<?= e($application['birth_date']) ?>"></div>
    <div class="field"><label for="age">Age</label><input id="age" name="age" type="number" min="18" max="60" value="<?= e($application['age']) ?>"></div>
    <div class="field">
      <label for="gender">Gender</label>
      <select id="gender" name="gender">
        <option value="">Select gender</option>
        <option value="Male" <?= $application['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $application['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
      </select>
    </div>
    <div class="field"><label for="citizenship">Citizenship</label><input id="citizenship" name="citizenship" value="<?= e($application['citizenship'] ?: 'Filipino') ?>"></div>
    <div class="field">
      <label for="civilStatus">Civil status</label>
      <select id="civilStatus" name="civil_status">
        <?php foreach (['Single', 'Married', 'Separated', 'Widowed'] as $status): ?>
          <option value="<?= e($status) ?>" <?= $application['civil_status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="section-label">Qualifications</div>
    <div class="field"><label for="education">Highest education</label><input id="education" name="education" value="<?= e($application['education']) ?>" placeholder="Bachelor's Degree"></div>
    <div class="field"><label for="eligibility">Eligibility or license</label><input id="eligibility" name="eligibility" value="<?= e($application['eligibility']) ?>" placeholder="CSC, RA 1080, board exam"></div>
    <div class="field"><label for="height">Height</label><input id="height" name="height" value="<?= e($application['height']) ?>" placeholder="Example: 1.62m"></div>
    <div class="field"><label for="weight">Weight</label><input id="weight" name="weight" value="<?= e($application['weight']) ?>" placeholder="Example: 65kg"></div>
    <div class="field"><label for="region">Recruitment region</label><input id="region" name="region" value="CAR" readonly></div>
    <div class="field"><label for="position">Position applied for</label><input id="position" name="position" value="<?= e($application['position'] ?: 'Jail Officer 1') ?>"></div>
    <div class="field full"><label for="notes">Relevant experience or notes</label><textarea id="notes" name="notes" rows="4"><?= e($application['notes']) ?></textarea></div>
  </div>
  <div class="status-row">
    <div>
      <strong>Application Status</strong>
      <p class="hint"><?= e($application['status']) ?>. Last submitted: <?= e($application['submitted_at'] ?: 'Not yet submitted') ?></p>
    </div>
    <div>
      <button class="button" type="submit" name="action" value="save">Save Application</button>
      <button class="button secondary" type="submit" name="action" value="submit">Submit for Review</button>
    </div>
  </div>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
