<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Soal Listening';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Hapus file audio juga
    $q = $pdo->prepare("SELECT audio_file FROM listening_questions WHERE id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    if ($row && $row['audio_file']) {
        $audioPath = AUDIO_DIR . $row['audio_file'];
        if (file_exists($audioPath)) unlink($audioPath);
    }
    $pdo->prepare("DELETE FROM listening_questions WHERE id = ?")->execute([$id]);
    flashMessage('success', 'Soal berhasil dihapus.');
    redirect(APP_URL . '/admin/listening.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $question = trim($_POST['question'] ?? '');
    $opt_a    = trim($_POST['option_a'] ?? '');
    $opt_b    = trim($_POST['option_b'] ?? '');
    $opt_c    = trim($_POST['option_c'] ?? '');
    $opt_d    = trim($_POST['option_d'] ?? '');
    $correct  = strtoupper(trim($_POST['correct_answer'] ?? ''));

    if (!$question || !$opt_a || !$opt_b || !$opt_c || !$opt_d || !in_array($correct, ['A','B','C','D'])) {
        flashMessage('danger', 'Semua field wajib diisi dengan benar.');
        redirect(APP_URL . '/admin/listening.php');
    }

    // Handle audio upload
    $audioFile = $_POST['existing_audio'] ?? '';
    if (!empty($_FILES['audio_file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
            flashMessage('danger', 'Format audio harus MP3, WAV, OGG, atau M4A.');
            redirect(APP_URL . '/admin/listening.php');
        }
        $newName = 'audio_' . time() . '_' . rand(100, 999) . '.' . $ext;
        $dest    = AUDIO_DIR . $newName;
        if (!is_dir(AUDIO_DIR)) mkdir(AUDIO_DIR, 0755, true);
        if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $dest)) {
            // Hapus audio lama jika edit
            if ($audioFile && file_exists(AUDIO_DIR . $audioFile)) unlink(AUDIO_DIR . $audioFile);
            $audioFile = $newName;
        } else {
            flashMessage('danger', 'Gagal upload file audio.');
            redirect(APP_URL . '/admin/listening.php');
        }
    }

    if ($id) {
        $pdo->prepare("UPDATE listening_questions SET audio_file=?, question=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_answer=? WHERE id=?")
            ->execute([$audioFile, $question, $opt_a, $opt_b, $opt_c, $opt_d, $correct, $id]);
        flashMessage('success', 'Soal berhasil diperbarui.');
    } else {
        $pdo->prepare("INSERT INTO listening_questions (audio_file, question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?,?,?,?,?,?,?)")
            ->execute([$audioFile, $question, $opt_a, $opt_b, $opt_c, $opt_d, $correct]);
        flashMessage('success', 'Soal baru berhasil ditambahkan.');
    }
    redirect(APP_URL . '/admin/listening.php');
}

// Get edit data
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM listening_questions WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

$questions = $pdo->query("SELECT * FROM listening_questions ORDER BY id DESC")->fetchAll();
include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
    <div>
        <h1 class="page-title">🎧 Soal Listening</h1>
        <p class="page-subtitle">Kelola soal listening dengan file audio</p>
    </div>
    <button onclick="document.getElementById('formSection').scrollIntoView({behavior:'smooth'})" class="btn btn-primary">
        ➕ Tambah Soal
    </button>
</div>

<!-- Form -->
<div class="card" id="formSection" style="margin-bottom:2rem;">
    <div class="card-header">
        <span class="card-title"><?= $editData ? '✏️ Edit Soal' : '➕ Tambah Soal Baru' ?></span>
        <?php if ($editData): ?>
            <a href="<?= APP_URL ?>/admin/listening.php" class="btn btn-outline btn-sm">Batal Edit</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
            <input type="hidden" name="existing_audio" value="<?= $editData['audio_file'] ?? '' ?>">

            <div class="form-group">
                <label>File Audio (MP3/WAV/OGG/M4A)</label>
                <input type="file" name="audio_file" class="form-control" accept="audio/*" onchange="previewAudio(this)">
                <?php if (!empty($editData['audio_file'])): ?>
                    <div class="form-hint">File saat ini: <strong><?= $editData['audio_file'] ?></strong></div>
                    <audio controls style="margin-top:.5rem; width:100%;">
                        <source src="<?= AUDIO_PATH . $editData['audio_file'] ?>">
                    </audio>
                <?php endif; ?>
                <div id="audio-preview-wrap" style="display:none; margin-top:.5rem;">
                    <audio id="audio-preview" controls style="width:100%;"></audio>
                </div>
                <div class="form-hint">Kosongkan jika tidak ingin mengubah audio. Ukuran maks 10MB.</div>
            </div>

            <div class="form-group">
                <label>Pertanyaan</label>
                <textarea name="question" class="form-control" rows="3" placeholder="Tulis pertanyaan listening..." required><?= htmlspecialchars($editData['question'] ?? '') ?></textarea>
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
                        <option value="<?= $opt ?>" <?= ($editData['correct_answer'] ?? '') === $opt ? 'selected' : '' ?>>
                            <?= $opt ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <?= $editData ? '💾 Simpan Perubahan' : '➕ Tambah Soal' ?>
            </button>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Soal Listening (<?= count($questions) ?> soal)</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Audio</th>
                    <th>Pertanyaan</th>
                    <th>Kunci</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($questions)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:2rem; color:var(--text-muted);">Belum ada soal</td></tr>
                <?php else: ?>
                    <?php foreach ($questions as $i => $q): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <?php if ($q['audio_file']): ?>
                                <audio controls style="height:32px; width:180px;">
                                    <source src="<?= AUDIO_PATH . $q['audio_file'] ?>">
                                </audio>
                            <?php else: ?>
                                <span style="color:var(--text-muted); font-size:.8rem;">Tidak ada audio</span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width:350px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            <?= sanitize($q['question']) ?>
                        </td>
                        <td><span class="badge badge-success"><?= $q['correct_answer'] ?></span></td>
                        <td>
                            <a href="?edit=<?= $q['id'] ?>" class="btn btn-outline btn-sm">✏️ Edit</a>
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
