<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields    = ['nama_kelas', 'tingkat', 'id_wali_kelas', 'id_tahun_pelajaran'];

    // Menggunakan timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil semua data kelas dengan informasi Wali Kelas dan Tahun Pelajaran
     */
    public function getAllKelasInfo()
    {
        return $this->db->table('kelas')
            ->select('kelas.id, kelas.nama_kelas, kelas.tingkat, users.nama_lengkap as nama_wali_kelas, tahun_pelajaran.tahun, tahun_pelajaran.semester')
            ->join('guru', 'guru.id = kelas.id_wali_kelas', 'left') // LEFT JOIN untuk wali kelas
            ->join('users', 'users.id = guru.id_user', 'left') // LEFT JOIN untuk nama wali kelas
            ->join('tahun_pelajaran', 'tahun_pelajaran.id = kelas.id_tahun_pelajaran', 'left') // LEFT JOIN untuk tahun pelajaran
            ->orderBy('kelas.tingkat', 'ASC')
            ->orderBy('kelas.nama_kelas', 'ASC')
            ->get()->getResultArray();
    }
}