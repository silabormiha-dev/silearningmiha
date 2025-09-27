<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\TugasModel;
use App\Models\TugasJawabanModel;

class TugasSiswaController extends BaseController
{
    protected $siswaModel;
    protected $tugasModel;
    protected $tugasJawabanModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->tugasModel = new TugasModel();
        $this->tugasJawabanModel = new TugasJawabanModel();
    }

    public function index()
    {
        if ($this->currentUser->role !== 'siswa') {
            return redirect()->to('/')->with('error', 'Halaman ini hanya untuk siswa.');
        }

        $siswa = $this->siswaModel->where('id_user', $this->currentUser->user_id)->first();
        
        // Ambil ID dari semua tugas yang sudah pernah dikerjakan siswa ini
        $tugas_dikerjakan_ids = $this->tugasJawabanModel
            ->where('id_siswa', $siswa['id'])
            ->findColumn('id_tugas');

        $data = [
            'title'                => 'Daftar Tugas',
            'tugas'                => $this->tugasModel->where('id_kelas', $siswa['id_kelas'])->getTugasLengkap(),
            // Kirim array ID tugas yang sudah dikerjakan ke view
            'tugas_dikerjakan_ids' => $tugas_dikerjakan_ids ?? [],
        ];

        return view('tugas_siswa/index', $data);
    }

    public function show($id_tugas)
    {
        if ($this->currentUser->role !== 'siswa') {
            return redirect()->to('/');
        }
        
        $siswa = $this->siswaModel->where('id_user', $this->currentUser->user_id)->first();
        $tugas = $this->tugasModel->findTugasLengkap($id_tugas);

        $jawaban = $this->tugasJawabanModel
            ->where('id_tugas', $id_tugas)
            ->where('id_siswa', $siswa['id'])
            ->first();

        $data = [
            'title'   => 'Detail Tugas',
            'tugas'   => $tugas,
            'jawaban' => $jawaban,
        ];

        return view('tugas_siswa/show', $data);
    }

    public function kumpulkan($id_tugas)
    {
        if ($this->currentUser->role !== 'siswa') {
            return redirect()->to('/');
        }

        $siswa = $this->siswaModel->where('id_user', $this->currentUser->user_id)->first();

        $fileJawaban = $this->request->getFile('file_jawaban');
        if ($fileJawaban && $fileJawaban->isValid() && !$fileJawaban->hasMoved()) {
            $namaFile = $fileJawaban->getRandomName();
            $fileJawaban->move('uploads/jawaban_tugas/', $namaFile);

            $this->tugasJawabanModel->save([
                'id_tugas'     => $id_tugas,
                'id_siswa'     => $siswa['id'],
                'file_jawaban' => $namaFile,
                'tgl_submit'   => date('Y-m-d H:i:s'),
            ]);

            session()->setFlashdata('success', 'Jawaban berhasil dikumpulkan.');
        } else {
            session()->setFlashdata('error', 'Gagal mengunggah file. Pastikan Anda memilih file yang benar.');
        }

        return redirect()->to('tugassiswa/' . $id_tugas);
    }
}