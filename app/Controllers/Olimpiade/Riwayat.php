<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\SesiUjianModel;
use CodeIgniter\I18n\Time;
use App\Models\Olimpiade\M_log;
use App\Models\Olimpiade\SekolahModel;
use App\Models\Olimpiade\KelasModel;
use App\Models\Olimpiade\RombelModel;
use App\Models\Olimpiade\JawabanModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Riwayat extends BaseController
{
    protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
		helper(['url', 'log_olim']);
    }
    public function index()
    {
        $level = $this->session->get('level');
        $id_user = session()->get('id'); 
        $logModel = new M_log(); 
        $db = \Config\Database::connect();

        $riwayat = $db->table('olimpiade_sesi_ujian su')
            ->select('
                su.id_sesi, 
                su.waktu_mulai, 
                su.waktu_selesai, 
                m.nama_mapel, 
                ps.nama_paket, 
                su.status,
                COUNT(j.id_soal) AS total_soal,
                SUM(j.benar) AS total_benar,
                ROUND(SUM(j.benar) / COUNT(j.id_soal) * 100, 2) AS nilai
            ')
            ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
            ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
            ->join('olimpiade_paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
            ->join('olimpiade_soal s', 's.id_soal = psd.id_soal')
            ->join('olimpiade_mapel m', 'm.id_mapel = s.id_mapel')
            ->join('olimpiade_jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('su.id_user', $id_user)
            ->where('su.status', 'Selesai')
            ->where('j.status_delete', 0)
            ->groupBy('su.id_sesi')
            ->orderBy('su.waktu_mulai', 'DESC')
            ->get()
            ->getResult();

        $apel['mey'] = $this->M_belajar->settings();

		if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['olimpiade_user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		
		$headerData = array_merge($apel, $hee);
		log_activity($id_user, 'Siswa mengakses riwayat ujian.');
        echo view('olimpiade/admin/header2', $headerData);
        echo view('olimpiade/siswa/riwayat', ['riwayat' => $riwayat]);
        echo view('olimpiade/admin/footer');
    }
    public function pengerjaan()
    {
        $level = $this->session->get('level');
            $id_user = session()->get('id'); 
            $logModel = new M_log(); 
        $db = \Config\Database::connect();

        $paketList = $db->table('olimpiade_paket_soal')
            ->select('id_paket, nama_paket')
            ->get()
            ->getResultArray();

        $selectedPaket   = $this->request->getGet('paket');
        $selectedSekolah = $this->request->getGet('sekolah');
        $selectedKelas   = $this->request->getGet('kelas');
        $selectedRombel  = $this->request->getGet('rombel');
        $sekolahList = [];
        if (!empty($selectedPaket)) {
            $sekolahList = $db->table('olimpiade_sekolah sek')
                ->distinct()
                ->select('sek.id_sekolah, sek.nama_sekolah')
                ->join('olimpiade_rombel r', 'r.id_sekolah = sek.id_sekolah')
                ->join('olimpiade_siswa s', 's.id_rombel = r.id_rombel')
                ->join('olimpiade_user u', 'u.id_user = s.id_user')
                ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
                ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
                ->where('tu.id_paket', $selectedPaket)
                ->get()
                ->getResultArray();
        }
        $kelasList = [];
        if (!empty($selectedSekolah)) {
            $kelasList = $db->table('olimpiade_kelas k')
                ->distinct()
                ->select('k.id_kelas, k.tingkat')
                ->join('olimpiade_rombel r', 'r.id_kelas = k.id_kelas')
                ->where('r.id_sekolah', $selectedSekolah)
                ->get()
                ->getResultArray();
        }
        $rombelList = [];
        if (!empty($selectedKelas)) {
            $rombelList = $db->table('olimpiade_rombel')
                ->select('id_rombel, nama_rombel')
                ->where('id_kelas', $selectedKelas)
                ->get()
                ->getResultArray();
        }

$builder = $db->table('olimpiade_siswa s')
    ->select('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        sek.nama_sekolah, 
        r.nama_rombel,
        ps.nama_paket,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai,
        
        COUNT(DISTINCT psd.id_soal) AS total_soal,  -- total soal di paket
        SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) AS total_benar,
        (SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) / COUNT(DISTINCT psd.id_soal) * 100) AS nilai
    ')
    ->join('olimpiade_user u', 'u.id_user = s.id_user')
    ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
    ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
    ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
    ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
    ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('olimpiade_paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
    ->join('olimpiade_soal so', 'so.id_soal = psd.id_soal')
    ->join('olimpiade_jawaban j', 'j.id_soal = so.id_soal AND j.id_sesi = su.id_sesi', 'left') // biar soal yg gak dijawab tetap ikut
    ->where('psd.status_delete', 0)
    ->groupBy('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        sek.nama_sekolah, 
        r.nama_rombel, 
        ps.nama_paket,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai
    ');




        $riwayat = $builder->get()->getResultArray();
        
        $apel['mey'] = $this->M_belajar->settings();

            if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                    $where = ['olimpiade_user.id_user' => $id_user];
                    $hee['prof'] = $this->M_belajar->profile();
                } else {
                    $hee['prof'] = null;
                }
            
            $headerData = array_merge($apel, $hee);
            log_activity($id_user, 'Mengakses riwayat pengerjaan ujian siswa.');
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/riwayat/riwayat', [
            'paketList'       => $paketList,
            'sekolahList'     => $sekolahList,
            'kelasList'       => $kelasList,
            'rombelList'      => $rombelList,
            'riwayat'         => $riwayat,
            'selectedPaket'   => $selectedPaket,
            'selectedSekolah' => $selectedSekolah,
            'selectedKelas'   => $selectedKelas,
            'selectedRombel'  => $selectedRombel,
        ]);
            echo view('olimpiade/admin/footer');
    }

    public function detail($id_sesi)
{
    $level   = $this->session->get('level');
    $id_user = session()->get('id'); 
    $logModel = new M_log(); 
    $db = \Config\Database::connect();

    // ambil info siswa + sesi
    $data['siswa'] = $db->table('olimpiade_sesi_ujian su')
        ->select('s.id_siswa, u.nama, r.nama_rombel, k.tingkat, sek.nama_sekolah, ps.nama_paket, su.id_sesi')
        ->join('olimpiade_user u', 'u.id_user = su.id_user')
        ->join('olimpiade_siswa s', 's.id_user = u.id_user')
        ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
        ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
        ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
        ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
        ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
        ->where('su.id_sesi', $id_sesi)
        ->get()
        ->getRow();

    // ambil jawaban siswa di sesi tersebut
    $data['jawaban'] = $db->table('olimpiade_jawaban j')
        ->select('so.pertanyaan, j.jawaban, j.benar')
        ->join('olimpiade_soal so', 'so.id_soal = j.id_soal')
        ->where('j.id_sesi', $id_sesi)
        ->where('j.status_delete', 0)
        ->orderBy('so.id_soal', 'ASC')
        ->get()
        ->getResult();

    $apel['mey'] = $this->M_belajar->settings();

    if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
        $where = ['olimpiade_user.id_user' => $id_user];
        $hee['prof'] = $this->M_belajar->profile();
    } else {
        $hee['prof'] = null;
    }

    $headerData = array_merge($apel, $hee);
    log_activity($id_user, 'Mengakses detail jawaban siswa (berdasarkan sesi).');
    echo view('olimpiade/admin/header', $headerData);
    echo view('olimpiade/riwayat/detail', $data);
    echo view('olimpiade/admin/footer');
}
public function cetakpdf($id_sesi)
{
    $db = \Config\Database::connect();

   $builder = $db->table('olimpiade_sesi_ujian su')
    ->select('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        s.nis,
        su.status,
        r.nama_rombel,
        sek.nama_sekolah, 
        ps.nama_paket,
        m.nama_mapel,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai,
        
        COUNT(DISTINCT psd.id_soal) AS total_soal,
        SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) AS total_benar,
        (SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) / COUNT(DISTINCT psd.id_soal) * 100) AS nilai
    ')
    ->join('olimpiade_user u', 'u.id_user = su.id_user')
    ->join('olimpiade_siswa s', 's.id_user = u.id_user')
    ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
    ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
    ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
    ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('olimpiade_paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
    ->join('olimpiade_soal so', 'so.id_soal = psd.id_soal')
    ->join('olimpiade_mapel m', 'm.id_mapel = so.id_mapel')   // <<=== tambahin mapel
    ->join('olimpiade_jawaban j', 'j.id_soal = so.id_soal AND j.id_sesi = su.id_sesi', 'left')
    ->where('psd.status_delete', 0)
    ->where('su.id_sesi', $id_sesi)
    ->groupBy('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        s.nis,
        su.status,
        r.nama_rombel,
        sek.nama_sekolah, 
        ps.nama_paket,
        m.nama_mapel,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai
    ')
    ->get()
    ->getRowArray();


    // Load library Dompdf
    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new \Dompdf\Dompdf($options);

    // View PDF
    $html = view('olimpiade/pdf/hasilpribadi', ['data' => $builder]);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("hasil_ujian_{$builder['nama']}.pdf", ["Attachment" => true]);
}


public function cetakRombel($id_rombel)
{
    $db = \Config\Database::connect();

   $data = $db->table('olimpiade_siswa s')
    ->select('
        s.id_siswa,
        u.nama,
        k.tingkat,
        r.nama_rombel,
        s.nis,
        sek.nama_sekolah,
        ps.nama_paket,
        mapel.nama_mapel,
        su.waktu_mulai,
        su.waktu_selesai,
        COUNT(j.id_jawaban) AS total_soal,
        SUM(j.benar) AS total_benar,
        (SUM(j.benar)/COUNT(j.id_jawaban)*100) AS nilai,
        su.status
    ')
    ->join('olimpiade_user u', 'u.id_user = s.id_user')
    ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
    ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
    ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
    ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
    ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('olimpiade_jawaban j', 'j.id_sesi = su.id_sesi')
    ->join('olimpiade_soal', 'j.id_soal = soal.id_soal')
    ->join('olimpiade_mapel', 'soal.id_mapel = mapel.id_mapel')
    ->where('s.id_rombel', $id_rombel)
    ->where('j.status_delete', 0)
    ->groupBy('s.id_siswa, olimpiade_mapel.id_mapel, su.waktu_mulai, su.waktu_selesai')
    ->get()
    ->getResultArray();


    // Load Dompdf
    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new \Dompdf\Dompdf($options);

    $html = view('olimpiade/pdf/hasilrombel', ['data' => $data]);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("hasil_rombel.pdf", ["Attachment" => true]);
}

    public function printIndividu($id_siswa)
    {
        $db = \Config\Database::connect();
        $data['detail'] = $db->table('olimpiade_siswa s')
            ->select('u.nama, k.tingkat, sek.nama_sekolah, r.nama_rombel, COUNT(j.id_jawaban) as total_soal, SUM(j.benar) as total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) as nilai')
            ->join('olimpiade_user u', 'u.id_user = s.id_user')
            ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
            ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
            ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
            ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
            ->join('olimpiade_jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('s.id_siswa', $id_siswa)
            ->groupBy('s.id_siswa')
            ->get()->getRow();

        $html = view('olimpiade/riwayat/pdf_individu', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("riwayat_individu.pdf", ["Attachment" => false]);
    }

    public function printRombel($id_paket, $id_rombel)
    {
        $db = \Config\Database::connect();
        $data['siswa'] = $db->table('olimpiade_siswa s')
            ->select('u.nama, k.tingkat, sek.nama_sekolah, r.nama_rombel, COUNT(j.id_jawaban) as total_soal, SUM(j.benar) as total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) as nilai')
            ->join('olimpiade_user u', 'u.id_user = s.id_user')
            ->join('olimpiade_rombel r', 'r.id_rombel = s.id_rombel')
            ->join('olimpiade_kelas k', 'k.id_kelas = r.id_kelas')
            ->join('olimpiade_sekolah sek', 'sek.id_sekolah = r.id_sekolah')
            ->join('olimpiade_sesi_ujian su', 'su.id_user = u.id_user')
            ->join('olimpiade_token_ujian tu', 'tu.id_token = su.id_token')
            ->join('olimpiade_paket_soal ps', 'ps.id_paket = tu.id_paket')
            ->join('olimpiade_jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('ps.id_paket', $id_paket)
            ->where('r.id_rombel', $id_rombel)
            ->groupBy('s.id_siswa')
            ->get()->getResult();

        $html = view('olimpiade/riwayat/pdf_rombel', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("riwayat_rombel.pdf", ["Attachment" => false]);
    }
}
