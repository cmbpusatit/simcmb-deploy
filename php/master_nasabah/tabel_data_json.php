<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$f_jenis = isset($_REQUEST['f_jenis']) ? $_REQUEST['f_jenis'] : 'All';
$f_kode_vendor = isset($_REQUEST['f_kode_vendor']) ? $_REQUEST['f_kode_vendor'] : 'All';
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$sql = "SELECT 
a.ID, 
b.NAMA NAMA_JENIS, 
GROUP_CONCAT(v.KODE_VENDOR SEPARATOR ', ') KODE_VENDOR,
a.NAMA, 
a.LOKASI, 
a.SPK_NO, 
a.SPK_FILE, 
a.BERLAKU_MULAI, 
a.BERLAKU_SAMPAI, 
a.PREMI_CIT, 
a.PREMI_CIS, 
a.JASA_SIMPAN, 
a.HARGA_JASA_SIMPAN, 
FORMAT(a.HARGA_JASA_SIMPAN,2) HARGA_JASA_SIMPAN_RP, 
a.HARGA_FIX,
FORMAT(a.HARGA_FIX,2) HARGA_FIX_RP,
a.FEE_OL, 
FORMAT(a.FEE_OL,2) FEE_OL_RP, 
a.FEE_INVOICE,
FORMAT(a.FEE_INVOICE,2) FEE_INVOICE_RP,
a.KETERANGAN,
NVL(c.SUB,0) SUB
FROM 
db_cit.master_nasabah_header a
LEFT JOIN db_cit.master_jenis b ON a.ID_JENIS = b.ID 
LEFT JOIN db_cit.master_nasabah_vendor v ON a.ID = v.ID_NASABAH
LEFT JOIN (
    SELECT
    ID_HEADER,
    COUNT(1) SUB
    FROM
    db_cit.master_nasabah_detail
    GROUP BY
    ID_HEADER
) c ON a.ID = c.ID_HEADER
WHERE 
1=1 
";

if ($f_jenis != 'All') {
    $f_jenis = $koneksi->real_escape_string($f_jenis);

    $sql .= " AND ID_JENIS = '$f_jenis'";
}

if ($f_kode_vendor != 'All') {
    $f_kode_vendor = $koneksi->real_escape_string($f_kode_vendor);

    $sql .= " AND v.KODE_VENDOR = '$f_kode_vendor'";
}

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (b.NAMA LIKE '%$searchText%' OR v.KODE_VENDOR LIKE '%$searchText%' OR a.NAMA LIKE '%$searchText%' OR SPK_NO LIKE '%$searchText%' OR a.KETERANGAN LIKE '%$searchText%')";
}

$sql .= " GROUP BY a.ID";

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

$totalQuery = "SELECT COUNT(*) AS total FROM db_cit.master_nasabah_header";
$totalResult = $koneksi->query($totalQuery);
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page + 1 : $page);
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'NAMA_JENIS' => $row['NAMA_JENIS'],
        'KODE_VENDOR' => $row['KODE_VENDOR'],
        'NAMA' => $row['NAMA'],
        'LOKASI' => $row['LOKASI'],
        'SPK_NO' => $row['SPK_NO'],
        'SPK_FILE' => $row['SPK_FILE'],
        'BERLAKU_MULAI' => $row['BERLAKU_MULAI'],
        'BERLAKU_SAMPAI' => $row['BERLAKU_SAMPAI'],
        'PREMI_CIT' => $row['PREMI_CIT'],
        'PREMI_CIS' => $row['PREMI_CIS'],
        'JASA_SIMPAN' => $row['JASA_SIMPAN'],
        'HARGA_JASA_SIMPAN' => $row['HARGA_JASA_SIMPAN'],
        'HARGA_JASA_SIMPAN_RP' => $row['HARGA_JASA_SIMPAN_RP'],
        'HARGA_FIX' => $row['HARGA_FIX'],
        'HARGA_FIX_RP' => $row['HARGA_FIX_RP'],
        'FEE_OL' => $row['FEE_OL'],
        'FEE_OL_RP' => $row['FEE_OL_RP'],
        'FEE_INVOICE' => $row['FEE_INVOICE'],
        'FEE_INVOICE_RP' => $row['FEE_INVOICE_RP'],
        'KETERANGAN' => $row['KETERANGAN'],
        'SUB' => $row['SUB'],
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