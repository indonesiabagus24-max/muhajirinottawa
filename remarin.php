<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Remarin';
$activeMenu = 'remarin';
$profil = get_profil($pdo);
$remarin = $pdo->query("SELECT * FROM remarin_info WHERE id = 1")->fetch();
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>REMARIN — Remaja Masjid Muhajirin</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Remarin</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <img src="<?= image_url('profil', $remarin['foto'] ?? null, BASE_URL.'/assets/img/no-image.png') ?>" class="img-fluid rounded-4 shadow" alt="Foto Remarin">
            </div>
            <div class="col-lg-7">
                <div class="eyebrow">Generasi Muda Masjid</div>
                <h2 style="color:var(--hijau-tua)">Tentang REMARIN</h2>
                <p class="text-muted"><?= nl2br(e($remarin['deskripsi'] ?? '')) ?></p>
            </div>
        </div>

        <div class="row g-4 mt-3">
            <?php if (!empty($remarin['struktur'])): ?>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-diagram-3-fill"></i></div>
                    <h5 class="text-dark">Struktur Kepengurusan</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($remarin['struktur'])) ?></p>
                </div>
            </div>
            <?php endif; ?>
            <?php if (!empty($remarin['kegiatan'])): ?>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-stars"></i></div>
                    <h5 class="text-dark">Kegiatan</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($remarin['kegiatan'])) ?></p>
                </div>
            </div>
            <?php endif; ?>
            <?php if (!empty($remarin['kontak'])): ?>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-telephone-fill"></i></div>
                    <h5 class="text-dark">Kontak REMARIN</h5>
                    <p class="text-muted mb-0"><?= e($remarin['kontak']) ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
