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
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($guru as $g) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($g['nama_lengkap']) ?></td>
                                <td><?= esc($g['nip']) ?></td>
                                <td>
                                    <a href="<?= site_url('gurumapel/' . $g['id'] . '/edit') ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cogs"></i> Atur Mata Pelajaran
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