<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_id_hdr = isset($_REQUEST['p_id_hdr']) ? $_REQUEST['p_id_hdr'] : 0;
$p_periode = isset($_REQUEST['p_periode']) ? $_REQUEST['p_periode'] : date('Y-m');
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$sql = "SELECT 
a.ID,
a.TANGGAL,
a.NOMOR_OR,
a.NASABAH_NAMA,
a.TUJUAN_NAMA,
a.NASABAH_PREMI_CIT,
a.PICKUP_RUPIAH,
a.PICKUP_VALAS,
a.TOTAL_PICKUP,
a.TOTAL_INVOICE
FROM 
db_cit.tagihan_cit_bulan_dtl a
WHERE 
1=1 
AND a.ID_HDR = '$p_id_hdr'
AND DATE_FORMAT(a.TANGGAL, '%Y-%m') = '$p_periode'
";

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (a.TANGGAL LIKE '%$searchText%' OR a.NOMOR_OR LIKE '%$searchText%' OR a.NASABAH_NAMA LIKE '%$searchText%' OR a.TUJUAN_NAMA LIKE '%$searchText%')";
}

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.tagihan_cit_bulan_dtl WHERE ID_HDR = '$p_id_hdr' AND DATE_FORMAT(TANGGAL, '%Y-%m') = '$p_periode'";
$totalResult = $koneksi->query($totalQuery);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page + 1 : $page);
$sum_idr = 0;
$sum_valas = 0;
$sum_premi_cit = 0;
$sum_pickup = 0;
$sum_invoice = 0;
while ($row = $result->fetch_assoc()) {

    $ID = $row['ID'];

    $total_pickup = $row['TOTAL_PICKUP'];
    $total_invoice = $row['TOTAL_INVOICE'];

    $total_idr = $row['PICKUP_RUPIAH'];
    $total_valas = $row['PICKUP_VALAS'];

    $gTotal = ($total_idr+$total_valas);
    $premi_cit = (($row['NASABAH_PREMI_CIT']/100)*$gTotal);

    $sum_idr = $sum_idr+$total_idr;
    $sum_valas = $sum_valas+$total_valas;
    $sum_premi_cit = $sum_premi_cit+$premi_cit;
    $sum_pickup = $sum_pickup+$total_pickup;
    $sum_invoice = $sum_invoice+$total_invoice;

    $data[] = [
        'NO' => $no++,
        'TANGGAL' => $row['TANGGAL'],
        'NOMOR_OR' => $row['NOMOR_OR'],
        'NASABAH_NAMA' => $row['NASABAH_NAMA'],
        'TUJUAN_NAMA' => $row['TUJUAN_NAMA'],
        'TOTAL_NOMINAL_RP' => number_format($total_idr,2),
        'TOTAL_NOMINAL_ASING' => number_format($total_valas,2),
        'TOTAL_PREMI_CIT' => number_format($premi_cit,2),
        'TOTAL_PICKUP' => number_format($total_pickup,2),
        'TOTAL_INVOICE' => number_format($total_invoice,2),
        'TOTAL_NOMINAL_RP1' => ($total_idr),
        'TOTAL_NOMINAL_ASING1' => ($total_valas),
        'TOTAL_PREMI_CIT1' => ($premi_cit),
        'TOTAL_PICKUP1' => ($total_pickup),
        'TOTAL_INVOICE1' => ($total_invoice),
    ];
}

$koneksi->close();

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data,
    'userData' => [
        'GRAND_TOTAL_RP' => $sum_idr,
        'GRAND_TOTAL_VALAS' => $sum_valas,
        'GRAND_TOTAL_PREMI_CIT' => $sum_premi_cit,
        'GRAND_TOTAL_PICKUP' => $sum_pickup,
        'GRAND_TOTAL_INVOICE' => $sum_invoice,
    ]
];

echo json_encode($response);