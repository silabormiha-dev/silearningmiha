<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($tugas['judul_tugas']) ?></h1>
        <a href="<?= site_url('tugas') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar Tugas
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Detail Tugas</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Mata Pelajaran:</strong><br><?= esc($tugas['nama_mapel']) ?></p>
                    <p><strong>Kelas:</strong><br><?= esc($tugas['nama_kelas']) ?></p>
                    <p><strong>Guru Pemberi Tugas:</strong><br><?= esc($tugas['nama_guru']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Waktu Pengerjaan:</strong><br>
                        <?= esc(date('d M Y, H:i', strtotime($tugas['tgl_mulai']))) ?> s/d <?= esc(date('d M Y, H:i', strtotime($tugas['tgl_selesai']))) ?>
                    </p>
                    <?php if (!empty($tugas['file_tugas'])) : ?>
                        <p><strong>File Lampiran:</strong></p>
                        <a href="<?= site_url('download/tugas/' . $tugas['id']) ?>" class="btn btn-success" target="_blank">
                            <i class="fas fa-download fa-sm"></i> Unduh File Tugas
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <h5>Deskripsi Tugas:</h5>
            <div>
                <?= $tugas['deskripsi'] ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>