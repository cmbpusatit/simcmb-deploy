<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../classes/tc_calendar.php");
$user = $_SESSION['login'];
$now = date('Y-m-d H:i:s');

$kode = "";
if (isset($_REQUEST["kode"]))
    $kode = $_REQUEST["kode"];

$nama = "";
if (isset($_REQUEST["nama"]))
    $nama = $_REQUEST["nama"];

$jabatan = "";
if (isset($_REQUEST["jabatan"]))
    $jabatan = $_REQUEST["jabatan"];

if (isset($_REQUEST['simpan'])) {

    $q = "UPDATE
    db_cit.report_parameter
    SET
    NAMA = '$nama',
    KETERANGAN = '$jabatan',
    UPDATED_BY = '$user',
    UPDATED_AT = '$now'
    WHERE
    KODE = '$kode'";

    $sql = $koneksi->query($q);

    if ($sql) {
        ?>
        <script language="JavaScript">
            alert('Berhasil update data')
            location.href = "report_parameter_index.php"  
        </script>
        <?php
    }

}

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <link rel="stylesheet" type="text/css" href="../style/calendar-green.css">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Setting Parameter Laporan</title>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="javascript" src="../script/tooltips.js"></script>
    <script src="../script/validasi.js" language="javascript"></script>
    <script src="../script/tables.js" language="javascript"></script>
    <script language="javascript">
        function focusNext(elemName, evt) {
            evt = (evt) ? evt : event;
            var charCode = (evt.charCode) ? evt.charCode :
                ((evt.which) ? evt.which : evt.keyCode);
            if (charCode == 13) {
                document.getElementById(elemName).focus();
                return false;
            }
            return true;
        }

        function panggil(elem) {
            var lain = new Array('kode', 'nama', 'jabatan');

            for (i = 0; i < lain.length; i++) {
                if (lain[i] == elem) {
                    document.getElementById(elem).style.background = '#4cff15';
                } else {
                    document.getElementById(lain[i]).style.background = '#FFFFFF';
                }
            }
        }
    </script>
</head>

<body onLoad="document.getElementById('kode').focus()">
    <table border="0" width="100%" height="100%">
        <!-- TABLE BACKGROUND IMAGE -->
        <tr>
            <td align="center" valign="top" background="" style="background-repeat:no-repeat">

                <table border="0" width="100%" align="center">
                    <!-- TABLE CENTER -->
                    <tr height="300">
                        <td align="left" valign="top">
                            <table border="0" width="100%" align="center">
                                <!-- TABLE TITLE -->
                                <tr>
                                    <td align="right">
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif"
                                            style="background-color:#ffcc66">&nbsp;</font>&nbsp;<font size="4"
                                            face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Setting Parameter
                                            Laporan</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right">
                                        <font size="1" color="#000000"><b>CIT</b></font>&nbsp>&nbsp
                                        <font size="1" color="#000000"><b>Setting Parameter Laporan</b></font>
                                </tr>
                                <tr>
                                    <td align="left">&nbsp;</td>
                                </tr>
                            </table><br />

                            <form name="main" method="post">
                                <table border="0" height="100%" cellspacing="2" cellpadding="2" align="center">
                                    <tr>
                                        <td valign="top" width="35%">
                                            <fieldset style="background:url(images/bttablelong.png)">
                                                <legend></legend>
                                                <table border="0" cellpadding="2" cellspacing="2" width="100%"
                                                    align="center">
                                                    <tr>
                                                        <td width="12%" align="left"><strong>Kode </strong></td>
                                                        <td colspan="2">
                                                            <select name="kode" id="kode" required style="width:180px"
                                                                onKeyPress="return focusNext('nama', event)"
                                                                onFocus="showhint('Kode harus dipilih !', this, event, '100px');panggil('kode')">
                                                                <option value="">--Pilih--</option>
                                                                <?php
                                                                $q = "SELECT
                                                                DISTINCT
                                                                KODE
                                                                FROM
                                                                db_cit.report_parameter
                                                                ORDER BY
                                                                ID";

                                                                $sql = $koneksi->query($q);

                                                                while ($row = $sql->fetch_array()) {
                                                                    ?>
                                                                    <option value="<?= $row['KODE'] ?>"><?= $row['KODE'] ?>
                                                                    </option>
                                                                    <?php
                                                                }
                                                                ?>

                                                            </select>&nbsp;
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top"><strong>Nama</strong></td>
                                                        <td colspan="2"><input type="text" required=""
                                                                autocomplete="off" name="nama" id="nama" size="30"
                                                                value="<?php echo $nama ?>"
                                                                onKeyPress="return focusNext('jabatan', event)"
                                                                onFocus="showhint('Nama Tidak Boleh Kosong !', this, event, '100px');panggil('nama')" />
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top"><strong>Jabatan</strong> </td>
                                                        <td colspan="2"><input type="text" required=""
                                                                autocomplete="off" name="jabatan" id="jabatan" size="30"
                                                                value="<?php echo $jabatan ?>"
                                                                onKeyPress="return focusNext('simpan', event)"
                                                                onFocus="showhint('Jabatan Tidak Boleh Kosong !', this, event, '100px');panggil('jabatan')" />
                                                        </td>
                                                    </tr>
                                                    <tr height="30">
                                                        <td colspan="3" align="center">
                                                            <input type="submit" class="but" name="simpan" id="simpan"
                                                                value="Simpan" />
                                                        </td>
                                                    </tr>
                                                </table>
                                            </fieldset>
                                        </td>

                                        <td>
                                            <table border="0" width="100%" class="tab" id="table">
                                                <tr height="30">
                                                    <td class="header" align="center" width="4%">No</td>
                                                    <td class="header" align="center" width="*">Parameter</td>
                                                </tr>
                                                <?php
                                                $q = "SELECT
                                                KODE,
                                                NAMA,
                                                KETERANGAN
                                                FROM
                                                db_cit.report_parameter
                                                ORDER BY ID";
                                                $sql = $koneksi->query($q);
                                                $no = 1;
                                                while ($row = $sql->fetch_array()) {
                                                    ?>
                                                    <tr height="25">
                                                        <td align="center"><?= $no++ ?></td>
                                                        <td><input type="text" name="v_kode" id="v_kode" size="20"
                                                                readonly="readonly" style="background-color:#CCCCCC"
                                                                value="<?= $row['KODE'] ?>" />
                                                            <input type="text" name="v_nama" id="v_nama" size="20"
                                                                readonly="readonly" style="background-color:#CCCCCC"
                                                                value="<?= $row['NAMA'] ?>" />
                                                            <input type="text" name="v_jabatan" id="v_jabatan" size="20"
                                                                readonly="readonly" style="background-color:#CCCCCC"
                                                                value="<?= $row['KETERANGAN'] ?>" />
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>

                                            </table>
                                            <script language='JavaScript'>
                                                Tables('table', 1, 0);
                                            </script>
                                        </td>
                                    </tr>

                                </table>
                            </form>
                        </td>
                    </tr>
                </table>
                <!-- EOF CONTENT -->
            </td>
        </tr>
    </table>

</body>

</html>