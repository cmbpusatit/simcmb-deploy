<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-error.log');

header('Content-Type: application/json');

require_once("../../../../include/sessionchecker.php");
require_once("../../../../include/common.php");
require_once("../../../../include/rupiah.php");
require_once("../../../../include/mainconfig.php");
require_once("../../../../include/db_functions.php");
require_once("../../../../include/sessioninfo.php");

OpenDb();

global $koneksi;

// Handle POST request — Save Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['ID_HEADER']) || empty($input['DETAILS']) || !is_array($input['DETAILS'])) {
        http_response_code(400);
        echo json_encode([
            'status' => false,
            'message' => 'Data tidak lengkap atau format salah.'
        ]);
        exit;
    }

    try {
        $id_header = $input['ID_HEADER'];
        $created_by = $_SESSION['username'] ?? 'system';

        $stmt = $koneksi->prepare("
            INSERT INTO db_cit.trip_cit_detail (
                ID_HEADER, VALUTA_KODE, DENOM_NAMA, DENOM, 
                TOTAL_LEMBAR, KURS_TENGAH, TOTAL_NOMINAL, CREATED_BY
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($input['DETAILS'] as $row) {
            if (empty($row['VALUTA_KODE']) || empty($row['DENOM_NAMA']) || empty($row['JUMLAH']) || empty($row['KURS_TENGAH'])) {
                continue;
            }

            // For foreign currency, TOTAL_LEMBAR is the same as JUMLAH
            $total_lembar = $row['JUMLAH'];
            $denom = is_numeric($row['DENOM_NAMA']) ? $row['DENOM_NAMA'] : 1;
            $total_nominal = $denom * $total_lembar * $row['KURS_TENGAH'];

            $stmt->bind_param(
                "issddids",
                $id_header,
                $row['VALUTA_KODE'],
                $row['DENOM_NAMA'],
                $denom,
                $total_lembar,
                $row['KURS_TENGAH'],
                $total_nominal,
                $created_by
            );

            $stmt->execute();
        }

        // Get updated totals
        $qTotal = "SELECT SUM(TOTAL_LEMBAR) AS TOTAL_LEMBAR, SUM(TOTAL_NOMINAL) AS TOTAL_NOMINAL 
                  FROM db_cit.trip_cit_detail WHERE ID_HEADER = ?";
        $stmtTotal = $koneksi->prepare($qTotal);
        $stmtTotal->bind_param("i", $id_header);
        $stmtTotal->execute();
        $totals = $stmtTotal->get_result()->fetch_assoc();

        echo json_encode([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => [
                'TOTAL_LEMBAR' => $totals['TOTAL_LEMBAR'],
                'TOTAL_NOMINAL' => $totals['TOTAL_NOMINAL']
            ]
        ]);
        exit;

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
        exit;
    }
}

// Handle GET request — Fetch List
$p_id_hdr = isset($_REQUEST['p_id_hdr']) ? $_REQUEST['p_id_hdr'] : 0;

// Get detail list for foreign currency
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';
$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID';
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';

$sql = "SELECT 
    a.ID, 
    a.VALUTA_KODE, 
    a.DENOM_NAMA,
    a.TOTAL_LEMBAR,
    a.KURS_TENGAH,
    a.TOTAL_NOMINAL
FROM db_cit.trip_cit_detail a
WHERE a.ID_HEADER = ? AND a.VALUTA_KODE != 'IDR'";

if (!empty($searchText)) {
    $sql .= " AND (a.VALUTA_KODE LIKE ? OR a.DENOM_NAMA LIKE ? OR a.TOTAL_LEMBAR LIKE ?)";
    $searchLike = '%' . $searchText . '%';
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$rows = isset($_GET['rows']) ? (int)$_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord LIMIT ?, ?";

$stmt = $koneksi->prepare($sql);
if (!empty($searchText)) {
    $stmt->bind_param("isssii", $p_id_hdr, $searchLike, $searchLike, $searchLike, $start, $rows);
} else {
    $stmt->bind_param("iii", $p_id_hdr, $start, $rows);
}
$stmt->execute();
$result = $stmt->get_result();

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.trip_cit_detail WHERE ID_HEADER = ? AND VALUTA_KODE != 'IDR'";
$stmtTotal = $koneksi->prepare($totalQuery);
$stmtTotal->bind_param("i", $p_id_hdr);
$stmtTotal->execute();
$totalRows = $stmtTotal->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page + 1 : $page);
$sum_lembar = 0;
$sum_nominal = 0;

while ($row = $result->fetch_assoc()) {
    $sum_lembar += $row['TOTAL_LEMBAR'];
    $sum_nominal += $row['TOTAL_NOMINAL'];

    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'VALUTA_KODE' => $row['VALUTA_KODE'],
        'DENOM_NAMA' => $row['DENOM_NAMA'],
        'TOTAL_LEMBAR' => $row['TOTAL_LEMBAR'],
        'KURS_TENGAH' => $row['KURS_TENGAH'],
        'TOTAL_NOMINAL' => $row['TOTAL_NOMINAL']
    ];
}

$koneksi->close();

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