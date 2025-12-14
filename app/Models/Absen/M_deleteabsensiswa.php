<?php 
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_deleteabsensiswa extends Model
{
    protected $table = 'data_absensi_siswa';
    protected $primaryKey = 'id_absensiswa'; // Ganti kalau primary key kamu beda
    protected $allowedFields = ['deleted_at', 'deleted_by', 'kondisi'];

    public function softDelete($id_absensiswa)
    {
        $now = date('Y-m-d H:i:s');
        $deleted_by = session()->get('id');

        return $this->db->table('data_absensi_siswa')
            ->where('id_absensiswa', $id_absensiswa)
            ->update([
                'deleted_at' => $now,
                'deleted_by' => $deleted_by,
                'kondisi' => 1
            ]);
    }

    public function restore($id_absensiswa)
    {
        return $this->db->table('data_absensi_siswa')
            ->where('id_absensiswa', $id_absensiswa)
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'kondisi' => 0
            ]);
    }

    public function getDeletedAbsensi()
    {
        return $this->db->table('data_absensi_siswa')
                        ->join('absensi_siswa', 'data_absensi_siswa.id_siswa = absensi_siswa.id_siswa')
                        ->join('absensi_user', 'absensi_siswa.id_user = absensi_user.id_user')
                        ->join('absensi_kelas', 'absensi_siswa.id_kelas = absensi_kelas.id_kelas')
                        ->select('data_absensi_siswa.id_absensiswa, absensi_siswa.id_user, absensi_siswa.nama_siswa, absensi_siswa.nis, absensi_kelas.nama_kelas, data_absensi_siswa.tanggal, data_absensi_siswa.jam_absen, data_absensi_siswa.jam_masuk, data_absensi_siswa.jam_pulang, data_absensi_siswa.status')
                        ->get()
                        ->getResult();
    }
}
