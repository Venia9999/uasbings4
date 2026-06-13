<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Dashboard Admin';

// Ambil statistik
$stats = [
    'users'     => $pdo->query("SELECT COUNT(*) FROM users WHERE role='peserta'")->fetchColumn(),
    'listening' => $pdo->query("SELECT COUNT(*) FROM listening_questions")->fetchColumn(),
    'structure' => $pdo->query("SELECT COUNT(*) FROM structure_questions")->fetchColumn(),
    'reading'   => $pdo->query("SELECT COUNT(*) FROM reading_questions")->fetchColumn(),
    'exams'     => $pdo->query("SELECT COUNT(*) FROM exam_results")->fetchColumn(),
];

$avgScore = $pdo->query("SELECT AVG(total_score) FROM exam_results")->fetchColumn();
$recentResults = $pdo->query("
    SELECT er.*, u.nama
    FROM exam_results er
    JOIN users u ON u.id = er.user_id
    ORDER BY er.exam_date DESC LIMIT 10
")->fetchAll();

include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<h1 class="page-title">Dashboard Admin</h1>
<p class="page-subtitle">Selamat datang kembali, <?= sanitize($_SESSION['nama']) ?>!</p>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div>
            <div class="stat-value"><?= $stats['users'] ?></div>
            <div class="stat-label">Total Peserta</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📝</div>
        <div>
            <div class="stat-value"><?= $stats['exams'] ?></div>
            <div class="stat-label">Ujian Selesai</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">⭐</div>
        <div>
            <div class="stat-value"><?= $avgScore ? round($avgScore) : '—' ?></div>
            <div class="stat-label">Rata-rata Skor</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">❓</div>
        <div>
            <div class="stat-value"><?= $stats['listening'] + $stats['structure'] + $stats['reading'] ?></div>
            <div class="stat-label">Total Soal</div>
        </div>
    </div>
</div>

<!-- Bank Soal Summary -->
<div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1.25rem; margin-bottom:2rem;">
    <div class="card">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:2rem; margin-bottom:.5rem;">🎧</div>
            <div style="font-size:1.5rem; font-weight:700; color:var(--primary);"><?= $stats['listening'] ?></div>
            <div style="color:var(--text-muted); font-size:.85rem;">Soal Listening</div>
            <a href="<?= APP_URL ?>/admin/listening.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Kelola</a>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:2rem; margin-bottom:.5rem;">📝</div>
            <div style="font-size:1.5rem; font-weight:700; color:var(--primary);"><?= $stats['structure'] ?></div>
            <div style="color:var(--text-muted); font-size:.85rem;">Soal Structure</div>
            <a href="<?= APP_URL ?>/admin/structure.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Kelola</a>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:2rem; margin-bottom:.5rem;">📖</div>
            <div style="font-size:1.5rem; font-weight:700; color:var(--primary);"><?= $stats['reading'] ?></div>
            <div style="color:var(--text-muted); font-size:.85rem;">Soal Reading</div>
            <a href="<?= APP_URL ?>/admin/reading.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Kelola</a>
        </div>
    </div>
</div>

<!-- Recent Results -->
<div class="card">
    <div class="card-header">
        <span class="card-title">📊 Hasil Ujian Terbaru</span>
        <a href="<?= APP_URL ?>/admin/results.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Listening</th>
                    <th>Structure</th>
                    <th>Reading</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentResults)): ?>
                    <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem;">Belum ada data ujian</td></tr>
                <?php else: ?>
                    <?php foreach ($recentResults as $r): ?>
                    <tr>
                        <td><?= sanitize($r['nama']) ?></td>
                        <td><span class="badge badge-primary"><?= $r['listening_score'] ?></span></td>
                        <td><span class="badge badge-warning"><?= $r['structure_score'] ?></span></td>
                        <td><span class="badge badge-success"><?= $r['reading_score'] ?></span></td>
                        <td><strong><?= $r['total_score'] ?></strong></td>
                        <td style="color:var(--text-muted); font-size:.8rem;"><?= date('d M Y H:i', strtotime($r['exam_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div>
<?php include '../includes/footer.php'; ?>
