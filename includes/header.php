<?php
$pageTitle = $pageTitle ?? 'BJMP-CAR';
$pageSubtitle = $pageSubtitle ?? 'Recruitment System';
$activePage = $activePage ?? '';
$user = current_user();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BJMP-CAR Recruitment System</title>
    <link rel="stylesheet" href="<?= isset($assetPrefix) ? $assetPrefix : '' ?>assets/style.css">
  </head>
  <body>
    <div class="app-shell">
      <aside class="sidebar">
        <div class="brand">
          <div class="seal"><img src="<?= isset($assetPrefix) ? $assetPrefix : '' ?>assets/bjmp-car-logo.png" alt="BJMP-CAR logo"></div>
          <div>
            <strong>BJMP-CAR</strong>
            <span>Recruitment System</span>
          </div>
        </div>

        <?php if ($user && $user['role'] === 'admin'): ?>
          <div class="nav-title">Menu</div>
          <a class="nav-button <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= $assetPrefix ?? '' ?>admin/dashboard.php">Dashboard</a>
          <a class="nav-button <?= $activePage === 'applicants' ? 'active' : '' ?>" href="<?= $assetPrefix ?? '' ?>admin/applicants.php">Applicants</a>
          <a class="nav-button <?= $activePage === 'analytics' ? 'active' : '' ?>" href="<?= $assetPrefix ?? '' ?>admin/analytics.php">Analytics</a>
        <?php else: ?>
          <div class="nav-title">Applicant</div>
          <a class="nav-button <?= $activePage === 'status' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
          <a class="nav-button <?= $activePage === 'application' ? 'active' : '' ?>" href="application.php">Application</a>
          <a class="nav-button <?= $activePage === 'documents' ? 'active' : '' ?>" href="documents.php">Documents</a>
        <?php endif; ?>

      </aside>

      <main class="main">
        <header class="topbar">
          <div class="page-title">
            <h1><?= e($pageTitle) ?></h1>
            <p><?= e($pageSubtitle) ?></p>
          </div>
          <div class="top-actions">
            <?php if ($user): ?>
              <span class="status-badge dark"><?= e($user['role'] === 'admin' ? 'Admin' : $user['full_name']) ?></span>
              <a class="button danger" href="<?= isset($assetPrefix) ? $assetPrefix : '' ?>logout.php">Logout</a>
            <?php endif; ?>
          </div>
        </header>
        <div class="content">
          <?php if ($msg = flash('success')): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
          <?php if ($msg = flash('error')): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
