-- Database: db_desa_gombong
-- Import lewat phpMyAdmin (tab Import) atau: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS db_desa_gombong CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_desa_gombong;

DROP TABLE IF EXISTS informasi;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS admin;

CREATE TABLE admin (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama     VARCHAR(100) NOT NULL,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE informasi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT UNSIGNED NOT NULL,
    judul       VARCHAR(150) NOT NULL,
    isi         TEXT NOT NULL,
    penting     TINYINT(1) NOT NULL DEFAULT 0,
    dilihat     INT UNSIGNED NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_info_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT,
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- Admin awal: admin / admin123 (segera ganti setelah login)
INSERT INTO admin (nama, username, password) VALUES
('Admin Desa Gombong', 'admin', '$2y$10$B7kUVw7Vwo5EfltxB9qFvOI1KindmsoJFxegMDKbdpeWoZxwL6D6.');

INSERT INTO kategori (nama) VALUES ('Pengumuman'), ('Berita Desa'), ('Kegiatan'), ('Layanan Warga'), ('Potensi Desa');

-- DATA CONTOH: ganti / hapus lewat halaman admin sesuai informasi resmi desa.
INSERT INTO informasi (kategori_id, judul, isi, penting) VALUES
(1, 'Contoh: Pengumuman Kerja Bakti Warga', 'Ini adalah contoh pengumuman. Diharapkan seluruh warga Desa Gombong hadir pada kegiatan kerja bakti bersama. Waktu dan tempat dapat diubah oleh admin melalui halaman Kelola Informasi.', 1),
(4, 'Contoh: Syarat Pengurusan Surat Keterangan', 'Ini adalah contoh informasi layanan. Warga yang membutuhkan surat keterangan dapat datang ke kantor desa dengan membawa fotokopi KTP dan Kartu Keluarga. Admin dapat mengubah persyaratan sesuai ketentuan desa.', 1),
(3, 'Contoh: Kegiatan Posyandu dan Kesehatan Warga', 'Ini adalah contoh informasi kegiatan. Jadwal dan lokasi kegiatan dapat diperbarui oleh admin desa.', 0),
(5, 'Contoh: Potensi Pertanian dan UMKM Desa', 'Ini adalah contoh informasi potensi desa. Admin dapat menuliskan hasil pertanian, usaha kecil, dan potensi lain milik warga Desa Gombong.', 0),
(2, 'Contoh: Berita Pembangunan Desa', 'Ini adalah contoh berita desa. Admin dapat menulis perkembangan pembangunan, hasil musyawarah, dan kabar lain dari Desa Gombong.', 0);
