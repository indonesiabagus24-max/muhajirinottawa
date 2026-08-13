<?php
/**
 * Header + Sidebar untuk panel admin.
 * Variabel opsional sebelum include: $pageTitle, $activeMenu
 */
require_once __DIR__ . '/../../config/config.php';
require_login();
$admin = current_admin();
$profil = get_profil($pdo);
$pageTitle = $pageTitle ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> - Admin Panel <?= e(SITE_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="<?= image_url('profil', $profil['logo'] ?? null, BASE_URL . '/assets/img/logo-default.svg') ?>" height="36">
            <span>Admin Panel</span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/index.php" class="<?= $activeMenu=='dashboard'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/profil.php" class="<?= $activeMenu=='profil'?'active':'' ?>"><i class="bi bi-building"></i> Profil Masjid</a>
            <a href="<?= BASE_URL ?>/admin/slideshow.php" class="<?= $activeMenu=='slideshow'?'active':'' ?>"><i class="bi bi-images"></i> Slideshow</a>
            <a href="<?= BASE_URL ?>/admin/kajian.php" class="<?= $activeMenu=='kajian'?'active':'' ?>"><i class="bi bi-book"></i> Jadwal Kajian</a>
            <a href="<?= BASE_URL ?>/admin/tpq.php" class="<?= $activeMenu=='tpq'?'active':'' ?>"><i class="bi bi-mortarboard"></i> Informasi TPQ</a>
            <a href="<?= BASE_URL ?>/admin/remarin.php" class="<?= $activeMenu=='remarin'?'active':'' ?>"><i class="bi bi-people"></i> Remarin</a>
            <a href="<?= BASE_URL ?>/admin/donasi.php" class="<?= $activeMenu=='donasi'?'active':'' ?>"><i class="bi bi-heart"></i> Channel Donasi</a>
            <a href="<?= BASE_URL ?>/admin/buku-tamu.php" class="<?= $activeMenu=='tamu'?'active':'' ?>"><i class="bi bi-chat-square-text"></i> Buku Tamu</a>
            <?php if (is_super_admin()): ?>
            <a href="<?= BASE_URL ?>/admin/users.php" class="<?= $activeMenu=='users'?'active':'' ?>"><i class="bi bi-people-fill"></i> Akun Admin</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/admin/ganti-password.php" class="<?= $activeMenu=='password'?'active':'' ?>"><i class="bi bi-key"></i> Ganti Password</a>
            <hr class="border-secondary">
            <a href="<?= BASE_URL ?>/index.php" target="_blank"><i class="bi bi-globe"></i> Lihat Website</a>
            <a href="<?= BASE_URL ?>/admin/logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main content -->
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-sm btn-light d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h5 class="mb-0"><?= e($pageTitle) ?></h5>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="small text-muted d-none d-sm-inline"><?= e($admin['nama']) ?> <span class="badge bg-secondary"><?= $admin['role']=='super_admin'?'Super Admin':'Admin' ?></span></span>
            </div>
        </header>
        <main class="admin-content">
            <?php $flashSuccess = flash('success'); $flashError = flash('error'); ?>
            <?php if ($flashSuccess): ?><div class="alert alert-success alert-dismissible fade show"><?= e($flashSuccess) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
            <?php if ($flashError): ?><div class="alert alert-danger alert-dismissible fade show"><?= e($flashError) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
