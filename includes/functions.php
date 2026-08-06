<?php
const DOCUMENT_REQUIREMENTS = [
    'Resume / Curriculum Vitae',
    'Personal Data Sheet / CS Form No. 212',
    'PSA Birth Certificate',
    'Diploma and Transcript of Records',
    'Certificate of Eligibility or Board Rating',
    'NBI Clearance',
    'Police Clearance',
    'Barangay Clearance',
    'Court Clearance',
    'Medical Clearance',
    'Recent Photo',
    'Additional Supporting File',
];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect_to($path)
{
    header("Location: {$path}");
    exit;
}

function flash($key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function uploaded_count(PDO $pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM documents WHERE user_id = ?');
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

function applicant_application(PDO $pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT * FROM applications WHERE user_id = ?');
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function ensure_application(PDO $pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT id FROM applications WHERE user_id = ?');
    $stmt->execute([$userId]);
    if (!$stmt->fetch()) {
        $insert = $pdo->prepare('INSERT INTO applications (user_id) VALUES (?)');
        $insert->execute([$userId]);
    }
}

function status_class($status)
{
    return $status === 'Draft' ? 'dark' : '';
}
