<?php

namespace App\Models\Absen;
use CodeIgniter\Model;

class M_web extends Model
{
    protected $table = 'absensi_setting'; // atau tabel lain yang kamu pakai
    protected $primaryKey = 'id';
    
    protected $allowedFields = ['nama', 'foto']; // <--- tambahkan ini
}
