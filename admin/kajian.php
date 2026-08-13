<?php
$pageTitle = 'Kelola Jadwal Kajian';
$activeMenu = 'kajian';
require_once __DIR__ . '/includes/admin-header.php';

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM jadwal_kajian WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'simpan') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $kategori = $_POST['kategori'] ?? 'umum';
    $tipe = $_POST['tipe'] ?? 'rutin';
    $pemateri = trim($_POST['pemateri'] ?? '');
    $hari = trim($_POST['hari'] ?? '');
    $tanggal = $_POST['tanggal'] ?? null;
    $jamMulai = $_POST['jam_mulai'] ?: null;
    $jamSelesai = $_POST['jam_selesai'] ?: null;
    $tempat = trim($_POST['tempat'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($judul)) {
        flash('error', 'Judul kajian wajib diisi.');
        redirect(BASE_URL . '/admin/kajian.php');
    }
    if (!in_array($kategori, ['muslimin','muslimat','umum'])) $kategori = 'umum';
    if (!in_array($tipe, ['rutin','insidental'])) $tipe = 'rutin';
    if ($tipe === 'insidental' && empty($tanggal)) $tanggal = null;
    if ($tipe === 'rutin') $tanggal = null;

    $oldPoster = null;
    if ($id) {
        $stmt = $pdo->prepare("SELECT poster FROM jadwal_kajian WHERE id = ?");
        $stmt->execute([$id]);
        $oldPoster = $stmt->fetchColumn();
    }
    $upload = upload_image('poster', 'kajian', $oldPoster);
    if (!$upload['success']) {
        flash('error', 'Upload poster gagal: ' . $upload['error']);
        redirect(BASE_URL . '/admin/kajian.php');
    }

    if ($id) {
        $sql = "UPDATE jadwal_kajian SET judul=?, kategori=?, tipe=?, pemateri=?, hari=?, tanggal=?, jam_mulai=?, jam_selesai=?, tempat=?, deskripsi=?, poster=? WHERE id=?";
        $pdo->prepare($sql)->execute([$judul,$kategori,$tipe,$pemateri,$hari,$tanggal,$jamMulai,$jamSelesai,$tempat,$deskripsi,$upload['filename'],$id]);
        log_activity($pdo, $admin['id'], 'Memperbarui jadwal kajian: ' . $judul);
        flash('success', 'Jadwal kajian berhasil diperbarui.');
    } else {
        $sql = "INSERT INTO jadwal_kajian (judul,kategori,tipe,pemateri,hari,tanggal,jam_mulai,jam_selesai,tempat,deskripsi,poster) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $pdo->prepare($sql)->execute([$judul,$kategori,$tipe,$pemateri,$hari,$tanggal,$jamMulai,$jamSelesai,$tempat,$deskripsi,$upload['filename']]);
        log_activity($pdo, $admin['id'], 'Menambah jadwal kajian: ' . $judul);
        flash('success', 'Jadwal kajian berhasil ditambahkan.');
    }
    redirect(BASE_URL . '/admin/kajian.php');
}

if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE jadwal_kajian SET status = IF(status='aktif','nonaktif','aktif') WHERE id = ?")->execute([(int)$_GET['toggle']]);
    redirect(BASE_URL . '/admin/kajian.php');
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("SELECT poster FROM jadwal_kajian WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        delete_image('kajian', $row['poster']);
        $pdo->prepare("DELETE FROM jadwal_kajian WHERE id = ?")->execute([$id]);
        log_activity($pdo, $admin['id'], 'Menghapus jadwal kajian ID ' . $id);
        flash('success', 'Jadwal kajian berhasil dihapus.');
    }
    redirect(BASE_URL . '/admin/kajian.php');
}

$list = $pdo->query("SELECT * FROM jadwal_kajian ORDER BY id DESC")->fetchAll();
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-<?= $editData ? 'pencil' : 'plus-circle' ?>"></i> <?= $editData ? 'Edit' : 'Tambah' ?> Jadwal Kajian</h6>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="simpan">
                <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul Kajian</label>
                    <input type="text" name="judul" class="form-control" required value="<?= e($editData['judul'] ?? '') ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <?php foreach (['muslimin'=>'Muslimin','muslimat'=>'Muslimat','umum'=>'Umum'] as $val=>$label): ?>
                            <option value="<?= $val ?>" <?= ($editData['kategori'] ?? '')==$val?'selected':'' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tipe</label>
                        <select name="tipe" id="tipe-select" class="form-select">
                            <option value="rutin" <?= ($editData['tipe'] ?? '')=='rutin'?'selected':'' ?>>Rutin</option>
                            <option value="insidental" <?= ($editData['tipe'] ?? '')=='insidental'?'selected':'' ?>>Insidental/Khusus</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pemateri / Ustadz</label>
                    <input type="text" name="pemateri" class="form-control" value="<?= e($editData['pemateri'] ?? '') ?>">
                </div>
                <div class="mb-3" id="field-hari">
                    <label class="form-label small fw-semibold">Hari (untuk kajian rutin)</label>
                    <input type="text" name="hari" class="form-control" placeholder="misal: Setiap Ahad Pagi" value="<?= e($editData['hari'] ?? '') ?>">
                </div>
                <div class="mb-3" id="field-tanggal">
                    <label class="form-label small fw-semibold">Tanggal (untuk kajian insidental)</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= e($editData['tanggal'] ?? '') ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?= e($editData['jam_mulai'] ?? '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="<?= e($editData['jam_selesai'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tempat</label>
                    <input type="text" name="tempat" class="form-control" value="<?= e($editData['tempat'] ?? 'Masjid Muhajirin Ottawa') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= e($editData['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Poster (opsional)</label>
                    <input type="file" name="poster" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($editData['poster'])): ?><img src="<?= image_url('kajian',$editData['poster']) ?>" class="thumb-preview mt-2"><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="<?= BASE_URL ?>/admin/kajian.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a><?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-list-ul"></i> Daftar Jadwal Kajian (<?= count($list) ?>)</h6>
            <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Tipe</th><th>Jadwal</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($list)): ?><tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
                <?php foreach ($list as $k): ?>
                <tr>
                    <td><?= e($k['judul']) ?><br><span class="small text-muted"><?= e($k['pemateri']) ?></span></td>
                    <td><span class="badge bg-secondary"><?= ucfirst($k['kategori']) ?></span></td>
                    <td><?= $k['tipe']=='rutin'?'Rutin':'Insidental' ?></td>
                    <td class="small"><?= $k['tipe']=='rutin' ? e($k['hari']) : formatTanggalIndo($k['tanggal']) ?><br><?= formatJam($k['jam_mulai']) ?></td>
                    <td>
                        <a href="?toggle=<?= $k['id'] ?>" class="badge <?= $k['status']=='aktif'?'bg-success':'bg-secondary' ?> text-decoration-none"><?= $k['status']=='aktif'?'Aktif':'Nonaktif' ?></a>
                    </td>
                    <td class="text-end">
                        <a href="?edit=<?= $k['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="?hapus=<?= $k['id'] ?>" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus jadwal kajian ini?"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const tipe = document.getElementById('tipe-select').value;
    document.getElementById('field-hari').style.display = tipe === 'rutin' ? 'block' : 'none';
    document.getElementById('field-tanggal').style.display = tipe === 'insidental' ? 'block' : 'none';
}
document.getElementById('tipe-select').addEventListener('change', toggleFields);
toggleFields();
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
