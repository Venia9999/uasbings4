<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Soal Structure';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM structure_questions WHERE id = ?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Soal berhasil dihapus.');
    redirect(APP_URL . '/admin/structure.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int)($_POST['id'] ?? 0);
    $q       = trim($_POST['question'] ?? '');
    $a       = trim($_POST['option_a'] ?? '');
    $b       = trim($_POST['option_b'] ?? '');
    $c       = trim($_POST['option_c'] ?? '');
    $d       = trim($_POST['option_d'] ?? '');
    $correct = strtoupper(trim($_POST['correct_answer'] ?? ''));

    if (!$q || !$a || !$b || !$c || !$d || !in_array($correct, ['A','B','C','D'])) {
        flashMessage('danger', 'Semua field wajib diisi.');
        redirect(APP_URL . '/admin/structure.php');
    }

    if ($id) {
        $pdo->prepare("UPDATE structure_questions SET question=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_answer=? WHERE id=?")
            ->execute([$q, $a, $b, $c, $d, $correct, $id]);
        flashMessage('success', 'Soal berhasil diperbarui.');
    } else {
        $pdo->prepare("INSERT INTO structure_questions (question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?,?,?,?,?,?)")
            ->execute([$q, $a, $b, $c, $d, $correct]);
        flashMessage('success', 'Soal berhasil ditambahkan.');
    }
    redirect(APP_URL . '/admin/structure.php');
}

$editData  = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM structure_questions WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$questions = $pdo->query("SELECT * FROM structure_questions ORDER BY id DESC")->fetchAll();
include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
    <div>
        <h1 class="page-title">📝 Soal Structure</h1>
        <p class="page-subtitle">Kelola soal Structure & Written Expression</p>
    </div>
</div>

<div class="card" style="margin-bottom:2rem;">
    <div class="card-header">
        <span class="card-title"><?= $editData ? '✏️ Edit Soal' : '➕ Tambah Soal Baru' ?></span>
        <?php if ($editData): ?><a href="<?= APP_URL ?>/admin/structure.php" class="btn btn-outline btn-sm">Batal</a><?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
            <div class="form-group">
                <label>Pertanyaan / Kalimat</label>
                <textarea name="question" class="form-control" rows="4" placeholder="Contoh: The students _____ studying when the teacher arrived." required><?= htmlspecialchars($editData['question'] ?? '') ?></textarea>
                <div class="form-hint">Gunakan _____ untuk bagian yang dikosongkan</div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Pilihan A</label>
                    <input type="text" name="option_a" class="form-control" value="<?= htmlspecialchars($editData['option_a'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan B</label>
                    <input type="text" name="option_b" class="form-control" value="<?= htmlspecialchars($editData['option_b'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan C</label>
                    <input type="text" name="option_c" class="form-control" value="<?= htmlspecialchars($editData['option_c'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Pilihan D</label>
                    <input type="text" name="option_d" class="form-control" value="<?= htmlspecialchars($editData['option_d'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Kunci Jawaban</label>
                <select name="correct_answer" class="form-control" style="max-width:150px;" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach (['A','B','C','D'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= ($editData['correct_answer'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editData ? '💾 Simpan' : '➕ Tambah' ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Soal Structure (<?= count($questions) ?> soal)</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>#</th><th>Pertanyaan</th><th>A</th><th>B</th><th>C</th><th>D</th><th>Kunci</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (empty($questions)): ?>
                    <tr><td colspan="8" style="text-align:center; padding:2rem; color:var(--text-muted);">Belum ada soal</td></tr>
                <?php else: ?>
                    <?php foreach ($questions as $i => $q): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= sanitize($q['question']) ?></td>
                        <td style="font-size:.8rem;"><?= sanitize($q['option_a']) ?></td>
                        <td style="font-size:.8rem;"><?= sanitize($q['option_b']) ?></td>
                        <td style="font-size:.8rem;"><?= sanitize($q['option_c']) ?></td>
                        <td style="font-size:.8rem;"><?= sanitize($q['option_d']) ?></td>
                        <td><span class="badge badge-success"><?= $q['correct_answer'] ?></span></td>
                        <td>
                            <a href="?edit=<?= $q['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                            <a href="?delete=<?= $q['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div>
<?php include '../includes/footer.php'; ?>
