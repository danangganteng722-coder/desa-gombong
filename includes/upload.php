<?php
// Fungsi upload gambar informasi

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('UPLOAD_MAX', 2 * 1024 * 1024); // 2 MB

/** URL publik sebuah gambar (atau null) */
function url_gambar($nama)
{
    return $nama ? BASE_URL . '/uploads/' . rawurlencode($nama) : null;
}

/**
 * Simpan gambar dari $_FILES['gambar'].
 * Mengembalikan nama file baru, atau null jika tidak ada file / gagal ($error terisi jika gagal).
 */
function simpan_gambar($file, &$error)
{
    $error = '';
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null; // tidak upload apa-apa
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE)
            ? 'Ukuran gambar terlalu besar (maksimal 2 MB).'
            : 'Upload gambar gagal. Coba lagi.';
        return null;
    }
    if ($file['size'] > UPLOAD_MAX) {
        $error = 'Ukuran gambar terlalu besar (maksimal 2 MB).';
        return null;
    }

    // Cek isi file benar-benar gambar (bukan sekadar ekstensi)
    $info = @getimagesize($file['tmp_name']);
    $tipe = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($tipe[$info[2]])) {
        $error = 'File harus berupa gambar JPG, PNG, atau WEBP.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) {
        $error = 'Folder uploads tidak dapat dibuat.';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $tipe[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $nama)) {
        $error = 'Gambar gagal disimpan. Periksa izin folder uploads.';
        return null;
    }
    return $nama;
}

/** Hapus file gambar dari folder uploads */
function hapus_gambar($nama)
{
    if (!$nama) return;
    $path = UPLOAD_DIR . basename($nama);
    if (is_file($path)) @unlink($path);
}
