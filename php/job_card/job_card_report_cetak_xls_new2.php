<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/mainconfig.php");     
require_once("../../include/common.php");   
require '../../include/PhpSpreadsheet/vendor/autoload.php';  

function menit($awal, $timestamp) {
    $selisih = strtotime($awal) - strtotime($timestamp);
    if (strtotime($timestamp) > strtotime($awal)) {
        $timestamp = strtotime('24:00:00') - strtotime($timestamp);
        $awal = strtotime($awal) - strtotime('00:00:01');
        $selisih = $awal + $timestamp;
    }
    return max(0, $selisih); // Pastikan tidak negatif
}

$s_user = $_SESSION['login'];  
$tanggal = isset($_REQUEST["tanggal"]) ? $_REQUEST["tanggal"] : "";   
$tanggal_akhir = isset($_REQUEST["tanggal_akhir"]) ? $_REQUEST["tanggal_akhir"] : "";   
$pegawai = isset($_REQUEST["pegawai"]) ? $_REQUEST["pegawai"] : "";   
$vendor = isset($_REQUEST["vendor"]) ? $_REQUEST["vendor"] : "";   

$cabang = str_replace("cmb_", " ", $_SESSION['G_DATABASE']);
$title_vdr = 'All Vendor ' . strtoupper($cabang);
if (!empty($vendor)) {
    $title_vdr = $vendor;
}

// Cek format tanggal
if (empty($tanggal) || empty($tanggal_akhir)) {
    die("Tanggal tidak boleh kosong.");
}

// SQL Query
$sql = "SELECT * FROM job_card WHERE (tanggal BETWEEN '$tanggal' AND '$tanggal_akhir')";     
if ($pegawai !== "") {
    $sql .= " AND petugas_flm='$pegawai'";
}
if ($vendor !== "") {
    $sql .= " AND vendor='$vendor'";
}
$sql .= " ORDER BY tanggal ASC";

$result = mysqli_query($koneksi, $sql);  

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("JOB CARD");

// Header
$sheet->setCellValue('A1', 'JOB CARD DIGITAL PT. CAKRAWALA MITRA BERSAMA ' . $tanggal . ' s/d ' . $tanggal_akhir);
$sheet->setCellValue('A2', 'NO');    
$sheet->setCellValue('B2', 'TANGGAL');    
$sheet->setCellValue('C2', 'NAMA PETUGAS');    
$sheet->setCellValue('D2', 'ID ATM');    
$sheet->setCellValue('E2', 'LOKASI');    
$sheet->setCellValue('F2', 'VENDOR');    
$sheet->setCellValue('G2', 'PROBLEM');    
$sheet->setCellValue('H2', 'START PROBLEM');    
$sheet->setCellValue('I2', 'JAM PENGERJAAN');    
$sheet->setCellValue('J2', 'JAM SELESAI');    
$sheet->setCellValue('K2', 'DURASI');    
$sheet->setCellValue('L2', 'SECURITY');    
$sheet->setCellValue('M2', 'KETERANGAN');    

$spreadsheet->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->getStyle("A2:M2")->getFont()->setBold(true);
$spreadsheet->getActiveSheet()->mergeCells("A1:M1");
$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');

// Set kolom width
$columns = range('A', 'M');
foreach ($columns as $col) {
    $spreadsheet->getActiveSheet()->getColumnDimension($col)->setWidth(15);
}

$r = 3;
$no = 1;
while ($record = mysqli_fetch_array($result)) {
    // Validasi dan pastikan tidak ada nilai kosong
    $sp = $record['start_problem'] ?: '00:00:00';
    $js = $record['jam_selesai'] ?: '00:00:00';

    // Cek apakah tanggal dan jam valid
    if (empty($record['tanggal']) || empty($record['petugas_flm'])) {
        continue; // Lewati jika ada yang kosong
    }

    $menit = menit($js, $sp);
    $nama_pegawai = GetValue("data_pegawai", "nama_pegawai", "id_pegawai='" . $record['petugas_flm'] . "'") ?: '-';
    $lokasi = GetValue("data_mesin", "lokasi", "id_atm='" . $record['id_atm'] . "'") ?: '-';

    // Menyimpan nilai ke sel
    $sheet->setCellValue('A' . $r, $no);
    $sheet->setCellValue('B' . $r, $record['tanggal']);
    $sheet->setCellValue('C' . $r, $nama_pegawai);
    $sheet->setCellValue('D' . $r, $record['id_atm']);
    $sheet->setCellValue('E' . $r, $lokasi);
    $sheet->setCellValue('F' . $r, $record['vendor']);
    $sheet->setCellValue('G' . $r, $record['problem']);
    $sheet->setCellValue('H' . $r, $record['start_problem']);
    $sheet->setCellValue('I' . $r, $record['jam_mulai']);
    $sheet->setCellValue('J' . $r, $record['jam_selesai']);
    $sheet->setCellValue('K' . $r, $menit);
    $sheet->setCellValue('L' . $r, $record['security']);
    $sheet->setCellValue('M' . $r, $record['keterangan']);

    $r++;
    $no++;
}

// Set header agar file di download
$writer = new Xls($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Transfer-Encoding: Binary");
header("Content-Disposition: attachment; filename=Job Card " . $title_vdr . " " . $tanggal . " sd " . $tanggal_akhir . " Exported On " . date('YmdHis') . ".xls");
header('Cache-Control: max-age=0');
$writer->save("php://output");
