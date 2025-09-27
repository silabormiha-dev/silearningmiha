<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TugasModel;
use App\Models\TugasJawabanModel;
use App\Models\GuruModel;

class HasilTugasController extends BaseController
{
    protected $tugasModel;
    protected $tugasJawabanModel;
    protected $guruModel;

    public function __construct()
    {
        $this->tugasModel = new TugasModel();
        $this->tugasJawabanModel = new TugasJawabanModel();
        $this->guruModel = new GuruModel();
    }

    /**
     * Menampilkan daftar tugas yang bisa dinilai
     */
    public function index()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses.');
        }

        $data['title'] = 'Pilih Tugas untuk Dinilai';

        if ($this->currentUser->role === 'admin') {
            $data['tugas'] = $this->tugasModel->getTugasLengkap();
        } else {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['tugas'] = $this->tugasModel->where('id_guru', $guru['id'])->getTugasLengkap();
        }

        return view('hasil_tugas/index', $data);
    }
    /**
     * Menampilkan halaman penilaian untuk satu tugas
     */
    public function detail($id_tugas)
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses.');
        }

        $tugas = $this->tugasModel->findTugasLengkap($id_tugas);
        if (!$tugas) {
            return redirect()->to('/hasiltugas')->with('error', 'Tugas tidak ditemukan.');
        }

        $data = [
            'title'     => 'Penilaian Tugas: ' . esc($tugas['judul_tugas']),
            'tugas'     => $tugas,
            'jawaban_siswa' => $this->tugasJawabanModel->getJawabanByTugas($id_tugas),
        ];

        return view('hasil_tugas/detail', $data);
    }

    /**
     * Menyimpan nilai dari guru via AJAX
     */
    public function simpanNilai()
    {
        if (!$this->request->isAJAX() || !in_array($this->currentUser->role, ['admin', 'guru'])) {
            return $this->response->setStatusCode(403);
        }

        $id_jawaban = $this->request->getPost('id_jawaban');
        $nilai = $this->request->getPost('nilai');

        $this->tugasJawabanModel->update($id_jawaban, [
            'nilai' => $nilai,
            'status_penilaian' => 'sudah_dinilai'
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Nilai berhasil disimpan.']);
    }
}