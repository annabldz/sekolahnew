<?php

namespace App\Models\Absen;

use CodeIgniter\Model;

class M_siswa extends Model
{
    protected $table = 'absensi_siswa';
    protected $primaryKey = 'id_siswa';
    protected $allowedFields = ['id_user', 'nama_siswa', 'nis', 'code', 'deleted_at'];
    protected $useSoftDeletes = true; // Aktifkan fitur soft delete

    // Ambil data kartu siswa berdasarkan id_user
    public function kartu($id_user)
    {
        return $this->db->table('absensi_siswa')
            ->select('absensi_siswa.id_user, absensi_siswa.nama_siswa, absensi_siswa.nis, absensi_siswa.jenis_kelamin, absensi_siswa.alamat, absensi_user.foto, absensi_siswa.code')
            ->join('absensi_user', 'absensi_siswa.id_user = absensi_user.id_user')
            ->where('absensi_siswa.id_user', $id_user)
            ->get()
            ->getRow();
    }

    // Soft delete siswa + hapus user terkait
    public function softDeleteSiswa($id)
    {
        $siswa = $this->find($id);
        if ($siswa) {
            $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);

            // Hapus juga di tabel user
            $userModel = new \App\Models\Absen\UserModel();
            $userModel->softDeleteUser($siswa['id_user']);
        }
    }

    // Restore siswa + user terkait
    public function restoreSiswa($id)
    {
        $siswa = $this->onlyDeleted()->find($id);
        if ($siswa) {
            $this->update($id, ['deleted_at' => null]);

            // Restore juga user terkait
            $userModel = new \App\Models\Absen\UserModel();
            $userModel->restoreUser($siswa['id_user']);
        }
    }
}
