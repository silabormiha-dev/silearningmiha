<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    <p class="mb-4">Mengatur mata pelajaran untuk guru: <strong><?= esc($nama_guru) ?></strong></p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= site_url('gurumapel/' . $guru['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                
                <div class="form-group">
                    <label>Pilih Mata Pelajaran yang Diampu:</label>
                    <div class="row px-3">
                        <?php foreach ($semua_mapel as $mapel) : ?>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="id_mapel[]" value="<?= $mapel['id'] ?>" id="mapel_<?= $mapel['id'] ?>"
                                        <?= in_array($mapel['id'], $mapel_diampu) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="mapel_<?= $mapel['id'] ?>">
                                        <?= esc($mapel['nama_mapel']) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= site_url('gurumapel') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>