<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Initialize database connection
OpenDb();

if (!$koneksi) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$p_id_hdr = isset($_REQUEST['p_id_hdr']) ? intval($_REQUEST['p_id_hdr']) : 0;
$get_header = isset($_REQUEST['get_header']) ? true : false;

// Get header data if requested
if ($get_header) {
    $headerQuery = "SELECT NOMOR_OR, DARI_NAMA, TUJUAN_NAMA FROM db_cit.trip_cit_header WHERE ID = ?";
    $stmt = mysqli_prepare($koneksi, $headerQuery);
    mysqli_stmt_bind_param($stmt, "i", $p_id_hdr);
    mysqli_stmt_execute($stmt);
    $headerResult = mysqli_stmt_get_result($stmt);
    $headerData = mysqli_fetch_assoc($headerResult);
    echo json_encode(['header' => $headerData]);
    exit;
}


$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';
$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID';
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';

$sql = "SELECT a.ID, 
    CASE WHEN VALUTA_KODE = 'IDR' THEN CONCAT(a.VALUTA_KODE,' ',a.DENOM_NAMA) 
         ELSE CONCAT(a.VALUTA_KODE,' ',a.DENOM_NAMA,' => Rp. ', FORMAT(a.KURS_TENGAH, 2)) END VALUTA_KODE, 
    a.TOTAL_LEMBAR, a.TOTAL_NOMINAL
    FROM db_cit.trip_cit_detail a
    WHERE a.ID_HEADER = ? AND a.VALUTA_KODE = 'IDR'";

if (!empty($searchText)) {
    $sql .= " AND (a.VALUTA_KODE LIKE ? OR a.TOTAL_LEMBAR LIKE ?)";
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$rows = isset($_GET['rows']) ? intval($_GET['rows']) : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord LIMIT $start, $rows";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($searchText)) {
    $searchParam = "%$searchText%";
    mysqli_stmt_bind_param($stmt, "iss", $p_id_hdr, $searchParam, $searchParam);
} else {
    mysqli_stmt_bind_param($stmt, "i", $p_id_hdr);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.trip_cit_detail WHERE ID_HEADER = ? AND VALUTA_KODE = 'IDR'";
$totalStmt = mysqli_prepare($koneksi, $totalQuery);
mysqli_stmt_bind_param($totalStmt, "i", $p_id_hdr);
mysqli_stmt_execute($totalStmt);
$totalResult = mysqli_stmt_get_result($totalStmt);
$totalRows = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? ($page - 1) * $rows + 1 : 1);
$sum_lembar = 0;
$sum_nominal = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $sum_lembar += $row['TOTAL_LEMBAR'];
    $sum_nominal += $row['TOTAL_NOMINAL'];

    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'VALUTA_KODE' => $row['VALUTA_KODE'],
        'TOTAL_LEMBAR' => $row['TOTAL_LEMBAR'],
        'TOTAL_NOMINAL' => $row['TOTAL_NOMINAL'],
        'TOTAL_NOMINAL_RP' => number_format($row['TOTAL_NOMINAL'], 2),
    ];
}

mysqli_close($koneksi);

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data,
    'userData' => [
        'GRAND_TOTAL' => $sum_lembar,
        'GRAND_TOTAL_NOMINAL' => $sum_nominal,
    ]
];

echo json_encode($response);