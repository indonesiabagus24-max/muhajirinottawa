<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Buku Tamu';
$activeMenu = 'tamu';
$profil = get_profil($pdo);

$errors = [];
$successMsg = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // Honeypot anti-spam sederhana
    if (!empty($_POST['website'])) {
        redirect(BASE_URL . '/buku-tamu.php');
    }

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (empty($nama)) $errors[] = 'Nama wajib diisi.';
    if (mb_strlen($nama) > 100) $errors[] = 'Nama maksimal 100 karakter.';
    if (empty($pesan)) $errors[] = 'Pesan wajib diisi.';
    if (mb_strlen($pesan) > 500) $errors[] = 'Pesan maksimal 500 karakter.';
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

    // Simple rate-limit: 1 pesan per 30 detik per sesi
    if (isset($_SESSION['last_guestbook_time']) && (time() - $_SESSION['last_guestbook_time']) < 30) {
        $errors[] = 'Mohon tunggu beberapa saat sebelum mengirim pesan lagi.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO buku_tamu (nama, email, no_hp, pesan, ip_address) VALUES (?,?,?,?,?)");
        $stmt->execute([$nama, $email ?: null, $noHp ?: null, $pesan, $_SERVER['REMOTE_ADDR'] ?? null]);
        $_SESSION['last_guestbook_time'] = time();
        flash('success', 'Terima kasih! Pesan Anda telah berhasil dikirim.');
        redirect(BASE_URL . '/buku-tamu.php');
    }
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;
$total = $pdo->query("SELECT COUNT(*) FROM buku_tamu WHERE status='tampil'")->fetchColumn();
$totalPages = (int)ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT * FROM buku_tamu WHERE status='tampil' ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Buku Tamu</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Buku Tamu</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="card-custom p-4">
                    <h5 class="text-dark mb-3"><i class="bi bi-pencil-square"></i> Tulis Pesan Anda</h5>

                    <?php if ($successMsg): ?>
                        <div class="alert alert-success small"><?= e($successMsg) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger small">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/buku-tamu.php">
                        <?= csrf_field() ?>
                        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" maxlength="100" required value="<?= e($_POST['nama'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email (opsional)</label>
                            <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">No. HP (opsional)</label>
                            <input type="text" name="no_hp" class="form-control" maxlength="30" value="<?= e($_POST['no_hp'] ?? '') ?>">
                        </div>
                        <div class="mb-1">
                            <label class="form-label small fw-semibold">Pesan <span class="text-danger">*</span></label>
                            <textarea name="pesan" id="pesan" class="form-control" rows="4" maxlength="500" required><?= e($_POST['pesan'] ?? '') ?></textarea>
                        </div>
                        <div class="text-end small text-muted mb-3" id="pesan-counter">0/500</div>
                        <button type="submit" class="btn btn-donasi w-100">Kirim Pesan <i class="bi bi-send-fill"></i></button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <h5 class="text-dark mb-3"><i class="bi bi-chat-square-heart"></i> Pesan Pengunjung (<?= number_format($total) ?>)</h5>
                <div class="row g-3">
                    <?php if (empty($messages)): ?>
                        <div class="col-12 text-muted text-center py-5">Belum ada pesan. Jadilah yang pertama menulis pesan!</div>
                    <?php endif; ?>
                    <?php foreach ($messages as $m): ?>
                    <div class="col-md-6">
                        <div class="guest-item p-3 h-100">
                            <p class="fst-italic text-muted mb-2">"<?= nl2br(e($m['pesan'])) ?>"</p>
                            <strong class="text-dark d-block"><?= e($m['nama']) ?></strong>
                            <span class="small text-muted"><?= formatTanggalIndo($m['created_at'], true) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i==$page?'active':'' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
