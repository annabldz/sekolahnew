<?php

namespace App\Controllers\Alumni;

use App\Controllers\Alumni\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\M_deletealumni;
use App\Models\Alumni\M_log;
use App\Models\Alumni\MenuModel;

class Log extends BaseController
{
    protected $mAbsen;
    protected $mDeleteAlumni;
    protected $mLog;
    protected $menuModel;
    protected $session;

    public function __construct()
    {
        $this->mAbsen = new M_absen();
        $this->mDeleteAlumni = new M_deletealumni();
        $this->mLog = new M_log();
        $this->menuModel = new MenuModel();
        $this->session = session();
        helper(['url', 'log_alumni']);
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1) {
            // Data setting
            $dataSettings['mey'] = $this->mAbsen->settings();

            // Data log
            $data['anjas'] = $this->mLog->getLogs();

            if ($level === '14') {
                $where = ['alumni_siswa.user' => $id_user];
                $hee['prof'] = $this->mAbsen->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->mAbsen->getWhere('alumni_user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $menuData['group'] = $this->menuModel->getGroup($level);
            $menuData['menus'] = $this->menuModel->getMenusWithAccess($level);

            // Gabungkan semua data
            $merged = array_merge($dataSettings, $hee, $akses);

            // Render view
            echo view('alumni/header', $merged);
            echo view('alumni/log', $data + $menuData);
            echo view('alumni/footer');

            // Log aktivitas
            log_activity($id_user, 'Mengakses halaman data Log');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }
}
