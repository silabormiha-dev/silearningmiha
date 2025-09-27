<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JadwalPelajaranModel;
use App\Models\KelasModel;
use App\Models\MataPelajaranModel;
use App\Models\GuruModel;
use App\Models\GuruMapelModel;
use App\Models\JamPelajaranModel;

class JadwalPelajaranController extends BaseController
{
    protected $jadwalPelajaranModel;
    protected $kelasModel;
    protected $mataPelajaranModel;
    protected $guruModel;
    protected $jamPelajaranModel;

    public function __construct()
    {
        $this->jadwalPelajaranModel = new JadwalPelajaranModel();
        $this->kelasModel = new KelasModel();
        $this->mataPelajaranModel = new MataPelajaranModel();
        $this->guruModel = new GuruModel();
        $this->jamPelajaranModel = new JamPelajaranModel();
    }

    /**
     * Menampilkan daftar semua jadwal
     */
    public function index()
    {
        $kelasModel = new \App\Models\KelasModel();
        $data = [
            'title'  => 'Data Jadwal Pelajaran',
            'kelas'  => $kelasModel->orderBy('tingkat, nama_kelas', 'ASC')->findAll(),
        ];

        // Logika filter berdasarkan peran
        if ($this->currentUser->role === 'guru') {
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap($guru['id']);
        } else {
            $data['jadwal'] = $this->jadwalPelajaranModel->getJadwalLengkap();
        }

        return view('jadwal_pelajaran/index', $data);
    }
    /**
     * Menampilkan form untuk menambah jadwal baru
     */
    public function new()
    {
        if (!in_array($this->currentUser->role, ['admin', 'guru'])) {
            return redirect()->to('/');
        }

        $data['title'] = 'Tambah Jadwal Pelajaran';
        
        if ($this->currentUser->role === 'admin') {
            $data['mapel'] = $this->mataPelajaranModel->findAll();
        } else { // Jika guru
            $guru = $this->guruModel->where('id_user', $this->currentUser->user_id)->first();
            $guruMapelModel = new GuruMapelModel();

            $id_mapel_guru = $guruMapelModel->where('id_guru', $guru['id'])->findColumn('id_mapel');
            if (!empty($id_mapel_guru)) {
                $data['mapel'] = $this->mataPelajaranModel->whereIn('id', $id_mapel_guru)->findAll();
            } else {
                $data['mapel'] = [];
            }
        }
        
        $data['kelas'] = $this->kelasModel->orderBy('tingkat, nama_kelas', 'ASC')->findAll();
        // PERBAIKAN: Pindahkan ini agar selalu dieksekusi untuk semua peran
        $data['jam_pelajaran'] = $this->jamPelajaranModel->orderBy('jam_mulai', 'ASC')->findAll();

        return view('jadwal_pelajaran/new', $data);
    }
    /**
     * Menyimpan data jadwal baru
     */
    public function create()
    {
        // Jika admin, id_guru diambil dari form. Jika guru, diambil dari session.
        $id_guru = ($this->currentUser->role === 'admin')
            ? $this->request->getPost('id_guru')
            : $this->guruModel->where('id_user', $this->currentUser->user_id)->first()['id'];

        $this->jadwalPelajaranModel->save([
            'id_kelas'    => $this->request->getPost('id_kelas'),
            'id_mapel'    => $this->request->getPost('id_mapel'),
            'id_guru'     => $id_guru,
            'hari'        => $this->request->getPost('hari'),
            'id_jam_pelajaran' => $this->request->getPost('id_jam_pelajaran'),
        ]);

        session()->setFlashdata('success', 'Jadwal pelajaran berhasil ditambahkan.');
        return redirect()->to('/jadwalpelajaran');
    }

    /**
     * Menampilkan form untuk mengedit jadwal
     */
    public function edit($id)
    {
        $jadwal = $this->jadwalPelajaranModel->find($id);

        // Ambil daftar guru yang mengampu mata pelajaran yang sudah terpilih
        $guruMapelModel = new GuruMapelModel();
        $id_guru_pengampu = $guruMapelModel->where('id_mapel', $jadwal['id_mapel'])->findColumn('id_guru');
        $guru_terpilih = $this->guruModel->findGuruByIds($id_guru_pengampu ?? []);

        $data = [
            'title'           => 'Edit Jadwal Pelajaran',
            'jadwal'          => $jadwal,
            'kelas'           => $this->kelasModel->orderBy('tingkat, nama_kelas', 'ASC')->findAll(),
            'mapel'           => $this->mataPelajaranModel->findAll(),
            'guru_terpilih'   => $guru_terpilih,
            // PERBAIKAN: Kirim data jam pelajaran ke view
            'jam_pelajaran'   => $this->jamPelajaranModel->orderBy('jam_mulai', 'ASC')->findAll(),
        ];

        return view('jadwal_pelajaran/edit', $data);
    }
    /**
     * Memperbarui data jadwal
     */
    public function update($id)
    {
        $this->jadwalPelajaranModel->update($id, [
            'id_kelas'    => $this->request->getPost('id_kelas'),
            'id_mapel'    => $this->request->getPost('id_mapel'),
            'id_guru'     => $this->request->getPost('id_guru'),
            'hari'        => $this->request->getPost('hari'),
            'id_jam_pelajaran' => $this->request->getPost('id_jam_pelajaran'),
        ]);

        session()->setFlashdata('success', 'Jadwal pelajaran berhasil diubah.');
        return redirect()->to('/jadwalpelajaran');
    }

    /**
     * Menghapus data jadwal
     */
    public function delete($id)
    {
        $this->jadwalPelajaranModel->delete($id);
        session()->setFlashdata('success', 'Jadwal pelajaran berhasil dihapus.');
        return redirect()->to('/jadwalpelajaran');
    }

    public function getJadwalByMapel($id_mapel)
    {
        if ($this->request->isAJAX()) {
            $id_guru_spesifik = $this->request->getGet('guru'); // Ambil id guru dari parameter URL (?guru=...)

            $jadwalQuery = $this->jadwalPelajaranModel
                ->where('id_mapel', $id_mapel)
                ->join('kelas', 'kelas.id = jadwal_pelajaran.id_kelas')
                ->select('jadwal_pelajaran.id, jadwal_pelajaran.hari, jadwal_pelajaran.jam_mulai, kelas.nama_kelas');

            if ($id_guru_spesifik) {
                // Jika ada parameter guru (kasus admin mengedit), gunakan itu
                $jadwalQuery->where('jadwal_pelajaran.id_guru', $id_guru_spesifik);
            } 
            // Jika tidak ada parameter, dan yang login adalah guru, gunakan id guru yang login
            elseif (session()->get('role') === 'guru') {
                $guruModel = new \App\Models\GuruModel();
                $guru = $guruModel->where('id_user', session()->get('user_id'))->first();
                if($guru) {
                    $jadwalQuery->where('jadwal_pelajaran.id_guru', $guru['id']);
                }
            }
            // Jika admin dan tidak ada parameter guru, maka tidak ada filter guru (tampilkan semua)

            $jadwal = $jadwalQuery->findAll();

            return $this->response->setJSON($jadwal);
        }
        return redirect()->back();
    }
}