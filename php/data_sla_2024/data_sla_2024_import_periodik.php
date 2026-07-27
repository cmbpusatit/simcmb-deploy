<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
OpenDb();
$s_user = $_SESSION['login'];
$g_title = "data_sla_2024";
$g_nama_applikasi = "cmb";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
    $g_nama_user = "Administrator";
}
$g_tanggal_ini = date("d") . " " . getBulanSingkat(date("m")) . " " . date("Y");
$g_hari_ini = GetHari(date("Ymd"));

$p_id = "";
if (isset($_REQUEST["p_id"]))
    $p_id = $_REQUEST["p_id"];

$from_date = date('Y-m-d');
if (isset($_REQUEST["from_date"]))
    $from_date = $_REQUEST["from_date"];

$to_date = date('Y-m-d');
if (isset($_REQUEST["to_date"]))
    $to_date = $_REQUEST["to_date"];

$op = "";
if (isset($_REQUEST["op"]))
    $op = $_REQUEST["op"];

if ($op == "xm8r389xemx23xb2378e23") {

    $sql = "DELETE FROM detail_sla_periodik_2024 WHERE id_hdr = '$p_id' and to_date = '$to_date'";
    $result = mysqli_query($koneksi, $sql);

    $from_date_new = GetValue("detail_sla_periodik_2024","max(from_date)","id_hdr = '$p_id'");
    $to_date_new = GetValue("detail_sla_periodik_2024","max(to_date)","id_hdr = '$p_id'");

    $sql = "update data_sla_2024 set from_date = '$from_date_new', to_date = '$to_date_new' WHERE id = '$p_id'";
    $result = mysqli_query($koneksi, $sql);

    ?>
        <script language=javascript>
            opener.refresh();
            document.location.href = "data_sla_2024_import_periodik.php?p_id=<?= $p_id ?>&ok=ok"
        </script>
        <?php

}

?>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>UBAH SLA PERIODIK 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
    <script language="javascript">
    function hapus(to_date) {
        if (confirm("Apakah anda yakin akan menghapus Data ini?"))
            document.location.href = "data_sla_2024_import_periodik.php?p_id=<?= $p_id ?>&to_date="+to_date+"&op=xm8r389xemx23xb2378e23";
        }
    </script>
</head>

<body onload="document.getElementById('userfile').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <form method="post" enctype="multipart/form-data" action="data_sla_2024_import_periodik_proses.php">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id?>" />
                    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%"
                        align="center" bordercolor="#000000" cellpadding="10">
                        <tr>
                            <td>
                                <h1>UBAH SLA PERIODIK 2024</h1>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <!-- Tgl. Periodik : <input type="date" name="from_date" value="<?php echo date('Y-m-d')?>"/> s/d <input type="date" name="to_date" value="<?=date('Y-m-d')?>"/>
                                <br>
                                <br> -->
                                Silakan Pilih File SLA Periodik : <input name="userfile2" type="file" id="userfile2">
                                <br>
                                <!-- <br>
                                Periode saat ini : <b><?php echo $from_date.' s/d '.$to_date?></b> -->
                            </TD>
                        </TR>
                        <tr>
                            <td>
                                <input name="upload" type="submit" value="Upload" style="cursor: pointer;">
                                <input type="button" name="view" id="view" value="Close" class="but"
                                    onClick="window.close();" />
                            </TD>
                        </TR>
                        <tr>
                            <td>
                                <table border="1" class="tab" id="table" cellpadding="0"
                                    style="border-collapse:collapse" cellspacing="0" width="100%">
                                    <tr height="30" align="center" style="font-weight: bold;cursor:pointer"
                                        class="header">
                                        <td background="../style/style/formbg2.gif">No.</td>
                                        <td background="../style/style/formbg2.gif">
                                            Tanggal
                                        </td>
                                        <td background="../style/style/formbg2.gif">Aksi</td>
                                    </tr>
                                    <?php
                                        OpenDb();
                                        $sql = "SELECT
                                        distinct 
                                        from_date, to_date
                                        from
                                        detail_sla_periodik_2024 AA
                                        where
                                        AA.id_hdr = '$p_id'
                                        ORDER BY to_date desc";
                                        $result = mysqli_query($koneksi, $sql);
                                        $no = 1;
                                        while ($row = @mysqli_fetch_array($result)) {

                                    ?>
                                    <tr height="30">
                                        <td align="center">
                                            <?= $no++ ?>
                                        </td>
                                        <td align="center">
                                            <a href="javascript:void(0)"
                                                onclick="opener.detail_periodik2(<?php echo $p_id ?>,'<?= $row['to_date'] ?>')"><?= $row['from_date'].' s/d '. $row['to_date'] ?></a>
                                        </td>
                                        <td align="center">
                                            <a href="JavaScript:hapus('<?php echo $row['to_date'] ?>')"><img
                                                    src="../images/ico/hapus.png" border="0"
                                                    onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>
                                        </td>
                                    </tr>
                                    <?php
                            }
                            ?>
                                </table>
                            </td>
                        </tr>
                    </table>
                </form>
            </TD>
        </TR>
        <!--End Content -->
    </TABLE>
</BODY>

</HTML>