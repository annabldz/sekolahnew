<?php

namespace App\Models\Absen;
use CodeIgniter\Model;

class M_user extends Model
{
    protected $table = 'absensi_user'; // Sesuaikan dengan nama tabel di database

	protected $useTimestamps = true;


    // Sebelum insert, tambahkan created_by
	protected function setCreatedBy(array $data)
{
    $session = session();
    $userID = $session->get('id');

    if ($userID) {
        $data['data']['created_by'] = $userID;
    }

    return $data;
}

protected function setUpdatedBy(array $data)
{
    $session = session();
    $userID = $session->get('id');

    if ($userID) {
        $data['data']['updated_by'] = $userID;
    }

    return $data;
}

	
	protected function beforeDelete(array $data)
{
    $session = session();
    $userID = $session->get('id');

    if ($userID && isset($data['id'])) {
        // Jika `id` adalah array, update semua ID yang ada
        $this->whereIn('id', $data['id'])->set(['deleted_by' => $userID])->update();
    }

    return $data;
}

	
		public function tampil($table,$by){
		return $this->db->table($table)
						->orderby($by,'asc')
						->get()
						->getResult();
	}
	public function tampiluser($table,$by){
		return $this->db->table($table)
						->orderBy($by,'asc')
						->where('data_absensi_user.kondisi', 0)
						->get()
						->getResult();
	}
		public function absiswa(){
		return $this->db->table('data_absensi_siswa')
						 ->select('data_absensi_siswa.*, absensi_siswa.nis, absensi_siswa.nama_siswa, absensi_kelas.nama_kelas')
						 ->join('absensi_siswa', 'absensi_siswa.id_siswa = data_absensi_siswa.id_siswa')
						 ->join('absensi_kelas', 'absensi_siswa.id_kelas = absensi_kelas.id_kelas')
						 ->get()
						 ->getResult();
		}
		public function abguru(){
			return $this->db->table('data_absensi_guru')
							 ->select('data_absensi_guru.*, absensi_guru.nik, absensi_guru.nama_guru')
							 ->join('absensi_guru', 'absensi_guru.id_guru = data_absensi_guru.id_guru')		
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
	public function join2($table, $table2, $table3, $on, $on2){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->get()
						->getResult();
	}
	// public function username (){
	// 	return $this->db->table('user')
	// 					->where('username', $username)
	// 					->get()
	// 					->getRowArray();

	// }
	public function join3(){
		return $this->db->table('absensi_jadwal')
						->join('absensi_kelas','absensi_jadwal.id_kelas=absensi_kelas.id_kelas')
						->join('absensi_mapel','absensi_jadwal.id_mapel=absensi_mapel.id_mapel')
						->join('absensi_guru','absensi_jadwal.id_guru=absensi_guru.id_guru')
						->get()
						->getResult();
	}
	
	public function joinsiswa (){
		return $this->db->table('absensi_siswa')
						->join('absensi_user', 'absensi_siswa.id_user=absensi_user.id_user')
						->join('absensi_kelas', 'absensi_siswa.id_kelas=absensi_kelas.id_kelas')
                        ->where('absensi_siswa.nis', $nis) // Tambahkan filter berdasarkan NIS
                        ->first(); // Ambil satu data saja
	}
	public function absensiswa(){
		return $this->db->table('data_absensi_siswa')
						->join('absensi_siswa','data_absensi_siswa.id_siswa=absensi_siswa.id_siswa')
						->join('absensi_kelas', 'absensi_siswa.id_kelas=absensi_kelas.id_kelas')
						->get()
						->getResult();
	}

	public function absenguru(){
		return $this->db->table('data_absensi_guru')
						->join('absensi_guru','data_absensi_guru.id_guru=absensi_guru.id_guru')
						->get()
						->getResult();
	}
	public function siswakelas(){
		return $this->db->table('absensi_siswa')
						->join('absensi_kelas','absensi_siswa.id_kelas=absensi_kelas.id_kelas')
						->get()
						->getResult();
	}
	public function gurukelas(){
		return $this->db->table('absensi_kelas')
						->join('absensi_guru','absensi_kelas.id_guru=absensi_guru.id_guru')
						->get()
						->getResult();
	}
	public function filtersiswa($a, $b){
		return $this->db->table('data_absensi_siswa')
						->join('absensi_jadwal','data_absensi_siswa.id_jadwal=absensi_jadwal.id_jadwal')
						->join('absensi_siswa','data_absensi_siswa.id_siswa=absensi_siswa.id_siswa')
						->join('absensi_mapel','absensi_jadwal.id_mapel=absensi_mapel.id_mapel')
						->join('absensi_guru', 'absensi_jadwal.id_guru=absensi_guru.id_guru')
						->join('absensi_kelas', 'absensi_siswa.id_kelas=absensi_kelas.id_kelas')
						->where('tanggal >=', $a)
						->where('tanggal <=',$b)
						->get()
						->getResult();
	}

	public function filterguru($a, $b){
		return $this->db->table('data_absensi_guru')
						->join('absensi_jadwal','data_absensi_guru.id_jadwal=absensi_jadwal.id_jadwal')
						->join('absensi_guru','data_absensi_guru.id_guru=absensi_guru.id_guru')
						->where('tanggal >=', $a)
						->where('tanggal <=',$b)
						->get()
						->getResult();
	}

	public function filterkelas($a)
{
    	return $this->db->table('absensi_siswa')
                        ->select('absensi_siswa.*, absensi_kelas.nama_kelas')
                        ->join('absensi_kelas', 'absensi_siswa.id_kelas = absensi_kelas.id_kelas')
                        ->where('absensi_siswa.id_kelas', $a)
						->get()
						->getResult();

}
	
	public function kelas(){
		return $this->db->table('absensi_kelas')
						->orderby('id_kelas','asc')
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
	public function guru(){
		return $this->db->table('absensi_guru')
						->join('absensi_user','absensi_guru.id_user=absensi_user.id_user')
						->get()
						->getResult();
	}
	public function activity(){
		return $this->db->table('absensi_log')
						->join('absensi_user','absensi_log.id_user=absensi_user.id_user')
						->get()
						->getResult();
	}
	public function siswa(){
		return $this->db->table('absensi_siswa')
						->join('absensi_user','absensi_siswa.id_user=absensi_user.id_user')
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

	public function create($data){
		$query = $this->db->table($this->table)
						  ->insert($data);
						  return $query;
	}
	
	public function input($table, $data){
		return $this->db->table($table)
						->insert($data);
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
	public function getWhere2($table, $where){
		return $this->db->table($table)
						->getWhere($where)
						->getRowArray();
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
	
}