<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= site_url('hasilujian/' . $jadwal['id']) ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Kembali ke Hasil Ujian
        </a>
    </div>

    <p class="mb-4">Ujian: <strong><?= esc($jadwal['nama_ujian']) ?></strong> | Mata Pelajaran: <strong><?= esc($jadwal['nama_mapel']) ?></strong></p>

    <?php $no = 1; ?>
    <?php foreach ($analisis_data as $soal) : ?>
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Soal #<?= $no++ ?></h6>
            </div>
            <div class="card-body">
                <div class="soal-konten mb-3">
                    <?= $soal['soal'] // Tampilkan konten soal (termasuk HTML) ?>
                </div>

                <?php if ($soal['jenis_soal'] == 'pilihan_ganda') : ?>
                    <hr>
                    <h6>Statistik Jawaban:</h6>
                    <ul class="list-group">
                        <?php
                        $opsi_labels = ['A', 'B', 'C', 'D', 'E'];
                        $jawaban_benar = $soal['kunci_jawaban'];
                        $jumlah_benar = $soal['statistik'][$jawaban_benar] ?? 0;
                        $persen_benar = ($soal['total_peserta'] > 0) ? ($jumlah_benar / $soal['total_peserta']) * 100 : 0;
                        ?>
                        <?php foreach ($opsi_labels as $opsi) :
                            $opsi_key = 'opsi_' . strtolower($opsi);
                            if (!empty($soal[$opsi_key])) :
                                $jumlah_pemilih = $soal['statistik'][$opsi] ?? 0;
                                $persentase = ($soal['total_peserta'] > 0) ? ($jumlah_pemilih / $soal['total_peserta']) * 100 : 0;
                        ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $opsi ?>.</strong> <?= $soal[$opsi_key] ?>
                                        <?php if ($opsi == $jawaban_benar) : ?>
                                            <span class="badge badge-success ml-2"><i class="fas fa-check"></i> Kunci</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge badge-primary badge-pill"><?= $jumlah_pemilih ?> pemilih (<?= number_format($persentase, 1) ?>%)</span>
                                </li>
                        <?php endif;
                        endforeach; ?>
                    </ul>
                    <hr>
                    <h6>Kesimpulan:</h6>
                    <p>
                        Tingkat Kesukaran:
                        <?php
                        if ($persen_benar > 70) echo '<span class="font-weight-bold text-success">Mudah</span>';
                        elseif ($persen_benar >= 30) echo '<span class="font-weight-bold text-warning">Sedang</span>';
                        else echo '<span class="font-weight-bold text-danger">Sukar</span>';
                        ?>
                        (dijawab benar oleh <?= number_format($persen_benar, 1) ?>% peserta)
                    </p>
                <?php else : // Jika soal esai ?>
                    <p class="text-muted">Analisis statistik tidak tersedia untuk soal esai.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>