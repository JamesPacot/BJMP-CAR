<?php
require_once __DIR__ . '/includes/auth.php';

$email = $_SESSION['pending_email'] ?? '';
$otp = trim($_POST['otp'] ?? '');

if (!$email || !$otp) {
    flash('error', 'Enter the OTP sent to your email.');
    redirect_to('index.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = "applicant" LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || $user['otp_code'] !== $otp || strtotime($user['otp_expires_at']) < time()) {
    flash('error', 'Invalid or expired OTP.');
    redirect_to('index.php');
}

$stmt = $pdo->prepare('UPDATE users SET is_verified = 1, otp_code = NULL, otp_expires_at = NULL WHERE id = ?');
$stmt->execute([$user['id']]);

$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email'],
    'role' => 'applicant',
];
unset($_SESSION['pending_email']);
unset($_SESSION['demo_otp']);

flash('success', 'Email verified. You can now complete your application.');
redirect_to('application.php');
