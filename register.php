<?php
require_once __DIR__ . '/includes/auth.php';

$fullName = trim($_POST['full_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (!$fullName || !$email || !$password) {
    flash('error', 'Complete your name, email, and password.');
    redirect_to('index.php');
}

$stmt = $pdo->prepare('SELECT id, role, is_verified FROM users WHERE email = ?');
$stmt->execute([$email]);
$existingUser = $stmt->fetch();
if ($existingUser && ($existingUser['role'] !== 'applicant' || (int) $existingUser['is_verified'] === 1)) {
    flash('error', 'An account already exists for this email.');
    redirect_to('index.php');
}

$otp = (string) random_int(100000, 999999);
$expiresAt = date('Y-m-d H:i:s', time() + 300);
$hash = password_hash($password, PASSWORD_DEFAULT);

if ($existingUser) {
    $stmt = $pdo->prepare('UPDATE users SET full_name = ?, password_hash = ?, otp_code = ?, otp_expires_at = ? WHERE id = ?');
    $stmt->execute([$fullName, $hash, $otp, $expiresAt, $existingUser['id']]);
    $userId = (int) $existingUser['id'];
} else {
    $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, is_verified, otp_code, otp_expires_at) VALUES (?, ?, ?, "applicant", 0, ?, ?)');
    $stmt->execute([$fullName, $email, $hash, $otp, $expiresAt]);
    $userId = (int) $pdo->lastInsertId();
}
ensure_application($pdo, $userId);

$_SESSION['pending_email'] = $email;
$_SESSION['demo_otp'] = $otp;

$subject = 'BJMP-CAR Recruitment OTP';
$body = "Your BJMP-CAR recruitment OTP is {$otp}. It expires in 5 minutes.";
@mail($email, $subject, $body);

flash('success', "OTP sent to {$email}. Local XAMPP demo OTP: {$otp}");
redirect_to('index.php');
