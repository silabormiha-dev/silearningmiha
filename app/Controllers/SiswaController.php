<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\UserModel;
use App\Models\KelasModel;

class SiswaController extends BaseController
{
    protected $siswaModel;
    protected $userModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->userModel = new UserModel();
        $this->kelasModel = new KelasModel();
    }

    /**
     * Menampilkan daftar semua siswa
     */
    public function index()
    {
        $data = [
            'title' => 'Data Siswa',
            'siswa' => $this->siswaModel->getSiswaWithUserAndKelas(),
        ];

        return view('siswa/index', $data);
    }

    /**
     * Menampilkan form untuk menambah siswa baru
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Data Siswa',
            // Ambil data kelas untuk dropdown
            'kelas' => $this->kelasModel->findAll(),
        ];

        return view('siswa/new', $data);
    }

    /**
     * Menyimpan data siswa baru
     */
    public function create()
    {
        // 1. Handle Upload Foto
        $fotoProfil = $this->request->getFile('foto_profil');
        $namaFoto = 'default.svg'; // Nama default jika tidak ada foto diupload

        // Cek apakah ada file yang valid diupload
        if ($fotoProfil && $fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
            // Generate nama random untuk file
            $namaFoto = $fotoProfil->getRandomName();
            // Pindahkan file ke folder public/uploads/profil/
            $fotoProfil->move('uploads/profil/', $namaFoto);
        }

        // 2. Siapkan data untuk tabel 'users'
        $userData = [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'username'      => $this->request->getPost('nis'),
            'password_hash' => password_hash($this->request->getPost('nis'), PASSWORD_DEFAULT),
            'role'          => 'siswa',
        ];

        // 3. Simpan data user dan dapatkan ID-nya
        $this->userModel->save($userData);
        $userId = $this->userModel->insertID();

        // 4. Siapkan data untuk tabel 'siswa'
        $siswaData = [
            'id_user'     => $userId,
            'nis'         => $this->request->getPost('nis'),
            'nisn'        => $this->request->getPost('nisn'),
            'id_kelas'    => $this->request->getPost('id_kelas'),
            'alamat'      => $this->request->getPost('alamat'),
            'telepon'     => $this->request->getPost('telepon'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'foto_profil' => $namaFoto,
        ];

        // 5. Simpan data siswa
        $this->siswaModel->save($siswaData);

        session()->setFlashdata('success', 'Data siswa berhasil ditambahkan.');
        return redirect()->to('/siswa');
    }
    /**
     * Menampilkan form untuk mengedit data siswa
     */
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Siswa',
            'siswa' => $this->siswaModel->findSiswaWithUserAndKelas($id),
            'kelas' => $this->kelasModel->findAll(),
        ];

        return view('siswa/edit', $data);
    }

    /**
     * Memperbarui data siswa
     */
    public function update($id)
    {
        // 1. Cari data siswa
        $siswa = $this->siswaModel->find($id);
        $id_user = $siswa['id_user'];
        $namaFotoLama = $siswa['foto_profil'];

        // 2. Handle Upload Foto
        $fotoProfil = $this->request->getFile('foto_profil');
        $namaFoto = $namaFotoLama;

        if ($fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
            // Hapus foto lama jika bukan default
            if ($namaFotoLama != 'default.svg' && file_exists('uploads/profil/' . $namaFotoLama)) {
                unlink('uploads/profil/' . $namaFotoLama);
            }
            $namaFoto = $fotoProfil->getRandomName();
            $fotoProfil->move('uploads/profil/', $namaFoto);
        }

        // 3. Update data di tabel 'users'
        $userData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('nis'),
        ];
        $this->userModel->update($id_user, $userData);

        // 4. Update data di tabel 'siswa'
        $siswaData = [
            'nis'       => $this->request->getPost('nis'),
            'nisn'      => $this->request->getPost('nisn'),
            'id_kelas'  => $this->request->getPost('id_kelas'),
            'alamat'    => $this->request->getPost('alamat'),
            'telepon'   => $this->request->getPost('telepon'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'foto_profil' => $namaFoto,
        ];
        $this->siswaModel->update($id, $siswaData);

        session()->setFlashdata('success', 'Data siswa berhasil diubah.');
        return redirect()->to('/siswa');
    }

    /**
     * Menghapus data siswa
     */
    public function delete($id)
    {
        $siswa = $this->siswaModel->find($id);
        if ($siswa) {
            $this->siswaModel->delete($id);
            $this->userModel->delete($siswa['id_user']);
            session()->setFlashdata('success', 'Data siswa berhasil dihapus.');
        }
        return redirect()->to('/siswa');
    }
}