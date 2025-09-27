<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 text-center">
                    <h4 class="m-0 font-weight-bold text-primary">Hasil Ujian</h4>
                </div>
                <div class="card-body text-center">
                    <h5><?= esc($jadwal['nama_ujian']) ?></h5>
                    <p><?= esc($jadwal['nama_mapel']) ?></p>
                    <hr>
                    <h1 class="display-3 font-weight-bold text-success"><?= number_format($hasil['nilai'], 2) ?></h1>
                    <p class="lead">SKOR ANDA</p>
                    <div class="row mt-4">
                        <div class="col">
                            <h6>Benar</h6>
                            <p class="h4"><?= $hasil['jumlah_benar'] ?></p>
                        </div>
                        <div class="col">
                            <h6>Salah</h6>
                            <p class="h4"><?= $hasil['jumlah_salah'] ?></p>
                        </div>
                        <div class="col">
                            <h6>Tidak Dijawab</h6>
                            <p class="h4">
                                <?php
                                $total_soal = $hasil['jumlah_benar'] + $hasil['jumlah_salah']; // UBAH INI JIKA ADA ESAI
                                $tidak_dijawab = 0; // Tambahkan logika jika perlu
                                echo $tidak_dijawab;
                                ?>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <a href="<?= site_url('/') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>