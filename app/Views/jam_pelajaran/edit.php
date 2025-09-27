<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Jam Pelajaran</h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Data Jam Pelajaran</h6>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('jampelajaran/' . $jam['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PUT">
                        
                        <div class="form-group">
                            <label for="nama_jam">Nama/Urutan Jam</label>
                            <input type="text" class="form-control" name="nama_jam" 
                                   value="<?= old('nama_jam', $jam['nama_jam']) ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input type="time" class="form-control" name="jam_mulai" 
                                   value="<?= old('jam_mulai', $jam['jam_mulai']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input type="time" class="form-control" name="jam_selesai" 
                                   value="<?= old('jam_selesai', $jam['jam_selesai']) ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= site_url('jampelajaran') ?>" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>