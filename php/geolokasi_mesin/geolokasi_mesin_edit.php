<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../classes/tc_calendar.php");
$s_user = $_SESSION['login'];
$s_panggilan = $_SESSION['panggilan'];
$s_unit = $_SESSION['unit'];
$sub_unit = $_SESSION['sub_unit'];
OpenDb();

$fokus = "id_mesin";
if (isset($_REQUEST["fokus"]))
    $fokus = $_REQUEST["fokus"];

$id = "";
if (isset($_REQUEST["id"]))
    $id = $_REQUEST["id"];

$id_mesin = "";
if (isset($_REQUEST["id_mesin"]))
    $id_mesin = $_REQUEST["id_mesin"];

$lokasi = "";
if (isset($_REQUEST["lokasi"]))
    $lokasi = $_REQUEST["lokasi"];

$alamat = "";
if (isset($_REQUEST["alamat"]))
    $alamat = $_REQUEST["alamat"];

$latitude = "";
if (isset($_REQUEST["latitude"]))
    $latitude = $_REQUEST["latitude"];

$longitude = "";
if (isset($_REQUEST["longitude"]))
    $longitude = $_REQUEST["longitude"];

$keterangan = "";
if (isset($_REQUEST["keterangan"]))
    $keterangan = $_REQUEST["keterangan"];

$created_by = "";
if (isset($_REQUEST["created_by"]))
    $created_by = $_REQUEST["created_by"];

$created_date = "";
if (isset($_REQUEST["created_date"]))
    $created_date = $_REQUEST["created_date"];

$updated_by = "";
if (isset($_REQUEST["updated_by"]))
    $updated_by = $_REQUEST["updated_by"];

$updated_date = "";
if (isset($_REQUEST["updated_date"]))
    $updated_date = $_REQUEST["updated_date"];

$ERROR_MSG = "";
if (isset($_REQUEST["simpan"])) {
    $created_by = $_SESSION["login"];
    $created_date = date("Y-m-d H:i:s");
    $updated_by = $_SESSION["login"];
    $updated_date = date("Y-m-d H:i:s");

    OpenDb();
    $query = "update geolokasi_mesin set  
				 id_mesin = '$id_mesin',  
				 lokasi = '$lokasi',  
				 alamat = '$alamat',  
				 latitude = '$latitude',  
				 longitude = '$longitude',  
				 keterangan = '$keterangan',  
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
         where id='$id'";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        ?>
        <script language="JavaScript">
            opener.refresh();
            window.close();
        </script>
        <?php
    }
}
if ($GN != "OK") {
    OpenDb();
    $sql = "
    select 
    a.*
    from geolokasi_mesin a where id = '$id'";
    $result = mysqli_query($koneksi, $sql);
    while ($row = @mysqli_fetch_array($result)) {
        $id = $row['id'];
        $id_mesin = $row['id_mesin'];
        $lokasi = $row['lokasi'];
        $alamat = $row['alamat'];
        $latitude = $row['latitude'];
        $longitude = $row['longitude'];
        $keterangan = $row['keterangan'];
        $created_by = $row['created_by'];
        $created_date = $row['created_date'];
        $updated_by = $row['updated_by'];
        $updated_date = $row['updated_date'];
    }

}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>UPDATE GEOLOKASI MESIN</title>
    <link href="../../../images/assyifa.jpg" rel="shortcut icon" />
    <link rel="stylesheet" type="text/css" href="../style/style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
    <link href="../calendar.css" rel="stylesheet" type="text/css" />
    <script language="javascript" src="../calendar.js"></script>
    <style type="text/css">
        body {
            font-size: 11px;
            font-family: "verdana";
        }

        pre {
            font-family: "verdana";
            font-size: 10px;
            background-color: #FFFFCC;
            padding: 5px 5px 5px 5px;
        }

        pre .comment {
            color: #008000;
        }

        pre .builtin {
            color: #FF0000;
        }
    </style>
    <script language="JavaScript" src="../script/script/ajax.js"></script>
    <script language="JavaScript" src="../script/script/tools.js"></script>
    <script language="JavaScript" src="../script/script/tooltips.js"></script>
    <script language="JavaScript" src="../script/script/tables.js"></script>
    <script language="javascript" src="../script/script/validasi.js"></script>

    <link rel="stylesheet" href="../select/chosen.css">
    <script language="javascript" src="../select/jquery.js"></script>
    <script src="../select/chosen.jquery.js"></script>
    <script src="../select/jquery-ui.js"></script>

    <script language="javascript">
        function BackView() {
            document.location.href = "geolokasi_mesin_report_view.php?id=<?php echo $id ?>&OK=OK";
        }

        function show_wait(areaId) {
            var x = document.getElementById("waitBox").innerHTML;
            document.getElementById(areaId).innerHTML = x;
        }
        //--  

        function focusNext(pKolom, elemName, evt) {

            var id = document.form1.id.value;
            var id_mesin = document.form1.id_mesin.value;
            var lokasi = document.form1.lokasi.value;
            var alamat = document.form1.alamat.value;
            var latitude = document.form1.latitude.value;
            var longitude = document.form1.longitude.value;
            var keterangan = document.form1.keterangan.value;
            var created_by = document.form1.created_by.value;
            var created_at = document.form1.created_at.value;
            var updated_by = document.form1.updated_by.value;
            var updated_at = document.form1.updated_at.value;

            evt = (evt) ? evt : event;
            var charCode = (evt.charCode) ? evt.charCode :
                ((evt.which) ? evt.which : evt.keyCode);
            switch (charCode) {
                case 13: //enter 
                    if (pKolom != "kode_barang") {
                        document.getElementById(elemName).focus();
                        return false;
                    } else {
                        document.location.href = "geolokasi_mesin_edit.php?id=" + id;
                        return false;
                    }
                    break;
                case 113: // F2 - Cetak 
                    alert("F2 - Cetak")
                    return false;
                    break;
                case 27: // Pencarian 
                    newWindow("lov_.php?flag=0", "CariData", "800", "800", "resizable=1,scrollbars=1,status=0,toolbar=0");
                    return false;
                    break;
                case 123:
                    window.close();
                    return false;
                    break;
                default:
                    return true;
            }
            return true;
        }

        function panggil(elem) {
            var lain = new Array('id', 'id_mesin', 'lokasi', 'alamat', 'latitude',
                'longitude', 'keterangan');

            for (i = 0; i < lain.length; i++) {
                if (lain[i] == elem) {
                    document.getElementById(elem).style.background = '#4cff15';
                } else {
                    document.getElementById(lain[i]).style.background = '#FFFFFF';
                }
            }
        }

        function cek() {
            var id = document.form1.id.value;
            var id_mesin = document.form1.id_mesin.value;
            var lokasi = document.form1.lokasi.value;
            var alamat = document.form1.alamat.value;
            var longitude = document.form1.longitude.value;
            var latitude = document.form1.latitude.value;
            var keterangan = document.form1.keterangan.value;

            if (id_mesin.length == 0) {
                alert("Anda Harus Mengisikan Data Untuk ID MESIN!");
                document.form1.id_mesin.focus();
                return false;
            }

            if (lokasi.length == 0) {
                alert("Anda Harus Mengisikan Data Untuk LOKASI!");
                document.form1.lokasi.focus();
                return false;
            }

            if (latitude.length == 0) {
                alert("Anda Harus Memilih Data Untuk LATITUDE!");
                document.form1.latitude.focus();
                return false;
            }

            if (longitude.length == 0) {
                alert("Anda Harus Memilih Data Untuk LONGITUDE!");
                document.form1.longitude.focus();
                return false;
            }

            return true;
        }
    </script>
</head>
<!-- bgcolor="#d6d8cb" -->
<?php
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById('" . $fokus . "').focus()>";
?>
<div id="waitBox" style="position:absolute; visibility:hidden;">
    <img src="images/movewait.gif" border="0" />Silahkan;tunggu...
</div>
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="geolokasi_mesin_edit.php"
    onSubmit="return cek();">
    <table border="0" cellpadding="0" cellspacing="0" width="99%" align="center">
        <tr height="20">
            <td width="28" background="../../theme/green/bgpop_01.jpg"></td>
            <td width="*" background="../../theme/green/bgpop_02a.jpg"></td>
            <td width="28" background="../../theme/green/bgpop_03.jpg"></td>
        </tr>
        <tr height="150">
            <td width="28" background="../../theme/green/bgpop_04a.jpg" style="background-repeat:repeat-y"></td>
            <td width="0" style="background-color:#FFFFFF; padding:0px">
                <!-- CONTENT GOES HERE //--->
                <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                    <!-- TABLE CONTENT -->
                    <tr height="30">
                        <td class="header" colspan="3">
                            <div align="center">UPDATE GEOLOKASI MESIN</div>
                        </td>
                    </tr>
                    <input type="hidden" name="id" id="id" value="<?= $id ?>" />
                    <tr>
                        <td width="30%"><strong>Id Mesin</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="id_mesin"
                                id="id_mesin" size="30" value="<?php echo $id_mesin ?>"
                                onKeyPress="return focusNext('id_mesin','id_mesin',event)"
                                onFocus="showhint('Id Mesin Tidak Boleh Kosong !', this, event, '100px');panggil('id_mesin')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Lokasi</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="lokasi" id="lokasi" size="30"
                                value="<?php echo $lokasi ?>"
                                onKeyPress="return focusNext('lokasi','lokasi',event)"
                                onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Alamat</strong></td>
                        <td width="70%" colspan="2"><textarea name="alamat"
                                id="alamat" rows="5" cols="50" value="<?php echo $alamat ?>"
                                onKeyPress="return focusNext('alamat','alamat',event)"
                                onFocus="panggil('alamat')" ><?php echo $alamat?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Latitude</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="latitude" id="latitude" size="30"
                                value="<?php echo $latitude ?>"
                                onKeyPress="return focusNext('latitude','latitude',event)"
                                onFocus="showhint('Latitude Tidak Boleh Kosong !', this, event, '100px');panggil('latitude')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Longitude</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="longitude" id="longitude" size="30"
                                value="<?php echo $longitude ?>"
                                onKeyPress="return focusNext('longitude','longitude',event)"
                                onFocus="showhint('Longitude Tidak Boleh Kosong !', this, event, '100px');panggil('longitude')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Keterangan</strong></td>
                        <td width="70%" colspan="2"><textarea name="keterangan"
                                id="keterangan" rows="5" cols="50" value="<?php echo $keterangan ?>"
                                onKeyPress="return focusNext('keterangan','keterangan',event)"
                                onFocus="panggil('keterangan')" ><?php echo $keterangan?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" colspan="3">
                            <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"
                                onFocus="panggil('simpan')" />
                            <input type="button" name="close" id="close" value="Close" class="but"
                                onClick="window.close();" />
                        </td>
                    </tr>
                </table>
            </td>
            <td width="28" background="../../theme/green/bgpop_06a.jpg"></td>
        </tr>
        <tr height="28">
            <td width="28" background="../../theme/green/bgpop_07.jpg"></td>
            <td width="*" background="../../theme/green/bgpop_08a.jpg"></td>
            <td width="28" background="../../theme/green/bgpop_09.jpg"></td>
        </tr>
    </table>
</form>
</body>

</html>