<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    redirect(APP_URL . (isAdmin() ? '/admin/dashboard.php' : '/peserta/dashboard.php'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            redirect(APP_URL . ($user['role'] === 'admin' ? '/admin/dashboard.php' : '/peserta/dashboard.php'));
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <h1>🎓 TOEFL</h1>
            <p>Computer-Based Testing Platform</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">❌ <?= sanitize($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:.75rem;">
                Masuk ke Sistem
            </button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; font-size:.875rem; color:var(--text-muted);">
            Belum punya akun? <a href="<?= APP_URL ?>/register.php" style="color:var(--primary-light); font-weight:600;">Daftar di sini</a>
        </p>

        <div style="margin-top:1.5rem; padding:1rem; background:#f8fafc; border-radius:8px; font-size:.8rem; color:var(--text-muted);">
            <strong>Demo Admin:</strong> admin@toefl.com / admin123
        </div>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
