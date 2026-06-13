<?php requireAdmin(); ?>
<div class="admin-layout">
<aside class="sidebar">
    <div style="padding: 1rem 1.5rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div style="font-size:.75rem; opacity:.5; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Admin Panel</div>
        <div style="font-weight:700; color:#fff;"><?= sanitize($_SESSION['nama'] ?? 'Admin') ?></div>
    </div>

    <div class="sidebar-section">Dashboard</div>
    <ul class="sidebar-menu">
        <li><a href="<?= APP_URL ?>/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <span class="icon">📊</span> Dashboard
        </a></li>
        <li><a href="<?= APP_URL ?>/admin/users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
            <span class="icon">👥</span> Manajemen User
        </a></li>
        <li><a href="<?= APP_URL ?>/admin/results.php" class="<?= basename($_SERVER['PHP_SELF']) == 'results.php' ? 'active' : '' ?>">
            <span class="icon">📈</span> Hasil Ujian
        </a></li>
    </ul>

    <div class="sidebar-section">Soal Ujian</div>
    <ul class="sidebar-menu">
        <li><a href="<?= APP_URL ?>/admin/listening.php" class="<?= basename($_SERVER['PHP_SELF']) == 'listening.php' ? 'active' : '' ?>">
            <span class="icon">🎧</span> Listening
        </a></li>
        <li><a href="<?= APP_URL ?>/admin/structure.php" class="<?= basename($_SERVER['PHP_SELF']) == 'structure.php' ? 'active' : '' ?>">
            <span class="icon">📝</span> Structure
        </a></li>
        <li><a href="<?= APP_URL ?>/admin/reading.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reading.php' ? 'active' : '' ?>">
            <span class="icon">📖</span> Reading
        </a></li>
    </ul>

    <ul class="sidebar-menu" style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding-top: .5rem;">
        <li><a href="<?= APP_URL ?>/logout.php">
            <span class="icon">🚪</span> Keluar
        </a></li>
    </ul>
</aside>
<main class="main-content">
