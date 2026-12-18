<?php
require_once __DIR__ . '/../config.php';
require_admin();

$errors = [];
$edit   = ['id' => 0, 'nama' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);

    if ($aksi === 'simpan') {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '' || mb_strlen($nama) > 50) $errors[] = 'Nama kategori wajib diisi (maks. 50 karakter).';

        if (!$errors) {
            $dobel = $db->getOne("SELECT id FROM kategori WHERE nama = ? AND id <> ?", [$nama, $id]);
            if ($dobel) $errors[] = 'Nama kategori sudah ada.';
        }
        if (!$errors) {
            if ($id > 0) {
                $db->execute("UPDATE kategori SET nama = ? WHERE id = ?", [$nama, $id]);   // UPDATE
                flash('success', 'Kategori diperbarui.');
            } else {
                $db->insert("INSERT INTO kategori (nama) VALUES (?)", [$nama]);            // CREATE
                flash('success', 'Kategori ditambahkan.');
            }
            redirect(BASE_URL . '/admin/kategori.php');
        }
        $edit = ['id' => $id, 'nama' => $nama];
    } elseif ($aksi === 'hapus') {
        try {
            $db->execute("DELETE FROM kategori WHERE id = ?", [$id]);                       // DELETE
            flash('success', 'Kategori dihapus.');
        } catch (PDOException $e) {
            flash('danger', 'Kategori tidak bisa dihapus karena masih dipakai oleh informasi.');
        }
        redirect(BASE_URL . '/admin/kategori.php');
    }
}

if (!$errors && isset($_GET['edit'])) {
    $r = $db->getOne("SELECT * FROM kategori WHERE id = ?", [(int)$_GET['edit']]);
    if ($r) $edit = $r;
}

// READ (dengan jumlah informasi per kategori)
$data = $db->getAll(
    "SELECT k.*, COUNT(i.id) AS jumlah FROM kategori k LEFT JOIN informasi i ON i.kategori_id = k.id
      GROUP BY k.id, k.nama ORDER BY k.nama"
);

$judul = 'Kategori';
include __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white"><?= $edit['id'] ? 'Edit Kategori' : 'Tambah Kategori' ?></div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger py-2"><ul class="mb-0 ps-3">
                        <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="simpan">
                    <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
                    <div class="mb-3"><label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama" class="form-control" maxlength="50" value="<?= e($edit['nama']) ?>" required></div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success flex-grow-1"><?= $edit['id'] ? 'Perbarui' : 'Simpan' ?></button>
                        <?php if ($edit['id']): ?><a href="kategori.php" class="btn btn-outline-secondary">Batal</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <h5>Daftar Kategori</h5>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Nama</th><th>Jumlah Informasi</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($data as $k): ?>
                    <tr>
                        <td><?= e($k['nama']) ?></td>
                        <td><?= (int)$k['jumlah'] ?></td>
                        <td class="text-end text-nowrap">
                            <a href="kategori.php?edit=<?= (int)$k['id'] ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-pencil"></i></a>
                            <form method="post" class="d-inline" data-confirm="Hapus kategori <?= e($k['nama']) ?>?">
                                <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
