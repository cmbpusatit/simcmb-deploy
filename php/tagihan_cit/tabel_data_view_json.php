<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';
$p_bulan = isset($_REQUEST['p_bulan']) ? $_REQUEST['p_bulan'] : date('m');
$p_tahun = isset($_REQUEST['p_tahun']) ? $_REQUEST['p_tahun'] : date('Y');

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'PERIODE'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$periode = date('Y-m', strtotime('-1 month', strtotime($p_tahun.'-'.$p_bulan.'-01')));

$sql = "SELECT 
    a.ID_HEADER AS ID, 
    a.PERIODE, 
    a.PERIODE_NAMA, 
    CASE WHEN b.NAMA IS NOT NULL THEN b.NAMA ELSE a.NAMA END AS NAMA,
    CASE WHEN b.LOKASI IS NOT NULL THEN b.LOKASI ELSE a.LOKASI END AS LOKASI,
    CASE WHEN b.NO_SPK IS NOT NULL THEN b.NO_SPK ELSE a.NO_SPK END AS NO_SPK,
    CASE WHEN b.TGL_SPK IS NOT NULL THEN b.TGL_SPK ELSE a.TGL_SPK END AS TGL_SPK,
    CASE WHEN b.TRIP IS NOT NULL THEN b.TRIP ELSE a.TRIP END AS TRIP,
    b.NO_SURAT,
    b.UP_NAMA,
    IFNULL(FORMAT(b.TOTAL_TAGIHAN,2),0) TOTAL_TAGIHAN,
    IFNULL(b.TOTAL_TAGIHAN,0) TOTAL_TAGIHAN_ORI,
    b.ID ID_HDR
FROM 
    db_cit.tagihan_cit_bulan_v a 
JOIN 
    db_cit.tagihan_cit_bulan_hdr b 
ON 
    a.ID_HEADER = b.ID_HEADER 
    AND a.PERIODE = b.PERIODE
WHERE 
    a.PERIODE = '$periode'
";

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (a.PERIODE_NAMA LIKE '%$searchText%' OR a.NAMA LIKE '%$searchText%' OR a.LOKASI LIKE '%$searchText%' OR a.NO_SPK LIKE '%$searchText%' OR a.TGL_SPK LIKE '%$searchText%' OR b.NO_SURAT LIKE '%$searchText%' OR b.UP_NAMA LIKE '%$searchText%')";
}

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.tagihan_cit_bulan_v WHERE periode = '$periode'";
$totalResult = $koneksi->query($totalQuery);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page + 1 : $page);
$sum_tagihan = 0;
while ($row = $result->fetch_assoc()) {

    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'PERIODE' => $row['PERIODE'],
        'PERIODE_NAMA' => $row['PERIODE_NAMA'],
        'NAMA' => $row['NAMA'],
        'LOKASI' => $row['LOKASI'],
        'NO_SPK' => $row['NO_SPK'],
        'TGL_SPK' => $row['TGL_SPK'],
        'TGL_SPK_INDO' => tgl_indo($row['TGL_SPK']),
        'TRIP' => $row['TRIP'],
        'NO_SURAT' => $row['NO_SURAT'],
        'UP_NAMA' => $row['UP_NAMA'],
        'TOTAL_TAGIHAN' => $row['TOTAL_TAGIHAN'],
        'TOTAL_TAGIHAN_ORI' => $row['TOTAL_TAGIHAN_ORI'],
        'ID_HDR' => $row['ID_HDR'],
    ];
}

$sum_tagihan = $sum_tagihan+GetValue("db_cit.tagihan_cit_bulan_hdr", "ifnull(sum(TOTAL_TAGIHAN), 0)", "periode = '$periode'");

$koneksi->close();

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data,
    'userData' => [
        "GRAND_TOTAL_TAGIHAN" => $sum_tagihan,
    ]
];

echo json_encode($response);