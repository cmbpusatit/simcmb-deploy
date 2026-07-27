<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");
OpenDb();
$p_fromdate = date('Ym') . '01';
if (isset($_REQUEST["p_fromdate"]))
    $p_fromdate = $_REQUEST["p_fromdate"];

$p_todate = date('Ymd');
if (isset($_REQUEST["p_todate"]))
    $p_todate = $_REQUEST["p_todate"];

$p_vdr = "";
if (isset($_REQUEST["p_vdr"]))
    $p_vdr = $_REQUEST["p_vdr"];

$p_idm = "";
if (isset($_REQUEST["p_idm"]))
    $p_idm = $_REQUEST["p_idm"];

$urut = "in_service";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "ASC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];

OpenDb();

$sql_run = "";
if ($p_vdr != '') {
    $sql_run .= " and trim(a.pengelola) = '$p_vdr'";
}

if ($p_idm != '') {
    $sql_run .= " and trim(a.terminal_id) = '$p_idm'";
}

$sql = "SELECT 
    AA.*
    from
    (
        select
        a.tanggal,
        a.terminal_id,
        b.terminal_location,
        a.pengelola,
        a.opr_hours,
        (a.in_service*1) in_service
        FROM 
        detail_sla_harian_2024 a
        left join data_mesin_2024 b
        on (a.terminal_id=b.terminal_id and b.is_active =1) 
        where 
        1=1 and
        (date_format(a.tanggal,'%Y%m%d') between '$p_fromdate' and '$p_todate')
        $sql_run
    ) AA
    ORDER BY $urut $urutan";
$result = mysqli_query($koneksi, $sql);
?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Detail SLA PERIODIK</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
    <script language="javascript">
    function change_urut(urut, urutan) {

        if (urutan == "ASC") {
            urutan = "DESC"
        } else {
            urutan = "ASC"
        }

        document.location.href =
            "detil_sla_periodik2.php?id=<?= $id ?>&urut=" +
            urut + "&urutan=" + urutan + ""
    }
    </script>
</head>

<body>
    <table width="100%">
        <tr>
            <td COLSPAN=2 align="right">
                <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16"
                        border="0" />Tutup</a>
            </td>
        </tr>
    </table>
    <br />
    <table border="0" width="100%" align="left">
        <tr>
            <td valign="top">
                <table border="1" class="tab" id="table" cellpadding="0" style="border-collapse:collapse"
                    cellspacing="0" width="100%">
                    <tr height="30">
                        <td colspan="7" align="center" bgcolor="#FFFFFF">
                            <font size="3" face="Verdana, Arial, Helvetica, sans-serif"
                                style="background-color:#ffcc66"></font>
                            <font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>Detail SLA
                                    PERIODE <br>TANGGAL
                                    <?= date('Y-m-d', strtotime($p_fromdate)) . ' s/d ' . date('Y-m-d', strtotime($p_todate)) ?>
                                    <br>
                                    <?= $p_vdr ?>
                                </strong></font>
                            <hr width="300" style="line-height:1px; border-style:dashed" align="center" />
                        </td>
                    </tr>
                    <tr height="30" align="center" style="font-weight: bold;cursor:pointer" class="header">
                        <td background="../style/style/formbg2.gif">No.</td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('to_date','<?php echo $urutan ?>')">Tanggal
                            <?php echo change_urut_new('to_date', $urut, $urutan); ?>
                        </td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('terminal_id','<?php echo $urutan ?>')">Terminal ID
                            <?php echo change_urut_new('terminal_id', $urut, $urutan); ?>
                        </td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('terminal_location','<?php echo $urutan ?>')">Terminal Location
                            <?php echo change_urut_new('terminal_location', $urut, $urutan); ?>
                        </td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('pengelola','<?php echo $urutan ?>')">Pengelola
                            <?php echo change_urut_new('pengelola', $urut, $urutan); ?>
                        </td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('opr_hours','<?php echo $urutan ?>')">OPR. Hours
                            <?php echo change_urut_new('opr_hours', $urut, $urutan); ?>
                        </td>
                        <td background="../style/style/formbg2.gif"
                            onClick="change_urut('in_service','<?php echo $urutan ?>')">In Service (%)
                            <?php echo change_urut_new('in_service', $urut, $urutan); ?>
                        </td>
                    </tr>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_array($result)) 
                    {

                        $in_service = $row['in_service'];
                        $clr = "";
                        if (($in_service < '99.70')) {
                            $clr = '#FDDA0D';
                        }

                        if (($in_service < '99.50')) {
                            $clr = '#FFC0CB';
                        }

                        if (($in_service < '99.00')) {
                            $clr = '#ff6666';
                        }

                        ?>
                    <tr bgcolor="<?= $clr ?>">
                        <td align="center">
                            <?= $no++ ?>
                        </td>
                        <td>
                            <?= $row['tanggal'] ?>
                        </td>
                        <td>
                            <?= $row['terminal_id'] ?>
                        </td>
                        <td>
                            <?= $row['terminal_location'] ?>
                        </td>
                        <td>
                            <?= $row['pengelola'] ?>
                        </td>
                        <td>
                            <?= $row['opr_hours'] ?>
                        </td>
                        <td align="center">
                            <?= $row['in_service'] ?>
                        </td>
                    </tr>
                    <?php
                    }

                    $total = GetValue("($sql) AA", "ROUND(AVG((in_service*1)),2)", "1=1");

                    $clr = "";
                    if (($total < '99.70')) {
                        $clr = '#FDDA0D';
                    }

                    if (($total < '99.50')) {
                        $clr = '#FFC0CB';
                    }

                    if (($total < '99.00')) {
                        $clr = '#ff6666';
                    }
                    ?>
                    <tr height="30">
                        <td align="center" colspan="6"><b>GRAND TOTAL</b></td>
                        <td align="center" bgcolor="<?= $clr ?>"><b>
                                <?= $total ?>
                            </b></td>
                    </tr>
                </table>
                <br>
                <br>
                <!-- <script language="JavaScript">
                Tables("table", 0, 0);
                </script> -->
            </td>
        </tr>
    </table>
    <br /><br />
    <!--<table>-->
    </td>
    </tr>
    </table>
</body>

</html>