<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MateriModel;
use App\Models\JadwalPelajaranModel;
use App\Models\GuruModel;

class MateriController extends BaseController
{
    protected $materiModel;
    protected $jadwalPelajaranModel;
    protected $guruModel;

    public function __construct()
    {
        $this->materiModel = new MateriModel();
        $this->jadwalPelajaranModel = new JadwalPelajaranModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        // PERBAIKAN: Menggunakan $this->currentUser
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data['title'] = 'Data Materi';

        if ($this->currentUser->role === 'admin') {
            $data['materi'] = $this->materiModel->getMateriLengkap();
            $data['guru_list'] = $this->guruModel->getGuruWithUser();
            $data['mapel_list'] = (new \App\Models\MataPelajaranModel())->findAll();
        } else { 
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['materi'] = $this->materiModel->getMateriLengkap($guru['id']);
        }

        return view('materi/index', $data);
    }

    public function new()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $data['title'] = 'Unggah Materi Baru';

        if ($this->currentUser->role === 'admin') {
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap();
        } else {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap($guru['id']);
        }

        return view('materi/new', $data);
    }

    public function create()
    {
        $id_jadwal = $this->request->getPost('id_jadwal');
        $jadwal = $this->jadwalPelajaranModel->find($id_jadwal);

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Jadwal yang dipilih tidak valid.');
        }

        $fileMateri = $this->request->getFile('file_materi');
        $namaFile = null;
        if ($fileMateri && $fileMateri->isValid() && !$fileMateri->hasMoved()) {
            $namaFile = $fileMateri->getRandomName();
            $fileMateri->move('uploads/materi/', $namaFile);
        }

        $this->materiModel->save([
            'judul_materi' => $this->request->getPost('judul_materi'),
            'konten'       => $this->request->getPost('konten'),
            'file_materi'  => $namaFile,
            'id_mapel'     => $jadwal['id_mapel'],
            'id_guru'      => $jadwal['id_guru'],
            'id_kelas'     => $jadwal['id_kelas'],
        ]);

        session()->setFlashdata('success', 'Materi berhasil diunggah.');
        return redirect()->to('/materi');
    }

    public function edit($id)
    {
        $materi = $this->materiModel->find($id);
        
        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            if ($materi['id_guru'] != $guru['id']) {
                return redirect()->to('/materi')->with('error', 'Anda tidak memiliki izin untuk mengedit materi ini.');
            }
        }
        
        $data = [
            'title'   => 'Edit Materi',
            'materi'  => $materi,
            'jadwal'  => $this->jadwalPelajaranModel->getJadwalLengkap($materi['id_guru']),
        ];

        return view('materi/edit', $data);
    }
    /**
     * Memperbarui data materi di database
     */
    public function update($id)
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $materiLama = $this->materiModel->find($id);

        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            if ($materiLama['id_guru'] != $guru['id']) {
                return redirect()->to('/materi')->with('error', 'Anda tidak memiliki izin.');
            }
        }

        $namaFileLama = $materiLama['file_materi'];
        $fileMateri = $this->request->getFile('file_materi');
        $namaFile = $namaFileLama;
        if ($fileMateri && $fileMateri->isValid() && !$fileMateri->hasMoved()) {
            if ($namaFileLama && file_exists('uploads/materi/' . $namaFileLama)) {
                unlink('uploads/materi/' . $namaFileLama);
            }
            $namaFile = $fileMateri->getRandomName();
            $fileMateri->move('uploads/materi/', $namaFile);
        }
        
        $jadwal = $this->jadwalPelajaranModel->find($this->request->getPost('id_jadwal'));

        $this->materiModel->update($id, [
            'judul_materi' => $this->request->getPost('judul_materi'),
            'konten'       => $this->request->getPost('konten'),
            'file_materi'  => $namaFile,
            'id_mapel'     => $jadwal['id_mapel'],
            'id_kelas'     => $jadwal['id_kelas'],
            'id_guru'      => $jadwal['id_guru'], // <-- Tambahkan ini
        ]);

        session()->setFlashdata('success', 'Materi berhasil diperbarui.');
        return redirect()->to('/materi');
    }

    public function show($id)
    {
        $materi = $this->materiModel->findMateriLengkap($id);

        if (empty($materi)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Materi tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Materi',
            'materi' => $materi,
        ];

        return view('materi/show', $data);
    }

    public function download($id)
    {
        $materi = $this->materiModel->find($id);

        if (empty($materi) || empty($materi['file_materi'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('File materi tidak ditemukan.');
        }

        // Lempar nama file ke view perantara
        return view('materi/download', ['file' => $materi['file_materi']]);
    }
}