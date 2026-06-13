<?php
require_once '../includes/config.php';
requireLogin();
$pageTitle = 'Hasil Ujian';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT er.*, u.nama FROM exam_results er JOIN users u ON u.id=er.user_id WHERE er.id=? AND er.user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$result = $stmt->fetch();

if (!$result) {
    flashMessage('danger', 'Data hasil ujian tidak ditemukan.');
    redirect(APP_URL . '/peserta/dashboard.php');
}

$grade = $result['total_score'] >= 550 ? 'Sangat Baik' : ($result['total_score'] >= 450 ? 'Baik' : ($result['total_score'] >= 350 ? 'Cukup' : 'Perlu Banyak Latihan'));
$gradeColor = $result['total_score'] >= 550 ? '#16a34a' : ($result['total_score'] >= 450 ? '#2d5ba8' : ($result['total_score'] >= 350 ? '#d97706' : '#dc2626'));

include '../includes/header.php';
?>

<div class="page-container" style="max-width:700px;">

<div class="card" style="margin-bottom:1.5rem; text-align:center; overflow:hidden;">
    <div style="background:linear-gradient(135deg, var(--primary), var(--primary-light)); padding:2.5rem 2rem; color:#fff;">
        <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:1.5rem;">🎓 Hasil Ujian TOEFL Anda</h2>
        <div style="width:140px; height:140px; border-radius:50%; background:rgba(255,255,255,.15); border:4px solid rgba(255,255,255,.4); display:flex; flex-direction:column; align-items:center; justify-content:center; margin:0 auto 1rem;">
            <div style="font-size:2.8rem; font-weight:800; line-height:1;"><?= $result['total_score'] ?></div>
            <div style="font-size:.75rem; opacity:.85; margin-top:4px;">Total Score</div>
        </div>
        <div style="display:inline-block; background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.4); border-radius:20px; padding:.4rem 1.2rem; font-weight:700; font-size:1rem;">
            <?= $grade ?>
        </div>
        <div style="font-size:.8rem; opacity:.75; margin-top:.75rem;">
            <?= sanitize($result['nama']) ?> &nbsp;·&nbsp; <?= date('d M Y H:i', strtotime($result['exam_date'])) ?>
        </div>
    </div>

    <div style="padding:2rem;">
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem;">
            <div style="background:#eff6ff; border-radius:10px; padding:1rem; text-align:center;">
                <div style="font-size:1.6rem; font-weight:700; color:var(--primary);"><?= $result['listening_score'] ?></div>
                <div style="font-size:.75rem; color:var(--text-muted); margin-top:4px;">🎧 Listening</div>
            </div>
            <div style="background:#fef3c7; border-radius:10px; padding:1rem; text-align:center;">
                <div style="font-size:1.6rem; font-weight:700; color:#b45309;"><?= $result['structure_score'] ?></div>
                <div style="font-size:.75rem; color:var(--text-muted); margin-top:4px;">📝 Structure</div>
            </div>
            <div style="background:#dcfce7; border-radius:10px; padding:1rem; text-align:center;">
                <div style="font-size:1.6rem; font-weight:700; color:#15803d;"><?= $result['reading_score'] ?></div>
                <div style="font-size:.75rem; color:var(--text-muted); margin-top:4px;">📖 Reading</div>
            </div>
        </div>

        <!-- Score Interpretation -->
        <div style="background:#f8fafc; border-radius:10px; padding:1.25rem; margin-bottom:1.5rem; text-align:left;">
            <div style="font-weight:700; margin-bottom:.75rem; font-size:.9rem;">📊 Interpretasi Skor TOEFL</div>
            <?php
            $bands = [
                ['≥ 600', 'Sangat Fasih — cocok untuk S2/S3 internasional', '#16a34a'],
                ['550–599', 'Baik — memenuhi banyak persyaratan universitas', '#2d5ba8'],
                ['500–549', 'Menengah — layak untuk program S1 internasional', '#d97706'],
                ['450–499', 'Di bawah rata-rata — perlu persiapan lebih', '#e57c00'],
                ['< 450', 'Perlu banyak latihan', '#dc2626'],
            ];
            foreach ($bands as $b): ?>
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:.4rem; font-size:.82rem; <?= $result['total_score'] >= (int)$b[0] ? 'font-weight:700;' : 'opacity:.6;' ?>">
                <span style="width:8px; height:8px; border-radius:50%; background:<?= $b[2] ?>; flex-shrink:0;"></span>
                <span style="color:<?= $b[2] ?>; min-width:80px;"><?= $b[0] ?></span>
                <span style="color:var(--text-muted);"><?= $b[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="display:flex; gap:.75rem; justify-content:center; flex-wrap:wrap;">
            <a href="<?= APP_URL ?>/peserta/exam.php" class="btn btn-primary">🔄 Ujian Lagi</a>
            <a href="<?= APP_URL ?>/peserta/history.php" class="btn btn-outline">📜 Riwayat Ujian</a>
            <a href="<?= APP_URL ?>/peserta/dashboard.php" class="btn btn-outline">🏠 Dashboard</a>
        </div>
    </div>
</div>

</div>
<?php include '../includes/footer.php'; ?>
