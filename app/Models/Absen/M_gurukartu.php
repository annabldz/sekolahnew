<?php

namespace App\Models\Absen;

use CodeIgniter\Model;

class M_gurukartu extends Model
{
    protected $table = 'absensi_guru';
    protected $primaryKey = 'id_guru';
    protected $allowedFields = ['id_user', 'nama_guru', 'nik', 'code'];

    public function kartu($id_user)
    {
        return $this->db->table('absensi_guru')
            ->select('absensi_guru.id_user, absensi_guru.nama_guru, absensi_guru.nik, absensi_guru.jenis_kelamin, absensi_guru.alamat, absensi_user.foto, absensi_guru.code')
            ->join('absensi_user', 'absensi_guru.id_user = absensi_user.id_user')
            ->where('absensi_guru.id_user', $id_user)
            ->get()
            ->getRow();
    }
}
