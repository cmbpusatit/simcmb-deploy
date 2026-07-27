<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");
$s_user = $_SESSION['login'];
OpenDb();

$id_proses = isset($_REQUEST["id_proses"]) ? $_REQUEST["id_proses"] : '';
$record    = isset($_REQUEST["record"])    ? $_REQUEST["record"]    : '';
$status    = isset($_REQUEST["status"])    ? $_REQUEST["status"]    : '';
$op        = isset($_REQUEST["op"])        ? $_REQUEST["op"]        : '';
$jam_isi   = isset($_REQUEST["waktu"])     ? $_REQUEST["waktu"]     : '';
$page      = isset($_REQUEST["page"])      ? (int)$_REQUEST["page"] : 0;
$varbaris  = isset($_REQUEST["varbaris"])  ? (int)$_REQUEST["varbaris"] : 0;

if ($op == "change") {
    if ($status == "START") {
        $sql = "UPDATE data_struk_atm_ej_recon_crm SET penarikan_start='$jam_isi' WHERE id_proses='$id_proses'";
        mysqli_query($koneksi, $sql);
    } elseif ($status == "END") {
        $sql = "UPDATE data_struk_atm_ej_recon_crm SET penarikan_end='$jam_isi' WHERE id_proses='$id_proses'";
        mysqli_query($koneksi, $sql);
    }
    $sql = "CALL proc_data_struk_atm_ej_recon_nominal_crm('$id_proses')";
    mysqli_query($koneksi, $sql);
    ?>
    <script>opener.refresh(); window.close();</script>
    <?php
    exit;
}
?>
<html>
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Preview</title>
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">
<script language="javascript" src="../../script/script/tooltips.js"></script>
<script language="javascript" src="../../script/script/tables.js"></script>
<script language="javascript" src="../../script/script/tools.js"></script>
<script language="javascript" src="../script/jquery-2.1.3.min.js"></script>

<script language="javascript">
function change_status2(waktu, rekod) {
    var status = document.getElementById("status" + rekod + "").value;
    if (status !== 'EDIT_LINE') {
        document.location.href = "data_struk_atm_penarikan_report_cetak_crm.php?op=change&id_proses=<?= $id_proses ?>&waktu=" + waktu + "&status=" + status;
    } else {
        newWindow("data_struk_atm_penarikan_edit_line_crm.php?id_proses=<?= $id_proses ?>&rekod=" + rekod + "", "TambahPegawai", "800", "400", "resizable=1,scrollbars=1,status=0,toolbar=0")
    }
}
function muncull(id) {
    $('#status' + id + '').show();
    $('#ubbah' + id + '').hide();
}
</script>
</head>
<body>
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0">
    <tr>
        <td COLSPAN=2 align="right">
            <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_proses=<?= $id_proses ?>" target="_blank"><img src="../images/ico/excel.png" border="0" />Cetak Excel</a>
            <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0" />Cetak</a>
            <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a>
        </td>
    </tr>
</table>
<table border="0" cellpadding="10" width="100%" align="left">
<?php include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">
<center><font size="4"><strong>DATA STRUK ATM PENARIKAN CRM</strong></font></center><br /><br />
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">
    <tr bgcolor=gray height="30">
        <td width="4%" align="center">No</td>
        <th>NAMA FILE</th>
        <th>TANGGAL</th>
        <th>ID ATM</th>
        <th>TANGGAL TRANS</th>
        <th>WAKTU</th>
        <th>RECORD</th>
        <th>NOMINAL PENARIKAN</th>
        <th>KETERANGAN</th>
    </tr>
<?php
    $start_record = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm", "penarikan_start", "id_proses='$id_proses'");
    $end_record   = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm", "penarikan_end",   "id_proses='$id_proses'");

    $sql = "SELECT
                nama_file,
                tanggal,
                id_atm,
                tanggal_trans,
                MAX(waktu) AS waktu,
                TRIM(record) AS record,
                MAX(nominal_penarikan) AS nominal_penarikan,
                updated_by,
                id_proses,
                MAX(remark) AS remark
            FROM data_struk_atm_penarikan_crm
            WHERE id_proses = '$id_proses'
            GROUP BY TRIM(record), LEFT(waktu, 16)
            ORDER BY waktu ASC";
    $result = mysqli_query($koneksi, $sql);

    $cnt = ($page == 0) ? 0 : $page * $varbaris;
    $sum_all = 0;
    $sum_ok  = 0;

    while ($row = mysqli_fetch_array($result)) {
        $sum_all += $row['nominal_penarikan'];
        $status   = $row['updated_by'];
        $warna    = '';
        if ($row['waktu'] < $start_record || $row['waktu'] > $end_record) {
            $warna = ' bgcolor=red ';
        } else {
            $sum_ok += $row['nominal_penarikan'];
        }
        $rec_id = str_replace(' ', '', $row['record']);
?>
    <tr height="25">
        <td align="center"><?= ++$cnt ?></td>
        <td><?= $row['nama_file'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['id_atm'] ?></td>
        <td><?= $row['tanggal_trans'] ?></td>
        <td><?= $row['waktu'] ?></td>
        <td <?= $warna ?>><?= $row['record'] ?> =&gt; <?= $row['updated_by'] ?>
            <select name="status" id="status<?= $rec_id ?>" onchange="change_status2('<?= $row['waktu'] ?>','<?= $rec_id ?>')" style="display:none">
                <option value="" <?= StringIsSelected("", $status) ?>>Default</option>
                <option value="START" <?= StringIsSelected("START", $status) ?>>START</option>
                <option value="END" <?= StringIsSelected("END", $status) ?>>END</option>
                <option value="EDIT_LINE" <?= StringIsSelected("EDIT_LINE", $status) ?>>EDIT_LINE</option>
            </select>
            <?php if (getIconIP() == 1) { ?>
            <a href="JavaScript:muncull('<?= $rec_id ?>')" id="ubbah<?= $rec_id ?>"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
            <?php } ?>
        </td>
        <td align=right><?= number_format($row['nominal_penarikan']) ?>&nbsp;&nbsp;</td>
        <td align="left"><?= $row['remark'] ?></td>
    </tr>
<?php } CloseDb(); ?>
    <tr bgcolor=gray height="25">
        <td align="center" colspan=7>Jumlah ALL</td>
        <td align=right><?= number_format($sum_all) ?>&nbsp;&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
    <tr bgcolor=gray height="25">
        <td align="center" colspan=7>Jumlah OK</td>
        <td align=right><?= number_format($sum_ok) ?>&nbsp;&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
</table>
</td></tr>
<tr><td colspan=2><?php include("../common/inc_footer.php"); ?></td></tr>
</table>
</body>
</html>
