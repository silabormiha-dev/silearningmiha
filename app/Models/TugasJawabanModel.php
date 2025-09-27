<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasJawabanModel extends Model
{
    protected $table            = 'tugas_jawaban';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_tugas',
        'id_siswa',
        'file_jawaban',
        'nilai',
        'tgl_submit',
        'status_penilaian'
    ];

    protected $useTimestamps = false; // Kita menggunakan tgl_submit manual

    public function getJawabanByTugas($id_tugas)
    {
        return $this->db->table('tugas_jawaban')
            ->select('tugas_jawaban.*, users.nama_lengkap, siswa.nis')
            ->join('siswa', 'siswa.id = tugas_jawaban.id_siswa')
            ->join('users', 'users.id = siswa.id_user')
            ->where('tugas_jawaban.id_tugas', $id_tugas)
            ->orderBy('users.nama_lengkap', 'ASC')
            ->get()->getResultArray();
    }
}