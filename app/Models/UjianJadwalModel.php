<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianJadwalModel extends Model
{
    protected $table            = 'ujian_jadwal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'nama_ujian',
        'id_grup_soal',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_menit',
        'token'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil data jadwal ujian dengan informasi grup soal dan mapel.
     * Bisa difilter berdasarkan ID jadwal.
     */
    public function getJadwalLengkap($id_jadwal = null)
    {
        $builder = $this->db->table('ujian_jadwal');
        $builder->select('ujian_jadwal.*, grup_soal.nama_grup, mata_pelajaran.nama_mapel');
        $builder->join('grup_soal', 'grup_soal.id = ujian_jadwal.id_grup_soal');
        $builder->join('mata_pelajaran', 'mata_pelajaran.id = grup_soal.id_mapel');

        if ($id_jadwal !== null) {
            // Jika ada ID, cari satu jadwal spesifik
            return $builder->where('ujian_jadwal.id', $id_jadwal)->get()->getRowArray();
        } else {
            // Jika tidak ada ID, ambil semua jadwal
            return $builder->orderBy('ujian_jadwal.waktu_mulai', 'DESC')->get()->getResultArray();
        }
    }
}