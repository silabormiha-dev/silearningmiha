<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($tugas['judul_tugas']) ?></h1>
        <a href="<?= site_url('tugassiswa') ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Kembali ke Daftar Tugas
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Detail Tugas</h6></div>
                <div class="card-body">
                    <p><strong>Mata Pelajaran:</strong> <?= esc($tugas['nama_mapel']) ?></p>
                    <p><strong>Guru:</strong> <?= esc($tugas['nama_guru']) ?></p>
                    <p><strong>Tenggat:</strong> <?= esc(date('d F Y, H:i', strtotime($tugas['tgl_selesai']))) ?> WIB</p>
                    <hr>
                    <h6>Deskripsi:</h6>
                    <div><?= $tugas['deskripsi'] ?></div>
                    <?php if (!empty($tugas['file_tugas'])) : ?>
                        <a href="<?= site_url('download/tugas/' . $tugas['id']) ?>" class="btn btn-success mt-3" target="_blank">
                            <i class="fas fa-download fa-sm"></i> Unduh File Lampiran
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Status Pengerjaan</h6></div>
                <div class="card-body">
                    <?php if ($jawaban) : // Jika siswa sudah mengumpulkan ?>
                        <div class="alert alert-success">
                            <h5 class="alert-heading">Tugas Sudah Dikumpulkan!</h5>
                            <p>Anda mengumpulkan pada: <?= esc(date('d M Y, H:i', strtotime($jawaban['tgl_submit']))) ?></p>
                            <hr>
                            <p><strong>File Jawaban Anda:</strong> 
                                <a href="<?= base_url('uploads/jawaban_tugas/' . $jawaban['file_jawaban']) ?>" target="_blank">Lihat File</a>
                            </p>
                            <p><strong>Nilai:</strong> 
                                <?= ($jawaban['status_penilaian'] == 'sudah_dinilai') ? '<span class="badge badge-success h4">' . $jawaban['nilai'] . '</span>' : '<span class="badge badge-secondary">Belum Dinilai</span>' ?>
                            </p>
                        </div>
                    <?php else : // Jika siswa belum mengumpulkan ?>
                        <form action="<?= site_url('tugassiswa/' . $tugas['id'] . '/kumpulkan') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="file_jawaban">Unggah File Jawaban</label>
                                <input type="file" class="form-control-file" name="file_jawaban" id="file_jawaban" required>
                                <small class="form-text text-muted">Format yang diizinkan: PDF, DOC, DOCX, JPG, PNG.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Kumpulkan Jawaban</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>