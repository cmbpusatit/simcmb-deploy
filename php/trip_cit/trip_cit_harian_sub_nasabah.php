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

$p_jenis = $_REQUEST['p_jenis'] ?? 'All';

if ($p_klien != '') {
    $ex_klien = explode('##', $p_klien);
    $p_klien_type = $ex_klien[0];
    $p_klien_id = $ex_klien[1];
} else {
    $p_klien_id = 81; // Default value
}

$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m-01');
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-d');

$data_nasabah = GetValue2024("db_cit.master_nasabah_v a", "a.*", "a.VAL = '$p_klien'");

// Generate array tanggal
$date_range = [];
$current_date = $p_tgl_awal;
while ($current_date <= $p_tgl_akhir) {
    $date_range[] = $current_date;
    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
}

// Query untuk mendapatkan data sub nasabah
$q = "
WITH nasabah_header AS (
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) AS ID,
        x.NAMA,
        x.LOKASI,
        x.PREMI_CIS,
        x.JASA_SIMPAN,
        x.HARGA_JASA_SIMPAN,
        x.HARGA_FIX,
        x.DV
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
        x.HARGA_JASA_SIMPAN,
        x.HARGA_FIX,
        x.DV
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
        a.TANGGAL,
        b.ID_HEADER,
        b.PREMI_CIS,
        b.JASA_SIMPAN,
        b.HARGA_JASA_SIMPAN,
        b.HARGA_FIX,
        b.DV,
        CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
        COUNT(DISTINCT a.ID) AS TRIP_COUNT,
        SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) AS TOTAL_IDR,
        SUM(CASE
            WHEN d.VALUTA_KODE != 'IDR' THEN
                d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(
                    d.VALUTA_KODE,
                    CASE
                        WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL)
                        ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL)
                    END,
                    'tengah'
                )
            ELSE 0
        END) AS TOTAL_FOREIGN_EQ,
        (SUM(CASE WHEN d.VALUTA_KODE = 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR ELSE 0 END) +
        SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM * d.TOTAL_LEMBAR * db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END)
        ) AS GRAND_TOTAL
    FROM db_cit.trip_cit_header a
    JOIN nasabah_header b ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) = b.ID
    JOIN db_cit.trip_cit_detail d ON a.ID = d.ID_HEADER
    WHERE a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
        " . ($p_jenis != 'All' ? "AND a.JENIS_ID = '$p_jenis'" : "") . "
    GROUP BY
        a.ID, a.NASABAH_NAMA, a.NASABAH_LOKASI, a.NASABAH_PREMI_CIT,
        a.NASABAH_FEE_OL, a.NASABAH_FEE_INVOICE, a.KURS_TANGGAL, a.TANGGAL,
        b.ID_HEADER, b.PREMI_CIS, b.JASA_SIMPAN, b.HARGA_JASA_SIMPAN, b.HARGA_FIX, b.DV, a.NASABAH_TYPE, a.NASABAH_ID
),
summary_data AS (
    SELECT
        MAX(a.ID_HEADER) AS ID,
        a.NASABAH_NAMA,
        a.TANGGAL,
        MAX(a.NASABAH_LOKASI) AS NASABAH_LOKASI,
        MAX(a.NASABAH_PREMI_CIT) AS NASABAH_PREMI_CIT,
        MAX(a.NASABAH_FEE_OL) AS NASABAH_FEE_OL,
        MAX(a.NASABAH_FEE_INVOICE) AS NASABAH_FEE_INVOICE,
        MAX(a.KURS_TANGGAL) AS KURS_TANGGAL,
        MAX(a.PREMI_CIS) AS PREMI_CIS,
        MAX(a.JASA_SIMPAN) AS JASA_SIMPAN,
        MAX(a.HARGA_JASA_SIMPAN) AS HARGA_JASA_SIMPAN,
        MAX(a.HARGA_FIX) AS HARGA_FIX,
        MAX(a.DV) AS DV,
        SUM(a.TRIP_COUNT) AS TRIP,
        MAX(a.XID) AS XID,
        SUM(a.TOTAL_IDR) AS TOTAL_IDR_SUM,
        SUM(a.TOTAL_FOREIGN_EQ) AS TOTAL_FOREIGN_EQ_SUM,
        SUM(CASE WHEN a.GRAND_TOTAL > 25000000000 THEN CEILING((a.GRAND_TOTAL - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP,
        SUM(a.GRAND_TOTAL) AS GRAND_TOTAL_SUM
    FROM trip_data_extended a
    GROUP BY a.NASABAH_NAMA, a.TANGGAL
)
SELECT
    s.*,
    (s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) AS TOTAL_FEE_OL,
    (s.TRIP * s.NASABAH_FEE_INVOICE) AS INVOICE,
    ((s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) + (s.TRIP * s.NASABAH_FEE_INVOICE)) AS TOTAL_FEE_OL_PLUS_INVOICE,
    CASE WHEN s.JASA_SIMPAN = 'YA' THEN s.HARGA_JASA_SIMPAN ELSE 0 END AS BIAYA_JASA_SIMPAN,
    SUM(s.TRIP * s.NASABAH_FEE_INVOICE) OVER() AS TOTAL_INVOICE,
    SUM((s.OVER_LIMIT_PICKUP * s.NASABAH_FEE_OL) + (s.TRIP * s.NASABAH_FEE_INVOICE)) OVER() AS GRAND_TOTAL_FEE_OL_PLUS_INVOICE,
    SUM(s.TOTAL_FOREIGN_EQ_SUM) OVER() AS GRAND_TOTAL_FOREIGN_EQ
FROM summary_data s
ORDER BY s.NASABAH_NAMA, s.TANGGAL";

$sql = $koneksi->query($q);
$data = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $total_amount = $row['TOTAL_IDR_SUM'] + $row['TOTAL_FOREIGN_EQ_SUM'];
        $data[$row['TANGGAL']][$row['NASABAH_NAMA']] = $total_amount;
    }
}

// Get unique nasabah and dates
$nasabah_list = [];
foreach ($data as $date => $nasabah_data) {
    foreach ($nasabah_data as $nasabah => $amount) {
        if (!in_array($nasabah, $nasabah_list)) {
            $nasabah_list[] = $nasabah;
        }
    }
}
sort($nasabah_list);
$ctn = count($nasabah_list);

// Hitung totals
$daily_totals = [];
$nasabah_totals = [];
$grand_total = 0;

foreach ($date_range as $date) {
    $daily_totals[$date] = 0;
    foreach ($nasabah_list as $nasabah) {
        $amount = $data[$date][$nasabah] ?? 0;
        $daily_totals[$date] += $amount;
        
        if (!isset($nasabah_totals[$nasabah])) {
            $nasabah_totals[$nasabah] = 0;
        }
        $nasabah_totals[$nasabah] += $amount;
        $grand_total += $amount;
    }
}

// Handle export to Excel
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="rekap_harian_sub_nasabah_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo "<table border='1'>";
    echo "<tr><th colspan='" . (count($nasabah_list) + 2) . "'>REKAP HARIAN TRIP CIT SUB NASABAH</th></tr>";
    echo "<tr><th colspan='" . (count($nasabah_list) + 2) . "'>PT. CAKRAWALA MITRA BERSAMA</th></tr>";
    echo "<tr><th colspan='" . (count($nasabah_list) + 2) . "'>Periode: " . tgl_indo($p_tgl_awal) . " s.d " . tgl_indo($p_tgl_akhir) . "</th></tr>";
    echo "<tr><td></td></tr>";
    
    // Header
    echo "<tr>";
    echo "<th>Tanggal</th>";
    foreach ($nasabah_list as $nasabah) {
        echo "<th>" . htmlspecialchars($nasabah) . "</th>";
    }
    echo "<th>Total</th>";
    echo "</tr>";
    
    // Data rows
    foreach ($date_range as $date) {
        echo "<tr>";
        echo "<td>" . date('d/m/Y', strtotime($date)) . "</td>";
        foreach ($nasabah_list as $nasabah) {
            $amount = $data[$date][$nasabah] ?? 0;
            echo "<td>" . ($amount > 0 ? number_format($amount, 0, ',', '.') : '-') . "</td>";
        }
        echo "<td>" . number_format($daily_totals[$date], 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    
    // Total row
    echo "<tr>";
    echo "<th>TOTAL</th>";
    foreach ($nasabah_list as $nasabah) {
        echo "<th>" . number_format($nasabah_totals[$nasabah], 0, ',', '.') . "</th>";
    }
    echo "<th>" . number_format($grand_total, 0, ',', '.') . "</th>";
    echo "</tr>";
    
    echo "</table>";
    exit;
}
?>
<html lang="id">
<head>
    <title>Rekap Harian Trip CIT Sub Nasabah</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <style>
        .grand-total-row td { font-weight: bold; background-color: #d1d1d1; }
        .printed { display: none; }
        .row-highlight { background-color: #f0f8ff !important; }
        .col-highlight { background-color: #e6f3ff !important; }
        .cell-highlight { background-color: #d4edda !important; }
        @media print {
            .noprint { display: none !important; }
            .printed { display: inline !important; }
            body { font-size: 10px; }
            .row-highlight, .col-highlight, .cell-highlight { background-color: transparent !important; }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dataTable = document.querySelector('table[border="1"]');
            if (!dataTable) return;
            
            const cells = dataTable.querySelectorAll('tbody td');
            
            cells.forEach(cell => {
                cell.addEventListener('mouseenter', function() {
                    const row = this.parentNode;
                    const cellIndex = this.cellIndex;
                    
                    Array.from(row.cells).forEach(c => c.classList.add('row-highlight'));
                    
                    const rows = dataTable.querySelectorAll('tr');
                    rows.forEach(r => {
                        if (r.cells[cellIndex] && !r.classList.contains('grand-total-row')) {
                            r.cells[cellIndex].classList.add('col-highlight');
                        }
                    });
                    
                    this.classList.add('cell-highlight');
                });
                
                cell.addEventListener('mouseleave', function() {
                    dataTable.querySelectorAll('.row-highlight, .col-highlight, .cell-highlight').forEach(c => {
                        c.classList.remove('row-highlight', 'col-highlight', 'cell-highlight');
                    });
                });
            });
        });
    </script>
</head>

<body bgcolor="#FFFFFF" text="#000000">
<table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
    <tr>
        <td style="padding-top:10px;">
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center" style="font:bold; font-size:14px;">REKAP HARIAN TRIP CIT SUB NASABAH</td>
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
                        <td width="5%" align="left">Jenis</td>
                        <td width="2%" align="left">:</td>
                        <td width="80%" align="left">
                            <select name="p_jenis" class="noprint" onchange="this.form.submit()">
                                <option value="All" <?= $p_jenis == 'All' ? 'selected' : '' ?>>All</option>
                                <?php
                                $sql_jenis = $koneksi->query("SELECT ID, NAMA FROM db_cit.master_jenis ORDER BY NAMA");
                                while($row_jenis = $sql_jenis->fetch_assoc()) {
                                    $selected = $p_jenis == $row_jenis['ID'] ? 'selected' : '';
                                    echo "<option value='{$row_jenis['ID']}' $selected>{$row_jenis['NAMA']}</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td width="5%" align="left">Klien</td>
                        <td width="2%" align="left">:</td>
                        <td width="80%" align="left">
                            <span class="printed"><?php 
                                if (!empty($p_klien)) {
                                    echo $data_nasabah['NAMA'] ?? '';
                                }
                            ?></span>
                            <select name="p_klien" class="noprint" onchange="this.form.submit()">
                                <option>.:Pilih:.</option>
                                <?php
                                $q_nasabah = "SELECT 
                                    a.ID,
                                    a.NAMA,
                                    CONCAT('HEADER', '##', a.ID) VAL
                                FROM db_cit.master_nasabah_header a
                                ORDER BY a.NAMA";
                                $sql_nasabah = mysqli_query($koneksi, $q_nasabah);
                                while ($row_nasabah = mysqli_fetch_array($sql_nasabah)) {
                                ?>
                                    <option value="<?php echo $row_nasabah['VAL'] ?>" <?php echo ($p_klien == $row_nasabah['VAL'] ? 'selected' : '') ?>><?php echo $row_nasabah['NAMA'] ?></option>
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
                            <input type="date" name="p_tgl_awal" class="noprint" value="<?= $p_tgl_awal ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_awal) ?></span>
                            S.D
                            <input type="date" name="p_tgl_akhir" class="noprint" value="<?= $p_tgl_akhir ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_akhir) ?></span>
                            <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH"/>
                            <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT"/>
                            <input type="button" name="p_export" class="noprint" onclick="export_excel()" value="EXPORT EXCEL"/>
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
                        <th>Tanggal</th>
                        <?php foreach ($nasabah_list as $nasabah) { ?>
                            <th><?= $nasabah ?></th>
                        <?php } ?>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($date_range as $date) { ?>
                    <tr>
                        <td align="center"><?= date('d/m/Y', strtotime($date)) ?></td>
                        <?php foreach ($nasabah_list as $nasabah) {
                            $amount = $data[$date][$nasabah] ?? 0;
                        ?>
                            <td align="right"><?= $amount > 0 ? number_format($amount, 0, ',', '.') : '-' ?></td>
                        <?php } ?>
                        <td align="right"><strong><?= number_format($daily_totals[$date], 0, ',', '.') ?></strong></td>
                    </tr>
                    <?php } ?>
                    
                    <tr class="grand-total-row">
                        <td align="center"><strong>TOTAL</strong></td>
                        <?php foreach ($nasabah_list as $nasabah) { ?>
                            <td align="right"><strong><?= number_format($nasabah_totals[$nasabah], 0, ',', '.') ?></strong></td>
                        <?php } ?>
                        <td align="right"><strong><?= number_format($grand_total, 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <?php } else { ?>
            <p align="center">Tidak ada data untuk periode yang dipilih.</p>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
</table>

<script>
    function export_excel() {
        const params = new URLSearchParams();
        params.set('p_tgl_awal', '<?= $p_tgl_awal ?>');
        params.set('p_tgl_akhir', '<?= $p_tgl_akhir ?>');
        params.set('p_klien', '<?= $p_klien ?>');
        params.set('p_jenis', '<?= $p_jenis ?>');
        params.set('export', 'excel');
        window.location.href = 'trip_cit_harian_sub_nasabah.php?' + params.toString();
    }

    function refresh() {
        const params = new URLSearchParams();
        params.set('p_tgl_awal', '<?= $p_tgl_awal ?>');
        params.set('p_tgl_akhir', '<?= $p_tgl_akhir ?>');
        params.set('p_klien', '<?= $p_klien ?>');
        params.set('p_jenis', '<?= $p_jenis ?>');
        window.location.href = 'trip_cit_harian_sub_nasabah.php?' + params.toString();
    }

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
</script>
</body>
</html>