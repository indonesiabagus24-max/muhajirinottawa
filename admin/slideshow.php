<?php
$pageTitle = 'Kelola Slideshow';
$activeMenu = 'slideshow';
require_once __DIR__ . '/includes/admin-header.php';

// Tambah slide baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'tambah') {
    csrf_verify();
    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $urutan = (int)($_POST['urutan'] ?? 0);

    $upload = upload_image('gambar', 'slideshow');
    if (empty($_FILES['gambar']['name'])) {
        flash('error', 'Gambar wajib diunggah.');
    } elseif (!$upload['success']) {
        flash('error', 'Upload gagal: ' . $upload['error']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO slideshow (judul, keterangan, gambar, urutan) VALUES (?,?,?,?)");
        $stmt->execute([$judul, $keterangan, $upload['filename'], $urutan]);
        log_activity($pdo, $admin['id'], 'Menambah foto slideshow: ' . $judul);
        flash('success', 'Foto slideshow berhasil ditambahkan.');
    }
    redirect(BASE_URL . '/admin/slideshow.php');
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE slideshow SET status = IF(status='aktif','nonaktif','aktif') WHERE id = ?")->execute([$id]);
    redirect(BASE_URL . '/admin/slideshow.php');
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar FROM slideshow WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        delete_image('slideshow', $row['gambar']);
        $pdo->prepare("DELETE FROM slideshow WHERE id = ?")->execute([$id]);
        log_activity($pdo, $admin['id'], 'Menghapus foto slideshow ID ' . $id);
        flash('success', 'Foto slideshow berhasil dihapus.');
    }
    redirect(BASE_URL . '/admin/slideshow.php');
}

// Update urutan cepat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'urutan') {
    csrf_verify();
    foreach ($_POST['urutan'] as $id => $val) {
        $stmt = $pdo->prepare("UPDATE slideshow SET urutan = ? WHERE id = ?");
        $stmt->execute([(int)$val, (int)$id]);
    }
    flash('success', 'Urutan slideshow berhasil diperbarui.');
    redirect(BASE_URL . '/admin/slideshow.php');
}

$slides = $pdo->query("SELECT * FROM slideshow ORDER BY urutan ASC, id DESC")->fetchAll();
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-plus-circle"></i> Tambah Foto Slideshow</h6>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="tambah">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul (opsional)</label>
                    <input type="text" name="judul" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Gambar <span class="text-danger">*</span></label>
                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                    <div class="form-text">Disarankan rasio landscape (16:9), maks 3MB.</div>
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-upload"></i> Unggah</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-images"></i> Daftar Slideshow (<?= count($slides) ?>)</h6>
            <?php if (empty($slides)): ?>
                <p class="text-muted small">Belum ada foto slideshow.</p>
            <?php else: ?>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="urutan">
                <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Gambar</th><th>Judul</th><th width="90">Urutan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($slides as $s): ?>
                    <tr>
                        <td><img src="<?= image_url('slideshow',$s['gambar']) ?>" class="thumb-preview"></td>
                        <td><?= e($s['judul'] ?: '-') ?><br><span class="small text-muted"><?= e($s['keterangan']) ?></span></td>
                        <td><input type="number" name="urutan[<?= $s['id'] ?>]" value="<?= $s['urutan'] ?>" class="form-control form-control-sm"></td>
                        <td>
                            <a href="?toggle=<?= $s['id'] ?>" class="badge <?= $s['status']=='aktif'?'bg-success':'bg-secondary' ?> text-decoration-none">
                                <?= $s['status']=='aktif' ? 'Aktif' : 'Nonaktif' ?>
                            </a>
                        </td>
                        <td class="text-end">
                            <a href="?hapus=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus foto ini?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <button type="submit" class="btn btn-outline-success btn-sm"><i class="bi bi-arrow-repeat"></i> Simpan Urutan</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
