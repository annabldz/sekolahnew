<?php

namespace App\Controllers;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Assistant extends BaseController
{
    protected $session;
    protected $M_belajar;
    protected $db;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
        $this->db = db_connect();
        helper(['url', 'log']);
    }

    public function chat()
{
    $input = json_decode(file_get_contents('php://input'), true);
    $message = strtolower(trim($input['message']));
    $session = session();

    // RESET
    if ($message == 'reset') {
        $session->remove(['app_context','chat_mode','paket_step']);
        return $this->pilihAplikasi();
    }

    // STEP 1: PILIH APLIKASI
    if (!$session->get('app_context')) {
        if (in_array($message, ['absensi','olimpiade'])) {
            $session->set('app_context', $message);
            return $this->menuAplikasi($message);
        }
        return $this->pilihAplikasi();
    }

    // STEP 2: PILIH FITUR
    if (!$session->get('chat_mode')) {
        if ($session->get('app_context') == 'absensi') {
            if ($message == 'siswa') {
                $session->set('chat_mode', 'siswa');
                return $this->listKelas();
            }
        }

        if ($session->get('app_context') == 'olimpiade') {
            if ($message == 'paket soal') {
                $session->set('chat_mode', 'paket soal');
                session()->set('paket_step', 'nama');
                return 'Silakan ketik nama paket soal.';
            }
        }

        return 'Pilih fitur sesuai aplikasi.';
    }

    // STEP 3: PROSES DATA
    if ($session->get('chat_mode') == 'siswa') {
        return $this->getDataSiswaByKelas($message);
    }

    if ($session->get('chat_mode') == 'paket soal') {
        return $this->handlePaketSoal($message);
    }

    return 'Perintah tidak dikenali.';
}
private function pilihAplikasi()
{
    return "
    Pilih aplikasi terlebih dahulu:<br>
    - absensi<br>
    - olimpiade
    ";
}
private function menuAplikasi($app)
{
    if ($app == 'absensi') {
        return "
        Aplikasi Absensi.<br>
        Pilih fitur:<br>
        - siswa
        ";
    }

    if ($app == 'olimpiade') {
        return "
        Aplikasi Olimpiade.<br>
        Pilih fitur:<br>
        - paket soal
        ";
    }
}
    // =============================
    // LIST KELAS
    // =============================
    private function listKelas()
    {
        $kelas = $this->db->table('absensi_kelas')->get()->getResult();

        if (!$kelas) {
            return 'Data kelas belum tersedia.';
        }

        $list = [];
        foreach ($kelas as $k) {
            $list[] = $k->nama_kelas;
        }

        return "Silakan ketik nama kelas.<br>
                Nama kelas yang tersedia:<br>
                - " . implode('<br>- ', $list);
    }

    // =============================
    // DATA SISWA PER KELAS + EXCEL
    // =============================
    private function getDataSiswaByKelas($namaKelas)
    {
        $kelas = $this->db->table('absensi_kelas')
            ->where('nama_kelas', $namaKelas)
            ->get()->getRow();

        if (!$kelas) {
            return 'Kelas tidak ditemukan. Ketik ulang sesuai daftar.';
        }

        $siswa = $this->db->table('absensi_siswa')
            ->where('id_kelas', $kelas->id_kelas)
            ->get()->getResultArray();

        $jumlah = count($siswa);

        // simpan kelas di session buat export
        session()->set('export_kelas', $kelas->id_kelas);

        return "
            Jumlah siswa kelas <b>{$kelas->nama_kelas}</b>: <b>{$jumlah}</b><br>
            <a href='".base_url('assistant/exportSiswaExcel')."' 
               class='btn btn-success btn-sm mt-2'>
               📥 Download Excel Data Siswa
            </a>
        ";}
    // =============================
    // EXPORT EXCEL SISWA
    // =============================
    public function exportSiswaExcel()
    {
        $id_kelas = session()->get('export_kelas');

        if (!$id_kelas) {
            return redirect()->back();
        }

        $data = $this->db->table('absensi_siswa')
            ->select('nama_siswa, nis, nama_kelas')
            ->join('absensi_kelas','absensi_kelas.id_kelas=absensi_siswa.id_kelas')
            ->where('absensi_siswa.id_kelas', $id_kelas)
            ->get()->getResultArray();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=data_siswa.xls");

        echo "<table border='1'>
                <tr>
                  <th>Nama Siswa</th>
                  <th>NIS</th>
                  <th>Kelas</th>
                </tr>";

        foreach ($data as $row) {
            echo "<tr>
                    <td>{$row['nama_siswa']}</td>
                    <td>{$row['nis']}</td>
                    <td>{$row['nama_kelas']}</td>
                  </tr>";
        }

        echo "</table>";
        exit;
    }
 

    
    private function handlePaketSoal($message)
{
    $step = session()->get('paket_step');

    // STEP 1: SIMPAN NAMA
    if ($step == 'nama') {
        session()->set('paket_nama', $message);
        session()->set('paket_step', 'kelas');
        return $this->listKelasPaket();
    }

    // STEP 2: SIMPAN KELAS
    if ($step == 'kelas') {

    $rombel = $this->db->table('olimpiade_rombel')
        ->where('nama_rombel', $message)
        ->get()->getRow();

    if (!$rombel) {
        return 'Rombel tidak ditemukan. Pilih sesuai daftar.';
    }

    // simpan id_kelas dari rombel
    session()->set('paket_kelas', $rombel->id_kelas);
    session()->set('paket_step', 'deskripsi');

    return 'Silakan ketik deskripsi paket soal.';
}


    // STEP 3: SIMPAN DESKRIPSI + INSERT DB
    if ($step == 'deskripsi') {

    $this->db->table('olimpiade_paket_soal')->insert([
        'nama_paket'   => session()->get('paket_nama'),
        'kelas'        => session()->get('paket_kelas'), // id_kelas ✔
        'deskripsi'    => $message,
        'dibuat_oleh'  => session('id_user'),
        'status_delete'=> 0,
        'created_at'   => date('Y-m-d H:i:s')
    ]);

    session()->remove(['paket_step','paket_nama','paket_kelas','chat_mode']);

    return '✅ Paket soal berhasil dibuat.';
}


    return 'Terjadi kesalahan alur.';
}

private function listKelasPaket()
{
    $kelas = $this->db->table('olimpiade_rombel')->join('olimpiade_kelas', 'olimpiade_rombel.id_kelas=olimpiade_kelas.id_kelas')->get()->getResult();

    $list = [];
    foreach ($kelas as $k) {
        $list[] = $k->nama_rombel;
    }

    return "Pilih kelas berikut:<br>- " . implode('<br>- ', $list);
}




public function earlyWarningAbsensi()
{
    $today = date('Y-m-d');
    $email = \Config\Services::email();

    $email->initialize([
        'protocol'   => 'smtp',
        'SMTPHost'   => 'smtp.gmail.com',
        'SMTPUser'   => 'yippiebluu@gmail.com',
        'SMTPPass'   => 'jjaf bidj fcrq icfn',
        'SMTPPort'   => 587,
        'SMTPCrypto' => 'tls',
        'mailType'   => 'html',
        'charset'    => 'UTF-8',
        'newline'    => "\r\n",
        'CRLF'       => "\r\n",
    ]);

    // ===============================
    // AMBIL DATA SISWA BELUM ABSEN
    // ===============================
    $kelasList = $this->db->table('absensi_kelas')->get()->getResult();

    $isiEmail = "<h3>⚠️ Early Warning Absensi</h3>";
    $isiEmail .= "<p>Tanggal: <b>{$today}</b></p>";

    $ada = false;

    foreach ($kelasList as $kelas) {

        $siswa = $this->db->table('absensi_siswa s')
            ->where('s.id_kelas', $kelas->id_kelas)
            ->where("NOT EXISTS (
                SELECT 1 FROM data_absensi_siswa a
                WHERE a.id_siswa = s.id_siswa
                AND a.tanggal = '$today'
            )", null, false)
            ->get()->getResult();

        if ($siswa) {
            $ada = true;
            $isiEmail .= "<hr>";
            $isiEmail .= "<b>Kelas {$kelas->nama_kelas}</b><br>";

            foreach ($siswa as $s) {
                $isiEmail .= "- {$s->nama_siswa} ({$s->nis})<br>";
            }
        }
    }

    // ===============================
    // JIKA SEMUA SUDAH ABSEN
    // ===============================
    if (!$ada) {
        return;
    }

    // ===============================
    // KIRIM EMAIL
    // ===============================
    $email->setFrom('yippiebluu@gmail.com', 'Early Warning System');
    $email->setTo('sekarinaaespa@gmail.com');
    $email->setSubject('Early Warning Absensi Siswa');
    $email->setMessage($isiEmail);

    if ($email->send()) {

        // log sukses
        $this->db->table('log_early_warning')->insert([
            'jenis'      => 'ABSENSI',
            'status'     => 'TERKIRIM',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        echo 'EMAIL TERKIRIM';
    } else {
        echo $email->printDebugger(['headers','subject','body']);
    }
}


}
