<?php
require_once __DIR__ . '/../config/config.php';
require_super_admin();
$pageTitle = 'Kelola Akun Admin';
$activeMenu = 'users';
$admin = current_admin();
$profil = get_profil($pdo);

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

// Simpan (tambah / edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'simpan') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = ($_POST['role'] ?? 'admin') === 'super_admin' ? 'super_admin' : 'admin';
    $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    $errors = [];
    if (empty($username) || !preg_match('/^[a-zA-Z0-9_.]{4,50}$/', $username)) {
        $errors[] = 'Username wajib diisi (4-50 karakter, huruf/angka/underscore/titik saja).';
    }
    if (empty($namaLengkap)) $errors[] = 'Nama lengkap wajib diisi.';
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

    // Cek username unik
    $chk = $pdo->prepare("SELECT id FROM admin_users WHERE username = ? AND id != ?");
    $chk->execute([$username, $id]);
    if ($chk->fetch()) $errors[] = 'Username sudah digunakan oleh akun lain.';

    if (!$id) {
        // akun baru wajib password
        if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
        if ($password !== $passwordConfirm) $errors[] = 'Konfirmasi password tidak cocok.';
    } elseif (!empty($password)) {
        if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
        if ($password !== $passwordConfirm) $errors[] = 'Konfirmasi password tidak cocok.';
    }

    // Cegah super admin menonaktifkan/menurunkan role dirinya sendiri jika dia satu-satunya super admin aktif
    if ($id === (int)$admin['id']) {
        $totalSuperAdminAktif = $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role='super_admin' AND status='aktif'")->fetchColumn();
        if ($totalSuperAdminAktif <= 1 && ($role !== 'super_admin' || $status !== 'aktif')) {
            $errors[] = 'Tidak dapat mengubah role/status akun Anda sendiri karena Anda satu-satunya Super Admin aktif.';
        }
    }

    if (empty($errors)) {
        if ($id) {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE admin_users SET username=?, nama_lengkap=?, email=?, role=?, status=?, password=? WHERE id=?";
                $pdo->prepare($sql)->execute([$username, $namaLengkap, $email ?: null, $role, $status, $hash, $id]);
            } else {
                $sql = "UPDATE admin_users SET username=?, nama_lengkap=?, email=?, role=?, status=? WHERE id=?";
                $pdo->prepare($sql)->execute([$username, $namaLengkap, $email ?: null, $role, $status, $id]);
            }
            log_activity($pdo, $admin['id'], 'Memperbarui akun admin: ' . $username);
            flash('success', 'Akun admin berhasil diperbarui.');
            // Jika mengedit akun sendiri, sinkronkan sesi
            if ($id === (int)$admin['id']) {
                $_SESSION['admin_username'] = $username;
                $_SESSION['admin_nama'] = $namaLengkap;
                $_SESSION['admin_role'] = $role;
            }
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO admin_users (username, password, nama_lengkap, email, role, status) VALUES (?,?,?,?,?,?)";
            $pdo->prepare($sql)->execute([$username, $hash, $namaLengkap, $email ?: null, $role, $status]);
            log_activity($pdo, $admin['id'], 'Menambah akun admin baru: ' . $username);
            flash('success', 'Akun admin baru berhasil ditambahkan.');
        }
        redirect(BASE_URL . '/admin/users.php');
    } else {
        foreach ($errors as $err) flash('error', $err);
        redirect(BASE_URL . '/admin/users.php' . ($id ? '?edit=' . $id : ''));
    }
}

// Hapus akun
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id === (int)$admin['id']) {
        flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
    } else {
        $stmt = $pdo->prepare("SELECT username, role, status FROM admin_users WHERE id = ?");
        $stmt->execute([$id]);
        $target = $stmt->fetch();
        $totalSuperAdminAktif = $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role='super_admin' AND status='aktif'")->fetchColumn();
        if ($target && $target['role'] === 'super_admin' && $target['status'] === 'aktif' && $totalSuperAdminAktif <= 1) {
            flash('error', 'Tidak dapat menghapus satu-satunya akun Super Admin aktif.');
        } elseif ($target) {
            $pdo->prepare("DELETE FROM admin_users WHERE id = ?")->execute([$id]);
            log_activity($pdo, $admin['id'], 'Menghapus akun admin: ' . $target['username']);
            flash('success', 'Akun admin berhasil dihapus.');
        }
    }
    redirect(BASE_URL . '/admin/users.php');
}

$list = $pdo->query("SELECT * FROM admin_users ORDER BY role='super_admin' DESC, id ASC")->fetchAll();
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-<?= $editData ? 'pencil' : 'person-plus' ?>"></i> <?= $editData ? 'Edit' : 'Tambah' ?> Akun Admin</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="simpan">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" required value="<?= e($editData['username'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required value="<?= e($editData['nama_lengkap'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($editData['email'] ?? '') ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Role</label>
                        <select name="role" class="form-select">
                            <option value="admin" <?= ($editData['role'] ?? 'admin')=='admin'?'selected':'' ?>>Admin</option>
                            <option value="super_admin" <?= ($editData['role'] ?? '')=='super_admin'?'selected':'' ?>>Super Admin</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= ($editData['status'] ?? 'aktif')=='aktif'?'selected':'' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($editData['status'] ?? '')=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password <?= $editData ? '(kosongkan jika tidak diubah)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= $editData ? '' : 'required' ?> minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" class="form-control" <?= $editData ? '' : 'required' ?> minlength="6">
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a><?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-people-fill"></i> Daftar Akun Admin (<?= count($list) ?>)</h6>
            <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Username</th><th>Nama</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($list as $u): ?>
                <tr>
                    <td><?= e($u['username']) ?><?php if ($u['id'] === (int)$admin['id']): ?> <span class="badge bg-info">Anda</span><?php endif; ?></td>
                    <td><?= e($u['nama_lengkap']) ?><br><span class="small text-muted"><?= e($u['email']) ?></span></td>
                    <td><span class="badge <?= $u['role']=='super_admin'?'bg-warning text-dark':'bg-secondary' ?>"><?= $u['role']=='super_admin'?'Super Admin':'Admin' ?></span></td>
                    <td><span class="badge <?= $u['status']=='aktif'?'bg-success':'bg-secondary' ?>"><?= $u['status']=='aktif'?'Aktif':'Nonaktif' ?></span></td>
                    <td class="small"><?= $u['last_login'] ? formatTanggalIndo($u['last_login'], true) : '-' ?></td>
                    <td class="text-end">
                        <a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <?php if ($u['id'] !== (int)$admin['id']): ?>
                        <a href="?hapus=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus akun <?= e($u['username']) ?>?"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
