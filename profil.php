<?php
require_once __DIR__ . '/config.php';


$profil = [
    'Nama Desa'      => 'Gombong',
    'Kecamatan'      => 'Belik',
    'Kabupaten'      => 'Pemalang',
    'Provinsi'       => 'Jawa Tengah',
    'Kepala Desa'    => 'Hadyatun Nugroho Ningsih',
    'Luas Wilayah'   => '10,4341 km²',
    'Jumlah Penduduk' => '13.065 jiwa',
    'Jumlah Dusun'   => '5 dusun',
];

$visi  = 'menekankan terwujudnya daerah yang adil, makmur, agamis, dan ngangeni (aman), dengan dukungan ekonomi berbasis potensi lokal serta penguatan infrastruktur.';
$misi  = ['Penguatan infrastruktur pertanian & distribusi.', 'Pengembangan agropolitan & kelompok tani.', 'Menjaga keberlanjutan pasokan air bersih dan dukungan distribusi saat musim kemarau.'];

$jumlahInfo = (int)$db->getOne("SELECT COUNT(*) AS c FROM informasi")['c'];

$judul = 'Profil Desa';
include __DIR__ . '/includes/header.php';
?>
<h3 class="mb-4">Profil Desa Gombong</h3>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-info-circle"></i> Tentang Desa</div>
            <div class="card-body">
                <p class="mb-0">Desa Gombong merupakan salah satu desa yang berada di Kecamatan Belik,
                    Kabupaten Pemalang, Provinsi Jawa Tengah. Portal ini dibuat untuk menyampaikan pengumuman,
                    berita, kegiatan, dan layanan desa kepada seluruh warga secara terbuka dan mudah diakses.</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-bullseye"></i> Visi &amp; Misi</div>
            <div class="card-body">
                <h6>Visi</h6>
                <p><?= e($visi) ?></p>
                <h6>Misi</h6>
                <ol class="mb-0"><?php foreach ($misi as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ol>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-geo-alt"></i> Data Desa</div>
            <table class="table mb-0">
                <?php foreach ($profil as $k => $v): ?>
                    <tr><th class="w-50 fw-normal text-muted"><?= e($k) ?></th><td><?= e($v) ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
        <p class="small text-muted mt-3"><?= $jumlahInfo ?> informasi telah dipublikasikan di portal ini.</p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
