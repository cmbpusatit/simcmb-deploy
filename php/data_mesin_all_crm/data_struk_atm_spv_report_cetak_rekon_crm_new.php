<?php
// PHP Configuration and setup
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Open DB
// Assuming OpenDb() establishes the connection in $koneksi
OpenDb();

// --- Input Sanitization and Defaults ---
$cabang = isset($_REQUEST["cabang"]) ? $_REQUEST["cabang"] : "cmb_surabaya";

// Default tanggal_isi = yesterday (from DB)
// Note: It's usually faster to calculate D-1 in PHP if possible, but keeping DB query for robustness.
$default_tanggal_isi = GetValue("dual", "DATE_ADD(CURDATE(), INTERVAL -1 DAY)", "1=1");
$tanggal_isi = isset($_REQUEST["tanggal_isi"]) ? $_REQUEST["tanggal_isi"] : $default_tanggal_isi;

// Pagination variables are unused in the data fetching logic but kept for future use.
$varbaris = isset($_REQUEST["varbaris"]) ? (int)$_REQUEST["varbaris"] : 0;
$page = isset($_REQUEST["page"]) ? (int)$_REQUEST["page"] : 0;

// --- Get db2 and vendor for selected cabang ---
$cabang_esc = mysqli_real_escape_string($koneksi, $cabang);
$db2 = GetValue("data_cabang", "db_2", "db='" . $cabang_esc . "'");
$vendor = GetValue("data_cabang", "vendor", "db='" . $cabang_esc . "'");

// Sanitize inputs for SQL
$tanggal_isi_esc = mysqli_real_escape_string($koneksi, $tanggal_isi);
$vendor_esc = mysqli_real_escape_string($koneksi, $vendor);
$db2_esc = mysqli_real_escape_string($koneksi, $db2);

// vendor filter
$add_vendor = '';
if (in_array($db2, ['cmb_surabaya', 'cmb_jaksel', 'cmb_jatinegara'])) {
    // The vendor filter using UDF remains a performance bottleneck, but is kept if mandatory.
    // It's applied as an external condition to the final result set.
    $add_vendor = " AND {$db2_esc}.get_vendor(cpc.id_atm) = '{$vendor_esc}'";
}

// --- Main optimized query (using $db2_esc for safety) ---
$sql = "
SELECT
    cpc_id,
    id_atm,
    MAX(id_proses) AS id_proses,
    MAX(lokasi) AS lokasi,
    MAX(realisasi_tanggal) AS realisasi_tanggal,
    MAX(tanggal_ej) AS tanggal_ej,
    MAX(return_tanggal) AS return_tanggal,
    SUM(return_50) AS return_50,
    SUM(return_100) AS return_100,
    SUM(return_all) AS return_all,
    SUM(return_admin_50) AS return_admin_50,
    SUM(return_admin_100) AS return_admin_100,
    MAX(return_admin_source_count) AS return_admin_source_count,
    MAX(isi_waktu_sebelumnya) AS isi_waktu_sebelumnya,
    SUM(begining_cash_50) AS begining_cash_50,
    SUM(begining_cash_100) AS begining_cash_100,
    SUM(begining_cash_all) AS begining_cash_all,
    MAX(setoran_nominal) AS setoran_nominal,
    MAX(penarikan_nominal) AS penarikan_nominal,
    MAX(remark) AS remark,
    MAX(remarknya) AS remarknya,
    COUNT(*) AS row_count_for_mesin
FROM
    (
        SELECT
            cpc.id AS cpc_id,
            cpc.id_atm,
            b.id_proses,
            dm.lokasi,
            cpc.realisasi_tanggal,
            b.tanggal_ej,
            cpc.return_tanggal,
            cpc.return_50,
            cpc.return_100,
            cpc.return_all,
            COALESCE(bc.return_admin_50, 0) AS return_admin_50,
            COALESCE(bc.return_admin_100, 0) AS return_admin_100,
            bc.admin_row_count AS return_admin_source_count,
            prev.isi_waktu_sebelumnya,
            COALESCE(prev.begining_cash_50, 0) AS begining_cash_50,
            COALESCE(prev.begining_cash_100, 0) AS begining_cash_100,
            COALESCE(prev.begining_cash_all, 0) AS begining_cash_all,
            b.setoran_nominal,
            b.penarikan_nominal,
            b.remark,
            r.remark AS remarknya
        FROM
            (
                SELECT
                    MIN(t.id) AS id,
                    t.id_atm,
                    MIN(t.realisasi_tanggal) AS realisasi_tanggal,
                    MIN(t.return_tanggal) AS return_tanggal,
                    SUM(CASE WHEN t.denom = 50000 THEN t.return_denom_value ELSE 0 END) AS return_50,
                    SUM(CASE WHEN t.denom = 100000 THEN t.return_denom_value ELSE 0 END) AS return_100,
                    SUM(t.return_denom_value) AS return_all
                FROM
                    (
                        SELECT
                            id,
                            TRIM(id_atm) AS id_atm,
                            realisasi_tanggal,
                            return_tanggal,
                            denom,
                            (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) * denom AS return_denom_value
                        FROM
                            {$db2_esc}.data_schedule_daily_v_2022
                        WHERE
                            realisasi_tanggal = '{$tanggal_isi_esc}'
                            AND id_atm LIKE 'S1R%'
                    ) t
                GROUP BY
                    t.id_atm
            ) cpc
        LEFT JOIN
            (
                SELECT
                    REPLACE(REPLACE(TRIM(id_atm), ' ', ''), ' ', '') AS id_atm_clean,
                    tanggal_ej,
                    MAX(id_proses) AS id_proses,
                    MAX(setoran_nominal) AS setoran_nominal,
                    MAX(penarikan_nominal) AS penarikan_nominal,
                    MAX(remark) AS remark
                FROM
                    cmb_admin2.data_struk_atm_ej_recon_crm
                WHERE
                    tanggal_ej = '{$tanggal_isi_esc}'
                GROUP BY
                    id_atm_clean,
                    tanggal_ej
            ) b ON REPLACE(REPLACE(cpc.id_atm, ' ', ''), ' ', '') = b.id_atm_clean
            AND b.tanggal_ej = cpc.realisasi_tanggal
        LEFT JOIN
            (
                SELECT
                    TRIM(id_atm) AS id_atm,
                    SUBSTRING_INDEX(GROUP_CONCAT(lokasi ORDER BY id DESC), ',', 1) AS lokasi
                FROM
                    {$db2_esc}.data_mesin
                GROUP BY
                    TRIM(id_atm)
            ) dm ON dm.id_atm = cpc.id_atm
        LEFT JOIN
            (
    SELECT
        t.id_atm,
        t.billcount_50 * 50000 AS return_admin_50,
        t.billcount_100 * 100000 AS return_admin_100,
        1 AS admin_row_count
    FROM
        {$db2_esc}.data_schedule_daily_return_cpc_v t
    INNER JOIN (
        SELECT
            TRIM(id_atm) AS id_atm,
            MAX(id) AS max_id
        FROM
            {$db2_esc}.data_schedule_daily_return_cpc_v
        WHERE
            realisasi_tanggal = '{$tanggal_isi_esc}'
        GROUP BY
            TRIM(id_atm)
    ) AS max_t ON TRIM(t.id_atm) = max_t.id_atm AND t.id = max_t.max_id
    WHERE
        t.realisasi_tanggal = '{$tanggal_isi_esc}'
) bc ON bc.id_atm = cpc.id_atm
        LEFT JOIN
            (
                SELECT
                    curr.id_atm,
                    prev_date.realisasi_tanggal AS isi_waktu_sebelumnya,
                    SUM(IF(prev_cash.denom = 50000, prev_cash.isi_jumlah, 0)) AS begining_cash_50,
                    SUM(IF(prev_cash.denom = 100000, prev_cash.isi_jumlah, 0)) AS begining_cash_100,
                    SUM(prev_cash.isi_jumlah) AS begining_cash_all
                FROM
                    (
                        SELECT
                            TRIM(id_atm) AS id_atm,
                            MAX(realisasi_tanggal) AS realisasi_tanggal
                        FROM
                            {$db2_esc}.data_schedule_daily
                        WHERE
                            realisasi_tanggal < '{$tanggal_isi_esc}'
                        GROUP BY
                            TRIM(id_atm)
                    ) prev_date
                INNER JOIN
                    (
                        SELECT DISTINCT
                            TRIM(id_atm) AS id_atm
                        FROM
                            {$db2_esc}.data_schedule_daily_v_2022
                        WHERE
                            realisasi_tanggal = '{$tanggal_isi_esc}'
                            AND id_atm LIKE 'S1R%'
                    ) curr ON prev_date.id_atm = curr.id_atm
                LEFT JOIN
                    {$db2_esc}.data_schedule_daily_v_2022 prev_cash ON prev_cash.id_atm = prev_date.id_atm
                    AND prev_cash.realisasi_tanggal = prev_date.realisasi_tanggal
                GROUP BY
                    curr.id_atm,
                    prev_date.realisasi_tanggal
            ) prev ON prev.id_atm = cpc.id_atm
        LEFT JOIN
            (
                -- r subquery - Diperbarui untuk mengambil HANYA remark dari ID terbesar
                SELECT
                    t.id_hdr,
                    t.remark
                FROM
                    cmb_admin2.remark_lap_ej t
                INNER JOIN (
                    -- Cari ID remark terbesar (terbaru) untuk setiap id_hdr
                    SELECT
                        id_hdr,
                        MAX(id) AS max_id
                    FROM
                        cmb_admin2.remark_lap_ej
                    WHERE
                    vendor = '{$vendor_esc}'
                    AND type = 'CRM'
                GROUP BY
                id_hdr
        ) AS max_t ON t.id_hdr = max_t.id_hdr AND t.id = max_t.max_id
    ) r ON r.id_hdr = cpc.id
        WHERE
            1 = 1
            {$add_vendor}
    ) AS final_data
GROUP BY
    id_atm
ORDER BY
    -- Urutkan yang memiliki nilai id_proses (NULLS LAST) terlebih dahulu
    CASE WHEN MAX(id_proses) IS NULL THEN 1 ELSE 0 END ASC,
    -- Kemudian urutkan berdasarkan id_atm (atau kolom lain)
    id_atm;
";

// echo $sql;

// Execute the main query
$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die("SQL Error: " . mysqli_error($koneksi) . "<br>Query was: " . $sql);
}

// Collect rows into array
$data_rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);

// --- Pre-fetch BRM and Transaction counts in bulk (Optimized using CASE) ---
$atm_ids = array_column($data_rows, 'id_atm');
$brm_counts = [];
$gagal_counts = [];

if (!empty($atm_ids)) {
    // Only fetch from aktivitas_mesin once
    $atm_ids_escaped = array_map(function($id) use ($koneksi) {
        return "'" . mysqli_real_escape_string($koneksi, trim($id)) . "'";
    }, $atm_ids);
    $atm_ids_str = implode(',', $atm_ids_escaped);

    $activity_sql = "
        SELECT
            TRIM(id_mesin) AS id_mesin,
            SUM(CASE WHEN aktivitas LIKE '%BRM%' THEN 1 ELSE 0 END) AS brm_count,
            SUM(CASE WHEN aktivitas LIKE '%MAAF,%' THEN 1 ELSE 0 END) AS gagal_count
        FROM aktivitas_mesin
        WHERE
            TRIM(id_mesin) IN ({$atm_ids_str})
            AND tanggal_isi LIKE '%{$tanggal_isi_esc}%'
            AND (aktivitas LIKE '%BRM%' OR aktivitas LIKE '%MAAF,%')
        GROUP BY TRIM(id_mesin)";

    $activity_result = mysqli_query($koneksi, $activity_sql);

    if ($activity_result) {
        while ($r = mysqli_fetch_assoc($activity_result)) {
            $trimmed_id = trim($r['id_mesin']);
            $brm_counts[$trimmed_id] = (int)$r['brm_count'];
            $gagal_counts[$trimmed_id] = (int)$r['gagal_count'];
        }
        mysqli_free_result($activity_result);
    }
}

// --- Calculation (PHP Logic) ---
// Initialize sums
$sum_remaining_ej = $sum_pengisian_50 = $sum_pengisian_100 = $sum_pengisian_all = 0;
$sum_return_50 = $sum_return_100 = $sum_return_all = $sum_return_admin_50 = 0;
$sum_return_admin_100 = $sum_return_admin_all = $sum_return_final = $sum_return_final_bc = 0;

foreach ($data_rows as $i => $row) {
    // Cast numeric fields safely
    $begining_cash_all = (int)$row['begining_cash_all'];
    $setoran_nominal = (int)$row['setoran_nominal'];
    $penarikan_nominal = (int)$row['penarikan_nominal'];
    $return_all = (int)$row['return_all'];
    $return_admin_50 = (int)$row['return_admin_50'];
    $return_admin_100 = (int)$row['return_admin_100'];

    // Calculations
    $data_rows[$i]['return_admin_all'] = $return_admin_50 + $return_admin_100;
    $atm_id_trim = trim($row['id_atm']);

    // Calculate Remaining EJ
    if (empty($row['id_proses']) || ($begining_cash_all <= 0 && $setoran_nominal <= 0)) {
        $data_rows[$i]['remaining_ej'] = 0;
    } else {
        $data_rows[$i]['remaining_ej'] = ($begining_cash_all + $setoran_nominal) - $penarikan_nominal;
    }

    $remaining_ej = $data_rows[$i]['remaining_ej'];

    // pre-fetched BRM/gagal
    $data_rows[$i]['brm_count'] = isset($brm_counts[$atm_id_trim]) ? $brm_counts[$atm_id_trim] : 0;
    $data_rows[$i]['gagal_count'] = isset($gagal_counts[$atm_id_trim]) ? $gagal_counts[$atm_id_trim] : 0;

    // Sum totals
    $sum_remaining_ej += $remaining_ej;
    $sum_pengisian_50 += (int)$row['begining_cash_50'];
    $sum_pengisian_100 += (int)$row['begining_cash_100'];
    $sum_pengisian_all += $begining_cash_all;
    $sum_return_50 += (int)$row['return_50'];
    $sum_return_100 += (int)$row['return_100'];
    $sum_return_all += $return_all;
    $sum_return_admin_50 += $return_admin_50;
    $sum_return_admin_100 += $return_admin_100;
    $sum_return_admin_all += $data_rows[$i]['return_admin_all'];
    $sum_return_final_bc += ($return_all - $data_rows[$i]['return_admin_all']);
    $sum_return_final += ($return_all - $remaining_ej);

    // row highlight for missing EJ/Recon
    $data_rows[$i]['color'] = empty($row['id_proses']) ? 'pink' : '';
}

// --- Fetch Branch List ---
$branch_options = '';
$add_sql_branch = "";

if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1032) {
    $dbnyaa = GetValue_New($koneksi, "adm_user", "db_cabang", "username='" . mysqli_real_escape_string($koneksi, $_SESSION['login']) . "'");
    if (!empty($dbnyaa)) {
        $add_sql_branch = " AND db_2='" . mysqli_real_escape_string($koneksi, $dbnyaa) . "'";
    }
}
$sql_cabang = "SELECT db, nama_cabang FROM data_cabang WHERE status_rbc='Y' {$add_sql_branch} ORDER BY db";
$result_cabang = mysqli_query($koneksi, $sql_cabang);
if ($result_cabang) {
    while ($row_cabang = mysqli_fetch_array($result_cabang)) {
        $selected = (function_exists('StringIsSelected') && StringIsSelected($row_cabang['db'], $cabang)) ? 'selected' : '';
        $branch_options .= '<option value="' . htmlspecialchars($row_cabang['db']) . '" ' . $selected . '>' . htmlspecialchars($row_cabang['nama_cabang']) . '</option>';
    }
    mysqli_free_result($result_cabang);
} else {
    $branch_options = '<option value="">Error fetching branches</option>';
}

CloseDb(); // close main connection

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rekon EJ CRM</title>
    <link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">
    <script language="javascript" src="../../script/script/tooltips.js"></script>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
    <meta name="ProgId" content="Excel.Sheet">
    <meta name="Generator" content="Microsoft Excel 11">

    <script language="javascript">
        function report() {
            var tgl_awal = document.getElementById("tgl_awal").value;
            var tgl_akhir = document.getElementById("tgl_akhir").value;
            document.location.href = "sb_donasi_progress_cetak.php?tgl_awal=" + tgl_awal + "&tgl_akhir=" + tgl_akhir;
        }

        function refresh() {
            document.location.href = "data_struk_atm_spv_report_cetak_rekon_crm_new.php?tanggal_isi=<?php echo urlencode($tanggal_isi) ?>&cabang=<?php echo urlencode($cabang) ?>";
        }

        function detil_ej(id_atm) {
            // Assuming this function is correctly defined elsewhere and works with the id_proses as id_atm
            newWindow("../data_struk_atm_spv/data_struk_atm_penarikan_report_cetak.php?id_proses=" + id_atm, "TambahPegawai", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
        }

        function detil_crm(id_proses, tgl) {
            newWindow("detail_crm.php?id_proses=" + id_proses + "&tgl_upload=" + tgl, "TambahPegawai", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
        }

        function edit_remark(p_vendor, p_id) {
            newWindow("edit_remark.php?p_vendor=" + p_vendor + "&p_id_hdr=" + p_id, "TambahPegawai3", "800", "400", "resizable=1,scrollbars=1,status=0,toolbar=0")
        }
    </script>
</head>
<body>
    <table align="center" border="0" width="98%" cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="2" align="right">
                <a href="cetak_report_rekon_crm.php?tanggal_isi=<?php echo urlencode($tanggal_isi) ?>&cabang=<?php echo urlencode($cabang) ?>"
                    target="_blank"><img src="../images/ico/excel.png" border="0" />Cetak (.xls)</a>
                <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0" />Cetak</a>
                <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16"
                        border="0" />Tutup</a>
            </td>
        </tr>
    </table>

    <table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">
        <?php include("../common/inc_header.php"); ?>
        <tr>
            <td align="left" valign="top">
                <center>
                    <font size="4"><strong>LAPORAN REKONSILIASI EJ CRM</strong></font>
                    <br>
                    <form id="form1" name="form1" enctype="multipart/form-data" method="post"
                        action="data_struk_atm_spv_report_cetak_rekon_crm_new.php">
                        <table width="100%">
                            <tr>
                                <td width="30%"><strong>TANGGAL PENGISIAN</strong></td>
                                <td width="70%" colspan="2">
                                    <input type="date" id="tanggal_isi" name="tanggal_isi" value='<?php echo htmlspecialchars($tanggal_isi) ?>'>
                                </td>
                            </tr>
                            <tr>
                                <td width="30%"><strong>CABANG</strong></td>
                                <td width="70%" colspan="2">
                                    <select required="" name="cabang" id="cabang" onchange="this.form.submit()">
                                        <option value="" <?php echo StringIsSelected('', $cabang); ?>>--Pilih--</option>
                                        <?php echo $branch_options; ?>
                                    </select>
                                    <input type="submit" value="V I E W">
                                </td>
                            </tr>
                        </table>
                    </form>
                </center><br /><br />

                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr bgcolor="gray" height="30">
                        <td width="4%" align="center" rowspan="2">No</td>
                        <th align="center" rowspan="2">ID MESIN</th>
                        <th align="center" rowspan="2">LOKASI</th>
                        <th align="center" colspan="4">PENGISIAN</th>
                        <th align="center" colspan="4">RETURN CPC</th>
                        <th align="center" colspan="4">BILLCOUNT</th>
                        <th align="center" rowspan="2">RETURN EJ</th>
                        <th align="center" rowspan="2">RETURN <br>(CPC-BC)</th>
                        <th align="center" rowspan="2">RETURN <br>(CPC-EJ)</th>
                        <th align="center" rowspan="2">KETERANGAN</th>
                    </tr>
                    <tr bgcolor="gray" height="30">
                        <th align="center">Tanggal</th>
                        <th align="center">@50k</th>
                        <th align="center">@100k</th>
                        <th align="center">TOTAL</th>
                        <th align="center">Tanggal</th>
                        <th align="center">@50k</th>
                        <th align="center">@100k</th>
                        <th align="center">TOTAL</th>
                        <th align="center">Tanggal</th>
                        <th align="center">@50k</th>
                        <th align="center">@100k</th>
                        <th align="center">TOTAL</th>
                    </tr>

                    <?php $cnt = ($page == 0) ? 0 : (int) $page * (int) $varbaris; ?>
                    <?php foreach ($data_rows as $row) : ?>
                        <tr height="25" bgcolor="<?php echo htmlspecialchars($row['color']); ?>">
                            <td align="center"><?php echo ++$cnt; ?></td>
                            <td align="center"><?php echo htmlspecialchars($row['id_atm']); ?></td>
                            <td align="center"><?php echo htmlspecialchars($row['lokasi']); ?></td>

                            <td align="center"><?php echo htmlspecialchars($row['isi_waktu_sebelumnya']); ?></td>
                            <td align="center"><?php echo number_format($row['begining_cash_50']); ?></td>
                            <td align="center"><?php echo number_format($row['begining_cash_100']); ?></td>
                            <td align="center"><?php echo number_format($row['begining_cash_all']); ?></td>

                            <td align="center"><?php echo htmlspecialchars($tanggal_isi); ?></td>
                            <td align="center"><?php echo number_format($row['return_50']); ?></td>
                            <td align="center"><?php echo number_format($row['return_100']); ?></td>
                            <td align="center"><?php echo number_format($row['return_all']); ?></td>

                            <td align="center"><?php echo htmlspecialchars($tanggal_isi); ?></td>
                            <td align="center"><?php echo number_format($row['return_admin_50']); ?></td>
                            <td align="center"><?php echo number_format($row['return_admin_100']); ?></td>
                            <td align="center"><?php echo number_format($row['return_admin_all']); ?></td>

                            <td align="center">
                                <?php if (!empty($row['id_proses'])) : ?>
                                    <a href="javascript:detil_crm('<?php echo htmlspecialchars($row['id_proses']); ?>','<?php echo htmlspecialchars($tanggal_isi); ?>')">
                                        <?php echo number_format($row['remaining_ej']); ?>
                                    </a>
                                <?php else: ?>
                                    <?php echo number_format($row['remaining_ej']); ?>
                                <?php endif; ?>
                            </td>

                            <td align="center"><?php echo number_format($row['return_all'] - $row['return_admin_all']); ?></td>

                            <td align="center"><?php echo number_format($row['return_all'] - $row['remaining_ej']); ?></td>

                            <td align="center">
                                <?php echo htmlspecialchars($row['remark']); ?>
                                <br>
                                <?php echo htmlspecialchars($row['remarknya']); ?>
                                <br>
                                <a href="JavaScript:edit_remark('<?php echo htmlspecialchars($vendor); ?>','<?php echo htmlspecialchars($row['cpc_id']); ?>')">
                                    <img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Keterangan !', this, event, '80px')" />
                                </a>

                                <?php if ($row['brm_count'] > 0) : ?>
                                    <br><b><i>BRM : <?php echo $row['brm_count']; ?></i></b>
                                <?php endif; ?>
                                <?php if ($row['gagal_count'] > 0) : ?>
                                    <br><b><i>Trans. Gagal : <?php echo $row['gagal_count']; ?></i></b>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <tr height="25" bgcolor="#E0E0E0">
                        <td align="center" colspan="3">Jumlah</td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sum_pengisian_50); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_pengisian_100); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_pengisian_all); ?>&nbsp;</b></td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sum_return_50); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_100); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_all); ?>&nbsp;</b></td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sum_return_admin_50); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_admin_100); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_admin_all); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_remaining_ej); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_final_bc); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sum_return_final); ?>&nbsp;</b></td>
                        <td></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2"><?php include("../common/inc_footer.php"); ?></td>
        </tr>
    </table>
</body>
</html>