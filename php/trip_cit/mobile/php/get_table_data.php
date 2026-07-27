<?php
// Nonaktifkan error di browser, aktifkan logging
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

// Include dependensi
require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

// Buka koneksi
OpenDb();

// Ambil parameter filter
$f_tgl_awal = $_GET['f_tgl_awal'] ?? date('Y-m-01');
$f_tgl_akhir = $_GET['f_tgl_akhir'] ?? date('Y-m-d');
$f_jenis = $_GET['f_jenis'] ?? 'All';
$f_kode_vendor = $_GET['f_kode_vendor'] ?? 'All';
$searchText = $_GET['searchText'] ?? '';
$searchId = $_GET['id'] ?? null; // New parameter for specific ID search

$sidx = $_GET['sort'] ?? 'TANGGAL';
$sord = $_GET['order'] ?? 'DESC';
$page = (int)($_GET['page'] ?? 1);
$rows = (int)($_GET['rows'] ?? 10);
$start = ($page - 1) * $rows;

$res = [];

try {
    global $koneksi;

    // Bangun query dasar
    $sql = "SELECT 
        a.ID, a.TANGGAL, a.NOMOR_OR, a.JENIS_NAMA, a.KODE_VENDOR,
        a.NASABAH_NAMA, a.NASABAH_LOKASI, a.DARI_NAMA, a.DARI_LOKASI,
        a.TUJUAN_NAMA, a.TUJUAN_LOKASI, a.PETUGAS_NIP, a.PETUGAS_NAMA,
        a.PENGAWAL_NIP, a.PENGAWAL_NAMA, a.DRIVER_NIP, a.DRIVER_NAMA,
        a.KENDARAAN_NAMA, a.KENDARAAN_NOPOL,
        b.TOTAL_LEMBAR, b.TOTAL_NOMINAL
    FROM db_cit.trip_cit_header a
    LEFT JOIN (
        SELECT ID_HEADER, SUM(TOTAL_LEMBAR) AS TOTAL_LEMBAR, SUM(TOTAL_NOMINAL) AS TOTAL_NOMINAL
        FROM db_cit.trip_cit_detail
        GROUP BY ID_HEADER
    ) b ON a.ID = b.ID_HEADER
    WHERE a.TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir'";

    if ($f_jenis !== 'All') {
        $sql .= " AND a.JENIS_ID = '" . $koneksi->real_escape_string($f_jenis) . "'";
    }

    if ($f_kode_vendor !== 'All') {
        $sql .= " AND a.KODE_VENDOR = '" . $koneksi->real_escape_string($f_kode_vendor) . "'";
    }

    if (!empty($searchText)) {
        $search = $koneksi->real_escape_string($searchText);
        $sql .= " AND (
            a.NOMOR_OR LIKE '%$search%' OR
            a.DARI_NAMA LIKE '%$search%' OR
            a.TUJUAN_NAMA LIKE '%$search%' OR
            a.PETUGAS_NAMA LIKE '%$search%' OR
            a.PENGAWAL_NAMA LIKE '%$search%' OR
            a.DRIVER_NAMA LIKE '%$search%' OR
            a.KENDARAAN_NAMA LIKE '%$search%' OR
            a.KENDARAAN_NOPOL LIKE '%$search%'
        )";
    }

    // If specific ID is searched, prioritize it
    $prioritizedRecord = null;
    if (!empty($searchId)) {
        $idSql = $sql . " AND a.ID = '" . $koneksi->real_escape_string($searchId) . "'";
        $idResult = $koneksi->query($idSql);
        
        if ($idResult && $idResult->num_rows > 0) {
            $prioritizedRecord = $idResult->fetch_assoc();
            // Exclude this ID from main query to avoid duplication
            $sql .= " AND a.ID != '" . $koneksi->real_escape_string($searchId) . "'";
        }
    }

    // Total data untuk pagination
    $resultTotal = $koneksi->query($sql);
    $totalRows = $resultTotal->num_rows;
    
    // If we found the prioritized record, add it to total count
    if ($prioritizedRecord) {
        $totalRows++;
    }
    
    $totalPages = $totalRows > 0 ? ceil($totalRows / $rows) : 0;

    // Tambahkan order dan limit
    $sql .= " ORDER BY $sidx $sord LIMIT $start, $rows";

    $result = $koneksi->query($sql);

    if (!$result) {
        throw new Exception("Gagal menjalankan query utama.");
    }

    $data = [];
    $no = $start + 1;
    $grand_total_lembar = 0;
    $grand_total_nominal = 0;

    // If we have a prioritized record and we're on page 1, add it first
    if ($prioritizedRecord && $page == 1) {
        $row = $prioritizedRecord;
        $id_header = $row['ID'];
        $detail = generateDetailHtml($koneksi, $id_header);
        
        $sum_lembar = $row['TOTAL_LEMBAR'];
        $sum_nominal = $row['TOTAL_NOMINAL'];
        
        $grand_total_lembar += $sum_lembar;
        $grand_total_nominal += $sum_nominal;

        $data[] = array_merge($row, [
            'NO' => $no++,
            'DETAIL' => $detail,
        ]);
        
        // Reduce the limit by 1 since we've added one record already
        $rows--;
    }

    // Process the rest of the records
    while ($row = $result->fetch_assoc()) {
        $id_header = $row['ID'];
        $detail = generateDetailHtml($koneksi, $id_header);
        
        $sum_lembar = $row['TOTAL_LEMBAR'];
        $sum_nominal = $row['TOTAL_NOMINAL'];
        
        $grand_total_lembar += $sum_lembar;
        $grand_total_nominal += $sum_nominal;

        $data[] = array_merge($row, [
            'NO' => $no++,
            'DETAIL' => $detail,
        ]);
    }

    $res = [
        'page' => $page,
        'total' => $totalPages,
        'records' => $totalRows,
        'rows' => $data,
        'userData' => [
            'GRAND_TOTAL' => $grand_total_lembar,
            'GRAND_TOTAL_NOMINAL' => $grand_total_nominal,
            'GRAND_TOTAL_TRIP' => $totalRows,
        ],
    ];
} catch (Exception $e) {
    $res = [
        'status' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => [],
    ];
}

// Function to generate detail HTML
function generateDetailHtml($koneksi, $id_header) {
    $detail = '<a href="javascript:input_detail(' . $id_header . ')">';
    $detail .= '<table style="width:100%" border="0">';

    $qDtl = "
        SELECT VALUTA_KODE, DENOM_NAMA, 
            SUM(TOTAL_LEMBAR) AS TOTAL_LEMBAR,
            SUM(TOTAL_NOMINAL) AS TOTAL_NOMINAL
        FROM db_cit.trip_cit_detail 
        WHERE ID_HEADER = '$id_header'
        GROUP BY VALUTA_KODE, DENOM_NAMA
    ";
    $resDtl = $koneksi->query($qDtl);

    $sum_lembar = 0;
    $sum_nominal = 0;
    $num = 1;

    while ($d = $resDtl->fetch_assoc()) {
        $detail .= '<tr>';
        $detail .= '<td>' . $num++ . '.</td>';
        $detail .= '<td>' . $d['VALUTA_KODE'] . ' ' . (is_numeric($d['DENOM_NAMA']) ? number_format($d['DENOM_NAMA']) : $d['DENOM_NAMA']) . '</td>';
        $detail .= '<td align="right"><b>' . number_format($d['TOTAL_LEMBAR']) . '</b></td>';
        $detail .= '<td align="right">= <b>Rp. ' . number_format($d['TOTAL_NOMINAL'], 2) . '</b></td>';
        $detail .= '</tr>';

        $sum_lembar += $d['TOTAL_LEMBAR'];
        $sum_nominal += $d['TOTAL_NOMINAL'];
    }

    $detail .= '<tr bgcolor="yellow"><td colspan="2" align="center"><b>Total</b></td>';
    $detail .= '<td align="right">' . number_format($sum_lembar) . '</td>';
    $detail .= '<td align="right">Rp. ' . number_format($sum_nominal, 2) . '</td></tr>';
    $detail .= '</table></a>';

    return $detail;
}

// Keluarkan output JSON
echo json_encode($res);