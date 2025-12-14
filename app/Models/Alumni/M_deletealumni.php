<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_deletealumni extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function softDelete($id_alumni)
    {
        $alumni = $this->db->table('alumni_siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            // Update tabel user
            $this->db->table('alumni_user')
                ->where('id_user', $alumni->user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            // Update tabel alumni
            return $this->db->table('alumni_siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restore($id_alumni)
    {
        $alumni = $this->db->table('alumni_siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            // Restore data user
            $this->db->table('alumni_user')
                ->where('id_user', $alumni->user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            // Restore data alumni
            return $this->db->table('alumni_siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }

    public function getDeletedAlumni()
    {
        return $this->db->table('alumni_siswa')
            ->select('alumni_user.foto, alumni_siswa.nama_siswa, alumni_siswa.nis, alumni_user.email, alumni_siswa.jurusan, alumni_siswa.tahun_lulusan, alumni_siswa.tempat_lahir, alumni_siswa.tanggal_lahir, alumni_siswa.alamat, alumni_siswa.no_hp, alumni_siswa.id_siswa')
            ->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')
            ->where('alumni_user.status_delete', 1)
            ->where('alumni_siswa.tahun_lulusan IS NOT NULL')
            ->get()
            ->getResult();
    }
}
