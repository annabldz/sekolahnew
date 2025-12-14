<?php
namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class PaketSoalDetailModel extends Model
{
    protected $table = 'olimpiade_paket_soal_detail';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = [
        'id_paket', 'id_soal', 'status_delete', 'created_at', 'updated_at', 'deleted_at'
    ];

    public function nih(){
		return $this->db->table('olimpiade_paket_soal_detail')
                    ->select('olimpiade_paket_soal.*, olimpiade_user.username, olimpiade_kelas.tingkat')
                    ->join('olimpiade_user', 'olimpiade_paket_soal.dibuat_oleh=olimpiade_user.id_user')
                    ->join('olimpiade_kelas', 'olimpiade_paket_soal.kelas=olimpiade_kelas.id_kelas')
					->get()
					->getResult();
	}

    public function getSoalByToken($id_token)
    {
        return $this->db->table('olimpiade_paket_soal_detail d')
            ->select('s.id_soal, s.pertanyaan, s.opsi_a, s.opsi_b, s.opsi_c, s.opsi_d')
            ->join('olimpiade_token_ujian t', 'd.id_paket = t.id_paket')
            ->join('olimpiade_soal s', 's.id_soal = d.id_soal')
            ->where('t.id_token', $id_token)
            ->where('d.status_delete', 0)
            ->get()
            ->getResultArray();
    }
}
