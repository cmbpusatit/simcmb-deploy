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
$g_title = "data_mesin_2023";
$g_nama_applikasi = "cmb";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
    $g_nama_user = "Administrator";
}
$g_tanggal_ini = date("d") . " " . getBulanSingkat(date("m")) . " " . date("Y");
$g_hari_ini = GetHari(date("Ymd"));

?>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>Upload DATA MESIN NEW</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
</head>

<body onload="document.getElementById('userfile').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <form method="post" enctype="multipart/form-data" action="data_mesin_2023_import_proses_new.php">
                    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%"
                        align="center" bordercolor="#000000" cellpadding="10">
                        <tr>
                            <td>
                                <h1>UPLOAD DATA MESIN NEW</h1>
                            </td>
                        </tr>
                        <tr>
                            <td>

                                Silakan Pilih File : <input name="userfile" type="file" id="userfile">
                                <input name="upload" type="submit" value="Upload" style="cursor: pointer;">
                                <input type="button" name="view" id="view" value="Close" class="but"
                                    onClick="window.close();" />
                            </TD>
                        </TR>
                        <tr>
                            <td><a href="TEMPLATE_UPLOAD_DATA_MESIN_NEW.xls" target="_blank">Download Template...</a></td>
                        </tr>
                        <tr>
                            <td></td>
                        </tr>
                    </table>
                </form>
            </TD>
        </TR>
        <!--End Content -->
    </TABLE>
</BODY>

</HTML>