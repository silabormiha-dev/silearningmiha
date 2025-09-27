<?php

namespace App\Models;

use CodeIgniter\Model;

class GrupSoalModel extends Model
{
    protected $table            = 'grup_soal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nama_grup', 'id_guru', 'id_mapel', 'jumlah_opsi'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Mengambil data grup soal dengan join
     * Bisa difilter berdasarkan id_guru
     */
    public function getGrupSoalLengkap($id_guru = null)
    {
        $builder = $this->db->table('grup_soal');
        $builder->select('grup_soal.*, users.nama_lengkap as nama_guru, mata_pelajaran.nama_mapel, guru.id_user');
        $builder->join('guru', 'guru.id = grup_soal.id_guru');
        $builder->join('users', 'users.id = guru.id_user');
        $builder->join('mata_pelajaran', 'mata_pelajaran.id = grup_soal.id_mapel');

        // Jika ada parameter id_guru, tambahkan kondisi where
        if ($id_guru !== null) {
            $builder->where('grup_soal.id_guru', $id_guru);
        }

        $builder->orderBy('grup_soal.created_at', 'DESC');
        return $builder->get()->getResultArray();
    }
}