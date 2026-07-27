<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require '../../include/PhpSpreadsheet/vendor/autoload.php';

$rekap_by = $_SESSION['login'];
$rekap_at = date('Y-m-d H:i:s');

$p_type = 'DETAIL_SLA';
if (isset($_REQUEST["p_type"]))
    $p_type = $_REQUEST["p_type"];

$p_bulan = date('m');
if (isset($_REQUEST["p_bulan"]))
    $p_bulan = $_REQUEST["p_bulan"];

$p_tahun = date('Y');
if (isset($_REQUEST["p_tahun"]))
    $p_tahun = $_REQUEST["p_tahun"];

$exist = GetValue("rekap_sla_status_2024", "ifnull(COUNT(1),0)", "rekap_by = '$rekap_by' and tahun = '$p_tahun' and bulan = '$p_bulan' and rekap_status = 'START' and rekap_type = '$p_type'");

if($exist == 0){
    $koneksi->query("insert into rekap_sla_status_2024 set rekap_by = '$rekap_by', tahun = '$p_tahun', bulan = '$p_bulan', rekap_status = 'START', rekap_type = '$p_type'");
}else{
    ?>
    <script language=javascript>
        alert('Masih ada proses data <?=$p_type?> bulan <?= $p_bulan ?> tahun <?= $p_tahun ?> yang masih berjalan...');
        opener.reproses_report();
    </script>
    <?php    
}
?>
<script language=javascript>
    opener.refresh();
</script>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Proses REPROSES DATA SLA HARIAN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
</head>

<body>
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center"
                    bordercolor="#000000" cellpadding="10">
                    <tr>
                        <td colspan=3>
                            <h3>Proses Upload REPROSES DATA SLA HARIAN 2024</h3>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%">Petugas</td>
                        <td width="5%">:</td>
                        <td width="*">
                            <?php echo $rekap_by ?>
                        </td>
                    </TR>
                    <tr>
                        <td colspan=3><input type=button value="Tutup" class="but" onclick="opener.reproses_report()">
                        </td>
                    </TR>
                </table>
            </TD>
        </TR>
    </TABLE>
</BODY>

</HTML>