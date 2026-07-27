<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Function hitungOL is no longer needed as the calculation is now in the SQL query.
// The new SQL query correctly calculates the over-limit value.
// function hitungOL($r18) {
//     if ($r18 < 1) {
//         return 0;
//     } elseif ($r18 <= 25000000000) {
//         return 0;
//     } else {
//         return ceil(($r18 - 25000000000) / 500000000);
//     }
// }

$p_klien = '';
if (isset($_REQUEST['p_klien'])) {
    $p_klien = $_REQUEST['p_klien'];
}

if ($p_klien != '') {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
}

$p_lokasi = '';
if (isset($_REQUEST['p_lokasi'])) {
    $p_lokasi = $_REQUEST['p_lokasi'];
}

$p_bulan = date('m');
if (isset($_REQUEST['p_bulan'])) {
    $p_bulan = $_REQUEST['p_bulan'];
}

$p_tahun = date('Y');
if (isset($_REQUEST['p_tahun'])) {
    $p_tahun = $_REQUEST['p_tahun'];
}

$p_tgl_awal = date('Y-m-d', strtotime($p_tahun.'-'.$p_bulan.'-01'));
$p_tgl_akhir = date('Y-m-t', strtotime($p_tahun.'-'.$p_bulan.'-01'));

if (isset($_REQUEST['p_tgl_awal']) && isset($_REQUEST['p_tgl_akhir'])) {
    $p_tgl_awal = $_REQUEST['p_tgl_awal'];
    $p_tgl_akhir = $_REQUEST['p_tgl_akhir'];
}

$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");
?>
<html lang="id">
<head>
    <title>Laporan CIT Global Count</title>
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
                <table width="720" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td align="center" style="font:bold; font-size:14px;">LAPORAN CASH IN TRANSIT (GLOBAL COUNT)</td>
                    </tr>
                    <tr>
                        <td align="center" style="letter-spacing:2px; font:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding-top:10px; padding-bottom:5px;">
                <form name="form-rekap" action="" method="get">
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
                                <span class="printed"><?= $data_nasabah['LOKASI'] ?? '' ?></span>
                                <span class="noprint"><?= $data_nasabah['LOKASI'] ?? '' ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td align="left">Periode</td>
                            <td align="left">:</td>
                            <td align="left">
                                <select name="p_bulan" class="noprint" onchange="updateDateRange(); this.form.submit()">
                                    <?php
                                    $q = "SELECT 
                                            kode,
                                            nama
                                            FROM 
                                            adm_system
                                            WHERE 
                                            kategori = 'BULAN'
                                            ORDER BY 
                                            kode asc";
                                    $sql = mysqli_query($koneksi, $q);
                                    while ($row = mysqli_fetch_array($sql)) {
                                        ?>
                                        <option value="<?php echo $row['kode'] ?>" <?php echo ($p_bulan == $row['kode'] ? 'selected' : '') ?>><?php echo $row['nama'] ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <span class="printed"><?= getBulanSingkat($p_bulan) ?></span>
                                <select name="p_tahun" class="noprint" onchange="updateDateRange(); this.form.submit()">
                                    <?php
                                    $tahun_ini = date('Y');
                                    for ($i = $tahun_ini - 4; $i <= $tahun_ini; $i++) {
                                        ?>
                                        <option value="<?php echo $i ?>" <?php echo ($p_tahun == $i ? 'selected' : '') ?>>
                                            <?php echo $i ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <span class="printed"><?= $p_tahun ?></span>
                                <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH" />
                                <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT" />
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
        </tr>
        <tr>
            <td>
                <div class="table-container">
                    <table class="report-table" width="100%" align="center" border="1" cellspacing="0" cellpadding="0">
                        <thead>
                            <?php 
                            // Check if any customer has JASA_SIMPAN = 'YA'
                            $check_jasa_simpan = "SELECT COUNT(*) as count FROM db_cit.master_nasabah_header WHERE ID = '$p_klien_id' AND JASA_SIMPAN = 'YA'";
                            $result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
                            $jasa_simpan_ya = mysqli_fetch_assoc($result_jasa)['count'] > 0;
                            
                            // Get PREMI_CIT for header display
                            $premi_cit_header = '0,0050%'; // default
                            $check_premi = "SELECT PREMI_CIT FROM db_cit.master_nasabah_header WHERE ID = '$p_klien_id'";
                            $result_premi = mysqli_query($koneksi, $check_premi);
                            if ($premi_row = mysqli_fetch_assoc($result_premi)) {
                                $premi_cit_header = str_replace('.', ',', number_format($premi_row['PREMI_CIT'], 4)) . '%';
                            }
                            ?>
                            <tr align="center" bgcolor="#edf4ed" height="10">
                                <td width="4%" rowspan="2" style="font-size:9px">No.</td>
                                <td width="*" rowspan="2" style="font-size:9px">URAIAN</td>
                                <td width="12%" rowspan="2" style="font-size:9px">ASURANSI CIT <?= $premi_cit_header ?></td></td>
                                <?php if ($jasa_simpan_ya): ?>
                                    <td width="12%" rowspan="2" style="font-size:9px">PREMI CIS 0,0003%</td>
                                    <td width="12%" rowspan="2" style="font-size:9px">HARGA JASA SIMPAN</td>
                                <?php endif; ?>
                                <?php if ($p_klien_id != '81'): ?>
                                <td colspan="2" style="font-size:9px">OVER LIMIT</td>
                                <?php endif; ?>
                                <td width="12%" rowspan="2" style="font-size:9px">TOTAL INVOICE</td>
                                <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                    <td width="12%" rowspan="2" style="font-size:9px">TOTAL INVOICE + FOL</td>
                                <?php endif; ?>
                                <td width="12%" rowspan="2" style="font-size:9px">TOTAL HARGA</td>
                                <td width="8%" rowspan="2" style="font-size:9px">TRIP</td>
                            </tr>
                            <?php if ($p_klien_id != '81'): ?>
                            <tr align="center" bgcolor="#edf4ed">
                                <td width="10%" style="font-size:9px">a = > 25,000,000,000</td>
                                <td width="10%" style="font-size:9px">TOTAL FEE OVER LIMIT<br>b = a * 25,000</td>
                            </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php
                            $sql_main_query = "WITH nasabah_header AS ( 
    SELECT x.ID AS ID_HEADER, CONCAT('HEADER_', x.ID, '_', x.ID) AS ID, x.NAMA, x.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
    FROM db_cit.master_nasabah_header x WHERE x.ID = '$p_klien_id' 
    UNION ALL 
    SELECT x.ID AS ID_HEADER, CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID, y.NAMA, y.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
    FROM db_cit.master_nasabah_header x JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER WHERE x.ID = '$p_klien_id' 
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
    SUM(CASE WHEN s.DV = 'YA' THEN s.HARGA_FIX ELSE (s.TRIP * s.NASABAH_FEE_INVOICE) END) OVER() AS TOTAL_INVOICE, 
    SUM(CASE WHEN s.DV = 'YA' THEN (s.HARGA_FIX + (s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL)) ELSE ((s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) + (s.TRIP * s.NASABAH_FEE_INVOICE)) END) OVER() AS GRAND_TOTAL_FEE_OL_PLUS_INVOICE, 
    SUM(s.TOTAL_FOREIGN_EQ_SUM) OVER() AS GRAND_TOTAL_FOREIGN_EQ, 
    ROUND(((s.TOTAL_IDR_SUM + s.TOTAL_FOREIGN_EQ_SUM) * (COALESCE(s.NASABAH_PREMI_CIT, 0) / 100)), 0) AS PREMI_CIT, 
    SUM(ROUND(((s.TOTAL_IDR_SUM + s.TOTAL_FOREIGN_EQ_SUM) * (COALESCE(s.NASABAH_PREMI_CIT, 0) / 100)), 0)) OVER() AS TOTAL_PREMI_CIT 
FROM summary_data s 
ORDER BY s.NASABAH_NAMA;
                            ";

                            // echo $sql_main_query;

                            $sql = $koneksi->query($sql_main_query);
                            $ctn = mysqli_num_rows($sql);

                            if ($ctn == 0) :
                                echo '<tr>
                                    <td colspan=9 style="font-size:12px;padding:5px" align="center">
                                    Tidak ada data
                                    </td>
                                </tr>';
                            else :
                                $no = 1;
                                $total_grand_premi_cit = 0; // Initialize to calculate in PHP
                                $firstRow = mysqli_fetch_array($sql);
                                $total_grand_total_invoice_plus_fol = $firstRow['GRAND_TOTAL_FEE_OL_PLUS_INVOICE'];
                                $total_grand_invoice = $firstRow['TOTAL_INVOICE'];

                                // Collect all rows to check DV status
                                $all_rows = [];
                                mysqli_data_seek($sql, 0);
                                while ($temp_row = mysqli_fetch_array($sql)) {
                                    $all_rows[] = $temp_row;
                                }

                                // Reset the cursor to the beginning
                                mysqli_data_seek($sql, 0);

                                while ($row = mysqli_fetch_array($sql)) {
                                    $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                    $premi_cit = ROUND($total_value * ($row['NASABAH_PREMI_CIT'] / 100));
                                    $ol = $row['OVER_LIMIT_PICKUP'];
                                    $fee_ol = $row['TOTAL_FEE_OL'];
                                    $invoice_ol = $row['INVOICE'];
                                    $total_invoice_plus_fol = $row['TOTAL_FEE_OL_PLUS_INVOICE'];
                                    $trip = $row['TRIP'];
                                    
                                    // Add to grand total
                                    $total_grand_premi_cit += $premi_cit;
                                    
                                    // Calculate PREMI CIS and HARGA JASA SIMPAN for jasa_simpan customers
                                    if ($jasa_simpan_ya) {
                                        $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                        $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                        $harga_jasa_simpan = $row['HARGA_JASA_SIMPAN'] * $row['TRIP'];
                                        $harga_jasa_pickup = $premi_cit + $premi_cis + $harga_jasa_simpan + $invoice_ol;
                                    } else {
                                        $harga_jasa_pickup = $premi_cit + $total_invoice_plus_fol;
                                    }
                                    ?>
                                    <tr>
                                        <td style="font-size:9px" align="center"><?= $no++ ?></td>
                                        <td style="font-size:9px" align="left">
                                            &nbsp;<?= $row['NASABAH_NAMA'] ?>
                                            <br>&nbsp;<?= $row['NASABAH_LOKASI'] ?>
                                        </td>
                                        <td class="denom-cell"><?= number_format($premi_cit) ?></td>
                                        <?php if ($jasa_simpan_ya): ?>
                                            <td class="denom-cell"><?= number_format($premi_cis) ?></td>
                                            <td class="denom-cell"><?= number_format($harga_jasa_simpan) ?></td>
                                        <?php endif; ?>
                                        <?php if ($p_klien_id != '81'): ?>
                                        <td class="denom-cell"><?= number_format($ol) ?></td>
                                        <td class="denom-cell"><?= number_format($fee_ol) ?></td>
                                        <?php endif; ?>
                                        <td class="denom-cell"><?= $row['DV'] == 'YA' ? '-' : number_format($invoice_ol) ?></td>
                                        <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                            <td class="denom-cell"><?= $row['DV'] == 'YA' ? '-' : number_format($total_invoice_plus_fol) ?></td>
                                        <?php endif; ?>
                                        <td class="denom-cell"><?= $row['DV'] == 'YA' ? '-' : number_format($harga_jasa_pickup) ?></td>
                                        <td class="denom-cell"><?= $trip ?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tr bgcolor="#edf4ed" height="30">
                                    <td style="font-size:9px" align="right" colspan="2">
                                        <b>Grand Total</b>&nbsp;&nbsp;
                                    </td>
                                    
                                    <td class="denom-cell total-cell"><b><?= number_format($total_grand_premi_cit) ?></b></td>
                                    <?php if ($jasa_simpan_ya): 
                                        // Calculate grand totals for PREMI CIS and HARGA JASA SIMPAN
                                        mysqli_data_seek($sql, 0);
                                        $total_grand_premi_cis = 0;
                                        $total_grand_harga_jasa_simpan = 0;
                                        $total_grand_trip = 0;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                            $total_grand_premi_cis += ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                            $total_grand_harga_jasa_simpan += $row['HARGA_JASA_SIMPAN'] * $row['TRIP'];
                                            $total_grand_trip += $row['TRIP'];
                                        }
                                    ?>
                                        <td class="denom-cell total-cell"><b><?= number_format($total_grand_premi_cis) ?></b></td>
                                        <td class="denom-cell total-cell"><b><?= number_format($total_grand_harga_jasa_simpan) ?></b></td>
                                    <?php endif; ?>
                                    <?php if ($p_klien_id != '81'): ?>
                                    <td class="denom-cell total-cell"><b>
                                        <?php
                                        // Recalculate total OL
                                        mysqli_data_seek($sql, 0);
                                        $total_grand_ol = 0;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $total_grand_ol += $row['OVER_LIMIT_PICKUP'];
                                        }
                                        echo number_format($total_grand_ol);
                                        ?>
                                    </b></td>
                                    <td class="denom-cell total-cell"><b>
                                        <?php
                                        // Recalculate total fee OL
                                        mysqli_data_seek($sql, 0);
                                        $total_grand_fee_ol = 0;
                                        while ($row = mysqli_fetch_array($sql)) {
                                            $total_grand_fee_ol += $row['TOTAL_FEE_OL'];
                                        }
                                        echo number_format($total_grand_fee_ol);
                                        ?>
                                    </b></td>
                                    <?php endif; ?>
                                    <td class="denom-cell total-cell"><b><?php 
                                        // Check if DV = 'YA', use HARGA_FIX for TOTAL INVOICE
                                        if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                            echo number_format($all_rows[0]['HARGA_FIX']);
                                        } else {
                                            echo number_format($total_grand_invoice);
                                        }
                                    ?></b></td>
                                    <?php if (!$jasa_simpan_ya && $p_klien_id != '81'): ?>
                                        <td class="denom-cell total-cell"><b><?php 
                                            // Check if DV = 'YA', use HARGA_FIX + total fee OL for TOTAL INVOICE + FOL
                                            if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                                // Calculate total fee OL
                                                mysqli_data_seek($sql, 0);
                                                $total_grand_fee_ol = 0;
                                                while ($row = mysqli_fetch_array($sql)) {
                                                    $total_grand_fee_ol += $row['TOTAL_FEE_OL'];
                                                }
                                                echo number_format($all_rows[0]['HARGA_FIX'] + $total_grand_fee_ol);
                                            } else {
                                                echo number_format($total_grand_total_invoice_plus_fol);
                                            }
                                        ?></b></td>
                                    <?php endif; ?>
                                    <td class="denom-cell total-cell yellow-bg"><b><?php
                                        // For DV = 'YA': grand_total_premi_cit + HARGA_FIX
                                        if (!empty($all_rows) && $all_rows[0]['DV'] === 'YA') {
                                            $invoice_plus_asuransi_cit = $total_grand_premi_cit + $all_rows[0]['HARGA_FIX'];
                                            echo '<script>console.log("INVOICE+ASURANSI (DV=YA): grand_total_premi_cit=' . $total_grand_premi_cit . ' + HARGA_FIX=' . $all_rows[0]['HARGA_FIX'] . ' = ' . $invoice_plus_asuransi_cit . '");</script>';
                                            echo number_format($invoice_plus_asuransi_cit);
                                        } else {
                                            // Calculate grand total HARGA JASA PICKUP using same logic as row calculation
                                            mysqli_data_seek($sql, 0);
                                            $total_grand_harga_jasa_pickup = 0;
                                            while ($row = mysqli_fetch_array($sql)) {
                                                $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                                $premi_cit = ROUND($total_value * ($row['NASABAH_PREMI_CIT'] / 100));
                                                $total_invoice_plus_fol = $row['TOTAL_FEE_OL_PLUS_INVOICE'];
                                                $invoice_ol = $row['INVOICE'];
                                                
                                                if ($jasa_simpan_ya) {
                                                    $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                                    $harga_jasa_simpan = $row['HARGA_JASA_SIMPAN'] * $row['TRIP'];
                                                    $total_grand_harga_jasa_pickup += $premi_cit + $premi_cis + $harga_jasa_simpan + $invoice_ol;
                                                } else {
                                                    $total_grand_harga_jasa_pickup += $premi_cit + $total_invoice_plus_fol;
                                                }
                                            }
                                            echo number_format($total_grand_harga_jasa_pickup);
                                        }
                                    ?></b></td>
                                    <td class="denom-cell total-cell"><b>
                                        <?php
                                        if (!$jasa_simpan_ya) {
                                            // Recalculate total trip for non-jasa_simpan customers
                                            mysqli_data_seek($sql, 0);
                                            $total_grand_trip = 0;
                                            while ($row = mysqli_fetch_array($sql)) {
                                                $total_grand_trip += $row['TRIP'];
                                            }
                                        }
                                        echo number_format($total_grand_trip);
                                        ?>
                                    </b></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0" class="signature-table">
                    <tr align="center" class="signature-row">
                        <td width="33%">Dibuat Oleh</td>
                        <td width="33%">Diperiksa Oleh</td>
                        <td width="34%">
                            Jakarta, <?= tgl_indo(date('Y-m-d')) ?><br>
                            Mengetahui
                        </td>
                    </tr></b>
                    <tr class="signature-space-row">
                        <td class="signature-box">&nbsp;</td>
                        <td class="signature-box">&nbsp;</td>
                        <td class="signature-box">&nbsp;</td>
                    </tr>
                    <tr align="center" class="signature-name">
                        <td><br><br><br><br><br><br><br>
                            <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIBUAT_OLEH'") ?></b><br>
                            <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIBUAT_OLEH'") ?>
                        </td>
                        <td><br><br><br><br><br><br><br>
                            <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'DIPERIKSA_OLEH'") ?></b><br>
                            <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'DIPERIKSA_OLEH'") ?>
                        </td>
                        <td><br><br><br><br><br><br><br>
                            <b><?= GetValue("db_cit.report_parameter", "NAMA", "KODE = 'MENGETAHUI_REPORT'") ?></b><br>
                            <?= GetValue("db_cit.report_parameter", "KETERANGAN", "KODE = 'MENGETAHUI_REPORT'") ?>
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
        function print_view() {
            window.print();
        }

        function updateDateRange() {
            var bulan = document.querySelector('[name="p_bulan"]').value;
            var tahun = document.querySelector('[name="p_tahun"]').value;
            
            var firstDay = new Date(tahun, bulan-1, 1);
            var lastDay = new Date(tahun, bulan, 0);
            
            var formattedFirstDay = formatDate(firstDay);
            var formattedLastDay = formatDate(lastDay);
            
            document.getElementById('p_tgl_awal').value = formattedFirstDay;
            document.getElementById('p_tgl_akhir').value = formattedLastDay;
        }

        function formatDate(date) {
            var d = new Date(date),
                month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2) 
                month = '0' + month;
            if (day.length < 2) 
                day = '0' + day;

            return [year, month, day].join('-');
        }

        function getSelectedText() {
            var select = document.getElementById("p_klien");
            var selectedText = select.options[select.selectedIndex].text;
            document.getElementById("p_klien_text").innerText = selectedText;
        }

        function refresh() {
            window.location.reload();
        }

        document.addEventListener('DOMContentLoaded', function() {
             updateDateRange();
        });

        $(".cs").chosen({
            no_results_text: "Data tidak ditemukan",
            width: "20%"
        });

        getSelectedText();
    </script>
</body>
</html>