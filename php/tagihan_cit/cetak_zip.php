<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php_errors.log');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

require '../../vendor/autoload.php'; // Load PHPWord

use PhpOffice\PhpWord\TemplateProcessor;

global $koneksi;
if (!$koneksi) {
    die("Koneksi database gagal!");
}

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

// Get GRAND_TOTAL_FEE_OL_PLUS_INVOICE using the same logic as get_tagihan function
$id_header = $rowData['ID_HEADER'];
$periode = $rowData['PERIODE'];

$sql_tagihan = "
WITH nasabah_header AS (
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) AS ID,
        x.NAMA,
        x.LOKASI
    FROM db_cit.master_nasabah_header x
    WHERE
        x.ID = '$id_header'
    UNION ALL
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID,
        y.NAMA,
        y.LOKASI
    FROM db_cit.master_nasabah_header x
    JOIN db_cit.master_nasabah_detail y
        ON x.ID = y.ID_HEADER
    WHERE
        x.ID = '$id_header'
), trip_data AS (
    SELECT
        a.ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR,
        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ,
        COUNT(DISTINCT a.ID) AS TRIP_COUNT
    FROM db_cit.trip_cit_header a
    JOIN nasabah_header b
        ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
    JOIN db_cit.trip_cit_detail d
        ON a.ID = d.ID_HEADER
    WHERE DATE_FORMAT(a.TANGGAL, '%Y-%m') = '$periode'
    GROUP BY
        a.ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        a.NASABAH_TYPE,
        a.NASABAH_ID
), summary_data AS (
    SELECT
        b.ID_HEADER AS ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        SUM(a.TRIP_COUNT) AS TRIP,
        a.XID,
        SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN a.NASABAH_FEE_OL ELSE NULL END AS FEE_OL,
        SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) AS TOTAL_NOMINAL_SUM,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL ELSE 0 END AS TOTAL_FEE_OL,
        SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE AS INVOICE,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL ELSE 0 END + (SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE) AS TOTAL_FEE_OL_PLUS_INVOICE,
        ROUND((SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) * (a.NASABAH_PREMI_CIT / 100)), 0) AS PREMI_CIT
    FROM trip_data a
    JOIN nasabah_header b
        ON a.XID = b.ID
    GROUP BY
        b.ID_HEADER,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        a.XID
)
SELECT
    s.*
FROM summary_data s
WHERE s.ID = '$id_header'
";

// echo $sql_tagihan;
// echo "<pre>";
// echo htmlspecialchars($sql_tagihan);
// echo "</pre>";
// die();

$result_tagihan = $koneksi->query($sql_tagihan);
$grand_total_tagihan = 0;
if ($result_tagihan && $result_tagihan->num_rows > 0) {
    while ($row_tagihan = $result_tagihan->fetch_assoc()) {
        $grand_total_tagihan += $row_tagihan['TOTAL_FEE_OL_PLUS_INVOICE'];
    }
}

$NO_SURAT = $rowData['NO_SURAT'];
$TGL_SURAT = tgl_indo($rowData['TGL_SURAT']);
$SURAT_KEPADA = $rowData['SURAT_KEPADA'];
$UP_NAMA = $rowData['UP_NAMA'];

$PERIODE = isset($rowData['PERIODE']) ? $rowData['PERIODE'] : date('Y-m');
$PERIODE_TGL = generatePeriode($PERIODE);
$PERIHAL = "Pengajuan Tagihan Cash In Transit (CIT) Global Count PT. Cakrawala Mitra Bersama Periode $PERIODE_TGL";

$NASABAH_NAMA = $rowData['NASABAH_NAMA'];

// Debug: Check if values are empty
if (empty($PERIODE_TGL)) $PERIODE_TGL = "Periode tidak tersedia";
if (empty($NO_SURAT)) $NO_SURAT = "No surat tidak tersedia";
if (empty($NASABAH_NAMA)) $NASABAH_NAMA = "Nama nasabah tidak tersedia";

#================== TEMPLATE 01 ===================

$TRIP = $rowData['TRIP'] ?: '0';
$SPK = $rowData['NO_SPK'] . ' tanggal ' . tgl_indo($rowData['TGL_SPK']);

$TOTAL_TAGIHAN = $grand_total_tagihan;
$TOTAL_TAGIHAN_NUM = str_replace(',', '.', number_format($TOTAL_TAGIHAN));
$VAT_NOMINAL = ($TOTAL_TAGIHAN * (1.1 / 100));
$VAT_NOMINAL_NUM = str_replace(',','.',number_format($VAT_NOMINAL));
$TAGIHAN_VAT_NUM = ($TOTAL_TAGIHAN + $VAT_NOMINAL);
$TAGIHAN_VAT = str_replace(',','.',number_format($TAGIHAN_VAT_NUM));

// Debug check
if (empty($TRIP)) $TRIP = '0';
if (empty($TOTAL_TAGIHAN_NUM)) $TOTAL_TAGIHAN_NUM = '0';
if (empty($VAT_NOMINAL_NUM)) $VAT_NOMINAL_NUM = '0';
if (empty($TAGIHAN_VAT)) $TAGIHAN_VAT = '0';

$template_path = "01_Surat_Pengantar.docx";
if (!file_exists($template_path)) {
    die("File1 template tidak ditemukan!");
}

$temp_file = "temp/01_Surat_Pengantar - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

// Copy template to temp file first
copy($template_path, $temp_file);

$templateProcessor = new TemplateProcessor($temp_file);

// Debug: Show what variables are found in template
// Removed debug file creation due to permission issues

// Set values using multiple methods
$variables = [
    'NO_SURAT' => $NO_SURAT ?: '',
    'TGL_SURAT' => $TGL_SURAT ?: '',
    'SURAT_KEPADA' => $SURAT_KEPADA ?: '',
    'UP_NAMA' => $UP_NAMA ?: '',
    'PERIHAL' => $PERIHAL ?: '',
    'NASABAH_NAMA' => $NASABAH_NAMA ?: '',
    'PERIODE_TGL' => $PERIODE_TGL,
    'TRIP' => $TRIP ?: '',
    'SPK' => $SPK ?: '',
    'TOTAL_TAGIHAN' => $TOTAL_TAGIHAN_NUM ?: '0',
    'VAT_NOMINAL' => $VAT_NOMINAL_NUM ?: '0',
    'TAGIHAN_VAT' => $TAGIHAN_VAT ?: '0'
];

// Try setValue with different formats
foreach ($variables as $key => $value) {
    // Try all possible formats that might exist in template
    $templateProcessor->setValue($key, $value);
    $templateProcessor->setValue('{' . $key . '}', $value);
    $templateProcessor->setValue('${' . $key . '}', $value);
    $templateProcessor->setValue('$' . $key, $value);
    $templateProcessor->setValue('{ ' . $key . ' }', $value);
    $templateProcessor->setValue('${ ' . $key . ' }', $value);
    $templateProcessor->setValue('$ ' . $key, $value);
    $templateProcessor->setValue('$' . $key . ' ', $value);
    $templateProcessor->setValue(' $' . $key, $value);
    $templateProcessor->setValue(' ${' . $key . '}', $value);
    $templateProcessor->setValue('${' . $key . '} ', $value);
}

$templateProcessor->saveAs($temp_file);

// Additional fix for broken placeholders - edit XML directly
$zip = new ZipArchive();
if ($zip->open($temp_file) === TRUE) {
    $documentXml = $zip->getFromName('word/document.xml');
    if ($documentXml !== false) {
        // Use regex to find and replace broken placeholders
        $documentXml = preg_replace('/\{\s*TRIP\s*\}/', $TRIP, $documentXml);
        $documentXml = preg_replace('/\{\s*TOTAL_TAGIHAN\s*\}/', $TOTAL_TAGIHAN_NUM, $documentXml);
        $documentXml = preg_replace('/\{\s*VAT_NOMINAL\s*\}/', $VAT_NOMINAL_NUM, $documentXml);
        $documentXml = preg_replace('/\{\s*TAGIHAN_VAT\s*\}/', $TAGIHAN_VAT, $documentXml);
        
        // Try to fix split placeholders across XML tags
        $documentXml = preg_replace('/<[^>]*>\{<[^>]*>([^<}]+)<[^>]*>\}<[^>]*>/', '$1', $documentXml);
        $documentXml = preg_replace('/\{[^}]*TRIP[^}]*\}/', $TRIP, $documentXml);
        $documentXml = preg_replace('/\{[^}]*TOTAL_TAGIHAN[^}]*\}/', $TOTAL_TAGIHAN_NUM, $documentXml);
        $documentXml = preg_replace('/\{[^}]*VAT_NOMINAL[^}]*\}/', $VAT_NOMINAL_NUM, $documentXml);
        $documentXml = preg_replace('/\{[^}]*TAGIHAN_VAT[^}]*\}/', $TAGIHAN_VAT, $documentXml);
        
        $zip->deleteName('word/document.xml');
        $zip->addFromString('word/document.xml', $documentXml);
    }
    $zip->close();
}

#================== END TEMPLATE 01 ===================

#================== TEMPLATE 02 ===================

$template_path2 = "02_Surat_Pengantar_Asuransi.docx";
if (!file_exists($template_path2)) {
    die("File2 template tidak ditemukan!");
}

$temp_file2 = "temp/02_Surat_Pengantar_Asuransi - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";
copy($template_path2, $temp_file2);

// GET DATA FIRST
$sql2 = "SELECT 
    a.NASABAH_NAMA,
    SUM(a.PICKUP_RUPIAH) PICKUP_RUPIAH,
    SUM(IFNULL(a.PICKUP_VALAS,0)) PICKUP_VALAS,
    SUM(a.NASABAH_PREMI_CIT) NASABAH_PREMI_CIT,
    SUM(a.TOTAL_PREMI_CIT) TOTAL_PREMI_CIT
FROM db_cit.tagihan_cit_bulan_dtl a
WHERE a.ID_HDR = '$p_id'
GROUP BY a.NASABAH_NAMA";

$result2 = $koneksi->query($sql2);
if (!$result2) {
    die("Error Query 2: " . $koneksi->error);
}

$dataList = $result2->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$TOTAL_PICKUP_RUPIAH = 0;
$TOTAL_PICKUP_VALAS = 0;
$TOTAL_PREMI_CIT = 0;

if (!empty($dataList)) {
    foreach ($dataList as $data) {
        $TOTAL_PICKUP_RUPIAH += $data['PICKUP_RUPIAH'];
        $TOTAL_PICKUP_VALAS += $data['PICKUP_VALAS'];
        $TOTAL_PREMI_CIT += $data['TOTAL_PREMI_CIT'];
    }
}

// AGGRESSIVE XML PREPROCESSING
$zip2 = new ZipArchive();
if ($zip2->open($temp_file2) === TRUE) {
    $documentXml2 = $zip2->getFromName('word/document.xml');
    if ($documentXml2 !== false) {
        
        // STEP 1: Clean all broken placeholders
        $documentXml2 = preg_replace_callback('/\{([^}]*)\}/', function($matches) {
            return '{' . strip_tags(preg_replace('/\s+/', ' ', trim($matches[1]))) . '}';
        }, $documentXml2);
        
        // STEP 2: Direct value replacement (bypass TemplateProcessor)
        $replacements = [
            '{NO_SURAT}' => $NO_SURAT ?: '',
            '{TGL_SURAT}' => $TGL_SURAT ?: '',
            '{SURAT_KEPADA}' => $SURAT_KEPADA ?: '',
            '{UP_NAMA}' => $UP_NAMA ?: '',
            '{PERIHAL}' => $PERIHAL ?: '',
            '{NASABAH_NAMA}' => $NASABAH_NAMA ?: '',
            '{PERIODE_TGL}' => $PERIODE_TGL ?: '',
            '{TOTAL_PICKUP_RUPIAH}' => str_replace(',', '.', number_format($TOTAL_PICKUP_RUPIAH)),
            '{TOTAL_PICKUP_VALAS}' => str_replace(',', '.', number_format($TOTAL_PICKUP_VALAS)),
            '{TOTAL_PREMI_CIT}' => str_replace(',', '.', number_format($TOTAL_PREMI_CIT)),
            '{TOTAL_TAGIHAN}' => str_replace(',', '.', number_format($TOTAL_PREMI_CIT))
        ];
        
        if (!empty($dataList)) {
            $replacements['{NASABAH_PREMI_CIT}'] = ($dataList[0]['NASABAH_PREMI_CIT'] * 100) . '%';
            $replacements['{NUM}'] = '1';
            $replacements['{NAMA}'] = $dataList[0]['NASABAH_NAMA'];
            $replacements['{PICKUP_RUPIAH}'] = str_replace(',', '.', number_format($dataList[0]['PICKUP_RUPIAH']));
            $replacements['{PICKUP_VALAS}'] = str_replace(',', '.', number_format($dataList[0]['PICKUP_VALAS']));
            $replacements['{PREMI_CIT}'] = str_replace(',', '.', number_format($dataList[0]['TOTAL_PREMI_CIT']));
        } else {
            $replacements['{NASABAH_PREMI_CIT}'] = '0%';
            $replacements['{NUM}'] = '1';
            $replacements['{NAMA}'] = $NASABAH_NAMA;
            $replacements['{PICKUP_RUPIAH}'] = '0';
            $replacements['{PICKUP_VALAS}'] = '0';
            $replacements['{PREMI_CIT}'] = '0';
        }
        
        // Apply all replacements
        foreach ($replacements as $placeholder => $value) {
            $documentXml2 = str_replace($placeholder, $value, $documentXml2);
        }
        
        // STEP 3: Handle any remaining broken placeholders with regex
        foreach ($replacements as $placeholder => $value) {
            $varName = trim($placeholder, '{}');
            $pattern = '/\{[^}]*' . preg_quote($varName, '/') . '[^}]*\}/';
            $documentXml2 = preg_replace($pattern, $value, $documentXml2);
        }
        
        $zip2->deleteName('word/document.xml');
        $zip2->addFromString('word/document.xml', $documentXml2);
    }
    $zip2->close();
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

$templateProcessor3 = new TemplateProcessor($template_path3);

$variables3 = [
    'NO_SURAT' => $NO_SURAT ?: '',
    'TGL_SURAT' => $TGL_SURAT ?: '',
    'NASABAH_NAMA' => $NASABAH_NAMA ?: '',
    'PERIODE_TGL' => $PERIODE_TGL,
    'PERIDO_TANGGAL' => $PERIODE_TGL, // Fix typo in template
    'TOTAL_TAGIHAN_NAMA' => $TOTAL_TAGIHAN_NAMA ?: '',
    'TOTAL_TAGIHAN' => $TOTAL_TAGIHAN_NUM ?: '0'
];

foreach ($variables3 as $key => $value) {
    $templateProcessor3->setValue($key, $value);
    $templateProcessor3->setValue('${' . $key . '}', $value);
    $templateProcessor3->setValue('{' . $key . '}', $value);
    $templateProcessor3->setValue('$' . $key, $value);
    $templateProcessor3->setValue('${ ' . $key . ' }', $value);
    $templateProcessor3->setValue('{ ' . $key . ' }', $value);
}

$templateProcessor3->saveAs($temp_file3);

#================== END TEMPLATE 03 ===================

#================== TEMPLATE 04 ===================

$TOTAL_PREMI_CIT_NAMA = kalimatRupiah($TOTAL_PREMI_CIT);
$TOTAL_PREMI_CIT_NUM = str_replace(',', '.',number_format($TOTAL_PREMI_CIT));

$template_path4 = "04_Kwitansi_Pengantar_Asuransi.docx";
if (!file_exists($template_path4)) {
    die("File4 template tidak ditemukan!");
}

$temp_file4 = "temp/04_Kwitansi_Pengantar_Asuransi - $NASABAH_NAMA $PERIODE_TGL ".date('His').".docx";

$templateProcessor4 = new TemplateProcessor($template_path4);

$variables4 = [
    'NO_SURAT' => $NO_SURAT ?: '',
    'TGL_SURAT' => $TGL_SURAT ?: '',
    'NASABAH_NAMA' => $NASABAH_NAMA ?: '',
    'PERIODE_TGL' => $PERIODE_TGL,
    'PERIDO_TANGGAL' => $PERIODE_TGL, // Fix typo in template
    'TOTAL_PREMI_CIT_NAMA' => $TOTAL_PREMI_CIT_NAMA ?: '',
    'TOTAL_PREMI_CIT' => $TOTAL_PREMI_CIT_NUM ?: '0',
    'TOTAL_TAGIHAN' => $TOTAL_PREMI_CIT_NUM ?: '0' // Template shows TOTAL_TAGIHAN
];

foreach ($variables4 as $key => $value) {
    $templateProcessor4->setValue($key, $value);
    $templateProcessor4->setValue('${' . $key . '}', $value);
    $templateProcessor4->setValue('{' . $key . '}', $value);
    $templateProcessor4->setValue('$' . $key, $value);
    $templateProcessor4->setValue('${ ' . $key . ' }', $value);
    $templateProcessor4->setValue('{ ' . $key . ' }', $value);
}

$templateProcessor4->saveAs($temp_file4);

#================== END TEMPLATE 04 ===================

$zip_file = "temp/CIT - $NASABAH_NAMA $PERIODE_TGL ".date('His').".zip";

if (!is_dir('temp')) {
    if (!mkdir('temp', 0755, true)) {
        die("Gagal membuat direktori temp!");
    }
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

// Cleanup temporary files
if (file_exists($temp_file)) unlink($temp_file);
if (file_exists($temp_file2)) unlink($temp_file2);
if (file_exists($temp_file3)) unlink($temp_file3);
if (file_exists($temp_file4)) unlink($temp_file4);
if (file_exists($zip_file)) unlink($zip_file);

exit;
