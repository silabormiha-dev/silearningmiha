<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UjianJadwalModel;
use App\Models\UjianPesertaModel;
use App\Models\GrupSoalModel;
use App\Models\KelasModel;
use App\Models\JadwalPelajaranModel;
use App\Models\GuruModel;

class JadwalUjianController extends BaseController
{
    protected $ujianJadwalModel;
    protected $ujianPesertaModel;
    protected $grupSoalModel;
    protected $kelasModel;
    protected $jadwalPelajaranModel;
    protected $guruModel;

    public function __construct()
    {
        $this->ujianJadwalModel = new UjianJadwalModel();
        $this->ujianPesertaModel = new UjianPesertaModel();
        $this->grupSoalModel = new GrupSoalModel();
        $this->kelasModel = new KelasModel();
        $this->jadwalPelajaranModel = new JadwalPelajaranModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Jadwal Ujian',
            'jadwal' => $this->ujianJadwalModel->getJadwalLengkap(),
        ];
        return view('jadwal_ujian/index', $data);
    }

    public function new()
    {
        $data['title'] = 'Buat Jadwal Ujian Baru';

        if ($this->currentUser->role === 'admin') {
            $data['grup_soal'] = $this->grupSoalModel->getGrupSoalLengkap();
            $data['kelas']     = $this->kelasModel->orderBy('tingkat, nama_kelas', 'ASC')->findAll();
        } else { // Jika guru
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            
            // Ambil grup soal yang dibuat oleh guru ini saja
            $data['grup_soal'] = $this->grupSoalModel->getGrupSoalLengkap($guru['id']);
            
            // Ambil kelas yang diajar oleh guru ini dari jadwal pelajaran
            $jadwalPelajaranModel = new \App\Models\JadwalPelajaranModel();
            $data['kelas'] = $jadwalPelajaranModel->getKelasByGuru($guru['id']);
        }

        return view('jadwal_ujian/new', $data);
    }

    public function create()
    {
        $jadwalData = [
            'nama_ujian'    => $this->request->getPost('nama_ujian'),
            'id_grup_soal'  => $this->request->getPost('id_grup_soal'),
            'waktu_mulai'   => $this->request->getPost('waktu_mulai'),
            'waktu_selesai' => $this->request->getPost('waktu_selesai'),
            'durasi_menit'  => $this->request->getPost('durasi_menit'),
            'token'         => strtoupper(substr(md5(time()), 0, 6)),
        ];
        $this->ujianJadwalModel->save($jadwalData);
        $id_ujian_jadwal = $this->ujianJadwalModel->insertID();
        $id_kelas_peserta = $this->request->getPost('id_kelas');
        if (!empty($id_kelas_peserta)) {
            foreach ($id_kelas_peserta as $id_kelas) {
                $this->ujianPesertaModel->save(['id_ujian_jadwal' => $id_ujian_jadwal, 'id_kelas' => $id_kelas]);
            }
        }
        session()->setFlashdata('success', 'Jadwal ujian berhasil dibuat.');
        return redirect()->to('/jadwalujian');
    }

    public function show($id)
    {
        $data = [
            'title'    => 'Detail Jadwal Ujian',
            'jadwal'   => $this->ujianJadwalModel->find($id),
            'peserta'  => $this->ujianPesertaModel->getKelasByJadwal($id),
        ];
        return view('jadwal_ujian/show', $data);
    }

    public function edit($id)
    {
        $peserta = $this->ujianPesertaModel->getKelasByJadwal($id);
        $id_peserta_terpilih = array_column($peserta, 'id');

        $data = [
            'title'               => 'Edit Jadwal Ujian',
            'jadwal'              => $this->ujianJadwalModel->find($id),
            'grup_soal'           => $this->grupSoalModel->getGrupSoalLengkap(),
            'kelas'               => $this->kelasModel->orderBy('tingkat, nama_kelas', 'ASC')->findAll(),
            'id_peserta_terpilih' => $id_peserta_terpilih,
        ];
        return view('jadwal_ujian/edit', $data);
    }

    public function update($id)
    {
        // 1. Update data utama di tabel 'ujian_jadwal'
        $jadwalData = [
            'nama_ujian'    => $this->request->getPost('nama_ujian'),
            'id_grup_soal'  => $this->request->getPost('id_grup_soal'),
            'waktu_mulai'   => $this->request->getPost('waktu_mulai'),
            'waktu_selesai' => $this->request->getPost('waktu_selesai'),
            'durasi_menit'  => $this->request->getPost('durasi_menit'),
        ];
        $this->ujianJadwalModel->update($id, $jadwalData);

        // 2. Hapus semua peserta lama untuk jadwal ini
        $this->ujianPesertaModel->where('id_ujian_jadwal', $id)->delete();

        // 3. Simpan kembali daftar peserta yang baru
        $id_kelas_peserta = $this->request->getPost('id_kelas');
        if (!empty($id_kelas_peserta)) {
            foreach ($id_kelas_peserta as $id_kelas) {
                $this->ujianPesertaModel->save(['id_ujian_jadwal' => $id, 'id_kelas' => $id_kelas]);
            }
        }

        session()->setFlashdata('success', 'Jadwal ujian berhasil diperbarui.');
        return redirect()->to('/jadwalujian');
    }

    public function delete($id)
    {
        // Hapus semua data peserta terkait
        $this->ujianPesertaModel->where('id_ujian_jadwal', $id)->delete();
        // Hapus data jadwal ujian utama
        $this->ujianJadwalModel->delete($id);

        session()->setFlashdata('success', 'Jadwal ujian berhasil dihapus.');
        return redirect()->to('/jadwalujian');
    }
}