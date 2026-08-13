<footer class="footer-site mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="<?= image_url('profil', $profil['logo'] ?? null, BASE_URL . '/assets/img/logo-default.svg') ?>" height="46" alt="Logo">
                    <span class="fw-bold text-white fs-5"><?= e($profil['nama_masjid'] ?? SITE_NAME) ?></span>
                </div>
                <p class="text-light small opacity-75"><?= e(mb_strimwidth($profil['sejarah'] ?? '', 0, 160, '...')) ?></p>
                <div class="d-flex gap-2 mt-3">
                    <?php if (!empty($profil['instagram'])): ?><a href="<?= e($profil['instagram']) ?>" target="_blank" class="social-btn"><i class="bi bi-instagram"></i></a><?php endif; ?>
                    <?php if (!empty($profil['facebook'])): ?><a href="<?= e($profil['facebook']) ?>" target="_blank" class="social-btn"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if (!empty($profil['youtube'])): ?><a href="<?= e($profil['youtube']) ?>" target="_blank" class="social-btn"><i class="bi bi-youtube"></i></a><?php endif; ?>
                    <?php if (!empty($profil['tiktok'])): ?><a href="<?= e($profil['tiktok']) ?>" target="_blank" class="social-btn"><i class="bi bi-tiktok"></i></a><?php endif; ?>
                    <?php if (!empty($profil['whatsapp'])): ?><a href="https://wa.me/<?= e(preg_replace('/\D/','',$profil['whatsapp'])) ?>" target="_blank" class="social-btn"><i class="bi bi-whatsapp"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="text-white mb-3">Menu</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>/profil.php">Profil Masjid</a></li>
                    <li><a href="<?= BASE_URL ?>/jadwal-sholat.php">Jadwal Sholat</a></li>
                    <li><a href="<?= BASE_URL ?>/jadwal-kajian.php">Jadwal Kajian</a></li>
                    <li><a href="<?= BASE_URL ?>/tpq.php">TPQ</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="text-white mb-3">Layanan</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>/remarin.php">Remarin</a></li>
                    <li><a href="<?= BASE_URL ?>/donasi.php">Donasi</a></li>
                    <li><a href="<?= BASE_URL ?>/buku-tamu.php">Buku Tamu</a></li>
                    <li><a href="<?= BASE_URL ?>/admin/login.php">Panel Admin</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white mb-3">Kontak</h6>
                <ul class="list-unstyled footer-links">
                    <li><i class="bi bi-geo-alt-fill me-2"></i><?= e($profil['alamat'] ?? '-') ?></li>
                    <?php if (!empty($profil['telepon'])): ?><li><i class="bi bi-telephone-fill me-2"></i><?= e($profil['telepon']) ?></li><?php endif; ?>
                    <?php if (!empty($profil['email'])): ?><li><i class="bi bi-envelope-fill me-2"></i><?= e($profil['email']) ?></li><?php endif; ?>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4 mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-light opacity-75 gap-2">
            <div>&copy; <?= date('Y') ?> <?= e($profil['nama_masjid'] ?? SITE_NAME) ?>. Seluruh hak cipta dilindungi.</div>
            <div><i class="bi bi-people-fill"></i> Pengunjung hari ini: <strong><?= number_format(get_today_visitor($pdo)) ?></strong> | Total: <strong><?= number_format(get_total_visitor($pdo)) ?></strong></div>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?= e(preg_replace('/\D/','', $profil['whatsapp'] ?? '')) ?>" target="_blank" class="whatsapp-float" title="Chat WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
