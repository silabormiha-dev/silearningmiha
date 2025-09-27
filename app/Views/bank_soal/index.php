<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= site_url('grupsoal') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Grup Soal
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal/new') ?>" class="btn btn-primary">Tambah Soal Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Jenis Soal</th>
                            <th>Soal</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($soal as $s) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc(ucwords(str_replace('_', ' ', $s['jenis_soal']))) ?></td>
                                <td><?= $s['soal'] // Mengizinkan HTML agar format dari editor tampil ?></td>
                                <td>
                                    <a href="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal/' . $s['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal/' . $s['id']) ?>" method="post" class="d-inline form-delete">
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