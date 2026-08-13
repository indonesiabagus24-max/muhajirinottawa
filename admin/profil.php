<?php
$pageTitle = 'Profil Masjid';
$activeMenu = 'profil';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $data = [
        'nama_masjid' => trim($_POST['nama_masjid'] ?? ''),
        'alamat' => trim($_POST['alamat'] ?? ''),
        'kecamatan' => trim($_POST['kecamatan'] ?? ''),
        'kabupaten' => trim($_POST['kabupaten'] ?? ''),
        'provinsi' => trim($_POST['provinsi'] ?? ''),
        'kode_pos' => trim($_POST['kode_pos'] ?? ''),
        'sejarah' => trim($_POST['sejarah'] ?? ''),
        'visi' => trim($_POST['visi'] ?? ''),
        'misi' => trim($_POST['misi'] ?? ''),
        'telepon' => trim($_POST['telepon'] ?? ''),
        'whatsapp' => trim($_POST['whatsapp'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'facebook' => trim($_POST['facebook'] ?? ''),
        'instagram' => trim($_POST['instagram'] ?? ''),
        'youtube' => trim($_POST['youtube'] ?? ''),
        'tiktok' => trim($_POST['tiktok'] ?? ''),
        'gmaps_embed' => trim($_POST['gmaps_embed'] ?? ''),
        'gmaps_link' => trim($_POST['gmaps_link'] ?? ''),
        'kode_kota_kemenag' => trim($_POST['kode_kota_kemenag'] ?? ''),
    ];

    if (empty($data['nama_masjid'])) {
        flash('error', 'Nama masjid wajib diisi.');
    } else {
        $logoUpload = upload_image('logo', 'profil', $profil['logo']);
        $fotoUpload = upload_image('foto_masjid', 'profil', $profil['foto_masjid']);

        if (!$logoUpload['success']) {
            flash('error', 'Upload logo gagal: ' . $logoUpload['error']);
        } elseif (!$fotoUpload['success']) {
            flash('error', 'Upload foto masjid gagal: ' . $fotoUpload['error']);
        } else {
            $data['logo'] = $logoUpload['filename'];
            $data['foto_masjid'] = $fotoUpload['filename'];

            $sql = "UPDATE profil_masjid SET nama_masjid=:nama_masjid, alamat=:alamat, kecamatan=:kecamatan,
                    kabupaten=:kabupaten, provinsi=:provinsi, kode_pos=:kode_pos, sejarah=:sejarah, visi=:visi,
                    misi=:misi, telepon=:telepon, whatsapp=:whatsapp, email=:email, facebook=:facebook,
                    instagram=:instagram, youtube=:youtube, tiktok=:tiktok, gmaps_embed=:gmaps_embed,
                    gmaps_link=:gmaps_link, kode_kota_kemenag=:kode_kota_kemenag, logo=:logo, foto_masjid=:foto_masjid
                    WHERE id = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($data);
            log_activity($pdo, $admin['id'], 'Memperbarui profil masjid');
            flash('success', 'Profil masjid berhasil diperbarui.');
        }
    }
    redirect(BASE_URL . '/admin/profil.php');
}

$profil = get_profil($pdo); // reload terbaru
?>

<div class="card-admin p-4">
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <h6 class="mb-3 text-uppercase text-muted small fw-bold">Identitas Masjid</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Masjid</label>
                <input type="text" name="nama_masjid" class="form-control" required value="<?= e($profil['nama_masjid']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Alamat Lengkap</label>
                <input type="text" name="alamat" class="form-control" value="<?= e($profil['alamat']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control" value="<?= e($profil['kecamatan']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kabupaten</label>
                <input type="text" name="kabupaten" class="form-control" value="<?= e($profil['kabupaten']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Provinsi</label>
                <input type="text" name="provinsi" class="form-control" value="<?= e($profil['provinsi']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Logo Masjid</label>
                <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($profil['logo']): ?><img src="<?= image_url('profil',$profil['logo']) ?>" class="thumb-preview mt-2"><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Foto Masjid (tampil di Beranda &amp; Profil)</label>
                <input type="file" name="foto_masjid" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($profil['foto_masjid']): ?><img src="<?= image_url('profil',$profil['foto_masjid']) ?>" class="thumb-preview mt-2"><?php endif; ?>
            </div>
        </div>

        <h6 class="mb-3 text-uppercase text-muted small fw-bold">Sejarah, Visi &amp; Misi</h6>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Sejarah</label>
                <textarea name="sejarah" class="form-control" rows="4"><?= e($profil['sejarah']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Visi</label>
                <textarea name="visi" class="form-control" rows="3"><?= e($profil['visi']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Misi</label>
                <textarea name="misi" class="form-control" rows="3"><?= e($profil['misi']) ?></textarea>
            </div>
        </div>

        <h6 class="mb-3 text-uppercase text-muted small fw-bold">Kontak &amp; Media Sosial</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control" value="<?= e($profil['telepon']) ?>"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">WhatsApp (format 62xxx)</label><input type="text" name="whatsapp" class="form-control" value="<?= e($profil['whatsapp']) ?>"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="<?= e($profil['email']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Instagram (URL)</label><input type="text" name="instagram" class="form-control" value="<?= e($profil['instagram']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Facebook (URL)</label><input type="text" name="facebook" class="form-control" value="<?= e($profil['facebook']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">YouTube (URL)</label><input type="text" name="youtube" class="form-control" value="<?= e($profil['youtube']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">TikTok (URL)</label><input type="text" name="tiktok" class="form-control" value="<?= e($profil['tiktok']) ?>"></div>
        </div>

        <h6 class="mb-3 text-uppercase text-muted small fw-bold">Google Maps</h6>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Kode Embed Google Maps (iframe)</label>
                <textarea name="gmaps_embed" class="form-control" rows="3" placeholder='<iframe src="https://www.google.com/maps/embed?..."></iframe>'><?= e($profil['gmaps_embed']) ?></textarea>
                <div class="form-text">Dapatkan dari Google Maps &rarr; Bagikan &rarr; Sematkan peta.</div>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Link Google Maps (untuk tombol "Buka di Maps")</label>
                <input type="text" name="gmaps_link" class="form-control" value="<?= e($profil['gmaps_link']) ?>">
            </div>
        </div>

        <h6 class="mb-3 text-uppercase text-muted small fw-bold">Integrasi Jadwal Sholat (Kemenag)</h6>
        <div class="row g-3 mb-2">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Cari Kode Kota/Kabupaten Kemenag</label>
                <div class="input-group">
                    <input type="text" id="cari-kota" class="form-control" placeholder="misal: Sukoharjo">
                    <button type="button" id="btn-cari-kota" class="btn btn-outline-secondary">Cari</button>
                </div>
                <div id="hasil-cari-kota" class="list-group mt-2"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kode Kota Kemenag Terpilih (untuk jadwal sholat masjid)</label>
                <input type="text" name="kode_kota_kemenag" id="kode_kota_kemenag" class="form-control" value="<?= e($profil['kode_kota_kemenag']) ?>">
                <div class="form-text">Kode default: 1610 (Kab. Sukoharjo). Gunakan pencarian di atas untuk memastikan kode yang benar.</div>
            </div>
        </div>

        <button type="submit" class="btn btn-success px-4 mt-3"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </form>
</div>

<script>
document.getElementById('btn-cari-kota').addEventListener('click', async () => {
    const q = document.getElementById('cari-kota').value.trim();
    const box = document.getElementById('hasil-cari-kota');
    if (q.length < 3) { box.innerHTML = '<div class="text-danger small mt-1">Minimal 3 karakter.</div>'; return; }
    box.innerHTML = '<div class="small text-muted mt-1">Mencari...</div>';
    try {
        const res = await fetch(`<?= BASE_URL ?>/api/kemenag-cari-kota.php?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (!data.status || !data.data.length) { box.innerHTML = '<div class="small text-muted mt-1">Tidak ditemukan.</div>'; return; }
        box.innerHTML = data.data.map(k => `<button type="button" class="list-group-item list-group-item-action small pilih-kota" data-id="${k.id}" data-lokasi="${k.lokasi}">${k.lokasi} <span class="text-muted">(kode: ${k.id})</span></button>`).join('');
        document.querySelectorAll('.pilih-kota').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('kode_kota_kemenag').value = btn.dataset.id;
                box.innerHTML = `<div class="small text-success mt-1"><i class="bi bi-check-circle"></i> Terpilih: ${btn.dataset.lokasi} (kode ${btn.dataset.id})</div>`;
            });
        });
    } catch (e) {
        box.innerHTML = '<div class="small text-danger mt-1">Gagal mencari data.</div>';
    }
});
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
