<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('jadwalujian/new') ?>" class="btn btn-primary">Buat Jadwal Ujian Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ujian</th>
                            <th>Grup Soal (Mapel)</th>
                            <th>Waktu Mulai</th>
                            <th>Durasi</th>
                            <th>Token</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($jadwal as $j) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($j['nama_ujian']) ?></td>
                                <td><?= esc($j['nama_grup']) ?> (<?= esc($j['nama_mapel']) ?>)</td>
                                <td><?= esc(date('d M Y, H:i', strtotime($j['waktu_mulai']))) ?></td>
                                <td><?= esc($j['durasi_menit']) ?> Menit</td>
                                <td><span class="badge badge-lg badge-success"><?= esc($j['token']) ?></span></td>
                                <td> <a href="<?= site_url('jadwalujian/' . $j['id']) ?>" class="btn btn-info btn-sm">Peserta</a>
                                    <a href="<?= site_url('jadwalujian/' . $j['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url('jadwalujian/' . $j['id']) ?>" method="post" class="d-inline form-delete">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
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