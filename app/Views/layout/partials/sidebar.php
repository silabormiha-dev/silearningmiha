<?php
$uri = service('uri');
$segment1 = $uri->getSegment(1);

// Definisikan semua segmen URL untuk setiap grup menu
$dataMasterActive = in_array($segment1, ['tahunpelajaran', 'matapelajaran', 'guru', 'kelas', 'siswa', 'gurumapel', 'jampelajaran']);
$dataElearningActive = in_array($segment1, ['jadwalpelajaran', 'materi', 'tugas']);
$dataUjianActive = in_array($segment1, ['grupsoal', 'jadwalujian']);
$dataPelaksanaanActive = in_array($segment1, ['hasilujian', 'hasiltugas']); // Grup baru untuk hasil
?>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('/') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">E-Learning</div>
    </a>
    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= ($segment1 == '') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('/') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    
    <?php if ($currentUser && $currentUser->role === 'siswa') : ?>
        <li class="nav-item <?= ($segment1 == 'ujian') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('ujian') ?>">
                <i class="fas fa-fw fa-file-alt"></i>
                <span>Ujian</span></a>
        </li>
         <li class="nav-item <?= ($segment1 == 'materisiswa') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('materisiswa') ?>">
                <i class="fas fa-fw fa-book-open"></i>
                <span>Materi Pelajaran</span></a>
        </li>
         <li class="nav-item <?= ($segment1 == 'tugassiswa') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('tugassiswa') ?>">
                <i class="fas fa-fw fa-clipboard-list"></i>
                <span>Tugas</span></a>
        </li>
    <?php endif; ?>

    <?php if (in_array($currentUser->role, ['admin', 'guru'])) : ?>
        <hr class="sidebar-divider">
        
        <?php if ($currentUser->role === 'admin') : ?>
            <div class="sidebar-heading">Data Master</div>
            <li class="nav-item <?= $dataMasterActive ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDataMaster">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Master</span>
                </a>
                <div id="collapseDataMaster" class="collapse <?= $dataMasterActive ? 'show' : '' ?>" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= ($segment1 == 'tahunpelajaran') ? 'active' : '' ?>" href="<?= site_url('tahunpelajaran') ?>">Tahun Pelajaran</a>
                        <a class="collapse-item <?= ($segment1 == 'matapelajaran') ? 'active' : '' ?>" href="<?= site_url('matapelajaran') ?>">Mata Pelajaran</a>
                        <a class="collapse-item <?= ($segment1 == 'jampelajaran') ? 'active' : '' ?>" href="<?= site_url('jampelajaran') ?>">Jam Pelajaran</a>
                        <a class="collapse-item <?= ($segment1 == 'guru') ? 'active' : '' ?>" href="<?= site_url('guru') ?>">Guru</a>
                        <a class="collapse-item <?= ($segment1 == 'gurumapel') ? 'active' : '' ?>" href="<?= site_url('gurumapel') ?>">Pengampu Mapel</a>
                        <a class="collapse-item <?= ($segment1 == 'kelas') ? 'active' : '' ?>" href="<?= site_url('kelas') ?>">Kelas / Rombel</a>
                        <a class="collapse-item <?= ($segment1 == 'siswa') ? 'active' : '' ?>" href="<?= site_url('siswa') ?>">Siswa</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <div class="sidebar-heading">Akademik</div>

        <li class="nav-item <?= $dataElearningActive ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseElearning">
                <i class="fas fa-fw fa-book-reader"></i>
                <span>Kegiatan Belajar</span>
            </a>
            <div id="collapseElearning" class="collapse <?= $dataElearningActive ? 'show' : '' ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= ($segment1 == 'jadwalpelajaran') ? 'active' : '' ?>" href="<?= site_url('jadwalpelajaran') ?>">Jadwal Pelajaran</a>
                    <a class="collapse-item <?= ($segment1 == 'materi') ? 'active' : '' ?>" href="<?= site_url('materi') ?>">Materi</a>
                    <a class="collapse-item <?= ($segment1 == 'tugas') ? 'active' : '' ?>" href="<?= site_url('tugas') ?>">Tugas</a>
                </div>
            </div>
        </li>

        <li class="nav-item <?= $dataUjianActive ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUjian">
                <i class="fas fa-fw fa-edit"></i>
                <span>Ujian / CBT</span>
            </a>
            <div id="collapseUjian" class="collapse <?= $dataUjianActive ? 'show' : '' ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= ($segment1 == 'grupsoal') ? 'active' : '' ?>" href="<?= site_url('grupsoal') ?>">Bank Soal</a>
                    <a class="collapse-item <?= ($segment1 == 'jadwalujian') ? 'active' : '' ?>" href="<?= site_url('jadwalujian') ?>">Jadwal Ujian</a>
                </div>
            </div>
        </li>

        <li class="nav-item <?= $dataPelaksanaanActive ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan">
                <i class="fas fa-fw fa-chart-bar"></i>
                <span>Hasil Belajar</span>
            </a>
            <div id="collapsePelaksanaan" class="collapse <?= $dataPelaksanaanActive ? 'show' : '' ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= ($segment1 == 'hasiltugas') ? 'active' : '' ?>" href="<?= site_url('hasiltugas') ?>">Hasil Tugas</a>
                    <a class="collapse-item <?= ($segment1 == 'hasilujian') ? 'active' : '' ?>" href="<?= site_url('hasilujian') ?>">Hasil Ujian</a>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>