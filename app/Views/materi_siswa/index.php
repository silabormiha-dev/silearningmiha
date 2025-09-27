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
                            <th>Judul Materi</th>
                            <th>Guru</th>
                            <th>Tanggal Unggah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($materi as $m) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($m['nama_mapel']) ?></td>
                                <td><?= esc($m['judul_materi']) ?></td>
                                <td><?= esc($m['nama_guru']) ?></td>
                                <td><?= esc(date('d M Y', strtotime($m['created_at']))) ?></td>
                                <td>
                                    <a href="<?= site_url('materi/' . $m['id']) ?>" class="btn btn-info btn-sm">Lihat</a>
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