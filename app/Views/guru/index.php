<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('guru/new') ?>" class="btn btn-primary">Tambah Data Guru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th class="text-center">Foto</th>
                            <th class="text-center">Nama Lengkap</th>
                            <th class="text-center">Jabatan</th>
                            <th class="text-center">NIP</th>
                            <th class="text-center">Username</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($guru as $g) : ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center">
                                    <img src="<?= base_url('uploads/profil/' . esc($g['foto_profil'])) ?>" alt="Foto Profil" class="img-thumbnail" width="50">
                                </td>
                                <td class="text-center"><?= esc($g['nama_lengkap']) ?></td>
                                <td class="text-center"><?= esc($g['jabatan']) ?></td>
                                <td class="text-center"><?= esc($g['nip']) ?></td>
                                <td class="text-center"><?= esc($g['username']) ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('guru/' . $g['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url('guru/' . $g['id']) ?>" method="post" class="d-inline form-delete">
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