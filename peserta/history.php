<?php
require_once '../includes/config.php';
requireLogin();
$pageTitle = 'Riwayat Ujian';

$results = $pdo->prepare("SELECT * FROM exam_results WHERE user_id = ? ORDER BY exam_date DESC");
$results->execute([$_SESSION['user_id']]);
$results = $results->fetchAll();

include '../includes/header.php';
?>
<div class="page-container">

<h1 class="page-title">📜 Riwayat Ujian</h1>
<p class="page-subtitle">Semua hasil ujian TOEFL Anda</p>

<?php if (empty($results)): ?>
    <div class="card">
        <div class="card-body" style="text-align:center; padding:3rem;">
            <div style="font-size:3rem; margin-bottom:1rem;">📋</div>
            <div style="font-weight:700; color:var(--text); margin-bottom:.5rem;">Belum Ada Riwayat Ujian</div>
            <p style="color:var(--text-muted); margin-bottom:1.5rem;">Anda belum pernah mengikuti ujian TOEFL.</p>
            <a href="<?= APP_URL ?>/peserta/exam.php" class="btn btn-primary">🚀 Mulai Ujian Pertama</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal Ujian</th>
                        <th>Listening</th>
                        <th>Structure</th>
                        <th>Reading</th>
                        <th>Total Skor</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $i => $r):
                        $grade = $r['total_score'] >= 550 ? 'Sangat Baik' : ($r['total_score'] >= 450 ? 'Baik' : ($r['total_score'] >= 350 ? 'Cukup' : 'Perlu Latihan'));
                        $bc = $r['total_score'] >= 550 ? 'badge-success' : ($r['total_score'] >= 450 ? 'badge-primary' : ($r['total_score'] >= 350 ? 'badge-warning' : 'badge-danger'));
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= date('d M Y, H:i', strtotime($r['exam_date'])) ?></td>
                        <td><?= $r['listening_score'] ?></td>
                        <td><?= $r['structure_score'] ?></td>
                        <td><?= $r['reading_score'] ?></td>
                        <td><strong style="font-size:1.1rem; color:var(--primary);"><?= $r['total_score'] ?></strong></td>
                        <td><span class="badge <?= $bc ?>"><?= $grade ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

</div>
<?php include '../includes/footer.php'; ?>
