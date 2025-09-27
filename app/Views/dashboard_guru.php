<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Selamat Datang, <?= esc($currentUser->nama_lengkap) ?>!</h1>
    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kelas yang Diampu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_kelas_diampu ?></div>
                        </div>
                        <div class="col-auto"><i class="fas fa-school fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Mapel yang Diampu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_mapel_diampu ?></div>
                        </div>
                        <div class="col-auto"><i class="fas fa-book fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Jadwal Mengajar Hari Ini (<?= date('l, d F Y') ?>)</h6></div>
        <div class="card-body">
            <?php if (empty($jadwal_hari_ini)) : ?>
                <div class="alert alert-info">Tidak ada jadwal mengajar untuk hari ini.</div>
            <?php else : ?>
                <div class="list-group">
                    <?php foreach ($jadwal_hari_ini as $jadwal) : ?>
                        <div class="list-group-item"><div class="d-flex w-100 justify-content-between"><h5 class="mb-1"><?= esc($jadwal['nama_mapel']) ?></h5><small><?= esc(date('H:i', strtotime($jadwal['jam_mulai']))) ?> - <?= esc(date('H:i', strtotime($jadwal['jam_selesai']))) ?></small></div><p class="mb-1">Kelas: <?= esc($jadwal['nama_kelas']) ?></p></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>