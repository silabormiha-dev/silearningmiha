<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    <p class="mb-4">Grup Soal: <strong><?= esc($grup_soal['nama_grup']) ?></strong> (Jumlah Opsi: <?= $grup_soal['jumlah_opsi'] ?>)</p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal/' . $soal['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-group">
                    <label for="jenis_soal">Jenis Soal</label>
                    <select class="form-control" name="jenis_soal" id="jenis_soal" required>
                        <option value="pilihan_ganda" <?= ($soal['jenis_soal'] == 'pilihan_ganda') ? 'selected' : '' ?>>Pilihan Ganda</option>
                        <option value="esai" <?= ($soal['jenis_soal'] == 'esai') ? 'selected' : '' ?>>Esai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="soal">Tulis Soal</label>
                    <textarea class="form-control tinymce-lengkap" name="soal" id="soal" rows="10" required><?= $soal['soal'] ?></textarea>
                </div>

                <div id="opsi-pilihan-ganda">
                    <hr>
                    <h5>Opsi Jawaban</h5>
                    <?php
                        $opsi_labels = ['A', 'B', 'C', 'D', 'E'];
                        $jumlah_opsi = $grup_soal['jumlah_opsi'];
                    ?>

                    <?php for ($i = 0; $i < $jumlah_opsi; $i++) :
                        $name = 'opsi_' . strtolower($opsi_labels[$i]);
                    ?>
                        <div class="form-group">
                            <label for="<?= $name ?>">Opsi <?= $opsi_labels[$i] ?></label>
                            <textarea class="form-control tinymce-ramping" name="<?= $name ?>" rows="2"><?= $soal[$name] ?></textarea>
                        </div>
                    <?php endfor; ?>

                    <div class="form-group">
                        <label for="kunci_jawaban">Kunci Jawaban</label>
                        <select class="form-control" name="kunci_jawaban" id="kunci_jawaban">
                             <?php for ($i = 0; $i < $jumlah_opsi; $i++) : ?>
                                <option value="<?= $opsi_labels[$i] ?>" <?= ($soal['kunci_jawaban'] == $opsi_labels[$i]) ? 'selected' : '' ?>><?= $opsi_labels[$i] ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary">Update Soal</button>
                <a href="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisSoalSelect = document.getElementById('jenis_soal');
    const opsiPilihanGanda = document.getElementById('opsi-pilihan-ganda');

    function toggleOpsi() {
        if (jenisSoalSelect.value === 'pilihan_ganda') {
            opsiPilihanGanda.style.display = 'block';
        } else {
            opsiPilihanGanda.style.display = 'none';
        }
    }
    toggleOpsi();
    jenisSoalSelect.addEventListener('change', toggleOpsi);
});
</script>

<?= $this->endSection() ?>