<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <div>
            <a href="<?= site_url('hasilujian/' . $jadwal['id'] . '/analisis') ?>" class="btn btn-sm btn-info shadow-sm mr-2">
                <i class="fas fa-chart-pie fa-sm"></i> Analisis Butir Soal
            </a>
            <a href="<?= site_url('hasilujian') ?>" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Rekapitulasi Nilai</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jumlah Benar</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($hasil_ujian as $hasil) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($hasil['nis']) ?></td>
                                <td><?= esc($hasil['nama_lengkap']) ?></td>
                                <td><?= esc($hasil['nama_kelas']) ?></td>
                                <td><?= esc($hasil['jumlah_benar']) ?></td>
                                <td><span class="badge badge-lg badge-success"><?= number_format($hasil['nilai'], 2) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>