<?php
require_once __DIR__ . '/../config/config.php';

if (is_logged_in()) {
    redirect(BASE_URL . '/admin/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // Rate limiting sederhana berbasis sesi: max 5 percobaan / 5 menit
    $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? [];
    $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], fn($t) => $t > time() - 300);

    if (count($_SESSION['login_attempts']) >= 5) {
        $errors[] = 'Terlalu banyak percobaan login. Silakan coba lagi dalam beberapa menit.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $errors[] = 'Username dan password wajib diisi.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['login_attempts'][] = time();
                $errors[] = 'Username atau password salah.';
            } elseif ($user['status'] !== 'aktif') {
                $errors[] = 'Akun Anda dinonaktifkan. Hubungi Super Admin.';
            } else {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_nama'] = $user['nama_lengkap'];
                $_SESSION['admin_role'] = $user['role'];
                unset($_SESSION['login_attempts']);

                $upd = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                $upd->execute([$user['id']]);
                log_activity($pdo, $user['id'], 'Login ke panel admin');

                redirect(BASE_URL . '/admin/index.php');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - <?= e(SITE_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill" style="font-size:2.5rem;color:var(--a-hijau-tua)"></i>
            <h4 class="mt-2 mb-0">Panel Admin</h4>
            <p class="text-muted small"><?= e(SITE_NAME) ?></p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger small">
                <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/admin/login.php">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn w-100 text-white" style="background:var(--a-hijau-tua)">Masuk</button>
        </form>
        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/index.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke website</a>
        </div>
    </div>
</div>
</body>
</html>
