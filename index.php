<?php
require_once 'includes/config.php';
if (isLoggedIn()) {
    redirect(APP_URL . (isAdmin() ? '/admin/dashboard.php' : '/peserta/dashboard.php'));
} else {
    redirect(APP_URL . '/login.php');
}
