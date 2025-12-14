<?php

namespace App\Models\Olimpiade;
use CodeIgniter\Model;

class M_belajar extends Model
{
	public function tampil($table,$by){
		return $this->db->table($table)
						->orderby($by,'asc')
						->get()
						->getResult();
	}
	public function settings()
    {
        return $this->db->table('olimpiade_setting')->orderBy('id', 'ASC')->get()->getRow();
    }
	public function profile(){
		$id = session()->get('id'); 

	return $this->db->table('olimpiade_user')
					->join('olimpiade_level', 'olimpiade_user.level=olimpiade_level.id_level', 'left')
					->where('olimpiade_user.id_user', $id)
					->get()
					->getRow();
	}
	public function user(){
		return $this->db->table('olimpiade_user')
					->join('olimpiade_level', 'olimpiade_user.level=olimpiade_level.id_level', 'left')
					->where('olimpiade_user.status_delete', 0)
					->get()
					->getResult();
	}
	public function log(){
		return $this->db->table('olimpiade_log')
					->select('olimpiade_log.*, olimpiade_user.username')
					->join('olimpiade_user', 'olimpiade_user.id_user=olimpiade_log.id_user')
					->get()
					->getResult();
	}
	public function userdelete(){
		return $this->db->table('olimpiade_user')
					->join('olimpiade_level', 'olimpiade_user.level=olimpiade_level.id_level', 'left')
					->where('olimpiade_user.status_delete', 1)
					->get()
					->getResult();
	}
	public function siswadelete(){
		return $this->db->table('olimpiade_siswa')
					->join('olimpiade_user', 'olimpiade_siswa.id_user=olimpiade_user.id_user')
					->join('olimpiade_user', 'olimpiade_siswa.id_user=olimpiade_user.id_user')
					->join('olimpiade_rombel', 'olimpiade_siswa.id_rombel=olimpiade_rombel.id_rombel')
					->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas = olimpiade_kelas.id_kelas')
					->join('olimpiade_sekolah', 'olimpiade_rombel.id_sekolah=olimpiade_sekolah.id_sekolah')
					->where('olimpiade_siswa.status_delete', 1)
					->get()
					->getResult();
	}
	public function getSiswaDetailById($id)
	{
		return $this->db->table('olimpiade_siswa')
			->select('olimpiade_siswa.*, olimpiade_user.nama, olimpiade_user.username, olimpiade_user.foto, olimpiade_user.id_user, olimpiade_rombel.nama_rombel, olimpiade_kelas.tingkat, olimpiade_sekolah.nama_sekolah, olimpiade_rombel.id_sekolah, olimpiade_kelas.id_kelas')
			->join('olimpiade_user', 'olimpiade_user.id_user = olimpiade_siswa.id_user')
			->join('olimpiade_rombel', 'olimpiade_rombel.id_rombel = olimpiade_siswa.id_rombel', 'left')
			->join('olimpiade_kelas', 'olimpiade_kelas.id_kelas = olimpiade_rombel.id_kelas', 'left')
			->join('olimpiade_sekolah', 'olimpiade_sekolah.id_sekolah = olimpiade_rombel.id_sekolah')
			->where('olimpiade_siswa.id_siswa', $id)
			->get()
			->getRow();
	}

	public function gurudelete(){
		return $this->db->table('olimpiade_guru')
					->join('olimpiade_user', 'olimpiade_guru.id_user=olimpiade_user.id_user')
					->join('olimpiade_sekolah', 'olimpiade_guru.sekolah=olimpiade_sekolah.id_sekolah')
					->where('olimpiade_guru.status_delete', 1)
					->get()
					->getResult();
	}
	
	public function level(){
		return $this->db->table('olimpiade_level')	
					->get()
					->getResult();
	}
	public function kelas(){
		return $this->db->table('olimpiade_kelas')	
					->WHERE('olimpiade_kelas.status_delete', 0)
					->get()
					->getResult();
	}
	public function kelasdelete(){
		return $this->db->table('olimpiade_kelas')
					->where('olimpiade_kelas.status_delete', 1)
					->get()
					->getResult();
	}
	public function rombel(){
		return $this->db->table('olimpiade_rombel')	
					->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas=olimpiade_kelas.id_kelas')
					->join('olimpiade_sekolah', 'olimpiade_rombel.id_sekolah=olimpiade_sekolah.id_sekolah')
					->WHERE('olimpiade_rombel.status_delete', 0)
					->get()
					->getResult();
	}
	public function rombeldelete(){
		return $this->db->table('olimpiade_rombel')
					->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas=olimpiade_kelas.id_kelas')
					->join('olimpiade_sekolah', 'olimpiade_rombel.id_sekolah=olimpiade_sekolah.id_sekolah')
					->where('olimpiade_rombel.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleterombel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_rombel')
                	->where('id_rombel', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restorerombel($id_alumni)
    {
        return $this->db->table('olimpiade_rombel')
               		->where('id_rombel', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function mapel(){
		return $this->db->table('olimpiade_mapel')	
					->WHERE('olimpiade_mapel.status_delete', 0)
					->get()
					->getResult();
	}
	public function mapeldelete(){
		return $this->db->table('olimpiade_mapel')
					->where('olimpiade_mapel.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleteMapel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_mapel')
                	->where('id_mapel', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restoreMapel($id_alumni)
    {
        return $this->db->table('olimpiade_mapel')
               		->where('id_mapel', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function leveldelete(){
		return $this->db->table('olimpiade_level')
					->where('olimpiade_level.status_delete', 1)
					->get()
					->getResult();
	}
	public function sekolah(){
		return $this->db->table('olimpiade_sekolah')	
					->where('olimpiade_sekolah.status_delete', 0)
					->get()
					->getResult();
	}
	public function sekolahdelete(){
		return $this->db->table('olimpiade_sekolah')
					->where('olimpiade_sekolah.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleteLevel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_level')
                	->where('id_level', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }
 
    public function restoreLevel($id_alumni)
    {
        return $this->db->table('olimpiade_level')
               		->where('id_level', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDeletekelas($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_kelas')
                	->where('id_kelas', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restorekelas($id_alumni)
    {
        return $this->db->table('olimpiade_kelas')
               		->where('id_kelas', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDeletesekolah($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_sekolah')
                	->where('id_sekolah', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restoresekolah($id_alumni)
    {
        return $this->db->table('olimpiade_sekolah')
               		->where('id_sekolah', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDelete($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_user')
                	->where('id_user', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restore($id_alumni)
    {
        return $this->db->table('olimpiade_user')
               		->where('id_user', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function paketdelete(){
		return $this->db->table('olimpiade_paket_soal')
                    ->select('olimpiade_paket_soal.*, olimpiade_user.username, olimpiade_kelas.tingkat')
                    ->join('olimpiade_user', 'olimpiade_paket_soal.dibuat_oleh=olimpiade_user.id_user')
                    ->join('olimpiade_kelas', 'olimpiade_paket_soal.kelas=olimpiade_kelas.id_kelas')
                    ->where('olimpiade_paket_soal.status_delete', 1)
					->get()
					->getResult();
	}

	public function softDeletepaket($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('olimpiade_paket_soal')
                	->where('id_paket', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }
 
    public function restorepaket($id_alumni)
    {
        return $this->db->table('olimpiade_paket_soal')
               		->where('id_paket', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function getRombelById($id_rombel)
{
    return $this->db->table('olimpiade_rombel')
        ->where('id_rombel', $id_rombel)
        ->get()
        ->getRow(); // BUKAN getResult()
}
public function getAllSekolah()
{
    return $this->db->table('olimpiade_sekolah')->get()->getResultArray();
}

	public function siswa(){
		return $this->db->table('olimpiade_siswa')
					->join('olimpiade_user', 'olimpiade_siswa.id_user=olimpiade_user.id_user')
					->join('olimpiade_rombel', 'olimpiade_siswa.id_rombel=olimpiade_rombel.id_rombel')
					->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas = olimpiade_kelas.id_kelas')
					->join('olimpiade_sekolah', 'olimpiade_rombel.id_sekolah=olimpiade_sekolah.id_sekolah')
					->where('olimpiade_siswa.status_delete', 0)
					->get()
					->getResult();
	}
	public function guru(){
		return $this->db->table('olimpiade_guru')
					->join('olimpiade_user', 'olimpiade_guru.id_user=olimpiade_user.id_user')
					->join('olimpiade_sekolah', 'olimpiade_guru.sekolah=olimpiade_sekolah.id_sekolah')
					->where('olimpiade_guru.status_delete', 0)
					->get()
					->getResult();
	}
	public function hei($table,$by, $where){
		return $this->db->table($table)
						->orderby($by,'asc')
						->where($where)
						->get()
						->getResult();
	}
	public function join($table, $table2, $on){
		return $this->db->table($table)
						->join($table2,$on)
						->get()
						->getResult();
	}

	public function jwhere($table, $table2, $on,$where){
		return $this->db->table($table)
						->join($table2,$on)
						->where($where)
						->get()
						->getResult();
	}
	public function jwhere1($table, $table2, $on,$where){
		return $this->db->table($table)
						->join($table2,$on)
						->where($where)
						->get()
						->getRow();
	}
	public function jsiswa($table, $table2, $table3, $table4, $on, $on2, $on3, $where){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->join($table4,$on3)
						->where($where)
						->get()
						->getRow();
	}
	public function jguru($table, $table2, $table3, $on, $on2, $where){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->where($where)
						->get()
						->getRow();
	}
	public function jrombel($where){
		return $this->db->table('olimpiade_rombel')
						->select('olimpiade_rombel.*, olimpiade_kelas.tingkat, olimpiade_sekolah.nama_sekolah, olimpiade_rombel.id_sekolah')
						->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas=olimpiade_kelas.id_kelas')
						->join('olimpiade_sekolah', 'olimpiade_rombel.id_sekolah=olimpiade_sekolah.id_sekolah')
						->where($where)
						->get()
						->getRow();
	}
	public function create($data){
		$query = $this->db->table($this->table)
						  ->insert($data);
						  return $query;
	}
	
	public function input($table, $data){
		 $this->db->table($table)
						->insert($data);
						return $this->db->insertID();
	}

	public function hapus($table, $where){
		return $this->db->table($table)
						->delete($where);
	}
	public function getWhere($table, $where){
		return $this->db->table($table)
						->getWhere($where)
						->getRow();
	}
	public function edit($table,$data,$where){
		return $this->db->table($table)
						->update($data,$where);
	}
	public function joinw($table, $table2, $on, $w){  
		return $this->db->table($table)
						->join($table2,$on)
						->where($w)
						->get()
						->getRow();
	}
	public function deletesiswa($id_alumni)
    {
        $alumni = $this->db->table('olimpiade_siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            $this->db->table('olimpiade_user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            return $this->db->table('olimpiade_siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restoresiswa($id_alumni)
    {
        $alumni = $this->db->table('olimpiade_siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $this->db->table('olimpiade_user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            return $this->db->table('olimpiade_siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }
	public function deleteguru($id_alumni)
    {
        $alumni = $this->db->table('olimpiade_guru')
            ->where('id_guru', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            $this->db->table('olimpiade_user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            return $this->db->table('olimpiade_guru')
                ->where('id_guru', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restoreguru($id_alumni)
    {
        $alumni = $this->db->table('olimpiade_guru')
            ->where('id_guru', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $this->db->table('olimpiade_user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            return $this->db->table('olimpiade_guru')
                ->where('id_guru', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }
}

