<?php

namespace App\Controllers;

use App\Models\GuruModel;
use App\Models\SiswaModel;
use App\Models\KelasModel;
use App\Models\MataPelajaranModel;
use App\Models\JadwalPelajaranModel;
use App\Models\GuruMapelModel;
use App\Models\UjianJadwalModel;

class Home extends BaseController
{
    public function index()
    {
        $data['title'] = 'Dashboard';
        $role = $this->currentUser->role;

        if ($role === 'admin') {
            // Siapkan data untuk dashboard admin
            $data['jumlah_guru'] = (new GuruModel())->countAllResults();
            $data['jumlah_siswa'] = (new SiswaModel())->countAllResults();
            $data['jumlah_kelas'] = (new KelasModel())->countAllResults();
            $data['jumlah_mapel'] = (new MataPelajaranModel())->countAllResults();
            return view('dashboard_admin', $data);

        } elseif ($role === 'guru') {
            // Siapkan data untuk dashboard guru
            $guruModel = new GuruModel();
            $jadwalModel = new JadwalPelajaranModel();
            $guruMapelModel = new GuruMapelModel();

            $guru = $guruModel->where('id_user', $this->currentUser->user_id)->first();
            
            $dayMap = ['Sunday'=>'Minggu', 'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu'];
            $hari_ini = $dayMap[date('l')];

            $data['jadwal_hari_ini'] = $jadwalModel->getJadwalHariIniGuru($guru['id'], $hari_ini);
            $data['jumlah_kelas_diampu'] = $jadwalModel->countKelasByGuru($guru['id']);
            $data['jumlah_mapel_diampu'] = $guruMapelModel->countMapelByGuru($guru['id']);
            
            return view('dashboard_guru', $data);

        } elseif ($role === 'siswa') {
            // Siapkan data untuk dashboard siswa
            $siswaModel = new SiswaModel();
            $jadwalModel = new JadwalPelajaranModel();
            $ujianJadwalModel = new UjianJadwalModel();
            $siswa = $siswaModel->where('id_user', $this->currentUser->user_id)->first();
            
            $dayMap = ['Sunday'=>'Minggu', 'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu'];
            $hari_ini = $dayMap[date('l')];

            $data['jadwal_hari_ini'] = $jadwalModel->getJadwalByKelasDanHari($siswa['id_kelas'], $hari_ini);

            $now = date('Y-m-d H:i:s');
            $data['jadwal_ujian'] = $ujianJadwalModel
                ->join('ujian_peserta', 'ujian_peserta.id_ujian_jadwal = ujian_jadwal.id')
                ->where('ujian_peserta.id_kelas', $siswa['id_kelas'])
                ->where('ujian_jadwal.waktu_mulai <=', $now)
                ->where('ujian_jadwal.waktu_selesai >=', $now)
                ->findAll();
            
            return view('dashboard_siswa', $data);
        }

        // Fallback jika peran tidak dikenali
        return redirect()->to('/login');
    }
}