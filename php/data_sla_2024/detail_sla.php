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

$p_type_filter = 'terminal_id';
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
<title>Detail SLA</title>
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

function refresh() {
    location.reload();
}

function reproses_report() {
    newWindow("data_sla_2024_reproses_report.php?p_tahun=<?= $p_tahun ?>&p_type=DETAIL_SLA&ok=ok", "TambahPegawai", "800", "400",
            "resizable=1,scrollbars=1,status=0,toolbar=0")
    }

function detail(p_tgl, p_vdr, p_mesin) {
    newWindow("detil_sla.php?p_tgl=" + p_tgl + "&p_vdr=" + p_vdr + "&p_mesin="+p_mesin+"&ok=ok", "TambahPegawai", "1800", "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function detail_periodik(p_todate, p_vdr, p_idm) {
    var p_fromdate = "<?php echo $p_tahun . str_pad($p_bulan, 2, '0', STR_PAD_LEFT) ?>01";
    newWindow("detil_sla_periodik2.php?p_fromdate=" + p_fromdate + "&p_todate=" + p_todate + "&p_vdr=" + p_vdr +
        "&p_idm=" + p_idm + "&ok=ok",
        "TambahPegawai", "1800",
        "1400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}
</script>

</head>

<body>
    <TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0">
        <tr>
            <td COLSPAN=2 align="right">
                <!-- <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0" />Cetak</a> -->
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
                    <strong>DETAIL SLA CMB
                        <?= strtoupper(getBulanSingkat($p_bulan)) . ' ' . $p_tahun ?> (Estimasi)
                    </strong>
                </font>
                <br>
                <br>
                <form name="filterForm" id="filterForm" action="" method="GET">
                    Filter
                    <input type="hidden" name="p_tahun" value="<?php echo $p_tahun?>"/>
                    <input type="hidden" name="p_bulan" value="<?php echo $p_bulan?>"/>
                    <input type="hidden" name="p_id" value="<?php echo $p_id?>"/>
                    <select name="p_type_filter" id="p_type_filter">
                        <option value="terminal_id" <?php echo ($p_type_filter == 'terminal_id'?'selected':'')?>>ID_MESIN</option>
                        <option value="kanwil" <?php echo ($p_type_filter == 'kanwil'?'selected':'')?>>REGION</option>
                        <option value="area" <?php echo ($p_type_filter == 'area'?'selected':'')?>>AREA</option>
                        <option value="cabang" <?php echo ($p_type_filter == 'cabang'?'selected':'')?>>CABANG</option>
                        <option value="zona" <?php echo ($p_type_filter == 'zona'?'selected':'')?>>ZONA</option>
                    </select>
                    &nbsp;
                    <input type="text" name="p_value_filter" value="<?php echo $p_value_filter?>" placeholder="Masukan value..." autocomplete="off"/>
                    <br>
                    Menampilkan jumlah baris <input type="number" name="p_baris" value="<?php echo $p_baris?>" autocomplete="off" style="width: 70px;"/> dari total <span id="total_data" style="font-weight:bold">0</span> data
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

                $hari_akhir = $get_tgl_akhir;
                
                if (empty($get_tgl_akhir)) {
                    $get_tgl_akhir = (date('d'));
                }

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
                Catatan warna background :
                <div style="background-color: #FDDA0D;width:120px;font-weight:bold">&nbsp; < 99.90 - 99.70</div>
                <div style="background-color: #FFC0CB;width:120px;font-weight:bold">&nbsp; < 99.70 - 99.50</div>
                <div style="background-color: #753636;width:120px;font-weight:bold;color:antiquewhite">&nbsp; < 99.50 - 99.00</div>
                <div style="background-color: #ff6666;width:120px;font-weight:bold">&nbsp; < 99.00</div>
                <br>
                <i>Last updated : <a href="javascript:reproses_report()"><?php echo GetValue("rekap_sla_status_2024", "ifnull(MAX(rekap_at),SYSDATE())", "rekap_status = 'END' and tahun='$p_tahun' and rekap_type ='DETAIL_SLA'") ?></a></i>
                <br>
                <br>
                <table border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr height="30" bgcolor="#D3D3D3" style="font-weight: bold;" align="center">
                        <td colspan="<?= (7 + $col) ?>">TANGGAL</td>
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
                    <tr height="30" style="font-weight: bold;" align="center">
                        <td bgcolor="#77A6F4">No.</td>
                        <td bgcolor="#77A6F4">ID Mesin</td>
                        <td bgcolor="#77A6F4">Lokasi</td>
                        <td bgcolor="#77A6F4">Region</td>
                        <td bgcolor="#77A6F4">Area</td>
                        <td bgcolor="#77A6F4">Cabang</td>
                        <td bgcolor="#77A6F4">Zona</td>
                        <?php
                        foreach ($p_tgl as $tglnya):

                            $judul = '
                            IN Service
                            <br>
                            '. $tglnya.'
                            <br>
                            '. getBulanSingkat($p_bulan).'
                            ';
                            ?>
                        <td bgcolor="#77A6F4">
                            <?=$judul?>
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

                    $q = "select 
                    a.*,
                    (
                        select
                        ROUND(AVG((in_service*1)),2)
                        from
                        detail_sla_periodik_2024
                        where
                        terminal_id = a.terminal_id
                    ) total_inservice
                    from 
                    detail_sla_2024 a
                    where 
                    tahun='$p_tahun' and (bulan*1)='$p_bulan' $add_sql";
                    
                    $q .=" order by cabang asc,total_inservice asc
                    limit $p_baris";
                    $sql = $koneksi->query($q);
                    $no = 1;
                    while ($row = mysqli_fetch_array($sql)) {
                        ?>
                    <tr height="30">
                        <td align="center">
                            <?= $no++ ?>
                        </td>
                        <td>
                            <?= $row['terminal_id'] ?>
                        </td>
                        <td>
                            <?= $row['terminal_location'] ?>
                        </td>
                        <td>
                            <?= $row['kanwil'] ?>
                        </td>
                        <td>
                            <?= $row['area'] ?>
                        </td>
                        <td>
                            <?= $row['cabang'] ?>
                        </td>
                        <td>
                            <?= $row['zona'] ?>
                        </td>
                        <?php
                            foreach ($p_tgl as $u => $tglnya):
                                $from_date = date('Ymd', strtotime($p_tahun.'-'.str_pad($p_bulan, 2, '0', STR_PAD_LEFT) . '-01'));
                                $to_date = date('Ymd', strtotime($p_tahun.'-'. str_pad($p_bulan, 2, '0', STR_PAD_LEFT) .'-'. $p_tgl_val[$u]));

                                $value = GetValue("detail_sla_periodik_2024", "ifnull(ROUND(AVG((in_service*1)),2),0)", "date_format(from_date,'%Y%m%d') = '$from_date' and date_format(to_date,'%Y%m%d') = '$to_date' and trim(terminal_id)=trim('" . $row['terminal_id'] . "')");

                                $clr = getColorSLA($value)['clr'];
                                $clr_txt = getColorSLA($value)['clr_txt'];

                                ?>
                        <td align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" style="color: <?=$clr_txt?>;"
                                >
                            <!-- <a href="javascript:void(0)"
                                onclick="detail_periodik('<?php echo $to_date ?>','<?= $row['cabang'] ?>','<?= $row['terminal_id'] ?>')"
                                > -->
                                <?= $value ?>
                            </a>
                        </td>
                        <?php
                            endforeach;
                            ?>
                        <?php
                            for ($i = 1; $i <= $hari_akhir; $i++) {
                                $i = str_pad($i, 2, '0', STR_PAD_LEFT);
                                $val = $row["tgl_$i"];

                                $clr = getColorSLA($val)['clr'];
                                $clr_txt = getColorSLA($val)['clr_txt'];

                                $tgl = date('Y-m-d', strtotime($p_tahun . '-' . str_pad($p_bulan, 2, '0', STR_PAD_LEFT) . '-' . $i));

                                ?>
                        <td width="*" align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" style="color: <?=$clr_txt?>;">
                                <?= $val ?>
                            </a>
                        </td>
                        <?php
                            }
                            ?>
                    </tr>
                    <?php
                    }
                    ?>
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

    <script language='JavaScript'>
    // Tables('table', 1, 0);

    var span_total_data = document.getElementById('total_data');
    span_total_data.innerText = '<?php echo GetValue("detail_sla_2024","ifnull(count(1),0)","tahun='$p_tahun' and (bulan*1)='$p_bulan' $add_sql")?>';
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('filterForm');
            var inputs = form.getElementsByTagName('input');

            for (var i = 0; i < inputs.length; i++) {
                inputs[i].addEventListener('keydown', function (event) {
                    // Periksa apakah tombol yang ditekan adalah Enter (kode kunci 13)
                    if (event.keyCode === 13) {
                        event.preventDefault(); // Mencegah tindakan default (menghindari submit duplikat)
                        form.submit(); // Kirim form
                    }
                });
            }
        });
    </script>
</body>

</html>
<?php
CloseDb();
?>