<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('jadwalujian') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="nama_ujian">Nama Ujian</label>
                    <input type="text" class="form-control" id="nama_ujian" name="nama_ujian" placeholder="Contoh: Ujian Tengah Semester Ganjil" required>
                </div>
                <div class="form-group">
                    <label for="id_grup_soal">Pilih Grup Soal</label>
                    <select class="form-control" name="id_grup_soal" id="id_grup_soal" required>
                        <option value="">-- Pilih Grup Soal --</option>
                        <?php foreach ($grup_soal as $gs) : ?>
                            <option value="<?= $gs['id'] ?>"><?= esc($gs['nama_grup']) ?> (<?= esc($gs['nama_mapel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="waktu_mulai">Waktu Mulai Ujian</label>
                            <input type="datetime-local" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="waktu_selesai">Waktu Selesai Ujian</label>
                            <input type="datetime-local" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="durasi_menit">Durasi (Menit)</label>
                            <input type="number" class="form-control" id="durasi_menit" name="durasi_menit" placeholder="Contoh: 90" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Pilih Kelas Peserta Ujian</label>
                    <div class="row px-3">
                        <?php foreach ($kelas as $k) : ?>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="id_kelas[]" value="<?= $k['id'] ?>" id="kelas_<?= $k['id'] ?>">
                                    <label class="form-check-label" for="kelas_<?= $k['id'] ?>">
                                        <?= esc($k['nama_kelas']) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-primary">Simpan Jadwal Ujian</button>
                <a href="<?= site_url('jadwalujian') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>