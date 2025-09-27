<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($materi['judul_materi']) ?></h1>
        <a href="<?= site_url('materi') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar Materi
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Informasi</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Mata Pelajaran:</strong><br><?= esc($materi['nama_mapel']) ?></p>
                    <p><strong>Kelas:</strong><br><?= esc($materi['nama_kelas']) ?></p>
                    <p><strong>Guru Pengunggah:</strong><br><?= esc($materi['nama_guru']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tanggal Unggah:</strong><br><?= esc(date('d F Y, H:i', strtotime($materi['created_at']))) ?> WIB</p>
                    <?php if (!empty($materi['file_materi'])) : ?>
                        <p><strong>File Lampiran:</strong></p>
                        <a href="<?= site_url('download/materi/' . $materi['id']) ?>" class="btn btn-success" target="_blank">
                            <i class="fas fa-download fa-sm"></i> Unduh File
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <h5>Deskripsi / Konten:</h5>
            <div>
                <?= $materi['konten'] // Tampilkan konten HTML jika ada, gunakan esc() jika hanya teks biasa ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>