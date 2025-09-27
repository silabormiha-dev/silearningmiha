<?php

use App\Models\GuruModel;
use App\Models\SiswaModel;

// Pastikan function ini belum didefinisikan
if (!function_exists('user_profile')) {
    /**
     * Mengambil data profil lengkap dari user yang sedang login
     */
    function user_profile()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return null;
        }

        $role = $session->get('role');
        $userId = $session->get('user_id');

        if ($role == 'guru') {
            $model = new GuruModel();
            // Cari guru berdasarkan id_user
            $profile = $model->where('id_user', $userId)->first();
        } elseif ($role == 'siswa') {
            $model = new SiswaModel();
            // Cari siswa berdasarkan id_user
            $profile = $model->where('id_user', $userId)->first();
        } else {
            // Untuk admin, kita bisa set default
            $profile = [
                'foto_profil' => 'default.svg',
                'jabatan' => 'Administrator'
            ];
        }

        // Gabungkan data session dengan data profil
        return (object) array_merge($session->get(), $profile ?? []);
    }
}