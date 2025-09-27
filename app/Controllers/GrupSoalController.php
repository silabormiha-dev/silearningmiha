<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GrupSoalModel;
use App\Models\MataPelajaranModel;
use App\Models\GuruModel;
use App\Models\GuruMapelModel;

class GrupSoalController extends BaseController
{
    protected $grupSoalModel;
    protected $mataPelajaranModel;
    protected $guruModel;

    public function __construct()
    {
        $this->grupSoalModel = new GrupSoalModel();
        $this->mataPelajaranModel = new MataPelajaranModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data['title'] = 'Data Grup Soal';

        if ($this->currentUser->role === 'admin') {
            $data['grup_soal'] = $this->grupSoalModel->getGrupSoalLengkap();
        } else { // Jika role adalah 'guru'
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['grup_soal'] = $this->grupSoalModel->getGrupSoalLengkap($guru['id']);
        }

        return view('grup_soal/index', $data);
    }

    public function new()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $data['title'] = 'Buat Grup Soal Baru';

        if ($this->currentUser->role === 'admin') {
            $data['mapel'] = $this->mataPelajaranModel->findAll();
            $data['guru']  = $this->guruModel->getGuruWithUser();
        } else { // Jika guru
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $guruMapelModel = new GuruMapelModel(); // Sekarang ini akan berfungsi
            $id_mapel_guru = $guruMapelModel->where('id_guru', $guru['id'])->findColumn('id_mapel');
            
            if (!empty($id_mapel_guru)) {
                $data['mapel'] = $this->mataPelajaranModel->whereIn('id', $id_mapel_guru)->findAll();
            } else {
                $data['mapel'] = [];
            }
        }

        return view('grup_soal/new', $data);
    }

    public function create()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $id_guru = null;
        if ($this->currentUser->role === 'admin') {
            // Jika admin, ambil id_guru dari input form
            $id_guru = $this->request->getPost('id_guru');
        } else { // Jika guru
            // Jika guru, ambil id_guru dari profilnya sendiri
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $id_guru = $guru['id'];
        }

        $this->grupSoalModel->save([
            'nama_grup'  => $this->request->getPost('nama_grup'),
            'id_mapel'    => $this->request->getPost('id_mapel'),
            'id_guru'      => $id_guru,
            'jumlah_opsi' => $this->request->getPost('jumlah_opsi'),
        ]);

        session()->setFlashdata('success', 'Grup soal berhasil dibuat.');
        return redirect()->to('/grupsoal');
    }
    
    public function edit($id)
    {
        $grupSoal = $this->grupSoalModel->find($id);
        
        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            if ($grupSoal['id_guru'] != $guru['id']) {
                return redirect()->to('/grupsoal')->with('error', 'Anda tidak memiliki izin untuk mengedit grup soal ini.');
            }
        }

        $data = [
            'title'      => 'Edit Grup Soal',
            'grup_soal'  => $grupSoal,
            'mapel'      => $this->mataPelajaranModel->findAll(),
        ];

        return view('grup_soal/edit', $data);
    }

    public function update($id)
    {
        $this->grupSoalModel->update($id, [
            'nama_grup' => $this->request->getPost('nama_grup'),
            'id_mapel'  => $this->request->getPost('id_mapel'),
            'jumlah_opsi' => $this->request->getPost('jumlah_opsi'),
        ]);

        session()->setFlashdata('success', 'Grup soal berhasil diperbarui.');
        return redirect()->to('/grupsoal');
    }

    public function delete($id)
    {
        $bankSoalModel = new \App\Models\BankSoalModel();
        $bankSoalModel->where('id_grup_soal', $id)->delete();
        
        $this->grupSoalModel->delete($id);

        session()->setFlashdata('success', 'Grup soal dan semua soal di dalamnya berhasil dihapus.');
        return redirect()->to('/grupsoal');
    }
}