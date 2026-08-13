<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'TPQ';
$activeMenu = 'tpq';
$profil = get_profil($pdo);
$tpq = $pdo->query("SELECT * FROM tpq_info WHERE id = 1")->fetch();
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Taman Pendidikan Al-Quran (TPQ)</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">TPQ</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <img src="<?= image_url('tpq', $tpq['foto'] ?? null, BASE_URL.'/assets/img/no-image.png') ?>" class="img-fluid rounded-4 shadow" alt="Foto TPQ">
            </div>
            <div class="col-lg-7">
                <h2 style="color:var(--hijau-tua)"><?= e($tpq['nama_tpq'] ?? 'TPQ') ?></h2>
                <p class="text-muted"><?= nl2br(e($tpq['deskripsi'] ?? '')) ?></p>
            </div>
        </div>

        <div class="row g-4 mt-3">
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-calendar-week"></i></div>
                    <h5 class="text-dark">Jadwal Belajar</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($tpq['jadwal'] ?? 'Belum diatur.')) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-cash-coin"></i></div>
                    <h5 class="text-dark">Biaya</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($tpq['biaya'] ?? 'Belum diatur.')) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-clipboard-check"></i></div>
                    <h5 class="text-dark">Syarat Pendaftaran</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($tpq['syarat_pendaftaran'] ?? 'Belum diatur.')) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-telephone-fill"></i></div>
                    <h5 class="text-dark">Kontak Pendaftaran</h5>
                    <p class="text-muted mb-0"><?= e($tpq['kontak_pendaftaran'] ?? 'Belum diatur.') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
