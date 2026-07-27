<?php
// require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$db = new PDO('mysql:host=localhost;dbname=cmb_admin2', 'cmb', 'Cmb#2020');

$s_user = $_SESSION['login'];
$s_panggilan = $_SESSION['panggilan'];
$s_unit = $_SESSION['unit'];
$sub_unit = $_SESSION['sub_unit'];

$urut = isset($_REQUEST["urutan"]) ? $_REQUEST["urutan"] : "proses_id";
$id_atm = isset($_REQUEST["id_atm"]) ? $_REQUEST["id_atm"] : "";
$cabang = isset($_REQUEST["cabang"]) ? $_REQUEST["cabang"] : "cmb_surabaya";

$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];  

$tgl_awal = "$p_tahun-$p_bulan-01";

$date = new DateTime($tgl_awal);
$date->modify('+1 month');
$tgl_akhir = $date->format('Y-m-d');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>REKAP TRANSAKSI MESIN BY EJ</title>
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
        <?php 
            // include("../common/inc_header.php"); 
        ?>
        <tr>
            <td align="left" valign="top">
                <center>
                    <h4><strong>REKAP TRANSAKSI MESIN BY EJ</strong></h4>
                    <form id="form1" name="form1" method="post" action="rkp_trx_mesin_report_view.php">
                        <table width="100%">
                            <tr>
                                <td width="30%" ><strong>PERIODE</strong></td>
                                <td  width="70%" colspan="2">
                                    <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                                        <?php
                                        $q="select kode,nama from adm_system where kategori='BULAN' order by kode asc";
                                        $sql=$koneksi->query($q);
                                        while($data=mysqli_fetch_array($sql)){
                                        ?>
                                        <option value="<?php echo $data['kode']?>" <?php if($data['kode']==$p_bulan) echo 'selected'?>><?php echo strtoupper($data['nama'])?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <select name="p_tahun" id="p_tahun" onChange="this.form.submit()">
                                        <?php
                                        $a=date('Y')-5;
                                        for($i=$a;$i <= date('Y');$i++){
                                        ?>
                                        <option value="<?php echo $i?>" <?php if($i==$p_tahun) echo 'selected'?>><?php echo $i?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>CABANG</strong></td>
                                <td colspan="2">
                                    <select name="cabang" id="cabang" onchange="this.form.submit()" class="no-print">
                                        <option value="" <?php echo StringIsSelected('', $cabang); ?>>--Pilih--</option>
                                        <!-- <option value="All" <?php echo StringIsSelected('All', $cabang); ?>>--All--</option> -->
                                        <?php
                                        $sql = "SELECT * FROM data_cabang WHERE status_rbc='Y' AND id_cabang IN (1, 3, 7, 12) ORDER BY db";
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
                                    <a href="rkp_trx_mesin_report_xls.php?p_bulan=<?php echo $p_bulan ?>&p_tahun=<?php echo $p_tahun ?>&cabang=<?php echo $cabang ?>" target="_blank">
                                        <input type="button" value="C E T A K .xls" class="no-print"> 
                                    </a>
                                    <span class="is-print"><?php echo $is_selected ?></span>
                                </td>
                            </tr>
                        </table>
                    </form>
                </center><br /><br />

                <span style="font-weight:bold;color:red">*)</span>&nbsp;Daftar mesin sesuai dengan data EJ yang diupload oleh team Rekonsiliasi
                <br>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000" cellpadding="5">
                    <thead>
                        <tr bgcolor="#133959" style="color:white;font-weight:bold" height="25">
                            <th>NO.</th>
                            <th>ID MESIN</th>
                            <th>PENARIKAN</th>
                            <th>SETORAN</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        // 1️⃣ Ambil list cabang dari data_cabang
                        $stmt = $pdo->prepare("SELECT db FROM data_cabang WHERE db_2 = :cabang");
                        $stmt->execute([':cabang' => $cabang]);
                        $list_cabang = $stmt->fetchAll(PDO::FETCH_COLUMN);

                        // Siapkan placeholders untuk IN (...)
                        $placeholders = str_repeat('?,', count($list_cabang) - 1) . '?';

                        // 2️⃣ Query Penarikan (pola cepat)
                        $sql_penarikan = "
                            SELECT TRIM(id_atm) id_atm, SUM(penarikan) AS penarikan FROM (
                                SELECT id_atm, COUNT(record) AS penarikan
                                FROM data_struk_atm_penarikan_crm
                                WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
                                GROUP BY id_atm

                                UNION ALL

                                SELECT id_atm, COUNT(record) AS penarikan
                                FROM data_struk_atm_penarikan
                                WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
                                GROUP BY id_atm

                                UNION ALL

                                SELECT a.TID AS id_atm, COUNT(a.traceNumber) AS penarikan
                                FROM tJalinWithdrawalV2 a
                                JOIN tJalinHeaderV2 b ON a.processID = b.processID
                                JOIN data_cabang c ON b.vendorCode = c.vendor
                                WHERE c.db IN ($placeholders) AND a.transactionTime >= ? AND a.transactionTime < ?
                                GROUP BY a.TID
                            ) z
                            GROUP BY TRIM(id_atm)
                        ";

                        // Gabungkan semua parameter
                        $params = array_merge(
                            $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan_crm
                            $list_cabang, [$tgl_awal, $tgl_akhir],  // utk data_struk_atm_penarikan
                            $list_cabang, [$tgl_awal, $tgl_akhir]   // utk tJalinWithdrawalV2
                        );

                        $stmt = $pdo->prepare($sql_penarikan);
                        $stmt->execute($params);
                        $penarikan_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        // 3️⃣ Query Setoran (masih sama, tidak perlu ubah)
                        $sql_setoran = "
                            SELECT TRIM(id_atm) id_atm, COUNT(record) AS setoran
                            FROM data_struk_atm_setoran_crm
                            WHERE cabang IN ($placeholders) AND tanggal >= ? AND tanggal < ?
                            GROUP BY TRIM(id_atm)
                        ";

                        $params_setoran = array_merge($list_cabang, [$tgl_awal, $tgl_akhir]);
                        $stmt2 = $pdo->prepare($sql_setoran);
                        $stmt2->execute($params_setoran);
                        $setoran_data = $stmt2->fetchAll(PDO::FETCH_ASSOC);

                        // 4️⃣ Merge Manual di PHP
                        $setoran_indexed = [];
                        foreach ($setoran_data as $row) {
                            $setoran_indexed[$row['id_atm']] = $row['setoran'];
                        }

                        $final_result = [];
                        foreach ($penarikan_data as $row) {
                            $id_atm = $row['id_atm'];
                            $penarikan = $row['penarikan'];
                            $setoran = isset($setoran_indexed[$id_atm]) ? $setoran_indexed[$id_atm] : 0;

                            $final_result[] = [
                                'id_atm' => $id_atm,
                                'penarikan' => $penarikan,
                                'setoran' => $setoran
                            ];
                        }

                        if(count($final_result) == 0) {

                            $html = '<tr height="25"><td colspan=5 align=center>Belum ada data</td></tr>';

                        }else{

                            $no = 1; 
                            $html = '';
                            $sum_penarikan = 0;
                            $sum_setoran = 0;
                            $sum_jumlah = 0;

                            foreach($final_result as $row):

                                $id_atm = $row['id_atm']; 
                                $penarikan = $row['penarikan'];
                                $setoran = $row['setoran'];
                                $jumlah = ($penarikan+$setoran);

                                $html.='<tr height="25">';
                                    $html.='<td align=center width="20">'.$no++.'</td>';
                                    $html.='<td>'.$id_atm.'</td>';
                                    $html.='<td align=right>'.$penarikan.'</td>';
                                    $html.='<td align=right>'.$setoran.'</td>';
                                    $html.='<td align=right>'.$jumlah.'</td>';
                                $html.='</tr>';

                                $sum_setoran = $sum_setoran + $setoran;
                                $sum_penarikan = $sum_penarikan + $penarikan;
                                $sum_jumlah = $sum_jumlah + $jumlah;

                            endforeach;

                            $html.= '<tr height=25 bgcolor="#133959" style="color:white;font-weight:bold">';
                                $html.= '<td colspan=2 align=center><b>GRAND TOTAL</b></td>';
                                $html.= '<td align=right><b>'.$sum_penarikan.'</b></td>';
                                $html.= '<td align=right><b>'.$sum_setoran.'</b></td>';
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
            document.location.href = "rkp_trx_mesin_report_view.php?p_bulan=<?php echo $p_bulan ?>&p_tahun=<?php echo $p_tahun ?>&cabang=<?php echo $cabang ?>";
        }
        function cetak_xls() {
            document.location.href = "rkp_trx_mesin_report_xls.php?p_bulan=<?php echo $p_bulan ?>&p_tahun=<?php echo $p_tahun ?>&cabang=<?php echo $cabang ?>";
        }
    </script>
</body>

</html>
