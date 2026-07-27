<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_xid = '';
if(isset($_REQUEST['xid']))
    $p_xid = $_REQUEST['xid'];

$p_xid2 = '';
if(isset($_REQUEST['xid2']))
    $p_xid2 = $_REQUEST['xid2'];

$p_vendorcode = '';
if(isset($_REQUEST['p_vendorcode']))
    $p_vendorcode = $_REQUEST['p_vendorcode'];

$p_ejdate = '';
if(isset($_REQUEST['p_ejdate']))
    $p_ejdate = $_REQUEST['p_ejdate'];

$p_tid = '';
if(isset($_REQUEST['p_tid']))
    $p_tid = $_REQUEST['p_tid'];

$p_location = '';
if(isset($_REQUEST['p_location']))
    $p_location = $_REQUEST['p_location'];

$p_denomination = '';
if(isset($_REQUEST['p_denomination']))
    $p_denomination = $_REQUEST['p_denomination'];

if(isset($_REQUEST['simpan']))
{

    $updatedBy = $_SESSION['login'];
    $updatedAt = date('Y-m-d H:i:s');

    $q = "UPDATE tJalinHeaderV2
    SET
    vendorCode = '$p_vendorcode',
    ejDate = '$p_ejdate',
    TID = '$p_tid',
    location = '$p_location',
    denomination = '$p_denomination',
    updatedBy = '$updatedBy',
    updatedAt = '$updatedAt'
    WHERE
    processID = '$p_xid'
    ";
    $sql = $koneksi->query($q);

    if($sql)
    {
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php
    }
    else
    {
        ?>   
        <script language="JavaScript">   
        alert('Ada kesalahan dalam proses edit, silahkan kontak administrator SIM untuk info lebih lanjut..')
        </script>   
        <?php
    }
}

$q = "SELECT 
a.processID ,
a.vendorCode ,
a.ejDate ,
a.TID ,
a.location ,
a.denomination ,
a.repTraceNumber ,
a.repJournalTime ,
a.repAmount ,
a.retTraceNumber ,
a.retJournalTime ,
a.retAmount ,
a.wJournalStart ,
a.wJournalEnd ,
a.wSumAmount ,
(a.wSumAmount*a.denomination) wSumAmount2,
createdAt,
updatedBy,
updatedAt
FROM
tJalinHeaderV2 a
where
a.processID = '$p_xid'";
$sql = $koneksi->query($q);
$data = mysqli_fetch_array($sql);

?>
<html>

<head>
    <title>SIM [Edit EJ Jalin]</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="JavaScript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function cek_form() {
            var p_ejdate = document.edit_jalin.p_ejdate.value;
            var p_tid = document.edit_jalin.p_tid.value;
            var p_location = document.edit_jalin.p_location.value;
            var p_denomination = document.edit_jalin.p_denomination.value;

            if (p_ejdate.length == 0) {
                alert("EJ_Date tidak boleh kosong");
                document.edit_jalin.p_ejdate.focus()
                return false;
            }

            if (p_tid.length == 0) {
                alert("TID tidak boleh kosong");
                document.edit_jalin.p_tid.focus()
                return false;
            }

            if (p_location.length == 0) {
                alert("Location tidak boleh kosong");
                document.edit_jalin.p_location.focus()
                return false;
            }

            if (p_denomination.length == 0) {
                alert("Denomination tidak boleh kosong");
                document.edit_jalin.p_denomination.focus()
                return false;
            }

        }

        function panggil(elem) {
            var lain = new Array('p_vendorcode', 'p_ejdate', 'p_tid', 'p_location', 'p_denomination');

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

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('p_vendorcode').focus()">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Edit EJ Jalin :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <form action="data_ej_jalin_v2_edit.php" method="post" name="edit_jalin" onSubmit="return cek_form()" enctype="multipart/form-data">
                    <input type="hidden" name="xid" id="xid" value="<?php echo $p_xid?>" />
                    <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                        <!-- TABLE CONTENT -->
                        <tr>
                            <td width="20%"><strong>Vendor_Code</strong></td>
                            <td>
                                <select name="p_vendorcode" id="p_vendorcode" onFocus="panggil('p_vendorcode')">
                                    <?php
                                    $q = "select vendor from cmb_admin2.data_cabang where status_rbc = 'Y'";
                                    $sql = $koneksi->query($q);
                                    while ($row = mysqli_fetch_assoc($sql)) {
                                        ?>
                                        <option value="<?= $row['vendor'] ?>" <?php echo StringIsSelected($row['vendor'], $data['vendorCode']) ?>><?= $row['vendor'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>EJ_Date</strong></td>
                            <td>
                                <input type="text" name="p_ejdate" id="p_ejdate" onFocus="panggil('p_ejdate')" value="<?=$data['ejDate']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>TID</strong></td>
                            <td>
                                <input type="text" name="p_tid" id="p_tid" onFocus="panggil('p_tid')" value="<?=$data['TID']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Location</strong></td>
                            <td>
                                <input type="text" name="p_location" id="p_location" onFocus="panggil('p_location')" value="<?=$data['location']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Denomination</strong></td>
                            <td>
                                <input type="text" name="p_denomination" id="p_denomination" onFocus="panggil('p_denomination')" value="<?=$data['denomination']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div align="center">
                                    <input type="submit" value="Simpan" name="simpan" id="simpan" class="but">&nbsp;
                                    <input type="button" value="Tutup" name="batal" class="but"
                                        onClick="window.close();">
                                </div>
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
            <td width="28" background="../images/default/bgpop_06a.jpg">&nbsp;</td>
        </tr>
        <tr height="28">
            <td width="28" background="../images/default/bgpop_07.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_08a.jpg">&nbsp;</td>
            <td width="28" background="../images/default/bgpop_09.jpg">&nbsp;</td>
        </tr>
    </table>
</body>

</html>
<script language="javascript">
    var spryselect1 = new Spry.Widget.ValidationSelect("p_vendorcode");
</script>