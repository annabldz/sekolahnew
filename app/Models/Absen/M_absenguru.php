<?php
namespace App\Models\Absen;
use CodeIgniter\Model;

class M_absenguru extends Model
{

protected $table = 'data_absensi_guru'; // Sesuaikan dengan tabel utama model ini
protected $primaryKey = 'id_absenguru'; // Sesuaikan dengan primary key tabel
protected $allowedFields = ['id_guru', 'tanggal', 'jam_absen', 'status', 'jam_masuk', 'jam_pulang', 'updated_at', 'updated_by', 'deleted_at', 'deleted_by', 'created_at', 'created_by']; // Sesuaikan dengan kolom yang bisa diinput

}
?>