<?php
namespace App\Models\Absen;

use CodeIgniter\Model;

class M_laporan extends Model
{

  public function filtersiswa($kelas, $awal, $akhir)
  {
      return $this->db->table('data_absensi_siswa')
          ->select('absensi_siswa.nama_siswa, absensi_kelas.nama_kelas, data_absensi_siswa.tanggal, data_absensi_siswa.status')
          ->join('absensi_siswa', 'absensi_siswa.id_siswa = data_absensi_siswa.id_siswa')
          ->join('absensi_kelas', 'absensi_kelas.id_kelas = absensi_siswa.id_kelas')
          ->where('absensi_siswa.id_kelas', $kelas)
          ->where('data_absensi_siswa.tanggal >=', $awal)
          ->where('data_absensi_siswa.tanggal <=', $akhir)
          ->get()
          ->getResult();
  }
   
  public function filterguru($namaguru, $awal, $akhir)
  {
      $query = $this->db->table('data_absensi_guru')
          ->select('absensi_guru.nik, absensi_guru.nama_guru, data_absensi_guru.tanggal, data_absensi_guru.jam_absen, data_absensi_guru.status')
          ->join('absensi_guru', 'absensi_guru.id_guru = data_absensi_guru.id_guru')
          ->where('data_absensi_guru.tanggal >=', $awal)
          ->where('data_absensi_guru.tanggal <=', $akhir);
  
      if (!empty($namaguru)) {
          $query->where('absensi_guru.nama_guru', $namaguru); // Filter berdasarkan nama guru jika diisi
      }
  
      return $query->get()->getResult();
  }
  
  
    public function input($table, $data){
      return $this->db->table($table)
              ->insert($data);
    }

    public function nis($qrData)
    {
      return $this->db->table('absensi_siswa')
                  ->where('nis', $qrData)
                  ->get()
                  ->getRow(); 
    }
    public function tampilsiswa($siswa, $tanggal)
    {
      return $this->db->table('data_absensi_siswa')
      ->where('id_siswa', $siswa->id_siswa)
      ->where('tanggal', $tanggal)
      ->get()
      ->getRow();
    
    }
}