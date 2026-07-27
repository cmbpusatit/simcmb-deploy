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
    FROM cmb_admin2.geolokasi_mesin a  where 1=1  and id = '$id'";
$result = mysqli_query($koneksi, $sql);
while ($row = @mysqli_fetch_array($result)) {
    ?>
    <html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
        <title>Detail GEOLOKASI MESIN</title>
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
                                <font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>Detail GEOLOKASI MESIN</strong></font>
                                <hr width="300" style="line-height:1px; border-style:dashed" align="center" />
                            </td>
                        </tr>
                        <tr height="20">
                            <td bgcolor="#FFFFFF" width="5%"></td>
                            <td width="20%">ID MESIN</td>
                            <td height="*">:
                                <?php echo $row["id_mesin"] ?>
                            </td>
                            <td bgcolor="#FFFFFF" width="5%"></td>
                        </tr>
                        <tr height="20">
                            <td bgcolor="#FFFFFF" width="5%"></td>
                            <td width="20%">LOKASI</td>
                            <td height="*">:
                                <?php echo $row["lokasi"] ?>
                            </td>
                            <td bgcolor="#FFFFFF" width="5%"></td>
                        </tr>
                        <tr height="20">
                            <td bgcolor="#FFFFFF" width="5%"></td>
                            <td width="20%">ALAMAT</td>
                            <td height="*">:
                                <?php echo $row["alamat"] ?>
                            </td>
                            <td bgcolor="#FFFFFF" width="5%"></td>
                        </tr>
                        <tr height="20">
                            <td bgcolor="#FFFFFF" width="5%"></td>
                            <td width="20%">KOORDINAT</td>
                            <td height="*">:
                                <?php echo $row["latitude"].', '.$row["longitude"] ?>
                            </td>
                            <td bgcolor="#FFFFFF" width="5%"></td>
                        </tr>
                        <tr height="20">
                            <td bgcolor="#FFFFFF" width="5%"></td>
                            <td width="20%">KETERANGAN</td>
                            <td height="*">:
                                <?php echo $row["keterangan"] ?>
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
                                <?php echo $row["created_date"] ?>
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
                                <?php echo $row["updated_date"] ?>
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