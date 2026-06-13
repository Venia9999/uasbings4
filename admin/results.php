<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Hasil Ujian';

$results = $pdo->query("
    SELECT er.*, u.nama, u.email
    FROM exam_results er
    JOIN users u ON u.id = er.user_id
    ORDER BY er.exam_date DESC
")->fetchAll();

include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<h1 class="page-title">📈 Hasil Ujian</h1>
<p class="page-subtitle">Rekap seluruh hasil ujian peserta</p>

<div class="card">
    <div class="card-header">
        <span class="card-title">Semua Hasil (<?= count($results) ?>)</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Peserta</th>
                    <th>Listening</th>
                    <th>Structure</th>
                    <th>Reading</th>
                    <th>Total TOEFL</th>
                    <th>Grade</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($results)): ?>
                    <tr><td colspan="8" style="text-align:center; padding:2rem; color:var(--text-muted);">Belum ada data</td></tr>
                <?php else: ?>
                    <?php foreach ($results as $i => $r):
                        $grade = $r['total_score'] >= 550 ? 'Sangat Baik' : ($r['total_score'] >= 450 ? 'Baik' : ($r['total_score'] >= 350 ? 'Cukup' : 'Perlu Latihan'));
                        $badgeClass = $r['total_score'] >= 550 ? 'badge-success' : ($r['total_score'] >= 450 ? 'badge-primary' : ($r['total_score'] >= 350 ? 'badge-warning' : 'badge-danger'));
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <strong><?= sanitize($r['nama']) ?></strong><br>
                            <span style="font-size:.78rem; color:var(--text-muted);"><?= sanitize($r['email']) ?></span>
                        </td>
                        <td><?= $r['listening_score'] ?></td>
                        <td><?= $r['structure_score'] ?></td>
                        <td><?= $r['reading_score'] ?></td>
                        <td><strong style="font-size:1.1rem; color:var(--primary);"><?= $r['total_score'] ?></strong></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $grade ?></span></td>
                        <td style="font-size:.8rem; color:var(--text-muted);"><?= date('d M Y H:i', strtotime($r['exam_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div>
<?php include '../includes/footer.php'; ?>
