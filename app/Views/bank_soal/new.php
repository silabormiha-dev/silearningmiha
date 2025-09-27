<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    <p class="mb-4">Grup Soal: <strong><?= esc($grup_soal['nama_grup']) ?></strong> (Jumlah Opsi: <?= $grup_soal['jumlah_opsi'] ?>)</p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal') ?>" method="post" id="form-soal">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="jenis_soal">Jenis Soal</label>
                    <select class="form-control" name="jenis_soal" id="jenis_soal" required>
                        <option value="pilihan_ganda">Pilihan Ganda</option>
                        <option value="esai">Esai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="soal">Tulis Soal</label>
                    <textarea class="form-control tinymce-lengkap" name="soal" id="soal" rows="10" required></textarea>
                </div>

                <div id="opsi-pilihan-ganda">
                    <hr>
                    <h5>Opsi Jawaban</h5>
                    <?php 
                        $opsi_labels = ['A', 'B', 'C', 'D', 'E']; 
                        $jumlah_opsi = $grup_soal['jumlah_opsi'];
                    ?>
                    <?php for ($i = 0; $i < $jumlah_opsi; $i++) : ?>
                        <div class="form-group">
                            <label for="opsi_<?= strtolower($opsi_labels[$i]) ?>">Opsi <?= $opsi_labels[$i] ?></label>
                            <textarea class="form-control tinymce-ramping" name="opsi_<?= strtolower($opsi_labels[$i]) ?>" rows="2"></textarea>
                        </div>
                    <?php endfor; ?>
                    
                    <div class="form-group">
                        <label for="kunci_jawaban">Kunci Jawaban</label>
                        <select class="form-control" name="kunci_jawaban" id="kunci_jawaban">
                            <?php for ($i = 0; $i < $jumlah_opsi; $i++) : ?>
                                <option value="<?= $opsi_labels[$i] ?>"><?= $opsi_labels[$i] ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <hr>
                <button type="submit" id="simpan-soal-btn" class="btn btn-primary">Simpan Soal</button>
                <a href="<?= site_url('grupsoal/' . $grup_soal['id'] . '/soal') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisSoalSelect = document.getElementById('jenis_soal');
    const opsiPilihanGanda = document.getElementById('opsi-pilihan-ganda');
    const formSoal = document.getElementById('form-soal');
    const simpanBtn = document.getElementById('simpan-soal-btn');

    function toggleOpsi() {
        if (jenisSoalSelect.value === 'pilihan_ganda') {
            opsiPilihanGanda.style.display = 'block';
        } else {
            opsiPilihanGanda.style.display = 'none';
        }
    }
    toggleOpsi();
    jenisSoalSelect.addEventListener('change', toggleOpsi);

    // Ambil alih fungsi klik tombol simpan
    simpanBtn.addEventListener('click', function(e) {
        e.preventDefault(); // Hentikan aksi default
        if (window.tinymce) {
            tinymce.triggerSave(); // Paksa TinyMCE menyimpan
        }
        formSoal.submit(); // Kirim form secara manual
    });
});
</script>

<?= $this->endSection() ?>