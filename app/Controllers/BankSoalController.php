<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BankSoalModel;
use App\Models\GrupSoalModel;

class BankSoalController extends BaseController
{
    protected $bankSoalModel;
    protected $grupSoalModel;

    public function __construct()
    {
        $this->bankSoalModel = new BankSoalModel();
        $this->grupSoalModel = new GrupSoalModel();
    }

    public function index($id_grup_soal)
    {
        $grup_soal = $this->grupSoalModel->find($id_grup_soal);
        if (!$grup_soal) {
            return redirect()->to('/grupsoal')->with('error', 'Grup soal tidak ditemukan.');
        }

        $data = [
            'title'      => 'Daftar Soal: ' . esc($grup_soal['nama_grup']),
            'grup_soal'  => $grup_soal,
            'soal'       => $this->bankSoalModel->where('id_grup_soal', $id_grup_soal)->findAll(),
        ];
        return view('bank_soal/index', $data);
    }

    public function new($id_grup_soal)
    {
        $grup_soal = $this->grupSoalModel->find($id_grup_soal);
        if (!$grup_soal) {
            return redirect()->to('/grupsoal')->with('error', 'Grup soal tidak ditemukan.');
        }

        $data = [
            'title'      => 'Tambah Soal Baru',
            'grup_soal'  => $grup_soal,
        ];
        return view('bank_soal/new', $data);
    }

    public function create($id_grup_soal)
    {
        // Ambil detail grup soal untuk mengetahui jumlah opsi
        $grup_soal = $this->grupSoalModel->find($id_grup_soal);

        // Siapkan data dasar
        $dataToSave = [
            'id_grup_soal' => $id_grup_soal,
            'jenis_soal'   => $this->request->getPost('jenis_soal'),
            'soal'         => $this->request->getPost('soal'),
        ];

        // Jika jenis soal adalah pilihan ganda, proses opsinya
        if ($this->request->getPost('jenis_soal') === 'pilihan_ganda') {
            $opsi_labels = ['a', 'b', 'c', 'd', 'e'];
            for ($i = 0; $i < $grup_soal['jumlah_opsi']; $i++) {
                $opsi_key = 'opsi_' . $opsi_labels[$i];
                $dataToSave[$opsi_key] = $this->request->getPost($opsi_key);
            }
            $dataToSave['kunci_jawaban'] = $this->request->getPost('kunci_jawaban');
        }

        $this->bankSoalModel->save($dataToSave);

        session()->setFlashdata('success', 'Soal berhasil ditambahkan.');
        return redirect()->to('grupsoal/' . $id_grup_soal . '/soal');
    }
    
    public function edit($id_grup_soal, $id_soal)
    {
        $grup_soal = $this->grupSoalModel->find($id_grup_soal);
        $soal = $this->bankSoalModel->find($id_soal);

        if (!$grup_soal || !$soal) {
            return redirect()->to('/grupsoal')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Soal',
            'grup_soal'  => $grup_soal,
            'soal'       => $soal,
        ];
        return view('bank_soal/edit', $data);
    }

    public function update($id_grup_soal, $id_soal)
    {
        $grup_soal = $this->grupSoalModel->find($id_grup_soal);

        $dataToUpdate = [
            'jenis_soal'   => $this->request->getPost('jenis_soal'),
            'soal'         => $this->request->getPost('soal'),
        ];
        
        // Kosongkan dulu semua opsi dan kunci
        $dataToUpdate['opsi_a'] = null;
        $dataToUpdate['opsi_b'] = null;
        $dataToUpdate['opsi_c'] = null;
        $dataToUpdate['opsi_d'] = null;
        $dataToUpdate['opsi_e'] = null;
        $dataToUpdate['kunci_jawaban'] = null;
        
        if ($this->request->getPost('jenis_soal') === 'pilihan_ganda') {
            $opsi_labels = ['a', 'b', 'c', 'd', 'e'];
            for ($i = 0; $i < $grup_soal['jumlah_opsi']; $i++) {
                $opsi_key = 'opsi_' . $opsi_labels[$i];
                $dataToUpdate[$opsi_key] = $this->request->getPost($opsi_key);
            }
            $dataToUpdate['kunci_jawaban'] = $this->request->getPost('kunci_jawaban');
        }

        $this->bankSoalModel->update($id_soal, $dataToUpdate);

        session()->setFlashdata('success', 'Soal berhasil diperbarui.');
        return redirect()->to('grupsoal/' . $id_grup_soal . '/soal');
    }

    public function delete($id_grup_soal, $id_soal)
    {
        $this->bankSoalModel->delete($id_soal);
        session()->setFlashdata('success', 'Soal berhasil dihapus.');
        return redirect()->to('grupsoal/' . $id_grup_soal . '/soal');
    }
}