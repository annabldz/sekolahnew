<?php namespace App\Models\Alumni;

use CodeIgniter\Model;

class RombelModel extends Model
{
    protected $table = 'alumni_rombel';
    protected $primaryKey = 'id_rombel';
    protected $allowedFields = ['kelas', 'jurusan', 'jenjang', 'nama_r'];

    public function getAllWithRelations()
    {
        return $this->select('alumni_rombel.id_rombel, CONCAT(alumni_kelas.nama_kelas, " ", alumni_jurusan.jurusan_detail, " ", alumni_rombel.nama_r) as label')
                    ->join('alumni_kelas', 'alumni_kelas.id_kelas = alumni_rombel.kelas')
                    ->join('alumni_jurusan', 'alumni_jurusan.id_jurusan = alumni_rombel.jurusan')
                    ->join('alumni_jenjang', 'alumni_jenjang.id_jenjang = alumni_rombel.jenjang')
                    ->whereIn('alumni_kelas.nama_kelas', [9, 12])

                    ->findAll();
    }
}
