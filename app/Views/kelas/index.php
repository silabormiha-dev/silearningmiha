<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('kelas/new') ?>" class="btn btn-primary">Tambah Data Kelas</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th class="text-center">Nama Kelas</th>
                            <th class="text-center">Tingkat</th>
                            <th class="text-center">Wali Kelas</th>
                            <th class="text-center">Tahun Pelajaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($kelas as $k) : ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center"><?= esc($k['nama_kelas']) ?></td>
                                <td class="text-center"><?= esc($k['tingkat']) ?></td>
                                <td class="text-center"><?= esc($k['nama_wali_kelas']) ?></td>
                                <td class="text-center"><?= esc($k['tahun']) ?> (<?= esc($k['semester']) ?>)</td>
                                <td class="text-center">
                                    <a href="<?= site_url('kelas/' . $k['id'] . '/siswa') ?>" class="btn btn-info btn-sm">Lihat Siswa</a>
                                    <a href="<?= site_url('kelas/' . $k['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url('kelas/' . $k['id']) ?>" method="post" class="d-inline form-delete">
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