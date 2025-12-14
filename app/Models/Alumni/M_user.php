<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_user extends Model
{
    protected $table      = 'alumni_user';
    protected $primaryKey = 'id_user';
    protected $returnType = 'array'; // Bisa 'object' juga jika kamu lebih suka

    protected $allowedFields = [
        'username', 'password', 'email', 'reset_token', 'reset_token_expiry'
    ];
    public function tampilrombel()
    {
        return $this->db->table('alumni_rombel')
            ->select('*')
            ->join('alumni_kelas', 'alumni_rombel.kelas = alumni_kelas.id_kelas')
            ->join('alumni_jurusan', 'alumni_rombel.jurusan = alumni_jurusan.id_jurusan')
            ->where('alumni_rombel.alumni', 1)
            ->get()
            ->getResult();
    }

    public function get_user_by_username($username)
    {
        return $this->where('username', $username)->first();
    }

    public function get_user_by_username_and_password($username, $password)
    {
        return $this->where([
            'username' => $username,
            'password' => $password
        ])->first();
    }

    public function get_user_by_id($id_user)
    {
        return $this->find($id_user);
    }

    public function get_by_token($token)
    {
        return $this->where('reset_token', $token)->first();
    }

    public function update_token($id_user, $token, $expired_at)
    {
        return $this->update($id_user, [
            'reset_token' => $token,
            'reset_token_expiry' => $expired_at
        ]);
    }

    public function update_password($id_user, $hashed_password)
    {
        return $this->update($id_user, [
            'password' => $hashed_password,
            'reset_token' => null,
            'reset_token_expiry' => null
        ]);
    }
}
