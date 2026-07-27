<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

OpenDb();

// Make database connection available
global $koneksi;

// --- Input Sanitization ---
$cabang = isset($_REQUEST["cabang"]) ? $_REQUEST["cabang"] : "cmb_surabaya";
$default_tanggal_isi = GetValue("dual", "DATE_ADD(CURDATE(), INTERVAL -1 DAY)", "1=1");
$tanggal_isi = isset($_REQUEST["tanggal_isi"]) ? $_REQUEST["tanggal_isi"] : $default_tanggal_isi;

$cabang_esc = mysqli_real_escape_string($koneksi, $cabang);
$db2 = GetValue("data_cabang", "db_2", "db='" . $cabang_esc . "'");
$vendor = GetValue("data_cabang", "vendor", "db='" . $cabang_esc . "'");

$tanggal_isi_esc = mysqli_real_escape_string($koneksi, $tanggal_isi);
$vendor_esc = mysqli_real_escape_string($koneksi, $vendor);
$db2_esc = mysqli_real_escape_string($koneksi, $db2);

// --- Optimized Query for Speed ---
$add_vendor = "";
if (in_array($db2, ['cmb_surabaya', 'cmb_jaksel', 'cmb_jatinegara'])) {
    $add_vendor = " AND {$db2_esc}.get_vendor(id_atm) = '{$vendor_esc}'";
}
$sql = "
SELECT /*+ USE_INDEX(data_schedule_daily_v_2022, idx_realisasi_tanggal) */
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
FROM (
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
    FROM (
        SELECT
            MIN(id) AS id,
            TRIM(id_atm) AS id_atm,
            realisasi_tanggal,
            MIN(return_tanggal) AS return_tanggal,
            SUM(CASE WHEN denom = 50000 THEN (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) * denom ELSE 0 END) AS return_50,
            SUM(CASE WHEN denom = 100000 THEN (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) * denom ELSE 0 END) AS return_100,
            SUM((return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) * denom) AS return_all
        FROM {$db2_esc}.data_schedule_daily_v_2022
        WHERE realisasi_tanggal = '{$tanggal_isi_esc}' AND id_atm LIKE 'S1R%'
        AND (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) > 0
        GROUP BY TRIM(id_atm), realisasi_tanggal
    ) cpc
    LEFT JOIN (
        SELECT
            REPLACE(TRIM(id_atm), ' ', '') AS id_atm_clean,
            tanggal_ej,
            MAX(id_proses) AS id_proses,
            MAX(setoran_nominal) AS setoran_nominal,
            MAX(penarikan_nominal) AS penarikan_nominal,
            MAX(remark) AS remark
        FROM cmb_admin2.data_struk_atm_ej_recon_crm
        WHERE tanggal_ej = '{$tanggal_isi_esc}'
        GROUP BY REPLACE(TRIM(id_atm), ' ', ''), tanggal_ej
    ) b ON REPLACE(TRIM(cpc.id_atm), ' ', '') = b.id_atm_clean AND b.tanggal_ej = cpc.realisasi_tanggal
    LEFT JOIN (
        SELECT TRIM(id_atm) AS id_atm, lokasi
        FROM {$db2_esc}.data_mesin dm1
        WHERE id = (SELECT MAX(id) FROM {$db2_esc}.data_mesin dm2 WHERE TRIM(dm2.id_atm) = TRIM(dm1.id_atm))
    ) dm ON dm.id_atm = cpc.id_atm
    LEFT JOIN (
        SELECT t.id_atm, t.billcount_50 * 50000 AS return_admin_50, t.billcount_100 * 100000 AS return_admin_100, 1 AS admin_row_count
        FROM {$db2_esc}.data_schedule_daily_return_cpc_v t
        WHERE t.realisasi_tanggal = '{$tanggal_isi_esc}'
        AND t.id = (SELECT MAX(id) FROM {$db2_esc}.data_schedule_daily_return_cpc_v t2 WHERE TRIM(t2.id_atm) = TRIM(t.id_atm) AND t2.realisasi_tanggal = '{$tanggal_isi_esc}')
    ) bc ON TRIM(bc.id_atm) = TRIM(cpc.id_atm)
    LEFT JOIN (
        SELECT
            curr.id_atm,
            prev_date.realisasi_tanggal AS isi_waktu_sebelumnya,
            SUM(CASE WHEN prev_cash.denom = 50000 THEN prev_cash.isi_jumlah ELSE 0 END) AS begining_cash_50,
            SUM(CASE WHEN prev_cash.denom = 100000 THEN prev_cash.isi_jumlah ELSE 0 END) AS begining_cash_100,
            SUM(prev_cash.isi_jumlah) AS begining_cash_all
        FROM (
            SELECT TRIM(id_atm) AS id_atm, MAX(realisasi_tanggal) AS realisasi_tanggal
            FROM {$db2_esc}.data_schedule_daily
            WHERE realisasi_tanggal < '{$tanggal_isi_esc}'
            GROUP BY TRIM(id_atm)
        ) prev_date
        INNER JOIN (
            SELECT DISTINCT TRIM(id_atm) AS id_atm
            FROM {$db2_esc}.data_schedule_daily_v_2022
            WHERE realisasi_tanggal = '{$tanggal_isi_esc}' AND id_atm LIKE 'S1R%'
        ) curr ON prev_date.id_atm = curr.id_atm
        LEFT JOIN {$db2_esc}.data_schedule_daily_v_2022 prev_cash 
            ON prev_cash.id_atm = prev_date.id_atm AND prev_cash.realisasi_tanggal = prev_date.realisasi_tanggal
        GROUP BY curr.id_atm, prev_date.realisasi_tanggal
    ) prev ON prev.id_atm = cpc.id_atm
    LEFT JOIN (
        SELECT t.id_hdr, t.remark
        FROM cmb_admin2.remark_lap_ej t
        WHERE t.vendor = '{$vendor_esc}' AND t.type = 'CRM'
        AND t.id = (SELECT MAX(id) FROM cmb_admin2.remark_lap_ej t2 WHERE t2.id_hdr = t.id_hdr AND t2.vendor = '{$vendor_esc}' AND t2.type = 'CRM')
    ) r ON r.id_hdr = cpc.id
) AS final_data
WHERE 1=1 {$add_vendor}
GROUP BY id_atm
ORDER BY CASE WHEN MAX(id_proses) IS NULL THEN 1 ELSE 0 END ASC, id_atm;
";

$result = mysqli_query($koneksi, $sql) or die(mysqli_error($koneksi));
$data_rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);

// --- Bulk Fetch Activities (BRM / Gagal) ---
$brm_counts = [];
$gagal_counts = [];
if (!empty($data_rows)) {
    $atm_ids = array_column($data_rows, 'id_atm');
    $atm_ids_str = "'" . implode("','", array_map(fn($id) => mysqli_real_escape_string($koneksi, trim($id)), $atm_ids)) . "'";

    $activity_sql = "
        SELECT TRIM(id_mesin) AS id_mesin,
               SUM(CASE WHEN aktivitas LIKE '%BRM%' THEN 1 ELSE 0 END) AS brm_count,
               SUM(CASE WHEN aktivitas LIKE '%MAAF,%' THEN 1 ELSE 0 END) AS gagal_count
        FROM aktivitas_mesin
        WHERE tanggal_isi BETWEEN '{$tanggal_isi_esc} 00:00:00' AND '{$tanggal_isi_esc} 23:59:59'
          AND TRIM(id_mesin) IN ({$atm_ids_str})
        GROUP BY TRIM(id_mesin)";
    
    $act_res = mysqli_query($koneksi, $activity_sql);
    while ($r = mysqli_fetch_assoc($act_res)) {
        $brm_counts[$r['id_mesin']] = $r['brm_count'];
        $gagal_counts[$r['id_mesin']] = $r['gagal_count'];
    }
}

// --- Initialize Sums ---
$sums = [
    'ej' => 0, 'p50' => 0, 'p100' => 0, 'pall' => 0,
    'r50' => 0, 'r100' => 0, 'rall' => 0,
    'ra50' => 0, 'ra100' => 0, 'raall' => 0,
    'rf_bc' => 0, 'rf_ej' => 0
];

foreach ($data_rows as $i => $row) {
    $atm_trim = trim($row['id_atm']);
    $data_rows[$i]['return_admin_all'] = $row['return_admin_50'] + $row['return_admin_100'];
    
    // Remaining EJ Logic
    if (empty($row['id_proses']) || ($row['begining_cash_all'] <= 0 && $row['setoran_nominal'] <= 0)) {
        $data_rows[$i]['remaining_ej'] = 0;
    } else {
        $data_rows[$i]['remaining_ej'] = ($row['begining_cash_all'] + $row['setoran_nominal']) - $row['penarikan_nominal'];
    }

    // Totals
    $sums['ej'] += $data_rows[$i]['remaining_ej'];
    $sums['p50'] += $row['begining_cash_50'];
    $sums['p100'] += $row['begining_cash_100'];
    $sums['pall'] += $row['begining_cash_all'];
    $sums['r50'] += $row['return_50'];
    $sums['r100'] += $row['return_100'];
    $sums['rall'] += $row['return_all'];
    $sums['ra50'] += $row['return_admin_50'];
    $sums['ra100'] += $row['return_admin_100'];
    $sums['raall'] += $data_rows[$i]['return_admin_all'];
    $sums['rf_bc'] += ($row['return_all'] - $data_rows[$i]['return_admin_all']);
    $sums['rf_ej'] += ($row['return_all'] - $data_rows[$i]['remaining_ej']);

    $data_rows[$i]['brm'] = $brm_counts[$atm_trim] ?? 0;
    $data_rows[$i]['gagal'] = $gagal_counts[$atm_trim] ?? 0;
    $data_rows[$i]['color'] = empty($row['id_proses']) ? 'pink' : '';
}

// --- Branch List Fetching ---
$branch_options = '';
$add_sql_branch = "";
if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1032) {
    $user_db = GetValue_New($koneksi, "adm_user", "db_cabang", "username='" . mysqli_real_escape_string($koneksi, $_SESSION['login']) . "'");
    if (!empty($user_db)) $add_sql_branch = " AND db_2='" . mysqli_real_escape_string($koneksi, $user_db) . "'";
}
$res_c = mysqli_query($koneksi, "SELECT db, nama_cabang FROM data_cabang WHERE status_rbc='Y' {$add_sql_branch} ORDER BY db");
while ($rc = mysqli_fetch_assoc($res_c)) {
    $sel = ($rc['db'] == $cabang) ? 'selected' : '';
    $branch_options .= "<option value='".htmlspecialchars($rc['db'])."' $sel>".htmlspecialchars($rc['nama_cabang'])."</option>";
}

CloseDb();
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
                        action="data_struk_atm_spv_report_cetak_rekon_crm_new_copy.php">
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
                                        <option value="">--Pilih--</option>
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

                    <?php $cnt = 0; ?>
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

                                <?php if ($row['brm'] > 0) : ?>
                                    <br><b><i>BRM : <?php echo $row['brm']; ?></i></b>
                                <?php endif; ?>
                                <?php if ($row['gagal'] > 0) : ?>
                                    <br><b><i>Trans. Gagal : <?php echo $row['gagal']; ?></i></b>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <tr height="25" bgcolor="#E0E0E0">
                        <td align="center" colspan="3">Jumlah</td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sums['p50']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['p100']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['pall']); ?>&nbsp;</b></td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sums['r50']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['r100']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['rall']); ?>&nbsp;</b></td>
                        <td></td>
                        <td align="center"><b><?php echo number_format($sums['ra50']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['ra100']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['raall']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['ej']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['rf_bc']); ?>&nbsp;</b></td>
                        <td align="center"><b><?php echo number_format($sums['rf_ej']); ?>&nbsp;</b></td>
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