<?php 
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_deleteguru extends Model
{
    protected $table = 'absensi_guru';
    protected $primaryKey = 'id_guru';
    protected $allowedFields = ['id_user']; 

    public function softDelete($id_guru)
    {
        $guru = $this->select('id_user')->where('id_guru', $id_guru)->first();
    
        if ($guru) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');
    
            // Update tabel user
            $this->db->table('absensi_user')
                ->where('id_user', $guru['id_user'])
                ->update([
                    'kondisi'     => 1,
                    'deleted_at'  => $now,
                    'deleted_by'  => $deleted_by
                ]);
    
            // Update tabel guru juga!
            return $this->db->table('absensi_guru')
                ->where('id_guru', $id_guru)
                ->update([
                    'kondisi'     => 1,
                    'deleted_at' => $now,
                    'deleted_by' => $deleted_by
                ]);
        }
    
        return false;
    }
    

    public function restore($id_guru)
    {
        $guru = $this->select('id_user')->where('id_guru', $id_guru)->first();
    
        if ($guru) {
            // Reset tabel user
            $this->db->table('absensi_user')
                ->where('id_user', $guru['id_user'])
                ->update([
                    'kondisi'     => 0,
                    'deleted_at'  => null,
                    'deleted_by'  => null
                ]);
    
            // Reset tabel guru juga
            return $this->db->table('absensi_guru')
                ->where('id_guru', $id_guru)
                ->update([
                    'kondisi'     => 0,
                    'deleted_at' => null,
                    'deleted_by' => null
                ]);
        }
    
        return false;
    }
    

    public function getDeletedGuru()
    {   
        return $this->db->table('absensi_guru')
            ->join('absensi_user', 'absensi_guru.id_user = absensi_user.id_user')
            ->select('absensi_guru.*, absensi_user.kondisi, absensi_user.foto, absensi_user.username, absensi_user.deleted_at, absensi_user.deleted_by') 
            ->where('absensi_user.kondisi', 1)
            ->get()
            ->getResult();  
    }
}
?>
