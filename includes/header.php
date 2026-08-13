<?php
/**
 * Header untuk halaman publik.
 * Variabel opsional yang bisa di-set sebelum include:
 * $pageTitle, $pageDesc, $activeMenu
 */
$profil = get_profil($pdo);
track_visitor($pdo);
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDesc  = $pageDesc  ?? 'Website resmi ' . SITE_NAME . ', Sukoharjo.';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e($profil['nama_masjid'] ?? SITE_NAME) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="icon" href="<?= image_url('profil', $profil['logo'] ?? null, BASE_URL . '/assets/img/logo-default.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body data-base-url="<?= BASE_URL ?>">

<!-- Topbar -->
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center py-1">
        <div class="small">
            <i class="bi bi-geo-alt-fill"></i> <?= e($profil['alamat'] ?? '') ?>
        </div>
        <div class="small d-flex gap-3">
            <?php if (!empty($profil['whatsapp'])): ?>
                <a href="https://wa.me/<?= e(preg_replace('/\D/','',$profil['whatsapp'])) ?>" class="text-white text-decoration-none"><i class="bi bi-whatsapp"></i> WhatsApp</a>
            <?php endif; ?>
            <?php if (!empty($profil['instagram'])): ?>
                <a href="<?= e($profil['instagram']) ?>" target="_blank" class="text-white text-decoration-none"><i class="bi bi-instagram"></i></a>
            <?php endif; ?>
            <?php if (!empty($profil['facebook'])): ?>
                <a href="<?= e($profil['facebook']) ?>" target="_blank" class="text-white text-decoration-none"><i class="bi bi-facebook"></i></a>
            <?php endif; ?>
            <?php if (!empty($profil['youtube'])): ?>
                <a href="<?= e($profil['youtube']) ?>" target="_blank" class="text-white text-decoration-none"><i class="bi bi-youtube"></i></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
            <img src="<?= image_url('profil', $profil['logo'] ?? null, BASE_URL . '/assets/img/logo-default.svg') ?>" alt="Logo" height="42">
            <span class="fw-bold brand-text"><?= e($profil['nama_masjid'] ?? SITE_NAME) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='beranda'?'active':'' ?>" href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='profil'?'active':'' ?>" href="<?= BASE_URL ?>/profil.php">Profil</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='sholat'?'active':'' ?>" href="<?= BASE_URL ?>/jadwal-sholat.php">Jadwal Sholat</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='kajian'?'active':'' ?>" href="<?= BASE_URL ?>/jadwal-kajian.php">Kajian</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='tpq'?'active':'' ?>" href="<?= BASE_URL ?>/tpq.php">TPQ</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='remarin'?'active':'' ?>" href="<?= BASE_URL ?>/remarin.php">Remarin</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='donasi'?'active':'' ?>" href="<?= BASE_URL ?>/donasi.php">Donasi</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu=='tamu'?'active':'' ?>" href="<?= BASE_URL ?>/buku-tamu.php">Buku Tamu</a></li>
            </ul>
            <a href="<?= BASE_URL ?>/donasi.php" class="btn btn-donasi ms-lg-3 mt-2 mt-lg-0">
                <i class="bi bi-heart-fill"></i> Donasi
            </a>
        </div>
    </div>
</nav>
