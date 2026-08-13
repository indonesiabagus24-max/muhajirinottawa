<?php
$pageTitle = 'Ganti Password';
$activeMenu = 'password';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $passwordKonfirmasi = $_POST['password_konfirmasi'] ?? '';

    $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE id = ?");
    $stmt->execute([$admin['id']]);
    $hashSaatIni = $stmt->fetchColumn();

    if (!password_verify($passwordLama, $hashSaatIni)) {
        flash('error', 'Password lama yang Anda masukkan salah.');
    } elseif (strlen($passwordBaru) < 6) {
        flash('error', 'Password baru minimal 6 karakter.');
    } elseif ($passwordBaru !== $passwordKonfirmasi) {
        flash('error', 'Konfirmasi password baru tidak cocok.');
    } else {
        $hashBaru = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?")->execute([$hashBaru, $admin['id']]);
        log_activity($pdo, $admin['id'], 'Mengganti password akun sendiri');
        flash('success', 'Password berhasil diubah. Silakan gunakan password baru saat login berikutnya.');
    }
    redirect(BASE_URL . '/admin/ganti-password.php');
}
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-key"></i> Ganti Password Saya</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru</label>
                    <input type="password" name="password_baru" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_konfirmasi" class="form-control" required minlength="6">
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i> Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
