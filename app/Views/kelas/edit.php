<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('kelas/' . $kelas['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="<?= esc($kelas['nama_kelas']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="tingkat">Tingkat</label>
                    <input type="number" class="form-control" id="tingkat" name="tingkat" value="<?= esc($kelas['tingkat']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="id_wali_kelas">Wali Kelas</label>
                    <select class="form-control" name="id_wali_kelas" id="id_wali_kelas" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach ($guru as $g) : ?>
                            <option value="<?= $g['id'] ?>" <?= ($g['id'] == $kelas['id_wali_kelas']) ? 'selected' : '' ?>>
                                <?= esc($g['nama_lengkap']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_tahun_pelajaran">Tahun Pelajaran</label>
                    <select class="form-control" name="id_tahun_pelajaran" id="id_tahun_pelajaran" required>
                        <option value="">-- Pilih Tahun Pelajaran --</option>
                        <?php foreach ($tahun_pelajaran as $tp) : ?>
                            <option value="<?= $tp['id'] ?>" <?= ($tp['id'] == $kelas['id_tahun_pelajaran']) ? 'selected' : '' ?>>
                                <?= esc($tp['tahun']) ?> (<?= esc($tp['semester']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= site_url('kelas') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>