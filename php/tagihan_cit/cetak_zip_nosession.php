<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require '../../vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

function generatePeriode($periode) {
    $periode_awal = new DateTime("$periode-01");
    $periode_akhir = new DateTime($periode_awal->format('Y-m-t'));

    $tgl_awal_format = $periode_awal->format('d') . ' ' . getBulanSingkat($periode_awal->format('m'));
    $tgl_akhir_format = $periode_akhir->format('d') . ' ' . getBulanSingkat($periode_akhir->format('m')) . ' ' . $periode_akhir->format('Y');

    return "$tgl_awal_format s.d $tgl_akhir_format";
}

function terbilang($angka) {
    $angka = abs($angka);
    $bilangan = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");

    if ($angka < 12) {
        return $bilangan[$angka];
    } elseif ($angka < 20) {
        return terbilang($angka - 10) . " Belas";
    } elseif ($angka < 100) {
        return terbilang(floor($angka / 10)) . " Puluh " . terbilang($angka % 10);
    } elseif ($angka < 200) {
        return "Seratus " . terbilang($angka - 100);
    } elseif ($angka < 1000) {
        return terbilang(floor($angka / 100)) . " Ratus " . terbilang($angka % 100);
    } elseif ($angka < 2000) {
        return "Seribu " . terbilang($angka - 1000);
    } elseif ($angka < 1000000) {
        return terbilang(floor($angka / 1000)) . " Ribu " . terbilang($angka % 1000);
    } elseif ($angka < 1000000000) {
        return terbilang(floor($angka / 1000000)) . " Juta " . terbilang($angka % 1000000);
    } elseif ($angka < 1000000000000) {
        return terbilang(floor($angka / 1000000000)) . " Miliar " . terbilang($angka % 1000000000);
    } elseif ($angka < 1000000000000000) {
        return terbilang(floor($angka / 1000000000000)) . " Triliun " . terbilang($angka % 1000000000000);
    } else {
        return "Angka terlalu besar!";
    }
}

function kalimatRupiah($angka) {
    return terbilang($angka) . " Rupiah";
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

// Get GRAND_TOTAL_FEE_OL_PLUS_INVOICE using simplified calculation
$id_header = $rowData['ID_HEADER'];
$periode = $rowData['PERIODE'];

// Simplified tagihan calculation
$sql_tagihan = "SELECT IFNULL(SUM(TOTAL_TAGIHAN), 0) as total FROM db_cit.tagihan_cit_bulan_hdr WHERE ID_HEADER = '$id_header' AND PERIODE = '$periode'";
$result_tagihan = $koneksi->query($sql_tagihan);
$grand_total_tagihan = 0;
if ($result_tagihan && $result_tagihan->num_rows > 0) {
    $row_tagihan = $result_tagihan->fetch_assoc();
    $grand_total_tagihan = $row_tagihan['total'];
}

$NO_SURAT = $rowData['NO_SURAT'];
$TGL_SURAT = tgl_indo($rowData['TGL_SURAT']);
$SURAT_KEPADA = $rowData['SURAT_KEPADA'];
$UP_NAMA = $rowData['UP_NAMA'];

$PERIODE = isset($rowData['PERIODE']) ? $rowData['PERIODE'] : date('Y-m');
$PERIODE_TGL = generatePeriode($PERIODE);
$PERIHAL = "Pengajuan Tagihan Cash In Transit (CIT) Global Count PT. Cakrawala Mitra Bersama Periode $PERIODE_TGL";

$NASABAH_NAMA = $rowData['NASABAH_NAMA'];

#================== TEMPLATE 01 ===================

$TRIP = $rowData['TRIP'];
$SPK = $rowData['NO_SPK'] . ' tanggal ' . tgl_indo($rowData['TGL_SPK']);

$TOTAL_TAGIHAN = $grand_total_tagihan;
$TOTAL_TAGIHAN_NUM = str_replace(',', '.', number_format($TOTAL_TAGIHAN));
$VAT_NOMINAL = ($TOTAL_TAGIHAN * (1.1 / 100));
$VAT_NOMINAL_NUM = str_replace(',','.',number_format($VAT_NOMINAL));
$TAGIHAN_VAT_NUM = ($TOTAL_TAGIHAN + $VAT_NOMINAL);
$TAGIHAN_VAT = str_replace(',','.',number_format($TAGIHAN_VAT_NUM));

$template_path = "01_Surat_Pengantar.docx";
if (!file_exists($template_path)) {
    die("File1 template tidak ditemukan!");
}

$temp_file = "temp/01_Surat_Pengantar - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

try {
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
} catch (Exception $e) {
    die("Template 1 processing error: " . $e->getMessage());
}

#================== TEMPLATE 02 ===================

$template_path2 = "02_Surat_Pengantar_Asuransi.docx";
if (!file_exists($template_path2)) {
    die("File2 template tidak ditemukan!");
}

$temp_file2 = "temp/02_Surat_Pengantar_Asuransi - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

try {
    $templateProcessor2 = new TemplateProcessor($template_path2);
    $templateProcessor2->setValue('NO_SURAT', $NO_SURAT);
    $templateProcessor2->setValue('TGL_SURAT', $TGL_SURAT);
    $templateProcessor2->setValue('SURAT_KEPADA', $SURAT_KEPADA);
    $templateProcessor2->setValue('UP_NAMA', $UP_NAMA);
    $templateProcessor2->setValue('PERIHAL', $PERIHAL);
    $templateProcessor2->setValue('NASABAH_NAMA', $NASABAH_NAMA);

    // Get data for template 2
    $sql2 = "SELECT 
    a.NASABAH_NAMA,
    SUM(IFNULL(a.PICKUP_RUPIAH,0)) PICKUP_RUPIAH,
    SUM(IFNULL(a.PICKUP_VALAS,0)) PICKUP_VALAS,
    AVG(IFNULL(a.NASABAH_PREMI_CIT,0)) NASABAH_PREMI_CIT,
    SUM(IFNULL(a.TOTAL_PREMI_CIT,0)) TOTAL_PREMI_CIT
FROM db_cit.tagihan_cit_bulan_dtl a
WHERE a.ID_HDR = '$p_id'
GROUP BY a.NASABAH_NAMA";

    $result2 = $koneksi->query($sql2);
    $dataList = [];
    if ($result2) {
        $dataList = $result2->fetch_all(MYSQLI_ASSOC);
    }

    $TOTAL_PICKUP_RUPIAH = 0;
    $TOTAL_PICKUP_VALAS = 0;
    $TOTAL_PREMI_CIT = 0;
    $NASABAH_PREMI_CIT = 0;

    if (!empty($dataList)) {
        foreach ($dataList as $data) {
        $TOTAL_PICKUP_RUPIAH += $data['PICKUP_RUPIAH'];
        $TOTAL_PICKUP_VALAS += $data['PICKUP_VALAS'];
        $TOTAL_PREMI_CIT += $data['TOTAL_PREMI_CIT'];
            $NASABAH_PREMI_CIT = $data['NASABAH_PREMI_CIT'];
        }
    } else {
        $TOTAL_PREMI_CIT = 0;
    }

    $templateProcessor2->setValue('NASABAH_PREMI_CIT', $NASABAH_PREMI_CIT);
    $templateProcessor2->setValue('TOTAL_PICKUP_RUPIAH', str_replace(',', '.',number_format($TOTAL_PICKUP_RUPIAH)));
    $templateProcessor2->setValue('TOTAL_PICKUP_VALAS', str_replace(',', '.',number_format($TOTAL_PICKUP_VALAS)));
    $templateProcessor2->setValue('TOTAL_PREMI_CIT', str_replace(',', '.',number_format($TOTAL_PREMI_CIT)));

    $templateProcessor2->saveAs($temp_file2);
} catch (Exception $e) {
    die("Template 2 processing error: " . $e->getMessage());
}

#================== END TEMPLATE 02 ===================

#================== TEMPLATE 03 ===================

$TOTAL_TAGIHAN_NAMA = kalimatRupiah($TAGIHAN_VAT_NUM);
$TOTAL_TAGIHAN_NUM = $TAGIHAN_VAT;

$template_path3 = "03_Kwitansi_Pengantar.docx";
if (!file_exists($template_path3)) {
    die("File3 template tidak ditemukan!");
}

$temp_file3 = "temp/03_Kwitansi_Pengantar - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

try {
    $templateProcessor3 = new TemplateProcessor($template_path3);
    $templateProcessor3->setValue('NO_SURAT', $NO_SURAT);
    $templateProcessor3->setValue('TGL_SURAT', $TGL_SURAT);
    $templateProcessor3->setValue('NASABAH_NAMA', $NASABAH_NAMA);
    $templateProcessor3->setValue('PERIODE_TGL', $PERIODE_TGL);
    $templateProcessor3->setValue('TOTAL_TAGIHAN_NAMA', $TOTAL_TAGIHAN_NAMA);
    $templateProcessor3->setValue('TOTAL_TAGIHAN', $TOTAL_TAGIHAN_NUM);

    $templateProcessor3->saveAs($temp_file3);
} catch (Exception $e) {
    die("Template 3 processing error: " . $e->getMessage());
}

#================== TEMPLATE 04 ===================

$TOTAL_PREMI_CIT_NAMA = kalimatRupiah($TOTAL_PREMI_CIT);
$TOTAL_PREMI_CIT_NUM = str_replace(',', '.',number_format($TOTAL_PREMI_CIT));

$template_path4 = "04_Kwitansi_Pengantar_Asuransi.docx";
if (!file_exists($template_path4)) {
    die("File4 template tidak ditemukan!");
}

$temp_file4 = "temp/04_Kwitansi_Pengantar_Asuransi - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

try {
    $templateProcessor4 = new TemplateProcessor($template_path4);
    $templateProcessor4->setValue('NO_SURAT', $NO_SURAT);
    $templateProcessor4->setValue('TGL_SURAT', $TGL_SURAT);
    $templateProcessor4->setValue('NASABAH_NAMA', $NASABAH_NAMA);
    $templateProcessor4->setValue('PERIODE_TGL', $PERIODE_TGL);
    $templateProcessor4->setValue('TOTAL_PREMI_CIT_NAMA', $TOTAL_PREMI_CIT_NAMA);
    $templateProcessor4->setValue('TOTAL_PREMI_CIT', $TOTAL_PREMI_CIT_NUM);

    $templateProcessor4->saveAs($temp_file4);
} catch (Exception $e) {
    die("Template 4 processing error: " . $e->getMessage());
}

#================== CREATE ZIP ===================

$zip_file = "temp/CIT - $NASABAH_NAMA $PERIODE_TGL ".date('His').".zip";

if (!is_dir('temp')) {
    mkdir('temp', 0777, true);
}

$zip = new ZipArchive();
if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Gagal membuat ZIP file!");
}

if (!$zip->addFile($temp_file, basename($temp_file))) {
    die("Gagal menambahkan file1 ke ZIP!");
}

if (!$zip->addFile($temp_file2, basename($temp_file2))) {
    die("Gagal menambahkan file2 ke ZIP!");
}

if (!$zip->addFile($temp_file3, basename($temp_file3))) {
    die("Gagal menambahkan file3 ke ZIP!");
}

if (!$zip->addFile($temp_file4, basename($temp_file4))) {
    die("Gagal menambahkan file4 ke ZIP!");
}

$zip->close();

clearstatcache();
if (!file_exists($zip_file) || filesize($zip_file) < 1) {
    die("ZIP file gagal dibuat atau kosong!");
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($zip_file) . '"');
header('Content-Length: ' . filesize($zip_file));
header("Pragma: no-cache");
header("Expires: 0");

ob_clean();
flush();
readfile($zip_file);

unlink($temp_file);
unlink($temp_file2);
unlink($temp_file3);
unlink($temp_file4);
unlink($zip_file);

exit;
?>