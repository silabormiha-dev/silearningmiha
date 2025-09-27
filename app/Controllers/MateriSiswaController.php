<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MateriModel;
use App\Models\SiswaModel;

class MateriSiswaController extends BaseController
{
    public function index()
    {
        if ($this->currentUser->role !== 'siswa') {
            return redirect()->to('/')->with('error', 'Halaman ini hanya untuk siswa.');
        }

        $siswaModel = new SiswaModel();
        $materiModel = new MateriModel();
        
        // Cari kelas siswa yang login
        $siswa = $siswaModel->where('id_user', $this->currentUser->user_id)->first();
        
        $data = [
            'title'  => 'Materi Pelajaran',
            'materi' => $materiModel->getMateriByKelas($siswa['id_kelas']),
        ];

        return view('materi_siswa/index', $data);
    }
}