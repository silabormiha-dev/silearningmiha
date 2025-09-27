<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JamPelajaranModel;

class JamPelajaranController extends BaseController
{
    protected $jamPelajaranModel;

    public function __construct()
    {
        $this->jamPelajaranModel = new JamPelajaranModel();
    }

    // PERBAIKAN: Hapus parameter dari index()
    public function index()
    {
        $data = [
            'title' => 'Master Data Jam Pelajaran',
            'jam_pelajaran' => $this->jamPelajaranModel->orderBy('jam_mulai', 'ASC')->findAll(),
        ];
        return view('jam_pelajaran/index', $data);
    }

    // PERBAIKAN: Tambahkan method new() untuk form create
    public function new()
    {
        $data = [
            'title' => 'Tambah Jam Pelajaran Baru'
        ];
        return view('jam_pelajaran/new', $data);
    }

    public function create()
    {
        // Validasi input
        $rules = [
            'nama_jam' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jamPelajaranModel->save([
            'nama_jam'    => $this->request->getPost('nama_jam'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ]);
        
        session()->setFlashdata('success', 'Data jam pelajaran berhasil ditambahkan.');
        return redirect()->to('/jampelajaran');
    }

    public function edit($id)
    {
        $jam_data = $this->jamPelajaranModel->find($id);
        
        if (!$jam_data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data jam pelajaran tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Jam Pelajaran',
            'jam'   => $jam_data // Gunakan nama variabel 'jam'
        ];
        
        return view('jam_pelajaran/edit', $data);
    }

    public function update($id)
    {
        // Validasi input
        $rules = [
            'nama_jam' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jamPelajaranModel->update($id, [
            'nama_jam'    => $this->request->getPost('nama_jam'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ]);
        
        session()->setFlashdata('success', 'Data jam pelajaran berhasil diubah.');
        return redirect()->to('/jampelajaran');
    }

    public function delete($id)
    {
        $jam = $this->jamPelajaranModel->find($id);
        if (!$jam) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data jam pelajaran tidak ditemukan');
        }

        $this->jamPelajaranModel->delete($id);
        session()->setFlashdata('success', 'Data jam pelajaran berhasil dihapus.');
        return redirect()->to('/jampelajaran');
    }
}