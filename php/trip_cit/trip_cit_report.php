<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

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
$premiCitPercent = $data_nasabah['PREMI_CIT'] ?? 0.005;

// Check if customer has JASA_SIMPAN = 'YA'
$check_jasa_simpan = "SELECT JASA_SIMPAN, PREMI_CIS, HARGA_JASA_SIMPAN FROM db_cit.master_nasabah_header WHERE ID = $p_klien_id";
$result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
$jasa_data = mysqli_fetch_assoc($result_jasa);
$jasa_simpan_ya = ($jasa_data['JASA_SIMPAN'] ?? 'TIDAK') === 'YA';
$premi_cis_rate = $jasa_data['PREMI_CIS'] ?? 0;
$harga_jasa_simpan = $jasa_data['HARGA_JASA_SIMPAN'] ?? 0;

// Build the SQL query based on the user's request
$q = "WITH base_data AS (
    SELECT 
        h.ID AS ID_HEADER, 
        h.TANGGAL, 
        h.NOMOR_OR, 
        h.DARI_NAMA, 
        h.DARI_LOKASI, 
        h.TUJUAN_NAMA, 
        h.TUJUAN_LOKASI, 
        mnh.PREMI_CIT AS NASABAH_PREMI_CIT, 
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
        SUM(CASE WHEN d.VALUTA_KODE='KRW' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) AS KRW_TOTAL, 
        SUM(CASE WHEN d.VALUTA_KODE='KRW' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal('KRW', CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS KRW_EQ, 
        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END) AS TOTAL_FOREIGN_EQ, 
        
        (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) AS GRAND_TOTAL, 
        CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) AS OVER_LIMIT_PICKUP, 
        CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN h.NASABAH_FEE_OL ELSE 0 END AS FEE_OL, 
        CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000)) ELSE 0 END AS TOTAL_FEE_OL, 
        MAX(h.NASABAH_FEE_INVOICE) AS INVOICE, 
        MAX(h.NASABAH_FEE_INVOICE) + CASE WHEN CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000) > 0 THEN (h.NASABAH_FEE_OL * CEIL(GREATEST(0, (SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) - 25000000000) / 500000000)) ELSE 0 END AS INVOICE_PLUS_OL, 
        
        ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * (mnh.PREMI_CIT / 100)), 0) AS PREMI_CIT, 
        ROUND(((SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END) + SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN h.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(h.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(h.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) * (0 / 100)), 0) AS PREMI_CIS, 
        1 AS TRIP 
    FROM db_cit.trip_cit_header h 
    LEFT JOIN db_cit.trip_cit_detail d ON h.ID = d.ID_HEADER 
    
    LEFT JOIN db_cit.master_nasabah_detail mnd ON h.NASABAH_ID = mnd.ID
    LEFT JOIN db_cit.master_nasabah_header mnh ON mnd.ID_HEADER = mnh.ID
    WHERE h.NASABAH_TYPE = '$p_klien_type' 
      AND h.NASABAH_ID = '$p_klien_id' 
      AND h.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir' 
    GROUP BY 
        h.ID, 
        h.TANGGAL, 
        h.NOMOR_OR, 
        h.DARI_NAMA, 
        h.DARI_LOKASI, 
        h.TUJUAN_NAMA, 
        h.TUJUAN_LOKASI, 
        mnh.PREMI_CIT,
        h.NASABAH_FEE_OL, 
        h.NASABAH_FEE_INVOICE, 
        h.KETERANGAN, 
        h.KURS_TANGGAL 
) 
SELECT * FROM base_data ORDER BY TANGGAL ASC, NOMOR_OR ASC;";

// echo $q;

$sql = $koneksi->query($q);
$rows = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $rows[] = $row;
    }
}
$ctn = count($rows);

// Prepare grand totals and column visibility in a single loop
$summary = [
    'IDR_100000' => 0, 'IDR_75000' => 0, 'IDR_50000' => 0, 'IDR_20000' => 0, 'IDR_10000' => 0, 
    'IDR_5000' => 0, 'IDR_2000' => 0, 'IDR_1000' => 0, 'COIN_1000' => 0, 'COIN_500' => 0, 
    'COIN_200' => 0, 'COIN_100' => 0, 'TOTAL_IDR' => 0, 'USD_TOTAL' => 0, 'USD_EQ' => 0,
    'SGD_TOTAL' => 0, 'SGD_EQ' => 0, 'EUR_TOTAL' => 0, 'EUR_EQ' => 0, 'JPY_TOTAL' => 0, 'JPY_EQ' => 0,
    'CHF_TOTAL' => 0, 'CHF_EQ' => 0, 'CNY_TOTAL' => 0, 'CNY_EQ' => 0, 'AUD_TOTAL' => 0, 'AUD_EQ' => 0,
    'HKD_TOTAL' => 0, 'HKD_EQ' => 0, 'SAR_TOTAL' => 0, 'SAR_EQ' => 0, 'MYR_TOTAL' => 0, 'MYR_EQ' => 0,
    'GBP_TOTAL' => 0, 'GBP_EQ' => 0, 'THB_TOTAL' => 0, 'THB_EQ' => 0, 'CAD_TOTAL' => 0, 'CAD_EQ' => 0,
    'NZD_TOTAL' => 0, 'NZD_EQ' => 0, 'KRW_TOTAL' => 0, 'KRW_EQ' => 0,
    'TOTAL_FOREIGN_EQ' => 0, 'GRAND_TOTAL' => 0, 'OVER_LIMIT_PICKUP' => 0, 'TOTAL_FEE_OL' => 0,
    'INVOICE' => 0, 'INVOICE_PLUS_OL' => 0, 'PREMI_CIT' => 0, 'PREMI_CIS' => 0, 'TRIP' => 0
];
$visible_columns = array_fill_keys(array_keys($summary), false);

foreach ($rows as $row) {
    foreach ($row as $key => $value) {
        if (is_numeric($value) && $value > 0) {
            $visible_columns[$key] = true;
        }
    }
    // Summing for grand totals
    foreach ($summary as $key => $value) {
        if (isset($row[$key])) {
            $summary[$key] += $row[$key];
        }
    }
}
$has_foreign_currency = array_sum(array_intersect_key($visible_columns, array_flip([
    'USD_TOTAL', 'SGD_TOTAL', 'EUR_TOTAL', 'JPY_TOTAL', 'CHF_TOTAL', 'CNY_TOTAL', 
    'AUD_TOTAL', 'HKD_TOTAL', 'SAR_TOTAL', 'MYR_TOTAL', 'GBP_TOTAL', 'THB_TOTAL', 'CAD_TOTAL', 'NZD_TOTAL', 'KRW_TOTAL'
]))) > 0;

// Check if INVOICE columns should be hidden (if INVOICE is 0, hide both columns even if there's OL)
$hide_invoice_columns = ($summary['INVOICE'] == 0);

$has_overlimit = $summary['OVER_LIMIT_PICKUP'] > 0;
?>
<html lang="id">
<head>
    <title>Laporan CIT Berdasarkan Denom</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <style>
        .denom-header { font-size:9px; text-align:center; background-color:#edf4ed; }
        .denom-cell { font-size:9px; text-align:right; padding-right:5px; }
        .total-cell { font-weight:bold; background-color:#f0f0f0; }
        .grand-total-row td { font-weight: bold; background-color: #d1d1d1; }
        .printed { display: none; }
        @media print {
            .noprint { display: none !important; }
            .printed { display: inline !important; }
            body { font-size: 10px; }
        }
    </style>
</head>

<body bgcolor="#FFFFFF" text="#000000">
<table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
    <tr>
        <td style="padding-top:10px;">
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center" style="font:bold; font-size:14px;">LAPORAN CASH IN TRANSIT PER DENOMINASI</td>
                </tr>
                <tr>
                    <td align="center" style="letter-spacing:2px; font:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td>
                </tr>
            </table>
        </td>
    </tr>

    <tr>
        <td style="padding-top:10px; padding-bottom:5px;">
            <form name="form-report" action="" method="get">
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td width="5%" align="left">Klien</td>
                        <td width="2%" align="left">:</td>
                        <td width="80%" align="left">
                            <span class="printed" id="p_klien_text"><?php 
                                if (!empty($p_klien)) {
                                    $q_selected = "SELECT NASABAH_NAMA, NASABAH_LOKASI FROM db_cit.trip_cit_header WHERE CONCAT(NASABAH_TYPE, '##', NASABAH_ID) = '$p_klien' LIMIT 1";
                                    $sql_selected = mysqli_query($koneksi, $q_selected);
                                    if ($row_selected = mysqli_fetch_array($sql_selected)) {
                                        echo $row_selected['NASABAH_NAMA'] . ' ' . $row_selected['NASABAH_LOKASI'];
                                    }
                                }
                            ?></span>
                            <select name="p_klien" id="p_klien" class="noprint cs" onchange="this.form.submit()">
                                <option>.:Pilih:.</option>
                                <?php
                                $q_nasabah = "SELECT CONCAT(NASABAH_TYPE, '##', NASABAH_ID) AS VAL, NASABAH_NAMA, NASABAH_LOKASI 
                                              FROM db_cit.trip_cit_header 
                                              GROUP BY VAL, NASABAH_NAMA, NASABAH_LOKASI ORDER BY NASABAH_NAMA";
                                $sql_nasabah = mysqli_query($koneksi, $q_nasabah);
                                while ($row_nasabah = mysqli_fetch_array($sql_nasabah)) {
                                    echo '<option value="' . $row_nasabah['VAL'] . '" ' . ($p_klien == $row_nasabah['VAL'] ? 'selected' : '') . '>' . $row_nasabah['NASABAH_NAMA'] . ' ' . $row_nasabah['NASABAH_LOKASI'] . '</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td align="left">Lokasi</td>
                        <td align="left">:</td>
                        <td align="left">
                            <span class="printed"><?= $data_nasabah['LOKASI'] ?? '' ?></span>
                            <span class="noprint"><?= $data_nasabah['LOKASI'] ?? '' ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td align="left">Periode</td>
                        <td align="left">:</td>
                        <td align="left">
                            <input type="date" name="p_tgl_awal" class="noprint" value="<?= $p_tgl_awal ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_awal) ?></span>
                            S.D
                            <input type="date" name="p_tgl_akhir" class="noprint" value="<?= $p_tgl_akhir ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_akhir) ?></span>
                            <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH"/>
                            <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT"/>
                            <input type="button" name="p_export" class="noprint" onclick="export_xlsx()" value="EXPORT XLSX"/>
                        </td>
                    </tr>
                </table>
            </form>
        </td>
    </tr>
    <tr>
        <td>
            <?php if ($ctn > 0) { ?>
            <table width="100%" border="1" cellspacing="0" cellpadding="2">
                <thead>
                    <tr bgcolor="#edf4ed">
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Tanggal</th>
                        <th rowspan="2">Nomor OR</th>
                        <?php 
                        $denom_headers = [
                            'IDR_100000' => '100.000', 'IDR_75000' => '75.000', 'IDR_50000' => '50.000',
                            'IDR_20000' => '20.000', 'IDR_10000' => '10.000', 'IDR_5000' => '5.000',
                            'IDR_2000' => '2.000', 'IDR_1000' => '1.000', 'COIN_1000' => 'COIN 1.000',
                            'COIN_500' => 'COIN 500', 'COIN_200' => 'COIN 200', 'COIN_100' => 'COIN 100'
                        ];
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) echo "<th>$header</th>";
                        }
                        ?>
                        <th rowspan="2">Jumlah IDR</th>
                        <?php
                        $foreign_headers = [
                            'USD_TOTAL' => 'USD', 'SGD_TOTAL' => 'SGD', 'EUR_TOTAL' => 'EUR',
                            'JPY_TOTAL' => 'JPY', 'CHF_TOTAL' => 'CHF', 'CNY_TOTAL' => 'CNY',
                            'AUD_TOTAL' => 'AUD', 'HKD_TOTAL' => 'HKD', 'SAR_TOTAL' => 'SAR',
                            'MYR_TOTAL' => 'MYR', 'GBP_TOTAL' => 'GBP', 'THB_TOTAL' => 'THB',
                            'CAD_TOTAL' => 'CAD', 'NZD_TOTAL' => 'NZD', 'KRW_TOTAL' => 'KRW'
                        ];
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) echo "<th rowspan='2'>$header</th>";
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) echo "<th rowspan='2'>EQ.RPH</th>";
                        ?>
                        <th rowspan="2">PREMI CIT</th>
                        <?php if ($jasa_simpan_ya) { ?>
                            <th rowspan="2">PREMI CIS 0,0003%</th>
                            <th rowspan="2">HARGA JASA SIMPAN</th>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <th rowspan="2">OVER LIMIT PICKUP</th>
                            <th rowspan="2">TOTAL FEE OL</th>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <th rowspan="2">INVOICE</th>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <th rowspan="2">TOTAL INVOICE + OL</th>
                            <?php } ?>
                        <?php } ?>
                        <th rowspan="2">TRIP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($rows as $row) {
                        $total_idr_nominal = $row['TOTAL_IDR'];
                        $total_foreign_eq = $row['TOTAL_FOREIGN_EQ'];
                    ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td align="center"><?= tgl_indo($row['TANGGAL']) ?></td>
                        <td><?= $row['NOMOR_OR'] ?></td>
                        <?php
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($row[$col_name], 0, ',', '.') . "</td>";
                            }
                        }
                        ?>
                        <td align="right" class="total-cell"><?= number_format($total_idr_nominal, 0, ',', '.') ?></td>
                        <?php
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($row[$col_name], 2, ',', '.') . "</td>";
                            }
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) {
                            echo "<td align='right'>" . number_format($total_foreign_eq, 0, ',', '.') . "</td>";
                        }
                        ?>
                        <td align="right"><?= number_format($row['PREMI_CIT'], 0, ',', '.') ?></td>
                        <?php if ($jasa_simpan_ya) { ?>
                            <td align="right"><?= number_format($row['PREMI_CIS'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($harga_jasa_simpan, 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <td align="right"><?= number_format($row['OVER_LIMIT_PICKUP'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($row['TOTAL_FEE_OL'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <td align="right"><?= number_format($row['INVOICE'], 0, ',', '.') ?></td>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <td align="right"><?= number_format($row['INVOICE_PLUS_OL'], 0, ',', '.') ?></td>
                            <?php } ?>
                        <?php } ?>
                        <td align="center"><?= $row['TRIP'] ?></td>
                    </tr>
                    <?php } ?>
                    
                    <tr class="grand-total-row">
                        <td align="center" colspan="3">GRAND TOTAL</td>
                        <?php
                        foreach ($denom_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($summary[$col_name], 0, ',', '.') . "</td>";
                            }
                        }
                        ?>
                        <td align="right" class="total-cell"><?= number_format($summary['TOTAL_IDR'], 0, ',', '.') ?></td>
                        <?php
                        foreach ($foreign_headers as $col_name => $header) {
                            if ($visible_columns[$col_name]) {
                                echo "<td align='right'>" . number_format($summary[$col_name], 2, ',', '.') . "</td>";
                            }
                        }
                        if ($has_foreign_currency && !$jasa_simpan_ya) {
                            echo "<td align='right'>" . number_format($summary['TOTAL_FOREIGN_EQ'], 0, ',', '.') . "</td>";
                        }
                        ?>
                        <td align="right"><?= number_format($summary['PREMI_CIT'], 0, ',', '.') ?></td>
                        <?php if ($jasa_simpan_ya) { ?>
                            <td align="right"><?= number_format($summary['PREMI_CIS'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($harga_jasa_simpan * $summary['TRIP'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if ($has_overlimit) { ?>
                            <td align="right"><?= number_format($summary['OVER_LIMIT_PICKUP'], 0, ',', '.') ?></td>
                            <td align="right"><?= number_format($summary['TOTAL_FEE_OL'], 0, ',', '.') ?></td>
                        <?php } ?>
                        <?php if (!$hide_invoice_columns) { ?>
                            <td align="right"><?= number_format($summary['INVOICE'], 0, ',', '.') ?></td>
                            <?php if (!$jasa_simpan_ya) { ?>
                                <td align="right"><?= number_format($summary['INVOICE_PLUS_OL'], 0, ',', '.') ?></td>
                            <?php } ?>
                        <?php } ?>
                        <td align="center"><?= $summary['TRIP'] ?></td>
                    </tr>
                </tbody>
            </table>
            <?php } else { ?>
            <p align="center">No data found for the selected period.</p>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td>
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr align="center">
                    <td width="35%" style="padding-top:10px; padding-bottom:5px;"></td>
                    <td width="30%" style="padding-top:10px; padding-bottom:5px;"></td>
                    <td width="35%" style="padding-top:10px; padding-bottom:5px;"></td>
                </tr>
                <tr align="center">
                    <td width="35%">Dibuat Oleh</td>
                    <td width="30%"></td>
                    <td width="35%">
                        Jakarta, <?= tgl_indo(date('Y-m-d')) ?><br>
                        Diperiksa Oleh
                    </td>
                </tr>
                <tr align="center">
                    <td style="padding-top:50px; padding-bottom:5px;">
                        <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIBUAT_OLEH'") ?></b><br>
                        <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIBUAT_OLEH'") ?>
                    </td>
                    <td style="padding-top:50px; padding-bottom:5px;"></td>
                    <td style="padding-top:50px; padding-bottom:5px;">
                        <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIPERIKSA_OLEH'") ?></b><br>
                        <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIPERIKSA_OLEH'") ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
</table>
    <script>
        function getSelectedText() {
            var select = document.getElementById("p_klien");
            var selectedText = select.options[select.selectedIndex].text;
            document.getElementById("p_klien_text").innerText = selectedText;
        }

        function newWindow(mypage,myname,w,h,features) {
            var winl = (screen.width-w)/2;
            var wint = (screen.height-h)/2;
            if (winl < 0) winl = 0;
            if (wint < 0) wint = 0;
            var settings = 'height=' + h + ',';
            settings += 'width=' + w + ',';
            settings += 'top=' + wint + ',';
            settings += 'left=' + winl + ',';
            settings += features;
            win = window.open(mypage,myname,settings);
            win.window.focus();
        }

        function refresh() {    
            var currentURL = window.location.href;
            document.location.href = currentURL;
        }

        function print_view() {
            window.print();
        }

        function export_xlsx() {
            var p_klien = document.getElementsByName('p_klien')[0].value;
            var p_tgl_awal = document.getElementsByName('p_tgl_awal')[0].value;
            var p_tgl_akhir = document.getElementsByName('p_tgl_akhir')[0].value;
            
            if (!p_klien || p_klien === '.:Pilih:.') {
                alert('Silakan pilih klien terlebih dahulu');
                return;
            }
            
            var url = 'trip_cit_report_export.php?p_klien=' + encodeURIComponent(p_klien) + 
                      '&p_tgl_awal=' + encodeURIComponent(p_tgl_awal) + 
                      '&p_tgl_akhir=' + encodeURIComponent(p_tgl_akhir);
            window.open(url, '_blank');
        }

        var isprint = "<?php echo (isset($_REQUEST['print']) ? 'Y' : 'N')?>";
        if(isprint == 'Y'){
            window.onload = function() {
                window.print();  
                window.onafterprint = function() {
                    window.close(); 
                };
            };
        }

        $(".cs").chosen({
            no_results_text: "Data tidak ditemukan",
            width: "20%"
        });

        getSelectedText();
    </script>
</body>
</html>