<?php
require_once("../../include/mainconfig.php");
require '../../vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Simple date formatting function
function simple_tgl_indo($date) {
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $parts = explode('-', $date);
    if (count($parts) == 3) {
        return $parts[2] . ' ' . $months[(int)$parts[1]] . ' ' . $parts[0];
    }
    return $date;
}

// Simple month name function
function simple_getBulanSingkat($month) {
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $months[(int)$month] ?? 'Januari';
}

function generatePeriode($periode) {
    $periode_awal = new DateTime("$periode-01");
    $periode_akhir = new DateTime($periode_awal->format('Y-m-t'));

    $tgl_awal_format = $periode_awal->format('d') . ' ' . simple_getBulanSingkat($periode_awal->format('m'));
    $tgl_akhir_format = $periode_akhir->format('d') . ' ' . simple_getBulanSingkat($periode_akhir->format('m')) . ' ' . $periode_akhir->format('Y');

    return "$tgl_awal_format s.d $tgl_akhir_format";
}

if (!isset($_GET['p_id'])) {
    die("Parameter tidak valid!");
}

$p_id = $_GET['p_id'];
$sql = "SELECT a.NO_SURAT, a.TGL_SURAT, a.SURAT_KEPADA, a.UP_NAMA, a.NAMA NASABAH_NAMA, a.PERIODE, a.TRIP, a.TGL_SPK, a.NO_SPK, a.ID_HEADER FROM db_cit.tagihan_cit_bulan_hdr a WHERE a.ID = '$p_id'";

$result = $koneksi->query($sql);
if (!$result) {
    die("Error Query: " . $koneksi->error);
}

$rowData = $result->fetch_array();
if (!$rowData) {
    die("Data tidak ditemukan!");
}

$NO_SURAT = $rowData['NO_SURAT'];
$TGL_SURAT = simple_tgl_indo($rowData['TGL_SURAT']);
$SURAT_KEPADA = $rowData['SURAT_KEPADA'];
$UP_NAMA = $rowData['UP_NAMA'];
$PERIODE = $rowData['PERIODE'];
$PERIODE_TGL = generatePeriode($PERIODE);
$NASABAH_NAMA = $rowData['NASABAH_NAMA'];
$TRIP = $rowData['TRIP'];
$SPK = $rowData['NO_SPK'] . ' tanggal ' . simple_tgl_indo($rowData['TGL_SPK']);

// Simple calculation
$TOTAL_TAGIHAN = 1000000; // Default value
$TOTAL_TAGIHAN_NUM = number_format($TOTAL_TAGIHAN);
$VAT_NOMINAL = ($TOTAL_TAGIHAN * 0.011);
$VAT_NOMINAL_NUM = number_format($VAT_NOMINAL);
$TAGIHAN_VAT_NUM = ($TOTAL_TAGIHAN + $VAT_NOMINAL);
$TAGIHAN_VAT = number_format($TAGIHAN_VAT_NUM);

$PERIHAL = "Pengajuan Tagihan Cash In Transit (CIT) Global Count PT. Cakrawala Mitra Bersama Periode $PERIODE_TGL";

// Process only template 1
$template_path = "01_Surat_Pengantar.docx";
if (!file_exists($template_path)) {
    die("Template tidak ditemukan!");
}

$temp_file = "temp/01_Surat_Pengantar_Simple_".date('His').".docx";

if (!is_dir('temp')) {
    mkdir('temp', 0777, true);
}

$templateProcessor = new TemplateProcessor($template_path);
$templateProcessor->setValue('NO_SURAT', $NO_SURAT);
$templateProcessor->setValue('TGL_SURAT', $TGL_SURAT);
$templateProcessor->setValue('SURAT_KEPADA', $SURAT_KEPADA);
$templateProcessor->setValue('UP_NAMA', $UP_NAMA);
$templateProcessor->setValue('PERIHAL', $PERIHAL);
$templateProcessor->setValue('NASABAH_NAMA', $NASABAH_NAMA);
$templateProcessor->setValue('PERIODE_TGL', $PERIODE_TGL);
$templateProcessor->setValue('TRIP', $TRIP);
$templateProcessor->setValue('SPK', $SPK);
$templateProcessor->setValue('TOTAL_TAGIHAN', $TOTAL_TAGIHAN_NUM);
$templateProcessor->setValue('VAT_NOMINAL', $VAT_NOMINAL_NUM);
$templateProcessor->setValue('TAGIHAN_VAT', $TAGIHAN_VAT);

$templateProcessor->saveAs($temp_file);

// Download single file
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . basename($temp_file) . '"');
header('Content-Length: ' . filesize($temp_file));

readfile($temp_file);
unlink($temp_file);
exit;
?>