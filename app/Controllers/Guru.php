<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\UserModel;

class Guru extends BaseController
{
    protected $guruModel;
    protected $userModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
        $this->userModel = new UserModel();
    }

    /**
     * Menampilkan daftar semua guru
     */
    public function index()
    {
        $data = [
            'title' => 'Data Guru',
            // Menggunakan fungsi JOIN yang sudah kita buat di model
            'guru' => $this->guruModel->getGuruWithUser()
        ];

        return view('guru/index', $data);
    }

    /**
     * Menampilkan form untuk menambah guru baru
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Data Guru',
        ];

        return view('guru/new', $data);
    }

    /**
     * Menyimpan data guru baru (ke tabel users dan guru)
     */
    public function create()
{
    // 1. Handle Upload Foto
    $fotoProfil = $this->request->getFile('foto_profil');
    $namaFoto = 'default.svg'; // Nama default jika tidak ada foto diupload

    if ($fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
        $namaFoto = $fotoProfil->getRandomName();
        $fotoProfil->move('uploads/profil/', $namaFoto); // Pindahkan ke public/uploads/profil/
    }

    // 2. Siapkan data untuk tabel 'users'
    $userData = [
        'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        'username'     => $this->request->getPost('username'),
        'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role'         => 'guru',
    ];

    // 3. Simpan data ke tabel 'users'
    $this->userModel->save($userData);
    $userId = $this->userModel->insertID();

    // 4. Siapkan data untuk tabel 'guru'
    $guruData = [
        'id_user'     => $userId,
        'nip'         => $this->request->getPost('nip'),
        'jabatan'     => $this->request->getPost('jabatan'),
        'alamat'      => $this->request->getPost('alamat'),
        'telepon'     => $this->request->getPost('telepon'),
        'foto_profil' => $namaFoto,
    ];

    // 5. Simpan data ke tabel 'guru'
    $this->guruModel->save($guruData);

    session()->setFlashdata('success', 'Data guru berhasil ditambahkan.');
    return redirect()->to('/guru');
}
    /**
     * Menampilkan form untuk mengedit data guru
     */
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Guru',
            'guru'  => $this->guruModel->findGuruWithUser($id)
        ];

        if (empty($data['guru'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Guru tidak ditemukan.');
        }

        return view('guru/edit', $data);
    }

    /**
     * Memperbarui data guru di kedua tabel
     */
    public function update($id)
{
    // 1. Cari data guru
    $guru = $this->guruModel->find($id);
    $id_user = $guru['id_user'];
    $namaFotoLama = $guru['foto_profil'];

    // 2. Handle Upload Foto
    $fotoProfil = $this->request->getFile('foto_profil');
    $namaFoto = $namaFotoLama;

    if ($fotoProfil->isValid() && !$fotoProfil->hasMoved()) {
        // Hapus foto lama jika bukan default
        if ($namaFotoLama != 'default.svg') {
            unlink('uploads/profil/' . $namaFotoLama);
        }
        $namaFoto = $fotoProfil->getRandomName();
        $fotoProfil->move('uploads/profil/', $namaFoto);
    }

    // 3. Siapkan & Update data 'users'
    $userData = ['nama_lengkap' => $this->request->getPost('nama_lengkap'),'username' => $this->request->getPost('username'),];
    if ($this->request->getPost('password')) {
        $userData['password_hash'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
    }
    $this->userModel->update($id_user, $userData);

    // 4. Siapkan & Update data 'guru'
    $guruData = [
        'nip'         => $this->request->getPost('nip'),
        'jabatan'     => $this->request->getPost('jabatan'),
        'alamat'      => $this->request->getPost('alamat'),
        'telepon'     => $this->request->getPost('telepon'),
        'foto_profil' => $namaFoto,
    ];
    $this->guruModel->update($id, $guruData);

    session()->setFlashdata('success', 'Data guru berhasil diubah.');
    return redirect()->to('/guru');
}

    /**
     * Menghapus data guru (dari tabel guru dan users)
     */
    public function delete($id)
    {
        // Cari data guru berdasarkan id-nya
        $guru = $this->guruModel->find($id);

        if ($guru) {
            // Hapus data dari tabel 'guru'
            $this->guruModel->delete($id);
            // Hapus data dari tabel 'users' berdasarkan id_user
            $this->userModel->delete($guru['id_user']);

            session()->setFlashdata('success', 'Data guru berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Data guru tidak ditemukan.');
        }

        return redirect()->to('/guru');
    }

    // Catatan: Fungsi edit() dan update() akan lebih kompleks karena melibatkan
    // pembaruan data di dua tabel dan penanganan password. Kita bisa membuatnya nanti
    // setelah fungsi create dan delete berjalan dengan baik.
}