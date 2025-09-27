<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Selamat Datang, <?= esc($currentUser->nama_lengkap) ?>!</h1>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Jadwal Pelajaran Hari Ini (<?= date('l, d F Y') ?>)</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($jadwal_hari_ini)) : ?>
                        <div class="alert alert-info">Tidak ada jadwal pelajaran untuk hari ini.</div>
                    <?php else : ?>
                        <div class="list-group">
                            <?php foreach ($jadwal_hari_ini as $jadwal) : ?>
                                <div class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1"><?= esc($jadwal['nama_mapel']) ?></h5>
                                        <small><?= esc(date('H:i', strtotime($jadwal['jam_mulai']))) ?> - <?= esc(date('H:i', strtotime($jadwal['jam_selesai']))) ?></small>
                                    </div>
                                    <p class="mb-1">Guru: <?= esc($jadwal['nama_guru']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Ujian Aktif Saat Ini</h6>
                </div>
                <div class="card-body">
                     <?php if (empty($jadwal_ujian)) : ?>
                        <div class="alert alert-secondary">Tidak ada ujian yang aktif saat ini.</div>
                    <?php else : ?>
                        <div class="list-group">
                            <?php foreach ($jadwal_ujian as $ujian) : ?>
                                <a href="<?= site_url('ujian') ?>" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1"><?= esc($ujian['nama_ujian']) ?></h5>
                                    </div>
                                    <p class="mb-1">Durasi: <?= esc($ujian['durasi_menit']) ?> menit</p>
                                    <small>Klik untuk menuju halaman ujian.</small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>