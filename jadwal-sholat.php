<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Jadwal Sholat';
$activeMenu = 'sholat';
$profil = get_profil($pdo);
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Jadwal Sholat</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Jadwal Sholat</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <!-- Jadwal berdasarkan lokasi Masjid -->
            <div class="col-lg-6">
                <div class="prayer-card h-100">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-building fs-4" style="color:var(--emas-terang)"></i>
                        <h5 class="mb-0">Jadwal Sholat Masjid Muhajirin Ottawa</h5>
                    </div>
                    <p class="small opacity-75 mb-3" id="masjid-info">Sumber: Kemenag RI — Kab. Sukoharjo</p>
                    <div class="prayer-grid" id="jadwal-masjid">
                        <div class="prayer-item" id="prayer-box-imsak"><div class="nama">Imsak</div><div class="jam" id="masjid-imsak">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-subuh"><div class="nama">Subuh</div><div class="jam" id="masjid-subuh">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-terbit"><div class="nama">Terbit</div><div class="jam" id="masjid-terbit">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-dhuha"><div class="nama">Dhuha</div><div class="jam" id="masjid-dhuha">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-dzuhur"><div class="nama">Dzuhur</div><div class="jam" id="masjid-dzuhur">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-ashar"><div class="nama">Ashar</div><div class="jam" id="masjid-ashar">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-maghrib"><div class="nama">Maghrib</div><div class="jam" id="masjid-maghrib">--:--</div></div>
                        <div class="prayer-item" id="prayer-box-isya"><div class="nama">Isya</div><div class="jam" id="masjid-isya">--:--</div></div>
                    </div>
                    <div class="text-center small mt-3" id="next-prayer-label" style="color:var(--emas-terang)"></div>
                </div>
            </div>

            <!-- Jadwal berdasarkan GPS pengguna -->
            <div class="col-lg-6">
                <div class="prayer-card h-100" style="background:linear-gradient(135deg,#1d3d5c,#28618f)">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-geo-alt-fill fs-4" style="color:var(--emas-terang)"></i>
                        <h5 class="mb-0">Jadwal Sholat Sesuai Lokasi Anda</h5>
                    </div>
                    <p class="small opacity-75 mb-3">Menggunakan GPS perangkat Anda, dicocokkan dengan data Kemenag setempat.</p>

                    <button id="btn-gps" class="btn btn-light btn-sm rounded-pill mb-3 px-3">
                        <i class="bi bi-crosshair"></i> Deteksi Lokasi Saya
                    </button>
                    <div id="gps-status" class="small mb-2"></div>

                    <div id="jadwal-gps" class="d-none">
                        <div class="prayer-grid">
                            <div class="prayer-item"><div class="nama">Imsak</div><div class="jam" id="gps-imsak">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Subuh</div><div class="jam" id="gps-subuh">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Terbit</div><div class="jam" id="gps-terbit">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Dhuha</div><div class="jam" id="gps-dhuha">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Dzuhur</div><div class="jam" id="gps-dzuhur">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Ashar</div><div class="jam" id="gps-ashar">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Maghrib</div><div class="jam" id="gps-maghrib">--:--</div></div>
                            <div class="prayer-item"><div class="nama">Isya</div><div class="jam" id="gps-isya">--:--</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-light border mt-4 small text-muted">
            <i class="bi bi-info-circle"></i> Jadwal sholat bersumber dari data Kementerian Agama Republik Indonesia (Kemenag) melalui API publik <strong>api.myquran.com</strong>. Waktu dapat berbeda beberapa menit dengan penentuan lokal masjid/musala setempat.
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
