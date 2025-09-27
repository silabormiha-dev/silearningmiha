<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table            = 'tugas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'judul_tugas',
        'deskripsi',
        'file_tugas',
        'id_mapel',
        'id_guru',
        'id_kelas',
        'tgl_mulai',
        'tgl_selesai'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil semua data tugas, bisa difilter per guru
     */
    public function getTugasLengkap($id_guru = null)
    {
        $builder = $this->db->table('tugas');
        $builder->select('tugas.*, users.nama_lengkap as nama_guru, guru.id_user, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = tugas.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('kelas', 'kelas.id = tugas.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = tugas.id_mapel');

        if ($id_guru !== null) {
            $builder->where('tugas.id_guru', $id_guru);
        }

        return $builder->orderBy('tugas.created_at', 'DESC')->get()->getResultArray();
    }
    /**
     * Mengambil satu data tugas spesifik dengan informasi lengkap
     */
    public function findTugasLengkap($id)
    {
        return $this->db->table('tugas')
            ->select('tugas.*, users.nama_lengkap as nama_guru, guru.id_user, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = tugas.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('kelas', 'kelas.id = tugas.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = tugas.id_mapel')
            ->where('tugas.id', $id)
            ->get()->getRowArray();
    }
}