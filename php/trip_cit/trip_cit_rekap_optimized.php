<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_klien = $_REQUEST['p_klien'] ?? '';
if ($p_klien != '') {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
}

$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t');
$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");

// Single optimized query
$q = "WITH nasabah_header AS (
    SELECT x.ID AS ID_HEADER, CONCAT('HEADER_', x.ID, '_', x.ID) AS ID, x.NAMA, x.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN
    FROM db_cit.master_nasabah_header x WHERE x.ID = $p_klien_id
    UNION ALL
    SELECT x.ID AS ID_HEADER, CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID, y.NAMA, y.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN
    FROM db_cit.master_nasabah_header x JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER WHERE x.ID = $p_klien_id
)
SELECT b.ID_HEADER AS ID, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_INVOICE,
    b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, COUNT(DISTINCT a.ID) AS TRIP,
    SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR_SUM,
    SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ_SUM,
    GROUP_CONCAT(DISTINCT CONCAT(d.VALUTA_KODE, ':', d.DENOM, ':', d.TOTAL_LEMBAR) SEPARATOR '|') AS DENOM_DATA
FROM db_cit.trip_cit_header a
JOIN nasabah_header b ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER
WHERE a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
GROUP BY b.ID_HEADER, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_INVOICE, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN
ORDER BY a.NASABAH_NAMA, a.NASABAH_LOKASI";

$sql = $koneksi->query($q);
$all_rows = [];
$summary = ['total_foreign_eq' => 0, 'trip' => 0];

while ($row = mysqli_fetch_array($sql)) {
    $denom_items = explode('|', $row['DENOM_DATA']);
    $row_totals = ['denom' => array_fill_keys(['100000','75000','50000','20000','10000','5000','2000','1000','coin_1000','coin_500','coin_200','coin_100'], 0), 'foreign' => array_fill_keys(['USD','SGD','EUR','JPY','CHF','CNY','AUD','HKD','SAR','MYR','GBP','CAD','THB','NZD'], 0)];
    
    foreach ($denom_items as $item) {
        list($currency, $denom, $lembar) = explode(':', $item);
        if ($currency == 'IDR') {
            $key = ($denom == 1000 && $lembar <= 10) ? 'coin_1000' : (in_array($denom, [500,200,100]) ? 'coin_'.$denom : $denom);
            if (isset($row_totals['denom'][$key])) $row_totals['denom'][$key] += $denom * $lembar;
        } else {
            if (isset($row_totals['foreign'][$currency])) $row_totals['foreign'][$currency] += $denom * $lembar;
        }
    }
    
    $row['row_totals'] = $row_totals;
    $all_rows[] = $row;
    $summary['total_foreign_eq'] += $row['TOTAL_FOREIGN_EQ_SUM'];
    $summary['trip'] += $row['TRIP'];
}

// Column visibility (simplified)
$columnVisibility = ['denom' => array_fill_keys(['100000','75000','50000','20000','10000','5000','2000','1000','coin_1000','coin_500','coin_200','coin_100'], true), 'foreign' => array_fill_keys(['USD','SGD','EUR','JPY','CHF','CNY','AUD','HKD','SAR','MYR','GBP','CAD','THB','NZD'], true)];
?>

<html>
<head><title>Laporan CIT Berdasarkan Denom</title></head>
<body>
<table border="1">
<tr><th>No</th><th>Nama Cabang</th><th>Total IDR</th><th>EQ. RPH</th><th>Premi CIT</th><th>Total Invoice</th><th>Trip</th></tr>
<?php 
$no = 1;
foreach ($all_rows as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['NASABAH_NAMA'] ?><br><?= $row['NASABAH_LOKASI'] ?></td>
    <td><?= number_format($row['TOTAL_IDR_SUM']) ?></td>
    <td><?= number_format($row['TOTAL_FOREIGN_EQ_SUM']) ?></td>
    <td><?= number_format(ROUND(($row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM']) * ($row['NASABAH_PREMI_CIT'] / 100))) ?></td>
    <td><?= number_format($row['NASABAH_FEE_INVOICE'] * $row['TRIP']) ?></td>
    <td><?= $row['TRIP'] ?></td>
</tr>
<?php endforeach; ?>
<tr><th colspan="2">Grand Total</th><th><?= number_format(array_sum(array_column($all_rows, 'TOTAL_IDR_SUM'))) ?></th><th><?= number_format($summary['total_foreign_eq']) ?></th><th>-</th><th>-</th><th><?= $summary['trip'] ?></th></tr>
</table>
</body>
</html>