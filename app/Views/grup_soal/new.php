<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('grupsoal') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="nama_grup">Nama Grup Soal</label>
                    <input type="text" class="form-control" id="nama_grup" name="nama_grup" placeholder="Contoh: UTS Ganjil 2025" required>
                </div>

                <?php if ($currentUser->role === 'admin') : ?>
                    <div class="form-group">
                        <label for="id_guru">Guru Pembuat</label>
                        <select class="form-control" name="id_guru" id="id_guru" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($guru as $g) : ?>
                                <option value="<?= $g['id'] ?>"><?= esc($g['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="id_mapel">Mata Pelajaran</label>
                    <select class="form-control" name="id_mapel" id="id_mapel" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php foreach ($mapel as $m) : ?>
                            <option value="<?= $m['id'] ?>"><?= esc($m['nama_mapel']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah_opsi">Jumlah Opsi Jawaban</label>
                    <select class="form-control" name="jumlah_opsi" id="jumlah_opsi" required>
                        <option value="3">3 Opsi (A-C)</option>
                        <option value="4">4 Opsi (A-D)</option>
                        <option value="5" selected>5 Opsi (A-E)</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Grup</button>
                <a href="<?= site_url('grupsoal') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>