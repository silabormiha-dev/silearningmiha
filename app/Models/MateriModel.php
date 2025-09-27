<?php

namespace App\Models;

use CodeIgniter\Model;

class MateriModel extends Model
{
    protected $table            = 'materi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'judul_materi',
        'konten',
        'file_materi',
        'id_mapel',
        'id_guru',
        'id_kelas',
        'tgl_publish',
        'tgl_berakhir'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil semua data materi, bisa difilter per guru
     */
    public function getMateriLengkap($id_guru = null)
    {
        $builder = $this->db->table('materi');
        $builder->select('materi.*, users.nama_lengkap as nama_guru, guru.id_user, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = materi.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('kelas', 'kelas.id = materi.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = materi.id_mapel');

        if ($id_guru !== null) {
            $builder->where('materi.id_guru', $id_guru);
        }

        return $builder->orderBy('materi.created_at', 'DESC')->get()->getResultArray();
    }
    /**
     * Mengambil satu data materi spesifik dengan informasi lengkap
     */
    public function findMateriLengkap($id)
    {
        return $this->db->table('materi')
            ->select('materi.*, users.nama_lengkap as nama_guru, guru.id_user, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = materi.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('kelas', 'kelas.id = materi.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = materi.id_mapel')
            ->where('materi.id', $id)
            ->get()->getRowArray();
    }
    
    public function getMateriByKelas($id_kelas)
    {
        return $this->db->table('materi')
            ->select('materi.*, users.nama_lengkap as nama_guru, mata_pelajaran.nama_mapel')
            ->join('guru', 'guru.id = materi.id_guru')
            ->join('users', 'users.id = guru.id_user')
            ->join('mata_pelajaran', 'mata_pelajaran.id = materi.id_mapel')
            ->where('materi.id_kelas', $id_kelas)
            ->orderBy('materi.created_at', 'DESC')
            ->get()->getResultArray();
    }
}