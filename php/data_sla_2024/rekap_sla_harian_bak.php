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
<title>Rekap SLA Harian</title>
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

<script language="javascript">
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
                    <strong>KINERJA SLA HARIAN CMB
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
                        <option value="cabang" <?php echo ($p_type_filter == 'cabang' ? 'selected' : '') ?>>CABANG</option>
                        <option value="kacab" <?php echo ($p_type_filter == 'kacab' ? 'selected' : '') ?>>KACAB / KOORDINATOR</option>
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
                    $p_tgl[0] = "01 - " . $get_tgl_akhir;

                    $p_tgl_val[0] = $get_tgl_akhir;

                    $col += 1;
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
                } elseif ($get_tgl_akhir > '21' && $get_tgl_akhir <= '28') {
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
                Catatan warna background :
                <div style="background-color: #FDDA0D;width:120px;font-weight:bold">&nbsp; < 99.90 - 99.70</div>
                <div style="background-color: #FFC0CB;width:120px;font-weight:bold">&nbsp; < 99.70 - 99.50</div>
                <div style="background-color: #753636;width:120px;font-weight:bold;color:antiquewhite">&nbsp; < 99.50 - 99.00</div>
                <div style="background-color: #ff6666;width:120px;font-weight:bold">&nbsp; < 99.00</div>
                <br>
                <br>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr height="30" bgcolor="#D3D3D3" style="font-weight: bold;" align="center">
                        <td colspan="<?= (4 + $col) ?>">TANGGAL</td>
                        <?php
                        for ($i = 1; $i <= $hari_akhir; $i++) {
                            ?>
                        <td width="25">
                            <?= $i ?>
                        </td>
                        <?php
                        }
                        ?>
                    </tr>
                    <tr height="30" bgcolor="#77A6F4" style="font-weight: bold;" align="center">
                        <td>Rank</td>
                        <td>Cabang & Service Point</td>
                        <td>Kepala Cabang & Koordinator</td>
                        <td>Jumlah ATM</td>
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
                        <td colspan="<?= $i ?>" bgcolor="#FFBD33">SLA Harian</td>
                    </tr>
                    <?php
                    $add_sql = "";
                    if($p_value_filter != ""){
                        $add_sql.= "and ($p_type_filter like '%$p_value_filter%')";
                    }

                    $q = "select * from rekap_sla_harian_2024 where tahun='$p_tahun' and (bulan*1)='$p_bulan' $add_sql order by total desc";
                    $sql = $koneksi->query($q);
                    $no = 1;
                    $total_values = array_fill(0, count($p_tgl) + $hari_akhir, 0);
                    $row_count = 0;
                    $to_dates = array();  // Array untuk menyimpan to_date
                    $tgls = array();  // Array untuk menyimpan tgl
                    $vendors = array();
                    while ($row = mysqli_fetch_array($sql)) {
                        $sum_jml_atm = $sum_jml_atm + $row['jml_atm'];
                        $row_count++;

                        $vendors[]=$row['cabang'];
                        ?>
                    <tr height="30">
                        <td align=center><?= $no++ ?></td>
                        <td>
                            <?= $row['cabang'] ?>
                        </td>
                        <td>
                            <?= $row['kacab'] ?>
                        </td>
                        <td align=center><?= $row['jml_atm'] ?></td>
                        <?php
                            foreach ($p_tgl as $u => $tglnya):
                                $to_date = date('Ymd', strtotime($p_tahun . '-' . str_pad($p_bulan, 2, '0', STR_PAD_LEFT) . '-' . $p_tgl_val[$u]));

                                if (!isset($to_dates[$u])) {
                                    $to_dates[$u] = $to_date;  // Simpan to_date di array
                                }

                                $value = GetValue("detail_sla_periodik_2024", "ROUND(AVG((in_service*1)),2)", "date_format(to_date,'%Y%m%d') = '$to_date' and pengelola='" . $row['cabang'] . "'");
                                $total_values[$u] += $value;

                                $clr = "";
                                $clr_txt = "black";
                                if (($value < '99.90')) {
                                    $clr = '#FDDA0D';
                                    $clr_txt = "black";
                                }

                                if (($value < '99.70')) {
                                    // $clr = '#FDDA0D';
                                    $clr = '#FFC0CB';
                                    $clr_txt = "black";
                                }

                                if (($value < '99.50')) {
                                    // $clr = '#FFC0CB';
                                    $clr = '#753636';
                                    $clr_txt = 'white';
                                }

                                if (($value < '99.00')) {
                                    $clr = '#ff6666';
                                    $clr_txt = "black";
                                }

                                if (($value == '0.00')) {
                                    $clr = '#ff6666';
                                    $clr_txt = "black";
                                }

                                ?>
                        <td align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)"
                                onclick="detail_periodik('<?php echo $to_date ?>','<?= $row['cabang'] ?>')" style="color: <?=$clr_txt?>;">
                                <?= number_format($value,2) ?>
                            </a>
                        </td>
                        <?php
                            endforeach;

                            $index=0;
                            for ($i = 1; $i <= $hari_akhir; $i++) 
                            {
                                $i = str_pad($i, 2, '0', STR_PAD_LEFT);
                                $val = $row["tgl_$i"];
                                $total_values[count($p_tgl) + $i - 1] += $val;

                                $clr = "";
                                $clr_txt = "black";
                                if (($val < '99.90')) {
                                    $clr = '#FDDA0D';
                                    $clr_txt = "black";
                                }

                                if (($val < '99.70')) {
                                    // $clr = '#FDDA0D';
                                    $clr = '#FFC0CB';
                                    $clr_txt = "black";
                                }

                                if (($val < '99.50')) {
                                    // $clr = '#FFC0CB';
                                    $clr = '#753636';
                                    $clr_txt = 'white';
                                }

                                if (($val < '99.00')) {
                                    $clr = '#ff6666';
                                    $clr_txt = "black";
                                }

                                if (($val == '0.00')) {
                                    $clr = '#ff6666';
                                    $clr_txt = "black";
                                }

                                $tgl = date('Y-m-d', strtotime($p_tahun . '-' . $p_bulan . '-' . $i));

                                if (!isset($tgls[$index])) {
                                    $tgls[$index] = $tgl;  // Simpan tgl di array
                                }

                                $index++;

                                ?>
                        <td width="*" align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" onclick="detail('<?php echo $tgl ?>','<?= $row['cabang'] ?>')" style="color: <?=$clr_txt?>;">
                                <?= number_format($val,2) ?>
                            </a>
                        </td>
                        <?php
                            }
                            ?>
                    </tr>
                    <?php
                    }
                    ?>
                    <tr align="center" height="30">
                        <td colspan="3"><strong>GRAND TOTAL</strong></td>
                        <td>
                            <?= $sum_jml_atm ?>
                        </td>
                        <?php

                        $p_vdrs = implode("$",$vendors);
                        foreach ($total_values as $key => $total_value) {
                            $average_value = ($row_count > 0) ? $total_value / $row_count : 0;
                            $average_value = number_format($average_value,2);
                            $to_date = isset($to_dates[$key]) ? $to_dates[$key] : '';
                            $tgl = isset($tgls[$key]) ? $tgls[$key] : '';

                            $clr = "";
                            if (($average_value < 99.70)) {
                                $clr = '#FDDA0D';
                            }

                            if (($average_value < 99.50)) {
                                $clr = '#FFC0CB';
                            }

                            if (($average_value < 99.00)) {
                                $clr = '#ff6666';
                            }

                            if (($average_value == 0)) {
                                $clr = '';
                            }

                            $href = '<a href="javascript:void(0)" onclick="detail_periodik(\''.$to_date.'\',\''.$p_vdrs.'\')">
                                '.$average_value.'
                            </a>';
                            if($key > $u){
                                $href = '<a href="javascript:void(0)" onclick="detail(\'' . $tgl . '\',\''.$p_vdrs.'\')">
                                    ' . $average_value . '
                                </a>';
                            }
                            ?>
                            <td align="center" bgcolor="<?= $clr ?>"><?= $href ?></td>
                            <?php
                        }
                        ?>
                    </tr>
                </table>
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