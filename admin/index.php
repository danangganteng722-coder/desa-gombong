<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/upload.php';
require_admin();

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['aksi'] ?? '') === 'hapus') {
        $hid  = (int)($_POST['id'] ?? 0);
        $lama = $db->getOne("SELECT gambar FROM informasi WHERE id = ?", [$hid]);
        $n = $db->execute("DELETE FROM informasi WHERE id = ?", [$hid]);
        if ($n && $lama) hapus_gambar($lama['gambar']);
        flash($n ? 'success' : 'danger', $n ? 'Informasi dihapus.' : 'Data tidak ditemukan.');
    }
    redirect(BASE_URL . '/admin/index.php');
}

$stat = $db->getOne(
    "SELECT (SELECT COUNT(*) FROM informasi) AS total,
            (SELECT COUNT(*) FROM informasi WHERE penting = 1) AS penting,
            (SELECT COUNT(*) FROM kategori) AS kategori,
            (SELECT COALESCE(SUM(dilihat),0) FROM informasi) AS dilihat"
);

// READ
$data = $db->getAll(
    "SELECT i.*, k.nama AS kategori FROM informasi i JOIN kategori k ON k.id = i.kategori_id
      ORDER BY i.created_at DESC"
);

$judul = 'Kelola Informasi';
include __DIR__ . '/../includes/header.php';
?>
<div class="row g-3 mb-4">
    <?php foreach ([['Total Informasi', $stat['total'], 'bi-journal-text', 'primary'],
                    ['Informasi Penting', $stat['penting'], 'bi-pin-angle', 'danger'],
                    ['Kategori', $stat['kategori'], 'bi-tags', 'success'],
                    ['Total Dilihat', $stat['dilihat'], 'bi-eye', 'info']] as $c): ?>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm"><div class="card-body d-flex align-items-center">
            <i class="bi <?= $c[2] ?> fs-1 text-<?= $c[3] ?> me-3"></i>
            <div><div class="text-muted small"><?= $c[0] ?></div><div class="fs-4 fw-bold"><?= (int)$c[1] ?></div></div>
        </div></div></div>
    <?php endforeach; ?>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Daftar Informasi</h4>
    <div class="d-flex gap-2">
        <input type="search" id="cariTabel" class="form-control" placeholder="Filter tabel...">
        <a href="form.php" class="btn btn-success text-nowrap"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>

<div class="table-responsive shadow-sm">
    <table class="table table-hover align-middle mb-0" id="tabelData">
        <thead class="table-light"><tr><th>#</th><th>Foto</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Dilihat</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (!$data): ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
        <?php foreach ($data as $i => $d): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?php if (!empty($d['gambar'])): ?>
                        <img src="<?= e(url_gambar($d['gambar'])) ?>" alt="" width="56" height="40" class="rounded" style="object-fit:cover">
                    <?php else: ?><span class="text-muted small">-</span><?php endif; ?></td>
                <td><?= e($d['judul']) ?> <?php if ($d['penting']): ?><span class="badge text-bg-danger">Penting</span><?php endif; ?></td>
                <td><?= e($d['kategori']) ?></td>
                <td><?= e(tanggal_id($d['created_at'])) ?></td>
                <td><?= (int)$d['dilihat'] ?></td>
                <td class="text-end text-nowrap">
                    <a href="../detail.php?id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                    <a href="form.php?id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="post" class="d-inline" data-confirm="Hapus informasi ini?">
                        <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
