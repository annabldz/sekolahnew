<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_log extends Model
{
    protected $table            = 'alumni_log';
    protected $primaryKey       = 'id_log';
    protected $allowedFields    = ['id_user', 'activity', 'ip_address', 'created_at'];
    protected $useTimestamps    = false;

    public function saveLog($data)
    {
        return $this->insert($data);
    }

    public function getLogs()
    {
        return $this->db->table($this->table)
            ->select('alumni_log.*, alumni_user.username')
            ->join('alumni_user', 'alumni_user.id_user = alumni_log.id_user')
            ->orderBy('alumni_log.created_at', 'DESC')
            ->get()
            ->getResult();
    }

    public function getAllLogs()
    {
        $builder = $this->db->table($this->table);
        $query = $builder
            ->select('alumni_log.*, alumni_user.nama as nama_user, alumni_user.username')
            ->join('alumni_user', 'alumni_user.id_user = alumni_log.id_user', 'left')
            ->orderBy('alumni_log.created_at', 'DESC')
            ->get();

        if ($query->getNumRows() === 0) {
            return [];
        }

        return $query->getResultArray();
    }

    public function getLogsByUser($id_user)
    {
        return $this->where('id_user', $id_user)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function hasLoginActivity($id_user)
    {
        return $this->where('id_user', $id_user)
                    ->like('activity', 'login')
                    ->countAllResults() > 0;
    }
}
