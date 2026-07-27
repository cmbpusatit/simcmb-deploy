<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Function to calculate Over-Limit (OL) fee multiplier
function hitungOL($total_nominal) {
    if ($total_nominal <= 25000000000) {
        return 0; // No over-limit fee
    } else {
        return ceil(($total_nominal - 25000000000) / 500000000);
    }
}

$p_klien = '';
if (isset($_REQUEST['p_klien'])) {
    $p_klien = $_REQUEST['p_klien'];
}

if ($p_klien != '') {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
} else {
    // Default to a value if not provided to avoid SQL errors
    $p_klien_id = null;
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

$p_bulan = date('m');
if (isset($_REQUEST['p_bulan'])) {
    $p_bulan = $_REQUEST['p_bulan'];
}

$p_tahun = date('Y');
if (isset($_REQUEST['p_tahun'])) {
    $p_tahun = $_REQUEST['p_tahun'];
}

// Calculate date range based on selected month/year
$p_tgl_awal = date('Y-m-d', strtotime($p_tahun . '-' . $p_bulan . '-01'));
$p_tgl_akhir = date('Y-m-t', strtotime($p_tahun . '-' . $p_bulan . '-01'));

if (!isset($_REQUEST['p_tgl_awal']) && isset($_REQUEST['p_tgl_akhir'])) {
    $p_tgl_awal = $_REQUEST['p_tgl_awal'];
    $p_tgl_akhir = $_REQUEST['p_tgl_akhir'];
}

$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");
$nama_klien_display = $data_nasabah['NAMA'] ?? 'Semua Klien';
$lokasi_klien_display = $data_nasabah['LOKASI'] ?? 'Semua Lokasi';

// SQL query - same as trip_cit_rekap.php
$sql_main_query = "WITH nasabah_header AS ( 
    SELECT x.ID AS ID_HEADER, CONCAT('HEADER_', x.ID, '_', x.ID) AS ID, x.NAMA, x.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
    FROM db_cit.master_nasabah_header x WHERE x.ID = $p_klien_id
    UNION ALL 
    SELECT x.ID AS ID_HEADER, CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID, y.NAMA, y.LOKASI, x.PREMI_CIS, x.JASA_SIMPAN, x.HARGA_JASA_SIMPAN, x.HARGA_FIX, x.DV 
    FROM db_cit.master_nasabah_header x JOIN db_cit.master_nasabah_detail y ON x.ID = y.ID_HEADER WHERE x.ID = $p_klien_id $lokasi_condition
), 
trip_data_extended AS ( 
    SELECT 
        b.ID AS XID, b.NAMA AS B_NAMA, b.LOKASI AS B_LOKASI, b.ID_HEADER, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, b.HARGA_FIX, b.DV, 
        COUNT(DISTINCT a.ID) AS TRIP_COUNT, 
        COALESCE(SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END), 0) AS TOTAL_IDR, 
        COALESCE(SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal( d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah' ) ELSE 0 END), 0) AS TOTAL_FOREIGN_EQ, 
        COALESCE(MAX(a.NASABAH_FEE_OL), 0) AS NASABAH_FEE_OL, 
        COALESCE(MAX(a.NASABAH_FEE_INVOICE), b.HARGA_FIX) AS NASABAH_FEE_INVOICE, 
        MAX(a.NASABAH_PREMI_CIT) AS NASABAH_PREMI_CIT 
    FROM nasabah_header b 
    LEFT JOIN db_cit.trip_cit_header a ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID AND a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir' 
    LEFT JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER 
    GROUP BY b.ID, b.NAMA, b.LOKASI, b.ID_HEADER, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, b.HARGA_FIX, b.DV 
), 
summary_data AS ( 
    SELECT 
        MAX(a.ID_HEADER) AS ID, a.B_NAMA AS NASABAH_NAMA, MAX(a.B_LOKASI) AS NASABAH_LOKASI, 
        MAX(a.NASABAH_PREMI_CIT) AS NASABAH_PREMI_CIT, MAX(a.NASABAH_FEE_OL) AS NASABAH_FEE_OL, 
        MAX(a.NASABAH_FEE_INVOICE) AS NASABAH_FEE_INVOICE, MAX(a.PREMI_CIS) AS PREMI_CIS, 
        MAX(a.JASA_SIMPAN) AS JASA_SIMPAN, MAX(a.HARGA_JASA_SIMPAN) AS HARGA_JASA_SIMPAN, 
        MAX(a.HARGA_FIX) AS HARGA_FIX, MAX(a.DV) AS DV, 
        SUM(a.TRIP_COUNT) AS TRIP, 
        MAX(a.XID) AS XID, 
        SUM(a.TOTAL_IDR) AS TOTAL_IDR_SUM, 
        SUM(a.TOTAL_FOREIGN_EQ) AS TOTAL_FOREIGN_EQ_SUM, 
        SUM(CASE WHEN (a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP, 
        SUM(a.TOTAL_IDR + a.TOTAL_FOREIGN_EQ) AS GRAND_TOTAL_SUM 
    FROM trip_data_extended a 
    GROUP BY a.B_NAMA
    -- FILTER UTAMA: Hanya munculkan nasabah yang jumlah TRIP-nya di atas 0
    HAVING SUM(a.TRIP_COUNT) > 0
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
ORDER BY s.NASABAH_NAMA;
";

// echo $sql_main_query;

// Execute the final query
$sql_result = ($p_klien_id) ? $koneksi->query($sql_main_query) : false;
$data_exists = ($sql_result && $sql_result->num_rows > 0);
?>

<!DOCTYPE html>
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
            .report-table td:nth-child(1) { width: 3% !important; }
            .report-table td:nth-child(2) { width: 25% !important; }
            .report-table td:nth-child(3),
            .report-table td:nth-child(4),
            .report-table td:nth-child(5),
            .report-table td:nth-child(6) { width: 17% !important; }
        }
</style>
</head>

<body bgcolor="#FFFFFF" text="#000000">
    <table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
        <tr>
            <td style="padding-top:10px;">
                <table width="720" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td align="center" style="font:bold; font-size:14px;">REKAPITULASI CASH IN TRANSIT</td>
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
                    <input type="hidden" name="p_lokasi" id="p_lokasi_hidden" value="<?= $p_lokasi ?>">
                    <input type="hidden" name="p_tgl_awal" id="p_tgl_awal" value="<?= $p_tgl_awal ?>">
                    <input type="hidden" name="p_tgl_akhir" id="p_tgl_akhir" value="<?= $p_tgl_akhir ?>">
                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td width="5%" align="left">Klien</td>
                            <td width="2%" align="left">:</td>
                            <td width="80%" align="left">
                                <span class="printed" id="p_klien_text"><?= $nama_klien_display ?></span>
                                <select name="p_klien" id="p_klien" class="noprint cs" onchange="this.form.submit()">
                                    <option value="">.:Pilih:.</option>
                                    <?php
                                    $q_klien = "WITH nasabah AS (
                                        SELECT 
                                            1 URUT,
                                            a.ID,
                                            a.NAMA ,
                                            CONCAT('HEADER', '##', a.ID) VAL
                                        FROM 
                                            db_cit.master_nasabah_header a
                                        UNION ALL
                                        SELECT 
                                            2 URUT,
                                            a.ID,
                                            a.NAMA ,
                                            CONCAT('DETAIL', '##', a.ID, '##', a.ID) VAL
                                        FROM 
                                            db_cit.master_nasabah_detail a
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
                                    $sql_klien = mysqli_query($koneksi, $q_klien);
                                    while ($row_klien = mysqli_fetch_array($sql_klien)) {
                                    ?>
                                        <option value="<?php echo $row_klien['VAL'] ?>" <?php echo ($p_klien == $row_klien['VAL'] ? 'selected' : '') ?>><?php echo $row_klien['NAMA'] ?></option>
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
                                <select name="p_bulan" class="noprint" onchange="updateDateRange(); this.form.submit()">
                                    <?php
                                    $q_bulan = "SELECT 
                                        kode,
                                        nama
                                        FROM 
                                        adm_system
                                        WHERE 
                                        kategori = 'BULAN'
                                        ORDER BY 
                                        kode asc";
                                    $sql_bulan = mysqli_query($koneksi, $q_bulan);
                                    while ($row_bulan = mysqli_fetch_array($sql_bulan)) {
                                    ?>
                                        <option value="<?php echo $row_bulan['kode'] ?>" <?php echo ($p_bulan == $row_bulan['kode'] ? 'selected' : '') ?>><?php echo $row_bulan['nama'] ?></option>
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
                <table class="noprint">
                    <tr>
                        <td rowspan="2" valign="top">*)</td>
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
                                <td width="*" rowspan="2" style="font-size:9px">Total Rupiah (IDR)</td>
                                <?php 
                                // Check if customer has JASA_SIMPAN = 'YA'
                                $check_jasa_simpan = "SELECT JASA_SIMPAN FROM db_cit.master_nasabah_header WHERE ID = '$p_klien_id'";
                                $result_jasa = mysqli_query($koneksi, $check_jasa_simpan);
                                $jasa_simpan_data = mysqli_fetch_assoc($result_jasa);
                                $jasa_simpan_ya = ($jasa_simpan_data['JASA_SIMPAN'] ?? 'TIDAK') == 'YA';
                                
                                if (!$jasa_simpan_ya): ?>
                                    <td width="*" rowspan="2" style="font-size:9px">Total Uang Asing</td>
                                <?php endif; ?>
                                <td width="*" rowspan="2" style="font-size:9px">PREMI CIT <?php 
                                // Get PREMI_CIT from query result (will be set after query execution)
                                echo '<span id="premi-cit-header">0,0050%</span>';
                                ?></td>
                                <?php if ($jasa_simpan_ya): ?>
                                    <td width="*" rowspan="2" style="font-size:9px">PREMI CIS 0,0003%</td>
                                <?php endif; ?>
                                <td width="*" rowspan="2" style="font-size:9px">Total Trip</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($data_exists) {
                                $no = 1;
                                $grand_total_idr = 0;
                                $grand_total_foreign_eq = 0;
                                $grand_total_premi_cit = 0;
                                $grand_total_premi_cis = 0;
                                $grand_total_trip = 0;
                                
                                // Get PREMI_CIT from first row for header
                                $premi_cit_from_query = null;
                                $temp_result = $koneksi->query($sql_main_query);
                                if ($temp_row = $temp_result->fetch_assoc()) {
                                    $premi_cit_from_query = $temp_row['NASABAH_PREMI_CIT'];
                                    $premi_display = str_replace('.', ',', number_format($premi_cit_from_query, 4)) . '%';
                                    echo "<script>document.getElementById('premi-cit-header').innerHTML = '$premi_display';</script>";
                                }
                                
                                // Reset result for main loop
                                $sql_result = $koneksi->query($sql_main_query);

                                while ($row = mysqli_fetch_assoc($sql_result)) {
                                    $XID = $row['XID'];
                                    $KURS_TANGGAL = $row['KURS_TANGGAL'];
                                    
                                    // Calculate individual row totals using query data
                                    $total_value = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
                                    $premi_cit = ROUND($total_value * ($row['NASABAH_PREMI_CIT'] / 100));
                                    $total_trip = $row['TRIP'];

                                    // Debug console output
                                    echo "<script>console.log('PREMI DEBUG - Customer: " . addslashes($row['NASABAH_NAMA']) . "');</script>";
                                    echo "<script>console.log('  XID: $XID');</script>";
                                    echo "<script>console.log('  IDR Total: " . number_format($row['TOTAL_IDR_SUM']) . "');</script>";
                                    echo "<script>console.log('  Foreign EQ: " . number_format($row['TOTAL_FOREIGN_EQ_SUM']) . "');</script>";
                                    echo "<script>console.log('  Total Value: " . number_format($total_value) . "');</script>";
                                    echo "<script>console.log('  Premi Rate: " . $row['NASABAH_PREMI_CIT'] . "%');</script>";
                                    echo "<script>console.log('  Premi CIT: " . number_format($premi_cit) . "');</script>";
                                    echo "<script>console.log('  Running Total: " . number_format($grand_total_premi_cit + $premi_cit) . "');</script>";

                                    $grand_total_idr += $row['TOTAL_IDR_SUM'];
                                    $grand_total_foreign_eq += $row['TOTAL_FOREIGN_EQ_SUM'];
                                    $grand_total_premi_cit += $premi_cit;
                                    $grand_total_trip += $total_trip;
                                    
                                    // Calculate PREMI CIS if JASA_SIMPAN = 'YA'
                                    if ($jasa_simpan_ya) {
                                        $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                        $grand_total_premi_cis += $premi_cis;
                                    }
                            ?>
                                    <tr>
                                        <td style="font-size:9px" align="center"><?= $no++ ?></td>
                                        <td style="font-size:9px" align="left">
                                            &nbsp;<?= $row['NASABAH_NAMA'] ?>
                                            <br>&nbsp;<?= $row['NASABAH_LOKASI'] ?>
                                        </td>
                                        <td class="denom-cell" align="right"><?= number_format($row['TOTAL_IDR_SUM']) ?></td>
                                        <?php if (!$jasa_simpan_ya): ?>
                                            <td class="denom-cell" align="right"><?= number_format($row['TOTAL_FOREIGN_EQ_SUM']) ?></td>
                                        <?php endif; ?>
                                        <td class="denom-cell" align="right"><?= number_format($premi_cit) ?></td>
                                        <?php if ($jasa_simpan_ya): 
                                            $premi_cis = ROUND($total_value * ($row['PREMI_CIS'] / 100));
                                        ?>
                                            <td class="denom-cell" align="right"><?= number_format($premi_cis) ?></td>
                                        <?php endif; ?>
                                        <td class="denom-cell" align="right"><?= number_format($total_trip) ?></td>
                                    </tr>
                                <?php
                                }
                                
                                // Final debug output
                                echo "<script>console.log('=== FINAL TOTALS (trip_cit_rekap_premi.php) ===');</script>";
                                echo "<script>console.log('Grand Total Premi CIT: " . number_format($grand_total_premi_cit) . "');</script>";
                                echo "<script>console.log('Grand Total IDR: " . number_format($grand_total_idr) . "');</script>";
                                echo "<script>console.log('Grand Total Foreign EQ: " . number_format($grand_total_foreign_eq) . "');</script>";
                                ?>
                                <tr bgcolor="#edf4ed" height="30">
                                    <td style="font-size:9px" align="right" colspan="2">
                                        <b>Grand Total</b>&nbsp;&nbsp;
                                    </td>
                                    <td class="denom-cell total-cell" align="right"><b><?= number_format($grand_total_idr) ?></b></td>
                                    <?php if (!$jasa_simpan_ya): ?>
                                        <td class="denom-cell total-cell" align="right"><b><?= number_format($grand_total_foreign_eq) ?></b></td>
                                    <?php endif; ?>
                                    <td class="denom-cell total-cell" align="right"><b><?= number_format($grand_total_premi_cit) ?></b></td>
                                    <?php if ($jasa_simpan_ya): ?>
                                        <td class="denom-cell total-cell" align="right"><b><?= number_format($grand_total_premi_cis) ?></b></td>
                                    <?php endif; ?>
                                    <td class="denom-cell total-cell" align="right"><b><?= number_format($grand_total_trip) ?></b></td>
                                </tr>
                            <?php
                            } else {
                                echo '<tr>
                                        <td colspan=6 style="font-size:12px;padding:5px" align="center">
                                        Tidak ada data
                                        </td>
                                    </tr>';
                            }
                            ?>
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
                        <td width="30%"></td>
                        <td width="35%">
                            Jakarta, <?= tgl_indo(date('Y-m-d')) ?><br>
                            Diperiksa Oleh
                        </td>
                    </tr>
                    <tr align="center" class="signature-table">
                        <td style="padding-top:20px; padding-bottom:2px;"><br><br><br><br><br>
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

    <script>
        function updateDateRange() {
    var bulan = document.getElementsByName("p_bulan")[0].value;
    var tahun = document.getElementsByName("p_tahun")[0].value;
    var awal = tahun + "-" + bulan.padStart(2, "0") + "-01";
    
    // Create a Date object for the last day of that month
    var akhirDate = new Date(tahun, bulan, 0);
    var akhir = tahun + "-" + bulan.padStart(2, "0") + "-" + akhirDate.getDate();
    
    document.getElementById("p_tgl_awal").value = awal;
    document.getElementById("p_tgl_akhir").value = akhir;
}


        function getSelectedText() {
            var select = document.getElementById("p_klien");
            var selectedText = select.options[select.selectedIndex].text;
            document.getElementById("p_klien_text").innerText = selectedText;
        }

        function newWindow(mypage, myname, w, h, features) {
            var winl = (screen.width - w) / 2;
            var wint = (screen.height - h) / 2;
            if (winl < 0) winl = 0;
            if (wint < 0) wint = 0;
            var settings = 'height=' + h + ',';
            settings += 'width=' + w + ',';
            settings += 'top=' + wint + ',';
            settings += 'left=' + winl + ',';
            settings += features;
            win = window.open(mypage, myname, settings);
            win.window.focus();
        }

        function refresh() {
            var currentURL = window.location.href;
            document.location.href = currentURL;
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

        function print_view() {
            window.print();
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