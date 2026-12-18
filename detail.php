<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/upload.php';

$id = (int)($_GET['id'] ?? 0);
$d  = $db->getOne(
    "SELECT i.*, k.nama AS kategori FROM informasi i JOIN kategori k ON k.id = i.kategori_id WHERE i.id = ?",
    [$id]
);
if (!$d) {
    http_response_code(404);
    flash('danger', 'Informasi tidak ditemukan.');
    redirect(BASE_URL . '/index.php');
}

// UPDATE: tambah jumlah dilihat (sekali per sesi per informasi)
if (empty($_SESSION['dilihat'][$id])) {
    $db->execute("UPDATE informasi SET dilihat = dilihat + 1 WHERE id = ?", [$id]);
    $_SESSION['dilihat'][$id] = true;
    $d['dilihat']++;
}

$terkait = $db->getAll(
    "SELECT id, judul, created_at FROM informasi WHERE kategori_id = ? AND id <> ? ORDER BY created_at DESC LIMIT 3",
    [$d['kategori_id'], $id]
);

$judul = $d['judul'];
include __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-lg-8">
        <a href="index.php" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali</a>
        <article class="card border-0 shadow-sm mt-2">
            <?php if (!empty($d['gambar'])): ?>
                <img src="<?= e(url_gambar($d['gambar'])) ?>" class="card-img-top" alt="<?= e($d['judul']) ?>"
                     style="max-height:420px;object-fit:cover">
            <?php endif; ?>
            <div class="card-body p-4">
                <div class="mb-2">
                    <span class="badge text-bg-success"><?= e($d['kategori']) ?></span>
                    <?php if ($d['penting']): ?><span class="badge text-bg-danger">Penting</span><?php endif; ?>
                </div>
                <h2><?= e($d['judul']) ?></h2>
                <p class="text-muted small">
                    <i class="bi bi-calendar3"></i> <?= e(tanggal_id($d['created_at'])) ?>
                    &nbsp;&middot;&nbsp; <i class="bi bi-eye"></i> <?= (int)$d['dilihat'] ?> kali dilihat
                </p>
                <hr>
                <div class="isi-info"><?= e($d['isi']) ?></div>
            </div>
        </article>
    </div>
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Informasi Terkait</div>
            <ul class="list-group list-group-flush">
                <?php if (!$terkait): ?><li class="list-group-item text-muted small">Tidak ada.</li><?php endif; ?>
                <?php foreach ($terkait as $t): ?>
                    <li class="list-group-item">
                        <a href="detail.php?id=<?= (int)$t['id'] ?>" class="text-decoration-none"><?= e($t['judul']) ?></a>
                        <div class="small text-muted"><?= e(tanggal_id($t['created_at'])) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
