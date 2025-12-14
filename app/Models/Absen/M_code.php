<?php 
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_code extends Model
{
    protected $table = 'absensi_siswa'; // Nama tabel di database
    protected $primaryKey = 'id_siswa'; // Primary key (kalau beda, sesuaikan)
    protected $allowedFields = ['nis', 'code']; // Kolom yang bisa di-update

    public function getUserByNIS($nis)
{
    return $this->db->table('absensi_siswa')
        ->select('absensi_siswa.*, absensi_user.*, absensi_kelas.*') // Pilih semua kolom yang diperlukan
        ->join('absensi_user', 'absensi_siswa.id_user = absensi_user.id_user', 'left')
        ->join('absensi_kelas', 'absensi_siswa.id_kelas = absensi_kelas.id_kelas', 'left')
        ->where('absensi_siswa.nis', $nis)
        ->get()
        ->getRow(); // Pastikan hanya satu hasil yang diambil
}
    public function updateQRCode($nis, $fileName)
{
    return $this->db->table('absensi_siswa')
        ->where('nis', $nis)
        ->update(['code' => $fileName]);
}

    public function join2($table, $table2, $table3, $on, $on2){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->get()
						->getResult();
	}
    public function joinsiswa (){
		return $this->db->table('absensi_siswa')
						->join('absensi_user', 'absensi_siswa.id_user=absensi_user.id_user')
						->join('absensi_kelas', 'absensi_siswa.id_kelas=absensi_kelas.id_kelas')
                        ->where('absensi_siswa.nis', $nis) // Tambahkan filter berdasarkan NIS
                        ->get()
						->getRow();

	}
    
}
?>