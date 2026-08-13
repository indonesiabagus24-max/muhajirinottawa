<?php
$pageTitle = 'Channel Donasi';
$activeMenu = 'donasi';
require_once __DIR__ . '/includes/admin-header.php';

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM donasi_channel WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'simpan') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $jenis = $_POST['jenis'] ?? 'bank';
    if (!in_array($jenis, ['bank','ewallet','qris'])) $jenis = 'bank';
    $nama = trim($_POST['nama_penyedia'] ?? '');
    $noRek = trim($_POST['nomor_rekening'] ?? '');
    $atasNama = trim($_POST['atas_nama'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $urutan = (int)($_POST['urutan'] ?? 0);

    if (empty($nama)) {
        flash('error', 'Nama bank/penyedia wajib diisi.');
        redirect(BASE_URL . '/admin/donasi.php');
    }

    $oldQris = null;
    if ($id) {
        $stmt = $pdo->prepare("SELECT gambar_qris FROM donasi_channel WHERE id = ?");
        $stmt->execute([$id]);
        $oldQris = $stmt->fetchColumn();
    }
    $upload = upload_image('gambar_qris', 'donasi', $oldQris);
    if (!$upload['success']) {
        flash('error', 'Upload gambar QRIS gagal: ' . $upload['error']);
        redirect(BASE_URL . '/admin/donasi.php');
    }

    if ($id) {
        $sql = "UPDATE donasi_channel SET jenis=?, nama_penyedia=?, nomor_rekening=?, atas_nama=?, gambar_qris=?, keterangan=?, urutan=? WHERE id=?";
        $pdo->prepare($sql)->execute([$jenis,$nama,$noRek,$atasNama,$upload['filename'],$keterangan,$urutan,$id]);
        log_activity($pdo, $admin['id'], 'Memperbarui channel donasi: ' . $nama);
        flash('success', 'Channel donasi berhasil diperbarui.');
    } else {
        $sql = "INSERT INTO donasi_channel (jenis, nama_penyedia, nomor_rekening, atas_nama, gambar_qris, keterangan, urutan) VALUES (?,?,?,?,?,?,?)";
        $pdo->prepare($sql)->execute([$jenis,$nama,$noRek,$atasNama,$upload['filename'],$keterangan,$urutan]);
        log_activity($pdo, $admin['id'], 'Menambah channel donasi: ' . $nama);
        flash('success', 'Channel donasi berhasil ditambahkan.');
    }
    redirect(BASE_URL . '/admin/donasi.php');
}

if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE donasi_channel SET status = IF(status='aktif','nonaktif','aktif') WHERE id = ?")->execute([(int)$_GET['toggle']]);
    redirect(BASE_URL . '/admin/donasi.php');
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar_qris FROM donasi_channel WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        delete_image('donasi', $row['gambar_qris']);
        $pdo->prepare("DELETE FROM donasi_channel WHERE id = ?")->execute([$id]);
        log_activity($pdo, $admin['id'], 'Menghapus channel donasi ID ' . $id);
        flash('success', 'Channel donasi berhasil dihapus.');
    }
    redirect(BASE_URL . '/admin/donasi.php');
}

$list = $pdo->query("SELECT * FROM donasi_channel ORDER BY jenis, urutan ASC")->fetchAll();
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-<?= $editData ? 'pencil' : 'plus-circle' ?>"></i> <?= $editData ? 'Edit' : 'Tambah' ?> Channel Donasi</h6>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="simpan">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Jenis</label>
                    <select name="jenis" class="form-select">
                        <option value="bank" <?= ($editData['jenis'] ?? '')=='bank'?'selected':'' ?>>Rekening Bank</option>
                        <option value="ewallet" <?= ($editData['jenis'] ?? '')=='ewallet'?'selected':'' ?>>E-Wallet</option>
                        <option value="qris" <?= ($editData['jenis'] ?? '')=='qris'?'selected':'' ?>>QRIS</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Bank / Penyedia</label>
                    <input type="text" name="nama_penyedia" class="form-control" required value="<?= e($editData['nama_penyedia'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Rekening / No. HP</label>
                    <input type="text" name="nomor_rekening" class="form-control" value="<?= e($editData['nomor_rekening'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Atas Nama</label>
                    <input type="text" name="atas_nama" class="form-control" value="<?= e($editData['atas_nama'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Gambar QRIS (jika jenis QRIS)</label>
                    <input type="file" name="gambar_qris" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($editData['gambar_qris'])): ?><img src="<?= image_url('donasi',$editData['gambar_qris']) ?>" class="thumb-preview mt-2"><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="<?= e($editData['keterangan'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="<?= e($editData['urutan'] ?? 0) ?>">
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="<?= BASE_URL ?>/admin/donasi.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a><?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-list-ul"></i> Daftar Channel Donasi (<?= count($list) ?>)</h6>
            <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Jenis</th><th>Penyedia</th><th>Nomor</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($list)): ?><tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
                <?php foreach ($list as $d): ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= ucfirst($d['jenis']) ?></span></td>
                    <td><?= e($d['nama_penyedia']) ?><br><span class="small text-muted">a.n <?= e($d['atas_nama']) ?></span></td>
                    <td><?= e($d['nomor_rekening']) ?></td>
                    <td><a href="?toggle=<?= $d['id'] ?>" class="badge <?= $d['status']=='aktif'?'bg-success':'bg-secondary' ?> text-decoration-none"><?= $d['status']=='aktif'?'Aktif':'Nonaktif' ?></a></td>
                    <td class="text-end">
                        <a href="?edit=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="?hapus=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus channel donasi ini?"><i class="bi bi-trash"></i></a>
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
