<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Jadwal Kajian';
$activeMenu = 'kajian';
$profil = get_profil($pdo);

$filterKategori = $_GET['kategori'] ?? 'semua';
$filterTipe = $_GET['tipe'] ?? 'semua';

$sql = "SELECT * FROM jadwal_kajian WHERE status='aktif'";
$params = [];
if (in_array($filterKategori, ['muslimin','muslimat','umum'])) {
    $sql .= " AND kategori = ?";
    $params[] = $filterKategori;
}
if (in_array($filterTipe, ['rutin','insidental'])) {
    $sql .= " AND tipe = ?";
    $params[] = $filterTipe;
}
$sql .= " ORDER BY tipe='insidental' DESC, tanggal ASC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$kajianList = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Jadwal Kajian</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Jadwal Kajian</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <form method="GET" class="row g-2 justify-content-center mb-5">
            <div class="col-auto">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="semua" <?= $filterKategori=='semua'?'selected':'' ?>>Semua Kategori</option>
                    <option value="muslimin" <?= $filterKategori=='muslimin'?'selected':'' ?>>Muslimin</option>
                    <option value="muslimat" <?= $filterKategori=='muslimat'?'selected':'' ?>>Muslimat</option>
                    <option value="umum" <?= $filterKategori=='umum'?'selected':'' ?>>Umum</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="tipe" class="form-select" onchange="this.form.submit()">
                    <option value="semua" <?= $filterTipe=='semua'?'selected':'' ?>>Semua Tipe</option>
                    <option value="rutin" <?= $filterTipe=='rutin'?'selected':'' ?>>Rutin</option>
                    <option value="insidental" <?= $filterTipe=='insidental'?'selected':'' ?>>Insidental / Khusus</option>
                </select>
            </div>
        </form>

        <div class="row g-4">
            <?php if (empty($kajianList)): ?>
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Belum ada jadwal kajian untuk filter ini.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($kajianList as $k): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-custom overflow-hidden h-100">
                    <?php if (!empty($k['poster'])): ?>
                        <img src="<?= image_url('kajian', $k['poster']) ?>" class="w-100" style="height:180px;object-fit:cover" alt="<?= e($k['judul']) ?>">
                    <?php endif; ?>
                    <div class="p-4">
                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <span class="badge badge-kajian-<?= e($k['kategori']) ?>"><?= ucfirst(e($k['kategori'])) ?></span>
                            <span class="badge badge-<?= $k['tipe']=='rutin'?'rutin':'insidental' ?>"><?= $k['tipe']=='rutin'?'Rutin':'Insidental' ?></span>
                        </div>
                        <h5 class="text-dark"><?= e($k['judul']) ?></h5>
                        <p class="small text-muted mb-1"><i class="bi bi-person-fill"></i> <?= e($k['pemateri'] ?: 'Belum ditentukan') ?></p>
                        <p class="small text-muted mb-1">
                            <i class="bi bi-calendar-event"></i>
                            <?= $k['tipe']=='rutin' ? e($k['hari']) : formatTanggalIndo($k['tanggal']) ?>
                            <?php if ($k['jam_mulai']): ?>
                                &bull; <?= formatJam($k['jam_mulai']) ?><?= $k['jam_selesai'] ? ' - '.formatJam($k['jam_selesai']) : '' ?> WIB
                            <?php endif; ?>
                        </p>
                        <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= e($k['tempat']) ?></p>
                        <?php if (!empty($k['deskripsi'])): ?>
                            <p class="small text-muted mb-0 border-top pt-2"><?= nl2br(e($k['deskripsi'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
