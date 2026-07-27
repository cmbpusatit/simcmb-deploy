<?php

header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$f_tgl_awal = isset($_REQUEST['f_tgl_awal']) ? $_REQUEST['f_tgl_awal'] : date('Y-m-d');
$f_tgl_akhir = isset($_REQUEST['f_tgl_akhir']) ? $_REQUEST['f_tgl_akhir'] : date('Y-m-d');
$f_jenis = isset($_REQUEST['f_jenis']) ? $_REQUEST['f_jenis'] : 'All';
$f_kode_vendor = isset($_REQUEST['f_kode_vendor']) ? $_REQUEST['f_kode_vendor'] : 'All';
$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'ID'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$sql = "SELECT 
a.ID, 
a.TANGGAL, 
a.NOMOR_OR, 
a.JENIS_ID, 
a.JENIS_NAMA, 
a.KODE_VENDOR, 
a.NASABAH_TYPE, 
a.NASABAH_ID, 
a.NASABAH_SPK_NO, 
a.NASABAH_SPK_FILE, 
a.NASABAH_NAMA, 
a.NASABAH_LOKASI, 
a.NASABAH_PREMI_CIT, 
a.NASABAH_PREMI_CIS, 
a.NASABAH_FEE_OL, 
a.NASABAH_FEE_INVOICE, 
a.DARI_TYPE, 
a.DARI_ID, 
a.DARI_NAMA, 
a.DARI_LOKASI, 
a.TUJUAN_TYPE, 
a.TUJUAN_ID, 
a.TUJUAN_NAMA, 
a.TUJUAN_LOKASI, 
a.KENDARAAN_NAMA, 
a.KENDARAAN_NOPOL, 
a.PETUGAS_ID, 
a.PETUGAS_NIP, 
a.PETUGAS_NAMA, 
a.PENGAWAL_ID, 
a.PENGAWAL_NIP, 
a.PENGAWAL_NAMA, 
a.DRIVER_ID, 
a.DRIVER_NIP, 
a.DRIVER_NAMA, 
a.KETERANGAN, 
a.CREATED_BY, 
a.CREATED_AT, 
a.UPDATED_BY, 
a.UPDATED_AT,
TOTAL_LEMBAR,
TOTAL_NOMINAL,
TOTAL_IDR,
TOTAL_VALAS
FROM 
db_cit.trip_cit_header a
LEFT JOIN (
    SELECT
    ID_HEADER,
    SUM(TOTAL_LEMBAR) TOTAL_LEMBAR,
    SUM(TOTAL_NOMINAL) TOTAL_NOMINAL,
    SUM(CASE WHEN VALUTA_KODE = 'IDR' THEN TOTAL_NOMINAL ELSE 0 END) TOTAL_IDR,
    SUM(CASE WHEN VALUTA_KODE != 'IDR' THEN TOTAL_NOMINAL ELSE 0 END) TOTAL_VALAS
    FROM
    db_cit.trip_cit_detail
    GROUP BY
    ID_HEADER
) b ON a.ID = b.ID_HEADER
WHERE 
1=1 
AND (a.TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir')
";

if ($f_jenis != 'All') {
    $f_jenis = $koneksi->real_escape_string($f_jenis);

    $sql .= " AND a.JENIS_ID = '$f_jenis'";
}

if ($f_kode_vendor != 'All') {
    $f_kode_vendor = $koneksi->real_escape_string($f_kode_vendor);

    $sql .= " AND a.KODE_VENDOR = '$f_kode_vendor'";
}

if (!empty($searchText)) {
    $searchText = $koneksi->real_escape_string($searchText); // Sanitasi input pencarian
    $sql .= " AND (a.NOMOR_OR LIKE '%$searchText%' OR a.DARI_NAMA LIKE '%$searchText%' OR a.TUJUAN_NAMA LIKE '%$searchText%' OR a.PETUGAS_NAMA LIKE '%$searchText%' OR a.PENGAWAL_NAMA LIKE '%$searchText%' OR a.DRIVER_NAMA LIKE '%$searchText%' OR a.KENDARAAN_NAMA LIKE '%$searchText%' OR a.KENDARAAN_NOPOL LIKE '%$searchText%')";
}

// echo $sql;

$totalResult = $koneksi->query($sql);

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$rows = isset($_GET['rows']) ? $_GET['rows'] : 10;
$start = ($page - 1) * $rows;

$sql .= " ORDER BY $sidx $sord";
$sql .= " LIMIT $start, $rows";

$result = $koneksi->query($sql);

// $totalQuery = "SELECT COUNT(*) AS total FROM db_cit.trip_cit_header WHERE (TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir')";
// $totalResult = $koneksi->query($totalQuery);
// $totalRows = $totalResult->fetch_assoc()['total'];

$totalRows = mysqli_num_rows($totalResult);
$totalPages = ceil($totalRows / $rows);

$data = [];
$no = ($page > 1 ? $page + 1 : $page);
$sum_lembar1 = 0;
$sum_nominal1 = 0;
$sum_trip = 0;
while ($row = $result->fetch_assoc()) {

    $sum_lembar1 = $sum_lembar1+GetValue("db_cit.trip_cit_detail", "ifnull(sum(TOTAL_LEMBAR), 0)", "ID_HEADER = '".$row['ID']."'");
    $sum_nominal1 = $sum_nominal1+GetValue("db_cit.trip_cit_detail", "ifnull(sum(TOTAL_NOMINAL), 0)", "ID_HEADER = '".$row['ID']."'");

    $dtl = '<a href="javascript:input_detail('.$row['ID'].')"><table style="width:100%" border="0">';

        $q = "SELECT
        VALUTA_KODE,
        DENOM_NAMA,
        SUM(TOTAL_LEMBAR) TOTAL_LEMBAR,
        SUM(TOTAL_NOMINAL) TOTAL_NOMINAL
        FROM
        db_cit.trip_cit_detail
        WHERE
        ID_HEADER = '".$row['ID']."'
        GROUP BY
        VALUTA_KODE,
        DENOM_NAMA";
        $sql = $koneksi->query($q);

        $num = 1;
        $sum_lembar = 0;
        $sum_nominal = 0;
        while($row_dtl = mysqli_fetch_array($sql)){

            $valuta_kode = $row_dtl['VALUTA_KODE'];
            $denom_nama = $row_dtl['DENOM_NAMA'];

            $dtl .= '<tr>';
                $dtl .= '<td>'.$num++.'.</td>';
                $dtl .= '<td>'.(is_numeric($denom_nama) ? $valuta_kode.' '.number_format($denom_nama) : $valuta_kode.' '.$denom_nama).'</td>';
                $dtl .= '<td align=right><b>'.number_format($row_dtl['TOTAL_LEMBAR']).'<b></td>';
                $dtl .= '<td align=right>= <b>Rp. '.number_format($row_dtl['TOTAL_NOMINAL'], 2).'</b></td>';
            $dtl .= '</tr>';

            $sum_lembar = $sum_lembar+$row_dtl['TOTAL_LEMBAR'];
            $sum_nominal = $sum_nominal+$row_dtl['TOTAL_NOMINAL'];
            
        }

        $dtl .= '<tr bgcolor=yellow>';
            $dtl .= '<td align="center" colspan=2><b>Total</b></td>';
            $dtl .= '<td align=right>'.number_format($sum_lembar).'</td>';
            $dtl .= '<td align=right>Rp. '.number_format($sum_nominal,2).'</td>';
        $dtl .= '</tr>';

    $dtl .= '</table></a>';

    $data[] = [
        'NO' => $no++,
        'ID' => $row['ID'],
        'TANGGAL' => $row['TANGGAL'],
        'NOMOR_OR' => $row['NOMOR_OR'],
        'JENIS_NAMA' => $row['JENIS_NAMA'],
        'KODE_VENDOR' => $row['KODE_VENDOR'],
        'NASABAH_NAMA' => $row['NASABAH_NAMA'],
        'NASABAH_LOKASI' => $row['NASABAH_LOKASI'],
        'DARI_NAMA' => $row['DARI_NAMA'],
        'DARI_LOKASI' => $row['DARI_LOKASI'],
        'TUJUAN_NAMA' => $row['TUJUAN_NAMA'],
        'TUJUAN_LOKASI' => $row['TUJUAN_LOKASI'],
        'PETUGAS_NIP' => $row['PETUGAS_NIP'],
        'PETUGAS_NAMA' => $row['PETUGAS_NAMA'],
        'PENGAWAL_NIP' => $row['PENGAWAL_NIP'],
        'PENGAWAL_NAMA' => $row['PENGAWAL_NAMA'],
        'DRIVER_NIP' => $row['DRIVER_NIP'],
        'DRIVER_NAMA' => $row['DRIVER_NAMA'],
        'KENDARAAN_NAMA' => $row['KENDARAAN_NAMA'],
        'KENDARAAN_NOPOL' => $row['KENDARAAN_NOPOL'],
        'TOTAL_LEMBAR' => $row['TOTAL_LEMBAR'],
        'TOTAL_NOMINAL' => $row['TOTAL_NOMINAL'],
        'TOTAL_IDR' => $row['TOTAL_IDR'],
        'TOTAL_VALAS' => $row['TOTAL_VALAS'],
        'DETAIL' => $dtl,
    ];
}

$sum_trip = $sum_trip+GetValue("db_cit.trip_cit_header", "ifnull(sum(ID), 0)", "(TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir') AND (JENIS_ID = '$f_jenis' OR '$f_jenis' = 'All') AND (KODE_VENDOR = '$f_kode_vendor' OR '$f_kode_vendor' = 'All')");

// Calculate grand totals for IDR and VALAS
$sum_idr = GetValue("db_cit.trip_cit_detail d JOIN db_cit.trip_cit_header h ON d.ID_HEADER = h.ID", "ifnull(sum(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.TOTAL_NOMINAL ELSE 0 END), 0)", "(h.TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir') AND (h.JENIS_ID = '$f_jenis' OR '$f_jenis' = 'All') AND (h.KODE_VENDOR = '$f_kode_vendor' OR '$f_kode_vendor' = 'All')");
$sum_valas = GetValue("db_cit.trip_cit_detail d JOIN db_cit.trip_cit_header h ON d.ID_HEADER = h.ID", "ifnull(sum(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.TOTAL_NOMINAL ELSE 0 END), 0)", "(h.TANGGAL BETWEEN '$f_tgl_awal' AND '$f_tgl_akhir') AND (h.JENIS_ID = '$f_jenis' OR '$f_jenis' = 'All') AND (h.KODE_VENDOR = '$f_kode_vendor' OR '$f_kode_vendor' = 'All')");

$koneksi->close();

$response = [
    'page' => $page,
    'total' => $totalPages,
    'records' => $totalRows,
    'rows' => $data,
    'userData' => [
        "GRAND_TOTAL" => $sum_lembar1,
        "GRAND_TOTAL_NOMINAL" => $sum_nominal1,
        "GRAND_TOTAL_IDR" => $sum_idr,
        "GRAND_TOTAL_VALAS" => $sum_valas,
        "GRAND_TOTAL_TRIP" => $totalRows,
    ]

];

echo json_encode($response);