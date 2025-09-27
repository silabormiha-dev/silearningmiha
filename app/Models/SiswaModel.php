<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields = ['id_user', 'nis', 'nisn', 'id_kelas', 'alamat', 'telepon', 'jenis_kelamin', 'foto_profil'];

    // Menggunakan timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil semua data siswa dengan informasi User dan Kelas
     */
    public function getSiswaWithUserAndKelas()
    {
        return $this->db->table('siswa')
            // TAMBAHKAN 'siswa.foto_profil' DI DALAM SELECT
            ->select('siswa.id, siswa.nis, siswa.nisn, siswa.foto_profil, users.nama_lengkap, kelas.nama_kelas')
            ->join('users', 'users.id = siswa.id_user', 'left')
            ->join('kelas', 'kelas.id = siswa.id_kelas', 'left')
            ->orderBy('kelas.nama_kelas', 'ASC')
            ->orderBy('users.nama_lengkap', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Mengambil satu data siswa spesifik dengan informasi User dan Kelas
     */
    public function findSiswaWithUserAndKelas($id)
    {
        return $this->db->table('siswa')
            ->select('siswa.*, users.nama_lengkap, users.username')
            ->join('users', 'users.id = siswa.id_user', 'left')
            ->where('siswa.id', $id)
            ->get()->getRowArray();
    }
}