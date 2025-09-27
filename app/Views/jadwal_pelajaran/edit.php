<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('jadwalpelajaran/' . $jadwal['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-group">
                    <label for="id_mapel">1. Pilih Mata Pelajaran</label>
                    <select class="form-control" name="id_mapel" id="id_mapel" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php foreach ($mapel as $m) : ?>
                            <option value="<?= $m['id'] ?>" <?= ($m['id'] == $jadwal['id_mapel']) ? 'selected' : '' ?>>
                                <?= esc($m['nama_mapel']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_guru">2. Pilih Guru Pengajar</label>
                    <select class="form-control" name="id_guru" id="id_guru" required>
                        <option value="">-- Pilih Mata Pelajaran terlebih dahulu --</option>
                        <?php foreach ($guru_terpilih as $g) : ?>
                             <option value="<?= $g['id'] ?>" <?= ($g['id'] == $jadwal['id_guru']) ? 'selected' : '' ?>>
                                <?= esc($g['nama_lengkap']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_kelas">3. Pilih Kelas</label>
                    <select class="form-control" name="id_kelas" id="id_kelas" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelas as $k) : ?>
                             <option value="<?= $k['id'] ?>" <?= ($k['id'] == $jadwal['id_kelas']) ? 'selected' : '' ?>>
                                <?= esc($k['nama_kelas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <hr>
                <div class="form-group">
                    <label for="hari">Hari</label>
                    <select class="form-control" name="hari" id="hari" required>
                        <option <?= ($jadwal['hari'] == 'Senin') ? 'selected' : '' ?>>Senin</option>
                        <option <?= ($jadwal['hari'] == 'Selasa') ? 'selected' : '' ?>>Selasa</option>
                        <option <?= ($jadwal['hari'] == 'Rabu') ? 'selected' : '' ?>>Rabu</option>
                        <option <?= ($jadwal['hari'] == 'Kamis') ? 'selected' : '' ?>>Kamis</option>
                        <option <?= ($jadwal['hari'] == 'Jumat') ? 'selected' : '' ?>>Jumat</option>
                        <option <?= ($jadwal['hari'] == 'Sabtu') ? 'selected' : '' ?>>Sabtu</option>
                        <option <?= ($jadwal['hari'] == 'Minggu') ? 'selected' : '' ?>>Minggu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_jam_pelajaran">Pilih Jam Pelajaran</label>
                    <select class="form-control" name="id_jam_pelajaran" id="id_jam_pelajaran" required>
                        <option value="">-- Pilih Jam --</option>
                        <?php foreach($jam_pelajaran as $jp): ?>
                            <option value="<?= $jp['id'] ?>" <?= ($jp['id'] == $jadwal['id_jam_pelajaran']) ? 'selected' : '' ?>>
                                <?= esc($jp['nama_jam']) ?> (<?= esc(date('H:i', strtotime($jp['jam_mulai']))) ?> - <?= esc(date('H:i', strtotime($jp['jam_selesai']))) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update Jadwal</button>
                <a href="<?= site_url('jadwalpelajaran') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapelSelect = document.getElementById('id_mapel');
    const guruSelect = document.getElementById('id_guru');

    mapelSelect.addEventListener('change', async function() {
        const idMapel = this.value;
        guruSelect.innerHTML = '<option value="">Memuat...</option>';
        guruSelect.disabled = true;

        if (idMapel) {
            try {
                const response = await fetch(`<?= site_url('api/guru/bymapel/') ?>${idMapel}`, {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });
                const guru = await response.json();

                guruSelect.innerHTML = '<option value="">-- Pilih Guru Pengajar --</option>';
                guru.forEach(g => {
                    const option = document.createElement('option');
                    option.value = g.id;
                    option.textContent = g.nama_lengkap;
                    guruSelect.appendChild(option);
                });
                guruSelect.disabled = false;
            } catch (error) {
                console.error('Gagal mengambil data guru:', error);
                guruSelect.innerHTML = '<option value="">Gagal memuat data</option>';
            }
        } else {
            guruSelect.innerHTML = '<option value="">-- Pilih Mata Pelajaran terlebih dahulu --</option>';
        }
    });
});
</script>
<?= $this->endSection() ?>