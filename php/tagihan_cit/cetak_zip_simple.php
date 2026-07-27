<?php
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require '../../vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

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

// Get tagihan amount
$id_header = $rowData['ID_HEADER'];
$periode = $rowData['PERIODE'];
$sql_tagihan = "SELECT IFNULL(SUM(TOTAL_TAGIHAN), 0) as total FROM db_cit.tagihan_cit_bulan_hdr WHERE ID_HEADER = '$id_header' AND PERIODE = '$periode'";
$result_tagihan = $koneksi->query($sql_tagihan);
$grand_total_tagihan = 1000000; // default
if ($result_tagihan && $result_tagihan->num_rows > 0) {
    $row_tagihan = $result_tagihan->fetch_assoc();
    $grand_total_tagihan = $row_tagihan['total'] > 0 ? $row_tagihan['total'] : 1000000;
}

// Generate periode text
$periode_awal = new DateTime("$periode-01");
$periode_akhir = new DateTime($periode_awal->format('Y-m-t'));
$tgl_awal_format = $periode_awal->format('d') . ' ' . getBulanSingkat($periode_awal->format('m'));
$tgl_akhir_format = $periode_akhir->format('d') . ' ' . getBulanSingkat($periode_akhir->format('m')) . ' ' . $periode_akhir->format('Y');
$PERIODE_TGL = "$tgl_awal_format s.d $tgl_akhir_format";

$NO_SURAT = $rowData['NO_SURAT'];
$TGL_SURAT = tgl_indo($rowData['TGL_SURAT']);
$SURAT_KEPADA = $rowData['SURAT_KEPADA'];
$UP_NAMA = $rowData['UP_NAMA'];
$NASABAH_NAMA = $rowData['NASABAH_NAMA'];
$TRIP = $rowData['TRIP'];
$SPK = $rowData['NO_SPK'] . ' tanggal ' . tgl_indo($rowData['TGL_SPK']);
$PERIHAL = "Pengajuan Tagihan Cash In Transit (CIT) Global Count PT. Cakrawala Mitra Bersama Periode $PERIODE_TGL";

$TOTAL_TAGIHAN = $grand_total_tagihan;
$TOTAL_TAGIHAN_NUM = str_replace(',', '.', number_format($TOTAL_TAGIHAN));
$VAT_NOMINAL = ($TOTAL_TAGIHAN * (1.1 / 100));
$VAT_NOMINAL_NUM = str_replace(',','.',number_format($VAT_NOMINAL));
$TAGIHAN_VAT_NUM = ($TOTAL_TAGIHAN + $VAT_NOMINAL);
$TAGIHAN_VAT = str_replace(',','.',number_format($TAGIHAN_VAT_NUM));

if (!is_dir('temp')) {
    mkdir('temp', 0777, true);
}

// Template 1
$template_path = "01_Surat_Pengantar.docx";
$temp_file = "temp/01_Surat_Pengantar_".date('His').".docx";

if (file_exists($template_path)) {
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
}

// Template 3
$TOTAL_TAGIHAN_NAMA = KalimatUang($TAGIHAN_VAT_NUM);
$template_path3 = "03_Kwitansi_Pengantar.docx";
$temp_file3 = "temp/03_Kwitansi_Pengantar_".date('His').".docx";

if (file_exists($template_path3)) {
    $templateProcessor3 = new TemplateProcessor($template_path3);
    $templateProcessor3->setValue('NO_SURAT', $NO_SURAT);
    $templateProcessor3->setValue('TGL_SURAT', $TGL_SURAT);
    $templateProcessor3->setValue('NASABAH_NAMA', $NASABAH_NAMA);
    $templateProcessor3->setValue('PERIODE_TGL', $PERIODE_TGL);
    $templateProcessor3->setValue('TOTAL_TAGIHAN_NAMA', $TOTAL_TAGIHAN_NAMA);
    $templateProcessor3->setValue('TOTAL_TAGIHAN', $TAGIHAN_VAT);
    $templateProcessor3->saveAs($temp_file3);
}

// Create ZIP
$zip_file = "temp/CIT_Tagihan_".date('His').".zip";
$zip = new ZipArchive();

if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    if (file_exists($temp_file)) {
        $zip->addFile($temp_file, basename($temp_file));
    }
    if (file_exists($temp_file3)) {
        $zip->addFile($temp_file3, basename($temp_file3));
    }
    $zip->close();
    
    if (file_exists($zip_file)) {
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename($zip_file) . '"');
        header('Content-Length: ' . filesize($zip_file));
        
        readfile($zip_file);
        
        // Cleanup
        if (file_exists($temp_file)) unlink($temp_file);
        if (file_exists($temp_file3)) unlink($temp_file3);
        unlink($zip_file);
        exit;
    }
}

die("Gagal membuat ZIP file!");
?>