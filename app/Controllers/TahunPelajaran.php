<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TahunPelajaranModel;

class TahunPelajaran extends BaseController
{
    protected $tahunPelajaranModel;

    public function __construct()
    {
        // Inisialisasi model di constructor
        $this->tahunPelajaranModel = new TahunPelajaranModel();
    }

    /**
     * Menampilkan daftar semua tahun pelajaran (Read)
     */
    public function index()
    {
        $data = [
            'title' => 'Data Tahun Pelajaran',
            'tahun_pelajaran' => $this->tahunPelajaranModel->findAll()
        ];

        return view('tahun_pelajaran/index', $data);
    }

    /**
     * Menampilkan form untuk membuat data baru
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Tahun Pelajaran',
        ];

        return view('tahun_pelajaran/new', $data);
    }

    /**
     * Menyimpan data baru ke database (Create)
     */
    public function create()
    {
        // Ambil data dari form
        $data = [
            'tahun' => $this->request->getPost('tahun'),
            'semester' => $this->request->getPost('semester'),
            'status' => $this->request->getPost('status'),
        ];

        // Simpan data menggunakan model
        $this->tahunPelajaranModel->save($data);

        // Atur pesan flashdata dan redirect
        session()->setFlashdata('success', 'Data berhasil ditambahkan.');
        return redirect()->to('/tahunpelajaran');
    }

    /**
     * Menampilkan form untuk mengedit data
     */
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Tahun Pelajaran',
            'tahun' => $this->tahunPelajaranModel->find($id)
        ];

        // Jika data tidak ditemukan
        if (empty($data['tahun'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Tahun Pelajaran dengan ID ' . $id . ' tidak ditemukan.');
        }

        return view('tahun_pelajaran/edit', $data);
    }

    /**
     * Memperbarui data di database (Update)
     */
    public function update($id)
    {
        // Ambil data dari form
        $data = [
            'tahun' => $this->request->getPost('tahun'),
            'semester' => $this->request->getPost('semester'),
            'status' => $this->request->getPost('status'),
        ];

        // Update data menggunakan model
        $this->tahunPelajaranModel->update($id, $data);

        // Atur pesan flashdata dan redirect
        session()->setFlashdata('success', 'Data berhasil diubah.');
        return redirect()->to('/tahunpelajaran');
    }

    /**
     * Menghapus data dari database (Delete)
     */
    public function delete($id)
    {
        $this->tahunPelajaranModel->delete($id);

        // Atur pesan flashdata dan redirect
        session()->setFlashdata('success', 'Data berhasil dihapus.');
        return redirect()->to('/tahunpelajaran');
    }
}