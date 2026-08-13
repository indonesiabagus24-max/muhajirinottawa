<?php
$pageTitle = 'Remarin';
$activeMenu = 'remarin';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $stmt = $pdo->prepare("SELECT foto FROM remarin_info WHERE id = 1");
    $stmt->execute();
    $oldFoto = $stmt->fetchColumn();

    $upload = upload_image('foto', 'profil', $oldFoto);
    if (!$upload['success']) {
        flash('error', 'Upload foto gagal: ' . $upload['error']);
    } else {
        $sql = "UPDATE remarin_info SET deskripsi=?, struktur=?, kegiatan=?, kontak=?, foto=? WHERE id=1";
        $pdo->prepare($sql)->execute([
            trim($_POST['deskripsi'] ?? ''),
            trim($_POST['struktur'] ?? ''),
            trim($_POST['kegiatan'] ?? ''),
            trim($_POST['kontak'] ?? ''),
            $upload['filename'],
        ]);
        log_activity($pdo, $admin['id'], 'Memperbarui informasi Remarin');
        flash('success', 'Informasi Remarin berhasil diperbarui.');
    }
    redirect(BASE_URL . '/admin/remarin.php');
}

$remarin = $pdo->query("SELECT * FROM remarin_info WHERE id = 1")->fetch();
?>

<div class="card-admin p-4">
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Foto Kegiatan Remarin</label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($remarin['foto']): ?><img src="<?= image_url('profil',$remarin['foto']) ?>" class="thumb-preview mt-2"><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak REMARIN</label>
                <input type="text" name="kontak" class="form-control" value="<?= e($remarin['kontak']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= e($remarin['deskripsi']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Struktur Kepengurusan</label>
                <textarea name="struktur" class="form-control" rows="4"><?= e($remarin['struktur']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kegiatan</label>
                <textarea name="kegiatan" class="form-control" rows="4"><?= e($remarin['kegiatan']) ?></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-success px-4 mt-4"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
