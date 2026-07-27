<?php
// Nonaktifkan tampilan error ke browser (untuk response JSON bersih)
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Tulis error ke log file (opsional tapi sangat disarankan)
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log'); // Pastikan path ini bisa ditulis server

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb(); // Penting, pastikan koneksi dibuka jika belum ada

$p_id_hdr = isset($_REQUEST['p_id_hdr']) ? $_REQUEST['p_id_hdr'] : 0;
$get_header = isset($_REQUEST['get_header']) ? true : false;

// Get header data if requested
if ($get_header) {
    $headerQuery = "SELECT 
          NOMOR_OR, 
          DARI_NAMA, 
          TUJUAN_NAMA
        FROM 
          db_cit.trip_cit_header
        WHERE 
          ID = ?";
    
    $stmt = $koneksi->prepare($headerQuery);
    $stmt->bind_param("i", $p_id_hdr);
    $stmt->execute();
    $headerResult = $stmt->get_result();
    $headerData = $headerResult->fetch_assoc();
    
    echo json_encode(['header' => $headerData]);
    exit;
}

$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$rows = isset($_GET['rows']) ? intval($_GET['rows']) : 10;
$start = ($page - 1) * $rows;

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID';
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';

// Base query
$sql = "SELECT 
          a.ID, 
          CASE 
            WHEN a.VALUTA_KODE = 'IDR' THEN CONCAT(a.VALUTA_KODE,' ',a.DENOM_NAMA) 
            ELSE CONCAT(a.VALUTA_KODE,' ',a.DENOM_NAMA,' => Rp. ', FORMAT(a.KURS_TENGAH, 2)) 
          END AS VALUTA_KODE, 
          a.TOTAL_LEMBAR,
          a.TOTAL_NOMINAL
        FROM 
          db_cit.trip_cit_detail a
        WHERE 
          a.ID_HEADER = ?
        ";

// Add search filter if provided
if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText);
    $sql .= " AND (a.VALUTA_KODE LIKE '%$searchText%' OR a.DENOM_NAMA LIKE '%$searchText%')";
}

// Prepare and execute main query
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $p_id_hdr);
$stmt->execute();
$result = $stmt->get_result();

// Get total count
$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.trip_cit_detail WHERE ID_HEADER = ?";
if (!empty($searchText)) {
    $totalQuery .= " AND (VALUTA_KODE LIKE '%$searchText%' OR DENOM_NAMA LIKE '%$searchText%')";
}

$totalStmt = $koneksi->prepare($totalQuery);
$totalStmt->bind_param("i", $p_id_hdr);
$totalStmt->execute();
$totalResult = $totalStmt->get_result();
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

// Apply sorting and pagination
$sql .= " ORDER BY $sidx $sord LIMIT ?, ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("iii", $p_id_hdr, $start, $rows);
$stmt->execute();
$result = $stmt->get_result();

// Process data
$data = [];
$no = $start + 1;
$sum_lembar = 0;
$sum_nominal = 0;

while ($row = $result->fetch_assoc()) {
    $sum_lembar += $row['TOTAL_LEMBAR'];
    $sum_nominal += $row['TOTAL_NOMINAL'];

    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'VALUTA_KODE' => $row['VALUTA_KODE'],
        'TOTAL_LEMBAR' => number_format($row['TOTAL_LEMBAR'], 0, ',', '.'),
        'TOTAL_NOMINAL' => $row['TOTAL_NOMINAL'],
        'TOTAL_NOMINAL_RP' => 'Rp ' . number_format($row['TOTAL_NOMINAL'], 2, ',', '.'),
    ];
}

$koneksi->close();

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data,
    'userData' => [
        'GRAND_TOTAL' => number_format($sum_lembar, 0, ',', '.'),
        'GRAND_TOTAL_NOMINAL' => $sum_nominal,
    ]
];

echo json_encode($response);
?>