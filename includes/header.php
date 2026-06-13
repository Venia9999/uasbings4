<?php
require_once __DIR__ . '/config.php';
$flash = getFlash();
$isAdminPage = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body data-exam-type="<?= isset($examType) ? $examType : '' ?>">

<nav class="navbar">
    <a href="<?= APP_URL ?>" class="navbar-brand">
        🎓 <?= APP_NAME ?> <span class="badge">CBT</span>
    </a>
    <div class="navbar-nav">
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <a href="<?= APP_URL ?>/admin/dashboard.php" class="nav-link <?= $isAdminPage ? 'active' : '' ?>">⚙️ Admin Panel</a>
            <?php else: ?>
                <a href="<?= APP_URL ?>/peserta/dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="<?= APP_URL ?>/peserta/exam.php" class="nav-link">📝 Mulai Ujian</a>
                <a href="<?= APP_URL ?>/peserta/history.php" class="nav-link">📊 Hasil</a>
            <?php endif; ?>
            <span style="color:rgba(255,255,255,.6); font-size:.85rem; padding: 0 .5rem;">
                👤 <?= sanitize($_SESSION['nama'] ?? 'User') ?>
            </span>
            <a href="<?= APP_URL ?>/logout.php" class="btn-logout">Keluar</a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/login.php" class="nav-link">Masuk</a>
            <a href="<?= APP_URL ?>/register.php" class="nav-link">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<?php if ($flash): ?>
<div style="padding: .5rem 2rem 0">
    <div class="alert alert-<?= $flash['type'] ?>">
        <?= $flash['type'] === 'success' ? '✅' : ($flash['type'] === 'danger' ? '❌' : 'ℹ️') ?>
        <?= sanitize($flash['message']) ?>
    </div>
</div>
<?php endif; ?>
