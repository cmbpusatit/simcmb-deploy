<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");

$p_klien = $_REQUEST['p_klien'] ?? '';
$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t');

if ($p_klien != '') {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
}

$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");

// Get client name and location
$client_name = $data_nasabah['NAMA'] ?? '';
$client_location = $data_nasabah['LOKASI'] ?? '';
$client_name_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $client_name);
$client_location_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $client_location);

// Create filename with client name, location and period
$filename = 'Rekap_CIT_' . $client_name_clean . '_' . $client_location_clean . '_' . $p_tgl_awal . '_sd_' . $p_tgl_akhir . '.xls';

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Query data
$q = "WITH nasabah_header AS (
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) AS ID,
        x.NAMA,
        x.LOKASI,
        x.PREMI_CIS,
        x.JASA_SIMPAN,
        x.HARGA_JASA_SIMPAN
    FROM db_cit.master_nasabah_header x
    WHERE x.ID = $p_klien_id

    UNION ALL

    SELECT
        x.ID AS ID_HEADER,
        CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID,
        y.NAMA,
        y.LOKASI,
        x.PREMI_CIS,
        x.JASA_SIMPAN,
        x.HARGA_JASA_SIMPAN
    FROM db_cit.master_nasabah_header x
    JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER
    WHERE x.ID = $p_klien_id
),
trip_data_extended AS (
    SELECT
        a.ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        b.PREMI_CIS,
        b.JASA_SIMPAN,
        b.HARGA_JASA_SIMPAN,
        CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
        COUNT(DISTINCT a.ID) AS TRIP_COUNT,
        SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR,
        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(
            d.VALUTA_KODE,
            CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END,
            'tengah'
        ) ELSE 0 END) AS TOTAL_FOREIGN_EQ,
        (SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(
            d.VALUTA_KODE,
            CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END,
            'tengah'
        ) ELSE 0 END)) AS GRAND_TOTAL
    FROM db_cit.trip_cit_header a
    JOIN nasabah_header b ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
    JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER
    WHERE a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
    GROUP BY
        a.ID, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_OL, a.NASABAH_FEE_INVOICE, a.KURS_TANGGAL,
        b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN,
        a.NASABAH_TYPE, a.NASABAH_ID
),
summary_data AS (
    SELECT
        b.ID_HEADER AS ID,
        a.NASABAH_NAMA,
        a.NASABAH_LOKASI,
        a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL,
        a.NASABAH_FEE_INVOICE,
        a.KURS_TANGGAL,
        a.PREMI_CIS,
        a.JASA_SIMPAN,
        a.HARGA_JASA_SIMPAN,
        SUM(a.TRIP_COUNT) AS TRIP,
        a.XID,
        SUM(a.TOTAL_IDR) AS TOTAL_IDR_SUM,
        SUM(a.TOTAL_FOREIGN_EQ) AS TOTAL_FOREIGN_EQ_SUM,
        SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP,
        CASE WHEN SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) > 0 THEN a.NASABAH_FEE_OL ELSE NULL END AS FEE_OL,
        SUM(a.GRAND_TOTAL) AS GRAND_TOTAL_SUM,
        (SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL) AS TOTAL_FEE_OL,
        SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE AS INVOICE,
        (SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) * a.NASABAH_FEE_OL) + (SUM(a.TRIP_COUNT) * a.NASABAH_FEE_INVOICE) AS TOTAL_FEE_OL_PLUS_INVOICE
    FROM trip_data_extended a
    JOIN nasabah_header b ON a.XID = b.ID
    GROUP BY
        b.ID_HEADER, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_OL, a.NASABAH_FEE_INVOICE, a.KURS_TANGGAL,
        a.PREMI_CIS, a.JASA_SIMPAN, a.HARGA_JASA_SIMPAN, a.XID
)
SELECT
    s.*,
    CASE WHEN s.JASA_SIMPAN = 'YA' THEN s.HARGA_JASA_SIMPAN ELSE 0 END AS BIAYA_JASA_SIMPAN,
    SUM(s.INVOICE) OVER() AS TOTAL_INVOICE,
    SUM(s.TOTAL_FEE_OL_PLUS_INVOICE) OVER() AS GRAND_TOTAL_FEE_OL_PLUS_INVOICE
FROM summary_data s
ORDER BY s.NASABAH_NAMA, s.NASABAH_LOKASI";

$sql = $koneksi->query($q);
$rows = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $rows[] = $row;
    }
}

// Check if customer has JASA_SIMPAN = 'YA'
$check_jasa_simpan = "SELECT COUNT(*) as count FROM db_cit.master_nasabah_header WHERE ID = $p_klien_id AND JASA_SIMPAN = 'YA'";
$result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
$jasa_simpan_ya = mysqli_fetch_assoc($result_jasa)['count'] > 0;

// Start Excel output
echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
echo '<body>';

echo '<table border="1">';
echo '<tr><td colspan="20" style="text-align:center; font-weight:bold; font-size:14px;">REKAPITULASI CASH IN TRANSIT</td></tr>';
echo '<tr><td colspan="20" style="text-align:center; font-weight:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td></tr>';
echo '<tr><td colspan="20"></td></tr>';
echo '<tr><td>Klien:</td><td colspan="19">' . $client_name . '</td></tr>';
echo '<tr><td>Lokasi:</td><td colspan="19">' . ($data_nasabah['LOKASI'] ?? '') . '</td></tr>';
echo '<tr><td>Periode:</td><td colspan="19">' . tgl_indo($p_tgl_awal) . ' s.d ' . tgl_indo($p_tgl_akhir) . '</td></tr>';
echo '<tr><td colspan="20"></td></tr>';

// Header table
echo '<tr style="background-color:#edf4ed; font-weight:bold;">';
echo '<td>No.</td>';
echo '<td>Nama Cabang</td>';
echo '<td>100.000</td>';
echo '<td>75.000</td>';
echo '<td>50.000</td>';
echo '<td>20.000</td>';
echo '<td>10.000</td>';
echo '<td>5.000</td>';
echo '<td>2.000</td>';
echo '<td>1.000</td>';
echo '<td>COIN 1.000</td>';
echo '<td>COIN 500</td>';
echo '<td>COIN 200</td>';
echo '<td>COIN 100</td>';
echo '<td>Jumlah IDR</td>';
echo '<td>USD</td>';
echo '<td>SGD</td>';
echo '<td>EUR</td>';
echo '<td>JPY</td>';
echo '<td>CHF</td>';
echo '<td>CNY</td>';
echo '<td>AUD</td>';
echo '<td>HKD</td>';
echo '<td>SAR</td>';
echo '<td>MYR</td>';
echo '<td>GBP</td>';
echo '<td>THB</td>';
echo '<td>CAD</td>';
echo '<td>NZD</td>';
if (!$jasa_simpan_ya) {
    echo '<td>EQ. RPH</td>';
}
echo '<td>PREMI CIT</td>';
if ($jasa_simpan_ya) {
    echo '<td>PREMI CIS</td>';
    echo '<td>HARGA JASA SIMPAN</td>';
}
echo '<td>TOTAL INVOICE</td>';
if (!$jasa_simpan_ya) {
    echo '<td>TOTAL INVOICE + FOL</td>';
}
echo '<td>HARGA JASA PICKUP</td>';
echo '<td>TRIP</td>';
echo '</tr>';

// Data rows
$no = 1;
$summary = [
    'denom' => [
        '100000' => 0, '75000' => 0, '50000' => 0, '20000' => 0, '10000' => 0,
        '5000' => 0, '2000' => 0, '1000' => 0, 'coin_1000' => 0, 'coin_500' => 0,
        'coin_200' => 0, 'coin_100' => 0
    ],
    'foreign' => [
        'USD' => 0, 'SGD' => 0, 'EUR' => 0, 'JPY' => 0, 'CHF' => 0, 'CNY' => 0,
        'AUD' => 0, 'HKD' => 0, 'SAR' => 0, 'MYR' => 0, 'GBP' => 0, 'THB' => 0,
        'CAD' => 0, 'NZD' => 0
    ],
    'total_idr' => 0, 'total_foreign_eq' => 0, 'premi_cit' => 0, 'premi_cis' => 0,
    'harga_jasa_simpan' => 0, 'total_invoice' => 0, 'trip' => 0
];

foreach ($rows as $row) {
    $XID = $row['XID'];
    $KURS_TANGGAL = $row['KURS_TANGGAL'];
    
    // Get IDR denominations for this row
    $row_totals = [
        'denom' => [
            '100000' => 0, '75000' => 0, '50000' => 0, '20000' => 0, '10000' => 0,
            '5000' => 0, '2000' => 0, '1000' => 0, 'coin_1000' => 0, 'coin_500' => 0,
            'coin_200' => 0, 'coin_100' => 0
        ],
        'foreign' => [
            'USD' => 0, 'SGD' => 0, 'EUR' => 0, 'JPY' => 0, 'CHF' => 0, 'CNY' => 0,
            'AUD' => 0, 'HKD' => 0, 'SAR' => 0, 'MYR' => 0, 'GBP' => 0, 'THB' => 0,
            'CAD' => 0, 'NZD' => 0
        ],
        'total_idr' => 0, 'total_foreign_eq' => 0
    ];
    
    $q2 = "SELECT DENOM, TOTAL_LEMBAR, TOTAL_NOMINAL 
           FROM db_cit.trip_cit_detail
           WHERE ID_HEADER IN (
               SELECT ID FROM db_cit.trip_cit_header 
               WHERE CONCAT(NASABAH_TYPE, '_', NASABAH_ID) = '$XID'
               AND TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
           )
           AND VALUTA_KODE = 'IDR'
           ORDER BY DENOM DESC";
    
    $sql2 = $koneksi->query($q2);
    while ($row2 = mysqli_fetch_array($sql2)) {
        $denom = $row2['DENOM'];
        $lembar = $row2['TOTAL_LEMBAR'];
        $nominal = $row2['TOTAL_NOMINAL'];
        
        switch ($denom) {
            case 100000: $key = '100000'; break;
            case 75000: $key = '75000'; break;
            case 50000: $key = '50000'; break;
            case 20000: $key = '20000'; break;
            case 10000: $key = '10000'; break;
            case 5000: $key = '5000'; break;
            case 2000: $key = '2000'; break;
            case 1000: $key = ($lembar <= 10) ? 'coin_1000' : '1000'; break;
            case 500: $key = 'coin_500'; break;
            case 200: $key = 'coin_200'; break;
            case 100: $key = 'coin_100'; break;
            default: $key = null;
        }
        
        if ($key) {
            $row_totals['denom'][$key] += $nominal;
            $row_totals['total_idr'] += $nominal;
            $summary['denom'][$key] += $nominal;
            $summary['total_idr'] += $nominal;
        }
    }
    
    // Get foreign currencies
    $q3 = "SELECT VALUTA_KODE, SUM(DENOM*TOTAL_LEMBAR) as TOTAL, 
           SUM(DENOM*TOTAL_LEMBAR*db_cit.getKursLokal(VALUTA_KODE, 
           CASE WHEN '$KURS_TANGGAL' > SYSDATE() 
           THEN db_cit.getHariKerjaTerdekat('$p_tgl_awal') 
           ELSE db_cit.getHariKerjaTerdekat('$KURS_TANGGAL') END, 'tengah')) as TOTAL_EQ
           FROM db_cit.trip_cit_detail
           WHERE ID_HEADER IN (
               SELECT ID FROM db_cit.trip_cit_header 
               WHERE CONCAT(NASABAH_TYPE, '_', NASABAH_ID) = '$XID'
               AND TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
           )
           AND VALUTA_KODE != 'IDR'
           GROUP BY VALUTA_KODE";
    
    $sql3 = $koneksi->query($q3);
    while ($row3 = mysqli_fetch_array($sql3)) {
        $currency = $row3['VALUTA_KODE'];
        $total = $row3['TOTAL'];
        $total_eq = $row3['TOTAL_EQ'];
        
        if (isset($row_totals['foreign'][$currency])) {
            $row_totals['foreign'][$currency] = $total;
            $row_totals['total_foreign_eq'] += $total_eq;
            $summary['foreign'][$currency] += $total;
            $summary['total_foreign_eq'] += $total_eq;
        }
    }
    
    $total_value = $row_totals['total_idr'] + $row_totals['total_foreign_eq'];
    $premi_cit = ROUND($total_value * ($row['NASABAH_PREMI_CIT'] / 100));
    $trip = $row['TRIP'];
    $total_invoice = $row['NASABAH_FEE_INVOICE'] * $trip;
    
    $summary['premi_cit'] += $premi_cit;
    $summary['total_invoice'] += $total_invoice;
    $summary['trip'] += $trip;
    
    if ($jasa_simpan_ya) {
        $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
        $harga_jasa_simpan = $row['HARGA_JASA_SIMPAN'];
        $summary['premi_cis'] += $premi_cis;
        $summary['harga_jasa_simpan'] += $harga_jasa_simpan;
        $harga_jasa_pickup = $premi_cit + $premi_cis + $harga_jasa_simpan + $total_invoice;
    } else {
        $harga_jasa_pickup = $premi_cit + $total_invoice;
    }
    
    echo '<tr>';
    echo '<td>' . $no++ . '</td>';
    echo '<td>' . $row['NASABAH_NAMA'] . ' ' . $row['NASABAH_LOKASI'] . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['100000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['75000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['50000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['20000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['10000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['5000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['2000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['1000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['coin_1000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['coin_500'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['coin_200'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['denom']['coin_100'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right; font-weight:bold;">' . number_format($row_totals['total_idr'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['USD'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['SGD'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['EUR'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['JPY'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['CHF'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['CNY'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['AUD'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['HKD'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['SAR'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['MYR'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['GBP'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['THB'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['CAD'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row_totals['foreign']['NZD'], 2, ',', '.') . '</td>';
    if (!$jasa_simpan_ya) {
        echo '<td style="text-align:right;">' . number_format($row_totals['total_foreign_eq'], 0, ',', '.') . '</td>';
    }
    echo '<td style="text-align:right;">' . number_format($premi_cit, 0, ',', '.') . '</td>';
    if ($jasa_simpan_ya) {
        echo '<td style="text-align:right;">' . number_format($premi_cis, 0, ',', '.') . '</td>';
        echo '<td style="text-align:right;">' . number_format($harga_jasa_simpan, 0, ',', '.') . '</td>';
    }
    echo '<td style="text-align:right;">' . number_format($total_invoice, 0, ',', '.') . '</td>';
    if (!$jasa_simpan_ya) {
        echo '<td style="text-align:right;">' . number_format($total_invoice, 0, ',', '.') . '</td>';
    }
    echo '<td style="text-align:right;">' . number_format($harga_jasa_pickup, 0, ',', '.') . '</td>';
    echo '<td style="text-align:center;">' . $trip . '</td>';
    echo '</tr>';
}

// Grand total row
echo '<tr style="background-color:#d1d1d1; font-weight:bold;">';
echo '<td colspan="2">GRAND TOTAL</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['100000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['75000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['50000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['20000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['10000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['5000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['2000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['1000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['coin_1000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['coin_500'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['coin_200'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['denom']['coin_100'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right; font-weight:bold;">' . number_format($summary['total_idr'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['USD'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['SGD'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['EUR'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['JPY'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['CHF'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['CNY'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['AUD'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['HKD'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['SAR'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['MYR'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['GBP'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['THB'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['CAD'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['foreign']['NZD'], 2, ',', '.') . '</td>';
if (!$jasa_simpan_ya) {
    echo '<td style="text-align:right;">' . number_format($summary['total_foreign_eq'], 0, ',', '.') . '</td>';
}
echo '<td style="text-align:right;">' . number_format($summary['premi_cit'], 0, ',', '.') . '</td>';
if ($jasa_simpan_ya) {
    echo '<td style="text-align:right;">' . number_format($summary['premi_cis'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($summary['harga_jasa_simpan'], 0, ',', '.') . '</td>';
}
echo '<td style="text-align:right;">' . number_format($summary['total_invoice'], 0, ',', '.') . '</td>';
if (!$jasa_simpan_ya) {
    echo '<td style="text-align:right;">' . number_format($summary['total_invoice'], 0, ',', '.') . '</td>';
}
echo '<td style="text-align:right;">' . number_format($summary['premi_cit'] + $summary['total_invoice'] + ($jasa_simpan_ya ? $summary['premi_cis'] + $summary['harga_jasa_simpan'] : 0), 0, ',', '.') . '</td>';
echo '<td style="text-align:center;">' . $summary['trip'] . '</td>';
echo '</tr>';

echo '</table>';
echo '</body></html>';
?>