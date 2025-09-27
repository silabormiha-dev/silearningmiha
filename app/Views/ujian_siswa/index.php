<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger" role="alert">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($jadwal_ujian)) : ?>
        <div class="alert alert-info">Tidak ada jadwal ujian yang aktif untuk kelas Anda saat ini.</div>
    <?php else : ?>
        <div class="row">
            <?php foreach ($jadwal_ujian as $ujian) : ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary"><?= esc($ujian['nama_ujian']) ?></h6>
                            <small><?= esc($ujian['nama_mapel']) ?></small>
                        </div>
                        <div class="card-body">
                            <p><strong>Waktu Berakhir:</strong> <?= date('d M Y, H:i', strtotime($ujian['waktu_selesai'])) ?> WIB</p>
                            <p><strong>Durasi:</strong> <?= $ujian['durasi_menit'] ?> Menit</p>
                            
                            <form action="<?= site_url('ujian/mulai') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_ujian_jadwal" value="<?= $ujian['id'] ?>">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="token" placeholder="Masukkan Token Ujian" required>
                                </div>
                                <button type="submit" class="btn btn-success">Mulai Kerjakan</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>