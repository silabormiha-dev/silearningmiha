<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('tugas/' . $tugas['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-group">
                    <label for="id_jadwal">Jadwal Mengajar</label>
                    <select class="form-control" name="id_jadwal" id="id_jadwal" required>
                        <option value="">-- Pilih Jadwal --</option>
                        <?php
                        $id_jadwal_terpilih = null;
                        foreach ($jadwal as $j) {
                            if ($j['id_kelas'] == $tugas['id_kelas'] && $j['id_mapel'] == $tugas['id_mapel'] && $j['id_guru'] == $tugas['id_guru']) {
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
                    <label for="judul_tugas">Judul Tugas</label>
                    <input type="text" class="form-control" id="judul_tugas" name="judul_tugas" value="<?= esc($tugas['judul_tugas']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Tugas</label>
                    <textarea class="form-control" name="deskripsi" id="deskripsi" rows="5"><?= esc($tugas['deskripsi']) ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tgl_mulai">Tanggal Mulai</label>
                            <input type="datetime-local" class="form-control" id="tgl_mulai" name="tgl_mulai" value="<?= date('Y-m-d\TH:i', strtotime($tugas['tgl_mulai'])) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tgl_selesai">Tanggal Selesai (Tenggat)</label>
                            <input type="datetime-local" class="form-control" id="tgl_selesai" name="tgl_selesai" value="<?= date('Y-m-d\TH:i', strtotime($tugas['tgl_selesai'])) ?>" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="file_tugas">Ganti File (Opsional)</label>
                    <?php if (!empty($tugas['file_tugas'])) : ?>
                        <p>File saat ini: <a href="<?= base_url('uploads/tugas/' . $tugas['file_tugas']) ?>" target="_blank"><?= esc($tugas['file_tugas']) ?></a></p>
                    <?php endif; ?>
                    <input type="file" class="form-control-file" id="file_tugas" name="file_tugas">
                </div>
                <button type="submit" class="btn btn-primary">Update Tugas</button>
                <a href="<?= site_url('tugas') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>