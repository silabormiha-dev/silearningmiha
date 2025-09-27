<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Jam Pelajaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama/Urutan Jam</th>
                                    <th>Waktu</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($jam_pelajaran as $jp) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($jp['nama_jam']) ?></td>
                                        <td><?= esc(date('H:i', strtotime($jp['jam_mulai']))) ?> - <?= esc(date('H:i', strtotime($jp['jam_selesai']))) ?></td>
                                        <td>
                                            <!-- Tombol Edit -->
                                            <a href="<?= site_url('jampelajaran/' . $jp['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <!-- Tombol Hapus -->
                                            <form action="<?= site_url('jampelajaran/' . $jp['id']) ?>" method="post" class="d-inline form-delete">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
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
        
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tambah Jam Pelajaran</h6>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('jampelajaran') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="nama_jam">Nama/Urutan Jam</label>
                            <input type="text" class="form-control" name="nama_jam" placeholder="Contoh: Jam ke-1" required>
                        </div>
                        <div class="form-group">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input type="time" class="form-control" name="jam_mulai" required>
                        </div>
                        <div class="form-group">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input type="time" class="form-control" name="jam_selesai" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>