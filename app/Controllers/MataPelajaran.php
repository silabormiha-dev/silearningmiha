<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MataPelajaranModel;

class MataPelajaran extends BaseController
{
    protected $mataPelajaranModel;

    public function __construct()
    {
        $this->mataPelajaranModel = new MataPelajaranModel();
    }

    /**
     * Menampilkan daftar semua mata pelajaran
     */
    public function index()
    {
        $data = [
            'title' => 'Data Mata Pelajaran',
            'mata_pelajaran' => $this->mataPelajaranModel->findAll()
        ];

        return view('mata_pelajaran/index', $data);
    }

    /**
     * Menampilkan form untuk membuat data baru
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Mata Pelajaran',
        ];

        return view('mata_pelajaran/new', $data);
    }

    /**
     * Menyimpan data baru ke database
     */
    public function create()
    {
        $data = [
            'kode_mapel' => $this->request->getPost('kode_mapel'),
            'nama_mapel' => $this->request->getPost('nama_mapel'),
        ];

        $this->mataPelajaranModel->save($data);

        session()->setFlashdata('success', 'Data berhasil ditambahkan.');
        return redirect()->to('/matapelajaran');
    }

    /**
     * Menampilkan form untuk mengedit data
     */
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Mata Pelajaran',
            'mapel' => $this->mataPelajaranModel->find($id)
        ];

        if (empty($data['mapel'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mata Pelajaran dengan ID ' . $id . ' tidak ditemukan.');
        }

        return view('mata_pelajaran/edit', $data);
    }

    /**
     * Memperbarui data di database
     */
    public function update($id)
    {
        $data = [
            'kode_mapel' => $this->request->getPost('kode_mapel'),
            'nama_mapel' => $this->request->getPost('nama_mapel'),
        ];

        $this->mataPelajaranModel->update($id, $data);

        session()->setFlashdata('success', 'Data berhasil diubah.');
        return redirect()->to('/matapelajaran');
    }

    /**
     * Menghapus data dari database
     */
    public function delete($id)
    {
        $this->mataPelajaranModel->delete($id);

        session()->setFlashdata('success', 'Data berhasil dihapus.');
        return redirect()->to('/matapelajaran');
    }
}