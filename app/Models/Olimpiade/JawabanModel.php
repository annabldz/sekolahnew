<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class JawabanModel extends Model
{
    protected $table = 'olimpiade_jawaban';
    protected $primaryKey = 'id_jawaban';
    protected $allowedFields = ['id_sesi', 'id_soal', 'jawaban', 'benar', 'waktu_jawab'];
    // JawabanModel.php
    public function getByPaketAndRombel($id_paket, $id_rombel)
    {
    return $this->db->table('olimpiade_siswa s')
        ->select('u.nama as nama_siswa, COUNT(j.id_jawaban) AS total_soal, SUM(j.benar) AS total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) AS nilai, r.nama_rombel, k.tingkat, sek.nama_sekolah')
        ->join('olimpiade_user u', 'u.id_user = s.id_user')
        ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
        ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
        ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
        ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
        ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
        ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
        ->join('olimpiade_jawaban j', 'j.id_sesi = su.id_sesi')
        ->where('ps.id_paket', $id_paket)
        ->where('r.id_rombel', $id_rombel)
        ->where('j.status_delete', 0)
        ->groupBy('s.id_siswa, u.nama')
        ->orderBy('nilai', 'DESC')
        ->get()->getResult();
}

}
