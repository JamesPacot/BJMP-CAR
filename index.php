<?php
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect_to(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php');
}

$pendingEmail = $_SESSION['pending_email'] ?? '';
$demoOtp = $_SESSION['demo_otp'] ?? '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BJMP-CAR Recruitment System</title>
    <link rel="stylesheet" href="assets/style.css">
  </head>
  <body>
    <main class="public-content">
      <?php if ($msg = flash('success')): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
      <div class="hero">
        <div class="hero-panel">
          <img class="hero-poster" src="assets/recruitment-no-fee-combined.png" alt="BJMP-CAR recruitment and no fee application poster">
        </div>

        <div class="auth-card">
          <div class="auth-brand">
            <div class="auth-logo"><img src="assets/bjmp-car-logo.png" alt="BJMP-CAR logo"></div>
            <strong>BJMP-CAR</strong>
            <span>Recruitment System</span>
          </div>

          <?php if (!$pendingEmail): ?>
            <div class="auth-tabs">
              <button class="auth-tab active" type="button" data-tab="login">Login</button>
              <button class="auth-tab" type="button" data-tab="register">Create Account</button>
            </div>

            <form class="auth-pane active" id="login" action="login.php" method="post">
              <div class="field">
                <label for="loginEmail">Email account</label>
                <input id="loginEmail" name="email" type="email" autocomplete="email" required>
              </div>
              <div class="field">
                <label for="loginPassword">Password</label>
                <input id="loginPassword" name="password" type="password" autocomplete="current-password" required>
              </div>
              <button class="button" type="submit">Login</button>
              <p class="hint">The system automatically detects admin or applicant accounts. Default admin: admin@bjmp.gov.ph / admin123</p>
            </form>

            <form class="auth-pane" id="register" action="register.php" method="post">
              <div class="field">
                <label for="registerName">Full name</label>
                <input id="registerName" name="full_name" autocomplete="name" required>
              </div>
              <div class="field">
                <label for="registerEmail">Email account</label>
                <input id="registerEmail" name="email" type="email" autocomplete="email" required>
              </div>
              <div class="field">
                <label for="registerPassword">Password</label>
                <input id="registerPassword" name="password" type="password" autocomplete="new-password" required>
              </div>
              <button class="button" type="submit">Send OTP</button>
              <p class="hint">Applicant accounts must verify their email OTP before login.</p>
            </form>
          <?php endif; ?>

          <?php if ($pendingEmail): ?>
            <form class="auth-pane active" action="verify.php" method="post">
              <?php if ($demoOtp): ?>
                <div class="notice">
                  <strong>Local XAMPP demo OTP:</strong> <?= e($demoOtp) ?>
                </div>
              <?php endif; ?>
              <div class="field">
                <label for="otp">Email OTP for <?= e($pendingEmail) ?></label>
                <input id="otp" name="otp" inputmode="numeric" maxlength="6" required>
              </div>
              <button class="button" type="submit">Verify OTP and Continue</button>
              <a class="button secondary" href="resend_otp.php">Resend OTP</a>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </main>

    <script>
      document.querySelectorAll('[data-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
          document.querySelectorAll('[data-tab]').forEach((item) => item.classList.toggle('active', item === tab));
          document.querySelectorAll('.auth-pane').forEach((pane) => pane.classList.toggle('active', pane.id === tab.dataset.tab));
        });
      });
    </script>
  </body>
</html>
