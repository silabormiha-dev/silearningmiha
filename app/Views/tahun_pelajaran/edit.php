<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('tahunpelajaran/' . $tahun['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT"> <div class="form-group">
                    <label for="tahun">Tahun Pelajaran</label>
                    <input type="text" class="form-control" id="tahun" name="tahun" value="<?= esc($tahun['tahun']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="semester">Semester</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="Ganjil" <?= ($tahun['semester'] == 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
                        <option value="Genap" <?= ($tahun['semester'] == 'Genap') ? 'selected' : '' ?>>Genap</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="Aktif" <?= ($tahun['status'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                        <option value="Tidak Aktif" <?= ($tahun['status'] == 'Tidak Aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= site_url('tahunpelajaran') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>