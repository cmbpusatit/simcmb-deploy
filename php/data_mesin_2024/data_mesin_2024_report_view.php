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

$id = "";
if (isset($_REQUEST["id"]))
    $id = $_REQUEST["id"];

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

$is_active = "";
if (isset($_REQUEST["is_active"]))
    $is_active = $_REQUEST["is_active"];

$terminal_id = "";
if (isset($_REQUEST["terminal_id"]))
    $terminal_id = $_REQUEST["terminal_id"];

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

$varbaris = 15;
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

if ($op == "xm8r389xemx23xb2378e23") {
    $sql = "DELETE FROM cmb_admin2.data_mesin_2024 WHERE id = '$id'";
    $result = mysqli_query($koneksi, $sql);
}

if ($op == "xm8r389xemx23xb2378e23_ubah_status") {

    $stat = 1;
    if ($is_active == 1) {
        $stat = 0;
    }

    $sql = "UPDATE cmb_admin2.data_mesin_2024 SET is_active = '$stat' WHERE id = '$id'";
    $result = mysqli_query($koneksi, $sql);

    $is_active = '';

}

$urut = "flm_vendor,terminal_id";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "ASC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<link rel="stylesheet" type="text/css" href="../style/style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title> DATA MESIN 2024 </title>
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<script src="../script/script/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../script/script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
<link href="calendar.css" rel="stylesheet" type="text/css" />
<script language="javascript" src="../calendar.js"></script>
<script language="javascript" src="../script/script/tooltips.js"></script>
<script language="javascript" src="../script/script/tables.js"></script>
<script language="javascript" src="../script/script/tools.js"></script>
<link rel="stylesheet" href="../select/chosen.css">
<script language="javascript" src="../select/jquery.js"></script>
<script src="../select/chosen.jquery.js"></script>
<script src="../select/jquery-ui.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('.s2').select2({
        width: '50%'
    });
});
</script>
<script language="javascript">
function panggil(elem) {
    var lain = new Array('hr', 'bln', 'thn');
    for (i = 0; i < lain.length; i++) {
        if (lain[i] == elem) {
            document.getElementById(elem).style.background = '#4cff15';
        } else {
            document.getElementById(lain[i]).style.background = '#FFFFFF';
        }
    }
}

function refresh() {
    document.location.href =
        "data_mesin_2024_report_view.php?page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function hapus(id) {
    if (confirm("Apakah anda yakin akan menghapus Data ini?"))
        document.location.href = "data_mesin_2024_report_view.php?id=" + id +
        "&op=xm8r389xemx23xb2378e23&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function ubah_status(id, stat) {
    if (confirm("Apakah anda yakin akan mengubah status Data ini?"))
        document.location.href = "data_mesin_2024_report_view.php?id=" + id +
        "&is_active=" + stat +
        "&op=xm8r389xemx23xb2378e23_ubah_status&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function change_urut(urut, urutan) {
    var varbaris = document.getElementById("varbaris").value;

    if (urutan == "ASC") {
        urutan = "DESC"
    } else {
        urutan = "ASC"
    }

    document.location.href =
        "data_mesin_2024_report_view.php?flm_vendor=<?= $flm_vendor ?>&kanwil=<?= $kanwil ?>&area=<?= $area ?>&zona=<?= $zona ?>&is_active=<?= $is_active ?>&terminal_id=<?= $terminal_id ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=" +
        urut + "&urutan=" + urutan + ""
}

function upload() {
    newWindow("data_mesin_2024_import.php?id=<?php echo $id ?>&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function view(id) {
    newWindow("data_mesin_2024_detil.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "800",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function edit(id) {
    newWindow("data_mesin_2024_edit.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function cetak_xls(urut, urutan) {
    var total = document.getElementById("total").value;
    newWindow(
        "data_mesin_2024_report_cetak_xls.php?kanwil=<?= $kanwil ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>",
        "CetakData", "790", "650", "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function change_hal() {
    var hal = document.getElementById("hal").value;
    var varbaris = document.getElementById("varbaris").value;
    document.location.href =
        "data_mesin_2024_report_view.php?flm_vendor=<?= $flm_vendor ?>&kanwil=<?= $kanwil ?>&area=<?= $area ?>&zona=<?= $zona ?>&is_active=<?= $is_active ?>&terminal_id=<?= $terminal_id ?>&id=<?php echo $id ?>&page=" +
        hal +
        "&hal=" + hal + "&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function change_baris() {
    var varbaris = document.getElementById("varbaris").value;
    document.location.href =
        "data_mesin_2024_report_view.php?flm_vendor=<?= $flm_vendor ?>&kanwil=<?= $kanwil ?>&area=<?= $area ?>&zona=<?= $zona ?>&is_active=<?= $is_active ?>&terminal_id=<?= $terminal_id ?>&id=<?php echo $id ?>&page=0&hal=0&varbaris=" +
        varbaris +
        "&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}
</script>
</head>

<body onload="document.getElementById('id').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <?php include("../inc_all_header_new.php"); ?>
        <TR height=5>
            <TD colspan=2>

                <font size=3>
                    DATA MESIN 2024
                </font>
            </TD>
        </TR>
        <TR height=3 bgcolor=gray>
            <TD colspan=2></TD>
        </TR>
        <tr height=30 valign=top>
            <td width="60%">
                <input type="hidden" name="total" id="total" value="<?php echo $total ?>" />
                <form id="form1" name="form1" enctype="multipart/form-data" method="post"
                    action="data_mesin_2024_report_view.php">
                    <table width="100%">
                        <tr>
                            <td width="30%"><strong>FLM Vendor</strong></td>
                            <td width="70%" colspan="2">
                                <select name="flm_vendor" id="flm_vendor" class="s2" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $flm_vendor); ?>>All FLM Vendor
                                    </option>
                                    <?php
                                    $sql = "select DISTINCT flm_vendor from data_mesin_2024 order by flm_vendor asc";
                                    $result = mysqli_query($koneksi, $sql);
                                    while ($row = mysqli_fetch_array($result)) {
                                        ?>
                                    <option value="<?php echo $row['flm_vendor'] ?>"
                                        <?php echo StringIsSelected($row['flm_vendor'], $flm_vendor); ?>>
                                        <?php echo $row['flm_vendor'] ?> </option>
                                    <?php
                                    }
                                    ?>
                                </select>

                        </tr>
                        <tr>
                            <td width="30%"><strong>KANWIL</strong></td>
                            <td width="70%" colspan="2">
                                <select name="kanwil" id="kanwil" class="s2" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $kanwil); ?>>All Kanwil</option>
                                    <?php
                                    $sql = "select DISTINCT kanwil from data_mesin_2024 where (kanwil <> '#N/A' and kanwil <> ' ') order by kanwil asc";
                                    $result = mysqli_query($koneksi, $sql);
                                    while ($row = mysqli_fetch_array($result)) {
                                        ?>
                                    <option value="<?php echo $row['kanwil'] ?>"
                                        <?php echo StringIsSelected($row['kanwil'], $kanwil); ?>>
                                        <?php echo $row['kanwil'] ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>

                        </tr>
                        <tr>
                            <td width="30%"><strong>AREA</strong></td>
                            <td width="70%" colspan="2">
                                <select name="area" id="area" class="s2" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $area); ?>>All Area</option>
                                    <?php
                                    $sql_run = "1=1 and (area <> '#N/A' and area <> ' ')";
                                    if ($kanwil != '') {
                                        $sql_run.= " and kanwil = '$kanwil'";
                                    }

                                    $sql = "select DISTINCT area from data_mesin_2024 where $sql_run order by area asc";
                                    $result = mysqli_query($koneksi, $sql);
                                    while ($row = mysqli_fetch_array($result)) {
                                        ?>
                                    <option value="<?php echo $row['area'] ?>"
                                        <?php echo StringIsSelected($row['area'], $area); ?>>
                                        <?php echo $row['area'] ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>

                        </tr>
                        <tr>
                            <td width="30%"><strong>ZONA</strong></td>
                            <td width="70%" colspan="2">
                                <select name="zona" id="zona" class="s2" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $zona); ?>>All Zona</option>
                                    <?php
                                    $sql_run = "1=1 and (zona <> '#N/A' and zona <> ' ')";
                                    if ($kanwil != '') {
                                        $sql_run .= " and kanwil = '$kanwil'";
                                    }

                                    if ($area != '') {
                                        $sql_run .= " and area = '$area'";
                                    }

                                    $sql = "select DISTINCT zona from data_mesin_2024 where $sql_run order by zona asc";
                                    $result = mysqli_query($koneksi, $sql);
                                    while ($row = mysqli_fetch_array($result)) {
                                        ?>
                                    <option value="<?php echo $row['zona'] ?>"
                                        <?php echo StringIsSelected($row['zona'], $zona); ?>>
                                        <?php echo $row['zona'] ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>

                        </tr>
                        <tr>
                            <td width="30%"><strong>STATUS</strong></td>
                            <td width="70%" colspan="2">
                                <select name="is_active" id="is_active" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $is_active); ?>>All Status</option>
                                    <option value="1" <?php echo StringIsSelected("1", $is_active); ?>>
                                        AKTIF
                                    </option>
                                    <option value="0" <?php echo StringIsSelected("0", $is_active); ?>>
                                        TIDAK AKTIF
                                    </option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%"><strong>TERMINAL ID</strong></td>
                            <td width="70%" colspan="2">
                                <input type="text" name="terminal_id" id="terminal_id"
                                    value="<?php echo $terminal_id ?>" placeholder="Cari Terminal ID..."
                                    autocomplete="off" />
                                &nbsp; <strong>Total <span id="sum_total">0</span> Data</strong>
                            <td>
                        </tr>
                        <tr>
                            <td width="30%"></td>
                            <td width="70%" colspan="2">
                                <input type="button" name="sync_data" id="sync_data"
                                    value="Sinkronkan ke database cabang" onclick="sync_data()"/>
                            <td>
                        </tr>
                    </table>
                </form>
            </td>
            <td align="right">
                <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint
        ('Refresh!', this, event, '50px')" />Refresh</a>
                <a href="JavaScript:upload()"><img src="../images/ico/upload.png" border="0"
                        onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>
                <!-- <a
                    href="data_mesin_2024_report_cetak_xls.php?urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>&varbaris=<?php echo $varbaris ?>&page=<?php echo $page ?>&total=<?php echo $total ?>"><IMG
                        src="../images/ico/excel.png" border=0>Cetak XLS</A> -->
            </td>
        </tr>
        <tr valign=top>
            <td colspan=2>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center"
                    bordercolor="#000000" />
        <tr height="30" align="center" class="header">
            <td align="center" background="../style/style/formbg2.gif">NO</td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('flm_vendor','<?php echo $urutan ?>')">
                FLM VENDOR<?php echo change_urut_new('flm_vendor', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('terminal_id','<?php echo $urutan ?>')">
                TERMINAL ID<?php echo change_urut_new('terminal_id', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('terminal_location','<?php echo $urutan ?>')">
                TERMINAL LOCATION<?php echo change_urut_new('terminal_location', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('denomination_1','<?php echo $urutan ?>')">
                DENOMINATION 1<?php echo change_urut_new('denomination_1', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('denomination_2','<?php echo $urutan ?>')">
                DENOMINATION 2<?php echo change_urut_new('denomination_2', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('denomination_3','<?php echo $urutan ?>')">
                DENOMINATION 3<?php echo change_urut_new('denomination_3', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('denomination_4','<?php echo $urutan ?>')">
                DENOMINATION 4<?php echo change_urut_new('denomination_4', $urut, $urutan); ?></td>
            <td width="*">STATUS</td>
            <td width="70px">AKSI</td>
        </tr>
        <?php
        $sql_tot = "SELECT a.id,
    a.id,
    a.flm_vendor,
    a.terminal_id,
    a.terminal_location,
    a.denomination_1,
    a.denomination_2,
    a.denomination_3,
    a.denomination_4,
    a.is_active
    FROM cmb_admin2.data_mesin_2024 a where 1=1 ";

        if ($flm_vendor != '') {
            $sql_tot .= " and flm_vendor='$flm_vendor'";
        }

        if ($kanwil != '') {
            $sql_tot .= " and kanwil='$kanwil'";
        }

        if ($area != '') {
            $sql_tot .= " and area='$area'";
        }

        if ($zona != '') {
            $sql_tot .= " and zona='$zona'";
        }
        
        if ($is_active != '') {
            $sql_tot .= " and is_active='$is_active'";
        }

        if ($terminal_id != '') {
            $sql_tot .= " and terminal_id like '%$terminal_id%'";
        }

        $sql = "SELECT 
    a.id,
    a.flm_vendor,
    a.terminal_id,
    a.terminal_location,
    a.denomination_1,
    a.denomination_2,
    a.denomination_3,
    a.denomination_4,
    a.is_active,
    case when a.is_active = 1 then 'AKTIF' else 'TIDAK AKTIF' end status_aktif
    FROM cmb_admin2.data_mesin_2024 a  where 1=1 ";

        if ($flm_vendor != '') {
            $sql .= "and flm_vendor='$flm_vendor'";
        }

        if ($kanwil != '') {
            $sql .= "and kanwil='$kanwil'";
        }

        if ($area != '') {
            $sql .= "and area='$area'";
        }

        if ($zona != '') {
            $sql .= " and zona='$zona'";
        }

        if ($is_active != '') {
            $sql .= " and is_active='$is_active'";
        }

        if ($terminal_id != '') {
            $sql .= " and terminal_id like '%$terminal_id%'";
        }

        $sql .= " ORDER BY $urut $urutan LIMIT " . (int) $page * (int) $varbaris . ",$varbaris";

        $result_tot = mysqli_query($koneksi, $sql_tot);
        $total = ceil(mysqli_num_rows($result_tot) / (int) $varbaris);
        $jumlah = mysqli_num_rows($result_tot);

        $akhir = ceil($jumlah / 5) * 5;
        $result = mysqli_query($koneksi, $sql);
        ?><input type="hidden" name="total" id="total" value="<?php echo $total ?>" /> <?php
          if ($page == 0)
              $cnt = 1;
          else
              $cnt = (int) $page * (int) $varbaris + 1;

          $all_data = $jumlah;

          if ($jumlah == 0) {

              ?>
        <tr height="25">
            <td colspan="10" style="text-align:center;"><b>Data Tidak Ditemukan</b></td>
        </tr>
        <?php

          } else {

              while ($row = mysqli_fetch_array($result)) {
                  ?>
        <tr height="25">
            <td width="20" align="center"><?php echo $cnt ?></td>
            <td><?php echo $row['flm_vendor'] ?></td>
            <td><?php echo $row['terminal_id'] ?></td>
            <td><?php echo $row['terminal_location'] ?></td>
            <td><?php echo $row['denomination_1'] ?></td>
            <td><?php echo $row['denomination_2'] ?></td>
            <td><?php echo $row['denomination_3'] ?></td>
            <td><?php echo $row['denomination_4'] ?></td>
            <td><a
                    href="javascript:ubah_status('<?= $row['id'] ?>','<?= $row['is_active'] ?>')"><?php echo $row['status_aktif'] ?></a>
            </td>
            <td align="center">
                <a href="JavaScript:view('<?php echo $row['id'] ?>')"><img src="../images/ico/lihat.png" border="0"
                        onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a>
                <a href="JavaScript:edit('<?php echo $row['id'] ?>')"><img src="../images/ico/ubah.png" border="0"
                        onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
                <a href="JavaScript:hapus('<?php echo $row['id'] ?>')"><img src="../images/ico/hapus.png" border="0"
                        onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>
            </td>
        </tr>
        <?php
                $cnt++;
              }

          }


          CloseDb(); ?>
    </table>
    </td>
    </tr>

    <!--End Content -->
    <script language='JavaScript'>
    Tables('table', 1, 0);
    </script>
    <script>
    //menambahkan text
    var sum_total = document.getElementById('sum_total');
    sum_total.innerText = '<?php echo $all_data?>';
    </script>
    <?php if ($page == 0) {
        $disback = "style='visibility:hidden;'";
        $disnext = "style='visibility:visible;'";
    }
    if ($page < $total & $page > 0) {
        $disback = "style='visibility:visible;'";
        $disnext = "style='visibility:visible;'";
    }
    if ($page == $total - 1 & $page > 0) {
        $disback = "style='visibility:visible;'";
        $disnext = "style='visibility:hidden;'";
    }
    if ($page == $total - 1 & $page == 0) {
        $disback = "style='visibility:hidden;'";
        $disnext = "style='visibility:hidden;'";
    }
    ?>
    <tr height=30>
        <td colspan=2>
            <table border="0" width="100%" align="center" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="30%" align="left">Halaman
                        <select name="hal" id="hal" onChange="change_hal()">
                            <?php for ($m = 0; $m < $total; $m++) { ?>
                            <option value="<?php echo $m ?>" <?php echo IntIsSelected($hal, $m); ?>><?php echo $m + 1 ?>
                            </option>
                            <?php } ?>
                        </select>
                        dari <?php echo $total ?> halaman
                    </td>
                    <td width="30%" align="right">Jumlah baris per halaman
                        <select name="varbaris" id="varbaris" onChange="change_baris()">
                            <?php for ($m = 10; $m <= 10000; $m = $m + 5) { ?>
                            <option value="<?php echo $m ?>" <?php echo IntIsSelected($varbaris, $m); ?>>
                                <?php echo $m ?></option>
                            <?php } ?>

                        </select>
                        &nbsp; Dari <strong><?php echo $all_data ?></strong> baris total
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <?php include("../inc_all_footer.php"); ?>
    </TABLE>
</BODY>

</HTML>