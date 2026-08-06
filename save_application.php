<?php
require_once __DIR__ . '/includes/auth.php';
require_applicant();

$user = current_user();
ensure_application($pdo, $user['id']);

$fullName = trim($_POST['full_name'] ?? $user['full_name']);
$action = $_POST['action'] ?? 'save';
$statusSql = $action === 'submit' ? ', status = "For Admin Review", submitted_at = NOW()' : '';

$pdo->prepare('UPDATE users SET full_name = ? WHERE id = ?')->execute([$fullName, $user['id']]);
$_SESSION['user']['full_name'] = $fullName;

$stmt = $pdo->prepare("UPDATE applications SET
  phone = ?, address = ?, birth_date = ?, age = ?, gender = ?, citizenship = ?, civil_status = ?,
  education = ?, eligibility = ?, height = ?, weight = ?, region = 'CAR', position = ?, notes = ?
  {$statusSql}
  WHERE user_id = ?");

$stmt->execute([
    trim($_POST['phone'] ?? ''),
    trim($_POST['address'] ?? ''),
    $_POST['birth_date'] ?: null,
    $_POST['age'] ?: null,
    $_POST['gender'] ?: null,
    trim($_POST['citizenship'] ?? 'Filipino'),
    trim($_POST['civil_status'] ?? 'Single'),
    trim($_POST['education'] ?? ''),
    trim($_POST['eligibility'] ?? ''),
    trim($_POST['height'] ?? ''),
    trim($_POST['weight'] ?? ''),
    trim($_POST['position'] ?? 'Jail Officer 1'),
    trim($_POST['notes'] ?? ''),
    $user['id'],
]);

flash('success', $action === 'submit' ? 'Application submitted for admin review.' : 'Application information saved.');
redirect_to($action === 'submit' ? 'dashboard.php' : 'application.php');
