<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_absen extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }
public function getAlumniSMP($tahun = null, $jurusan = null)
    {
        $builder = $this->db->table('alumni_siswa')
            ->select('alumni_user.foto, alumni_siswa.nama_siswa, alumni_siswa.nis, alumni_user.email, alumni_jurusan.nama_jurusan, alumni_siswa.tahun_lulusan, alumni_siswa.tempat_lahir, alumni_siswa.tanggal_lahir, alumni_siswa.alamat, alumni_siswa.no_hp')
            ->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')
            ->join('alumni_jurusan', 'alumni_siswa.jurusan = alumni_jurusan.id_jurusan')
            ->where('alumni_jurusan.nama_jurusan', 'SMP Permata Harapan');

        if ($tahun) {
            $builder->where('alumni_siswa.tahun_lulusan', $tahun);
        }

        return $builder->orderBy('alumni_jurusan.nama_jurusan', 'ASC')->orderBy('alumni_siswa.nama_siswa', 'asc')->get()->getResult();
    }

    public function getAlumniSMK($tahun = null, $jurusan = null)
    {
        $builder = $this->db->table('alumni_siswa')
            ->select('alumni_user.foto, alumni_siswa.nama_siswa, alumni_siswa.nis, alumni_user.email, alumni_jurusan.nama_jurusan, alumni_siswa.tahun_lulusan, alumni_siswa.tempat_lahir, alumni_siswa.tanggal_lahir, alumni_siswa.alamat, alumni_siswa.no_hp')
            ->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')
            ->join('alumni_jurusan', 'alumni_siswa.jurusan = alumni_jurusan.id_jurusan')
            ->where('alumni_jurusan.nama_jurusan !=', 'SMP Permata Harapan');

        if ($tahun) {
            $builder->where('alumni_siswa.tahun_lulusan', $tahun);
        }

        return $builder->orderBy('alumni_jurusan.nama_jurusan', 'ASC')->orderBy('alumni_siswa.nama_siswa', 'asc')->get()->getResult();
    }
    public function tampil($table, $by)
    {
        return $this->db->table($table)->orderBy($by, 'DESC')->get()->getResult();
    }
public function getBackgroundByJurusan($jurusan)
{
    $id_background = ($jurusan == 'SMP Permata Harapan') ? 1 : 2;

    return $this->db->table('alumni_background')
    ->where('id_background', $id_background)
    ->get()
    ->getRow();

}
    public function settings()
    {
        return $this->db->table('alumni_setting')->orderBy('id', 'ASC')->get()->getRow();
    }

    public function tampiluser($table, $by)
    {
        return $this->db->table($table)->where('alumni_user.status_delete', 0)->orderBy($by, 'ASC')->get()->getResult();
    }

    public function hei($table, $by, $where)
    {
        return $this->db->table($table)->where($where)->orderBy($by, 'ASC')->get()->getResult();
    }

    public function join($table, $table2, $on)
    {
        return $this->db->table($table)->join($table2, $on)->orderBy('created_at', 'DESC')->get()->getResult();
    }

    public function join2($table, $table2, $table3, $on, $on2)
    {
        return $this->db->table($table)->join($table2, $on)->join($table3, $on2)->get()->getResult();
    }

    public function jwhere($table, $table2, $on, $where)
    {
        return $this->db->table($table)->join($table2, $on)->where($where)->get()->getResult();
    }

    public function jwhere1($table, $table2, $on, $where)
    {
        return $this->db->table($table)->join($table2, $on)->where($where)->get()->getRow();
    }

    public function joinw($table, $table2, $on, $w)
    {
        return $this->db->table($table)->join($table2, $on)->where($w)->get()->getRow();
    }

    public function create($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function input($table, $data)
    {
        return $this->db->table($table)->insert($data);
    }

    public function hapus($table, $where)
    {
        return $this->db->table($table)->where($where)->delete();
    }

    public function getWhere($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getRow();
    }

    public function getWhere2($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getRowArray();
    }

    public function edit($table, $data, $condition = [])
    {
        return $this->db->table($table)->where($condition)->update($data);
    }

    public function alumni()
    {
        return $this->db->table('alumni_siswa')->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')->join('alumni_jurusan', 'alumni_siswa.jurusan=alumni_jurusan.id_jurusan')->where('alumni_siswa.tahun_lulusan IS NOT NULL')->where('alumni_siswa.status_delete', 0)->get()->getResult();
    }

    public function inputalumni($table1, $table2, $on)
    {
        return $this->db->table($table1)->join($table2, $on)->orderBy("$table1.created_at", 'DESC')->get()->getResult();
    }

    public function getDistinctTahunLulusan()
    {
        return $this->db->table('alumni_siswa')->select('tahun_lulusan')->distinct()->orderBy('tahun_lulusan', 'ASC')->get()->getResult();
    }

    public function getAlumniByTahun($tahun)
    {
        $builder = $this->db->table('alumni_siswa')
            ->select('alumni_user.foto, alumni_siswa.nama_siswa, alumni_siswa.nis, alumni_user.email, alumni_jurusan.nama_jurusan, alumni_siswa.tahun_lulusan, alumni_siswa.tempat_lahir, alumni_siswa.tanggal_lahir, alumni_siswa.alamat, alumni_siswa.no_hp')
            ->join('alumni_user', 'alumni_siswa.user = alumni_user.id_user')
            ->join('alumni_jurusan', 'alumni_siswa.jurusan = alumni_jurusan.id_jurusan');

        if ($tahun) {
            $builder->where('alumni_siswa.tahun_lulusan', $tahun);
        }

        return $builder->orderBy('alumni_siswa.jurusan', 'DESC')->orderBy('alumni_siswa.nama_siswa', 'ASC')->get()->getResult();
    }

    public function getBackground()
    {
        return $this->db->table('alumni_background')->get()->getRow();
    }

    public function updateBackground($image_path)
    {
        return $this->db->table('alumni_background')->update(['image_path' => $image_path]);
    }

    public function join_where($table1, $table2, $on, $where)
    {
        return $this->db->table($table1)->join($table2, $on)->where($where)->get()->getResult();
    }

    public function activity()
    {
        return $this->db->table('alumni_log')->join('alumni_user', 'alumni_log.id_user = alumni_user.id_user')->get()->getResult();
    }
}
  