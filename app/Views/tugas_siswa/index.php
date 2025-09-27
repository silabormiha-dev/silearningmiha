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
                            <th>Mata Pelajaran</th>
                            <th>Judul Tugas</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($tugas as $t) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($t['nama_mapel']) ?></td>
                                <td><?= esc($t['judul_tugas']) ?></td>
                                <td><?= esc(date('d M Y, H:i', strtotime($t['tgl_selesai']))) ?></td>
                                <td>
                                    <?php if (in_array($t['id'], $tugas_dikerjakan_ids)) : ?>
                                        <span class="badge badge-success">Sudah Dikumpulkan</span>
                                    <?php else : ?>
                                        <span class="badge badge-warning">Belum Dikumpulkan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= site_url('tugassiswa/' . $t['id']) ?>" class="btn btn-info btn-sm">Lihat Detail</a>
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