<?php
require_once __DIR__ . '/includes/auth.php';

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    flash('error', 'Invalid email or password.');
    redirect_to('index.php');
}

if ($user['role'] === 'applicant' && !$user['is_verified']) {
    $_SESSION['pending_email'] = $user['email'];
    flash('error', 'Please verify your email OTP before logging in.');
    redirect_to('index.php');
}

$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email'],
    'role' => $user['role'],
];
unset($_SESSION['pending_email']);

redirect_to($user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php');
