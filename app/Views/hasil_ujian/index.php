<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ujian</th>
                            <th>Mata Pelajaran</th>
                            <th>Waktu Pelaksanaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($jadwal as $j) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($j['nama_ujian']) ?></td>
                                <td><?= esc($j['nama_mapel']) ?></td>
                                <td><?= esc(date('d M Y, H:i', strtotime($j['waktu_mulai']))) ?></td>
                                <td>
                                    <a href="<?= site_url('hasilujian/' . $j['id']) ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Hasil
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>