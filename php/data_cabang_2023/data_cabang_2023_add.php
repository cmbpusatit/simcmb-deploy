<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../classes/tc_calendar.php");
$s_user = $_SESSION[login];
$s_panggilan = $_SESSION[panggilan];
$s_unit = $_SESSION[unit];
$sub_unit = $_SESSION[sub_unit];
OpenDb();

$fokus = "id_cabang";
if (isset($_REQUEST["fokus"]))
  $fokus = $_REQUEST["fokus"];

$id_cabang = "";
if (isset($_REQUEST["id_cabang"]))
  $id_cabang = $_REQUEST["id_cabang"];

$nama_cabang = "";
if (isset($_REQUEST["nama_cabang"]))
  $nama_cabang = $_REQUEST["nama_cabang"];

$folder = "";
if (isset($_REQUEST["folder"]))
  $folder = $_REQUEST["folder"];

$alamat = "";
if (isset($_REQUEST["alamat"]))
  $alamat = $_REQUEST["alamat"];

$telp = "";
if (isset($_REQUEST["telp"]))
  $telp = $_REQUEST["telp"];

$fax = "";
if (isset($_REQUEST["fax"]))
  $fax = $_REQUEST["fax"];

$situs = "";
if (isset($_REQUEST["situs"]))
  $situs = $_REQUEST["situs"];

$email = "";
if (isset($_REQUEST["email"]))
  $email = $_REQUEST["email"];

$kepala_cabang = "";
if (isset($_REQUEST["kepala_cabang"]))
  $kepala_cabang = $_REQUEST["kepala_cabang"];

$nik_kepala_cabang = "";
if (isset($_REQUEST["nik_kepala_cabang"]))
  $nik_kepala_cabang = $_REQUEST["nik_kepala_cabang"];

$remark = "";
if (isset($_REQUEST["remark"]))
  $remark = $_REQUEST["remark"];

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
  $query = "insert into data_cabang  set  
				 nama_cabang = '$nama_cabang', 
				 folder = '$folder', 
				 alamat = '$alamat', 
				 telp = '$telp', 
				 fax = '$fax', 
				 situs = '$situs', 
				 email = '$email', 
				 kepala_cabang = '$kepala_cabang', 
				 nik_kepala_cabang = '$nik_kepala_cabang', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' ";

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
  $sql = "select * from data_cabang where id_cabang = '$id_cabang'";
  $result = mysqli_query($koneksi, $sql);
  while ($row = @mysqli_fetch_array($result)) {
    $id_cabang = $row[id_cabang];
    $nama_cabang = $row[nama_cabang];
    $folder = $row[folder];
    $alamat = $row[alamat];
    $telp = $row[telp];
    $fax = $row[fax];
    $situs = $row[situs];
    $email = $row[email];
    $kepala_cabang = $row[kepala_cabang];
    $nik_kepala_cabang = $row[nik_kepala_cabang];
    $remark = $row[remark];
    $created_by = $row[created_by];
    $created_date = $row[created_date];
    $updated_by = $row[updated_by];
    $updated_date = $row[updated_date];
  }

}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Tambah DATA CABANG NEW</title>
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
        document.location.href = "data_cabang_2023_report_view.php?id_cabang=<?php echo $id_cabang ?>&OK=OK";
    }

    function show_wait(areaId) {
        var x = document.getElementById("waitBox").innerHTML;
        document.getElementById(areaId).innerHTML = x;
    }
    //--  

    function focusNext(pKolom, elemName, evt) {

        var id_cabang = document.form1.id_cabang.value;
        var nama_cabang = document.form1.nama_cabang.value;
        var folder = document.form1.folder.value;
        var alamat = document.form1.alamat.value;
        var telp = document.form1.telp.value;
        var fax = document.form1.fax.value;
        var situs = document.form1.situs.value;
        var email = document.form1.email.value;
        var kepala_cabang = document.form1.kepala_cabang.value;
        var nik_kepala_cabang = document.form1.nik_kepala_cabang.value;
        var remark = document.form1.remark.value;
        var created_by = document.form1.created_by.value;
        var created_date = document.form1.created_date.value;
        var updated_by = document.form1.updated_by.value;
        var updated_date = document.form1.updated_date.value;

        evt = (evt) ? evt : event;
        var charCode = (evt.charCode) ? evt.charCode :
            ((evt.which) ? evt.which : evt.keyCode);
        switch (charCode) {
            case 13: //enter 
                if (pKolom != "kode_barang") {
                    document.getElementById(elemName).focus();
                    return false;
                } else {
                    document.location.href = "data_cabang_2023_add.php?id_cabang=" + id_cabang;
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

    function GetNomer() {
        document.location.href = "data_cabang_2023_add.php?id_cabang=<?php echo $id_cabang ?>&GN=OK";
    }

    function panggil(elem) {
        var lain = new Array('nama_cabang', 'folder', 'alamat', 'telp', 'fax', 'situs', 'email', 'kepala_cabang',
            'nik_kepala_cabang', 'remark');

        for (i = 0; i < lain.length; i++) {
            if (lain[i] == elem) {
                document.getElementById(elem).style.background = '#4cff15';
            } else {
                document.getElementById(lain[i]).style.background = '#FFFFFF';
            }
        }
    }

    function cek() {
        var id_cabang = document.form1.id_cabang.value;
        var nama_cabang = document.form1.nama_cabang.value;
        var folder = document.form1.folder.value;
        var alamat = document.form1.alamat.value;
        var telp = document.form1.telp.value;
        var fax = document.form1.fax.value;
        var situs = document.form1.situs.value;
        var email = document.form1.email.value;
        var kepala_cabang = document.form1.kepala_cabang.value;
        var nik_kepala_cabang = document.form1.nik_kepala_cabang.value;
        var remark = document.form1.remark.value;
        if (nama_cabang.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Nama Cabang!");
            document.form1.nama_cabang.focus();
            return false;
        }

        if (folder.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Folder!");
            document.form1.folder.focus();
            return false;
        }

        if (alamat.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Alamat!");
            document.form1.alamat.focus();
            return false;
        }

        if (telp.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Telp!");
            document.form1.telp.focus();
            return false;
        }

        if (fax.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Fax!");
            document.form1.fax.focus();
            return false;
        }

        if (situs.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Situs!");
            document.form1.situs.focus();
            return false;
        }

        if (email.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Email!");
            document.form1.email.focus();
            return false;
        }

        if (kepala_cabang.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Kepala Cabang!");
            document.form1.kepala_cabang.focus();
            return false;
        }

        if (nik_kepala_cabang.length == 0) {
            alert("Anda Harus Mengisikan Data Untuk Nik Kepala Cabang!");
            document.form1.nik_kepala_cabang.focus();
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_cabang_2023_add.php"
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
                            <div align="center">TAMBAH DATA CABANG NEW</div>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>NAMA CABANG</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="nama_cabang"
                                id="nama_cabang" size="30" value="<?php echo $nama_cabang ?>"
                                onKeyPress="return focusNext('nama_cabang','nama_cabang',event)"
                                onFocus="showhint('Nama Cabang Tidak Boleh Kosong !', this, event, '100px');panggil('nama_cabang')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>FOLDER</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="folder"
                                id="folder" size="30" value="<?php echo $folder ?>"
                                onKeyPress="return focusNext('folder','folder',event)"
                                onFocus="showhint('Folder Tidak Boleh Kosong !', this, event, '100px');panggil('folder')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>ALAMAT</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="alamat"
                                id="alamat" size="30" value="<?php echo $alamat ?>"
                                onKeyPress="return focusNext('alamat','alamat',event)"
                                onFocus="showhint('Alamat Tidak Boleh Kosong !', this, event, '100px');panggil('alamat')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>TELP</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="telp"
                                id="telp" size="30" value="<?php echo $telp ?>"
                                onKeyPress="return focusNext('telp','telp',event)"
                                onFocus="showhint('Telp Tidak Boleh Kosong !', this, event, '100px');panggil('telp')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>FAX</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="fax"
                                id="fax" size="30" value="<?php echo $fax ?>"
                                onKeyPress="return focusNext('fax','fax',event)"
                                onFocus="showhint('Fax Tidak Boleh Kosong !', this, event, '100px');panggil('fax')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>SITUS</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="situs"
                                id="situs" size="30" value="<?php echo $situs ?>"
                                onKeyPress="return focusNext('situs','situs',event)"
                                onFocus="showhint('Situs Tidak Boleh Kosong !', this, event, '100px');panggil('situs')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>EMAIL</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="email"
                                id="email" size="30" value="<?php echo $email ?>"
                                onKeyPress="return focusNext('email','email',event)"
                                onFocus="showhint('Email Tidak Boleh Kosong !', this, event, '100px');panggil('email')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>KEPALA CABANG</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="kepala_cabang" id="kepala_cabang" size="30" value="<?php echo $kepala_cabang ?>"
                                onKeyPress="return focusNext('kepala_cabang','kepala_cabang',event)"
                                onFocus="showhint('Kepala Cabang Tidak Boleh Kosong !', this, event, '100px');panggil('kepala_cabang')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>NIK KEPALA CABANG</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="nik_kepala_cabang" id="nik_kepala_cabang" size="30"
                                value="<?php echo $nik_kepala_cabang ?>"
                                onKeyPress="return focusNext('nik_kepala_cabang','nik_kepala_cabang',event)"
                                onFocus="showhint('Nik Kepala Cabang Tidak Boleh Kosong !', this, event, '100px');panggil('nik_kepala_cabang')" />
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td colspan="2"><textarea name="remark" autocomplete="off" id="remark" cols="40" rows="3"
                                onKeyPress="return focusNext('remark','simpan', event)"
                                onFocus="panggil('remark')"><?php echo $remark ?></textarea></td>
                    </tr>
                    <tr>
                        <td align="left" colspan="3">
                            <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"
                                onFocus="panggil('simpan')" />
                            <input type="button" name="view" id="view" value="Close" class="but"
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