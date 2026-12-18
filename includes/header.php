<?php
$flash = flash();
$judul = $judul ?? 'Portal Informasi Desa';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Desa Gombong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php"><i class="bi bi-house-heart"></i> Desa Gombong</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/profil.php">Profil Desa</a></li>
                <?php if (is_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/index.php">Kelola Informasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/kategori.php">Kategori</a></li>
                <?php endif; ?>
            </ul>
            <?php if (is_admin()): ?>
                <span class="navbar-text me-3"><i class="bi bi-person-circle"></i> <?= e($_SESSION['admin']['nama']) ?></span>
                <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout.php">Keluar</a>
            <?php else: ?>
                <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/login.php">Login Admin</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
