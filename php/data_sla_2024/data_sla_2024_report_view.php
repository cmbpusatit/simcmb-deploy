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

$p_bulan = date('m');
if (isset($_REQUEST["p_bulan"]))
    $p_bulan = $_REQUEST["p_bulan"];

$p_tahun = date('Y');
if (isset($_REQUEST["p_tahun"]))
    $p_tahun = $_REQUEST["p_tahun"];


$p_periode = $p_tahun . $p_bulan;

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

    $sql = "DELETE FROM file_sla_harian_2024 WHERE id_hdr = '$id'";
    $result = mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM detail_sla_harian_2024 WHERE id_hdr = '$id'";
    $result = mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM detail_sla_periodik_2024 WHERE id_hdr = '$id'";
    $result = mysqli_query($koneksi, $sql);

    $sql = "DELETE FROM data_sla_2024 WHERE id = '$id'";
    $result = mysqli_query($koneksi, $sql);

}

$urut = "bulan";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<link rel="stylesheet" type="text/css" href="../style/style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title> UPLOAD SLA 2024 </title>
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
        "data_sla_2024_report_view.php?p_bulan=<?= $p_bulan ?>&p_tahun=<?= $p_tahun ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function hapus(id) {
    if (confirm("Apakah anda yakin akan menghapus Data ini?"))
        document.location.href = "data_sla_2024_report_view.php?id=" + id +
        "&op=xm8r389xemx23xb2378e23&p_bulan=<?= $p_bulan ?>&p_tahun=<?= $p_tahun ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function change_urut(urut, urutan) {
    var varbaris = document.getElementById("varbaris").value;

    if (urutan == "ASC") {
        urutan = "DESC"
    } else {
        urutan = "ASC"
    }

    document.location.href =
        "data_sla_2024_report_view.php?p_bulan=<?= $p_bulan ?>&p_tahun=<?= $p_tahun ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=" +
        urut + "&urutan=" + urutan + ""
}

function upload() {
    newWindow("data_sla_2024_import.php?id=<?php echo $id ?>&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function upload_periodik(id,from_date,to_date) {
    newWindow("data_sla_2024_import_periodik.php?p_id="+id+"&from_date="+from_date+"&to_date="+to_date+"&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function upload_detail(id) {
    newWindow("data_sla_2024_import_detail.php?id="+id+"&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function reproses_report() {
    newWindow("data_sla_2024_reproses_report.php?p_tahun=<?=$p_tahun?>&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function view(id) {
    newWindow("data_sla_2024_detil.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "800",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function rkp_sla_harian(p_tahun, p_bulan, p_id) {
    window.open("rekap_sla_harian.php?p_tahun=" + p_tahun + "&p_bulan=" + p_bulan+"&p_id="+p_id)
}

function sla_per_region(p_tahun, p_bulan, p_id) {
    window.open("sla_per_region.php?p_tahun=" + p_tahun + "&p_bulan=" + p_bulan+"&p_id="+p_id)
}

function detail_sla(p_tahun, p_bulan, p_id) {
    window.open("detail_sla.php?p_tahun=" + p_tahun + "&p_bulan=" + p_bulan+"&p_id="+p_id)
}

function detail(id) {
    newWindow("data_sla_2024_detil_sla.php?id=" + id + "&ok=ok", "TambahPegawai", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function detail_tanggal(id, tanggal) {
    newWindow("data_sla_2024_detil_sla.php?id=" + id + "&tanggal="+tanggal+"&ok=ok", "TambahPegawai2", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function detail_periodik2(id, to_date) {
    newWindow("data_sla_2024_detil_sla_periodik.php?id=" + id + "&to_date="+to_date+"&ok=ok", "TambahPegawai2", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function detail_periodik(id, to_date) {
    newWindow("data_sla_2024_detil_sla_periodik.php?id=" + id + "&to_date="+to_date+"&ok=ok", "TambahPegawai", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function edit(id) {
    newWindow("data_sla_2024_edit.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function cetak_xls(urut, urutan) {
    var total = document.getElementById("total").value;
    newWindow(
        "data_sla_2024_report_cetak_xls.php?kanwil=<?= $kanwil ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>",
        "CetakData", "790", "650", "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function change_hal() {
    var hal = document.getElementById("hal").value;
    var varbaris = document.getElementById("varbaris").value;
    document.location.href =
        "data_sla_2024_report_view.php?p_bulan=<?= $p_bulan ?>&p_tahun=<?= $p_tahun ?>&id=<?php echo $id ?>&page=" +
        hal +
        "&hal=" + hal + "&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
}

function change_baris() {
    var varbaris = document.getElementById("varbaris").value;
    document.location.href =
        "data_sla_2024_report_view.php?p_bulan=<?= $p_bulan ?>&p_tahun=<?= $p_tahun ?>&id=<?php echo $id ?>&page=0&hal=0&varbaris=" +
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
                    UPLOAD SLA 2024
                </font>
            </TD>
        </TR>
        <TR height=3 bgcolor=gray>
            <TD colspan=2></TD>
        </TR>
        <tr height=30 valign=top>
            <td width="50%">
                <input type="hidden" name="total" id="total" value="<?php echo $total ?>" />
                <form id="form1" name="form1" enctype="multipart/form-data" method="post"
                    action="data_sla_2024_report_view.php">
                    <table width="100%">
                        <tr>
                            <td width="30%"><strong>Periode Tahun</strong></td>
                            <td width="70%" colspan="2">
                                <!-- <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                                    <option value="">--ALL Bulan--</option>
                                    <?php
                                    $q = "select kode,nama from cmb_jatinegara.adm_system where kategori='BULAN' order by kode asc";
                                    $sql = $koneksi->query($q);
                                    while ($data = mysqli_fetch_array($sql)) {
                                        ?>
                                    <option value="<?php echo $data['kode'] ?>" <?php if ($data['kode'] == $p_bulan)
                                               echo 'selected' ?>>
                                        <?php echo strtoupper($data['nama']) ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select> -->
                                <select name="p_tahun" id="p_tahun" onChange="this.form.submit()">
                                    <option value="">--ALL Tahun--</option>
                                    <?php
                                    $a = date('Y') - 5;
                                    for ($i = $a; $i <= date('Y'); $i++) {
                                        ?>
                                    <option value="<?php echo $i ?>" <?php if ($i == $p_tahun)
                                               echo 'selected' ?>>
                                        <?php echo $i ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
            <td align="right">
                <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint
                ('Refresh!', this, event, '50px')" />Refresh</a>
                <a href="JavaScript:upload()"><img src="../images/ico/upload.png" border="0"
                        onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>
            </td>
        </tr>
        <tr valign=top>
            <td colspan=2>
                <!-- <i>Last update report data : <a href="javascript:reproses_report()"><?php echo GetValue("rekap_sla_status_2024", "ifnull(MAX(rekap_at),'{belum pernah reproses}')", "rekap_status = 'END' and tahun='$p_tahun'")?></a></i>
                <br>
                <br> -->
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center"
                    bordercolor="#000000" />
        <tr height="30" align="center" class="header">
            <td align="center" background="../style/style/formbg2.gif">NO</td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('upload_by','<?php echo $urutan ?>')">
                UPLOAD BY
                <?php echo change_urut_new('upload_by', $urut, $urutan); ?>
            </td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('upload_at','<?php echo $urutan ?>')">
                UPLOAD AT
                <?php echo change_urut_new('upload_at', $urut, $urutan); ?>
            </td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('bulan','<?php echo $urutan ?>')">
                BULAN
                <?php echo change_urut_new('bulan', $urut, $urutan); ?>
            </td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('sla_periodik','<?php echo $urutan ?>')">
                SLA PERIODIK
                <?php echo change_urut_new('sla_periodik', $urut, $urutan); ?>
            </td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('sla_detail','<?php echo $urutan ?>')">
                SLA HARIAN
                <?php echo change_urut_new('sla_detail', $urut, $urutan); ?>
            </td>
            <td>LAPORAN</td>
            <td width="70px">AKSI</td>
        </tr>
        <?php
        $sql_tot = "SELECT a.id
        FROM data_sla_2024 a where 1=1 ";

        if ($p_tahun != '') {
            $sql_tot .= " and a.tahun='$p_tahun'";
        }

        $sql = "SELECT 
        a.id,
        a.upload_by,
        a.upload_at,
        a.bulan,
        a.tahun,
        a.from_date,
        a.to_date,
        a.sla_periodik,
        (
            select
            count(id)
            from
            file_sla_harian_2024
            where
            id_hdr = a.id
        ) sla_harian
        FROM data_sla_2024 a  where 1=1 ";

        if ($p_tahun != '') {
            $sql .= " and a.tahun ='$p_tahun'";
        }

        $sql .= " ORDER BY $urut $urutan LIMIT " . (int) $page * (int) $varbaris . ",$varbaris";

        // echo $sql;

        $result_tot = mysqli_query($koneksi, $sql_tot);
        $total = ceil(mysqli_num_rows($result_tot) / (int) $varbaris);
        $jumlah = mysqli_num_rows($result_tot);

        $akhir = ceil($jumlah / 5) * 5;
        $result = mysqli_query($koneksi, $sql);
        ?><input type="hidden" name="total" id="total" value="<?php echo $total ?>" />
        <?php
        if ($page == 0)
            $cnt = 1;
        else
            $cnt = (int) $page * (int) $varbaris + 1;

        $all_data = $jumlah;

        if ($jumlah == 0) {

            ?>
        <tr height="25">
            <td colspan="8" style="text-align:center;"><b>Data Tidak Ditemukan</b></td>
        </tr>
        <?php

        } else {

            while ($row = mysqli_fetch_array($result)) {

                ?>
        <tr height="25">
            <td width="20" align="center">
                <?php echo $cnt ?>
            </td>
            <td align="center">
                <?php echo $row['upload_by'] ?>
            </td>
            <td align="center">
                <?php echo $row['upload_at'] ?>
            </td>
            <td align="center">
                <?php echo getBulanSingkat($row['bulan']).' '.$row['tahun'] ?>
            </td>
            <td align="center">
                <a href="JavaScript:detail_periodik('<?php echo $row['id'] ?>', '<?php echo $row['to_date'] ?>')">
                    <?php echo $row['from_date'].' s/d '.$row['to_date'] ?>
                </a>
                &nbsp;
                <a href="JavaScript:upload_periodik('<?php echo $row['id'] ?>','<?php echo $row['from_date'] ?>','<?php echo $row['to_date'] ?>')"><img src="../images/blm_order.gif" alt="Ubah SLA Periodik" onMouseOver="showhint('Ubah SLA Periodik !', this, event, '80px')"/></a>
            </td>
            <td align="center">
                <a href="JavaScript:upload_detail('<?php echo $row['id'] ?>')">
                    <?php
                        if($row['sla_harian'] == 0)
                        {
                            echo '<img src="../images/klik_upload.gif" alt="Belum Upload" onMouseOver="showhint(\'Belum Upload !\', this, event, \'80px\')"/>';
                        }
                        else
                        {
                            echo '<img src="../images/sdh_upload.gif" alt="Sudah Upload" onMouseOver="showhint(\'Sudah Upload !\', this, event, \'80px\')"/>';
                        }
                    ?>
                </a>
            </td>
            <td align="center">
                <table style="border-collapse:collapse" width="100%">
                    <tr>
                        <td>
                            <a href="javascript:detail_sla('<?=$row['tahun']?>', '<?=$row['bulan']?>', '<?=$row['id']?>')">
                                <img src="../images/ico/ujian.png" alt="Detail SLA" onMouseOver="showhint('Detail SLA !', this, event, '80px')"/> Detail SLA
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="javascript:rkp_sla_harian('<?= $row['tahun'] ?>', '<?= $row['bulan'] ?>', '<?= $row['id'] ?>')">
                                <img src="../images/ico/ujian.png" alt="Rekap SLA Harian" onMouseOver="showhint('Rekap SLA Harian !', this, event, '80px')"/> Rekap SLA Harian
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="javascript:sla_per_region('<?= $row['tahun'] ?>', '<?= $row['bulan'] ?>', '<?= $row['id'] ?>')">
                                <img src="../images/ico/ujian.png" alt="SLA Per Region" onMouseOver="showhint('SLA Per Region !', this, event, '80px')"/> SLA Per Region
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="javascript:void(0)">
                                <img src="../images/ico/ujian.png" alt="SLA Per Area" onMouseOver="showhint('SLA Per Area !', this, event, '80px')"/> SLA Per Area
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <a href="javascript:void(0)">
                                <img src="../images/ico/ujian.png" alt="SLA Per Zona" onMouseOver="showhint('SLA Per Zona !', this, event, '80px')"/> SLA Per Zona
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
            <td align="center">
                <!-- <a href="JavaScript:view('<?php echo $row['id'] ?>')"><img src="../images/ico/lihat.png" border="0"
                        onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a> -->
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
                            <option value="<?php echo $m ?>" <?php echo IntIsSelected($hal, $m); ?>>
                                <?php echo $m + 1 ?>
                            </option>
                            <?php } ?>
                        </select>
                        dari
                        <?php echo $total ?> halaman
                    </td>
                    <td width="30%" align="right">Jumlah baris per halaman
                        <select name="varbaris" id="varbaris" onChange="change_baris()">
                            <?php for ($m = 10; $m <= 10000; $m = $m + 5) { ?>
                            <option value="<?php echo $m ?>" <?php echo IntIsSelected($varbaris, $m); ?>>
                                <?php echo $m ?>
                            </option>
                            <?php } ?>

                        </select>
                        &nbsp; Dari
                        <?php echo $all_data ?> baris total
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <?php include("../inc_all_footer.php"); ?>
    </TABLE>
</BODY>

</HTML>