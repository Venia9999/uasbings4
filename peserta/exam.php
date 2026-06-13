<?php
require_once '../includes/config.php';
requireLogin();
$pageTitle  = 'Ujian TOEFL';
$examType   = 'toefl';

// Ambil semua soal
$listeningQs  = $pdo->query("SELECT * FROM listening_questions ORDER BY RAND()")->fetchAll();
$structureQs  = $pdo->query("SELECT * FROM structure_questions ORDER BY RAND()")->fetchAll();
$passages     = $pdo->query("SELECT * FROM reading_passages ORDER BY RAND()")->fetchAll();

$readingData = [];
foreach ($passages as $p) {
    $stmt = $pdo->prepare("SELECT * FROM reading_questions WHERE passage_id = ? ORDER BY id");
    $stmt->execute([$p['id']]);
    $qs = $stmt->fetchAll();
    if ($qs) {
        $readingData[] = ['passage' => $p, 'questions' => $qs];
    }
}

$totalListening = count($listeningQs);
$totalStructure = count($structureQs);
$totalReading   = array_sum(array_map(fn($r) => count($r['questions']), $readingData));
$totalAll       = $totalListening + $totalStructure + $totalReading;

if ($totalAll === 0) {
    flashMessage('warning', 'Bank soal masih kosong. Hubungi admin untuk menambahkan soal.');
    redirect(APP_URL . '/peserta/dashboard.php');
}

include '../includes/header.php';
?>

<div class="page-container" style="max-width:900px;">

<!-- Exam Header -->
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 class="page-title">📋 Ujian TOEFL</h1>
        <p class="page-subtitle"><?= $totalAll ?> soal &nbsp;·&nbsp; Waktu 115 menit</p>
    </div>
    <div class="exam-timer" id="timer-box">
        ⏱️ <span id="timer">115:00</span>
    </div>
</div>

<!-- Progress -->
<div style="margin-bottom:1.5rem;">
    <div style="display:flex; justify-content:space-between; font-size:.8rem; color:var(--text-muted); margin-bottom:.4rem;">
        <span>Progress Menjawab</span>
        <span id="progress-label">0 / <?= $totalAll ?></span>
    </div>
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill" style="width:0%"></div>
    </div>
</div>

<!-- Section Tabs -->
<div class="section-tabs">
    <button class="section-tab active" onclick="showSection('listening', this)">🎧 Listening (<?= $totalListening ?>)</button>
    <button class="section-tab" onclick="showSection('structure', this)">📝 Structure (<?= $totalStructure ?>)</button>
    <button class="section-tab" onclick="showSection('reading', this)">📖 Reading (<?= $totalReading ?>)</button>
</div>

<form method="POST" action="<?= APP_URL ?>/peserta/submit_exam.php" id="examForm" onsubmit="return confirmSubmit()">

<!-- ===== LISTENING SECTION ===== -->
<div id="section-listening">
    <div style="background:linear-gradient(135deg, #1a3a6b, #2d5ba8); color:#fff; border-radius:12px; padding:1.25rem 1.5rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px;">
        <span style="font-size:1.5rem;">🎧</span>
        <div>
            <div style="font-weight:700;">Section 1: Listening Comprehension</div>
            <div style="font-size:.8rem; opacity:.8;">Dengarkan audio, lalu jawab pertanyaan berikut</div>
        </div>
    </div>

    <?php if (empty($listeningQs)): ?>
        <div class="alert alert-warning">⚠️ Belum ada soal listening.</div>
    <?php else: ?>
        <?php foreach ($listeningQs as $i => $q): ?>
        <div class="question-card" id="listening-<?= $i + 1 ?>">
            <?php if ($q['audio_file']): ?>
            <div class="audio-player">
                <h3>🔊 Dengarkan audio berikut</h3>
                <audio controls>
                    <source src="<?= AUDIO_PATH . $q['audio_file'] ?>" type="audio/mpeg">
                    Browser Anda tidak mendukung pemutar audio.
                </audio>
            </div>
            <?php endif; ?>
            <div class="question-text">
                <span class="question-number"><?= $i + 1 ?></span>
                <?= htmlspecialchars($q['question']) ?>
            </div>
            <ul class="options-list">
                <?php foreach (['A','B','C','D'] as $opt): ?>
                <li class="option-item">
                    <label class="option-label">
                        <input type="radio" name="listening_<?= $q['id'] ?>" value="<?= $opt ?>">
                        <span class="option-letter"><?= $opt ?></span>
                        <?= htmlspecialchars($q['option_' . strtolower($opt)]) ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ===== STRUCTURE SECTION ===== -->
<div id="section-structure" style="display:none;">
    <div style="background:linear-gradient(135deg, #b45309, #d97706); color:#fff; border-radius:12px; padding:1.25rem 1.5rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px;">
        <span style="font-size:1.5rem;">📝</span>
        <div>
            <div style="font-weight:700;">Section 2: Structure & Written Expression</div>
            <div style="font-size:.8rem; opacity:.8;">Pilih jawaban yang paling tepat secara gramatikal</div>
        </div>
    </div>

    <?php if (empty($structureQs)): ?>
        <div class="alert alert-warning">⚠️ Belum ada soal structure.</div>
    <?php else: ?>
        <?php foreach ($structureQs as $i => $q): ?>
        <div class="question-card" id="structure-<?= $i + 1 ?>">
            <div class="question-text">
                <span class="question-number"><?= $i + 1 ?></span>
                <?= htmlspecialchars($q['question']) ?>
            </div>
            <ul class="options-list">
                <?php foreach (['A','B','C','D'] as $opt): ?>
                <li class="option-item">
                    <label class="option-label">
                        <input type="radio" name="structure_<?= $q['id'] ?>" value="<?= $opt ?>">
                        <span class="option-letter"><?= $opt ?></span>
                        <?= htmlspecialchars($q['option_' . strtolower($opt)]) ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ===== READING SECTION ===== -->
<div id="section-reading" style="display:none;">
    <div style="background:linear-gradient(135deg, #15803d, #16a34a); color:#fff; border-radius:12px; padding:1.25rem 1.5rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px;">
        <span style="font-size:1.5rem;">📖</span>
        <div>
            <div style="font-weight:700;">Section 3: Reading Comprehension</div>
            <div style="font-size:.8rem; opacity:.8;">Baca teks, kemudian jawab pertanyaan berikut</div>
        </div>
    </div>

    <?php if (empty($readingData)): ?>
        <div class="alert alert-warning">⚠️ Belum ada soal reading.</div>
    <?php else: ?>
        <?php $qNum = 1; foreach ($readingData as $rd): ?>
        <div class="passage-box">
            <div class="passage-title">📄 <?= htmlspecialchars($rd['passage']['title']) ?></div>
            <?= nl2br(htmlspecialchars($rd['passage']['passage'])) ?>
        </div>

        <?php foreach ($rd['questions'] as $q): ?>
        <div class="question-card" id="reading-<?= $qNum ?>">
            <div class="question-text">
                <span class="question-number"><?= $qNum ?></span>
                <?= htmlspecialchars($q['question']) ?>
            </div>
            <ul class="options-list">
                <?php foreach (['A','B','C','D'] as $opt): ?>
                <li class="option-item">
                    <label class="option-label">
                        <input type="radio" name="reading_<?= $q['id'] ?>" value="<?= $opt ?>">
                        <span class="option-letter"><?= $opt ?></span>
                        <?= htmlspecialchars($q['option_' . strtolower($opt)]) ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php $qNum++; endforeach; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Submit -->
<div style="background:var(--card); border:1px solid var(--border); border-radius:12px; padding:1.5rem; margin-top:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
    <div>
        <div style="font-weight:700; color:var(--text);">Selesai menjawab?</div>
        <div style="font-size:.85rem; color:var(--text-muted);">Pastikan semua soal sudah dijawab sebelum submit.</div>
    </div>
    <button type="submit" class="btn btn-primary" style="padding:.75rem 2rem; font-size:1rem;">
        ✅ Kumpulkan Jawaban
    </button>
</div>

</form>
</div>

<script>
function showSection(name, btn) {
    ['listening','structure','reading'].forEach(s => {
        document.getElementById('section-' + s).style.display = s === name ? 'block' : 'none';
    });
    document.querySelectorAll('.section-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
}

// Timer: 115 minutes
startTimer(115 * 60, function() {
    alert('Waktu habis! Jawaban Anda akan dikumpulkan otomatis.');
    document.getElementById('examForm').submit();
});

// Progress tracking
document.addEventListener('change', function() {
    const total = <?= $totalAll ?>;
    const answered = document.querySelectorAll('input[type="radio"]:checked').length;
    document.getElementById('progress-label').textContent = answered + ' / ' + total;
    document.getElementById('progress-fill').style.width = (answered / total * 100) + '%';
});
</script>

<?php include '../includes/footer.php'; ?>
