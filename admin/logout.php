<?php
require_once __DIR__ . '/../config/config.php';
if (is_logged_in()) {
    log_activity($pdo, $_SESSION['admin_id'], 'Logout dari panel admin');
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
redirect(BASE_URL . '/admin/login.php');
