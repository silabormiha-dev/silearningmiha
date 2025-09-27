<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KelasModel;
use App\Models\GuruModel;
use App\Models\TahunPelajaranModel;

class KelasController extends BaseController
{
    protected $kelasModel;
    protected $guruModel;
    protected $tahunPelajaranModel;

    public function __construct()
    {
        // Inisialisasi semua model yang dibutuhkan
        $this->kelasModel = new KelasModel();
        $this->guruModel = new GuruModel();
        $this->tahunPelajaranModel = new TahunPelajaranModel();
    }

    /**
     * Menampilkan daftar semua kelas
     */
    public function index()
    {
        $data = [
            'title' => 'Data Kelas / Rombel',
            'kelas' => $this->kelasModel->getAllKelasInfo(),
        ];

        return view('kelas/index', $data);
    }

    /**
     * Menampilkan form untuk menambah kelas baru
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Data Kelas',
            'guru' => $this->guruModel->getGuruWithUser(),
            // UBAH BARIS INI: Gunakan fungsi baru untuk mengambil data aktif saja
            'tahun_pelajaran' => $this->tahunPelajaranModel->getTahunPelajaranAktif(),
        ];

        return view('kelas/new', $data);
    }

    /**
     * Menyimpan data kelas baru
     */
    public function create()
    {
        $this->kelasModel->save([
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'tingkat' => $this->request->getPost('tingkat'),
            'id_wali_kelas' => $this->request->getPost('id_wali_kelas'),
            'id_tahun_pelajaran' => $this->request->getPost('id_tahun_pelajaran'),
        ]);

        session()->setFlashdata('success', 'Data kelas berhasil ditambahkan.');
        return redirect()->to('/kelas');
    }

    /**
     * Menampilkan form untuk mengedit kelas
     */
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Kelas',
            'kelas' => $this->kelasModel->find($id),
            'guru' => $this->guruModel->getGuruWithUser(),
            // UBAH BARIS INI JUGA
            'tahun_pelajaran' => $this->tahunPelajaranModel->getTahunPelajaranAktif(),
        ];

        return view('kelas/edit', $data);
    }

    /**
     * Memperbarui data kelas
     */
    public function update($id)
    {
        $this->kelasModel->update($id, [
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'tingkat' => $this->request->getPost('tingkat'),
            'id_wali_kelas' => $this->request->getPost('id_wali_kelas'),
            'id_tahun_pelajaran' => $this->request->getPost('id_tahun_pelajaran'),
        ]);

        session()->setFlashdata('success', 'Data kelas berhasil diubah.');
        return redirect()->to('/kelas');
    }

    /**
     * Menghapus data kelas
     */
    public function delete($id)
    {
        $this->kelasModel->delete($id);
        session()->setFlashdata('success', 'Data kelas berhasil dihapus.');
        return redirect()->to('/kelas');
    }

    public function showSiswa($id_kelas)
    {
        // Panggil SiswaModel untuk mengambil data siswa berdasarkan id_kelas
        $siswaModel = new \App\Models\SiswaModel();

        $data = [
            'title' => 'Daftar Siswa',
            'kelas' => $this->kelasModel->find($id_kelas),
            'siswa' => $siswaModel->where('id_kelas', $id_kelas)->findAll(),
        ];

        return view('kelas/show_siswa', $data);
    }
}