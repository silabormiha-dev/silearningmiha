<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianJawabanModel extends Model
{
    protected $table            = 'ujian_jawaban';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['id_ujian_hasil', 'id_bank_soal', 'jawaban_siswa', 'is_ragu'];

    public function getAnalisisJawaban($id_ujian_jadwal, $id_bank_soal)
    {
        // Ambil ID dari semua siswa yang mengikuti ujian ini
        $id_hasil_ujian = $this->db->table('ujian_hasil')
            ->where('id_ujian_jadwal', $id_ujian_jadwal)
            ->select('id')->get()->getResultArray();

        if (empty($id_hasil_ujian)) {
            return [];
        }

        $id_hasil_array = array_column($id_hasil_ujian, 'id');

        // Hitung jumlah jawaban untuk setiap opsi (A, B, C, D, E)
        return $this->db->table('ujian_jawaban')
            ->select('jawaban_siswa, COUNT(id) as jumlah')
            ->where('id_bank_soal', $id_bank_soal)
            ->whereIn('id_ujian_hasil', $id_hasil_array)
            ->groupBy('jawaban_siswa')
            ->get()->getResultArray();
    }
}