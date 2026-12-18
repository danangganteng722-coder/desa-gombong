<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/upload.php';
require_admin();

$id     = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$errors = [];
$row    = ['id' => 0, 'kategori_id' => 0, 'judul' => '', 'isi' => '', 'penting' => 0, 'gambar' => null];

if ($id > 0) {
    $ada = $db->getOne("SELECT * FROM informasi WHERE id = ?", [$id]);
    if (!$ada) {
        flash('danger', 'Data tidak ditemukan.');
        redirect(BASE_URL . '/admin/index.php');
    }
    $row = $ada;
}
$kategori   = $db->getAll("SELECT * FROM kategori ORDER BY nama");
$gambarLama = $row['gambar'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $row['kategori_id'] = (int)($_POST['kategori_id'] ?? 0);
    $row['judul']       = trim($_POST['judul'] ?? '');
    $row['isi']         = trim($_POST['isi'] ?? '');
    $row['penting']     = isset($_POST['penting']) ? 1 : 0;

    if (!$db->getOne("SELECT id FROM kategori WHERE id = ?", [$row['kategori_id']])) $errors[] = 'Pilih kategori yang valid.';
    if ($row['judul'] === '' || mb_strlen($row['judul']) > 150) $errors[] = 'Judul wajib diisi (maks. 150 karakter).';
    if (mb_strlen($row['isi']) < 10) $errors[] = 'Isi informasi minimal 10 karakter.';

    // Gambar: simpan file baru (jika ada), atau hapus gambar lama jika dicentang
    $gambarBaru = null;
    if (!$errors) {
        $gambarBaru = simpan_gambar($_FILES['gambar'] ?? null, $errUpload);
        if ($errUpload) $errors[] = $errUpload;
    }

    if (!$errors) {
        $gambarAkhir = $gambarLama;
        if ($gambarBaru) {
            $gambarAkhir = $gambarBaru;
        } elseif (isset($_POST['hapus_gambar'])) {
            $gambarAkhir = null;
        }

        if ($id > 0) {
            // UPDATE
            $db->execute(
                "UPDATE informasi SET kategori_id = ?, judul = ?, isi = ?, gambar = ?, penting = ? WHERE id = ?",
                [$row['kategori_id'], $row['judul'], $row['isi'], $gambarAkhir, $row['penting'], $id]
            );
            if ($gambarLama && $gambarLama !== $gambarAkhir) hapus_gambar($gambarLama);
            flash('success', 'Informasi berhasil diperbarui.');
        } else {
            // CREATE
            $db->insert(
                "INSERT INTO informasi (kategori_id, judul, isi, gambar, penting) VALUES (?, ?, ?, ?, ?)",
                [$row['kategori_id'], $row['judul'], $row['isi'], $gambarAkhir, $row['penting']]
            );
            flash('success', 'Informasi berhasil ditambahkan.');
        }
        redirect(BASE_URL . '/admin/index.php');
    }
}

$judul = $id ? 'Edit Informasi' : 'Tambah Informasi';
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white"><?= e($judul) ?></div>
            <div class="card-body p-4">
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><ul class="mb-0 ps-3">
                        <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$id ?>">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" id="judulInput" class="form-control" maxlength="150" data-counter="hitungJudul" value="<?= e($row['judul']) ?>" required>
                        <div class="form-text text-end" id="hitungJudul"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int)$k['id'] ?>" <?= (int)$row['kategori_id'] === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Informasi</label>
                        <textarea name="isi" rows="8" class="form-control" required><?= e($row['isi']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto / Gambar <span class="text-muted small">(opsional, JPG/PNG/WEBP, maks. 2 MB)</span></label>
                        <?php if ($gambarLama): ?>
                            <div class="mb-2">
                                <img src="<?= e(url_gambar($gambarLama)) ?>" alt="" class="rounded border" style="max-height:140px">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="hapus_gambar" id="hapusGambar">
                                    <label class="form-check-label small" for="hapusGambar">Hapus gambar ini</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="gambar" id="inputGambar" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <img id="previewGambar" alt="" class="rounded border mt-2 d-none" style="max-height:140px">
                        <div class="form-text"><?= $gambarLama ? 'Pilih file baru untuk mengganti gambar.' : 'Kosongkan jika tidak ada gambar.' ?></div>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="penting" id="penting" <?= $row['penting'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="penting">Tandai sebagai informasi penting (tampil paling atas)</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success">Simpan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
