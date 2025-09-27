<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('grupsoal/new') ?>" class="btn btn-primary">Buat Grup Soal Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Grup Soal</th>
                            <th>Mata Pelajaran</th>
                            <?php if ($currentUser->role === 'admin') : ?>
                                <th>Guru Pembuat</th>
                            <?php endif; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($grup_soal as $gs) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($gs['nama_grup']) ?></td>
                                <td><?= esc($gs['nama_mapel']) ?></td>
                                <?php if ($currentUser->role === 'admin') : ?>
                                    <td><?= esc($gs['nama_guru']) ?></td>
                                <?php endif; ?>
                                <td>
                                    <a href="<?= site_url('grupsoal/' . $gs['id'] . '/soal') ?>" class="btn btn-success btn-sm">Kelola Soal</a>
                                    
                                    <?php if ($currentUser->role === 'admin' || $currentUser->user_id == $gs['id_user']) : ?>
                                        <a href="<?= site_url('grupsoal/' . $gs['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= site_url('grupsoal/' . $gs['id']) ?>" method="post" class="d-inline form-delete">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    <?php endif; ?>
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