<?php

namespace App\Controllers\Alumni;
use App\Controllers\Alumni\BaseController;

use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
 
class Menu extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->session = session();
        $this->db = \Config\Database::connect();
        helper(['url', 'log_alumni']);
    }

   
public function akses($level, $id_jabatan = null)
    {
        if ($id_jabatan === 'null') {
        $id_jabatan = null;
    }
        if ($this->session->get('level') == 1) {
                
            $apel['mey'] = $this->absenModel->settings();
            // Cek user session level
        $user_level = session()->get('level');
            $id_user = $this->session->get('id');
            if ($user_level === '14') {
                    $where = ['alumni_siswa.user' => $id_user];
                    $hee['prof'] = $this->absenModel->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
                } elseif ($user_level === '1' || $user_level === '2') {
                    $hee['prof'] = $this->absenModel->getWhere('alumni_user', ['id_user' => $id_user]);
                } else {
                    $hee['prof'] = null;
                }

        $user_jabatan = session()->get('jabatan');

        if ($id_jabatan === null) {
            $id_jabatan = $this->menuModel->getJabatanByLevel($level);
        }

        $menusUserLogin = $this->menuModel->getMenusByGroup($user_level, $user_jabatan);

        $data['group'] = $this->menuModel->getGroup($level);
        $data['menusAkses'] = $this->menuModel->getStructuredMenusWithAccess($level, $id_jabatan);
        $data['jabatan'] = $id_jabatan;

        $akses['menus'] = $menusUserLogin;
        $akses['nama_level'] = $data['group']->nama_level ?? '';
        $akses['nama_jabatan'] = $this->menuModel->getJabatan($user_jabatan)->nama_jabatan ?? '';
        
            $dataHeader = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $dataHeader);
            echo view('alumni/akses', $data);
            echo view('alumni/footer');

        } else {
            return redirect()->to('/login');
        }
    }
   
public function save()
{
    $level = $this->request->getPost('id_level');
    $selectedMenus = $this->request->getPost('menus') ?? [];
    $idJabatan = $this->request->getPost('id_jabatan');

    $builder = $this->db->table('alumni_privileges')->where('id_level', $level);

    if ($idJabatan === null || $idJabatan === '') {
        $builder->where('id_jabatan IS NULL', null, false);
    } else {
        $builder->where('id_jabatan', $idJabatan);
    }

    $builder->delete();
 
    if (!empty($selectedMenus)) {
        $data = array_map(function ($idMenu) use ($level, $idJabatan) {
            return [
                'id_level'   => $level,
                'id_menu'    => $idMenu,
                'id_jabatan' => $idJabatan,
            ];
        }, $selectedMenus);

        $this->db->table('alumni_privileges')->insertBatch($data);
    }

    if ($idJabatan) {
    return redirect()->to('alumni/menu/akses/' . $level . '/' . $idJabatan)
                     ->with('message', 'Akses berhasil disimpan.');
} else {
    return redirect()->to('alumni/menu/akses/' . $level)
                     ->with('message', 'Akses berhasil disimpan.');
}

}
}
