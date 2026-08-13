<?php
$pageTitle = 'Moderasi Buku Tamu';
$activeMenu = 'tamu';
require_once __DIR__ . '/includes/admin-header.php';

// Toggle tampil/sembunyi
if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE buku_tamu SET status = IF(status='tampil','sembunyi','tampil') WHERE id = ?")->execute([(int)$_GET['toggle']]);
    log_activity($pdo, $admin['id'], 'Mengubah status tampil buku tamu ID ' . (int)$_GET['toggle']);
    redirect(BASE_URL . '/admin/buku-tamu.php' . (isset($_GET['page']) ? '?page=' . (int)$_GET['page'] : ''));
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $pdo->prepare("DELETE FROM buku_tamu WHERE id = ?")->execute([$id]);
    log_activity($pdo, $admin['id'], 'Menghapus pesan buku tamu ID ' . $id);
    flash('success', 'Pesan buku tamu berhasil dihapus.');
    redirect(BASE_URL . '/admin/buku-tamu.php');
}

// Hapus massal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'hapus_massal') {
    csrf_verify();
    $ids = array_map('intval', $_POST['ids'] ?? []);
    if (!empty($ids)) {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("DELETE FROM buku_tamu WHERE id IN ($in)")->execute($ids);
        log_activity($pdo, $admin['id'], 'Menghapus massal ' . count($ids) . ' pesan buku tamu');
        flash('success', count($ids) . ' pesan berhasil dihapus.');
    }
    redirect(BASE_URL . '/admin/buku-tamu.php');
}

$filter = $_GET['filter'] ?? 'semua';
$where = '';
if ($filter === 'tampil') $where = "WHERE status='tampil'";
if ($filter === 'sembunyi') $where = "WHERE status='sembunyi'";

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$total = $pdo->query("SELECT COUNT(*) FROM buku_tamu $where")->fetchColumn();
$totalPages = (int)ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT * FROM buku_tamu $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$list = $stmt->fetchAll();

$countTampil = $pdo->query("SELECT COUNT(*) FROM buku_tamu WHERE status='tampil'")->fetchColumn();
$countSembunyi = $pdo->query("SELECT COUNT(*) FROM buku_tamu WHERE status='sembunyi'")->fetchColumn();
?>

<div class="card-admin p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h6 class="mb-0"><i class="bi bi-chat-square-text"></i> Daftar Pesan Buku Tamu (<?= number_format($total) ?>)</h6>
        <div class="btn-group btn-group-sm">
            <a href="?filter=semua" class="btn btn-outline-secondary <?= $filter=='semua'?'active':'' ?>">Semua (<?= $countTampil + $countSembunyi ?>)</a>
            <a href="?filter=tampil" class="btn btn-outline-success <?= $filter=='tampil'?'active':'' ?>">Tampil (<?= $countTampil ?>)</a>
            <a href="?filter=sembunyi" class="btn btn-outline-secondary <?= $filter=='sembunyi'?'active':'' ?>">Disembunyikan (<?= $countSembunyi ?>)</a>
        </div>
    </div>

    <form method="POST" id="form-massal">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="hapus_massal">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="30"><input type="checkbox" id="checkAll"></th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($list)): ?><tr><td colspan="7" class="text-center text-muted">Belum ada pesan.</td></tr><?php endif; ?>
            <?php foreach ($list as $m): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= $m['id'] ?>" class="row-check"></td>
                <td><strong><?= e($m['nama']) ?></strong></td>
                <td class="small">
                    <?php if ($m['email']): ?><div><i class="bi bi-envelope"></i> <?= e($m['email']) ?></div><?php endif; ?>
                    <?php if ($m['no_hp']): ?><div><i class="bi bi-telephone"></i> <?= e($m['no_hp']) ?></div><?php endif; ?>
                </td>
                <td class="small" style="max-width:280px"><?= nl2br(e(mb_strimwidth($m['pesan'], 0, 150, '...'))) ?></td>
                <td class="small"><?= formatTanggalIndo($m['created_at'], true) ?></td>
                <td>
                    <a href="?toggle=<?= $m['id'] ?>&page=<?= $page ?>" class="badge <?= $m['status']=='tampil'?'bg-success':'bg-secondary' ?> text-decoration-none">
                        <?= $m['status']=='tampil' ? 'Tampil' : 'Sembunyi' ?>
                    </a>
                </td>
                <td class="text-end">
                    <a href="?hapus=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus pesan dari <?= e($m['nama']) ?>?"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php if (!empty($list)): ?>
        <button type="submit" class="btn btn-sm btn-outline-danger btn-confirm-delete" data-confirm="Hapus semua pesan yang dicentang?"><i class="bi bi-trash"></i> Hapus yang Dicentang</button>
        <?php endif; ?>
    </form>

    <?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination pagination-sm justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i==$page?'active':'' ?>"><a class="page-link" href="?filter=<?= $filter ?>&page=<?= $i ?>"><?= $i ?></a></li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<script>
document.getElementById('checkAll').addEventListener('change', function() {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
});
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
