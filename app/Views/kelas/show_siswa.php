<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Daftar Siswa</h1>
    <p class="mb-4">Kelas: <strong><?= esc($kelas['nama_kelas']) ?></strong></p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($siswa as $s) : ?>
                            <?php
                            // Ambil nama lengkap dari tabel users (asumsi relasi sudah ada)
                            $userModel = new \App\Models\UserModel();
                            $user = $userModel->find($s['id_user']);
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($s['nis']) ?></td>
                                <td><?= esc($user['nama_lengkap']) ?></td>
                                <td><?= esc($s['jenis_kelamin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
             <a href="<?= site_url('kelas') ?>" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>