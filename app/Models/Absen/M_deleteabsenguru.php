<?php 
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_deleteabsenguru extends Model
{
    protected $table = 'data_absensi_guru';
    protected $primaryKey = 'id_absenguru'; // Ganti kalau primary key kamu beda
    protected $allowedFields = ['deleted_at', 'deleted_by', 'kondisi'];

    public function softDelete($id_absenguru)
    {
        $now = date('Y-m-d H:i:s');
        $deleted_by = session()->get('id');

        return $this->db->table('data_absensi_guru')
            ->where('id_absenguru', $id_absenguru)
            ->update([
                'deleted_at' => $now,
                'deleted_by' => $deleted_by,
                'kondisi' => 1
            ]);
    }

    public function restore($id_absenguru)
    {
        return $this->db->table('data_absensi_guru')
            ->where('id_absenguru', $id_absenguru)
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'kondisi' => 0
            ]);
    }

    public function getDeletedAbsensi()
    {
        return $this->db->table('data_absensi_guru')
                        ->join('absensi_guru', 'data_absensi_guru.id_guru = absensi_guru.id_guru')
                        ->join('absensi_user', 'absensi_guru.id_user = absensi_user.id_user')
                        ->select('data_absensi_guru.id_absenguru, absensi_guru.id_user, absensi_guru.nama_guru, absensi_guru.nik, data_absensi_guru.tanggal, data_absensi_guru.jam_absen, data_absensi_guru.jam_masuk, data_absensi_guru.jam_pulang, data_absensi_guru.status')
                        ->get()
                        ->getResult();
    }
}
