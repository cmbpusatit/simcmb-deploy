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

$id = "";
if (isset($_REQUEST["id"]))
    $id = $_REQUEST["id"];

$tanggal = "";
if (isset($_REQUEST["tanggal"]))
    $tanggal = $_REQUEST["tanggal"];

$urut = "tanggal";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];

$op = "";
if (isset($_REQUEST["op"]))
    $op = $_REQUEST["op"];

if ($op == "xm8r389xemx23xb2378e23") {

    $sql = "DELETE FROM detail_sla_harian_2024 WHERE id_hdr = '$id' and tanggal = '$tanggal'";
    $result = mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM file_sla_harian_2024 WHERE id_hdr = '$id' and tanggal = '$tanggal'";
    $result = mysqli_query($koneksi, $sql);

    ?>
    <script language=javascript>
        opener.refresh();
        document.location.href = "data_sla_2024_import_detail.php?id=<?= $id ?>&ok=ok"
    </script>
    <?php

}

?>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>UPLOAD SLA HARIAN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
    <script language="javascript">
    function hapus(tanggal) {
        if (confirm("Apakah anda yakin akan menghapus Data ini?"))
            document.location.href = "data_sla_2024_import_detail.php?id=<?= $id ?>&tanggal="+tanggal+"&op=xm8r389xemx23xb2378e23&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
    }

    function change_urut(urut, urutan) {

        if (urutan == "ASC") {
            urutan = "DESC"
        } else {
            urutan = "ASC"
        }

        document.location.href =
            "data_sla_2024_import_detail.php?p_id=<?= $id ?>&urut=" +
            urut + "&urutan=" + urutan + ""
    }
    </script>
</head>

<body onload="document.getElementById('userfile').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <form method="post" enctype="multipart/form-data" action="data_sla_2024_import_detail_proses.php">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $id?>" />
                    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%"
                        align="center" bordercolor="#000000" cellpadding="10">
                        <tr>
                            <td>
                                <h1>UPLOAD SLA HARIAN 2024</h1>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Silakan Pilih File SLA Harian : <input name="userfile[]" type="file" id="userfile" multiple="" onChange="makeFileList();">
                                <ul id="fileList"><li>No Files Selected</li></ul>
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
                                <table border="1" class="tab" id="table" cellpadding="0" style="border-collapse:collapse"
                    cellspacing="0" width="100%">
                                    <tr height="30" align="center" style="font-weight: bold;cursor:pointer" class="header">
                                        <td background="../style/style/formbg2.gif">No.</td>
                                        <td background="../style/style/formbg2.gif"
                                        onClick="change_urut('tanggal','<?php echo $urutan ?>')">Tanggal
                                        <?php echo change_urut_new('tanggal', $urut, $urutan); ?></td>
                                        <td background="../style/style/formbg2.gif">Upload By</td>
                                        <td background="../style/style/formbg2.gif">Upload At</td>
                                        <td background="../style/style/formbg2.gif">Aksi</td>
                                    </tr>
                                    <?php
                                        OpenDb();
                                        $sql = "SELECT 
                                            AA.*
                                            from
                                            file_sla_harian_2024 AA
                                            where
                                            AA.id_hdr = '$id'
                                            ORDER BY $urut $urutan";
                                        $result = mysqli_query($koneksi, $sql);
                                    $no = 1;
                                    while ($row = @mysqli_fetch_array($result)) 
                                    {

                                        ?>
                                        <tr height="30">
                                            <td align="center">
                                                <?= $no++ ?>
                                            </td>
                                            <td align="center">
                                                <a href="javascript:void(0)" onclick="opener.detail_tanggal(<?php echo $id?>,'<?= $row['tanggal'] ?>')"><?= $row['tanggal'] ?></a>
                                            </td>
                                            <td align="center">
                                                <?= $row['upload_by'] ?>
                                            </td>
                                            <td align="center">
                                                <?= $row['upload_at'] ?>
                                            </td>
                                            <td align="center">
                                                <a href="JavaScript:hapus('<?php echo $row['tanggal'] ?>')"><img src="../images/ico/hapus.png" border="0"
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
                    <script type="text/javascript">
                        function makeFileList() {
                            var input = document.getElementById("userfile");
                            var ul = document.getElementById("fileList");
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
                        }
                    </script>
                </form>
            </TD>
        </TR>
        <!--End Content -->
    </TABLE>
</BODY>

</HTML>