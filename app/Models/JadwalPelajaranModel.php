<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalPelajaranModel extends Model
{
    protected $table            = 'jadwal_pelajaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['id_kelas', 'id_mapel', 'id_guru', 'hari', 'id_jam_pelajaran'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getJadwalLengkap($id_guru = null)
    {
        $builder = $this->db->table('jadwal_pelajaran');
        $builder->select('
                jadwal_pelajaran.id, 
                jadwal_pelajaran.hari, 
                jam_pelajaran.jam_mulai, 
                jam_pelajaran.jam_selesai, 
                kelas.nama_kelas, 
                mata_pelajaran.nama_mapel, 
                users.nama_lengkap as nama_guru,
                jadwal_pelajaran.id_kelas,
                jadwal_pelajaran.id_mapel,
                jadwal_pelajaran.id_guru
            ')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.id_kelas', 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mapel', 'left')
            ->join('guru', 'guru.id = jadwal_pelajaran.id_guru', 'left')
            ->join('users', 'users.id = guru.id_user', 'left')
            ->join('jam_pelajaran', 'jam_pelajaran.id = jadwal_pelajaran.id_jam_pelajaran', 'left');

        if ($id_guru !== null) {
            $builder->where('jadwal_pelajaran.id_guru', $id_guru);
        }

        return $builder->orderBy('FIELD(jadwal_pelajaran.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")')
            ->orderBy('jam_pelajaran.jam_mulai', 'ASC')
            ->get()->getResultArray();
    }

    public function getJadwalByKelasDanHari($id_kelas, $hari)
    {
        return $this->db->table('jadwal_pelajaran')
            ->select('jam_pelajaran.jam_mulai, jam_pelajaran.jam_selesai, mata_pelajaran.nama_mapel, users.nama_lengkap as nama_guru')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mapel', 'left')
            ->join('guru', 'guru.id = jadwal_pelajaran.id_guru', 'left')
            ->join('users', 'users.id = guru.id_user', 'left')
            ->join('jam_pelajaran', 'jam_pelajaran.id = jadwal_pelajaran.id_jam_pelajaran', 'left') // Join ke tabel jam
            ->where('jadwal_pelajaran.id_kelas', $id_kelas)
            ->where('jadwal_pelajaran.hari', $hari)
            ->orderBy('jam_pelajaran.jam_mulai', 'ASC') // Order by jam dari tabel jam
            ->get()->getResultArray();
    }
    /**
     * FUNGSI YANG HILANG ADA DI SINI
     * Mengambil daftar kelas unik yang diajar oleh seorang guru
     */
    public function getKelasByGuru($id_guru)
    {
        return $this->select('kelas.id, kelas.nama_kelas')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.id_kelas')
            ->where('jadwal_pelajaran.id_guru', $id_guru)
            ->distinct()
            ->findAll();
    }
        // Menghitung jumlah kelas unik yang diajar oleh seorang guru
    public function countKelasByGuru($id_guru)
    {
        return $this->where('id_guru', $id_guru)->distinct()->countAllResults('id_kelas');
    }

    // Mengambil jadwal guru pada hari tertentu
    public function getJadwalHariIniGuru($id_guru, $hari)
    {
        return $this->db->table('jadwal_pelajaran')
            ->select('jam_pelajaran.jam_mulai, jam_pelajaran.jam_selesai, mata_pelajaran.nama_mapel, kelas.nama_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mapel')
            ->join('kelas', 'kelas.id = jadwal_pelajaran.id_kelas')
            ->join('jam_pelajaran', 'jam_pelajaran.id = jadwal_pelajaran.id_jam_pelajaran', 'left')
            ->where('jadwal_pelajaran.id_guru', $id_guru)
            ->where('jadwal_pelajaran.hari', $hari)
            ->orderBy('jam_pelajaran.jam_mulai', 'ASC')
            ->get()->getResultArray();
    }
}