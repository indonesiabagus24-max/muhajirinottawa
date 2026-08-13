<?php
/**
 * Kumpulan fungsi bantu (helper) aplikasi
 */

/* =========================================================
   GENERAL HELPERS
   ========================================================= */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function formatTanggalIndo($date, $withTime = false) {
    if (empty($date)) return '-';
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($date);
    $result = date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    if ($withTime) {
        $result .= ', ' . date('H:i', $ts);
    }
    return $result;
}

function formatJam($time) {
    if (empty($time)) return '';
    return date('H:i', strtotime($time));
}

/* =========================================================
   CSRF PROTECTION
   ========================================================= */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify() {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('Permintaan tidak valid (CSRF token mismatch). Silakan kembali dan coba lagi.');
    }
}

/* =========================================================
   AUTH (ADMIN)
   ========================================================= */
function is_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function current_admin() {
    if (!is_logged_in()) return null;
    return [
        'id'      => $_SESSION['admin_id'],
        'username'=> $_SESSION['admin_username'],
        'nama'    => $_SESSION['admin_nama'],
        'role'    => $_SESSION['admin_role'],
    ];
}

function is_super_admin() {
    return is_logged_in() && $_SESSION['admin_role'] === 'super_admin';
}

function require_login() {
    if (!is_logged_in()) {
        redirect(BASE_URL . '/admin/login.php');
    }
}

function require_super_admin() {
    require_login();
    if (!is_super_admin()) {
        flash('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect(BASE_URL . '/admin/index.php');
    }
}

function log_activity($pdo, $adminId, $activity) {
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_log (admin_id, aktivitas) VALUES (?, ?)");
        $stmt->execute([$adminId, $activity]);
    } catch (Exception $e) { /* silent */ }
}

/* =========================================================
   UPLOAD GAMBAR
   ========================================================= */
/**
 * Meng-upload file gambar dengan validasi.
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function upload_image($fileInput, $subfolder, $oldFile = null) {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => $oldFile, 'error' => null]; // tidak ada file baru, pertahankan lama
    }
    $file = $_FILES[$fileInput];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat upload file.'];
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran file maksimal 3MB.'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT)) {
        return ['success' => false, 'filename' => null, 'error' => 'Format file harus: ' . implode(', ', ALLOWED_IMAGE_EXT)];
    }
    // Validasi bahwa file benar-benar gambar
    $imgInfo = @getimagesize($file['tmp_name']);
    if ($imgInfo === false) {
        return ['success' => false, 'filename' => null, 'error' => 'File yang diunggah bukan gambar yang valid.'];
    }

    $targetDir = UPLOAD_DIR . $subfolder . '/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $newName = uniqid($subfolder . '_', true) . '.' . $ext;
    $target = $targetDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file ke server.'];
    }

    // Hapus file lama jika ada
    if ($oldFile && file_exists($targetDir . $oldFile)) {
        @unlink($targetDir . $oldFile);
    }

    return ['success' => true, 'filename' => $newName, 'error' => null];
}

function delete_image($subfolder, $filename) {
    if ($filename) {
        $path = UPLOAD_DIR . $subfolder . '/' . $filename;
        if (file_exists($path)) @unlink($path);
    }
}

function image_url($subfolder, $filename, $default = null) {
    if (empty($filename)) {
        return $default ?? (BASE_URL . '/assets/img/no-image.png');
    }
    return UPLOAD_URL . $subfolder . '/' . $filename;
}

/* =========================================================
   VISITOR COUNTER
   ========================================================= */
function track_visitor($pdo) {
    if (isset($_SESSION['visited_today']) && $_SESSION['visited_today'] === date('Y-m-d')) {
        return; // sudah dihitung untuk sesi ini hari ini
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO visitor_stats (tanggal, jumlah) VALUES (CURDATE(), 1)
                                ON DUPLICATE KEY UPDATE jumlah = jumlah + 1");
        $stmt->execute();
        $_SESSION['visited_today'] = date('Y-m-d');
    } catch (Exception $e) { /* silent */ }
}

function get_total_visitor($pdo) {
    try {
        $stmt = $pdo->query("SELECT COALESCE(SUM(jumlah),0) as total FROM visitor_stats");
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

function get_today_visitor($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT jumlah FROM visitor_stats WHERE tanggal = CURDATE()");
        $stmt->execute();
        return (int)($stmt->fetchColumn() ?: 0);
    } catch (Exception $e) {
        return 0;
    }
}

/* =========================================================
   DATA HELPERS (ambil profil masjid, dsb)
   ========================================================= */
function get_profil($pdo) {
    static $cache = null;
    if ($cache !== null) return $cache;
    $stmt = $pdo->query("SELECT * FROM profil_masjid WHERE id = 1");
    $cache = $stmt->fetch();
    return $cache;
}

function hari_indo_now() {
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    return $hari[date('w')];
}

/* =========================================================
   HTTP FETCH JSON (untuk integrasi API eksternal)
   ========================================================= */
function http_get_json($url, $timeout = 8) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => ['User-Agent: MasjidMuhajirinOttawa/1.0', 'Accept: application/json'],
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $body = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($body === false) {
            return ['error' => $err ?: 'Gagal menghubungi layanan eksternal.'];
        }
    } else if (ini_get('allow_url_fopen')) {
        $context = stream_context_create(['http' => ['timeout' => $timeout, 'header' => "User-Agent: MasjidMuhajirinOttawa/1.0\r\nAccept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            return ['error' => 'Gagal menghubungi layanan eksternal.'];
        }
    } else {
        return ['error' => 'Server tidak mendukung koneksi keluar (cURL/allow_url_fopen nonaktif).'];
    }
    $json = json_decode($body, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['error' => 'Format respon layanan eksternal tidak valid.'];
    }
    return $json;
}
