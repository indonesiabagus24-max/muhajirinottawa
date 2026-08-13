<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Donasi';
$activeMenu = 'donasi';
$profil = get_profil($pdo);

$rekBank = $pdo->query("SELECT * FROM donasi_channel WHERE jenis='bank' AND status='aktif' ORDER BY urutan ASC")->fetchAll();
$rekEwallet = $pdo->query("SELECT * FROM donasi_channel WHERE jenis='ewallet' AND status='aktif' ORDER BY urutan ASC")->fetchAll();
$rekQris = $pdo->query("SELECT * FROM donasi_channel WHERE jenis='qris' AND status='aktif' ORDER BY urutan ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1><i class="bi bi-heart-fill"></i> Donasi &amp; Infaq</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Donasi</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <p class="text-center text-muted mb-5 mx-auto" style="max-width:640px">
            Salurkan infaq, sedekah, dan donasi Anda untuk pembangunan dan operasional
            <?= e($profil['nama_masjid']) ?> melalui salah satu channel resmi berikut.
        </p>

        <?php if (!empty($rekQris)): ?>
        <div class="text-center mb-5">
            <h4 class="mb-4" style="color:var(--hijau-tua)"><i class="bi bi-qr-code"></i> Scan QRIS</h4>
            <div class="d-flex flex-wrap justify-content-center gap-4">
                <?php foreach ($rekQris as $q): ?>
                <div>
                    <img src="<?= image_url('donasi', $q['gambar_qris']) ?>" class="qris-img" alt="QRIS <?= e($q['nama_penyedia']) ?>">
                    <p class="mt-2 fw-semibold text-dark"><?= e($q['nama_penyedia']) ?></p>
                    <?php if ($q['keterangan']): ?><p class="small text-muted"><?= e($q['keterangan']) ?></p><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (!empty($rekBank)): ?>
            <div class="col-lg-6">
                <h5 class="mb-3" style="color:var(--hijau-tua)"><i class="bi bi-bank"></i> Transfer Rekening Bank</h5>
                <?php foreach ($rekBank as $b): ?>
                <div class="card-custom rekening-card p-4 mb-3">
                    <div class="fw-bold text-dark fs-5"><?= e($b['nama_penyedia']) ?></div>
                    <div class="text-muted small">a.n. <?= e($b['atas_nama']) ?></div>
                    <div class="fs-4 fw-bold mt-2" style="color:var(--hijau)" id="rek-<?= $b['id'] ?>"><?= e($b['nomor_rekening']) ?></div>
                    <button class="btn btn-sm btn-outline-success mt-2" onclick="navigator.clipboard.writeText('<?= e($b['nomor_rekening']) ?>');this.innerText='Tersalin ✓'"><i class="bi bi-clipboard"></i> Salin Nomor</button>
                    <?php if ($b['keterangan']): ?><p class="small text-muted mt-2 mb-0"><?= e($b['keterangan']) ?></p><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($rekEwallet)): ?>
            <div class="col-lg-6">
                <h5 class="mb-3" style="color:var(--hijau-tua)"><i class="bi bi-wallet2"></i> E-Wallet</h5>
                <?php foreach ($rekEwallet as $ew): ?>
                <div class="card-custom rekening-card p-4 mb-3">
                    <div class="fw-bold text-dark fs-5"><?= e($ew['nama_penyedia']) ?></div>
                    <div class="text-muted small">a.n. <?= e($ew['atas_nama']) ?></div>
                    <div class="fs-4 fw-bold mt-2" style="color:var(--hijau)"><?= e($ew['nomor_rekening']) ?></div>
                    <button class="btn btn-sm btn-outline-success mt-2" onclick="navigator.clipboard.writeText('<?= e($ew['nomor_rekening']) ?>');this.innerText='Tersalin ✓'"><i class="bi bi-clipboard"></i> Salin Nomor</button>
                    <?php if ($ew['keterangan']): ?><p class="small text-muted mt-2 mb-0"><?= e($ew['keterangan']) ?></p><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (empty($rekBank) && empty($rekEwallet) && empty($rekQris)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-info-circle fs-1"></i>
                <p class="mt-2">Informasi channel donasi belum tersedia. Silakan hubungi pengurus masjid melalui kontak yang tersedia di halaman Profil.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="alert alert-light border mt-4 small text-muted text-center">
            <i class="bi bi-shield-check"></i> Setelah melakukan transfer, mohon kirim bukti transfer melalui WhatsApp pengurus masjid pada halaman <a href="<?= BASE_URL ?>/profil.php">Profil</a> untuk pencatatan.
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
