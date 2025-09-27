<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute Publik (tidak perlu login)
$routes->get('/login', 'AuthController::index');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

// Grup Rute yang Dilindungi auth (harus login)
$routes->group('/', ['filter' => 'auth'], static function ($routes) {
    // Rute Dashboard
    $routes->get('', 'Home::index');

    // --- RUTE SPESIFIK (Letakkan di atas rute resource umum) ---
    $routes->get('kelas/(:num)/siswa', 'KelasController::showSiswa/$1');
    $routes->get('download/materi/(:num)', 'MateriController::download/$1');
    $routes->get('download/tugas/(:num)', 'TugasController::download/$1');
    
    // Grup Rute untuk mengelola soal di dalam sebuah grup (INI YANG DIPERBAIKI)
    $routes->group('grupsoal/(:num)', static function ($routes) {
        // $1 akan berisi (:num) dari grup, yaitu id_grup_soal
        $routes->get('soal', 'BankSoalController::index/$1');
        $routes->get('soal/new', 'BankSoalController::new/$1');
        $routes->post('soal', 'BankSoalController::create/$1');
        $routes->get('soal/(:num)', 'BankSoalController::show/$1/$2');
        $routes->get('soal/(:num)/edit', 'BankSoalController::edit/$1/$2');
        $routes->put('soal/(:num)', 'BankSoalController::update/$1/$2');
        $routes->post('soal/(:num)', 'BankSoalController::update/$1/$2'); // Fallback for forms
        $routes->delete('soal/(:num)', 'BankSoalController::delete/$1/$2');
    });

    // --- RUTE RESOURCE UMUM (Letakkan di bawah rute spesifik) ---
    $routes->resource('tahunpelajaran', ['controller' => 'TahunPelajaran']);
    $routes->resource('matapelajaran', ['controller' => 'MataPelajaran']);
    $routes->resource('guru', ['controller' => 'Guru']);
    $routes->resource('kelas', ['controller' => 'KelasController']);
    $routes->resource('siswa', ['controller' => 'SiswaController']);
    $routes->resource('jadwalpelajaran', ['controller' => 'JadwalPelajaranController']);
    $routes->resource('materi', ['controller' => 'MateriController']);
    $routes->resource('tugas', ['controller' => 'TugasController']);
    $routes->resource('grupsoal', ['controller' => 'GrupSoalController']);
    // Rute untuk menangani upload gambar dari TinyMCE
    $routes->post('image/upload', 'ImageUploadController::upload');
    // Rute untuk Modul Jadwal Ujian
    $routes->resource('jadwalujian', ['controller' => 'JadwalUjianController']);
    // Rute untuk Modul Pengampu Mata Pelajaran
    $routes->resource('gurumapel', ['controller' => 'GuruMapelController']);
    //jamdatapelajaran
    $routes->resource('jampelajaran', ['controller' => 'JamPelajaranController']);
    // Rute untuk halaman ujian siswa
    $routes->get('ujian', 'UjianSiswaController::index');
    $routes->post('ujian/mulai', 'UjianSiswaController::mulaiUjian');
    $routes->get('ujian/kerjakan', 'UjianSiswaController::kerjakan');

    // Rute untuk menyimpan jawaban via AJAX
    $routes->post('ujian/simpanjawaban', 'UjianSiswaController::simpanJawaban');

    // Rute untuk memproses akhir ujian via AJAX
    $routes->post('ujian/selesai', 'UjianSiswaController::selesaikanUjian');
    // Rute untuk menampilkan halaman hasil ujian
    $routes->get('ujian/hasil/(:num)', 'UjianSiswaController::hasilUjian/$1');
    
    // Rute untuk halaman materi siswa
    $routes->get('materisiswa', 'MateriSiswaController::index');
    // Rute untuk halaman tugas siswa
    $routes->get('tugassiswa', 'TugasSiswaController::index');
    $routes->get('tugassiswa/(:num)', 'TugasSiswaController::show/$1');
    $routes->post('tugassiswa/(:num)/kumpulkan', 'TugasSiswaController::kumpulkan/$1');

    // Rute API untuk cascading dropdown
    $routes->get('api/jadwal/bymapel/(:num)', 'JadwalPelajaranController::getJadwalByMapel/$1');
    // Rute API untuk cascading dropdown guru berdasarkan mapel
    $routes->get('api/guru/bymapel/(:num)', 'GuruMapelController::getGuruByMapel/$1');

    // Rute untuk hasil ujian (admin/guru)
    $routes->get('hasilujian', 'HasilUjianController::index');
    $routes->get('hasilujian/(:num)', 'HasilUjianController::detail/$1');

    // Rute untuk analisis butir soal
    $routes->get('hasilujian/(:num)/analisis', 'HasilUjianController::analisis/$1');
    // Rute untuk Hasil Tugas (Penilaian)
    $routes->get('hasiltugas', 'HasilTugasController::index');
    $routes->get('hasiltugas/(:num)', 'HasilTugasController::detail/$1');
    $routes->post('hasiltugas/nilai', 'HasilTugasController::simpanNilai');

});