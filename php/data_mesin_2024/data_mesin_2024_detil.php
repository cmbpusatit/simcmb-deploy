<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");
OpenDb();
$id = "";
if (isset($_REQUEST["id"]))
    $id = $_REQUEST["id"];
OpenDb();
$sql = "SELECT 
    a.*,
    case when a.is_active = 1 then 'AKTIF' else 'TIDAK AKTIF' end status_aktif
    FROM cmb_admin2.data_mesin_2024 a  where 1=1  and id = '$id'";
$result = mysqli_query($koneksi, $sql);
while ($row = @mysqli_fetch_array($result)) {
    ?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Detail DATA MESIN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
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
                <table border="0" class="tab" id="table" cellpadding="0" style="border-collapse:collapse"
                    cellspacing="0" width="100%">
                    <tr height="30">
                        <td colspan="6" align="center" bgcolor="#FFFFFF">
                            <font size="3" face="Verdana, Arial, Helvetica, sans-serif"
                                style="background-color:#ffcc66"></font>
                            <font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>Detail DATA
                                    MESIN 2024 </strong></font>
                            <hr width="300" style="line-height:1px; border-style:dashed" align="center" />
                        </td>
                    </tr>
                    <!-- <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">ID</td>
                        <td height="*">:
                            <?php echo $row["id"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr> -->
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">TERMINAL ID</td>
                        <td height="*">:
                            <?php echo $row["terminal_id"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">TERMINAL LOCATION</td>
                        <td height="*">:
                            <?php echo $row["terminal_location"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">DENOMINATION 1</td>
                        <td height="*">:
                            <?php echo $row["denomination_1"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">DENOMINATION 2</td>
                        <td height="*">:
                            <?php echo $row["denomination_2"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">DENOMINATION 3</td>
                        <td height="*">:
                            <?php echo $row["denomination_3"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">DENOMINATION 4</td>
                        <td height="*">:
                            <?php echo $row["denomination_4"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">FLM VENDOR</td>
                        <td height="*">:
                            <?php echo $row["flm_vendor"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">REMOTE ADDRESS</td>
                        <td height="*">:
                            <?php echo $row["remote_addr"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">CONNECTTIVITY TYPE</td>
                        <td height="*">:
                            <?php echo $row["connectivity_type"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">CONNECTTIVITY VENDOR</td>
                        <td height="*">:
                            <?php echo $row["connectivity_vendor"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">MACHINE TYPE</td>
                        <td height="*">:
                            <?php echo $row["machine_type"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">MACHINE MAKE</td>
                        <td height="*">:
                            <?php echo $row["machine_make"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">KANWIL</td>
                        <td height="*">:
                            <?php echo $row["kanwil"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">AREA</td>
                        <td height="*">:
                            <?php echo $row["area"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">ZONA</td>
                        <td height="*">:
                            <?php echo $row["zona"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">SERIAL NUMBER</td>
                        <td height="*">:
                            <?php echo $row["serial_number"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">SERVICE HOURS</td>
                        <td height="*">:
                            <?php echo $row["service_hours"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">JENIS APLIKASI</td>
                        <td height="*">:
                            <?php echo $row["jenis_aplikasi"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">STATUS</td>
                        <td height="*">:
                            <?php echo $row["status_aktif"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">CREATED BY</td>
                        <td height="*">:
                            <?php echo $row["created_by"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">CREATED AT</td>
                        <td height="*">:
                            <?php echo $row["created_at"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">UPDATED BY</td>
                        <td height="*">:
                            <?php echo $row["updated_by"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height="20">
                        <td bgcolor="#FFFFFF" width="5%"></td>
                        <td width="20%">UPDATED AT</td>
                        <td height="*">:
                            <?php echo $row["updated_at"] ?>
                        </td>
                        <td bgcolor="#FFFFFF" width="5%"></td>
                    </tr>
                    <tr height=30>
                        <td bgcolor="#FFFFFF"></td>
                        <td bgcolor="#FFFFFF"></td>
                        <td bgcolor="#FFFFFF"></td>
                        <td bgcolor="#FFFFFF"></td>
                    </tr>
                </table>
                <script language="JavaScript">
                Tables("table", 0, 0);
                </script>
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
<?php } ?>