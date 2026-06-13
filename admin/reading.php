<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Soal Reading';

// Delete passage
if (isset($_GET['delete_passage'])) {
    $pdo->prepare("DELETE FROM reading_passages WHERE id = ?")->execute([(int)$_GET['delete_passage']]);
    flashMessage('success', 'Passage dan soal terkait berhasil dihapus.');
    redirect(APP_URL . '/admin/reading.php');
}

// Delete question
if (isset($_GET['delete_q'])) {
    $pdo->prepare("DELETE FROM reading_questions WHERE id = ?")->execute([(int)$_GET['delete_q']]);
    flashMessage('success', 'Soal berhasil dihapus.');
    redirect(APP_URL . '/admin/reading.php?passage=' . ($_GET['pid'] ?? ''));
}

// Add/Edit Passage
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_passage'])) {
    $pid     = (int)($_POST['pid'] ?? 0);
    $title   = trim($_POST['title'] ?? '');
    $passage = trim($_POST['passage'] ?? '');
    if (!$title || !$passage) { flashMessage('danger', 'Judul dan teks wajib diisi.'); redirect(APP_URL . '/admin/reading.php'); }
    if ($pid) {
        $pdo->prepare("UPDATE reading_passages SET title=?, passage=? WHERE id=?")->execute([$title, $passage, $pid]);
        flashMessage('success', 'Passage diperbarui.');
        redirect(APP_URL . '/admin/reading.php?passage=' . $pid);
    } else {
        $pdo->prepare("INSERT INTO reading_passages (title, passage) VALUES (?,?)")->execute([$title, $passage]);
        $newId = $pdo->lastInsertId();
        flashMessage('success', 'Passage baru ditambahkan.');
        redirect(APP_URL . '/admin/reading.php?passage=' . $newId);
    }
}

// Add/Edit Question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_question'])) {
    $qid        = (int)($_POST['qid'] ?? 0);
    $passage_id = (int)($_POST['passage_id'] ?? 0);
    $q          = trim($_POST['question'] ?? '');
    $a          = trim($_POST['option_a'] ?? '');
    $b          = trim($_POST['option_b'] ?? '');
    $c          = trim($_POST['option_c'] ?? '');
    $d          = trim($_POST['option_d'] ?? '');
    $correct    = strtoupper(trim($_POST['correct_answer'] ?? ''));
    if (!$q || !$a || !$b || !$c || !$d || !in_array($correct, ['A','B','C','D'])) {
        flashMessage('danger', 'Semua field soal wajib diisi.'); redirect(APP_URL . '/admin/reading.php?passage=' . $passage_id);
    }
    if ($qid) {
        $pdo->prepare("UPDATE reading_questions SET question=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_answer=? WHERE id=?")
            ->execute([$q, $a, $b, $c, $d, $correct, $qid]);
        flashMessage('success', 'Soal diperbarui.');
    } else {
        $pdo->prepare("INSERT INTO reading_questions (passage_id, question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?,?,?,?,?,?,?)")
            ->execute([$passage_id, $q, $a, $b, $c, $d, $correct]);
        flashMessage('success', 'Soal ditambahkan.');
    }
    redirect(APP_URL . '/admin/reading.php?passage=' . $passage_id);
}

$passages      = $pdo->query("SELECT *, (SELECT COUNT(*) FROM reading_questions WHERE passage_id=reading_passages.id) as q_count FROM reading_passages ORDER BY id DESC")->fetchAll();
$activePassage = null;
$questions     = [];
$editPassage   = null;
$editQuestion  = null;

if (isset($_GET['passage']) && $_GET['passage']) {
    $stmt = $pdo->prepare("SELECT * FROM reading_passages WHERE id = ?");
    $stmt->execute([(int)$_GET['passage']]);
    $activePassage = $stmt->fetch();
    if ($activePassage) {
        $stmt2 = $pdo->prepare("SELECT * FROM reading_questions WHERE passage_id = ? ORDER BY id");
        $stmt2->execute([$activePassage['id']]);
        $questions = $stmt2->fetchAll();
    }
}

if (isset($_GET['edit_passage'])) {
    $stmt = $pdo->prepare("SELECT * FROM reading_passages WHERE id = ?");
    $stmt->execute([(int)$_GET['edit_passage']]);
    $editPassage = $stmt->fetch();
}

if (isset($_GET['edit_q'])) {
    $stmt = $pdo->prepare("SELECT * FROM reading_questions WHERE id = ?");
    $stmt->execute([(int)$_GET['edit_q']]);
    $editQuestion = $stmt->fetch();
}

include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<h1 class="page-title">📖 Soal Reading</h1>
<p class="page-subtitle">Kelola passage dan pertanyaan reading comprehension</p>

<!-- PASSAGE FORM -->
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header">
        <span class="card-title"><?= $editPassage ? '✏️ Edit Passage' : '➕ Tambah Passage Baru' ?></span>
        <?php if ($editPassage): ?><a href="<?= APP_URL ?>/admin/reading.php" class="btn btn-outline btn-sm">Batal</a><?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="save_passage" value="1">
            <input type="hidden" name="pid" value="<?= $editPassage['id'] ?? 0 ?>">
            <div class="form-group">
                <label>Judul Teks</label>
                <input type="text" name="title" class="form-control" placeholder="Misal: The Amazon Rainforest" value="<?= htmlspecialchars($editPassage['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Teks Bacaan</label>
                <textarea name="passage" class="form-control" rows="8" placeholder="Tuliskan teks reading di sini..." oninput="updateWordCount(this,'wc')" required><?= htmlspecialchars($editPassage['passage'] ?? '') ?></textarea>
                <div class="form-hint">Panjang teks: <span id="wc">0 kata</span></div>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editPassage ? '💾 Simpan' : '➕ Tambah Passage' ?></button>
        </form>
    </div>
</div>

<!-- PASSAGES LIST -->
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header"><span class="card-title">Daftar Passage (<?= count($passages) ?>)</span></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Judul</th><th>Jumlah Soal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($passages)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:2rem; color:var(--text-muted);">Belum ada passage</td></tr>
                <?php else: ?>
                    <?php foreach ($passages as $i => $p): ?>
                    <tr style="<?= ($activePassage['id'] ?? 0) == $p['id'] ? 'background:#eff6ff;' : '' ?>">
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= sanitize($p['title']) ?></strong></td>
                        <td><span class="badge badge-primary"><?= $p['q_count'] ?> soal</span></td>
                        <td>
                            <a href="?passage=<?= $p['id'] ?>" class="btn btn-outline btn-sm">📋 Kelola Soal</a>
                            <a href="?edit_passage=<?= $p['id'] ?>" class="btn btn-outline btn-sm">✏️ Edit</a>
                            <a href="?delete_passage=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Hapus passage ini dan semua soalnya?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- QUESTIONS for active passage -->
<?php if ($activePassage): ?>
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header">
        <span class="card-title">📖 Soal untuk: <?= sanitize($activePassage['title']) ?></span>
    </div>
    <div class="card-body" style="background:#fffbf0;">
        <div class="passage-title"><?= sanitize($activePassage['title']) ?></div>
        <p style="font-size:.875rem; line-height:1.8; color:var(--text);"><?= nl2br(sanitize($activePassage['passage'])) ?></p>
    </div>
</div>

<!-- Add question form -->
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header">
        <span class="card-title"><?= $editQuestion ? '✏️ Edit Soal' : '➕ Tambah Soal' ?></span>
        <?php if ($editQuestion): ?><a href="?passage=<?= $activePassage['id'] ?>" class="btn btn-outline btn-sm">Batal</a><?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="save_question" value="1">
            <input type="hidden" name="passage_id" value="<?= $activePassage['id'] ?>">
            <input type="hidden" name="qid" value="<?= $editQuestion['id'] ?? 0 ?>">
            <div class="form-group">
                <label>Pertanyaan</label>
                <textarea name="question" class="form-control" rows="3" placeholder="Tulis pertanyaan berdasarkan teks..." required><?= htmlspecialchars($editQuestion['question'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Pilihan A</label>
                    <input type="text" name="option_a" class="form-control" value="<?= htmlspecialchars($editQuestion['option_a'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan B</label>
                    <input type="text" name="option_b" class="form-control" value="<?= htmlspecialchars($editQuestion['option_b'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan C</label>
                    <input type="text" name="option_c" class="form-control" value="<?= htmlspecialchars($editQuestion['option_c'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan D</label>
                    <input type="text" name="option_d" class="form-control" value="<?= htmlspecialchars($editQuestion['option_d'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Kunci Jawaban</label>
                <select name="correct_answer" class="form-control" style="max-width:150px;" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach (['A','B','C','D'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($editQuestion['correct_answer'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editQuestion ? '💾 Simpan' : '➕ Tambah Soal' ?></button>
        </form>
    </div>
</div>

<!-- Question list -->
<div class="card">
    <div class="card-header"><span class="card-title">Daftar Soal (<?= count($questions) ?>)</span></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Pertanyaan</th><th>Kunci</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($questions)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:2rem; color:var(--text-muted);">Belum ada soal untuk passage ini</td></tr>
                <?php else: ?>
                    <?php foreach ($questions as $i => $q): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= sanitize($q['question']) ?></td>
                        <td><span class="badge badge-success"><?= $q['correct_answer'] ?></span></td>
                        <td>
                            <a href="?passage=<?= $activePassage['id'] ?>&edit_q=<?= $q['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?delete_q=<?= $q['id'] ?>&pid=<?= $activePassage['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

</main></div>
<?php include '../includes/footer.php'; ?>
