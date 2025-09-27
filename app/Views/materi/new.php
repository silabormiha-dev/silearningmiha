<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('materi') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="id_jadwal">Pilih Jadwal Mengajar</label>
                    <select class="form-control" name="id_jadwal" id="id_jadwal" required>
                        <option value="">-- Pilih Kelas, Mapel, dan Hari --</option>
                        <?php foreach ($jadwal as $j) : ?>
                            <option value="<?= $j['id'] ?>">
                                <?= esc($j['nama_kelas']) ?> - <?= esc($j['nama_mapel']) ?> (<?= esc($j['hari']) ?>, <?= esc(date('H:i', strtotime($j['jam_mulai']))) ?>)
                                <?php if ($currentUser->role === 'admin') : ?>
                                    (<?= esc($j['nama_guru']) ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <hr>
                <div class="form-group">
                    <label for="judul_materi">Judul Materi</label>
                    <input type="text" class="form-control" id="judul_materi" name="judul_materi" required>
                </div>
                <div class="form-group">
                    <label for="konten">Deskripsi / Konten Teks</label>
                    <textarea class="form-control" name="konten" id="konten" rows="5"></textarea>
                </div>
                <div class="form-group">
                    <label for="file_materi">Unggah File (Opsional)</label>
                    <input type="file" class="form-control-file" id="file_materi" name="file_materi">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('materi') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>