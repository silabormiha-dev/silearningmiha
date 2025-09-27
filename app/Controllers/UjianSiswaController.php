<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\UjianJadwalModel;
use App\Models\UjianHasilModel;
use App\Models\UjianJawabanModel;
use App\Models\BankSoalModel;
use App\Models\GrupSoalModel;

class UjianSiswaController extends BaseController
{
    protected $siswaModel;
    protected $ujianJadwalModel;
    protected $ujianHasilModel;
    protected $bankSoalModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->ujianJadwalModel = new UjianJadwalModel();
        $this->ujianHasilModel = new UjianHasilModel();
        $this->bankSoalModel = new BankSoalModel();
    }
    public function index()
    {
        // Pastikan yang login adalah siswa
        if ($this->currentUser->role !== 'siswa') {
            return redirect()->to('/')->with('error', 'Halaman ini hanya untuk siswa.');
        }

        // Cari profil siswa untuk mendapatkan id dan id_kelas
        $siswa = $this->siswaModel->where('id_user', $this->currentUser->user_id)->first();
        $id_kelas_siswa = $siswa['id_kelas'];
        $id_siswa = $siswa['id'];

        // 1. Ambil semua ID ujian yang sudah diselesaikan oleh siswa ini
        $ujian_selesai_ids = $this->ujianHasilModel
            ->where('id_siswa', $id_siswa)
            ->where('status', 'selesai')
            ->findColumn('id_ujian_jadwal');

        // 2. Ambil semua jadwal ujian yang aktif untuk kelas siswa
        $now = date('Y-m-d H:i:s');
        $jadwal_query = $this->ujianJadwalModel
            ->select('ujian_jadwal.*, grup_soal.nama_grup, mata_pelajaran.nama_mapel')
            ->join('grup_soal', 'grup_soal.id = ujian_jadwal.id_grup_soal')
            ->join('mata_pelajaran', 'mata_pelajaran.id = grup_soal.id_mapel')
            ->join('ujian_peserta', 'ujian_peserta.id_ujian_jadwal = ujian_jadwal.id')
            ->where('ujian_peserta.id_kelas', $id_kelas_siswa)
            ->where('ujian_jadwal.waktu_mulai <=', $now)
            ->where('ujian_jadwal.waktu_selesai >=', $now);

        // 3. Jika ada ujian yang sudah selesai, kecualikan dari query
        if (!empty($ujian_selesai_ids)) {
            $jadwal_query->whereNotIn('ujian_jadwal.id', $ujian_selesai_ids);
        }

        $jadwal_ujian_aktif = $jadwal_query->findAll();

        $data = [
            'title' => 'Daftar Ujian Aktif',
            'jadwal_ujian' => $jadwal_ujian_aktif,
        ];

        return view('ujian_siswa/index', $data);
    }
    public function mulaiUjian()
    {
        $session = session();
        $id_ujian_jadwal = $this->request->getPost('id_ujian_jadwal');
        $token_input = $this->request->getPost('token');

        $jadwal = $this->ujianJadwalModel->find($id_ujian_jadwal);
        $siswa = $this->siswaModel->where('id_user', $this->currentUser->user_id)->first();

        // 1. Validasi Token
        if (!$jadwal || $jadwal['token'] !== $token_input) {
            $session->setFlashdata('error', 'Token yang Anda masukkan salah.');
            return redirect()->to('/ujian');
        }

        // 2. Cek apakah siswa sudah pernah memulai ujian ini
        $hasil_sebelumnya = $this->ujianHasilModel
            ->where('id_ujian_jadwal', $id_ujian_jadwal)
            ->where('id_siswa', $siswa['id'])
            ->first();

        if ($hasil_sebelumnya) {
            // Jika sudah ada, langsung arahkan ke halaman pengerjaan
            $session->set('sesi_ujian', [
                'id_ujian_hasil' => $hasil_sebelumnya['id'],
                'id_ujian_jadwal' => $id_ujian_jadwal,
            ]);
            return redirect()->to('/ujian/kerjakan');
        }

        // 3. Jika belum, buat record baru di tabel hasil & siapkan sesi
        $hasilData = [
            'id_ujian_jadwal' => $id_ujian_jadwal,
            'id_siswa'        => $siswa['id'],
            'status'          => 'mengerjakan',
            'waktu_mulai'     => date('Y-m-d H:i:s'),
        ];
        $this->ujianHasilModel->save($hasilData);
        $id_ujian_hasil = $this->ujianHasilModel->insertID();

        // Siapkan sesi ujian
        $session->set('sesi_ujian', [
            'id_ujian_hasil'  => $id_ujian_hasil,
            'id_ujian_jadwal' => $id_ujian_jadwal,
        ]);

        return redirect()->to('/ujian/kerjakan');
    }
    public function kerjakan()
    {
        $session = session();
        if (!$session->get('sesi_ujian')) {
            return redirect()->to('/ujian')->with('error', 'Sesi ujian tidak valid atau telah berakhir.');
        }

        $sesi_ujian = $session->get('sesi_ujian');
        $id_ujian_hasil = $sesi_ujian['id_ujian_hasil'];
        
        $ujianJadwalModel = new UjianJadwalModel();
        $grupSoalModel = new GrupSoalModel();
        $bankSoalModel = new BankSoalModel();
        $ujianJawabanModel = new UjianJawabanModel();

        $jadwal = $ujianJadwalModel->find($sesi_ujian['id_ujian_jadwal']);
        $grup_soal = $grupSoalModel->find($jadwal['id_grup_soal']);
        $soal_ujian = $bankSoalModel->where('id_grup_soal', $jadwal['id_grup_soal'])->findAll();
        
        // Ambil semua jawaban yang sudah tersimpan untuk ujian ini
        $jawaban_tersimpan = $ujianJawabanModel->where('id_ujian_hasil', $id_ujian_hasil)->findAll();
        $jawaban_map = array_column($jawaban_tersimpan, 'jawaban_siswa', 'id_bank_soal');

        $data = [
            'title'             => 'Pengerjaan Ujian',
            'jadwal'            => $jadwal,
            'soal_ujian'        => $soal_ujian,
            'jawaban_tersimpan' => $jawaban_map,
        ];

        return view('ujian_siswa/kerjakan', $data);
    }
    public function simpanJawaban()
    {
        // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        $session = session();
        $sesi_ujian = $session->get('sesi_ujian');
        $id_ujian_hasil = $sesi_ujian['id_ujian_hasil'];
        
        $id_bank_soal = $this->request->getPost('id_bank_soal');
        $jawaban_siswa = $this->request->getPost('jawaban');

        $ujianJawabanModel = new UjianJawabanModel();

        // Cari apakah sudah ada jawaban untuk soal ini
        $existing = $ujianJawabanModel
            ->where('id_ujian_hasil', $id_ujian_hasil)
            ->where('id_bank_soal', $id_bank_soal)
            ->first();

        $data = [
            'id_ujian_hasil' => $id_ujian_hasil,
            'id_bank_soal'   => $id_bank_soal,
            'jawaban_siswa'  => $jawaban_siswa,
        ];

        if ($existing) {
            // Jika sudah ada, update
            $ujianJawabanModel->update($existing['id'], $data);
        } else {
            // Jika belum ada, insert
            $ujianJawabanModel->insert($data);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Jawaban disimpan.']);
    }
    
    // app/Controllers/UjianSiswaController.php

    public function selesaikanUjian()
    {
        $session = session();
        if (!$this->request->isAJAX() || !$session->get('sesi_ujian')) {
            return $this->response->setStatusCode(403);
        }

        $sesi_ujian = $session->get('sesi_ujian');
        $id_ujian_hasil = $sesi_ujian['id_ujian_hasil'];

        // Ambil semua jawaban siswa untuk ujian ini
        $jawaban_siswa = (new \App\Models\UjianJawabanModel())
            ->where('id_ujian_hasil', $id_ujian_hasil)
            ->findAll();

        // Ambil semua soal dan kunci jawaban
        $jadwal = $this->ujianJadwalModel->find($sesi_ujian['id_ujian_jadwal']);
        $soal_ujian = $this->bankSoalModel->where('id_grup_soal', $jadwal['id_grup_soal'])->findAll();
        $kunci_jawaban_map = array_column($soal_ujian, 'kunci_jawaban', 'id');

        $jumlah_benar = 0;
        $total_soal_pg = 0;

        // Proses penilaian (hanya untuk pilihan ganda saat ini)
        foreach ($jawaban_siswa as $jawaban) {
            $id_soal = $jawaban['id_bank_soal'];
            if (isset($kunci_jawaban_map[$id_soal])) {
                $total_soal_pg++;
                if (strtoupper($jawaban['jawaban_siswa']) == strtoupper($kunci_jawaban_map[$id_soal])) {
                    $jumlah_benar++;
                }
            }
        }

        $jumlah_salah = $total_soal_pg - $jumlah_benar;
        $nilai = ($total_soal_pg > 0) ? ($jumlah_benar / $total_soal_pg) * 100 : 0;

        // Update hasil ujian di database
        $this->ujianHasilModel->update($id_ujian_hasil, [
            'jumlah_benar'  => $jumlah_benar,
            'jumlah_salah'  => $jumlah_salah,
            'nilai'         => $nilai,
            'status'        => 'selesai',
            'waktu_selesai' => date('Y-m-d H:i:s'),
        ]);

        // Hapus sesi ujian
        $session->remove('sesi_ujian');

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Ujian telah selesai.',
            'redirect_url' => site_url('ujian/hasil/' . $id_ujian_hasil)
        ]);
    }

    public function hasilUjian($id_hasil)
    {
        $hasil = $this->ujianHasilModel->find($id_hasil);
        // Tambahkan join untuk info lebih detail
        $jadwal = $this->ujianJadwalModel->getJadwalLengkap($hasil['id_ujian_jadwal']);

        $data = [
            'title' => 'Hasil Ujian',
            'hasil' => $hasil,
            'jadwal' => $jadwal,
        ];

        return view('ujian_siswa/hasil', $data);
    }
}