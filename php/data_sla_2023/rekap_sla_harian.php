<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_bulan = date('m');
if (isset($_REQUEST["p_bulan"]))
    $p_bulan = $_REQUEST["p_bulan"];

$p_tahun = date('Y');
if (isset($_REQUEST["p_tahun"]))
    $p_tahun = $_REQUEST["p_tahun"];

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
                <?php
                $kalender = CAL_GREGORIAN;
                $hari = cal_days_in_month($kalender, $p_bulan, $p_tahun);

                $hari_akhir = $hari;
                if ($hari_akhir <> date('d') && $p_bulan == date('m') && $p_tahun == date('Y'))
                    $hari_akhir = date('d');


                $p_tgl = array();
                $p_tgl_val = array();
                $get_tgl_akhir = GetValue("detail_sla_periodik", "date_format(max(to_date),'%d')", "date_format(to_date,'%Y-%m') = '$p_tahun-$p_bulan'");
                // $get_tgl_akhir = 30;
                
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
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr height="30" bgcolor="#D3D3D3" style="font-weight: bold;" align="center">
                        <td colspan="<?= (5 + $col) ?>">TANGGAL</td>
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
                        <td bgcolor="#32cd32">Potensi Denda<br>
                            <?= getBulanSingkat($p_bulan) ?>
                        </td>
                        <td colspan="<?= $i ?>" bgcolor="#FFBD33">SLA Harian</td>
                    </tr>
                    <?php
                    $q = "select * from rekap_sla_harian where tahun='$p_tahun' and bulan='$p_bulan' order by total desc";
                    $sql = $koneksi->query($q);
                    $no = 1;
                    while ($row = mysqli_fetch_array($sql)) {
                        $sum_jml_atm = $sum_jml_atm + $row['jml_atm'];
                        $sum_potensi_denda = $sum_potensi_denda + $row['potensi_denda'];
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
                                $to_date = date('Ymd', strtotime($p_tahun . '' . $p_bulan . '' . $p_tgl_val[$u]));

                                $value = GetValue("detail_sla_periodik", "ROUND(AVG((in_service*1)),2)", "date_format(to_date,'%Y%m%d') = '$to_date' and pengelola='" . $row['cabang'] . "'");

                                $clr = "";
                                if (($value < '99.70')) {
                                    $clr = '#FDDA0D';
                                }

                                if (($value < '99.50')) {
                                    $clr = '#FFC0CB';
                                }

                                if (($value < '99.00')) {
                                    $clr = '#ff6666';
                                }

                                if (($value == 0)) {
                                    $clr = '';
                                }

                                ?>
                        <td align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)"
                                onclick="detail_periodik('<?php echo $to_date ?>','<?= $row['cabang'] ?>')">
                                <?= $value ?>
                            </a>
                        </td>
                        <?php
                            endforeach;
                            ?>
                        <td align=center><?= $row['potensi_denda'] ?></td>
                        <?php
                            for ($i = 1; $i <= $hari_akhir; $i++) {
                                $i = str_pad($i, 2, '0', STR_PAD_LEFT);
                                $val = $row["tgl_$i"];

                                $clr = "";
                                if (($val < '99.70')) {
                                    $clr = '#FDDA0D';
                                }

                                if (($val < '99.50')) {
                                    $clr = '#FFC0CB';
                                }

                                if (($val < '99.00')) {
                                    $clr = '#ff6666';
                                }

                                if (($val == 0)) {
                                    $clr = '';
                                }

                                $tgl = date('Y-m-d', strtotime($p_tahun . '-' . $p_bulan . '-' . $i));

                                ?>
                        <td width="*" align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" onclick="detail('<?php echo $tgl ?>','<?= $row['cabang'] ?>')">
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
                    <tr align="center" height="30">
                        <td colspan="3"><strong>GRAND TOTAL</strong></td>
                        <td>
                            <?= $sum_jml_atm ?>
                        </td>
                        <?php
                        foreach ($p_tgl as $u => $tglnya):
                            $to_date = date('Ymd', strtotime($p_tahun . '' . $p_bulan . '' . $p_tgl_val[$u]));

                            $value = GetValue("detail_sla_periodik", "ROUND(AVG((in_service*1)),2)", "date_format(to_date,'%Y%m%d') = '$to_date'");

                            $clr = "";
                            if (($value < '99.70')) {
                                $clr = '#FDDA0D';
                            }

                            if (($value < '99.50')) {
                                $clr = '#FFC0CB';
                            }

                            if (($value < '99.00')) {
                                $clr = '#ff6666';
                            }

                            if (($value == 0)) {
                                $clr = '';
                            }

                            ?>
                        <td align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" onclick="detail_periodik('<?php echo $to_date ?>','')">
                                <?= $value ?>
                            </a>
                        </td>
                        <?php
                        endforeach;
                        ?>
                        <td>
                            <?= $sum_potensi_denda ?>
                        </td>
                        <?php
                        for ($i = 1; $i <= $hari_akhir; $i++) {
                            $i = str_pad($i, 2, '0', STR_PAD_LEFT);

                            $tgl = date('Y-m-d', strtotime($p_tahun . '-' . $p_bulan . '-' . $i));

                            $val = GetValue("detail_sla_harian", "ROUND(AVG((in_service*1)),2)", "tanggal = '$tgl'");

                            $clr = "";
                            if (($val < '99.70')) {
                                $clr = '#FDDA0D';
                            }

                            if (($val < '99.50')) {
                                $clr = '#FFC0CB';
                            }

                            if (($val < '99.00')) {
                                $clr = '#ff6666';
                            }

                            if (($val == 0)) {
                                $clr = '';
                            }

                            ?>
                        <td width="*" align=center bgcolor="<?= $clr ?>">
                            <a href="javascript:void(0)" onclick="detail('<?php echo $tgl ?>','')">
                                <?= $val ?>
                            </a>
                        </td>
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