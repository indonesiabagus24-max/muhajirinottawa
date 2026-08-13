<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Beranda';
$activeMenu = 'beranda';
$profil = get_profil($pdo);

$slides = $pdo->query("SELECT * FROM slideshow WHERE status='aktif' ORDER BY urutan ASC, id ASC")->fetchAll();
$kajianRutin = $pdo->query("SELECT * FROM jadwal_kajian WHERE status='aktif' AND tipe='rutin' ORDER BY id DESC LIMIT 3")->fetchAll();
$kajianInsidental = $pdo->query("SELECT * FROM jadwal_kajian WHERE status='aktif' AND tipe='insidental' AND (tanggal IS NULL OR tanggal >= CURDATE()) ORDER BY tanggal ASC LIMIT 3")->fetchAll();
$guestbook = $pdo->query("SELECT * FROM buku_tamu WHERE status='tampil' ORDER BY id DESC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO SLIDESHOW ===== -->
<section class="hero-slideshow">
    <?php if (count($slides) > 0): ?>
    <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="4500">
        <div class="carousel-inner h-100">
            <?php foreach ($slides as $i => $slide): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> h-100">
                <img src="<?= image_url('slideshow', $slide['gambar']) ?>" alt="<?= e($slide['judul']) ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($slides) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="w-100 h-100" style="background:linear-gradient(135deg,var(--hijau-tua),var(--hijau))"></div>
    <?php endif; ?>

    <div class="hero-caption-box">
        <div class="badge-arab">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
        <h1><?= e($profil['nama_masjid']) ?></h1>
        <p><?= e($profil['alamat']) ?></p>

        <div class="hero-prayer-box" style="min-width:320px">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong><i class="bi bi-clock-fill text-warning"></i> Jadwal Sholat Hari Ini</strong>
                <span id="masjid-info" class="small opacity-75"></span>
            </div>
            <div class="prayer-grid" id="jadwal-masjid">
                <div class="prayer-item" id="prayer-box-subuh"><div class="nama">Subuh</div><div class="jam" id="masjid-subuh">--:--</div></div>
                <div class="prayer-item" id="prayer-box-dzuhur"><div class="nama">Dzuhur</div><div class="jam" id="masjid-dzuhur">--:--</div></div>
                <div class="prayer-item" id="prayer-box-ashar"><div class="nama">Ashar</div><div class="jam" id="masjid-ashar">--:--</div></div>
                <div class="prayer-item" id="prayer-box-maghrib"><div class="nama">Maghrib</div><div class="jam" id="masjid-maghrib">--:--</div></div>
                <div class="prayer-item" id="prayer-box-isya"><div class="nama">Isya</div><div class="jam" id="masjid-isya">--:--</div></div>
            </div>
            <div class="text-center small mt-2" id="next-prayer-label" style="color:var(--emas-terang)"></div>
        </div>
        <a href="<?= BASE_URL ?>/jadwal-sholat.php" class="btn btn-outline-light btn-sm rounded-pill mt-3 px-4">Lihat Jadwal Lengkap &amp; Lokasi GPS <i class="bi bi-arrow-right"></i></a>
    </div>
</section>

<!-- ===== MENU CEPAT ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <a href="<?= BASE_URL ?>/jadwal-kajian.php" class="text-decoration-none">
                    <div class="card-custom p-4 text-center">
                        <div class="icon-circle mx-auto mb-3"><i class="bi bi-book-fill"></i></div>
                        <h6 class="text-dark mb-0">Jadwal Kajian</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= BASE_URL ?>/tpq.php" class="text-decoration-none">
                    <div class="card-custom p-4 text-center">
                        <div class="icon-circle mx-auto mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                        <h6 class="text-dark mb-0">TPQ</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= BASE_URL ?>/remarin.php" class="text-decoration-none">
                    <div class="card-custom p-4 text-center">
                        <div class="icon-circle mx-auto mb-3"><i class="bi bi-people-fill"></i></div>
                        <h6 class="text-dark mb-0">Remarin</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= BASE_URL ?>/donasi.php" class="text-decoration-none">
                    <div class="card-custom p-4 text-center">
                        <div class="icon-circle mx-auto mb-3"><i class="bi bi-heart-fill"></i></div>
                        <h6 class="text-dark mb-0">Donasi</h6>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== TENTANG SINGKAT ===== -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="<?= image_url('profil', $profil['foto_masjid'] ?? null, BASE_URL.'/assets/img/no-image.png') ?>" class="img-fluid rounded-4 shadow" alt="Foto Masjid">
            </div>
            <div class="col-lg-6">
                <div class="eyebrow">Tentang Kami</div>
                <h2 style="color:var(--hijau-tua)">Selamat Datang di <?= e($profil['nama_masjid']) ?></h2>
                <p class="text-muted"><?= nl2br(e(mb_strimwidth($profil['sejarah'] ?? '', 0, 420, '...'))) ?></p>
                <a href="<?= BASE_URL ?>/profil.php" class="btn btn-donasi mt-2">Selengkapnya <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== JADWAL KAJIAN ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Agenda</div>
            <h2>Jadwal Kajian Terbaru</h2>
            <div class="underline"></div>
        </div>
        <div class="row g-4">
            <?php $allKajian = array_merge($kajianInsidental, $kajianRutin); $allKajian = array_slice($allKajian, 0, 3); ?>
            <?php if (empty($allKajian)): ?>
                <div class="col-12 text-center text-muted">Belum ada jadwal kajian yang tersedia.</div>
            <?php endif; ?>
            <?php foreach ($allKajian as $k): ?>
            <div class="col-md-4">
                <div class="card-custom p-4">
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge badge-kajian-<?= e($k['kategori']) ?>"><?= ucfirst(e($k['kategori'])) ?></span>
                        <span class="badge badge-<?= $k['tipe']=='rutin'?'rutin':'insidental' ?>"><?= $k['tipe']=='rutin'?'Rutin':'Insidental' ?></span>
                    </div>
                    <h5 class="text-dark"><?= e($k['judul']) ?></h5>
                    <p class="small text-muted mb-1"><i class="bi bi-person-fill"></i> <?= e($k['pemateri'] ?: '-') ?></p>
                    <p class="small text-muted mb-1"><i class="bi bi-calendar-event"></i>
                        <?= $k['tipe']=='rutin' ? e($k['hari']) : formatTanggalIndo($k['tanggal']) ?>
                        <?php if ($k['jam_mulai']): ?> &bull; <?= formatJam($k['jam_mulai']) ?> WIB<?php endif; ?>
                    </p>
                    <p class="small text-muted mb-0"><i class="bi bi-geo-alt"></i> <?= e($k['tempat']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/jadwal-kajian.php" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Jadwal Kajian</a>
        </div>
    </div>
</section>

<!-- ===== BUKU TAMU TERBARU ===== -->
<?php if (!empty($guestbook)): ?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <div class="eyebrow">Kesan &amp; Pesan</div>
            <h2>Buku Tamu</h2>
            <div class="underline"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($guestbook as $g): ?>
            <div class="col-md-4">
                <div class="guest-item p-4">
                    <p class="fst-italic text-muted mb-2">"<?= nl2br(e(mb_strimwidth($g['pesan'], 0, 140, '...'))) ?>"</p>
                    <strong class="text-dark"><?= e($g['nama']) ?></strong>
                    <div class="small text-muted"><?= formatTanggalIndo($g['created_at']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/buku-tamu.php" class="btn btn-donasi rounded-pill px-4">Tulis Pesan Anda</a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
