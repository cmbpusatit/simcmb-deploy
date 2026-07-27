<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$f_kode_vendor = isset($_REQUEST['f_kode_vendor']) ? $_REQUEST['f_kode_vendor'] : 'All';
$f_jabatan = isset($_REQUEST['f_jabatan']) ? $_REQUEST['f_jabatan'] : 'All';
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$sql = "SELECT 
a.ID, 
a.KODE_VENDOR, 
b.NAMA JABATAN_NAMA,
a.NAMA, 
a.NIP, 
a.NIK, 
a.NO_HP,
a.PASSWORD 
FROM 
db_cit.master_pegawai a 
LEFT JOIN db_cit.master_jabatan b ON a.JABATAN_ID = b.ID
WHERE 
1=1 
";

if ($f_kode_vendor != 'All') {
    $f_kode_vendor = $koneksi->real_escape_string($f_kode_vendor);

    $sql .= " AND a.KODE_VENDOR = '$f_kode_vendor'";
}

if ($f_jabatan != 'All') {
    $f_jabatan = $koneksi->real_escape_string($f_jabatan);

    $sql .= " AND JABATAN_ID = '$f_jabatan'";
}

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (a.KODE_VENDOR LIKE '%$searchText%' OR b.NAMA LIKE '%$searchText%' OR a.NAMA LIKE '%$searchText%' OR a.NIP LIKE '%$searchText%' OR a.NIK LIKE '%$searchText%' OR a.NO_HP LIKE '%$searchText%')";
}

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.master_pegawai";
$totalResult = $koneksi->query($totalQuery);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page+1 : $page);
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'NO'            => $no++ ,
        'ID'            => $row['ID'] ,
        'KODE_VENDOR'   => $row['KODE_VENDOR'] ,
        'JABATAN_NAMA'  => $row['JABATAN_NAMA'] ,
        'NAMA'          => $row['NAMA'] ,
        'NIP'           => $row['NIP'] ,
        'NIK'           => $row['NIK'] ,
        'NO_HP'         => $row['NO_HP'] ,
        'PASSWORD'      => $row['PASSWORD'] ,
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