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

$p_bulan = date('m');
if (isset($_REQUEST["p_bulan"]))
    $p_bulan = $_REQUEST["p_bulan"];

$p_tahun = date('Y');
if (isset($_REQUEST["p_tahun"]))
    $p_tahun = $_REQUEST["p_tahun"];

$p_type = 'DETAIL_SLA';
if (isset($_REQUEST["p_type"]))
    $p_type = $_REQUEST["p_type"];

$urut = "rekap_at";
if (isset($_REQUEST["urut"]))
    $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
    $urutan = $_REQUEST["urutan"];

$rekap_by = $_SESSION['login'];
$rekap_at = date('Y-m-d H:i:s');

if(isset($_REQUEST['reproses'])){
    $exist = GetValue("rekap_sla_status_2024", "ifnull(rekap_status,'END')", "tahun = '$p_tahun' and bulan = '$p_bulan' and rekap_type = '$p_type' order by rekap_at desc limit 1");

    if (empty($exist) || $exist == 'END') {

        $koneksi->query("delete from rekap_sla_status_2024 where tahun = '$p_tahun' and bulan = '$p_bulan' and rekap_type = '$p_type'");

        $koneksi->query("insert into rekap_sla_status_2024 set rekap_by = '$rekap_by', tahun = '$p_tahun', bulan = '$p_bulan', rekap_status = 'START', rekap_type = '$p_type'");

        ?>
        <script language=javascript>
            opener.refresh();
            document.location.href =
            "data_sla_2024_reproses_report.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_type=<?= $p_type ?>";
        </script>
        <?php
    } else {
        ?>
        <script language=javascript>
            alert('Masih ada proses data <?= $p_type ?> bulan <?= $p_bulan ?> tahun <?= $p_tahun ?> yang masih berjalan...');
            document.location.href =
            "data_sla_2024_reproses_report.php?p_tahun=<?= $p_tahun ?>&p_bulan=<?= $p_bulan ?>&p_type=<?= $p_type ?>";
        </script>
    <?php
    }
}

?>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <title>REPROSES DATA SLA HARIAN 2024</title>
    <script language="javascript" src="../../script/script/tables.js"></script>
    <script language="javascript" src="../../script/script/tools.js"></script>
    <script language="javascript">

    function change_urut(urut, urutan) {

        if (urutan == "ASC") {
            urutan = "DESC"
        } else {
            urutan = "ASC"
        }

        document.location.href =
            "data_sla_2024_reproses_report.php?p_tahun=<?= $p_tahun ?>&urut=" +
            urut + "&urutan=" + urutan + ""
    }
    </script>
</head>

<body onload="document.getElementById('userfile').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <!-- Start Content -->
        <TR valign=top>
            <TD colspan=2 width="100%">
                <form id="form1" method="post" enctype="multipart/form-data" action="data_sla_2024_reproses_report.php">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $id?>" />
                    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%"
                        align="center" bordercolor="#000000" cellpadding="10">
                        <tr>
                            <td colspan="3">
                                <h1>REPROSES DATA SLA HARIAN 2024</h1>
                            </td>
                        </tr>
                        <tr>
                            <input type="hidden" name="p_type" value="<?=$p_type?>"/>
                            <!-- <td>
                                Type : <select name="p_type" id="p_type" onchange="this.form.submit()">
                                    <option value="DETAIL_SLA" <?php if ('DETAIL_SLA' == $p_type)
                                           echo 'selected' ?>>
                                        <?php echo 'DETAIL_SLA' ?>
                                    </option>
                                    <option value="REKAP_SLA_HARIAN" <?php if ('REKAP_SLA_HARIAN' == $p_type)
                                           echo 'selected' ?>>
                                        <?php echo 'REKAP_SLA_HARIAN' ?>
                                    </option>
                                </select>
                            </TD> -->
                            <td>
                                Bulan : <select name="p_bulan" id="p_bulan" onchange="this.form.submit()">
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
                                </select>
                            </TD>
                        </TR>
                        <tr>
                            <td>
                                Tahun : <select name="p_tahun" id="p_tahun" onchange="this.form.submit()">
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
                            </TD>
                        </TR>
                        <tr>
                            <td colspan="3">
                                <input name="reproses" type="submit" value="PROSES" style="cursor: pointer;">
                                <input type="button" name="view" id="view" value="Close" class="but"
                                    onClick="window.close();" />
                            </TD>
                        </TR>
                        <tr>
                            <td colspan="3">
                                <table border="1" class="tab" id="table" cellpadding="0" style="border-collapse:collapse"
                    cellspacing="0" width="100%">
                                    <tr height="30" align="center" style="font-weight: bold;cursor:pointer" class="header">
                                        <td background="../style/style/formbg2.gif">No.</td>
                                        <td background="../style/style/formbg2.gif"
                                        onClick="change_urut('rekap_at','<?php echo $urutan ?>')">Rekap At
                                        <?php echo change_urut_new('rekap_at', $urut, $urutan); ?></td>
                                        <td background="../style/style/formbg2.gif">Rekap By</td>
                                        <td background="../style/style/formbg2.gif">Rekap Type</td>
                                        <td background="../style/style/formbg2.gif">Rekap Status</td>
                                        <td background="../style/style/formbg2.gif">Rekap Periode</td>
                                    </tr>
                                    <?php
                                        OpenDb();

                                        $sql_run='';
                                        if($p_tahun!=''){
                                            $sql_run.=" and tahun ='$p_tahun'";
                                        }

                                        if($p_bulan!=''){
                                            $sql_run.=" and bulan ='$p_bulan'";
                                        }

                                        if($p_type!=''){
                                            $sql_run.=" and rekap_type ='$p_type'";
                                        }

                                        $sql = "SELECT 
                                            AA.*,
                                            case 
                                            when AA.rekap_type = 'DETAIL_SLA' then (select count(1) from detail_sla_2024 where tahun = AA.tahun and bulan = AA.bulan) 
                                            when AA.rekap_type = 'REKAP_SLA_HARIAN' then (select count(1) from rekap_sla_harian_2024 where tahun = AA.tahun and bulan = AA.bulan) 
                                            else 0 end rekap_data,
                                            (
                                                select
                                                count(1)
                                                from
                                                rekap_sla_status_2024
                                                where
                                                tahun = AA.tahun
                                                and bulan = AA.bulan
                                                and rekap_type = AA.rekap_type
                                                and rekap_status = 'END'
                                            ) end_status
                                            from
                                            rekap_sla_status_2024 AA
                                            where
                                            1=1
                                            $sql_run
                                            ORDER BY $urut $urutan";
                                        $result = mysqli_query($koneksi, $sql);
                                    $no = 1;
                                    while ($row = @mysqli_fetch_array($result)) 
                                    {

                                        ?>
                                        <tr height="30">
                                            <td align="center">
                                                <?= $no++ ?>
                                            </td>
                                            <td align="center">
                                                <?= $row['rekap_at'] ?>
                                            </td>
                                            <td align="center">
                                                <?= $row['rekap_by'] ?>
                                            </td>
                                            <td align="center">
                                                <?= $row['rekap_type'] ?>
                                                <?php
                                                if($row['end_status'] == 0){
                                                  ?>
                                                <br><strong><i>( <?= $row['rekap_data'] ?> Data )</i></strong>
                                                  <?php  
                                                }
                                                ?>
                                            </td>
                                            <td align="center">
                                                <?= $row['rekap_status'] ?>
                                            </td>
                                            <td align="center">
                                                <?= getBulanSingkat($row['bulan']).' '.$row['tahun'] ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </table>
                            </td>
                        </tr>
                    </table>
                </form>
            </TD>
        </TR>
        <!--End Content -->
    </TABLE>
</BODY>

</HTML>