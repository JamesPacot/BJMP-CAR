<?php
$assetPrefix = '../';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="bjmp-car-applicants.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Name', 'Email', 'Gender', 'Region', 'Status', 'Documents']);

$stmt = $pdo->query("SELECT users.full_name, users.email, applications.gender, applications.region, applications.status,
  COUNT(documents.id) AS document_count
  FROM users
  LEFT JOIN applications ON applications.user_id = users.id
  LEFT JOIN documents ON documents.user_id = users.id
  WHERE users.role = 'applicant'
  GROUP BY users.id, users.full_name, users.email, applications.gender, applications.region, applications.status
  ORDER BY users.created_at DESC");

foreach ($stmt->fetchAll() as $row) {
    fputcsv($output, [
        $row['full_name'],
        $row['email'],
        $row['gender'],
        $row['region'],
        $row['status'],
        $row['document_count'],
    ]);
}
fclose($output);
