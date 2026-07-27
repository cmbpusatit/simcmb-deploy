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

    $sql2 = "SELECT 
    a.ID,
    a.KODE_VENDOR ,
    a.TANGGAL,
    a.NOMOR_OR,
    a.NASABAH_NAMA,
    a.TUJUAN_NAMA,
    a.PETUGAS_NAMA ,
    a.PENGAWAL_NAMA ,
    a.DRIVER_NAMA ,
    a.KENDARAAN_NAMA ,
    a.KENDARAAN_NOPOL ,
    a.NASABAH_PREMI_CIT,
    a.NASABAH_PREMI_CIS,
    a.NASABAH_FEE_OL ,
    a.NASABAH_FEE_INVOICE,
    a.KURS_TANGGAL,
    a.KETERANGAN 
    FROM 
    db_cit.tagihan_cit_bulan_dtl_v a
    WHERE 
    1=1 
    AND a.ID_HEADER = '$p_id'
    AND DATE_FORMAT(a.TANGGAL, '%Y-%m') = '$p_periode'";

    $result2 = $koneksi->query($sql2);

    $SUM_PICKUP_RUPIAH = 0;
    $SUM_PICKUP_VALAS = 0;
    $SUM_TOTAL_PICKUP = 0;
    $SUM_TOTAL_TAGIHAN = 0;
    while ($row = $result2->fetch_assoc()) {

        $ID = $row['ID'];
        $NASABAH_FEE_OL = $row['NASABAH_FEE_OL'];
        $NASABAH_FEE_INVOICE = $row['NASABAH_FEE_INVOICE'];
        $KURS_TANGGAL = $row['KURS_TANGGAL'];

        $PICKUP_RUPIAH = GetValue("db_cit.trip_cit_detail", "SUM(TOTAL_NOMINAL)", "ID_HEADER = '$ID' AND VALUTA_KODE = 'IDR'");

        $qValas = "SELECT
        a.VALUTA_KODE,
        a.DENOM,
        a.TOTAL_LEMBAR
        FROM
        db_cit.trip_cit_detail a
        WHERE
        ID_HEADER = '$ID' 
        AND VALUTA_KODE <> 'IDR'";
        $sqlValas = $koneksi->query($qValas);

        $tanggal_kurs_fix = getHariKerjaTerdekat($KURS_TANGGAL);

        $PICKUP_VALAS = 0;
        $KURS_TENGAH_V = 0;
        while($rowValas = $sqlValas->fetch_array()){

            $kurs = getKursLokal($rowValas['VALUTA_KODE'], $tanggal_kurs_fix);

            if (!$kurs || !isset($kurs['tengah'])) {
                $kurs_tengah = 0;
            }
            else
            {
                $kurs_tengah = $kurs['tengah'];
            }

            $KURS_TENGAH_V = floatval(str_replace(",", "", $kurs_tengah));

            $nominal = (($rowValas['DENOM']*$rowValas['TOTAL_LEMBAR'])*$KURS_TENGAH_V);

            $PICKUP_VALAS = $PICKUP_VALAS+$nominal;
        }

        $TOTAL_PICKUP = ($PICKUP_RUPIAH+$PICKUP_VALAS);
        $OL = hitungOL($TOTAL_PICKUP);
        $TOTAL_OL = ($OL*$NASABAH_FEE_OL);
        $TOTAL_INVOICE = ($TOTAL_OL+($NASABAH_FEE_INVOICE*1));

        //summary
        $SUM_PICKUP_RUPIAH = $SUM_PICKUP_RUPIAH+$PICKUP_RUPIAH;
        $SUM_PICKUP_VALAS = $SUM_PICKUP_VALAS+$PICKUP_VALAS;
        $SUM_TOTAL_PICKUP = $SUM_TOTAL_PICKUP+$TOTAL_PICKUP;
        $SUM_TOTAL_TAGIHAN = $SUM_TOTAL_TAGIHAN+$TOTAL_INVOICE;

    }

    return $SUM_TOTAL_TAGIHAN;
}

$searchText = isset($_GET['searchText']) ? $_GET['searchText'] : '';
$p_bulan = isset($_REQUEST['p_bulan']) ? $_REQUEST['p_bulan'] : date('m');
$p_tahun = isset($_REQUEST['p_tahun']) ? $_REQUEST['p_tahun'] : date('Y');

$sidx = isset($_GET['sidx']) ? $_GET['sidx'] : 'PERIODE'; // Kolom default adalah kolom ke-4
$sord = isset($_GET['sord']) ? $_GET['sord'] : 'DESC';  // Urutan default adalah DESC

$periode = date('Y-m', strtotime('-1 month', strtotime($p_tahun.'-'.$p_bulan.'-01')));

$sql = "SELECT 
    a.ID_HEADER AS ID, 
    a.ID AS ID_CLIENT,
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
        'TOTAL_TAGIHAN' => $row['TOTAL_TAGIHAN'] == 0 ? number_format(get_tagihan($row['ID'], $row['PERIODE']), 2) : $row['TOTAL_TAGIHAN'],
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