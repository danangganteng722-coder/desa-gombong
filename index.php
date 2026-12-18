<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/upload.php';

$q        = trim($_GET['q'] ?? '');
$kat      = (int)($_GET['kategori'] ?? 0);
$halaman  = max(1, (int)($_GET['hal'] ?? 1));

$where  = [];
$params = [];
if ($q !== '') {
    $where[]  = "(i.judul LIKE ? OR i.isi LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($kat > 0) {
    $where[]  = "i.kategori_id = ?";
    $params[] = $kat;
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total      = (int)$db->getOne("SELECT COUNT(*) AS c FROM informasi i $w", $params)['c'];
$jmlHalaman = max(1, (int)ceil($total / PER_HALAMAN));
$halaman    = min($halaman, $jmlHalaman);
$offset     = ($halaman - 1) * PER_HALAMAN;

// LIMIT/OFFSET sudah berupa integer hasil casting, aman disisipkan langsung
$data = $db->getAll(
    "SELECT i.*, k.nama AS kategori
       FROM informasi i JOIN kategori k ON k.id = i.kategori_id
       $w
      ORDER BY i.penting DESC, i.created_at DESC
      LIMIT " . PER_HALAMAN . " OFFSET $offset",
    $params
);
$kategori = $db->getAll("SELECT * FROM kategori ORDER BY nama");

function url_hal($h, $q, $kat) {
    return '?' . http_build_query(['q' => $q, 'kategori' => $kat ?: '', 'hal' => $h]);
}

$judul = 'Beranda';
include __DIR__ . '/includes/header.php';
?>
<section class="hero p-5 mb-4 text-center">
    <h1 class="display-6 fw-bold">Selamat Datang di Desa Gombong</h1>
    <p class="lead mb-4">Kecamatan Belik, Kabupaten Pemalang, Jawa Tengah. Pengumuman, berita, dan layanan desa di satu tempat.</p>
    <form class="row g-2 justify-content-center" method="get">
        <div class="col-md-5"><input type="text" name="q" class="form-control form-control-lg" placeholder="Cari informasi..." value="<?= e($q) ?>"></div>
        <div class="col-md-3">
            <select name="kategori" class="form-select form-select-lg">
                <option value="0">Semua kategori</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int)$k['id'] ?>" <?= $kat === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-light btn-lg fw-semibold"><i class="bi bi-search"></i> Cari</button></div>
    </form>
</section>

<?php if ($q !== '' || $kat > 0): ?>
    <p class="text-muted">Ditemukan <strong><?= $total ?></strong> informasi. <a href="index.php">Reset</a></p>
<?php endif; ?>

<div class="row g-4">
    <?php if (!$data): ?>
        <div class="col-12"><div class="alert alert-info">Belum ada informasi yang sesuai.</div></div>
    <?php endif; ?>
    <?php foreach ($data as $d): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-info h-100 border-0 shadow-sm">
                <?php if (!empty($d['gambar'])): ?>
                    <a href="detail.php?id=<?= (int)$d['id'] ?>">
                        <img src="<?= e(url_gambar($d['gambar'])) ?>" class="card-img-top" alt="<?= e($d['judul']) ?>"
                             style="height:180px;object-fit:cover" loading="lazy">
                    </a>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge text-bg-success"><?= e($d['kategori']) ?></span>
                        <?php if ($d['penting']): ?><span class="badge text-bg-danger"><i class="bi bi-pin-angle"></i> Penting</span><?php endif; ?>
                    </div>
                    <h5 class="card-title"><?= e($d['judul']) ?></h5>
                    <p class="card-text text-muted small flex-grow-1"><?= e(ringkas($d['isi'])) ?></p>
                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-calendar3"></i> <?= e(tanggal_id($d['created_at'])) ?></span>
                        <a href="detail.php?id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-success">Baca</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($jmlHalaman > 1): ?>
<nav class="mt-4"><ul class="pagination justify-content-center">
    <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= url_hal($halaman - 1, $q, $kat) ?>">&laquo;</a></li>
    <?php for ($p = 1; $p <= $jmlHalaman; $p++): ?>
        <li class="page-item <?= $p === $halaman ? 'active' : '' ?>"><a class="page-link" href="<?= url_hal($p, $q, $kat) ?>"><?= $p ?></a></li>
    <?php endfor; ?>
    <li class="page-item <?= $halaman >= $jmlHalaman ? 'disabled' : '' ?>"><a class="page-link" href="<?= url_hal($halaman + 1, $q, $kat) ?>">&raquo;</a></li>
</ul></nav>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
