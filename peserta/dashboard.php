<?php
require_once '../includes/config.php';
requireLogin();
$pageTitle = 'Dashboard Peserta';

$userId  = $_SESSION['user_id'];
$results = $pdo->prepare("SELECT * FROM exam_results WHERE user_id = ? ORDER BY exam_date DESC");
$results->execute([$userId]);
$results = $results->fetchAll();

$bestScore = $results ? max(array_column($results, 'total_score')) : 0;
$avgScore  = $results ? round(array_sum(array_column($results, 'total_score')) / count($results)) : 0;

include '../includes/header.php';
?>
<div class="page-container">

<h1 class="page-title">👋 Halo, <?= sanitize($_SESSION['nama']) ?>!</h1>
<p class="page-subtitle">Selamat datang di platform TOEFL Online</p>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">📝</div>
        <div>
            <div class="stat-value"><?= count($results) ?></div>
            <div class="stat-label">Ujian Diikuti</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">⭐</div>
        <div>
            <div class="stat-value"><?= $bestScore ?: '—' ?></div>
            <div class="stat-label">Skor Terbaik</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">📊</div>
        <div>
            <div class="stat-value"><?= $avgScore ?: '—' ?></div>
            <div class="stat-label">Rata-rata Skor</div>
        </div>
    </div>
</div>

<!-- CTA Ujian -->
<div style="background: linear-gradient(135deg, var(--primary), var(--primary-light)); border-radius:16px; padding:2.5rem; color:#fff; margin-bottom:2rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
    <div>
        <h2 style="font-size:1.5rem; font-weight:700; margin-bottom:.5rem;">Siap untuk Ujian TOEFL?</h2>
        <p style="opacity:.85; font-size:.9rem;">Waktu ujian: 115 menit | 3 Section: Listening, Structure & Written Expression, Reading</p>
    </div>
    <a href="<?= APP_URL ?>/peserta/exam.php" style="background:var(--accent); color:#fff; padding:1rem 2rem; border-radius:10px; font-weight:700; text-decoration:none; font-size:1rem; flex-shrink:0;">
        🚀 Mulai Ujian Sekarang
    </a>
</div>

<!-- Section info -->
<div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.25rem; margin-bottom:2rem;">
    <div class="card">
        <div class="card-body">
            <div style="font-size:2rem; margin-bottom:.5rem;">🎧</div>
            <div style="font-weight:700; color:var(--primary); margin-bottom:.25rem;">Listening Comprehension</div>
            <div style="font-size:.8rem; color:var(--text-muted);">Memahami percakapan dan ceramah dalam bahasa Inggris</div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size:2rem; margin-bottom:.5rem;">📝</div>
            <div style="font-weight:700; color:var(--primary); margin-bottom:.25rem;">Structure & Written Expression</div>
            <div style="font-size:.8rem; color:var(--text-muted);">Tata bahasa dan ekspresi tertulis dalam bahasa Inggris</div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="font-size:2rem; margin-bottom:.5rem;">📖</div>
            <div style="font-weight:700; color:var(--primary); margin-bottom:.25rem;">Reading Comprehension</div>
            <div style="font-size:.8rem; color:var(--text-muted);">Memahami teks akademik dalam bahasa Inggris</div>
        </div>
    </div>
</div>

<!-- History -->
<?php if (!empty($results)): ?>
<div class="card">
    <div class="card-header">
        <span class="card-title">📜 Riwayat Ujian</span>
        <a href="<?= APP_URL ?>/peserta/history.php" class="btn btn-outline btn-sm">Lihat Detail</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Listening</th><th>Structure</th><th>Reading</th><th>Total</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($results, 0, 5) as $r):
                    $grade = $r['total_score'] >= 550 ? 'Sangat Baik' : ($r['total_score'] >= 450 ? 'Baik' : ($r['total_score'] >= 350 ? 'Cukup' : 'Perlu Latihan'));
                ?>
                <tr>
                    <td style="font-size:.85rem;"><?= date('d M Y H:i', strtotime($r['exam_date'])) ?></td>
                    <td><?= $r['listening_score'] ?></td>
                    <td><?= $r['structure_score'] ?></td>
                    <td><?= $r['reading_score'] ?></td>
                    <td><strong style="color:var(--primary);"><?= $r['total_score'] ?></strong></td>
                    <td><span class="badge <?= $r['total_score'] >= 550 ? 'badge-success' : ($r['total_score'] >= 450 ? 'badge-primary' : 'badge-warning') ?>"><?= $grade ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

</div>
<?php include '../includes/footer.php'; ?>
