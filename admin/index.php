<?php
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
require_once __DIR__ . '/includes/admin-header.php';

$totalKajian = $pdo->query("SELECT COUNT(*) FROM jadwal_kajian WHERE status='aktif'")->fetchColumn();
$totalSlide = $pdo->query("SELECT COUNT(*) FROM slideshow WHERE status='aktif'")->fetchColumn();
$totalTamu = $pdo->query("SELECT COUNT(*) FROM buku_tamu")->fetchColumn();
$totalTamuBaru = $pdo->query("SELECT COUNT(*) FROM buku_tamu WHERE created_at >= NOW() - INTERVAL 7 DAY")->fetchColumn();
$totalDonasi = $pdo->query("SELECT COUNT(*) FROM donasi_channel WHERE status='aktif'")->fetchColumn();
$totalAdmin = $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
$visitorToday = get_today_visitor($pdo);
$visitorTotal = get_total_visitor($pdo);

$visitor7 = $pdo->query("SELECT tanggal, jumlah FROM visitor_stats WHERE tanggal >= CURDATE() - INTERVAL 6 DAY ORDER BY tanggal ASC")->fetchAll();
$pesanTerbaru = $pdo->query("SELECT * FROM buku_tamu ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#146c43,#1d8f5e)">
            <div class="num"><?= number_format($visitorToday) ?></div>
            <div class="label"><i class="bi bi-eye"></i> Pengunjung Hari Ini</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#0d4a2b,#146c43)">
            <div class="num"><?= number_format($visitorTotal) ?></div>
            <div class="label"><i class="bi bi-people"></i> Total Pengunjung</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#c9a227,#e0b93d)">
            <div class="num"><?= number_format($totalKajian) ?></div>
            <div class="label"><i class="bi bi-book"></i> Jadwal Kajian Aktif</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#b1298e,#d94fb0)">
            <div class="num"><?= number_format($totalTamu) ?></div>
            <div class="label"><i class="bi bi-chat-square-text"></i> Total Buku Tamu</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card-admin p-3 text-center">
            <div class="fs-4 fw-bold text-dark"><?= $totalSlide ?></div>
            <div class="small text-muted">Foto Slideshow</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-admin p-3 text-center">
            <div class="fs-4 fw-bold text-dark"><?= $totalDonasi ?></div>
            <div class="small text-muted">Channel Donasi</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-admin p-3 text-center">
            <div class="fs-4 fw-bold text-dark"><?= $totalTamuBaru ?></div>
            <div class="small text-muted">Pesan 7 Hari Terakhir</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-admin p-3 text-center">
            <div class="fs-4 fw-bold text-dark"><?= $totalAdmin ?></div>
            <div class="small text-muted">Akun Admin</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-admin p-4">
            <h6 class="mb-3"><i class="bi bi-graph-up"></i> Pengunjung 7 Hari Terakhir</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Tanggal</th><th class="text-end">Jumlah Kunjungan</th></tr></thead>
                <tbody>
                <?php if (empty($visitor7)): ?>
                    <tr><td colspan="2" class="text-muted text-center">Belum ada data.</td></tr>
                <?php endif; ?>
                <?php foreach ($visitor7 as $v): ?>
                    <tr><td><?= formatTanggalIndo($v['tanggal']) ?></td><td class="text-end"><?= number_format($v['jumlah']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-admin p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-chat-square-text"></i> Pesan Buku Tamu Terbaru</h6>
                <a href="<?= BASE_URL ?>/admin/buku-tamu.php" class="small">Lihat semua</a>
            </div>
            <?php if (empty($pesanTerbaru)): ?>
                <p class="text-muted small mb-0">Belum ada pesan.</p>
            <?php endif; ?>
            <?php foreach ($pesanTerbaru as $p): ?>
            <div class="border-bottom pb-2 mb-2">
                <div class="d-flex justify-content-between">
                    <strong class="small"><?= e($p['nama']) ?></strong>
                    <span class="badge <?= $p['status']=='tampil'?'bg-success':'bg-secondary' ?>"><?= $p['status']=='tampil'?'Tampil':'Sembunyi' ?></span>
                </div>
                <p class="small text-muted mb-0"><?= e(mb_strimwidth($p['pesan'],0,80,'...')) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
