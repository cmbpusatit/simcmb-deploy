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

$urut = "CREATED_AT";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];

$op = "";
if (isset($_REQUEST["op"]))
    $op = $_REQUEST["op"];

if ($op == "xm8r389xemx23xb2378e23") {    

    $p_xid = decrypt($p_xid);

    $sql = "DELETE FROM cmb_cit.tKursValas WHERE ID = '$p_xid'";    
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
<title>Kurs Valas</title>
<script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="../style/tooltips.css">
<script language="javascript" src="../script/tooltips.js"></script>
<script language="javascript" src="../script/tables.js"></script>
<script language="javascript" src="../script/tools.js"></script>
<script language="javascript">
    function refresh() {
        document.location.href = "kurs_valas_index.php"
    }

    function hapus(xid) {
        if (confirm("Apakah anda yakin akan menghapus data ini?"))
            document.location.href = "kurs_valas_index.php?op=xm8r389xemx23xb2378e23&xid=" + xid;
    }

    function tambah() {
        newWindow('kurs_valas_cu.php', 'Tambah', '500', '325',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function edit(xid) {
        newWindow('kurs_valas_cu.php?xid=' + xid, 'Edit', '500', '325',
            'resizable=1,scrollbars=1,status=0,toolbar=0')
    }

    function change_urut(urut, urutan) {

        if (urutan == "ASC") {
            urutan = "DESC"
        } else {
            urutan = "ASC"
        }

        document.location.href = "kurs_valas_index.php?urut=" + urut + "&urutan=" + urutan +"&page=<?=$page?>&hal=<?=$hal?>&varbaris=" + varbaris;
    }

    function change_page(page) {
        document.location.href = "kurs_valas_index.php?page=" + page + "&hal=" + page +"&urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" + varbaris;
    }

    function change_hal() {
        var hal = document.getElementById("hal").value;
        document.location.href = "kurs_valas_index.php?page=" + hal + "&hal=" + hal +"&urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" + varbaris;
    }

    function change_baris() {
        var varbaris = document.getElementById("varbaris").value;
        document.location.href = "kurs_valas_index.php?urut=<?=$urut?>&urutan=<?=$urutan?>&varbaris=" +varbaris;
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
                                            face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Kurs Valas
                                        </font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"><a href="../../01master.php?modul=B" target="framemain">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp>&nbsp <font size="1" color="#000000"><b>Kurs Valas</b></font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">&nbsp;</td>
                                </tr>
                            </table>
                            <br/><br />

                            <table border="0" cellpadding="0" cellspacing="0" width="95%" align="center"
                                style="padding-left:100px">
                                <!-- TABLE CONTENT -->
                                <tr>
                                    <td width="38%" align="left">
                                    </td>
                                    <input type="hidden" name="total" id="total" value="1" />
                                    <td width="60%" align="right">
                                        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
                                                onMouseOver="showhint('Refresh!', this, event, '50px')" />&nbsp;Refresh</a>&nbsp;&nbsp;

                                        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0"
                                                onMouseOver="showhint('Tambah!', this, event, '50px')" />&nbsp;Tambah</a>
                                    </td>
                                </tr>
                            </table>
                            <br />

                            <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%"
                                align="center" bordercolor="#000000" cellpadding="3" cellspacing="0">
                                <tr height="30" align="center" class="header">
                                    <td width="20" align="center" background="../style/style/formbg2.gif">NO.</td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('KODE','ASC')">KODE
                                        <?php echo change_urut_new('KODE', $urut, $urutan); ?>
                                    </td>
                                    <td width="110" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('NAMA','ASC')">NAMA
                                        <?php echo change_urut_new('NAMA', $urut, $urutan); ?>
                                    </td>
                                    <td width="130" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;"
                                        onClick="change_urut('KURS_TENGAH','ASC')">KURS_TENGAH
                                        <?php echo change_urut_new('KURS_TENGAH', $urut, $urutan); ?>
                                    </td>
                                    <td width="80" onMouseOver="background='../style/formbg2agreen.gif';height=30;"
                                        onMouseOut="background='../style/style/formbg2.gif';height=30;"
                                        background="../style/style/formbg2.gif" style="cursor:pointer;">&nbsp;</td>
                                </tr>
                                <?php
                                $q = "SELECT 
                                a.ID,
                                a.KODE,
                                a.NAMA,
                                a.KURS_TENGAH,
                                a.CREATED_BY,
                                a.CREATED_AT,
                                a.UPDATED_BY,
                                a.UPDATED_AT
                                FROM
                                cmb_cit.tKursValas a";
                                $sql_tot = $koneksi->query($q);

                                $q .= " ORDER BY $urut $urutan LIMIT " . (int) $page * (int) $varbaris . ",$varbaris";

                                $sql = $koneksi->query($q);
                                $total = ceil(mysqli_num_rows($sql_tot) / (int) $varbaris);
                                $jumlah = mysqli_num_rows($sql_tot);

                                if ($total == 0) {
                                    echo '<tr height="25"><td colspan=5 align=center style="font-weight:bold">Data tidak ditemukan</td></tr>';
                                } else {
                                    $no = 1;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        ?>
                                        <tr height="25">
                                            <td align="center"><?php echo $no ?></td>
                                            <td>
                                                <?php
                                                echo $row['KODE'];
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo $row['NAMA'];
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo number_format($row['KURS_TENGAH'],2);
                                                ?>
                                            </td>
                                            <td align="center">
                                                <a href="javascript:edit('<?php echo encrypt($row["ID"]) ?>')"><img
                                                        src="../images/ico/ubah.png" border="0"
                                                        onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
                                                <a href="javascript:hapus('<?php echo encrypt($row["ID"]) ?>')"><img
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
    var spryselect2 = new Spry.Widget.ValidationSelect("hal");
    var spryselect3 = new Spry.Widget.ValidationSelect("varbaris");
</script>