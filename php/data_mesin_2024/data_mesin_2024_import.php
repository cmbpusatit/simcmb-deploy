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
$g_title = "data_mesin_2024";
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
    <title>Upload DATA MESIN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
</head>

<body onload="document.getElementById('userfile').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <form method="post" enctype="multipart/form-data" action="data_mesin_2024_import_proses.php">
                    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%"
                        align="center" bordercolor="#000000" cellpadding="10">
                        <tr>
                            <td>
                                <h1>UPLOAD DATA MESIN 2024</h1>
                            </td>
                        </tr>
                        <tr>
                            <td>

                                File Terminal : <input name="userfile[]" type="file" id="userfile" multiple="" onChange="makeFileList();">
                                <input name="upload" id="upload" type="submit" value="Upload" style="cursor: pointer;">
                                <input type="button" name="view" id="view" value="Close" class="but"
                                    onClick="window.close();" />

                                <ul id="fileList"><li>No Files Selected</li></ul>
	
                                <script type="text/javascript">
                                    function makeFileList() {
                                        var input = document.getElementById("userfile");
                                        var ul = document.getElementById("fileList");
                                        var btn_submit = document.getElementById("upload");
                                        while (ul.hasChildNodes()) {
                                            ul.removeChild(ul.firstChild);
                                        }
                                        for (var i = 0; i < input.files.length; i++) {
                                            var li = document.createElement("li");
                                            li.innerHTML = input.files[i].name;
                                            ul.appendChild(li);
                                        }
                                        if(!ul.hasChildNodes()) {
                                            var li = document.createElement("li");
                                            li.innerHTML = 'No Files Selected';
                                            ul.appendChild(li);
                                        }

                                        if(input.files.length != 3) {
                                            alert("File upload wajib 3 file : All Terminal, ATM, CRM")
                                            btn_submit.disabled = true;
                                        }else{
                                            btn_submit.disabled = false;
                                        }
                                    }
                                </script>
                            </TD>
                        </TR>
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