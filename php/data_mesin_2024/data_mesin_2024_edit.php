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

$fokus = "id";
if (isset($_REQUEST["fokus"]))
    $fokus = $_REQUEST["fokus"];

$id = "";
if (isset($_REQUEST["id"]))
    $id = $_REQUEST["id"];

$terminal_id = "";
if (isset($_REQUEST["terminal_id"]))
    $terminal_id = $_REQUEST["terminal_id"];

$terminal_location = "";
if (isset($_REQUEST["terminal_location"]))
    $terminal_location = $_REQUEST["terminal_location"];

$denomination_1 = "";
if (isset($_REQUEST["denomination_1"]))
    $denomination_1 = $_REQUEST["denomination_1"];

$denomination_2 = "";
if (isset($_REQUEST["denomination_2"]))
    $denomination_2 = $_REQUEST["denomination_2"];

$denomination_3 = "";
if (isset($_REQUEST["denomination_3"]))
    $denomination_3 = $_REQUEST["denomination_3"];

$denomination_4 = "";
if (isset($_REQUEST["denomination_4"]))
    $denomination_4 = $_REQUEST["denomination_4"];

$kanwil = "";
if (isset($_REQUEST["kanwil"]))
    $kanwil = $_REQUEST["kanwil"];

$area = "";
if (isset($_REQUEST["area"]))
    $area = $_REQUEST["area"];

$zona = "";
if (isset($_REQUEST["zona"]))
    $zona = $_REQUEST["zona"];

$flm_vendor = "";
if (isset($_REQUEST["flm_vendor"]))
    $flm_vendor = $_REQUEST["flm_vendor"];

$created_by = "";
if (isset($_REQUEST["created_by"]))
    $created_by = $_REQUEST["created_by"];

$created_at = "";
if (isset($_REQUEST["created_at"]))
    $created_at = $_REQUEST["created_at"];

$updated_by = "";
if (isset($_REQUEST["updated_by"]))
    $updated_by = $_REQUEST["updated_by"];

$updated_at = "";
if (isset($_REQUEST["updated_at"]))
    $updated_at = $_REQUEST["updated_at"];

$ERROR_MSG = "";
if (isset($_REQUEST["simpan"])) {
    $created_by = $_SESSION["login"];
    $created_at = date("Y-m-d H:i:s");
    $updated_by = $_SESSION["login"];
    $updated_at = date("Y-m-d H:i:s");

    OpenDb();
    $query = "update data_mesin_2024 set  
				 terminal_id = '$terminal_id',  
				 terminal_location = '$terminal_location',  
				 denomination_1 = '$denomination_1',  
				 denomination_2 = '$denomination_2',  
				 denomination_3 = '$denomination_3',  
				 denomination_4 = '$denomination_4',  
				 kanwil = '$kanwil',  
				 area = '$area',  
				 zona = '$zona',  
				 flm_vendor = '$flm_vendor',  
				 updated_by = '$updated_by', 
				 updated_at = '$updated_at' 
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
    from data_mesin_2024 a where id = '$id'";
    $result = mysqli_query($koneksi, $sql);
    while ($row = @mysqli_fetch_array($result)) {
        $id = $row['id'];
        $terminal_id = $row['terminal_id'];
        $terminal_location = $row['terminal_location'];
        $denomination_1 = $row['denomination_1'];
        $denomination_2 = $row['denomination_2'];
        $denomination_3 = $row['denomination_3'];
        $denomination_4 = $row['denomination_4'];
        $kanwil = $row['kanwil'];
        $area = $row['area'];
        $zona = $row['zona'];
        $flm_vendor = $row['flm_vendor'];
        $created_by = $row['created_by'];
        $created_at = $row['created_at'];
        $updated_by = $row['updated_by'];
        $updated_at = $row['updated_at'];
    }

    if (isset($_REQUEST["kanwil"]))
        $kanwil = $_REQUEST["kanwil"];

    if (isset($_REQUEST["area"]))
        $area = $_REQUEST["area"];

    if (isset($_REQUEST["zona"]))
        $zona = $_REQUEST["zona"];

    if (isset($_REQUEST["flm_vendor"]))
        $flm_vendor = $_REQUEST["flm_vendor"];

}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>UPDATE DATA MESIN NEW</title>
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

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

    <script language="javascript">
        $(document).ready(function () {
            $('#kanwil').select2({
                width: '90%'
            });
            $('#area').select2({
                width: '90%'
            });
            $('#zona').select2({
                width: '90%'
            });
            $('#flm_vendor').select2({
                width: '90%'
            });
        });
    </script>

    <script language="javascript">
        function BackView() {
            document.location.href = "data_mesin_2024_report_view.php?id=<?php echo $id ?>&OK=OK";
        }

        function show_wait(areaId) {
            var x = document.getElementById("waitBox").innerHTML;
            document.getElementById(areaId).innerHTML = x;
        }
        //--  

        function focusNext(pKolom, elemName, evt) {

            var id = document.form1.id.value;
            var terminal_id = document.form1.terminal_id.value;
            var terminal_location = document.form1.terminal_location.value;
            var denomination_1 = document.form1.denomination_1.value;
            var denomination_2 = document.form1.denomination_2.value;
            var denomination_3 = document.form1.denomination_3.value;
            var denomination_4 = document.form1.denomination_4.value;
            var kanwil = document.form1.kanwil.value;
            var area = document.form1.area.value;
            var zona = document.form1.zona.value;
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
                        document.location.href = "data_mesin_2024_edit.php?id=" + id;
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
            document.location.href = "data_mesin_2024_edit.php?id=<?php echo $id ?>&GN=OK";
        }

        function panggil(elem) {
            var lain = new Array('id', 'terminal_id', 'terminal_location', 'denomination_1', 'denomination_2',
                'denomination_3', 'denomination_4', 'kanwil', 'area', 'zona');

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
            var terminal_id = document.form1.terminal_id.value;
            var terminal_location = document.form1.terminal_location.value;
            var denomination_1 = document.form1.denomination_1.value;
            var denomination_2 = document.form1.denomination_2.value;
            var denomination_3 = document.form1.denomination_3.value;
            var denomination_4 = document.form1.denomination_4.value;
            var kanwil = document.form1.kanwil.value;
            var area = document.form1.area.value;
            var zona = document.form1.zona.value;

            if (terminal_id.length == 0) {
                alert("Anda Harus Mengisikan Data Untuk Terminal ID!");
                document.form1.terminal_id.focus();
                return false;
            }

            if (terminal_location.length == 0) {
                alert("Anda Harus Mengisikan Data Untuk Terminal Location!");
                document.form1.terminal_location.focus();
                return false;
            }

            if (kanwil.length == 0) {
                alert("Anda Harus Memilih Data Untuk Kanwil!");
                document.form1.kanwil.focus();
                return false;
            }

            if (area.length == 0) {
                alert("Anda Harus Memilih Data Untuk Area!");
                document.form1.area.focus();
                return false;
            }

            if (zona.length == 0) {
                alert("Anda Harus Memilih Data Untuk Zona!");
                document.form1.zona.focus();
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_mesin_2024_edit.php"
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
                            <div align="center">UPDATE DATA MESIN NEW</div>
                        </td>
                    </tr>
                    <input type="hidden" name="id" id="id" value="<?= $id ?>" />
                    <tr>
                        <td width="30%"><strong>Terminal ID</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="terminal_id"
                                id="terminal_id" size="30" value="<?php echo $terminal_id ?>"
                                onKeyPress="return focusNext('terminal_id','terminal_id',event)"
                                onFocus="showhint('Terminal ID Tidak Boleh Kosong !', this, event, '100px');panggil('terminal_id')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Terminal Location</strong></td>
                        <td width="70%" colspan="2"><input type="text" required="" autocomplete="off"
                                name="terminal_location" id="terminal_location" size="30"
                                value="<?php echo $terminal_location ?>"
                                onKeyPress="return focusNext('terminal_location','terminal_location',event)"
                                onFocus="showhint('Terminal Location Tidak Boleh Kosong !', this, event, '100px');panggil('terminal_location')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Denomination 1</strong></td>
                        <td width="70%" colspan="2"><input type="number" autocomplete="off" name="denomination_1"
                                id="denomination_1" size="30" value="<?php echo $denomination_1 ?>"
                                onKeyPress="return focusNext('denomination_1','denomination_1',event)"
                                onFocus="showhint('Denomination 1 Tidak Boleh Kosong !', this, event, '100px');panggil('denomination_1')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Denomination 2</strong></td>
                        <td width="70%" colspan="2"><input type="number" autocomplete="off" name="denomination_2"
                                id="denomination_2" size="30" value="<?php echo $denomination_2 ?>"
                                onKeyPress="return focusNext('denomination_2','denomination_2',event)"
                                onFocus="showhint('Denomination 2 Tidak Boleh Kosong !', this, event, '100px');panggil('denomination_2')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Denomination 3</strong></td>
                        <td width="70%" colspan="2"><input type="number" autocomplete="off" name="denomination_3"
                                id="denomination_3" size="30" value="<?php echo $denomination_3 ?>"
                                onKeyPress="return focusNext('denomination_3','denomination_3',event)"
                                onFocus="showhint('Denomination 2 Tidak Boleh Kosong !', this, event, '100px');panggil('denomination_3')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Denomination 4</strong></td>
                        <td width="70%" colspan="2"><input type="number" autocomplete="off" name="denomination_4"
                                id="denomination_4" size="30" value="<?php echo $denomination_4 ?>"
                                onKeyPress="return focusNext('denomination_4','denomination_4',event)"
                                onFocus="showhint('Denomination 2 Tidak Boleh Kosong !', this, event, '100px');panggil('denomination_4')" />
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Kanwil</strong></td>
                        <td width="70%" colspan="2">
                            <select required="" name="kanwil" id="kanwil" tabindex="13"
                                onKeyPress="return focusNext('kanwil','kanwil',event)"
                                onFocus="showhint('Anda Harus Memilih Kanwil !', this, event, '100px');panggil('kanwil')"
                                onchange="this.form.submit()">
                                <?php
                                OpenDb();
                                $q = "select DISTINCT kanwil from data_mesin_2024 order by kanwil asc";
                                $sql = $koneksi->query($q);
                                while ($row = mysqli_fetch_array($sql)) {
                                    ?>
                                    <option value="<?php echo $row['kanwil'] ?>" <?php echo StringIsSelected($row['kanwil'], $kanwil); ?>>
                                        <?php echo $row['kanwil'] ?>
                                    </option>
                                    <?php
                                }
                                CloseDb();
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Area</strong></td>
                        <td width="70%" colspan="2">
                            <select required="" name="area" id="area" tabindex="13"
                                onKeyPress="return focusNext('area','area',event)"
                                onFocus="showhint('Anda Harus Memilih Area !', this, event, '100px');panggil('area')"
                                onchange="this.form.submit()">
                                <?php
                                OpenDb();
                                $q = "select DISTINCT area from data_mesin_2024 where kanwil = '$kanwil' order by area asc";
                                $sql = $koneksi->query($q);
                                while ($row = mysqli_fetch_array($sql)) {
                                    ?>
                                    <option value="<?php echo $row['area'] ?>" <?php echo StringIsSelected($row['area'], $area); ?>>
                                        <?php echo $row['area'] ?>
                                    </option>
                                    <?php
                                }
                                CloseDb();
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Zona</strong></td>
                        <td width="70%" colspan="2">
                            <select required="" name="zona" id="zona" tabindex="13"
                                onKeyPress="return focusNext('zona','zona',event)"
                                onFocus="showhint('Anda Harus Memilih Zona !', this, event, '100px');panggil('zona')" onchange="this.form.submit()">
                                <?php
                                OpenDb();
                                $q = "select DISTINCT zona from data_mesin_2024 where kanwil = '$kanwil' and area = '$area' order by zona asc";
                                $sql = $koneksi->query($q);
                                while ($row = mysqli_fetch_array($sql)) {
                                    ?>
                                    <option value="<?php echo $row['zona'] ?>" <?php echo StringIsSelected($row['zona'], $zona); ?>>
                                        <?php echo $row['zona'] ?>
                                    </option>
                                    <?php
                                }
                                CloseDb();
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%"><strong>Flm Vendor</strong></td>
                        <td width="70%" colspan="2">
                            <select required="" name="flm_vendor" id="flm_vendor" tabindex="13"
                                onKeyPress="return focusNext('flm_vendor','flm_vendor',event)"
                                onFocus="showhint('Anda Harus Memilih Flm vendor !', this, event, '100px');panggil('flm_vendor')">
                                <?php
                                OpenDb();
                                $q = "select DISTINCT flm_vendor from data_mesin_2024 where kanwil = '$kanwil' and area = '$area' and zona = '$zona'
                                order by flm_vendor asc";
                                $sql = $koneksi->query($q);
                                while ($row = mysqli_fetch_array($sql)) {
                                    ?>
                                    <option value="<?php echo $row['flm_vendor'] ?>" <?php echo StringIsSelected($row['flm_vendor'], $flm_vendor); ?>>
                                        <?php echo $row['flm_vendor'] ?>
                                    </option>
                                    <?php
                                }
                                CloseDb();
                                ?>
                            </select>
                        </td>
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