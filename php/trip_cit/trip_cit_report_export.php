<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");

$p_klien = $_REQUEST['p_klien'] ?? '';
$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t');

$p_klien_type = '';
$p_klien_id = '';
if (!empty($p_klien)) {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
}

$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL3 = '$p_klien'");

$check_jasa_simpan = "SELECT JASA_SIMPAN, PREMI_CIS, HARGA_JASA_SIMPAN FROM db_cit.master_nasabah_header WHERE ID = $p_klien_id";
$result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
$jasa_data = mysqli_fetch_assoc($result_jasa);
$jasa_simpan_ya = ($jasa_data['JASA_SIMPAN'] ?? 'TIDAK') === 'YA';
$premi_cis_rate = $jasa_data['PREMI_CIS'] ?? 0;
$harga_jasa_simpan = $jasa_data['HARGA_JASA_SIMPAN'] ?? 0;

// Same query as main report
$q = "
WITH base_data AS (
    SELECT
        h.ID AS ID_HEADER,
        h.TANGGAL,
        h.NOMOR_OR,
        h.DARI_NAMA,
        h.DARI_LOKASI,
        h.TUJUAN_NAMA,
        h.TUJUAN_LOKASI,
        h.NASABAH_PREMI_CIT,
        h.NASABAH_FEE_OL,
        h.NASABAH_FEE_INVOICE,
        h.KETERANGAN,
        h.KURS_TANGGAL,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=100000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_100000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=75000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_75000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=50000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_50000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=20000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_20000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=10000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_10000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=5000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_5000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=2000 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_2000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=1000 AND d.TOTAL_LEMBAR>10 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS IDR_1000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=1000 AND d.TOTAL_LEMBAR<=10 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_1000,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=500 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_500,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=200 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_200,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' AND d.DENOM=100 THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS COIN_100,
        SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR,

        SUM(CASE WHEN d.VALUTA_KODE='USD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS USD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='USD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('USD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS USD_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='SGD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS SGD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='SGD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('SGD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS SGD_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='EUR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS EUR_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='EUR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('EUR', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS EUR_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='JPY' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS JPY_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='JPY' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('JPY', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS JPY_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='CHF' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS CHF_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='CHF' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('CHF', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS CHF_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='CNY' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS CNY_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='CNY' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('CNY', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS CNY_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='AUD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS AUD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='AUD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('AUD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS AUD_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='HKD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS HKD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='HKD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('HKD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS HKD_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='SAR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS SAR_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='SAR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('SAR', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS SAR_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='MYR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS MYR_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='MYR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('MYR', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS MYR_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='GBP' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS GBP_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='GBP' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('GBP', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS GBP_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='THB' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS THB_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='THB' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('THB', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS THB_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='CAD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS CAD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='CAD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('CAD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS CAD_EQ,
        SUM(CASE WHEN d.VALUTA_KODE='NZD' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS NZD_TOTAL,
        SUM(CASE WHEN d.VALUTA_KODE='NZD' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('NZD', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS NZD_EQ,

        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ,
        (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) AS GRAND_TOTAL,

        CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) AS OVER_LIMIT_PICKUP,

        CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN h.NASABAH_FEE_OL ELSE 0 END AS FEE_OL,

        CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0
            THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000))
            ELSE 0
        END AS TOTAL_FEE_OL,

        MAX(h.NASABAH_FEE_INVOICE) AS INVOICE,
        MAX(h.NASABAH_FEE_INVOICE) +
        CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0
            THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000))
            ELSE 0
        END AS INVOICE_PLUS_OL,

        ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * (h.NASABAH_PREMI_CIT / 100)), 0) AS PREMI_CIT,

        ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * ($premi_cis_rate / 100)), 0) AS PREMI_CIS,

        1 AS TRIP
    FROM
        db_cit.trip_cit_header h
    LEFT JOIN
        db_cit.trip_cit_detail d ON h.ID = d.ID_HEADER
    WHERE
        h.NASABAH_TYPE='$p_klien_type'
        AND h.NASABAH_ID='$p_klien_id'
        AND h.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
    GROUP BY
        h.ID, h.TANGGAL, h.NOMOR_OR, h.DARI_NAMA, h.DARI_LOKASI, h.TUJUAN_NAMA, h.TUJUAN_LOKASI,
        h.NASABAH_PREMI_CIT, h.NASABAH_FEE_OL, h.NASABAH_FEE_INVOICE, h.KETERANGAN, h.KURS_TANGGAL
)
SELECT * FROM base_data";

$sql = $koneksi->query($q);
$rows = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $rows[] = $row;
    }
}

// Get client name and location
$client_name = '';
$client_location = '';
$client_name_clean = '';
$client_location_clean = '';
if (!empty($p_klien)) {
    $q_selected = "SELECT NASABAH_NAMA, NASABAH_LOKASI FROM db_cit.trip_cit_header WHERE CONCAT(NASABAH_TYPE, '##', NASABAH_ID) = '$p_klien' LIMIT 1";
    $sql_selected = mysqli_query($koneksi, $q_selected);
    if ($row_selected = mysqli_fetch_array($sql_selected)) {
        $client_name = $row_selected['NASABAH_NAMA'];
        $client_location = $row_selected['NASABAH_LOKASI'];
        $client_name_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $client_name);
        $client_location_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $client_location);
    }
}

// Create filename with client name, location and period
$filename = 'Laporan_CIT_' . $client_name_clean . '_' . $client_location_clean . '_' . $p_tgl_awal . '_sd_' . $p_tgl_akhir . '.xls';

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Start Excel output
echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
echo '<body>';

echo '<table border="1">';
echo '<tr><td colspan="20" style="text-align:center; font-weight:bold; font-size:14px;">LAPORAN CASH IN TRANSIT PER DENOMINASI</td></tr>';
echo '<tr><td colspan="20" style="text-align:center; font-weight:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td></tr>';
echo '<tr><td colspan="20"></td></tr>';
echo '<tr><td>Klien:</td><td colspan="19">' . $client_name . '</td></tr>';
echo '<tr><td>Periode:</td><td colspan="19">' . tgl_indo($p_tgl_awal) . ' s.d ' . tgl_indo($p_tgl_akhir) . '</td></tr>';
echo '<tr><td colspan="20"></td></tr>';

// Header table
echo '<tr style="background-color:#edf4ed; font-weight:bold;">';
echo '<td>No.</td>';
echo '<td>Tanggal</td>';
echo '<td>Nomor OR</td>';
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
echo '<td>EQ.RPH</td>';
echo '<td>PREMI CIT</td>';
if ($jasa_simpan_ya) {
    echo '<td>PREMI CIS</td>';
    echo '<td>HARGA JASA SIMPAN</td>';
}
echo '<td>INVOICE</td>';
echo '<td>TRIP</td>';
echo '</tr>';

// Data rows
$no = 1;
$summary = [
    'IDR_100000' => 0, 'IDR_75000' => 0, 'IDR_50000' => 0, 'IDR_20000' => 0, 'IDR_10000' => 0,
    'IDR_5000' => 0, 'IDR_2000' => 0, 'IDR_1000' => 0, 'COIN_1000' => 0, 'COIN_500' => 0,
    'COIN_200' => 0, 'COIN_100' => 0, 'TOTAL_IDR' => 0, 'USD_TOTAL' => 0, 'SGD_TOTAL' => 0,
    'EUR_TOTAL' => 0, 'JPY_TOTAL' => 0, 'CHF_TOTAL' => 0, 'CNY_TOTAL' => 0, 'AUD_TOTAL' => 0,
    'HKD_TOTAL' => 0, 'SAR_TOTAL' => 0, 'MYR_TOTAL' => 0, 'GBP_TOTAL' => 0, 'THB_TOTAL' => 0,
    'CAD_TOTAL' => 0, 'NZD_TOTAL' => 0, 'TOTAL_FOREIGN_EQ' => 0, 'PREMI_CIT' => 0, 'PREMI_CIS' => 0,
    'INVOICE' => 0, 'TRIP' => 0
];

foreach ($rows as $row) {
    echo '<tr>';
    echo '<td>' . $no++ . '</td>';
    echo '<td>' . tgl_indo($row['TANGGAL']) . '</td>';
    echo '<td>' . $row['NOMOR_OR'] . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_100000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_75000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_50000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_20000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_10000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_5000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_2000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['IDR_1000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['COIN_1000'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['COIN_500'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['COIN_200'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['COIN_100'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right; font-weight:bold;">' . number_format($row['TOTAL_IDR'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['USD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['SGD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['EUR_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['JPY_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['CHF_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['CNY_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['AUD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['HKD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['SAR_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['MYR_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['GBP_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['THB_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['CAD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['NZD_TOTAL'], 2, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['TOTAL_FOREIGN_EQ'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($row['PREMI_CIT'], 0, ',', '.') . '</td>';
    if ($jasa_simpan_ya) {
        echo '<td style="text-align:right;">' . number_format($row['PREMI_CIS'], 0, ',', '.') . '</td>';
        echo '<td style="text-align:right;">' . number_format($harga_jasa_simpan, 0, ',', '.') . '</td>';
    }
    echo '<td style="text-align:right;">' . number_format($row['INVOICE'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:center;">' . $row['TRIP'] . '</td>';
    echo '</tr>';
    
    // Sum for totals
    foreach ($summary as $key => $value) {
        if (isset($row[$key])) {
            $summary[$key] += $row[$key];
        }
    }
}

// Grand total row
echo '<tr style="background-color:#d1d1d1; font-weight:bold;">';
echo '<td colspan="3">GRAND TOTAL</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_100000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_75000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_50000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_20000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_10000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_5000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_2000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['IDR_1000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['COIN_1000'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['COIN_500'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['COIN_200'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['COIN_100'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right; font-weight:bold;">' . number_format($summary['TOTAL_IDR'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['USD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['SGD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['EUR_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['JPY_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['CHF_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['CNY_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['AUD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['HKD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['SAR_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['MYR_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['GBP_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['THB_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['CAD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['NZD_TOTAL'], 2, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['TOTAL_FOREIGN_EQ'], 0, ',', '.') . '</td>';
echo '<td style="text-align:right;">' . number_format($summary['PREMI_CIT'], 0, ',', '.') . '</td>';
if ($jasa_simpan_ya) {
    echo '<td style="text-align:right;">' . number_format($summary['PREMI_CIS'], 0, ',', '.') . '</td>';
    echo '<td style="text-align:right;">' . number_format($harga_jasa_simpan * $summary['TRIP'], 0, ',', '.') . '</td>';
}
echo '<td style="text-align:right;">' . number_format($summary['INVOICE'], 0, ',', '.') . '</td>';
echo '<td style="text-align:center;">' . $summary['TRIP'] . '</td>';
echo '</tr>';

echo '</table>';
echo '</body></html>';
?>