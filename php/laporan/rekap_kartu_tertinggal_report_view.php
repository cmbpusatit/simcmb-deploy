<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$s_user = $_SESSION['login'];
$s_panggilan = $_SESSION['panggilan'];
$s_unit = $_SESSION['unit'];
$sub_unit = $_SESSION['sub_unit'];

$urut = isset($_REQUEST["urutan"]) ? $_REQUEST["urutan"] : "proses_id";
$id_atm = isset($_REQUEST["id_atm"]) ? $_REQUEST["id_atm"] : "";
$cabang = isset($_REQUEST["cabang"]) ? $_REQUEST["cabang"] : "cmb_surabaya";

$tanggal_isi = date("Y-m-d");
$tanggal_isi = GetValue("dual", "DATE_ADD('$tanggal_isi', INTERVAL -1 DAY)", "1=1");
if (isset($_REQUEST["tanggal_isi"])) {
    $tanggal_isi = $_REQUEST["tanggal_isi"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>REKAP KARTU TERTINGGAL BY EJ</title>
    <link rel="stylesheet" type="text/css" href="../../style/style/style.css">
    <link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">
    <script src="../../script/script/tooltips.js"></script>
    <script src="../../script/script/tables.js"></script>
    <script src="../../script/script/tools.js"></script>
    <style>

        body {
            font-family: Arial, sans-serif;
        }

        @media print {

            .no-print {
                display: none;
            }

            .is-print {
                display: inline;
            }
        }
    </style>
</head>

<body>
    <table align="center" border="0" width="98%" cellpadding="0" cellspacing="0" class="no-print" style="display: none;">
        <tr>
            <td colspan="2" align="right">
                <!-- <a href="cetak_report_rekon.php?tanggal_isi=<?php echo $tanggal_isi ?>&cabang=<?php echo $cabang ?>" target="_blank">
                    <img src="../images/ico/excel.png" border="0" />Cetak (.xls)
                </a> -->
                <a href="#" onClick="window.print();">
                    <img src="../images/ico/print.png" border="0" />Cetak
                </a>
                <a href="#" onclick="window.close();">
                    <img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup
                </a>
            </td>
        </tr>
    </table>

    <table border="0" cellpadding="10" width="100%" align="left">
        <?php include("../common/inc_header.php"); ?>
        <tr>
            <td align="left" valign="top">
                <center>
                    <h4><strong>REKAP KARTU TERTINGGAL BY EJ</strong></h4>
                    <form id="form1" name="form1" method="post" action="rekap_kartu_tertinggal_report_view.php">
                        <table width="100%">
                            <tr>
                                <td width="30%"><strong>TANGGAL EJ</strong></td>
                                <td width="70%" colspan="2">
                                    <input type="date" id="tanggal_isi" name="tanggal_isi" value="<?php echo $tanggal_isi ?>" class="no-print">
                                    <span class="is-print"><?php echo get_tanggal_text($tanggal_isi) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>CABANG</strong></td>
                                <td colspan="2">
                                    <select name="cabang" id="cabang" onchange="this.form.submit()" class="no-print">
                                        <option value="" <?php echo StringIsSelected('', $cabang); ?>>--Pilih--</option>
                                        <?php
                                        $sql = "SELECT * FROM data_cabang WHERE status_rbc='Y' $add_sql ORDER BY db";
                                        $result = mysqli_query($koneksi, $sql);

                                        $is_selected = "";
                                        while ($row = mysqli_fetch_array($result)) {

                                            if($cabang == $row['db'])
                                            {
                                                $is_selected = $row['nama_cabang'];
                                            }

                                        ?>
                                            <option value="<?php echo $row['db'] ?>" <?php echo StringIsSelected($row['db'], $cabang); ?>>
                                                <?php echo $row['nama_cabang'] ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <input type="submit" value="V I E W" class="no-print"> 
                                    <a href="#" onClick="window.print();">
                                        <input type="button" value="C E T A K" class="no-print"> 
                                    </a>
                                    <span class="is-print"><?php echo $is_selected ?></span>
                                </td>
                            </tr>
                        </table>
                    </form>
                </center><br /><br />

                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000" cellpadding="5">
                    <thead>
                        <tr bgcolor="#133959" style="color:white;font-weight:bold" height="25">
                            <th>NO.</th>
                            <th>ID MESIN</th>
                            <th>DENOM</th>
                            <th>LOKASI</th>
                            <th>TEXT EJ</th>
                            <th>JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = "SELECT 
                        a.*
                        FROM
                        (
                            SELECT
                            *
                            FROM
                            cmb_admin2.v_rpt_kartu_tertinggal
                            UNION ALL
                            SELECT
                            *
                            FROM
                            cmb_admin2.v_rpt_kartu_tertinggal_crm
                        ) a
                        where cabang = '$cabang' and tanggal_ej = '$tanggal_isi' and jumlah > 0
                        order by a.type_mesin, a.id_mesin"
                        ;

                        $sql = $koneksi->query($q);
                        $count = mysqli_num_rows($sql);

                        if($count == 0) {

                            $html = '<tr height="25"><td colspan=6 align=center>Belum ada data</td></tr>';

                        }else{

                            $no = 1; 
                            $html = '';
                            $sum_jumlah = 0;
                            while($row = mysqli_fetch_array($sql)) {
                                $cabang = $row['cabang'];
                                $proses_id = $row['proses_id'];
                                $pengisian_waktu = $row['pengisian_waktu'];
                                $tanggal_isi = $row['tanggal_isi'];
                                $tanggal_ej = $row['tanggal_ej'];
                                $type_mesin = $row['type_mesin'];
                                $id_mesin = $row['id_mesin'];
                                $denom = $row['denom'];
                                $lokasi = $row['lokasi'];
                                $text_ej = $row['text_ej'];
                                $jumlah = $row['jumlah'];
    
                                $html.='<tr height="25">';
                                    $html.='<td align=center width="20">'.$no++.'</td>';
                                    // $html.='<td>'.$pengisian_waktu.'</td>';
                                    $html.='<td>'.$id_mesin.'</td>';
                                    $html.='<td align=right>'.$denom.'</td>';
                                    $html.='<td>'.$lokasi.'</td>';
                                    $html.='<td>'.$text_ej.'</td>';
                                    $html.='<td align=right>'.$jumlah.'</td>';
                                $html.='</tr>';

                                $sum_jumlah = $sum_jumlah + $jumlah;
                            }

                            $html.= '<tr height=25 bgcolor="#133959" style="color:white;font-weight:bold">';
                                $html.= '<td colspan=5 align=center><b>TOTAL</b></td>';
                                $html.= '<td align=right><b>'.$sum_jumlah.'</b></td>';
                            $html.= '</tr>';

                        }

                        echo $html;
                        ?>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <?php include("../common/inc_footer.php"); ?>
            </td>
        </tr>
    </table>

    <script>
        function refresh() {
            document.location.href = "rekap_kartu_tertinggal_report_view.php?tanggal_isi=<?php echo $tanggal_isi ?>&cabang=<?php echo $cabang ?>";
        }

        function detil_ej(id_atm) {
            newWindow("../data_struk_atm_spv/data_struk_atm_penarikan_report_cetak.php?id_proses=" + id_atm, "TambahPegawai", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0");
        }
    </script>
</body>

</html>
