<?php
/**
 * INSTALLER — Jalankan sekali via browser: https://domainanda.com/install.php
 * Setelah instalasi selesai, file ini WAJIB dihapus dari server (atau otomatis
 * dinonaktifkan setelah sukses, lihat file install.lock).
 */
define('INSTALLER_MODE', true);
error_reporting(E_ALL);
ini_set('display_errors', '1');

$lockFile = __DIR__ . '/install.lock';
$configFile = __DIR__ . '/config/database.php';
$step = $_GET['step'] ?? '1';
$errors = [];
$success = false;

if (file_exists($lockFile)) {
    die('<div style="font-family:sans-serif;max-width:600px;margin:60px auto;padding:24px;background:#fee2e2;border-radius:8px;color:#991b1b">
        <h2>Instalasi sudah pernah dijalankan</h2>
        <p>File <code>install.lock</code> ditemukan. Jika Anda ingin menjalankan ulang instalasi, hapus file <code>install.lock</code> terlebih dahulu secara manual di server (berisiko menimpa data).</p>
        </div>');
}

function testConnection($host, $user, $pass, $name = null) {
    try {
        $dsn = "mysql:host=$host;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        if ($name) {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$name`");
        }
        return $pdo;
    } catch (Exception $e) {
        throw $e;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === '2') {
    $dbHost = trim($_POST['db_host']);
    $dbName = trim($_POST['db_name']);
    $dbUser = trim($_POST['db_user']);
    $dbPass = $_POST['db_pass'];
    $adminUser = trim($_POST['admin_user']);
    $adminNama = trim($_POST['admin_nama']);
    $adminEmail = trim($_POST['admin_email']);
    $adminPass = $_POST['admin_pass'];
    $adminPassConfirm = $_POST['admin_pass_confirm'];

    if (empty($dbHost) || empty($dbName) || empty($dbUser)) $errors[] = 'Data koneksi database wajib diisi.';
    if (empty($adminUser) || empty($adminNama) || empty($adminPass)) $errors[] = 'Data akun Super Admin wajib diisi.';
    if ($adminPass !== $adminPassConfirm) $errors[] = 'Konfirmasi password Super Admin tidak cocok.';
    if (strlen($adminPass) < 6) $errors[] = 'Password Super Admin minimal 6 karakter.';

    if (empty($errors)) {
        try {
            $pdo = testConnection($dbHost, $dbUser, $dbPass, $dbName);

            // Jalankan schema SQL
            $sql = file_get_contents(__DIR__ . '/sql/database.sql');
            // Hilangkan baris CREATE DATABASE / USE karena sudah dibuat manual di atas
            $sql = preg_replace('/CREATE DATABASE.*?;/is', '', $sql);
            $sql = preg_replace('/USE\s+\S+;/i', '', $sql);
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($statements as $stmt) {
                if ($stmt === '' || strpos($stmt, '--') === 0) continue;
                $pdo->exec($stmt);
            }

            // Buat akun super admin
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, nama_lengkap, email, role) VALUES (?,?,?,?,'super_admin')");
            $stmt->execute([$adminUser, $hash, $adminNama, $adminEmail]);

            // Tulis config/database.php
            $configContent = "<?php\n/**\n * Konfigurasi Koneksi Database (dibuat otomatis oleh installer)\n */\n";
            $configContent .= "define('DB_HOST', '" . addslashes($dbHost) . "');\n";
            $configContent .= "define('DB_NAME', '" . addslashes($dbName) . "');\n";
            $configContent .= "define('DB_USER', '" . addslashes($dbUser) . "');\n";
            $configContent .= "define('DB_PASS', '" . addslashes($dbPass) . "');\n";
            $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
            $configContent .= <<<'PHP'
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
        die('Koneksi database gagal. (' . $e->getMessage() . ')');
    }
}
PHP;
            file_put_contents($configFile, $configContent);

            // Kunci installer
            file_put_contents($lockFile, "Instalasi selesai pada " . date('Y-m-d H:i:s'));

            $success = true;
        } catch (Exception $e) {
            $errors[] = 'Gagal instalasi: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Instalasi - Website Masjid Muhajirin Ottawa</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:'Segoe UI',Arial,sans-serif;background:#0f5132;background:linear-gradient(135deg,#0d4a2b,#146c43);min-height:100vh;margin:0;padding:40px 16px;display:flex;justify-content:center;align-items:flex-start}
.card{background:#fff;max-width:640px;width:100%;border-radius:14px;padding:36px 32px;box-shadow:0 10px 40px rgba(0,0,0,.25)}
h1{color:#146c43;font-size:22px;margin-top:0}
h2{font-size:16px;color:#333;border-bottom:2px solid #eee;padding-bottom:8px;margin-top:28px}
label{display:block;font-size:13px;font-weight:600;color:#444;margin:14px 0 4px}
input{width:100%;padding:10px 12px;border:1px solid #ccc;border-radius:8px;font-size:14px;box-sizing:border-box}
input:focus{outline:none;border-color:#146c43}
button{margin-top:24px;width:100%;background:#146c43;color:#fff;border:none;padding:13px;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer}
button:hover{background:#0d4a2b}
.err{background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px}
.ok{background:#d1fae5;color:#065f46;padding:16px;border-radius:8px;font-size:14px}
.note{font-size:12px;color:#777;margin-top:6px}
a.btn{display:inline-block;margin-top:16px;background:#146c43;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;font-size:14px}
</style>
</head>
<body>
<div class="card">
<h1>🕌 Instalasi Website Masjid Muhajirin Ottawa</h1>

<?php if ($success): ?>
    <div class="ok">
        <strong>Instalasi berhasil!</strong><br><br>
        Database dan akun Super Admin sudah dibuat.<br>
        Silakan login melalui panel admin.<br><br>
        <strong style="color:#b91c1c">PENTING:</strong> Hapus file <code>install.php</code> dari server sekarang untuk keamanan.
    </div>
    <a class="btn" href="admin/login.php">Masuk ke Panel Admin →</a>
<?php else: ?>

    <?php foreach ($errors as $err): ?>
        <div class="err"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="install.php?step=2">
        <h2>1. Koneksi Database MySQL</h2>
        <label>Host Database</label>
        <input type="text" name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>" required>

        <label>Nama Database</label>
        <input type="text" name="db_name" value="<?= htmlspecialchars($_POST['db_name'] ?? 'masjid_muhajirin') ?>" required>
        <div class="note">Jika belum ada, akan dibuat otomatis (butuh privilege CREATE DATABASE).</div>

        <label>Username Database</label>
        <input type="text" name="db_user" value="<?= htmlspecialchars($_POST['db_user'] ?? 'root') ?>" required>

        <label>Password Database</label>
        <input type="password" name="db_pass" value="">

        <h2>2. Akun Super Admin</h2>
        <label>Username Login</label>
        <input type="text" name="admin_user" value="<?= htmlspecialchars($_POST['admin_user'] ?? '') ?>" required>

        <label>Nama Lengkap</label>
        <input type="text" name="admin_nama" value="<?= htmlspecialchars($_POST['admin_nama'] ?? '') ?>" required>

        <label>Email</label>
        <input type="email" name="admin_email" value="<?= htmlspecialchars($_POST['admin_email'] ?? '') ?>">

        <label>Password</label>
        <input type="password" name="admin_pass" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="admin_pass_confirm" required>

        <button type="submit">Mulai Instalasi</button>
    </form>
<?php endif; ?>
</div>
</body>
</html>
