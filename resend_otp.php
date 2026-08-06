<?php
require_once __DIR__ . '/includes/auth.php';

$email = $_SESSION['pending_email'] ?? '';
if (!$email) {
    redirect_to('index.php');
}

$otp = (string) random_int(100000, 999999);
$expiresAt = date('Y-m-d H:i:s', time() + 300);
$stmt = $pdo->prepare('UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE email = ? AND role = "applicant"');
$stmt->execute([$otp, $expiresAt, $email]);

$_SESSION['demo_otp'] = $otp;
@mail($email, 'BJMP-CAR Recruitment OTP', "Your new BJMP-CAR recruitment OTP is {$otp}. It expires in 5 minutes.");
flash('success', "New OTP sent. Local XAMPP demo OTP: {$otp}");
redirect_to('index.php');
