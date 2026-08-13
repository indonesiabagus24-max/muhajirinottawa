<?php
/**
 * Konfigurasi umum aplikasi
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

define('BASE_URL', ''); // Kosongkan jika di root domain. Isi '/masjid-muhajirin' jika di subfolder.
define('SITE_NAME', 'Masjid Muhajirin Ottawa');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('MAX_UPLOAD_SIZE', 3 * 1024 * 1024); // 3MB
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);

error_reporting(E_ALL);
ini_set('display_errors', '0'); // set '1' saat development

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
