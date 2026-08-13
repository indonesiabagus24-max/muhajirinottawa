<?php
/**
 * Konfigurasi Koneksi Database
 * Sesuaikan nilai berikut dengan kredensial hosting Anda.
 */
define('DB_HOST', 'sql312.infinityfree.com');
define('DB_NAME', 'if0_42505860_masjid_muhajirin');
define('DB_USER', 'if0_42505860');
define('DB_PASS', 'PdkccCWJvZry');
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    if (!defined('INSTALLER_MODE')) {
        die('Koneksi database gagal. Pastikan database sudah dibuat dan konfigurasi di config/database.php sudah benar. (' . $e->getMessage() . ')');
    }
}
