<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_id = '';
if (isset($_REQUEST["p_id"]))
    $p_id = $_REQUEST["p_id"];

$p_bulan = date('m');
if (isset($_REQUEST["p_bulan"]))
    $p_bulan = $_REQUEST["p_bulan"];

$p_bulan=($p_bulan*1);

$p_tahun = date('Y');
if (isset($_REQUEST["p_tahun"]))
    $p_tahun = $_REQUEST["p_tahun"];

$p_type_filter = 'cabang';
if (isset($_REQUEST["p_type_filter"]))
    $p_type_filter = $_REQUEST["p_type_filter"];

$p_value_filter = '';
if (isset($_REQUEST["p_value_filter"]))
    $p_value_filter = $_REQUEST["p_value_filter"];

$p_baris = 100;
if (isset($_REQUEST["p_baris"]))
    $p_baris = $_REQUEST["p_baris"];

?>
<html>
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SLA Per Region</title>
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">
<script language="javascript" src="../../script/script/tooltips.js"></script>
<script language="javascript" src="../../script/script/tables.js"></script>
<script language="javascript" src="../../script/script/tools.js"></script>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252">
<meta name=ProgId content=Excel.Sheet>
<meta name=Generator content="Microsoft Excel 11">
<link rel=File-List href="header_files/filelist.xml">
<link rel=Edit-Time-Data href="header_files/editdata.mso">
<link rel=OLE-Object-Data href="header_files/oledata.mso">
<style>
        .icon {
            width: 16px;
            height: 16px;
        }
    </style>

<script language="javascript">
function refresh() {
    location.reload();
}

function reproses_report() {
    newWindow("data_sla_2024_reproses_report.php?p_tahun=<?= $p_tahun ?>&p_type=SLA_PER_REGION&ok=ok", "TambahPegawai", "800", "400",
            "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

function detail(p_tgl, p_vdr) {
    newWindow("detil_sla.php?p_tgl=" + p_tgl + "&p_vdr=" + p_vdr + "&ok=ok", "TambahPegawai", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function detail_periodik(p_todate, p_vdr) {
    newWindow("detil_sla_periodik.php?p_todate=" + p_todate + "&p_vdr=" + p_vdr + "&ok=ok", "TambahPegawai", "1800",
        "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}
</script>

</head>

<body>
    <TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0">
        <tr>
            <td COLSPAN=2 align="right">
                <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0" />Cetak</a>
                <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16"
                        border="0" />Tutup</a>
            </td>
        </tr>
    </table>
    <table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">
        <?php
        // include("../common/inc_header.php"); 
        ?>
        <tr>
            <td align="left" valign="top">
                <font size="4">
                    <strong>KINERJA PER REGION BANK MANDIRI
                        <?= strtoupper(getBulanSingkat($p_bulan)) . ' ' . $p_tahun ?> (Estimasi)
                    </strong>
                </font>
                <br>
                <br>
                <form name="filterForm" action="" method="GET">
                    Filter
                    <input type="hidden" name="p_tahun" value="<?php echo $p_tahun ?>" />
                    <input type="hidden" name="p_bulan" value="<?php echo $p_bulan ?>" />
                    <input type="hidden" name="p_id" value="<?php echo $p_id ?>" />
                    <select name="p_type_filter" id="p_type_filter">
                        <option value="region" <?php echo ($p_type_filter == 'region' ? 'selected' : '') ?>>REGION</option>
                        <option value="cabang" <?php echo ($p_type_filter == 'cabang' ? 'selected' : '') ?>>CABANG</option>
                    </select>
                    &nbsp;
                    <input type="text" name="p_value_filter" value="<?php echo $p_value_filter ?>" placeholder="Masukan value..."
                        autocomplete="off" />
                </form>
                <br>
                <?php
                $kalender = CAL_GREGORIAN;
                $hari = cal_days_in_month($kalender, $p_bulan, $p_tahun);

                $hari_akhir = $hari;
                if ($hari_akhir <> date('d') && $p_bulan == date('m') && $p_tahun == date('Y'))
                    $hari_akhir = date('d');


                $p_tgl = array();
                $p_tgl_val = array();
                $get_tgl_akhir = GetValue("data_sla_2024", "date_format(to_date,'%d')", "id='$p_id'");
                // $get_tgl_akhir = 30;
                
                if (empty($get_tgl_akhir)) {
                    $get_tgl_akhir = (date('d'));
                }

                $hari_akhir = $get_tgl_akhir;

                $col = 0;
                if ($get_tgl_akhir <= '7') {
                    $p_tgl[0] = "01";
                    $p_tgl[1] = "01 - " . $get_tgl_akhir;

                    $p_tgl_val[0] = 1;
                    $p_tgl_val[1] = $get_tgl_akhir;

                    $col += 2;
                } elseif ($get_tgl_akhir > '7' && $get_tgl_akhir <= '14') {
                    $p_tgl[0] = "01 - 07";
                    $p_tgl[1] = "01 - " . $get_tgl_akhir;

                    $p_tgl_val[0] = 7;
                    $p_tgl_val[1] = $get_tgl_akhir;

                    $col += 2;
                } elseif ($get_tgl_akhir > '14' && $get_tgl_akhir <= '21') {
                    $p_tgl[0] = "01 - 07";
                    $p_tgl[1] = "01 - 14";
                    $p_tgl[2] = "01 - " . $get_tgl_akhir;

                    $p_tgl_val[0] = 7;
                    $p_tgl_val[1] = 14;
                    $p_tgl_val[2] = $get_tgl_akhir;

                    $col += 3;
                } elseif ($get_tgl_akhir > '21' && $get_tgl_akhir <= '31') {
                    $p_tgl[0] = "01 - 07";
                    $p_tgl[1] = "01 - 14";
                    $p_tgl[2] = "01 - 21";
                    $p_tgl[3] = "01 - " . $get_tgl_akhir;

                    $p_tgl_val[0] = 7;
                    $p_tgl_val[1] = 14;
                    $p_tgl_val[2] = 21;
                    $p_tgl_val[3] = $get_tgl_akhir;

                    $col += 4;
                } else {
                    $p_tgl[0] = "01 - 07";
                    $p_tgl[1] = "01 - 14";
                    $p_tgl[2] = "01 - 21";

                    $p_tgl_val[0] = 7;
                    $p_tgl_val[1] = 14;
                    $p_tgl_val[2] = 21;
                    $p_tgl_val[3] = $get_tgl_akhir;

                    if ($hari > '28') {
                        $p_tgl[3] = "01 - 28";
                        $p_tgl[4] = "01 - " . $get_tgl_akhir;
                        $col += 5;
                    } else {
                        $p_tgl[3] = "01 - " . $get_tgl_akhir;
                        $col += 4;
                    }

                }
                ?>
                <br>
                <i>Last updated : <a href="javascript:reproses_report()"><?php echo GetValue("rekap_sla_status_2024", "ifnull(MAX(rekap_at),SYSDATE())", "rekap_status = 'END' and tahun='$p_tahun' and rekap_type ='SLA_PER_REGION'") ?></a></i>
                <br>
                <br>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr height="30" bgcolor="#FFBD33" style="font-weight: bold;" align="center">
                        <td rowspan="2">Region</td>
                        <td rowspan="2">Jumlah ATM</td>
                        <td colspan="<?= ($col) ?>">SLA Estimasi</td>
                        <td rowspan="2">TREN</td>
                    </tr>
                    <tr height="30" bgcolor="#77A6F4" style="font-weight: bold;" align="center">
                        <?php
                        foreach ($p_tgl as $tglnya):
                            ?>
                        <td>
                            IN Service
                            <br>
                            <?= $tglnya ?>
                            <br>
                            <?= getBulanSingkat($p_bulan) ?>
                        </td>
                        <?php
                        endforeach;
                        ?>
                    </tr>
                    <?php
                    $add_sql = "";
                    if($p_value_filter != ""){
                        $add_sql.= "and ($p_type_filter like '%$p_value_filter%')";
                    }

                    $q = "select case when vendor is null then region else vendor end rv, case when vendor is null then 1 else 0 end rv_status, region,vendor, jml_atm from sla_per_region_2024 where tahun='$p_tahun' and (bulan*1)='$p_bulan' $add_sql order by region, vendor asc";
                    $sql = $koneksi->query($q);
                    $no = 1;
                    $vendors = array();
                    while ($row = mysqli_fetch_array($sql)) {
                        $rv = $row['rv'];
                        $rv_status = $row['rv_status'];
                        $region = $row['region'];

                        $bgcolor = 'grey';
                        $align = 'left';
                        $font_weight = 'bold';
                        if($rv_status == 0){
                            $bgcolor = '';
                            $align = 'right';
                            $font_weight = '';
                            $sum_jml_atm = $sum_jml_atm + $row['jml_atm'];
                        }

                        $vendors[]=$rv;
                        ?>
                    <tr height="30" style="font-weight: <?=$font_weight?>;" bgcolor="<?=$bgcolor?>" align="<?=$align?>">
                        <td>
                            <?= $rv ?>
                        </td>
                        <td align=center><?= $row['jml_atm'] ?></td>
                        <?php
                            $val_periodik = array();
                            foreach ($p_tgl as $u => $tglnya):

                            $to_date = date('Ymd', strtotime($p_tahun . '-' . str_pad($p_bulan, 2, '0', STR_PAD_LEFT) . '-' . $p_tgl_val[$u]));

                                if($p_tgl_val[$u] == 1){

                                    $value = GetValue("detail_sla_harian_2024 a", "AVG((in_service*1))", "date_format(tanggal,'%Y%m%d') = '$to_date' and (a.terminal_id in (SELECT
                                            DISTINCT 
                                            terminal_id
                                        FROM
                                        data_mesin_2024
                                        WHERE
                                        is_active = 1
                                        and (flm_vendor = a.pengelola and kanwil = '" . $region . "')))");
                                    if ($rv_status == 0) {
                                        $value = GetValue("detail_sla_harian_2024 a", "AVG((in_service*1))", "date_format(tanggal,'%Y%m%d') = '$to_date' and (a.terminal_id in (SELECT
                                                DISTINCT 
                                                terminal_id
                                            FROM
                                            data_mesin_2024
                                            WHERE
                                            is_active = 1
                                            and (flm_vendor = '$rv' and kanwil = '" . $region . "')))");
                                    }

                                }else{

                                    $value = GetValue("detail_sla_periodik_2024 a", "AVG((in_service*1))", "date_format(to_date,'%Y%m%d') = '$to_date' and (a.terminal_id in (SELECT
                                        DISTINCT 
                                        terminal_id
                                    FROM
                                    data_mesin_2024
                                    WHERE
                                    is_active = 1
                                    and (flm_vendor = a.pengelola and kanwil = '" . $region . "')))");
                                    if($rv_status == 0){
                                        $value = GetValue("detail_sla_periodik_2024 a", "AVG((in_service*1))", "date_format(to_date,'%Y%m%d') = '$to_date' and (a.terminal_id in (SELECT
                                            DISTINCT 
                                            terminal_id
                                        FROM
                                        data_mesin_2024
                                        WHERE
                                        is_active = 1
                                        and (flm_vendor = '$rv' and kanwil = '" . $region . "')))");
                                    }

                                }

                                $val_periodik[$u] = $value;

                                $clr = getColorSLA($value)['clr'];
                                $clr_txt = getColorSLA($value)['clr_txt'];

                                ?>
                        <td align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)"
                                onclick="detail_periodik('<?php echo $to_date ?>','<?= $rv ?>')" style="color: <?=$clr_txt?>;">
                                <?= number_format($value,2) ?>
                            </a>
                        </td>
                        <?php
                            endforeach;

                            $lastArr = ($col-1);
                            $prevArr = ($lastArr-1);

                            $tren = "";
                            $bgcolor_tren="";
                            if($prevArr >= 0){
                                $lastVal = $val_periodik[$lastArr];
                                $prevVal = $val_periodik[$prevArr];

                                list($tren, $bgcolor_tren) = getTren($lastVal, $prevVal);

                            }
                            ?>
                        <td align=center bgcolor="<?=$bgcolor_tren?>"><?=$tren?></td>
                    </tr>
                    <?php
                    }
                    ?>
                    <tr align="center" height="30">
                        <td><strong>GRAND TOTAL</strong></td>
                        <td>
                            <?= $sum_jml_atm ?>
                        </td>
                        <?php

                        $p_vdrs = implode("$",$vendors);
                        $p_vdrs2 = str_replace("$","','",$p_vdrs);
                        $val_periodik2 = array();
                        foreach ($p_tgl as $u => $tglnya):

                            $to_date = date('Ymd', strtotime($p_tahun . '-' . str_pad($p_bulan, 2, '0', STR_PAD_LEFT) . '-' . $p_tgl_val[$u]));

                            if($p_tgl_val[$u] == 1){

                                $value = GetValue("detail_sla_harian_2024", "AVG((in_service*1))", "date_format(tanggal,'%Y%m%d') = '$to_date' and pengelola in ('$p_vdrs2')");

                            }else{

                                $value = GetValue("detail_sla_periodik_2024", "AVG((in_service*1))", "date_format(to_date,'%Y%m%d') = '$to_date' and pengelola in ('$p_vdrs2')");

                            }

                            $val_periodik2[$u] = $value;

                            $clr = getColorSLA($value)['clr'];
                            $clr_txt = getColorSLA($value)['clr_txt'];

                            ?>
                            <td align=center bgcolor="<?= $clr ?>">
                                <a href="javascript:void(0)" onclick="detail_periodik('<?php echo $to_date ?>','<?php echo $p_vdrs ?>')" style="color:<?=$clr_txt?>">
                                    <?= number_format($value,2) ?>
                                </a>
                            </td>
                            <?php
                        endforeach;

                        $lastArr2 = ($col-1);
                        $prevArr2 = ($lastArr2-1);

                        $tren2 = "";
                        $bgcolor_tren2="";
                        if($prevArr2 >= 0){
                            $lastVal = $val_periodik2[$lastArr2];
                            $prevVal = $val_periodik2[$prevArr2];

                            list($tren2, $bgcolor_tren2) = getTren($lastVal, $prevVal);

                        }
                        ?>
                        <td align=center bgcolor="<?=$bgcolor_tren2?>"><?=$tren2?></td>
                    </tr>
                </table>
                <strong>Target SLA 99,90%</strong>
                <br>
                Catatan warna background :
                <div style="background-color: #FDDA0D;width:120px;font-weight:bold">&nbsp; < 99.90 - 99.70</div>
                <div style="background-color: #FFC0CB;width:120px;font-weight:bold">&nbsp; < 99.70 - 99.50</div>
                <div style="background-color: #753636;width:120px;font-weight:bold;color:antiquewhite">&nbsp; < 99.50 - 99.00</div>
                <div style="background-color: #ff6666;width:120px;font-weight:bold">&nbsp; < 99.00</div>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <?php include("../common/inc_footer.php"); ?>
            </td>
        </tr>
        <!-- END TABLE CENTER -->
    </table>
</body>

</html>
<?php
CloseDb();
?>