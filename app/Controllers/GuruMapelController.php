<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GuruMapelModel;
use App\Models\GuruModel;
use App\Models\MataPelajaranModel;

class GuruMapelController extends BaseController
{
    protected $guruMapelModel;
    protected $guruModel;
    protected $mataPelajaranModel;

    public function __construct()
    {
        $this->guruMapelModel = new GuruMapelModel();
        $this->guruModel = new GuruModel();
        $this->mataPelajaranModel = new MataPelajaranModel();
    }

    /**
     * Menampilkan daftar guru untuk diatur mata pelajarannya
     */
    public function index()
    {
        // Fitur ini hanya untuk admin
        if ($this->currentUser->role !== 'admin') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title' => 'Pengampu Mata Pelajaran',
            'guru'  => $this->guruModel->getGuruWithUser(),
        ];

        return view('guru_mapel/index', $data);
    }

    /**
     * Menampilkan form untuk mengatur mapel seorang guru
     */
    public function edit($id_guru)
    {
        if ($this->currentUser->role !== 'admin') {
            return redirect()->to('/');
        }
        
        // Ambil data mapel yang sudah diampu oleh guru ini
        $mapel_diampu = $this->guruMapelModel->where('id_guru', $id_guru)->findColumn('id_mapel');

        $data = [
            'title'         => 'Atur Mata Pelajaran Guru',
            'guru'          => $this->guruModel->find($id_guru),
            'semua_mapel'   => $this->mataPelajaranModel->findAll(),
            'mapel_diampu'  => $mapel_diampu ?? [],
        ];

        // Ambil juga nama guru dari tabel users
        $userModel = new \App\Models\UserModel();
        $user_info = $userModel->find($data['guru']['id_user']);
        $data['nama_guru'] = $user_info['nama_lengkap'];

        return view('guru_mapel/edit', $data);
    }

    /**
     * Memperbarui data mapel yang diampu oleh seorang guru
     */
    public function update($id_guru)
    {
        if ($this->currentUser->role !== 'admin') {
            return redirect()->to('/');
        }

        // 1. Ambil daftar mapel baru dari checkbox
        $mapel_baru = $this->request->getPost('id_mapel');

        // 2. Hapus semua entri mapel lama untuk guru ini
        $this->guruMapelModel->where('id_guru', $id_guru)->delete();

        // 3. Masukkan kembali entri mapel yang baru
        if (!empty($mapel_baru)) {
            foreach ($mapel_baru as $id_mapel) {
                $this->guruMapelModel->save([
                    'id_guru'  => $id_guru,
                    'id_mapel' => $id_mapel,
                ]);
            }
        }

        session()->setFlashdata('success', 'Data pengampu mata pelajaran berhasil diperbarui.');
        return redirect()->to('/gurumapel');
    }
    public function getGuruByMapel($id_mapel)
    {
        if ($this->request->isAJAX()) {
            // 1. Cari semua id_guru yang mengampu id_mapel ini
            $id_guru_pengampu = $this->guruMapelModel
                ->where('id_mapel', $id_mapel)
                ->findColumn('id_guru');

            // 2. Ambil data lengkap guru berdasarkan ID yang ditemukan
            $guru_list = $this->guruModel->findGuruByIds($id_guru_pengampu ?? []);

            return $this->response->setJSON($guru_list);
        }
        return redirect()->back();
    }
}