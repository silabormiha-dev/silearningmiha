<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('materi/' . $materi['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-group">
                    <label for="id_jadwal">Jadwal Mengajar</label>
                    <select class="form-control" name="id_jadwal" id="id_jadwal" required>
                        <option value="">-- Pilih Jadwal --</option>
                        <?php
                        $id_jadwal_terpilih = null;
                        foreach ($jadwal as $j) {
                            if ($j['id_kelas'] == $materi['id_kelas'] && $j['id_mapel'] == $materi['id_mapel'] && $j['id_guru'] == $materi['id_guru']) {
                                $id_jadwal_terpilih = $j['id'];
                            }
                        }
                        ?>
                        <?php foreach ($jadwal as $j) : ?>
                            <option value="<?= $j['id'] ?>" <?= ($j['id'] == $id_jadwal_terpilih) ? 'selected' : '' ?>>
                                <?= esc($j['nama_kelas']) ?> - <?= esc($j['nama_mapel']) ?> (<?= esc($j['hari']) ?>, <?= esc(date('H:i', strtotime($j['jam_mulai']))) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <hr>
                <div class="form-group">
                    <label for="judul_materi">Judul Materi</label>
                    <input type="text" class="form-control" id="judul_materi" name="judul_materi" value="<?= esc($materi['judul_materi']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="konten">Deskripsi</label>
                    <textarea class="form-control" name="konten" id="konten" rows="5"><?= esc($materi['konten']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="file_materi">Ganti File</label>
                    <input type="file" class="form-control-file" id="file_materi" name="file_materi">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= site_url('materi') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>