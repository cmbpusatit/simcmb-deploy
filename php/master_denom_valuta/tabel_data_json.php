<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$f_kode_valuta = isset($_REQUEST['f_kode_valuta']) ? $_REQUEST['f_kode_valuta'] : 'All';
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$sql = "SELECT 
a.ID, 
a.KODE_VALUTA, 
a.DENOM_NAMA, 
a.DENOM 
FROM 
db_cit.master_denom_valuta a 
WHERE 
1=1 
";

if ($f_kode_valuta != 'All') {
    $f_kode_valuta = $koneksi->real_escape_string($f_kode_valuta);

    $sql .= " AND KODE_VALUTA = '$f_kode_valuta'";
}

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (KODE_VALUTA LIKE '%$searchText%' OR DENOM_NAMA LIKE '%$searchText%' OR DENOM LIKE '%$searchText%')";
}

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.master_denom_valuta";
$totalResult = $koneksi->query($totalQuery);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page+1 : $page);
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'NO'            => $no++ ,
        'ID'            => $row['ID'] ,
        'KODE_VALUTA'   => $row['KODE_VALUTA'] ,
        'DENOM_NAMA'    => $row['DENOM_NAMA'] ,
        'DENOM'         => $row['DENOM'] ,
    ];
}

$koneksi->close();

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data
];

echo json_encode($response);