<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TugasModel;
use App\Models\JadwalPelajaranModel;
use App\Models\GuruModel;

class TugasController extends BaseController
{
    protected $tugasModel;
    protected $jadwalPelajaranModel;
    protected $guruModel;

    public function __construct()
    {
        $this->tugasModel = new TugasModel();
        $this->jadwalPelajaranModel = new JadwalPelajaranModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        // PERBAIKAN: Menggunakan $this->currentUser
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data['title'] = 'Data Tugas';

        if ($this->currentUser->role === 'admin') {
            $data['tugas'] = $this->tugasModel->getTugasLengkap();
            $data['guru_list'] = $this->guruModel->getGuruWithUser();
            $data['mapel_list'] = (new \App\Models\MataPelajaranModel())->findAll();
        } else { // Jika guru
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['tugas'] = $this->tugasModel->getTugasLengkap($guru['id']);
        }

        return view('tugas/index', $data);
    }

    public function new()
    {
        $data['title'] = 'Buat Tugas Baru';

        if ($this->currentUser->role === 'admin') {
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap();
        } else {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap($guru['id']);
        }

        return view('tugas/new', $data);
    }

    public function create()
    {
        $id_jadwal = $this->request->getPost('id_jadwal');
        $jadwal = $this->jadwalPelajaranModel->find($id_jadwal);

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Jadwal yang dipilih tidak valid.');
        }

        $fileTugas = $this->request->getFile('file_tugas');
        $namaFile = null;
        if ($fileTugas && $fileTugas->isValid() && !$fileTugas->hasMoved()) {
            $namaFile = $fileTugas->getRandomName();
            $fileTugas->move('uploads/tugas/', $namaFile);
        }

        $this->tugasModel->save([
            'judul_tugas'  => $this->request->getPost('judul_tugas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'file_tugas'   => $namaFile,
            'tgl_mulai'    => $this->request->getPost('tgl_mulai'),
            'tgl_selesai'  => $this->request->getPost('tgl_selesai'),
            'id_mapel'     => $jadwal['id_mapel'],
            'id_guru'      => $jadwal['id_guru'],
            'id_kelas'     => $jadwal['id_kelas'],
        ]);

        session()->setFlashdata('success', 'Tugas berhasil dibuat.');
        return redirect()->to('/tugas');
    }

    public function show($id)
    {
        $tugas = $this->tugasModel->findTugasLengkap($id);
        if (empty($tugas)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Tugas tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Tugas',
            'tugas' => $tugas,
        ];
        return view('tugas/show', $data);
    }

    public function edit($id)
    {
        $tugas = $this->tugasModel->find($id);
        
        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            if ($tugas['id_guru'] != $guru['id']) {
                return redirect()->to('/tugas')->with('error', 'Anda tidak memiliki izin untuk mengedit tugas ini.');
            }
        }
        
        $data = [
            'title'  => 'Edit Tugas',
            'tugas'  => $tugas,
            'jadwal' => $this->jadwalPelajaranModel->getJadwalLengkap($tugas['id_guru']),
        ];

        return view('tugas/edit', $data);
    }

    public function update($id)
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $tugasLama = $this->tugasModel->find($id);

        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            if ($tugasLama['id_guru'] != $guru['id']) {
                return redirect()->to('/tugas')->with('error', 'Anda tidak memiliki izin.');
            }
        }
        
        $namaFileLama = $tugasLama['file_tugas'];
        $fileTugas = $this->request->getFile('file_tugas');
        $namaFile = $namaFileLama;
        if ($fileTugas && $fileTugas->isValid() && !$fileTugas->hasMoved()) {
            if ($namaFileLama && file_exists('uploads/tugas/' . $namaFileLama)) {
                unlink('uploads/tugas/' . $namaFileLama);
            }
            $namaFile = $fileTugas->getRandomName();
            $fileTugas->move('uploads/tugas/', $namaFile);
        }
        
        $jadwal = $this->jadwalPelajaranModel->find($this->request->getPost('id_jadwal'));

        $this->tugasModel->update($id, [
            'judul_tugas'  => $this->request->getPost('judul_tugas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'file_tugas'   => $namaFile,
            'tgl_mulai'    => $this->request->getPost('tgl_mulai'),
            'tgl_selesai'  => $this->request->getPost('tgl_selesai'),
            'id_mapel'     => $jadwal['id_mapel'],
            'id_kelas'     => $jadwal['id_kelas'],
            'id_guru'      => $jadwal['id_guru'], // <-- Tambahkan ini
        ]);

        session()->setFlashdata('success', 'Tugas berhasil diperbarui.');
        return redirect()->to('/tugas');
    }
    public function download($id)
    {
        $tugas = $this->tugasModel->find($id);

        if (empty($tugas) || empty($tugas['file_tugas'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('File tugas tidak ditemukan.');
        }

        // Lempar nama file ke view perantara
        return view('tugas/download', ['file' => $tugas['file_tugas']]);
    }
}