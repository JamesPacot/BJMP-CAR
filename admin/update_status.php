<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$userId = (int) ($_POST['user_id'] ?? 0);
$status = $_POST['status'] ?? '';
$correctionMessage = trim($_POST['correction_message'] ?? '');
$allowed = ['Approved', 'Needs Correction', 'Rejected', 'For Admin Review', 'Draft'];
if (!$userId || !in_array($status, $allowed, true)) {
    flash('error', 'Invalid status update.');
    redirect_to('applicants.php');
}

if ($status === 'Needs Correction' && $correctionMessage === '') {
    flash('error', 'Please write a correction message before marking the applicant as Needs Correction.');
    redirect_to('applicants.php?id=' . $userId);
}

$messageToSave = $status === 'Needs Correction' ? $correctionMessage : null;
$stmt = $pdo->prepare('UPDATE applications SET status = ?, correction_message = ? WHERE user_id = ?');
$stmt->execute([$status, $messageToSave, $userId]);
flash('success', $status === 'Needs Correction' ? 'Applicant marked for correction with your message.' : 'Applicant status updated.');
redirect_to('applicants.php?id=' . $userId . ($status === 'Needs Correction' ? '&sent=correction' : ''));
