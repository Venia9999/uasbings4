<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Manajemen User';

if (isset($_GET['delete']) && (int)$_GET['delete'] !== $_SESSION['user_id']) {
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'User dihapus.');
    redirect(APP_URL . '/admin/users.php');
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM exam_results WHERE user_id=u.id) as exam_count FROM users ORDER BY created_at DESC")->fetchAll();
include '../includes/header.php';
include '../includes/admin_sidebar.php';
?>

<h1 class="page-title">👥 Manajemen User</h1>
<p class="page-subtitle">Daftar seluruh pengguna sistem</p>

<div class="card">
    <div class="card-header">
        <span class="card-title">Semua User (<?= count($users) ?>)</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Ujian</th><th>Terdaftar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= sanitize($u['nama']) ?></strong></td>
                    <td style="color:var(--text-muted); font-size:.875rem;"><?= sanitize($u['email']) ?></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'admin' ? 'badge-danger' : 'badge-primary' ?>">
                            <?= $u['role'] ?>
                        </span>
                    </td>
                    <td><?= $u['exam_count'] ?> kali</td>
                    <td style="font-size:.8rem; color:var(--text-muted);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Hapus user ini?')">🗑️</a>
                        <?php else: ?>
                            <span style="color:var(--text-muted); font-size:.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div>
<?php include '../includes/footer.php'; ?>
