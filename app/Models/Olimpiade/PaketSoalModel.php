<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class PaketSoalModel extends Model
{
    protected $table = 'olimpiade_paket_soal';
    protected $primaryKey = 'id_paket';
    protected $allowedFields = ['nama_paket', 'kelas', 'jumlah_soal', 'deskripsi', 'dibuat_oleh', 'created_at', 'updated_at', 'deleted_at'];
    protected $useTimestamps = false;

   public function nih()
    {
        return $this->db->table('olimpiade_paket_soal')
            ->select('olimpiade_paket_soal.*, olimpiade_user.username, olimpiade_kelas.tingkat, COUNT(olimpiade_paket_soal_detail.id_soal) as jumlah_soal')
            ->join('olimpiade_user', 'olimpiade_paket_soal.dibuat_oleh = olimpiade_user.id_user')
            ->join('olimpiade_kelas', 'olimpiade_paket_soal.kelas = olimpiade_kelas.id_kelas')
            ->join('olimpiade_paket_soal_detail', 'olimpiade_paket_soal_detail.id_paket = olimpiade_paket_soal.id_paket', 'left')
            ->where('olimpiade_paket_soal.status_delete', 0)
            ->groupBy('olimpiade_paket_soal.id_paket')
            ->get()
            ->getResult();
    }

    
}
