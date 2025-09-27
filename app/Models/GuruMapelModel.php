<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruMapelModel extends Model
{
    protected $table            = 'guru_mapel';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields    = ['id_guru', 'id_mapel'];

    // Model ini tidak memerlukan timestamp
    protected $useTimestamps = false;

    /**
     * Mengambil data pengampu mapel dengan informasi lengkap
     */
    public function getGuruMapelLengkap()
    {
        return $this->db->table('guru_mapel')
            ->select('guru_mapel.id, users.nama_lengkap as nama_guru, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = guru_mapel.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('mata_pelajaran', 'mata_pelajaran.id = guru_mapel.id_mapel')
            ->orderBy('users.nama_lengkap', 'ASC')
            ->orderBy('mata_pelajaran.nama_mapel', 'ASC')
            ->get()->getResultArray();
    }

    // Menghitung jumlah mapel unik yang diajar oleh seorang guru
    public function countMapelByGuru($id_guru)
    {
        return $this->where('id_guru', $id_guru)->distinct()->countAllResults('id_mapel');
    }
}