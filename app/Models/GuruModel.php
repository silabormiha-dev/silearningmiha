<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table            = 'guru';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id_user', 'nip', 'alamat', 'telepon', 'jabatan', 'foto_profil'];
    protected $useTimestamps    = true;

    /**
     * Mengambil semua data guru dengan data user-nya (untuk halaman tabel)
     */
    public function getGuruWithUser()
    {
        return $this->db->table('guru')
            // TAMBAHKAN 'jabatan' dan 'foto_profil' DI SINI
            ->select('guru.id, guru.nip, guru.telepon, guru.jabatan, guru.foto_profil, users.nama_lengkap, users.username')
            ->join('users', 'users.id = guru.id_user')
            ->get()->getResultArray();
    }

    /**
     * Mengambil satu data guru spesifik dengan data user-nya (untuk halaman edit)
     */
    public function findGuruWithUser($id)
    {
        return $this->db->table('guru')
             // TAMBAHKAN 'jabatan' dan 'foto_profil' DI SINI JUGA
            ->select('guru.id, guru.id_user, guru.nip, guru.alamat, guru.telepon, guru.jabatan, guru.foto_profil, users.nama_lengkap, users.username')
            ->join('users', 'users.id = guru.id_user')
            ->where('guru.id', $id)
            ->get()->getRowArray();
    }
    public function findGuruByIds(array $ids)
    {
        if (empty($ids)) {
            return [];
        }

        return $this->db->table('guru')
            ->select('guru.id, users.nama_lengkap')
            ->join('users', 'users.id = guru.id_user')
            ->whereIn('guru.id', $ids)
            ->get()->getResultArray();
    }
}