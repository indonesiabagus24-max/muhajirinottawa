<?php
$pageTitle = 'Informasi TPQ';
$activeMenu = 'tpq';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $stmt = $pdo->prepare("SELECT foto FROM tpq_info WHERE id = 1");
    $stmt->execute();
    $oldFoto = $stmt->fetchColumn();

    $upload = upload_image('foto', 'tpq', $oldFoto);
    if (!$upload['success']) {
        flash('error', 'Upload foto gagal: ' . $upload['error']);
    } else {
        $sql = "UPDATE tpq_info SET nama_tpq=?, deskripsi=?, jadwal=?, syarat_pendaftaran=?, biaya=?, kontak_pendaftaran=?, foto=? WHERE id=1";
        $pdo->prepare($sql)->execute([
            trim($_POST['nama_tpq'] ?? ''),
            trim($_POST['deskripsi'] ?? ''),
            trim($_POST['jadwal'] ?? ''),
            trim($_POST['syarat_pendaftaran'] ?? ''),
            trim($_POST['biaya'] ?? ''),
            trim($_POST['kontak_pendaftaran'] ?? ''),
            $upload['filename'],
        ]);
        log_activity($pdo, $admin['id'], 'Memperbarui informasi TPQ');
        flash('success', 'Informasi TPQ berhasil diperbarui.');
    }
    redirect(BASE_URL . '/admin/tpq.php');
}

$tpq = $pdo->query("SELECT * FROM tpq_info WHERE id = 1")->fetch();
?>

<div class="card-admin p-4">
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama TPQ</label>
                <input type="text" name="nama_tpq" class="form-control" value="<?= e($tpq['nama_tpq']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Foto TPQ</label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($tpq['foto']): ?><img src="<?= image_url('tpq',$tpq['foto']) ?>" class="thumb-preview mt-2"><?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= e($tpq['deskripsi']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jadwal Belajar</label>
                <textarea name="jadwal" class="form-control" rows="3"><?= e($tpq['jadwal']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Syarat Pendaftaran</label>
                <textarea name="syarat_pendaftaran" class="form-control" rows="3"><?= e($tpq['syarat_pendaftaran']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Biaya</label>
                <textarea name="biaya" class="form-control" rows="2"><?= e($tpq['biaya']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Pendaftaran</label>
                <input type="text" name="kontak_pendaftaran" class="form-control" value="<?= e($tpq['kontak_pendaftaran']) ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-success px-4 mt-4"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
