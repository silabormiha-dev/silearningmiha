<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <a href="<?= site_url('hasiltugas') ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jawaban Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>File Jawaban</th>
                            <th>Waktu Submit</th>
                            <th width="15%">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($jawaban_siswa as $jawaban) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($jawaban['nis']) ?></td>
                                <td><?= esc($jawaban['nama_lengkap']) ?></td>
                                <td>
                                    <a href="<?= base_url('uploads/jawaban_tugas/' . $jawaban['file_jawaban']) ?>" target="_blank">
                                        <i class="fas fa-download"></i> Unduh Jawaban
                                    </a>
                                </td>
                                <td><?= esc(date('d M Y, H:i', strtotime($jawaban['tgl_submit']))) ?></td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" class="form-control nilai-input" value="<?= esc($jawaban['nilai']) ?>" data-id="<?= $jawaban['id'] ?>" min="0" max="100">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary btn-simpan-nilai" type="button" data-id="<?= $jawaban['id'] ?>">Simpan</button>
                                        </div>
                                    </div>
                                    <small class="form-text text-success status-nilai-<?= $jawaban['id'] ?>" style="display:none;">Tersimpan!</small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = "<?= csrf_hash() ?>";

    document.querySelectorAll('.btn-simpan-nilai').forEach(button => {
        button.addEventListener('click', async function() {
            const idJawaban = this.dataset.id;
            const nilaiInput = document.querySelector(`.nilai-input[data-id="${idJawaban}"]`);
            const statusLabel = document.querySelector(`.status-nilai-${idJawaban}`);
            
            const nilai = nilaiInput.value;

            try {
                const response = await fetch('<?= site_url('hasiltugas/nilai') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: new URLSearchParams({
                        'id_jawaban': idJawaban,
                        'nilai': nilai
                    })
                });

                const result = await response.json();
                if (result.status === 'success') {
                    statusLabel.style.display = 'inline';
                    setTimeout(() => { statusLabel.style.display = 'none'; }, 2000);
                } else {
                    alert('Gagal menyimpan nilai.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan.');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>