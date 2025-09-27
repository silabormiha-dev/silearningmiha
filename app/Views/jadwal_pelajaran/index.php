<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= site_url('jadwalpelajaran/new') ?>" class="btn btn-primary">Tambah Jadwal</a>
        </div>
        <div class="card-body">

            <div class="form-group row">
                <label for="filter-kelas" class="col-sm-2 col-form-label">Filter per Kelas</label>
                <div class="col-sm-4">
                    <select id="filter-kelas" class="form-control">
                        <option value="">Tampilkan Semua</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= esc($k['nama_kelas']) ?>"><?= esc($k['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>    
            <hr>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengajar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($jadwal as $j) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($j['hari']) ?></td>
                                <td><?= esc(date('H:i', strtotime($j['jam_mulai']))) ?> - <?= esc(date('H:i', strtotime($j['jam_selesai']))) ?></td>
                                <td><?= esc($j['nama_kelas']) ?></td>
                                <td><?= esc($j['nama_mapel']) ?></td>
                                <td><?= esc($j['nama_guru']) ?></td>
                                <td>
                                    <a href="<?= site_url('jadwalpelajaran/' . $j['id'] . '/edit') ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url('jadwalpelajaran/' . $j['id']) ?>" method="post" class="d-inline form-delete">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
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
// Pastikan DOM sudah siap sebelum menjalankan script DataTables
$(document).ready(function() {
    // Cari tabel yang sudah diinisialisasi
    var table = $('#dataTable').DataTable();

    // Tambahkan event listener ke dropdown filter
    $('#filter-kelas').on('change', function() {
        // Kolom 'Kelas' adalah kolom ke-4, jadi indeksnya 3
        table.column(3).search(this.value).draw();
    });
});
</script>
<?= $this->endSection() ?>