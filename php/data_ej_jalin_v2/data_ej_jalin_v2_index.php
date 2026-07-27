<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_xid = "";
if (isset($_REQUEST["xid"]))
    $p_xid = $_REQUEST["xid"];

$p_vendor = "Vendor-CAKRAWALA";
if (isset($_REQUEST["vendor"]))
    $p_vendor = $_REQUEST["vendor"];

$p_tanggal_ej = date('Y-m-d', strtotime('-1 day'));
;
if (isset($_REQUEST["tanggal_ej"]))
    $p_tanggal_ej = $_REQUEST["tanggal_ej"];

$varbaris = 10;
if (isset($_REQUEST["varbaris"]))
    $varbaris = $_REQUEST["varbaris"];

$page = 0;
if (isset($_REQUEST["page"]))
    $page = $_REQUEST["page"];

$hal = 0;
if (isset($_REQUEST["hal"]))
    $hal = $_REQUEST["hal"];

$op = "";
if (isset($_REQUEST["op"]))
    $op = $_REQUEST["op"];

$urut = "updatedAt";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];

$op = "";
if (isset($_REQUEST["op"]))
    $op = $_REQUEST["op"];

if ($op == "xm8r389xemx23xb2378e23") {    
    $sql = "DELETE FROM tJalinHeaderV2 WHERE processID = '$p_xid'";    
    $result = mysqli_query($koneksi,$sql); 
    
    if($result)
    {
        ?>   
        <script language="JavaScript">   
         refresh();     
        </script>   
        <?php
    }
}    

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<link rel="stylesheet" type="text/css" href="../style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Upload EJ [JALIN]</title>
<script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="../style/tooltips.css">
<script language="javascript" src="../script/tooltips.js"></script>
<script language="javascript" src="../script/tables.js"></script>
<script language="javascript" src="../script/tools.js"></script>
<script language="javascript">
    function refresh() {
        var vendor = document.getElementById("vendor").value;
        var tanggal_ej = document.getElementById("tanggal_ej").value;
        document.location.href = "data_ej_jalin_v2_index.php?tanggal_ej=" + tanggal_ej +
            "&vendor=" + vendor
    }

    function change_vendor() {
        var vendor = document.getElementById("vendor").value;
        var tanggal_ej = document.getElementById("tanggal_ej").value;
        document.location.href = "data_ej_jalin_v2_index.php?tanggal_ej=" + tanggal_ej +"&vendor=" + vendor + "&varbaris=<?=$varbaris?>";
    }

    function change_tanggal() {
        var vendor = document.getElementById("vendor").value;
        var tanggal_ej = document.getElementById("tanggal_ej").value;
        document.location.href = "data_ej_jalin_v2_index.php?tanggal_ej=" + tanggal_ej +"&vendor=" + vendor + "&varbaris=<?=$varbaris?>";
    }

    function hapus(xid) {
        var vendor = document.getElementById("vendor").value;
        var tanggal_ej = document.getElementById("tanggal_ej").value;
        if (confirm("Apakah anda yakin akan menghapus data ini?"))
            document.location.href = "data_ej_jalin_v2_index.php?op=xm8r389xemx23xb2378e23&xid=" + xid +"&tanggal_ej=" + tanggal_ej +"&vendor=" + vendor;
    }

    function upload() {
        var vendor = document.getElementById("vendor").value;
        var tanggal_ej = document.getElementById("tanggal_ej").value;
        newWindow('data_ej_jalin_v2_upload.php?vendor=' + vendor + '&tanggal_ej=' + tanggal_ej, 'UploadEJ', '500', '325',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function edit(xid) {
        newWindow('data_ej_jalin_v2_edit.php?xid=' + xid, 'EditEJ', '500', '325',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function showReplenish(xid) {
        newWindow('data_ej_jalin_v2_replenish.php?xid=' + xid, 'ReplenishEJ', '1200', '800',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function showReturn(xid) {
        newWindow('data_ej_jalin_v2_return.php?xid=' + xid, 'ReturnEJ', '800', '400',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function showWithdrawal(xid) {
        newWindow('data_ej_jalin_v2_withdrawal.php?xid=' + xid, 'WithdrawalEJ', '1200', '800',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function detil_ej2(tgl,cabang) {    
        window.open("laporan_rekon_jalin.php?tanggal_isi="+tgl+"&cabang="+cabang) 
    }   

    function detil_ej2_old(tgl,cabang) {    
        window.open("laporan_rekon_jalin_old.php?tanggal_isi="+tgl+"&cabang="+cabang) 
    }    

    function change_urut(urut, urutan) {
        var vendor = document.getElementById("vendor").value;
        var varbaris = document.getElementById("varbaris").value;

        if (urutan == "ASC") {
            urutan = "DESC"
        } else {
            urutan = "ASC"
        }

        document.location.href = "data_ej_jalin_v2_index.php?vendor=" + vendor + "&urut=" + urut + "&urutan=" + urutan +"&page=<?=$page?>&hal=<?=$hal?>&varbaris=" + varbaris;
    }

    function change_page(page) {
        var vendor = document.getElementById("vendor").value;
        var varbaris = document.getElementById("varbaris").value;
        document.location.href = "data_ej_jalin_v2_index.php?vendor=" + vendor + "&page=" + page + "&hal=" + page +"&urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" + varbaris;
    }

    function change_hal() {
        var vendor = document.getElementById("vendor").value;
        var hal = document.getElementById("hal").value;
        var varbaris = document.getElementById("varbaris").value;
        document.location.href = "data_ej_jalin_v2_index.php?vendor=" + vendor + "&page=" + hal + "&hal=" + hal +"&urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" + varbaris;
    }

    function change_baris() {
        var vendor = document.getElementById("vendor").value;
        var varbaris = document.getElementById("varbaris").value;
        document.location.href = "data_ej_jalin_v2_index.php?vendor=" + vendor + "&urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" +varbaris;
    }
</script>

</head>

<body onload="document.getElementById('vendor').focus()">
    <table border="0" width="100%" height="100%">
        <!-- TABLE BACKGROUND IMAGE -->
        <tr>
            <td align="center" valign="top"
                style="margin:0;padding:0;background-repeat:no-repeat;background-attachment:fixed;margin-left:10">

                <table border="0" width="100%" align="center">
                    <!-- TABLE CENTER -->
                    <tr>
                        <td align="left" valign="top">

                            <table border="0" width="95%" align="center">
                                <tr>
                                    <td align="left">
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif"
                                            style="background-color:#133959">&nbsp;</font>&nbsp;<font size="4"
                                            face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Upload EJ Jalin
                                        </font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"><a href="../../01master.php?modul=B" target="framemain">
                                            <font size="1" color="#000000"><b>RBC</b></font>
                                        </a>&nbsp>&nbsp <font size="1" color="#000000"><b>Upload EJ Jalin</b></font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">&nbsp;</td>
                                </tr>
                            </table>
                            <br /><br />

                            <table border="0" cellpadding="0" cellspacing="0" width="95%" align="center"
                                style="padding-left:100px">
                                <!-- TABLE CONTENT -->
                                <tr>
                                    <td width="38%" align="left">
                                        <strong>Vendor&nbsp;</strong>
                                        <select name="vendor" id="vendor" onchange="change_vendor()">
                                            <?php
                                            $q = "select vendor from cmb_admin2.data_cabang where status_rbc = 'Y'";
                                            $sql = $koneksi->query($q);
                                            while ($row = mysqli_fetch_assoc($sql)) {
                                                ?>
                                                <option value="<?= $row['vendor'] ?>" <?php echo StringIsSelected($row['vendor'], $p_vendor) ?>><?= $row['vendor'] ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <input type="hidden" name="total" id="total" value="1" />
                                    <td width="60%" align="right">
                                        <a href="JavaScript:detil_ej2('<?=$p_tanggal_ej?>','<?=$p_vendor?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Laporan Rekonsiliasi EJ Jalin !', this, event, '80px')" />Lap.Rekon EJ Jalin</a>
                                        <a href="JavaScript:detil_ej2_old('<?=$p_tanggal_ej?>','<?=$p_vendor?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Laporan Rekonsiliasi EJ Jalin OLD !', this, event, '80px')" />Lap.Rekon EJ Jalin OLD</a>
                                        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
                                                onMouseOver="showhint('Refresh!', this, event, '50px')" />&nbsp;Refresh</a>&nbsp;&nbsp;

                                        <a href="JavaScript:upload()"><img src="../images/ico/upload.png" border="0"
                                                onMouseOver="showhint('Upload!', this, event, '50px')" />&nbsp;Upload</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="38%" align="left" colspan="2">
                                        <strong>Tanggal EJ&nbsp;</strong>
                                        <input type="date" name="tanggal_ej" id="tanggal_ej"
                                            value="<?php echo $p_tanggal_ej ?>" onchange="change_tanggal()" />
                                    </td>
                                </tr>
                            </table>
                            <br />
                            <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%"
                                align="center" bordercolor="#000000" cellpadding="3" cellspacing="0">
                                <tr height="30" align="center" class="header">
                                    <td width="20" align="center" background="../style/style/formbg2.gif">No.</td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('TID','ASC')">TID
                                        <?php echo change_urut_new('TID', $urut, $urutan); ?>
                                    </td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('repAmount','ASC')">Replenishment
                                        <?php echo change_urut_new('repAmount', $urut, $urutan); ?>
                                    </td>
                                    <td width="130" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('wSumAmount','ASC')">Withdrawal
                                        <?php echo change_urut_new('wSumAmount', $urut, $urutan); ?>
                                    </td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('retAmount','ASC')">Return 1 <br>(Return dari file EJ)
                                        <?php echo change_urut_new('retAmount', $urut, $urutan); ?>
                                    </td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('retAmount2','ASC')">Return 2 <br> (Replenishment - Withdrawal)
                                        <?php echo change_urut_new('retAmount2', $urut, $urutan); ?>
                                    </td>
                                    <td width="150" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('updatedAt','ASC')">Status
                                        <?php echo change_urut_new('updatedAt', $urut, $urutan); ?>
                                    </td>
                                    <td width="80" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;">&nbsp;</td>
                                </tr>
                                <?php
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
                                updatedAt,
                                startUpload,
                                endUpload,
                                (a.repAmount-(a.wSumAmount*a.denomination)) retAmount2
                                FROM
                                tJalinHeaderV2 a
                                where
                                a.vendorCode = '$p_vendor'
                                and a.ejDate = '$p_tanggal_ej'";
                                $sql_tot = $koneksi->query($q);

                                $q .= " ORDER BY $urut $urutan LIMIT " . (int) $page * (int) $varbaris . ",$varbaris";

                                $sql = $koneksi->query($q);
                                $total = ceil(mysqli_num_rows($sql_tot) / (int) $varbaris);
                                $jumlah = mysqli_num_rows($sql_tot);

                                if ($total == 0) {
                                    echo '<tr height="25"><td colspan=8 align=center style="font-weight:bold">Data tidak ditemukan</td></tr>';
                                } else {
                                    $no = 1;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        ?>
                                        <tr height="25">
                                            <td align="center"><?php echo $no ?></td>
                                            <td>
                                                <?php
                                                echo $row['TID'];
                                                echo '<br>' . $row['location'];
                                                echo '<br>Rp. ' . number_format($row['denomination']);
                                                echo '<br>' . $row['vendorCode'];
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo 'EJ_Date : ' . date('d M Y', strtotime($row['ejDate']));
                                                echo '<br>Journal_Time : ' . date('d M Y H:i:s', strtotime($row['repJournalTime']));
                                                echo '<br>Trace_Num : ' . $row['repTraceNumber'];
                                                echo '<br><a href="javascript:showReplenish('.$row['processID'].')">Rp. ' . number_format($row['repAmount']) . '</a>';
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo '<a href="javascript:showWithdrawal('.$row['processID'].')">' . date('d M Y H:i:s', strtotime($row['wJournalStart'])) . ' s/d ' . date('d M Y H:i:s', strtotime($row['wJournalEnd'])) . '</a>';
                                                echo '<br>Rp. ' . number_format($row['wSumAmount2']);
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo 'Journal_Time : ' . date('d M Y H:i:s', strtotime($row['retJournalTime']));
                                                echo '<br>Trace_Num : ' . $row['retTraceNumber'];
                                                echo '<br><a href="javascript:showReturn('.$row['processID'].')">Rp. ' . number_format($row['retAmount']) . '</a>';
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo 'Rp. ' . number_format($row['retAmount2']);
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo $row['updatedBy'];
                                                echo '<br>' . date('d M Y H:i:s', strtotime($row['startUpload'])) . ' s/d ' . date('d M Y H:i:s', strtotime($row['endUpload']));
                                                ?>
                                            </td>
                                            <td align="center">
                                                <a href="javascript:edit('<?php echo $row["processID"] ?>')"><img
                                                        src="../images/ico/ubah.png" border="0"
                                                        onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
                                                <a href="javascript:hapus('<?php echo $row["processID"] ?>')"><img
                                                        src="../images/ico/hapus.png" border="0"
                                                        onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>
                                            </td>
                                        </tr>
                                        <?php
                                        $no += 1;
                                    }
                                }

                                ?>
                                <!-- END TABLE CONTENT -->
                            </table>
                            <script language='JavaScript'>
                                Tables('table', 1, 0);
                            </script>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table border="0" width="95%" align="center" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="30%" align="left">Halaman
                                        <select name="hal" id="hal" onChange="change_hal">
                                            <?php
                                            if ($total == 0) {
                                                $total = 1;
                                            }

                                            for ($m = 0; $m < $total; $m++) {
                                                ?>
                                                <option value="<?php echo $m ?>" <?php echo IntIsSelected($hal, $m); ?>>
                                                    <?php echo $m + 1 ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        dari <?php echo $total ?> halaman

                                    </td>
                                    <td width="30%" align="right">Jumlah baris per halaman
                                        <select name="varbaris" id="varbaris" onChange="change_baris()">
                                            <?php
                                            if ($jumlah < 10) {
                                                $jumlah = 10;
                                            }

                                            for ($m = 10; $m <= $jumlah; $m++) {
                                                ?>
                                                <option value="<?php echo $m ?>" <?php echo IntIsSelected($hal, $m); ?>>
                                                    <?php echo $m ?>
                                                </option>
                                                <?php
                                            }
                                            ?>

                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- END TABLE CENTER -->
                </table>


            </td>
        </tr>
        <!-- END TABLE BACKGROUND IMAGE -->
    </table>
</body>

</html>
<script language="javascript">
    var spryselect1 = new Spry.Widget.ValidationSelect("vendor");
    var spryselect2 = new Spry.Widget.ValidationSelect("hal");
    var spryselect3 = new Spry.Widget.ValidationSelect("varbaris");
</script>