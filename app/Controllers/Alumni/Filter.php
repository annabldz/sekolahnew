<?php

namespace App\Controllers\Alumni;

use App\Controllers\Alumni\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
use App\Models\Alumni\Background_model;

class Filter extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $backgroundModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->backgroundModel = new Background_model();
        $this->session = session();
        helper(['url', 'form', 'log_alumni']);
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();
            $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
            $data['alumni'] = $this->absenModel->getAlumniByTahun(null);
            $data['background'] = $this->absenModel->getBackground();

            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);
            $data['menus_akses'] = $this->menuModel->getMenusByGroup($level);

            if ($level === '14') {
                $where = ['alumni_siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('alumni_user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $merged = array_merge($dataSettings, $hee, $akses);

            return view('alumni/header', $merged)
                . view('alumni/filter', $data)
                . view('alumni/footer');
        }
    }

    public function get_carousel_by_tahun()
    {
        $tahun = $this->request->getGet('tahun');
        $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
        $data['alumni'] = $this->absenModel->getAlumniByTahun($tahun);
        $data['background'] = $this->absenModel->getBackground();

        return view('alumni/partials/carousel_alumni', $data);
    }

    public function edit_background($id)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();
            $data['background'] = $this->absenModel->getBackground();
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);
            $data['menus_akses'] = $this->menuModel->getMenusByGroup($level);

            if ($level === '14') {
                $where = ['alumni_siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('alumni_user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $merged = array_merge($dataSettings, $hee, $akses);

            return view('alumni/header', $merged)
                . view('alumni/editbackground', $data)
                . view('alumni/footer');
        }
    }

    public function edit($id)
    {
        $data['bg'] = $this->backgroundModel->get_by_id($id);
        return view('alumni/partials/carousel_background', $data);
    }

    public function savebackground()
    {
        $file = $this->request->getFile('background_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets_alumni/img/', $newName);

            $db = \Config\Database::connect();
            $db->table('alumni_background')->where('id_background', 1)->update([], [
                'background_file' => $newName
            ]);

            return redirect()->to('alumni/filter')->with('success', 'Background berhasil diperbarui.');
        }

        return redirect()->to('alumni/filter')->with('error', 'Gagal mengunggah gambar.');
    }

    public function filtersmp()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->absenModel->settings();
            $jurusan = 'SMP Permata Harapan';
            $tahun = $this->request->getGet('tahun');

            $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
            $data['alumni'] = $this->absenModel->getAlumniSMP($tahun, $jurusan);
            $data['background'] = $this->absenModel->getBackgroundByJurusan($jurusan);
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['alumni_siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('alumni_user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $headerData = array_merge($apel, $hee, $akses);

            return view('alumni/header', $headerData)
                . view('alumni/filtersmp', $data)
                . view('alumni/footer');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function get_carousel_by_tahunsmp()
    {
        $tahun = $this->request->getGet('tahun');
        $jurusan = $this->request->getGet('jurusan');

        $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
        $data['alumni'] = $this->absenModel->getAlumniSMP($tahun);
        $data['background'] = $this->absenModel->getBackgroundByJurusan($jurusan);

        return view('alumni/partials/carousel_alumnismp', $data);
    }

    public function filtersmk()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->absenModel->settings();
            $tahun = $this->request->getGet('tahun');

            $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
            $data['alumni'] = $this->absenModel->getAlumniSMK($tahun);
            $data['background'] = $this->absenModel->getBackground();

            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['alumni_siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('alumni_user', 'alumni_siswa', 'alumni_user.id_user=alumni_siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('alumni_user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $hehe = array_merge($apel, $hee, $akses);

            return view('alumni/header', $hehe)
                . view('alumni/filtersmk', $data)
                . view('alumni/footer');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function get_carousel_by_tahunsmk()
    {
        $tahun = $this->request->getGet('tahun');

        $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
        $data['alumni'] = $this->absenModel->getAlumniSMK($tahun);
        $data['background'] = $this->absenModel->getBackground();

        return view('alumni/partials/carousel_alumnismk', $data);
    }
}
