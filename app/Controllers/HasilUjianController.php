<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UjianJadwalModel;
use App\Models\UjianHasilModel;

class HasilUjianController extends BaseController
{
    protected $ujianJadwalModel;
    protected $ujianHasilModel;

    public function __construct()
    {
        $this->ujianJadwalModel = new UjianJadwalModel();
        $this->ujianHasilModel = new UjianHasilModel();
    }

    /**
     * Menampilkan daftar jadwal ujian untuk dilihat hasilnya
     */
    public function index()
    {
        // Pastikan hanya admin/guru yang bisa akses
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title' => 'Pilih Ujian Untuk Dilihat Hasilnya',
            'jadwal' => $this->ujianJadwalModel->getJadwalLengkap(),
        ];

        return view('hasil_ujian/index', $data);
    }

    /**
     * Menampilkan detail hasil ujian untuk satu jadwal
     */
    public function detail($id_ujian_jadwal)
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $jadwal = $this->ujianJadwalModel->getJadwalLengkap($id_ujian_jadwal);

        if (!$jadwal) {
            return redirect()->to('/hasilujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $data = [
            'title' => 'Hasil Ujian: ' . esc($jadwal['nama_ujian']),
            'jadwal' => $jadwal,
            'hasil_ujian' => $this->ujianHasilModel->getHasilByJadwal($id_ujian_jadwal),
        ];

        return view('hasil_ujian/detail', $data);
    }

    public function analisis($id_ujian_jadwal)
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses.');
        }

        $jadwal = $this->ujianJadwalModel->getJadwalLengkap($id_ujian_jadwal);
        if (!$jadwal) {
            return redirect()->to('/hasilujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $bankSoalModel = new \App\Models\BankSoalModel();
        $ujianJawabanModel = new \App\Models\UjianJawabanModel();

        // Ambil semua soal dari grup soal ujian ini
        $semua_soal = $bankSoalModel->where('id_grup_soal', $jadwal['id_grup_soal'])->findAll();

        $analisis_data = [];
        // Hitung total peserta
        $total_peserta = $this->ujianHasilModel->where('id_ujian_jadwal', $id_ujian_jadwal)->countAllResults();

        foreach ($semua_soal as $soal) {
            $jawaban_statistik = $ujianJawabanModel->getAnalisisJawaban($id_ujian_jadwal, $soal['id']);
            $soal['statistik'] = array_column($jawaban_statistik, 'jumlah', 'jawaban_siswa');
            $soal['total_peserta'] = $total_peserta;
            $analisis_data[] = $soal;
        }

        $data = [
            'title'   => 'Analisis Butir Soal',
            'jadwal'  => $jadwal,
            'analisis_data' => $analisis_data,
        ];

        return view('hasil_ujian/analisis', $data);
    }
}