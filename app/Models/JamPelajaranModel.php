<?php

namespace App\Models;

use CodeIgniter\Model;

class JamPelajaranModel extends Model
{
    protected $table            = 'jam_pelajaran';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_jam', 'jam_mulai', 'jam_selesai'];
    protected $useTimestamps    = true;
}