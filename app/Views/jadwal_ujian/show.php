<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($jadwal['nama_ujian']) ?></h1>
        <a href="<?= site_url('jadwalujian') ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-header">Detail Ujian</div>
        <div class="card-body">
            <p><strong>Waktu:</strong> <?= date('d M Y, H:i', strtotime($jadwal['waktu_mulai'])) ?> - <?= date('H:i', strtotime($jadwal['waktu_selesai'])) ?></p>
            <p><strong>Durasi:</strong> <?= $jadwal['durasi_menit'] ?> Menit</p>
            <p><strong>Token:</strong> <span class="badge badge-lg badge-success"><?= $jadwal['token'] ?></span></p>
            <hr>
            <h6>Kelas Peserta:</h6>
            <ul>
                <?php foreach ($peserta as $p) : ?>
                    <li><?= esc($p['nama_kelas']) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>