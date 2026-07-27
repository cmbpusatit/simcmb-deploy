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
            .report-table { font-size: 8px; }
            .report-table td, .report-table th { padding: 1px !important; font-size: 8px; line-height: 0.9; }
            .signature-table td { padding-top: 15px !important; }
        }
    </style>
</head>

<body bgcolor="#FFFFFF" text="#000000">
    <?php
    require_once("../../include/sessionchecker.php");
    require_once("../../include/common.php");
    require_once("../../include/rupiah.php");
    require_once("../../include/mainconfig.php");
    require_once("../../include/db_functions.php");
    require_once("../../include/sessioninfo.php");

    $p_klien = '';
    if (isset($_REQUEST['p_klien']))
        $p_klien = $_REQUEST['p_klien'];

    if ($p_klien != '') {
        $ex_klien = explode('##', $p_klien);
        $p_klien_type = $ex_klien[0];
        $p_klien_id = $ex_klien[1];
    }

    // Handle multiple location selection
    if (isset($_REQUEST['p_lokasi']) && is_array($_REQUEST['p_lokasi'])) {
        $p_lokasi = implode(',', array_filter($_REQUEST['p_lokasi']));
    } elseif (isset($_REQUEST['p_lokasi'])) {
        $p_lokasi = $_REQUEST['p_lokasi'];
    } else {
        $p_lokasi = '';
    }

    // Build lokasi filter condition
    $lokasi_condition = '';
    if (!empty($p_lokasi) && !in_array('ALL', explode(',', $p_lokasi))) {
        $lokasi_array = explode(',', $p_lokasi);
        $lokasi_quoted = array_map(function($loc) { return "'" . trim($loc) . "'"; }, $lokasi_array);
        $lokasi_condition = " AND y.LOKASI IN (" . implode(',', $lokasi_quoted) . ")";
    }

    $p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m') . '-01';
    $p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-t');

    $data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");
    
    // Check jasa simpan setting
    $jasa_simpan_ya = false;
    if (!empty($data_nasabah)) {
        $jasa_simpan_ya = ($data_nasabah['JASA_SIMPAN'] ?? '') === 'YA';
    }

    // Initialize column visibility flags
    $columnVisibility = [
        'denom' => [
            '100000' => false,
            '75000' => false,
            '50000' => false,
            '20000' => false,
            '10000' => false,
            '5000' => false,
            '2000' => false,
            '1000' => false,
            'coin_1000' => false,
            'coin_500' => false,
            'coin_200' => false,
            'coin_100' => false
        ],
        'foreign' => [
            'USD' => false,
            'SGD' => false,
            'EUR' => false,
            'JPY' => false,
            'CHF' => false,
            'CNY' => false,
            'AUD' => false,
            'HKD' => false,
            'SAR' => false,
            'MYR' => false,
            'GBP' => false,
            'CAD' => false,            
            'THB' => false           
        ]
    ];

    // Initialize summary totals
    $summary = [
        'denom' => [
            '100000' => 0,
            '75000' => 0,
            '50000' => 0,
            '20000' => 0,
            '10000' => 0,
            '5000' => 0,
            '2000' => 0,
            '1000' => 0,
            'coin_1000' => 0,
            'coin_500' => 0,
            'coin_200' => 0,
            'coin_100' => 0
        ],
        'foreign' => [
            'USD' => 0,
            'SGD' => 0,
            'EUR' => 0,
            'JPY' => 0,
            'CHF' => 0,
            'CNY' => 0,
            'AUD' => 0,
            'HKD' => 0,
            'SAR' => 0,
            'MYR' => 0,
            'GBP' => 0,
            'CAD' => 0,
            'THB' => 0,
            'NZD' => 0
        ],
        'total_idr' => 0,
        'total_foreign_eq' => 0,
        'premi_cit' => 0,
        'ol' => 0,
        'fee_ol' => 0,
        'trip' => 0,
        'invoice_ol' => 0
    ];

    // First pass to determine which columns have data
    $q_check = "WITH nasabah_header AS (
    SELECT 
        x.ID ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) ID,
        
        x.NAMA,
        x.LOKASI
    FROM
        db_cit.master_nasabah_header x
    WHERE 
        x.ID = $p_klien_id
    UNION ALL
    SELECT 
        x.ID ID_HEADER,
        CONCAT('DETAIL_',x.ID,'_', y.ID) ID,
        y.NAMA,
        y.LOKASI
    FROM
        db_cit.master_nasabah_header x,
        db_cit.master_nasabah_detail y
    WHERE 
        x.ID = y.ID_HEADER
        AND x.ID = $p_klien_id $lokasi_condition
)
SELECT
    a.ID
FROM
    db_cit.trip_cit_header a,
    nasabah_header b
WHERE
    a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
    AND CONCAT(a.NASABAH_TYPE, '_' ,a.NASABAH_ID) = b.ID";

    $sql_check = $koneksi->query($q_check);
    while ($row_check = mysqli_fetch_array($sql_check)) {
        $ID_HEADER = $row_check['ID'];

        // Check IDR denominations
        $q2 = "SELECT DENOM, TOTAL_LEMBAR 
          FROM db_cit.trip_cit_detail
          WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE = 'IDR'
          ORDER BY DENOM DESC";
        $sql2 = $koneksi->query($q2);

        while ($row2 = mysqli_fetch_array($sql2)) {
            $denom = $row2['DENOM'];
            $lembar = $row2['TOTAL_LEMBAR'];

            // Map to our denomination structure
            switch ($denom) {
                case 100000:
                    $key = '100000';
                    break;
                case 75000:
                    $key = '75000';
                    break;
                case 50000:
                    $key = '50000';
                    break;
                case 20000:
                    $key = '20000';
                    break;
                case 10000:
                    $key = '10000';
                    break;
                case 5000:
                    $key = '5000';
                    break;
                case 2000:
                    $key = '2000';
                    break;
                case 1000:
                    if ($lembar <= 10) {
                        $key = 'coin_1000';
                    } else {
                        $key = '1000';
                    }
                    break;
                case 500:
                    $key = 'coin_500';
                    break;
                case 200:
                    $key = 'coin_200';
                    break;
                case 100:
                    $key = 'coin_100';
                    break;
                default:
                    $key = null;
            }

            if ($key && $lembar > 0) {
                $columnVisibility['denom'][$key] = true;
            }
        }

        // Check foreign currencies
        $q3 = "SELECT VALUTA_KODE 
          FROM db_cit.trip_cit_detail
          WHERE ID_HEADER = '$ID_HEADER' AND VALUTA_KODE != 'IDR'
          GROUP BY VALUTA_KODE";
        $sql3 = $koneksi->query($q3);

        while ($row3 = mysqli_fetch_array($sql3)) {
            $currency = $row3['VALUTA_KODE'];

            if (isset($columnVisibility['foreign'][$currency])) {
                $columnVisibility['foreign'][$currency] = true;
            }
        }
    }

    // Determine group visibility
    $idrGroupVisible = false;
    $coinGroupVisible = false;

    foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom) {
        if ($columnVisibility['denom'][$denom]) {
            $idrGroupVisible = true;
            break;
        }
    }

    foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom) {
        if ($columnVisibility['denom'][$denom]) {
            $coinGroupVisible = true;
            break;
        }
    }

    // DEBUG: Check if variables exist
    echo "<!-- DEBUG: p_klien_id = " . ($p_klien_id ?? 'NOT SET') . " -->";
    echo "<!-- DEBUG: p_tgl_awal = $p_tgl_awal -->";
    echo "<!-- DEBUG: p_tgl_akhir = $p_tgl_akhir -->";

    // Improved overlimit check query
    $overlimitQuery = "SELECT IFNULL(SUM(x.OVER_LIMIT_PICKUP), 0) SUM_OL 
FROM (
    WITH nasabah_header AS (
        SELECT x.ID AS ID_HEADER, CONCAT('HEADER_', x.ID, '_', x.ID) AS ID
        FROM db_cit.master_nasabah_header x WHERE x.ID = $p_klien_id
        UNION ALL
        SELECT x.ID AS ID_HEADER, CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID
        FROM db_cit.master_nasabah_header x 
        JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER 
        WHERE x.ID = $p_klien_id $lokasi_condition
    ),
    trip_data AS (
        SELECT 
            a.ID,
            CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
            (SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) + 
             SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END)) AS GRAND_TOTAL
        FROM db_cit.trip_cit_header a
        JOIN nasabah_header b ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
        JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER
        WHERE a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
        GROUP BY a.ID, a.NASABAH_TYPE, a.NASABAH_ID
    )
    SELECT 
        SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP
    FROM trip_data a
    JOIN nasabah_header b ON a.XID = b.ID
    GROUP BY b.ID_HEADER
) x";

    // echo $overlimitQuery;
    
    $result = mysqli_query($koneksi, $overlimitQuery);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $hasOverlimit = (int) $row['SUM_OL'] > 0 ? 1 : 0;
    } else {
        $hasOverlimit = 0;
        echo "<!-- QUERY ERROR: " . mysqli_error($koneksi) . " -->";
    }

    ?>

<div id="print-area">
    <table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
        <tr>
            <td style="padding-top:10px;">
                <table width="720" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td align="center" style="font:bold; font-size:14px;">REKAPITULASI CASH IN TRANSIT</td>
                    </tr>
                    <tr>
                        <td align="center" style="letter-spacing:2px; font:bold; font-size:12px;">PT. CAKRAWALA MITRA
                            BERSAMA</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding-top:10px; padding-bottom:5px;">
                <form name="form-rekap" action="" method="get">
                    <input type="hidden" name="p_lokasi" id="p_lokasi_hidden" value="<?= $p_lokasi ?>">
                    <input type="hidden" name="p_tgl_awal" id="p_tgl_awal" value="<?= $p_tgl_awal ?>">
                    <input type="hidden" name="p_tgl_akhir" id="p_tgl_akhir" value="<?= $p_tgl_akhir ?>">
                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td width="5%" align="left">Klien</td>
                            <td width="2%" align="left">:</td>
                            <td width="80%" align="left">
                                <span class="printed" id="p_klien_text"><?php 
                                    if (!empty($p_klien)) {
                                        echo $data_nasabah['NAMA'] ?? '';
                                    }
                                ?></span>
                                <select name="p_klien" id="p_klien" class="noprint cs" onchange="this.form.submit()">
                                    <option>.:Pilih:.</option>
                                    <?php
                                    $q = "WITH nasabah AS (
                                    SELECT 
                                    1 URUT,
                                    a.ID,
                                    a.NAMA ,
                                    CONCAT('HEADER', '##', a.ID) VAL
                                    FROM 
                                    db_cit.master_nasabah_header a
                                )
                                SELECT 
                                DISTINCT
                                xx.*
                                FROM
                                nasabah xx
                                ORDER BY
                                ID,
                                URUT,
                                NAMA";
                                    $sql = mysqli_query($koneksi, $q);
                                    while ($row = mysqli_fetch_array($sql)) {
                                        ?>
                                        <option value="<?php echo $row['VAL'] ?>" <?php echo ($p_klien == $row['VAL'] ? 'selected' : '') ?>><?php echo $row['NAMA'] ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td align="left">Lokasi</td>
                            <td align="left">:</td>
                            <td align="left">
                                <span class="printed"><?= (!empty($p_lokasi) && !in_array('ALL', explode(',', $p_lokasi))) ? $p_lokasi : 'Semua Lokasi' ?></span>
                                <select name="p_lokasi[]" id="p_lokasi" class="noprint cs" multiple onchange="this.form.submit()">
                                    <option value="ALL">.:Semua Lokasi:.</option>
                                    <?php
                                    if (!empty($p_klien_id)) {
                                        $q_lokasi = "SELECT DISTINCT y.LOKASI 
                                                    FROM db_cit.master_nasabah_header x 
                                                    JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER 
                                                    WHERE x.ID = $p_klien_id 
                                                    ORDER BY y.LOKASI";
                                        $sql_lokasi = mysqli_query($koneksi, $q_lokasi);
                                        $selected_lokasi = !empty($p_lokasi) ? explode(',', $p_lokasi) : [];
                                        $all_selected = in_array('ALL', $selected_lokasi) || empty($p_lokasi);
                                        while ($row_lokasi = mysqli_fetch_array($sql_lokasi)) {
                                            $selected = (in_array($row_lokasi['LOKASI'], $selected_lokasi) && !$all_selected) ? 'selected' : '';
                                            echo "<option value='{$row_lokasi['LOKASI']}' $selected>{$row_lokasi['LOKASI']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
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
                                <input type="button" name="p_refresh" class="noprint" onclick="refresh()"
                                    value="REFRESH" />
                                <input type="button" name="p_print" class="noprint" onclick="print_view()"
                                    value="PRINT" />
                                <input type="button" name="p_print_all" class="noprint" onclick="print_all_branches()"
                                    value="PRINT ALL BRANCHES" />
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
        </tr>

        <tr>
            <td>
                <table class="noprint">
                    <tr>
                        <td rowspan="2" valign="top">*</td>
                        <td><span style="font-size: 10px;font-style:italic">1. Kolom <b>"Equivalent Rupiah"</b> periode
                                bulan berjalan menggunakan <b>"Kurs Tengah Transaksi BI"</b> pada saat <b>"Tanggal
                                    OR"</b></span></td>
                    </tr>
                    <tr>
                        <td><span style="font-size: 10px;font-style:italic">2. Kolom <b>"Equivalent Rupiah"</b> periode
                                bulan sebelumnya menggunakan <b>"Kurs Tengah Transaksi BI"</b> pada saat <b>"Tanggal
                                    Akhir Bulan"</b></span></td>
                    </tr>
                </table>
                <br>
                <div class="table-container">
                    <table class="report-table" width="100%" align="center" border="1" cellspacing="0" cellpadding="0">
                        <thead>
                            <tr align="center" bgcolor="#edf4ed" height="30">
                                <td width="4%" rowspan="2" style="font-size:9px">No.</td>
                                <td width="*" rowspan="2" style="font-size:9px">Nama Cabang</td>

                                <!-- IDR Denominations -->
                                <?php if ($idrGroupVisible): ?>
                                    <td colspan="<?= array_sum(array_slice($columnVisibility['denom'], 0, 8)) ?>"
                                        style="font-size:9px">RUPIAH (IDR)</td>
                                <?php endif; ?>

                                <!-- Coin Denominations -->
                                <?php if ($coinGroupVisible): ?>
                                    <td colspan="<?= array_sum(array_slice($columnVisibility['denom'], 8, 4)) ?>"
                                        style="font-size:9px">KOIN (IDR)</td>
                                <?php endif; ?>

                                <td width="*" rowspan="2" style="font-size:9px">Jumlah</td>

                                <!-- Foreign Currencies -->
                                <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                    <?php if ($visible): ?>
                                        <td width="*" style="font-size:9px"><?= $currency ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <td width="*" rowspan="2" style="font-size:9px">EQ. RPH</td>
                                <td width="*" rowspan="2" style="font-size:9px">PREMI CIT <?php 
                                // Get PREMI_CIT from query result (will be set after query execution)
                                echo '<span id="premi-cit-header">0,0050%</span>';
                                ?></td>
                                <?php if ($jasa_simpan_ya): ?>
                                    <td width="*" rowspan="2" style="font-size:9px">PREMI CIS 0,0003%</td>
                                    <td width="*" rowspan="2" style="font-size:9px">HARGA JASA SIMPAN</td>
                                <?php endif; ?>

                                <?php if ($hasOverlimit && $p_klien_id != '81'): ?>
                                    <!-- Overlimit columns with distinct styling for debugging -->
                                    <td width="*" rowspan="2"
                                        style="font-size:9px; background-color: #ffcccc; border: 2px solid red !important;">
                                        OVER LIMIT PICKUP</td>
                                    <!-- <td width="*" rowspan="2"
                                        style="font-size:9px; background-color: #ffcccc; border: 2px solid red !important;">
                                        FEE OL</td> -->
                                    <td width="*" rowspan="2"
                                        style="font-size:9px; background-color: #ffcccc; border: 2px solid red !important;">
                                        TOTAL FEE OL</td>
                                <?php endif; ?>

                                <td width="*" rowspan="2" style="font-size:9px">TOTAL INVOICE</td>
                                <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                    <td width="*" rowspan="2" style="font-size:9px">TOTAL INVOICE + FOL</td>
                                <?php endif; ?>
                                <td width="*" rowspan="2" style="font-size:9px">TRIP</td>
                            </tr>
                            <tr align="center" bgcolor="#edf4ed" height="20">
                                <!-- IDR Denominations -->
                                <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                    <?php if ($columnVisibility['denom'][$denom]): ?>
                                        <td width="*" class="denom-header"><?= number_format($denom) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <!-- Coin Denominations -->
                                <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                    <?php if ($columnVisibility['denom'][$denom]): ?>
                                        <td width="*" class="denom-header"><?= strtoupper(str_replace('_', ' ', $denom)) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <tbody>
                            <?php
                            $q = "WITH nasabah_header AS ( 
                                        SELECT x.ID AS ID_HEADER, CONCAT('HEADER_', x.ID, '_', x.ID) AS ID, x.NAMA, x.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
                                        FROM db_cit.master_nasabah_header x WHERE x.ID = $p_klien_id
                                        UNION ALL 
                                        SELECT x.ID AS ID_HEADER, CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID, y.NAMA, y.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
                                        FROM db_cit.master_nasabah_header x JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER WHERE x.ID = $p_klien_id $lokasi_condition
                                    ), 
                                    trip_data_extended AS ( 
                                        SELECT 
                                            a.ID, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_OL, a.NASABAH_FEE_INVOICE, a.KURS_TANGGAL, 
                                            b.ID_HEADER, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, b.HARGA_FIX, b.DV, 
                                            CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID, 
                                            
                                            1 AS TRIP_COUNT, 
                                            COALESCE(SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END), 0) AS TOTAL_IDR, 
                                            COALESCE(SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal( d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah' ) ELSE 0 END), 0) AS TOTAL_FOREIGN_EQ
                                        FROM db_cit.trip_cit_header a 
                                        JOIN nasabah_header b ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID 
                                        
                                        LEFT JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER 
                                        WHERE a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir' 
                                        GROUP BY a.ID, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT, a.NASABAH_FEE_OL, a.NASABAH_FEE_INVOICE, a.KURS_TANGGAL, b.ID_HEADER, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, b.HARGA_FIX, b.DV, a.NASABAH_TYPE, a.NASABAH_ID 
                                    ), 
                                    summary_data AS ( 
                                        SELECT 
                                            MAX(a.ID_HEADER) AS ID, a.NASABAH_NAMA, MAX(a.NASABAH_LOKASI) AS NASABAH_LOKASI, 
                                            MAX(a.NASABAH_PREMI_CIT) AS NASABAH_PREMI_CIT, MAX(a.NASABAH_FEE_OL) AS NASABAH_FEE_OL, 
                                            MAX(a.NASABAH_FEE_INVOICE) AS NASABAH_FEE_INVOICE, MAX(a.KURS_TANGGAL) AS KURS_TANGGAL, 
                                            MAX(a.PREMI_CIS) AS PREMI_CIS, MAX(a.JASA_SIMPAN) AS JASA_SIMPAN, 
                                            MAX(a.HARGA_JASA_SIMPAN) AS HARGA_JASA_SIMPAN, MAX(a.HARGA_FIX) AS HARGA_FIX, 
                                            MAX(a.DV) AS DV, 
                                            SUM(a.TRIP_COUNT) AS TRIP, 
                                            MAX(a.XID) AS XID, 
                                            SUM(a.TOTAL_IDR) AS TOTAL_IDR_SUM, 
                                            SUM(a.TOTAL_FOREIGN_EQ) AS TOTAL_FOREIGN_EQ_SUM, 
                                            SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP, 
                                            SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) AS GRAND_TOTAL_SUM 
                                        FROM trip_data_extended a 
                                        GROUP BY a.NASABAH_NAMA 
                                    ) 
                                    SELECT s.*, 
                                        (s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) AS TOTAL_FEE_OL, 
                                        (s.TRIP * s.NASABAH_FEE_INVOICE) AS INVOICE, 
                                        ((s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) + (s.TRIP * s.NASABAH_FEE_INVOICE)) AS TOTAL_FEE_OL_PLUS_INVOICE, 
                                        CASE WHEN s.JASA_SIMPAN = 'YA' THEN s.HARGA_JASA_SIMPAN ELSE 0 END AS BIAYA_JASA_SIMPAN, 
                                        SUM(s.TRIP * s.NASABAH_FEE_INVOICE) OVER() AS TOTAL_INVOICE, 
                                        SUM((s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) + (s.TRIP * s.NASABAH_FEE_INVOICE)) OVER() AS GRAND_TOTAL_FEE_OL_PLUS_INVOICE, 
                                        SUM(s.TOTAL_FOREIGN_EQ_SUM) OVER() AS GRAND_TOTAL_FOREIGN_EQ 
                                    FROM summary_data s 
                                    ORDER BY s.NASABAH_NAMA";

                                // echo $q;

                            $sql = $koneksi->query($q);
                            $ctn = mysqli_num_rows($sql);
                            
                            // Debug query results
                            echo "<script>console.log('Query returned $ctn rows');</script>";
                            $mysql_error = mysqli_error($koneksi);
                            echo "<script>console.log('MySQL Error: " . addslashes($mysql_error) . "');</script>";
                            
                            // Debug first few rows
                            $debug_rows = [];
                            $temp_sql = $koneksi->query($q);
                            $debug_count = 0;
                            while ($debug_row = mysqli_fetch_assoc($temp_sql) and $debug_count < 3) {
                                $debug_rows[] = $debug_row;
                                $debug_count++;
                            }
                            echo "<script>console.log('First 3 rows:', " . json_encode($debug_rows) . ");</script>";
                            
                            // Debug DV column
                            if (!empty($debug_rows)) {
                                echo "<script>console.log('DV column exists:', " . (isset($debug_rows[0]['DV']) ? 'true' : 'false') . ");</script>";
                                if (isset($debug_rows[0]['DV'])) {
                                    echo "<script>console.log('DV value:', '" . addslashes($debug_rows[0]['DV']) . "');</script>";
                                }
                                echo "<script>console.log('All columns:', " . json_encode(array_keys($debug_rows[0])) . ");</script>";
                            }

                            if ($ctn == 0):
                                echo '<tr>
                                    <td colspan=30 style="font-size:12px;padding:5px" align="center">
                                    Tidak ada data
                                    </td>
                                </tr>';
                            else:
                                $no = 1;
                                $has_overlimit = false;
                                $all_rows = [];
                                $summary = [
                                    'denom' => [
                                        '100000' => 0,
                                        '75000' => 0,
                                        '50000' => 0,
                                        '20000' => 0,
                                        '10000' => 0,
                                        '5000' => 0,
                                        '2000' => 0,
                                        '1000' => 0,
                                        'coin_1000' => 0,
                                        'coin_500' => 0,
                                        'coin_200' => 0,
                                        'coin_100' => 0
                                    ],
                                    'foreign' => [
                                        'USD' => 0,
                                        'SGD' => 0,
                                        'EUR' => 0,
                                        'JPY' => 0,
                                        'CHF' => 0,
                                        'CNY' => 0,
                                        'AUD' => 0,
                                        'HKD' => 0,
                                        'SAR' => 0,
                                        'MYR' => 0,
                                        'GBP' => 0,
                                        'CAD' => 0,
                                        'THB' => 0,
                                        'NZD' => 0
                                    ],
                                    'total_idr' => 0,
                                    'total_foreign_eq' => 0,
                                    'premi_cit' => 0,
                                    'premi_cis' => 0,
                                    'harga_jasa_simpan' => 0,
                                    'ol' => 0,
                                    'fee_ol' => 0,
                                    'total_fee_ol' => 0,
                                    'trip' => 0,
                                    'invoice_ol' => 0,
                                    'total_invoice' => 0,
                                    'grand_total_fee_ol_plus_invoice' => 0
                                ];

                                // Collect all data first
                                $premi_cit_from_query = null;
                                while ($row = mysqli_fetch_array($sql)) {
                                    $all_rows[] = $row;
                                    
                                    // Get PREMI_CIT from first row
                                    if ($premi_cit_from_query === null) {
                                        $premi_cit_from_query = $row['NASABAH_PREMI_CIT'];
                                    }
                                    $ol = $row['OVER_LIMIT_PICKUP'];
                                    $fee_ol = $row['FEE_OL'];
                                    $total_fee_ol = $row['TOTAL_FEE_OL'];
                                    $trip = $row['TRIP'];
                                    $total_invoice = $row['TOTAL_INVOICE'];
                                    $grand_total_fee_ol_plus_invoice = $row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];
                                    $grand_total_foreign_eq = $row['GRAND_TOTAL_FOREIGN_EQ'];

                                    // Only need to assign once since it's the same for all rows (because of the window function)
                                    if ($summary['total_invoice'] === 0 && isset($row['TOTAL_INVOICE'])) {
                                        $summary['total_invoice'] = $row['TOTAL_INVOICE'];
                                    }

                                    if ($summary['grand_total_fee_ol_plus_invoice'] === 0 && isset($row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'])) {
                                        $summary['grand_total_fee_ol_plus_invoice'] = $row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];
                                    }
                                    
                                    if (!isset($summary['grand_total_foreign_eq']) && isset($row['GRAND_TOTAL_FOREIGN_EQ'])) {
                                        $summary['grand_total_foreign_eq'] = $row['GRAND_TOTAL_FOREIGN_EQ'];
                                    }

                                    // Check if there's any overlimit pickup
                                    if ($ol > 0 || $fee_ol > 0) {
                                        $has_overlimit = true;
                                    }

                                    // Always add to trip count regardless of overlimit
                                    $summary['trip'] += $trip;
                                    
                                    // Calculate totals for new columns (after trip calculation)
                                    if ($jasa_simpan_ya) {
                                        $summary['premi_cis'] = $row['PREMI_CIS'] ?? 0; // Just take the PREMI_CIS value
                                        $summary['harga_jasa_simpan'] = ($row['HARGA_JASA_SIMPAN'] ?? 0) * $summary['trip']; // HARGA_JASA_SIMPAN * TOTAL TRIP
                                    }
                                }
                                
                                // Update header with correct PREMI_CIT value
                                if ($premi_cit_from_query !== null) {
                                    $premi_display = str_replace('.', ',', number_format($premi_cit_from_query, 4)) . '%';
                                    echo "<script>document.getElementById('premi-cit-header').innerHTML = '$premi_display';</script>";
                                }

                                if (!$has_overlimit):
                                    foreach ($all_rows as $row) {
                                        $ID_HEADER = $row['ID'];
                                        $XID = $row['XID'];
                                        $KURS_TANGGAL = $row['KURS_TANGGAL'];
                                        $NASABAH_FEE_INVOICE = $row['NASABAH_FEE_INVOICE'];
                                        $ol = $row['OVER_LIMIT_PICKUP'];
                                        $fee_ol = $row['FEE_OL'];
                                        $total_fee_ol = $row['TOTAL_FEE_OL'];
                                        $trip = $row['TRIP'];
                                        $total_invoice = $row['TOTAL_INVOICE'];
                                        $grand_total_fee_ol_plus_invoice = $row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];

                                        // Initialize row totals
                                        $row_totals = [
                                            'denom' => [
                                                '100000' => 0,
                                                '75000' => 0,
                                                '50000' => 0,
                                                '20000' => 0,
                                                '10000' => 0,
                                                '5000' => 0,
                                                '2000' => 0,
                                                '1000' => 0,
                                                'coin_1000' => 0,
                                                'coin_500' => 0,
                                                'coin_200' => 0,
                                                'coin_100' => 0
                                            ],
                                            'foreign' => [
                                                'USD' => 0,
                                                'SGD' => 0,
                                                'EUR' => 0,
                                                'JPY' => 0,
                                                'CHF' => 0,
                                                'CNY' => 0,
                                                'AUD' => 0,
                                                'HKD' => 0,
                                                'SAR' => 0,
                                                'MYR' => 0,
                                                'GBP' => 0,
                                                'CAD' => 0,
                                                'THB' => 0,
                                                'NZD' => 0
                                                
                                            ],
                                            'total_idr' => 0,
                                            'total_foreign' => 0,
                                            'total_foreign_eq' => 0
                                        ];
                                        ?>
                                        <tr>
                                            <td style="font-size:9px" align="center"><?= $no++ ?></td>
                                            <td style="font-size:9px" align="left">
                                                &nbsp;<?= $row['NASABAH_NAMA'] ?>
                                                <!-- <br>&nbsp;<?= $row['NASABAH_LOKASI'] ?> -->
                                            </td>

                                            <?php
                                            // Get IDR denominations
                                            $q2 = "SELECT DENOM, TOTAL_LEMBAR, TOTAL_NOMINAL 
                                            FROM db_cit.trip_cit_detail
                                            WHERE ID_HEADER IN (
                                                SELECT ID FROM db_cit.trip_cit_header 
                                                WHERE CONCAT(NASABAH_TYPE, '_', NASABAH_ID) = '$XID'
                                                AND TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
                                            )
                                            AND VALUTA_KODE = 'IDR'
                                            ORDER BY DENOM DESC";

                                            // echo $q2;
                                            $sql2 = $koneksi->query($q2);

                                            while ($row2 = mysqli_fetch_array($sql2)) {
                                                $denom = $row2['DENOM'];
                                                $lembar = $row2['TOTAL_LEMBAR'];
                                                $nominal = $row2['TOTAL_NOMINAL'];

                                                // Map to our denomination structure
                                                switch ($denom) {
                                                    case 100000:
                                                        $key = '100000';
                                                        break;
                                                    case 75000:
                                                        $key = '75000';
                                                        break;
                                                    case 50000:
                                                        $key = '50000';
                                                        break;
                                                    case 20000:
                                                        $key = '20000';
                                                        break;
                                                    case 10000:
                                                        $key = '10000';
                                                        break;
                                                    case 5000:
                                                        $key = '5000';
                                                        break;
                                                    case 2000:
                                                        $key = '2000';
                                                        break;
                                                    case 1000:
                                                        if ($lembar <= 10) {
                                                            $key = 'coin_1000';
                                                        } else {
                                                            $key = '1000';
                                                        }
                                                        break;
                                                    case 500:
                                                        $key = 'coin_500';
                                                        break;
                                                    case 200:
                                                        $key = 'coin_200';
                                                        break;
                                                    case 100:
                                                        $key = 'coin_100';
                                                        break;
                                                    default:
                                                        $key = null;
                                                }

                                                if ($key) {
                                                    $row_totals['denom'][$key] += $nominal;
                                                    $row_totals['total_idr'] += $nominal;
                                                    $summary['denom'][$key] += $nominal;
                                                    $summary['total_idr'] += $nominal;
                                                }
                                            }

                                            // Display IDR denominations
                                            foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['denom'][$denom] > 0 ? number_format($row_totals['denom'][$denom]) : '' ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach;

                                            // Display coins
                                            foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['denom'][$denom] > 0 ? number_format($row_totals['denom'][$denom]) : '' ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach;

                                            // Display total IDR
                                            ?>
                                            <td class="denom-cell"><?= number_format($row_totals['total_idr']) ?></td>

                                            <?php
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

                                            // echo $q3;
                                            $sql3 = $koneksi->query($q3);

                                            while ($row3 = mysqli_fetch_array($sql3)) {
                                                $currency = $row3['VALUTA_KODE'];
                                                $total = $row3['TOTAL'];
                                                $total_eq = $row3['TOTAL_EQ'];

                                                if (isset($row_totals['foreign'][$currency])) {
                                                    $row_totals['foreign'][$currency] = $total;
                                                    $row_totals['total_foreign'] += $total;
                                                    $row_totals['total_foreign_eq'] += $total_eq;

                                                    $summary['foreign'][$currency] += $total;
                                                    $summary['total_foreign_eq'] += $total_eq;
                                                }
                                            }

                                            // Display foreign currencies
                                            foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                                <?php if ($visible): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['foreign'][$currency] > 0 ? number_format($row_totals['foreign'][$currency]) : '' ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach;

                                            // Calculate CIT premium and fees
                                            $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                            $premi_cit = ROUND($total_value * ($row['NASABAH_PREMI_CIT'] / 100));
                                            
                                            // Debug console output
                                            $customer_name = addslashes($row['NASABAH_NAMA']);
                                            echo "<script>console.log('REKAP DEBUG - Customer: $customer_name');</script>";
                                            echo "<script>console.log('  XID: $XID');</script>";
                                            echo "<script>console.log('  IDR Total: " . number_format($row['TOTAL_IDR_SUM']) . "');</script>";
                                            echo "<script>console.log('  Foreign EQ: " . number_format($row['TOTAL_FOREIGN_EQ_SUM']) . "');</script>";
                                            echo "<script>console.log('  Total Value: " . number_format($total_value) . "');</script>";
                                            echo "<script>console.log('  Premi Rate: " . $row['NASABAH_PREMI_CIT'] . "%');</script>";
                                            echo "<script>console.log('  Premi CIT: " . number_format($premi_cit) . "');</script>";
                                            echo "<script>console.log('  Running Total: " . number_format($summary['premi_cit'] + $premi_cit) . "');</script>";
                                            
                                            $invoice_ol = ($ol > 0 ? $fee_ol : 0) + ($NASABAH_FEE_INVOICE * $trip);
                                            $total_invoice = $row['TOTAL_INVOICE'];
                                            $grand_total_fee_ol_plus_invoice = $row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];
                                            $total_foreign_eq_sum = $row['TOTAL_FOREIGN_EQ_SUM'];   
                                            $grand_total_foreign_eq = $row['GRAND_TOTAL_FOREIGN_EQ'];   

                                            $summary['ol'] += $ol;
                                            $summary['premi_cit'] += $premi_cit;
                                            if ($jasa_simpan_ya) {
                                                $summary['premi_cis'] += $premi_cis;
                                                $summary['harga_jasa_simpan'] += $harga_jasa_simpan;
                                            }
                                            $summary['fee_ol'] += ($ol > 0 ? $fee_ol : 0);
                                            $summary['total_fee_ol'] += ($ol > 0 ? $total_fee_ol : 0);
                                            $summary['invoice_ol'] += $invoice_ol;

                                            $summary['total_foreign_eq'] += $total_foreign_eq_sum;

                                             // Only need to assign once since it's the same for all rows (because of the window function)
                                    if ($summary['total_invoice'] === 0 && isset($row['TOTAL_INVOICE'])) {
                                        $summary['total_invoice'] = $row['TOTAL_INVOICE'];
                                    }


                                            ?>

                                            <td class="denom-cell"><?= number_format($row['TOTAL_FOREIGN_EQ_SUM']) ?></td>
                                            <td class="denom-cell tanpa-overlimit"><?= number_format($premi_cit) ?></td>
                                            <?php if ($jasa_simpan_ya): 
                                                $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                                $harga_jasa_simpan = $row['HARGA_JASA_SIMPAN'];
                                            ?>
                                                <td class="denom-cell tanpa-overlimit"><?= number_format($premi_cis) ?></td>
                                                <td class="denom-cell tanpa-overlimit"><?= number_format($harga_jasa_simpan) ?></td>
                                            <?php endif; ?>
                                            <td class="denom-cell tanpa-overlimit"><?= ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($NASABAH_FEE_INVOICE * $trip) ?></td>
                                            <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                                <td class="denom-cell tanpa-overlimit"><?php 
                                                    if ($row['DV'] === 'YA') {
                                                        echo ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($row['HARGA_FIX']);
                                                    } else {
                                                        echo ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($NASABAH_FEE_INVOICE * $trip);
                                                    }
                                                ?></td>
                                            <?php endif; ?>
                                            <td class="denom-cell tanpa-overlimit"><?= $trip ?></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>

                                    <tr bgcolor="#edf4ed" height="30">
                                        <td style="font-size:9px" align="right" colspan="2">
                                            <b>Grand Total</b>&nbsp;&nbsp;
                                        </td>

                                        <!-- IDR Denominations -->
                                        <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                            <?php if ($columnVisibility['denom'][$denom]): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['denom'][$denom]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <!-- Coins -->
                                        <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                            <?php if ($columnVisibility['denom'][$denom]): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['denom'][$denom]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <td class="denom-cell total-cell"><b><?= number_format($summary['total_idr']) ?></b>
                                        </td>

                                        <!-- Foreign Currencies -->
                                        <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                            <?php if ($visible): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['foreign'][$currency]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <td class="denom-cell total-cell"><b><?= number_format($summary['grand_total_foreign_eq'] ?? 0) ?></b></td>
                                        <td class="denom-cell total-cell tanpa_overlimit"><b><?= number_format($summary['premi_cit']) ?></b></td>
                                        
                                        <!-- Final debug output -->
                                        <?php 
                                        echo "<script>console.log('=== FINAL TOTALS (trip_cit_rekap.php) ===');</script>";
                                        echo "<script>console.log('Grand Total Premi CIT: " . number_format($summary['premi_cit']) . "');</script>";
                                        echo "<script>console.log('Grand Total IDR: " . number_format($summary['total_idr']) . "');</script>";
                                        echo "<script>console.log('Grand Total Foreign EQ: " . number_format($summary['grand_total_foreign_eq'] ?? 0) . "');</script>";
                                        ?>
                                        <?php if ($jasa_simpan_ya): ?>
                                            <td class="denom-cell total-cell tanpa_overlimit"><b><?= number_format($premi_cis)?></b></td>
                                            <td class="denom-cell total-cell tanpa_overlimit"><b><?= number_format($summary['harga_jasa_simpan'] ?? 0) ?></b></td>
                                        <?php endif; ?>
                                        <td class="denom-cell total-cell tanpa_overlimit"><b><?php 
                                            // Check if DV = 'YA', use HARGA_FIX for TOTAL INVOICE
                                            if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                                echo number_format($all_rows[0]['HARGA_FIX']);
                                            } else {
                                                echo number_format($summary['total_invoice']);
                                            }
                                        ?></b></td>
                                        <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                            <td class="denom-cell total-cell tanpa_overlimit"><b><?php 
                                                // Check if DV = 'YA', use HARGA_FIX for TOTAL INVOICE + FOL
                                                if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                                    echo number_format($all_rows[0]['HARGA_FIX']);
                                                } else {
                                                    echo number_format($summary['total_invoice']);
                                                }
                                            ?></b></td>
                                        <?php endif; ?>
                                        <td class="denom-cell total-cell tanpa_overlimit"><b><?= number_format($summary['trip']) ?></b></td>
                                    </tr>

                                    <?php
                                else:
                                    foreach ($all_rows as $row) {
                                        $ID_HEADER = $row['ID'];
                                        $XID = $row['XID'];
                                        $KURS_TANGGAL = $row['KURS_TANGGAL'];
                                        $NASABAH_FEE_INVOICE = $row['NASABAH_FEE_INVOICE'];
                                        $ol = $row['OVER_LIMIT_PICKUP'];
                                        $fee_ol = $row['FEE_OL'];
                                        $total_fee_ol = $row['TOTAL_FEE_OL'];
                                        $trip = $row['TRIP'];

                                        // Initialize row totals
                                        $row_totals = [
                                            'denom' => [
                                                '100000' => 0,
                                                '75000' => 0,
                                                '50000' => 0,
                                                '20000' => 0,
                                                '10000' => 0,
                                                '5000' => 0,
                                                '2000' => 0,
                                                '1000' => 0,
                                                'coin_1000' => 0,
                                                'coin_500' => 0,
                                                'coin_200' => 0,
                                                'coin_100' => 0
                                            ],
                                            'foreign' => [
                                                'USD' => 0,
                                                'SGD' => 0,
                                                'EUR' => 0,
                                                'JPY' => 0,
                                                'CHF' => 0,
                                                'CNY' => 0,
                                                'AUD' => 0,
                                                'HKD' => 0,
                                                'SAR' => 0,
                                                'MYR' => 0,
                                                'GBP' => 0,
                                                'CAD' => 0,
                                                'THB' => 0,
                                                'NZD' => 0

                                            ],
                                            'total_idr' => 0,
                                            'total_foreign' => 0,
                                            'total_foreign_eq' => 0
                                        ];
                                        ?>
                                        <tr>
                                            <td style="font-size:9px" align="center"><?= $no++ ?></td>
                                            <td style="font-size:9px" align="left">
                                                &nbsp;<?= $row['NASABAH_NAMA'] ?>
                                                <!-- <br>&nbsp;<?= $row['NASABAH_LOKASI'] ?> -->
                                            </td>

                                            <?php
                                            // Get IDR denominations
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

                                                // Map to our denomination structure
                                                switch ($denom) {
                                                    case 100000:
                                                        $key = '100000';
                                                        break;
                                                    case 75000:
                                                        $key = '75000';
                                                        break;
                                                    case 50000:
                                                        $key = '50000';
                                                        break;
                                                    case 20000:
                                                        $key = '20000';
                                                        break;
                                                    case 10000:
                                                        $key = '10000';
                                                        break;
                                                    case 5000:
                                                        $key = '5000';
                                                        break;
                                                    case 2000:
                                                        $key = '2000';
                                                        break;
                                                    case 1000:
                                                        if ($lembar <= 10) {
                                                            $key = 'coin_1000';
                                                        } else {
                                                            $key = '1000';
                                                        }
                                                        break;
                                                    case 500:
                                                        $key = 'coin_500';
                                                        break;
                                                    case 200:
                                                        $key = 'coin_200';
                                                        break;
                                                    case 100:
                                                        $key = 'coin_100';
                                                        break;
                                                    default:
                                                        $key = null;
                                                }

                                                if ($key) {
                                                    $row_totals['denom'][$key] += $nominal;
                                                    $row_totals['total_idr'] += $nominal;
                                                    $summary['denom'][$key] += $nominal;
                                                    $summary['total_idr'] += $nominal;
                                                }
                                            }

                                            // Display IDR denominations
                                            foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['denom'][$denom] > 0 ? number_format($row_totals['denom'][$denom]) : '' ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach;

                                            // Display coins
                                            foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                                <?php if ($columnVisibility['denom'][$denom]): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['denom'][$denom] > 0 ? number_format($row_totals['denom'][$denom]) : '' ?>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach;

                                            // Display total IDR
                                            ?>
                                            <td class="denom-cell"><?= number_format($row_totals['total_idr']) ?></td>

                                            <?php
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

                                                // echo $q3;
                                            $sql3 = $koneksi->query($q3);

                                            while ($row3 = mysqli_fetch_array($sql3)) {
                                                $currency = $row3['VALUTA_KODE'];
                                                $total = $row3['TOTAL'];
                                                $total_eq = $row3['TOTAL_EQ'];

                                                if (isset($row_totals['foreign'][$currency])) {
                                                    $row_totals['foreign'][$currency] = $total;
                                                    $row_totals['total_foreign'] += $total;
                                                    $row_totals['total_foreign_eq'] += $total_eq;

                                                    $summary['foreign'][$currency] += $total;
                                                    $summary['total_foreign_eq'] += $total_eq;
                                                }
                                            }

                                            // Display foreign currencies
                                            foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                                <?php if ($visible): ?>
                                                    <td class="denom-cell">
                                                        <?= $row_totals['foreign'][$currency] > 0 ? number_format($row_totals['foreign'][$currency]) : '' ?>
                                                    </td>
                                                <?php endif; ?>

                                            <?php endforeach;

                                            // Calculate CIT premium and fees
                                            $premi_cit = ROUND(($row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM']) * ($row['NASABAH_PREMI_CIT'] / 100));
                                            
                                            // Debug console output
                                            $customer_name = addslashes($row['NASABAH_NAMA']);
                                            echo "<script>console.log('REKAP DEBUG - Customer: $customer_name');</script>";
                                            echo "<script>console.log('  XID: $XID');</script>";
                                            echo "<script>console.log('  IDR Total: " . number_format($row['TOTAL_IDR_SUM']) . "');</script>";
                                            echo "<script>console.log('  Foreign EQ: " . number_format($row['TOTAL_FOREIGN_EQ_SUM']) . "');</script>";
                                            echo "<script>console.log('  Total Value: " . number_format($row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM']) . "');</script>";
                                            echo "<script>console.log('  Premi Rate: " . $row['NASABAH_PREMI_CIT'] . "%');</script>";
                                            echo "<script>console.log('  Premi CIT: " . number_format($premi_cit) . "');</script>";
                                            echo "<script>console.log('  Running Total: " . number_format($summary['premi_cit'] + $premi_cit) . "');</script>";
                                            
                                            $invoice_ol = ($ol > 0 ? $fee_ol : 0) + ($NASABAH_FEE_INVOICE * $trip);
                                            $total_fee_ol_plus_invoice = $row['TOTAL_FEE_OL_PLUS_INVOICE'];
                                            $total_invoice = $row['TOTAL_INVOICE'];
                                            $grand_total_fee_ol_plus_invoice = $row['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];

                                            // Always add to summary (regardless of overlimit)
                                            $summary['premi_cit'] += $premi_cit;
                                            if ($jasa_simpan_ya) {
                                                $summary['premi_cis'] += $premi_cis;
                                                $summary['harga_jasa_simpan'] += $harga_jasa_simpan;
                                            }
                                            $summary['invoice_ol'] += $invoice_ol;


                                            // Only add overlimit-related values if there's overlimit
                                            if ($ol > 0 || $fee_ol > 0) {
                                                $summary['ol'] += $ol;
                                                $summary['fee_ol'] += ($ol > 0 ? $fee_ol : 0);
                                                $summary['total_fee_ol'] += ($ol > 0 ? $total_fee_ol : 0);
                                            }

                                              // Only need to assign once since it's the same for all rows (because of the window function)
                                            if ($summary['total_invoice'] === 0 && isset($row['TOTAL_INVOICE'])) {
                                                $summary['total_invoice'] = $row['TOTAL_INVOICE'];
                                            }
                                            
                                            ?>

                                            <td class="denom-cell"><?= number_format($row['TOTAL_FOREIGN_EQ_SUM']) ?></td>
                                            <td class="denom-cell"><?= number_format($premi_cit) ?></td>
                                            <?php if ($jasa_simpan_ya): 
                                                $premi_cis = ROUND(($row_totals['total_idr'] + $row_totals['total_foreign_eq']) * ($row['PREMI_CIS'] / 100));
                                                $harga_jasa_simpan = $row['HARGA_JASA_SIMPAN'];
                                            ?>
                                                <td class="denom-cell"><?= number_format($premi_cis) ?></td>
                                                <td class="denom-cell"><?= number_format($harga_jasa_simpan) ?></td>
                                            <?php endif; ?>
                                            <?php if ($hasOverlimit && $p_klien_id != '81'): ?>
                                            <td class="denom-cell"><b><?= $ol > 0 ? $ol : '-' ?></b></td>
                                            <!-- <td class="denom-cell"><b><?= $ol > 0 ? number_format($fee_ol) : '-' ?></b></td> -->
                                            <td class="denom-cell"><b><?= $ol > 0 ? number_format($total_fee_ol) : '-' ?></b></td>
                                            <?php endif; ?>
                                            <td class="denom-cell"><?= ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($NASABAH_FEE_INVOICE * $trip) ?></td>
                                            <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                                <td class="denom-cell"><b><?php 
                                                    if ($row['DV'] === 'YA') {
                                                        echo ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($row['HARGA_FIX']);
                                                    } else {
                                                        echo ($NASABAH_FEE_INVOICE == 0) ? '-' : number_format($total_fee_ol_plus_invoice);
                                                    }
                                                ?></b></td>
                                            <?php endif; ?>
                                            <td class="denom-cell"><?= $trip ?></td>
                                        </tr>
                                    
                                        <?php
                                    }
                                    ?>
                                    <tr bgcolor="#edf4ed" height="30">
                                        <td style="font-size:9px" align="right" colspan="2">
                                            <b>Grand Total</b>&nbsp;&nbsp;
                                        </td>

                                        <!-- IDR Denominations -->
                                        <?php foreach (['100000', '75000', '50000', '20000', '10000', '5000', '2000', '1000'] as $denom): ?>
                                            <?php if ($columnVisibility['denom'][$denom]): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['denom'][$denom]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <!-- Coins -->
                                        <?php foreach (['coin_1000', 'coin_500', 'coin_200', 'coin_100'] as $denom): ?>
                                            <?php if ($columnVisibility['denom'][$denom]): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['denom'][$denom]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <td class="denom-cell total-cell"><b><?= number_format($summary['total_idr']) ?></b>
                                        </td>

                                        <!-- Foreign Currencies -->
                                        <?php foreach ($columnVisibility['foreign'] as $currency => $visible): ?>
                                            <?php if ($visible): ?>
                                                <td class="denom-cell total-cell">
                                                    <b><?= number_format($summary['foreign'][$currency]) ?></b></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <td class="denom-cell total-cell"><b><?= number_format($summary['grand_total_foreign_eq'] ?? 0) ?></b></td>
                                        <td class="denom-cell total-cell"><b><?= number_format($summary['premi_cit']) ?></b></td>
                                        
                                        <!-- Final debug output -->
                                        <?php 
                                        echo "<script>console.log('=== FINAL TOTALS (trip_cit_rekap.php) ===');</script>";
                                        echo "<script>console.log('Grand Total Premi CIT: " . number_format($summary['premi_cit']) . "');</script>";
                                        echo "<script>console.log('Grand Total IDR: " . number_format($summary['total_idr']) . "');</script>";
                                        echo "<script>console.log('Grand Total Foreign EQ: " . number_format($summary['grand_total_foreign_eq'] ?? 0) . "');</script>";
                                        ?>
                                        <?php if ($jasa_simpan_ya): ?>
                                            <td class="denom-cell total-cell"><b><?= number_format($summary['premi_cis'] ?? 0) ?></b></td>
                                            <td class="denom-cell total-cell"><b><?= number_format($summary['harga_jasa_simpan'] ?? 0) ?></b></td>
                                        <?php endif; ?>
                                        <?php if ($hasOverlimit && $p_klien_id != '81'): ?>
                                        <td class="denom-cell total-cell"><b><?= $summary['ol'] > 0 ? $summary['ol'] : '-' ?></b></td>
                                        <!-- <td class="denom-cell total-cell"><b><?= $summary['fee_ol'] > 0 ? number_format($summary['fee_ol']) : '-' ?></b></td> -->
                                        <td class="denom-cell total-cell"><b><?= $summary['total_fee_ol'] > 0 ? number_format($summary['total_fee_ol']) : '-' ?></b></td>
                                        <?php endif; ?>
                                        <td class="denom-cell total-cell"><b><?php 
                                            // Check if DV = 'YA' or has overlimit, use HARGA_FIX for TOTAL INVOICE
                                            if (!empty($all_rows) && ($all_rows[0]['DV'] === 'YA' || $summary['ol'] > 0)) {
                                                echo number_format($all_rows[0]['HARGA_FIX']);
                                            } else {
                                                echo number_format($summary['total_invoice']);
                                            }
                                        ?></b></td>
                                        <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                            <td class="denom-cell total-cell"><b><?php 
                                                // Check if DV = 'YA', use HARGA_FIX for TOTAL INVOICE + FOL (sama seperti data row)
                                                if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                                    echo number_format($all_rows[0]['HARGA_FIX']);
                                                } else {
                                                    echo number_format($summary['grand_total_fee_ol_plus_invoice']);
                                                }
                                            ?></b></td>
                                        <?php endif; ?>
                                        <td class="denom-cell total-cell"><b><?= number_format($summary['trip']) ?></b></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr align="center">
                        <td width="35%" style="padding-top:5px; padding-bottom:2px;"></td>
                        <td width="30%" style="padding-top:5px; padding-bottom:2px;"></td>
                        <td width="35%" style="padding-top:5px; padding-bottom:2px;"></td>
                    </tr>
                    <tr align="center">
                        <td width="35%">Dibuat Oleh</td>
                        <td width="30%"></td><br><br>
                        <td width="35%">
                            Jakarta, <?= tgl_indo(date('Y-m-d')) ?><br>
                            Diperiksa Oleh
                        </td>
                    </tr>
                    <tr align="center" class="signature-table">
                        <td style="padding-top:20px; padding-bottom:2px;"><br><br>
                            <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIBUAT_OLEH'") ?></b><br>
                            <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIBUAT_OLEH'") ?>
                        </td>
                        <td style="padding-top:20px; padding-bottom:2px;"></td>
                        <td style="padding-top:20px; padding-bottom:2px;"><br><br><br><br><br>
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
</div>

    <script>

function print_view() {
        window.print();
    }


    function updateDateRange() {
        try {
            const bulanElement = document.querySelector('[name="p_bulan"]');
            const tahunElement = document.querySelector('[name="p_tahun"]');
            
            // Check if elements exist before accessing their values
            if (!bulanElement || !tahunElement) {
                console.warn('Bulan atau tahun element tidak ditemukan');
                return;
            }
            
            const bulan = bulanElement.value;
            const tahun = tahunElement.value;
            
            if (!bulan || !tahun) {
                console.warn('Bulan atau tahun tidak valid');
                return;
            }
            
            const firstDay = new Date(tahun, bulan-1, 1);
            const lastDay = new Date(tahun, bulan, 0);
            
            if (isNaN(firstDay.getTime())) {
                throw new Error('Tanggal awal tidak valid');
            }
            
            const tglAwalElement = document.getElementById('p_tgl_awal');
            const tglAkhirElement = document.getElementById('p_tgl_akhir');
            
            if (tglAwalElement) {
                tglAwalElement.value = formatDate(firstDay);
            }
            if (tglAkhirElement) {
                tglAkhirElement.value = formatDate(lastDay);
            }
            
        } catch (error) {
            console.error('Error updating date range:', error);
        }
    }

    function formatDate(date) {
        try {
            if (!(date instanceof Date) || isNaN(date.getTime())) {
                throw new Error('Invalid date object');
            }
            
            const pad = num => num.toString().padStart(2, '0');
            return [
                date.getFullYear(),
                pad(date.getMonth() + 1),
                pad(date.getDate())
            ].join('-');
            
        } catch (error) {
            console.error('Date formatting error:', error);
            return '0000-00-00';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        try {
            // Only call updateDateRange if the required elements exist
            if (document.querySelector('[name="p_bulan"]') && document.querySelector('[name="p_tahun"]')) {
                updateDateRange();
            }
            
            $(".cs").chosen({
                no_results_text: "Data tidak ditemukan",
                width: "20%",
                search_contains: true
            });
            
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('print') === 'yes') {
                setTimeout(() => {
                    window.print();
                    setTimeout(() => window.close(), 300);
                }, 500);
            }
            
        } catch (error) {
            console.error('Initialization error:', error);
        }
    });

    function getSelectedText() {
        const select = document.getElementById("p_klien");
        if (select) {
            document.getElementById("p_klien_text").innerText = select.options[select.selectedIndex].text;
        }
    }

    function refresh() {
        window.location.reload();
    }

    function print_all_branches() {
        var p_klien = document.getElementsByName('p_klien')[0].value;
        var p_tgl_awal = document.getElementsByName('p_tgl_awal')[0].value;
        var p_tgl_akhir = document.getElementsByName('p_tgl_akhir')[0].value;
        var p_lokasi = document.getElementById('p_lokasi_hidden').value;
        
        if (!p_klien || p_klien === '.:Pilih:.') {
            alert('Silakan pilih klien terlebih dahulu');
            return;
        }
        
        var url = 'trip_cit_print_all_branches.php?p_klien=' + encodeURIComponent(p_klien) + 
                  '&p_tgl_awal=' + encodeURIComponent(p_tgl_awal) + 
                  '&p_tgl_akhir=' + encodeURIComponent(p_tgl_akhir) + 
                  '&p_lokasi=' + encodeURIComponent(p_lokasi);
        window.open(url, '_blank');
    }

    function updateLokasiHidden() {
        const select = document.getElementById('p_lokasi');
        const hidden = document.getElementById('p_lokasi_hidden');
        if (select && hidden) {
            const selected = Array.from(select.selectedOptions).map(option => option.value).filter(val => val !== '');
            hidden.value = selected.join(',');
        }
    }

    // Update hidden field when location selection changes
    document.addEventListener('DOMContentLoaded', function() {
        const lokasiSelect = document.getElementById('p_lokasi');
        if (lokasiSelect) {
            lokasiSelect.addEventListener('change', updateLokasiHidden);
            updateLokasiHidden(); // Initialize
        }
    });

    function getSelectedText() {
        var select = document.getElementById("p_klien");
        var selectedText = select.options[select.selectedIndex].text;
        document.getElementById("p_klien_text").innerText = selectedText;
    }

    $(".cs").chosen({
        no_results_text: "Data tidak ditemukan",
        width: "20%"
    });

    getSelectedText();
    </script>
</body>

</html>