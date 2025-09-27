<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianHasilModel extends Model
{
    protected $table            = 'ujian_hasil';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'id_ujian_jadwal',
        'id_siswa',
        'jumlah_benar',
        'jumlah_salah',
        'nilai',
        'status',
        'waktu_mulai',
        'waktu_selesai'
    ];

    public function getHasilByJadwal($id_ujian_jadwal)
    {
        return $this->db->table('ujian_hasil')
            ->select('ujian_hasil.*, users.nama_lengkap, siswa.nis, kelas.nama_kelas')
            ->join('siswa', 'siswa.id = ujian_hasil.id_siswa')
            ->join('users', 'users.id = siswa.id_user')
            ->join('kelas', 'kelas.id = siswa.id_kelas')
            ->where('ujian_hasil.id_ujian_jadwal', $id_ujian_jadwal)
            ->orderBy('users.nama_lengkap', 'ASC')
            ->get()->getResultArray();
    }
}