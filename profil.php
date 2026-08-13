<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Profil Masjid';
$activeMenu = 'profil';
$profil = get_profil($pdo);
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Profil Masjid</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Profil Masjid</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <img src="<?= image_url('profil', $profil['foto_masjid'] ?? null, BASE_URL.'/assets/img/no-image.png') ?>" class="img-fluid rounded-4 shadow" alt="Foto Masjid">
            </div>
            <div class="col-lg-6">
                <h2 style="color:var(--hijau-tua)"><?= e($profil['nama_masjid']) ?></h2>
                <p class="text-muted"><i class="bi bi-geo-alt-fill text-success"></i> <?= e($profil['alamat']) ?></p>
                <hr>
                <h5 class="text-dark">Sejarah</h5>
                <p class="text-muted"><?= nl2br(e($profil['sejarah'])) ?></p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-eye-fill"></i></div>
                    <h5 class="text-dark">Visi</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($profil['visi'])) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-custom p-4 h-100">
                    <div class="icon-circle mb-3"><i class="bi bi-bullseye"></i></div>
                    <h5 class="text-dark">Misi</h5>
                    <p class="text-muted mb-0"><?= nl2br(e($profil['misi'])) ?></p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card-custom p-4 h-100">
                    <h5 class="text-dark mb-3"><i class="bi bi-telephone-fill text-success"></i> Informasi Kontak</h5>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i><?= e($profil['alamat']) ?></li>
                        <?php if (!empty($profil['telepon'])): ?><li class="mb-2"><i class="bi bi-telephone-fill me-2"></i><?= e($profil['telepon']) ?></li><?php endif; ?>
                        <?php if (!empty($profil['whatsapp'])): ?><li class="mb-2"><i class="bi bi-whatsapp me-2"></i><a href="https://wa.me/<?= e(preg_replace('/\D/','',$profil['whatsapp'])) ?>" target="_blank" class="text-decoration-none text-muted">Chat via WhatsApp</a></li><?php endif; ?>
                        <?php if (!empty($profil['email'])): ?><li class="mb-2"><i class="bi bi-envelope-fill me-2"></i><?= e($profil['email']) ?></li><?php endif; ?>
                    </ul>
                    <h6 class="text-dark mt-3 mb-2">Ikuti Media Sosial Kami</h6>
                    <div class="d-flex gap-2">
                        <?php if (!empty($profil['instagram'])): ?><a href="<?= e($profil['instagram']) ?>" target="_blank" class="social-btn" style="background:var(--hijau);color:#fff"><i class="bi bi-instagram"></i></a><?php endif; ?>
                        <?php if (!empty($profil['facebook'])): ?><a href="<?= e($profil['facebook']) ?>" target="_blank" class="social-btn" style="background:var(--hijau);color:#fff"><i class="bi bi-facebook"></i></a><?php endif; ?>
                        <?php if (!empty($profil['youtube'])): ?><a href="<?= e($profil['youtube']) ?>" target="_blank" class="social-btn" style="background:var(--hijau);color:#fff"><i class="bi bi-youtube"></i></a><?php endif; ?>
                        <?php if (!empty($profil['tiktok'])): ?><a href="<?= e($profil['tiktok']) ?>" target="_blank" class="social-btn" style="background:var(--hijau);color:#fff"><i class="bi bi-tiktok"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-custom p-2 h-100 overflow-hidden">
                    <?php if (!empty($profil['gmaps_embed'])): ?>
                        <div style="border-radius:14px;overflow:hidden;height:100%;min-height:280px">
                            <?= $profil['gmaps_embed'] ?>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted" style="min-height:280px">
                            <div class="text-center">
                                <i class="bi bi-map fs-1"></i>
                                <p class="mt-2 mb-0">Peta lokasi belum diatur oleh admin.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($profil['gmaps_link'])): ?>
                <a href="<?= e($profil['gmaps_link']) ?>" target="_blank" class="btn btn-outline-success rounded-pill mt-3 w-100"><i class="bi bi-signpost-2-fill"></i> Buka di Google Maps</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
