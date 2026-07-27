<?php
header('Content-Type: application/json');

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

function hitungOL($r18)
{
    if ($r18 < 1) {
        return 0;
    } elseif ($r18 <= 15000000000) {
        return 0;
    } else {
        return ceil(($r18 - 15000000000) / 500000000);
    }
}

function get_tagihan($p_id, $p_periode)
{
    global $koneksi;

    // Debug: log the parameters
    error_log("get_tagihan called with p_id: $p_id, p_periode: $p_periode");

    $sql2 = "
    WITH nasabah_header AS (
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) AS ID,
        x.NAMA,
        x.LOKASI
    FROM db_cit.master_nasabah_header x
    WHERE
        x.ID = '$p_id'
    UNION ALL
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID,
        y.NAMA,
        y.LOKASI
    FROM db_cit.master_nasabah_header x
    JOIN db_cit.master_nasabah_detail y
        ON x.ID = y.ID_HEADER
    WHERE
        x.ID = '$p_id'
), trip_data AS (
    SELECT
        a.ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR,
        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ,
        COUNT(DISTINCT a.ID) AS TRIP_COUNT
    FROM db_cit.trip_cit_header a
    JOIN nasabah_header b
        ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
    JOIN db_cit.trip_cit_detail d
        ON a.ID = d.ID_HEADER
    WHERE DATE_FORMAT(a.TANGGAL, '%Y-%m') = '$p_periode'
    GROUP BY
        a.ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        a.NASABAH_TYPE,
        a.NASABAH_ID
), summary_data AS (
    SELECT
        b.ID_HEADER AS ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        SUM(a.TRIP_COUNT) AS TRIP,
        a.XID,
        SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN a.NASABAH_FEE_OL ELSE NULL END AS FEE_OL,
        SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) AS TOTAL_NOMINAL_SUM,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL ELSE 0 END AS TOTAL_FEE_OL,
        SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE AS INVOICE,
        CASE WHEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) > 0 THEN SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL ELSE 0 END + (SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE) AS TOTAL_FEE_OL_PLUS_INVOICE,
        ROUND((SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) * (a.NASABAH_PREMI_CIT / 100)), 0) AS PREMI_CIT
    FROM trip_data a
    JOIN nasabah_header b
        ON a.XID = b.ID
    GROUP BY
        b.ID_HEADER,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        a.XID
)
SELECT
    s.*
FROM summary_data s
WHERE s.ID = '$p_id'
";

    // Debug: log the SQL query
    error_log("SQL Query: " . $sql2);

    $result2 = $koneksi->query($sql2);
    if ($result2 && $result2->num_rows > 0) {
        $total = 0;
        while ($row = $result2->fetch_assoc()) {
            $total += $row['TOTAL_FEE_OL_PLUS_INVOICE'];
        }
        return $total;
    }
    
    return 0;
}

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
LEFT JOIN 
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

// echo $sql;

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
        'TOTAL_TAGIHAN' => number_format(get_tagihan($row['ID'], $row['PERIODE']), 2),
        'TOTAL_TAGIHAN_ORI' => get_tagihan($row['ID'], $row['PERIODE']),
        'ID_HDR' => $row['ID_HDR'],
    ];

}

// Calculate sum_tagihan from the current data rows
$sum_tagihan = 0;
foreach ($data as $item) {
    $sum_tagihan += $item['TOTAL_TAGIHAN_ORI'];
}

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