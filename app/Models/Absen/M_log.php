<?php

namespace App\Models\Absen;
use CodeIgniter\Model;

class M_log extends Model {
    protected $table = 'absensi_log';
    protected $primaryKey = 'id_log';
    protected $allowedFields = ['id_user', 'activity', 'ip_address', 'created_at'];

    public function saveLog($id_user, $activity, $ip_address) {
        return $this->insert([
            'id_user'   => $id_user,
            'activity'  => $activity,
            'ip_address'=> $ip_address,
            'created_at'=> date('Y-m-d H:i:s') // Pastikan format timestamp benar
        ]);
    }
    

    public function getLogs() {
    $this->db->select('absensi_log.*, absensi_user.username, absensi_user.nama AS nama_user');
    $this->db->from('absensi_log');
    $this->db->join('absensi_user', 'absensi_user.id_user = absensi_log.id_user');
    $this->db->order_by('absensi_log.created_at', 'DESC');
    return $this->findAll();
}

public function getAllLogs()
{
    $query = $this->db->table('absensi_log')
        ->select('absensi_log.*, absensi_user.nama as nama_user, absensi_user.username')
        ->join('absensi_user', 'absensi_user.id_user = absensi_log.id_user', 'LEFT') // Pastikan LEFT JOIN
        ->orderBy('absensi_log.created_at', 'DESC')
        ->get();

    if (!$query) {
        return []; // Jika query gagal, kembalikan array kosong agar tidak error
    }

    return $query->getResultArray(); // Ubah ke getResultArray() jika ingin array, atau getResult() untuk objek
}

public function getLogsByUser($id_user)
    {
        return $this->where('id_user', $id_user)->findAll();
    }
}