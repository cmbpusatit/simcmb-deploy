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
$g_title = "geolokasi_mesin";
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

$checkval = "";
if (isset($_REQUEST["checkval"]))
    $checkval = $_REQUEST["checkval"];

$is_active = "";
if (isset($_REQUEST["is_active"]))
    $is_active = $_REQUEST["is_active"];

$vendor = "";
if (isset($_REQUEST["vendor"]))
    $vendor = $_REQUEST["vendor"];

$id_mesin = "";
if (isset($_REQUEST["id_mesin"]))
    $id_mesin = $_REQUEST["id_mesin"];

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
    $sql = "DELETE FROM cmb_admin2.geolokasi_mesin WHERE id = '$id'";
    $result = mysqli_query($koneksi, $sql);
}

if ($op == "xm8r389xemx23xb2378e23_ubah_status") {

    $stat = 1;
    if ($is_active == 1) {
        $stat = 0;
    }

    $sql = "UPDATE cmb_admin2.geolokasi_mesin SET is_active = '$stat' WHERE id = '$id'";
    $result = mysqli_query($koneksi, $sql);

    $is_active = '';

}

if(isset($_REQUEST['hapus_pilih'])){
    $ex_val = explode(',', $checkval);

    $ok = 0;
    foreach($ex_val as $val):
        $sql = "DELETE FROM cmb_admin2.geolokasi_mesin WHERE id = '$val'";
        $result = mysqli_query($koneksi, $sql);

        if($result)
        {
            $ok+=1;
        }
    endforeach;

    if($ok > 0)  
    {          
        ?>   
        <script language="JavaScript">   
            alert('Berhasil hapus <?=$ok?> data...');
            refresh();   
        </script>   
        <?php        
    }  
}

if(isset($_REQUEST['hapus_semua'])){
    $sql = "DELETE FROM cmb_admin2.geolokasi_mesin";
    $result = mysqli_query($koneksi, $sql);

    if($result)
    {          
        ?>   
        <script language="JavaScript">   
            alert('Berhasil menghapus semua data mesin!');
            refresh();   
        </script>   
        <?php        
    }  
}



$urut = "created_date";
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
<title> GEOLOKASI MESIN </title>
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
    $(document).ready(function () {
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
            "geolokasi_mesin_report_view.php?page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
    }

    function hapus(id) {
        if (confirm("Apakah anda yakin akan menghapus Data ini?"))
            document.location.href = "geolokasi_mesin_report_view.php?vendor=<?=$vendor?>&id=" + id +
                "&op=xm8r389xemx23xb2378e23&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
    }

    function ubah_status(id, stat) {
        if (confirm("Apakah anda yakin akan mengubah status Data ini?"))
            document.location.href = "geolokasi_mesin_report_view.php?vendor=<?=$vendor?>&id=" + id +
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
            "geolokasi_mesin_report_view.php?vendor=<?= $vendor ?>&is_active=<?= $is_active ?>&id_mesin=<?= $id_mesin ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=" +
            urut + "&urutan=" + urutan + ""
    }

    function upload() {
        newWindow("geolokasi_mesin_import.php?id=<?php echo $id ?>&ok=ok", "TambahPegawai", "800", "400",
            "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

    function view(id) {
        newWindow("geolokasi_mesin_detil.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "800",
            "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

    function edit(id) {
        newWindow("geolokasi_mesin_edit.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "400",
            "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

    function cetak_xls(urut, urutan) {
        var total = document.getElementById("total").value;
        newWindow(
            "geolokasi_mesin_report_cetak_xls.php?kanwil=<?= $kanwil ?>&id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>",
            "CetakData", "790", "650", "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

    function change_hal() {
        var hal = document.getElementById("hal").value;
        var varbaris = document.getElementById("varbaris").value;
        document.location.href =
            "geolokasi_mesin_report_view.php?vendor=<?= $vendor ?>&is_active=<?= $is_active ?>&id_mesin=<?= $id_mesin ?>&id=<?php echo $id ?>&page=" +
            hal +
            "&hal=" + hal + "&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
    }

    function change_baris() {
        var varbaris = document.getElementById("varbaris").value;
        document.location.href =
            "geolokasi_mesin_report_view.php?vendor=<?= $vendor ?>&is_active=<?= $is_active ?>&id_mesin=<?= $id_mesin ?>&id=<?php echo $id ?>&page=0&hal=0&varbaris=" +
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
                    GEOLOKASI MESIN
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
                    action="geolokasi_mesin_report_view.php">
                    <input type="hidden" name="checkval" id="checkval"/>
                    <table width="100%">
                        <tr>
                            <td width="30%"><strong>VENDOR</strong></td>
                            <td width="70%" colspan="2">
                                <select name="vendor" id="vendor" onchange="this.form.submit()">
                                    <option value="" <?php echo StringIsSelected("", $vendor); ?>>All Vendor</option>
                                    <?php
                                    $q = "SELECT 
                                    vendor 
                                    FROM 
                                    cmb_admin2.data_cabang
                                    WHERE 
                                    status_rbc = 'Y'
                                    ORDER BY 
                                    vendor";

                                    $sql = $koneksi->query($q);

                                    while($row = mysqli_fetch_array($sql)){
                                    ?>
                                    <option value="<?=$row['vendor']?>" <?php echo StringIsSelected($row['vendor'], $vendor); ?>><?=$row['vendor']?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </td>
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
                            <td width="30%"><strong>ID MESIN</strong></td>
                            <td width="70%" colspan="2">
                                <input type="text" name="id_mesin" id="id_mesin" value="<?php echo $id_mesin ?>"
                                    placeholder="Cari ID MESIN..." autocomplete="off" />
                                &nbsp; <strong>Total <span id="sum_total">0</span> Data</strong>
                            <td>
                        </tr>
                        <tr>
                            <td width="30%"></td>
                            <td width="70%" colspan="2">
                                <input type="submit" name="view" id="view" value="Tampilkan" />
                                <input type="submit" name="hapus_pilih" id="hapus_pilih" value="Hapus Yang Dipilih" onclick="return confirm('Apakah anda yakin akan menghapus Data yang dipilih?');" />
                                <input type="submit" name="hapus_semua" id="hapus_semua" value="Hapus Semua Data" style="background-color: #dc3545; color: white;" onclick="return confirm('⚠️ PERINGATAN!\n\nApakah Anda BENAR-BENAR yakin ingin menghapus SEMUA data mesin?\n\nTindakan ini TIDAK DAPAT dibatalkan dan akan menghapus seluruh data mesin dari database!\n\nKlik OK untuk melanjutkan atau Cancel untuk membatalkan.');" />
                            <td>
                        </tr>
                    </table>
                </form>
            </td>
            <td align="right">
                <a href="gmaps_view.php" target="_blank"><img src="../images/ico/globe.gif" border="0" onMouseOver="showhint
                ('Buka Peta!', this, event, '50px')" />Buka Peta</a>
                <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint
                ('Refresh!', this, event, '50px')" />&nbsp;Refresh</a>
                <a href="JavaScript:upload()"><img src="../images/ico/upload.png" border="0"
                        onMouseOver="showhint('Upload!', this, event, '50px')" />&nbsp;Upload</a>
                <a href="geolokasi_mesin_report_excel.php?vendor=<?=$vendor?>&is_active=<?= $is_active ?>&id_mesin=<?= $id_mesin ?>" target="blank_"><img src="../images/ico/excel.png" border="0"
                        onMouseOver="showhint('Export Excel!', this, event, '50px')" />&nbsp;Excel</a>
            </td>
        </tr>
        <tr valign=top>
            <td colspan=2>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center"
                    bordercolor="#000000" />
        <tr height="30" align="center" class="header">
            <td align="center" background="../style/style/formbg2.gif"><input type="checkbox" name="check_all" id="check_all"/></td>
            <td align="center" background="../style/style/formbg2.gif">NO</td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('id_mesin','<?php echo $urutan ?>')">
                ID MESIN<?php echo change_urut_new('id_mesin', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('lokasi','<?php echo $urutan ?>')">
                LOKASI<?php echo change_urut_new('lokasi', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('alamat','<?php echo $urutan ?>')">
                ALAMAT<?php echo change_urut_new('alamat', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('koordinat','<?php echo $urutan ?>')">
                KOORDINAT<?php echo change_urut_new('koordinat', $urut, $urutan); ?></td>
            <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"
                background="../style/style/formbg2.gif" style="cursor:pointer;"
                onClick="change_urut('vendor','<?php echo $urutan ?>')">
                VENDOR<?php echo change_urut_new('vendor', $urut, $urutan); ?></td>
            <td width="*">STATUS</td>
            <td width="70px">AKSI</td>
        </tr>
        <?php
        $sql_tot = "SELECT 
        DISTINCT
        a.id,
        a.id_mesin,
        a.lokasi,
        a.alamat,
        concat(a.latitude,', ',a.longitude) koordinat,
        a.keterangan,
        a.vendor,
        a.is_active
        FROM cmb_admin2.geolokasi_mesin a
        LEFT JOIN cmb_admin2.tMapContent b ON TRIM(a.id_mesin) = TRIM(b.name) 
        where 1=1 ";

        if ($is_active != '') {
            $sql_tot .= " and is_active='$is_active'";
        }

        if ($vendor != '') {
            $sql_tot .= " and b.vendor='$vendor'";
        }

        if ($id_mesin != '') {
            $sql_tot .= " and id_mesin like '%$id_mesin%'";
        }

        $sql = "SELECT 
        DISTINCT
        a.id,
        a.id_mesin,
        a.lokasi,
        a.alamat,
        concat(a.latitude,', ',a.longitude) koordinat,
        a.keterangan,
        a.vendor,
        a.is_active,
        case when a.is_active = 1 then 'AKTIF' else 'TIDAK AKTIF' end status_aktif
        FROM cmb_admin2.geolokasi_mesin a  
        LEFT JOIN cmb_admin2.tMapContent b ON TRIM(a.id_mesin) = TRIM(b.name)
        where 1=1 ";

        if ($is_active != '') {
            $sql .= " and is_active='$is_active'";
        }
       
        if ($vendor != '') {
            $sql .= " and b.vendor='$vendor'";
        }

        if ($id_mesin != '') {
            $sql .= " and id_mesin like '%$id_mesin%'";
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
                <td colspan="9" style="text-align:center;"><b>Data Tidak Ditemukan</b></td>
            </tr>
            <?php

           } else {

               while ($row = mysqli_fetch_array($result)) {
                   ?>
                <tr height="25">
                    <td width="20" align="center"><input type="checkbox" name="p_check[]" class="checknya" value="<?=$row['id']?>" /></td>
                    <td width="20" align="center"><?php echo $cnt ?></td>
                    <td><?php echo $row['id_mesin'] ?></td>
                    <td><?php echo $row['lokasi'] ?></td>
                    <td><?php echo $row['alamat'] ?></td>
                    <td><?php echo $row['koordinat'] ?></td>
                    <td><?php echo $row['vendor'] ?></td>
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
        sum_total.innerText = '<?php echo $all_data ?>';
    </script>
    <script>
        document.getElementById('check_all').addEventListener('change', function () {
            let isChecked = this.checked;
            let checkboxes = document.querySelectorAll('.checknya');

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = isChecked;
            });

            updateCheckedValues();
        });

        document.querySelectorAll('.checknya').forEach(function(checkbox) {
            checkbox.addEventListener('change', updateCheckedValues);
        });

        function updateCheckedValues() {
            let checked = document.querySelectorAll('.checknya:checked');
            let values = Array.from(checked).map(cb => cb.value);
            document.getElementById('checkval').value = values.join(',');
        }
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
                                    <?php echo $m ?>
                                </option>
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