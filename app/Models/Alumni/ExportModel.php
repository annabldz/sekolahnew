<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class ExportModel extends Model
{
    protected $db;
 protected $table = 'alumni_siswa';  // <-- Nama tabel di database
    protected $primaryKey = 'id_siswa';
    protected $allowedFields = ['nama_siswa', 'nis', 'nama_jurusan', 'foto', 'tahun_lulusan'];
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect(); // CI4-style DB connection
    }

    public function get_alumni_by_year($tahun)
    {
        return $this->db->table('alumni_siswa')
            ->select('alumni_user.foto, alumni_siswa.nama_siswa, alumni_siswa.nis, alumni_user.email, alumni_jurusan.nama_jurusan, alumni_siswa.tahun_lulusan, alumni_siswa.tempat_lahir, alumni_siswa.tanggal_lahir, alumni_siswa.alamat, alumni_siswa.no_hp')
            ->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')
            ->join('alumni_jurusan', 'alumni_siswa.jurusan = alumni_jurusan.id_jurusan')
            ->where('alumni_siswa.tahun_lulusan', $tahun)
            ->get()
            ->getResult(); // Kembalikan dalam bentuk array of object
    }

}
