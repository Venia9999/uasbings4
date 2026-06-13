<?php
// =============================================
// DATABASE CONFIGURATION
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Ganti dengan username MySQL kamu
define('DB_PASS', '');            // Ganti dengan password MySQL kamu
define('DB_NAME', 'toefl_online');

// =============================================
// APP CONFIGURATION
// =============================================
define('APP_NAME', 'TOEFL Online');
define('APP_URL', 'http://localhost/toefl-online'); // Sesuaikan dengan URL kamu
define('AUDIO_PATH', APP_URL . '/assets/audio/');
define('AUDIO_DIR', __DIR__ . '/../assets/audio/');

// =============================================
// SESSION
// =============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================
// DATABASE CONNECTION (PDO)
// =============================================
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
}

// =============================================
// HELPER FUNCTIONS
// =============================================
function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(APP_URL . '/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect(APP_URL . '/index.php');
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function flashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Hitung TOEFL Score (skala 20-68 per section -> total 310-677)
function calculateTOEFLScore($correct, $total) {
    if ($total == 0) return 20;
    $percent = ($correct / $total) * 100;
    // Konversi ke skala TOEFL
    $scaled = round(20 + ($percent / 100) * 48);
    return min(68, max(20, $scaled));
}
?>
