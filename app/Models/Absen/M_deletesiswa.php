<?php 
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_deletesiswa extends Model
{
    protected $table = 'absensi_siswa';
    protected $primaryKey = 'id_siswa';
    protected $allowedFields = ['id_user']; 

    public function softDelete($id_siswa)
    {
        $siswa = $this->select('id_user')->where('id_siswa', $id_siswa)->first();
        if ($siswa) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            // Update user
            $this->db->table('absensi_user')
                ->where('id_user', $siswa['id_user'])
                ->update([
                    'kondisi'     => 1,
                    'deleted_at'  => $now,
                    'deleted_by'  => $deleted_by
                ]);

            // Update siswa juga
            return $this->db->table('absensi_siswa')
                ->where('id_siswa', $id_siswa)
                ->update([
                    'kondisi'     => 1,
                    'deleted_at' => $now,
                    'deleted_by' => $deleted_by
                ]);
        }
        return false;
    }

    public function restore($id_siswa)
    {
        $siswa = $this->select('id_user')->where('id_siswa', $id_siswa)->first();
        if ($siswa) {
            // Reset user
            $this->db->table('absensi_user')
                ->where('id_user', $siswa['id_user'])
                ->update([
                    'kondisi'     => 0,
                    'deleted_at'  => null,
                    'deleted_by'  => null
                ]);

            // Reset siswa juga
            return $this->db->table('absensi_siswa')
                ->where('id_siswa', $id_siswa)
                ->update([
                    'kondisi'     => 0,
                    'deleted_at' => null,
                    'deleted_by' => null
                ]);
        }
        return false;
    }

    public function getDeletedSiswa()
    {   
        return $this->db->table('absensi_siswa')
            ->join('absensi_user', 'absensi_siswa.id_user = absensi_user.id_user')
            ->select('absensi_siswa.*, absensi_user.kondisi, absensi_user.foto, absensi_user.username') 
            ->where('absensi_user.kondisi', 1)
            ->get()
            ->getResult();  
    }
}
