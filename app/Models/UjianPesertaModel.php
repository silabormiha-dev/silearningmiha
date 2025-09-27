<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianPesertaModel extends Model
{
    protected $table            = 'ujian_peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields    = ['id_ujian_jadwal', 'id_kelas'];

    // Model ini tidak memerlukan timestamp
    protected $useTimestamps = false;

    public function getKelasByJadwal($id_ujian_jadwal)
    {
        return $this->db->table('ujian_peserta')
            ->select('kelas.id, kelas.nama_kelas')
            ->join('kelas', 'kelas.id = ujian_peserta.id_kelas')
            ->where('ujian_peserta.id_ujian_jadwal', $id_ujian_jadwal)
            ->get()->getResultArray();
    }
}