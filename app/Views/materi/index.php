<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <?php if ($currentUser->role !== 'siswa') : ?>
            <div class="card-header py-3">
                <a href="<?= site_url('materi/new') ?>" class="btn btn-primary">Unggah Materi Baru</a>
            </div>
        <?php endif; ?>
        <div class="card-body">

            <?php if ($currentUser->role === 'admin') : ?>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="filter-mapel">Filter Mata Pelajaran</label>
                    <select id="filter-mapel" class="form-control">
                        <option value="">Semua Mapel</option>
                        <?php foreach($mapel_list as $mapel): ?>
                            <option value="<?= esc($mapel['nama_mapel']) ?>"><?= esc($mapel['nama_mapel']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filter-guru">Filter Guru</label>
                    <select id="filter-guru" class="form-control">
                        <option value="">Semua Guru</option>
                         <?php foreach($guru_list as $guru): ?>
                            <option value="<?= esc($guru['nama_lengkap']) ?>"><?= esc($guru['nama_lengkap']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <hr>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Materi</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <?php if ($currentUser->role === 'admin') : ?>
                                <th>Guru Pengunggah</th>
                            <?php endif; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($materi as $m) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($m['judul_materi']) ?></td>
                                <td><?= esc($m['nama_kelas']) ?></td>
                                <td><?= esc($m['nama_mapel']) ?></td>
                                <?php if ($currentUser->role === 'admin') : ?>
                                    <td><?= esc($m['nama_guru']) ?></td>
                                <?php endif; ?>
                                <td>
                                    <a href="<?= site_url('materi/' . $m['id']) ?>" class="btn btn-info btn-sm">Lihat</a>
                                    <?php if ($currentUser->role === 'admin' || $currentUser->user_id == $m['id_user']) : ?>
                                        <a href="<?= site_url('materi/' . $m['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= site_url('materi/' . $m['id']) ?>" method="post" class="d-inline form-delete">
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