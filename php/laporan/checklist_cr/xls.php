<?php  
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");  

$p_tahun = $_GET['p_tahun'] ?? date('Y');
$p_bulan = $_GET['p_bulan'] ?? date('m');
$p_vendor = $_GET['p_vendor'] ?? 'All';
$p_type = $_GET['p_type'] ?? 'team';

//judul
if($p_type == 'team')
{
    $judul = 'Trip Tim CR';
}
elseif($p_type == 'total')
{
    $judul = 'Trip Pengisian';
}
else
{
    $judul = 'Trip Return';
}

if($p_vendor == 'all')
{
    $vendor = 'All Vendor';
}
else
{
    $vendor = $p_vendor;
}

$nama_file = $judul.' '.$vendor.' '.getBulanSingkat($p_bulan).' Tahun '.$p_tahun.' Exported On '.date('YmdHis').'.xls';

$kalender = CAL_GREGORIAN;
$hari = cal_days_in_month($kalender, $p_bulan, $p_tahun);

// Set header agar browser mengenali sebagai file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=".$nama_file);

$judul = strtoupper($judul);

?>
<html>
    <head>
    <title>Cetak Trip Pengisian</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <style>
        BODY,
        tr,
        td {
        font-family: Helvetica, Arial, sans-serif;
        font-size: 11px;
        scrollbar-3dlight-color: #9FD468;
        scrollbar-arrow-color: #9FD468;
        scrollbar-base-color: #6BA730;
        scrollbar-darkshadow-color: Black;
        scrollbar-face-color: #6BA730;
        scrollbar-highlight-color: #9FD468;
        scrollbar-shadow-color: #9FD468;
        scrollbar-track-color: #9FD468;
        }


        a:hover {
        text-decoration: overline;
        font-weight: bold;
        }


        .boxform {
        BORDER-BOTTOM: #B0FF82 thin groove;
        BORDER-LEFT: #B0FF82 thin groove;
        BORDER-RIGHT: #B0FF82 thin groove;
        BORDER-TOP: #B0FF82 thin groove;
        FONT-FAMILY: Arial, Helvetica, sans-serif;
        FONT-SIZE: 11px;
        background: #F7FFF2;
        }

        .boxnobdr {
        BORDER-BOTTOM: 1px;
        BORDER-LEFT: 1px;
        BORDER-RIGHT: 1px;
        BORDER-TOP: 1px;
        FONT-FAMILY: Arial;
        FONT-SIZE: 11 px;
        }

        .boxhejo {
        BORDER-BOTTOM: #CACACA thin groove;
        BORDER-LEFT: #CACACA thin groove;
        BORDER-RIGHT: #CACACA thin groove;
        BORDER-TOP: #CACACA thin groove;
        FONT-FAMILY: Arial;
        SIZE: 9px;
        color: #15165E;
        background: #00FF33;
        }

        .boxlog {
        BORDER-BOTTOM: #999999 thin groove;
        BORDER-LEFT: #999999 thin groove;
        BORDER-RIGHT: #999999 thin groove;
        BORDER-TOP: #999999 thin groove;
        FONT-FAMILY: Arial;
        FONT-SIZE: 11 px;
        background: #FFFFFF;
        }

        .bStyle {
        BORDER-BOTTOM: #999999 thin groove;
        BORDER-LEFT: #999999 thin groove;
        BORDER-RIGHT: #999999 thin groove;
        BORDER-TOP: #999999 thin groove;
        FONT-FAMILY: Verdana;
        FONT-SIZE: xx-small;
        FONT-WEIGHT: bold;
        background: #EBEBEB;
        }

        select {
        background: #F7FFF2;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        }

        textarea {
        BORDER-BOTTOM: #B0FF82 thin groove;
        BORDER-LEFT: #B0FF82 thin groove;
        BORDER-RIGHT: #B0FF82 thin groove;
        BORDER-TOP: #B0FF82 thin groove;
        background: #F7FFF2;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        }

        .title {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        font-weight: bold;
        color: #418101;
        }

        .titlebig {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 20px;
        color: #FFFFFF;

        }

        .query {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        font-weight: bold;
        color: #666666;
        }

        .greeting {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        color: #2C1858;
        }

        .tlabel {
        background: #EAFFDD;
        }

        .tfield {
        background: #F3FFEC;
        }

        .list01 {
        background: #F1F9E8;
        }

        .list02 {
        background: #E9F5DC;
        }

        .putih {
        font-family: Arial;
        font-size: 9px;
        BORDER-BOTTOM: #B0FF82 thin groove;
        BORDER-LEFT: #B0FF82 thin groove;
        BORDER-RIGHT: #B0FF82 thin groove;
        BORDER-TOP: #B0FF82 thin groove;

        }

        .dotskiribawah {
        BORDER-RIGHT: #3a3a3a 0px dotted;
        BORDER-TOP: #3a3a3a 0px dotted;
        BORDER-LEFT: #3a3a3a 1px dotted;
        BORDER-BOTTOM: #3a3a3a 1px dotted
        }

        .dotskananbawah {
        BORDER-RIGHT: #3a3a3a 1px dotted;
        BORDER-TOP: #3a3a3a 0px dotted;
        BORDER-LEFT: #3a3a3a 0px dotted;
        BORDER-BOTTOM: #3a3a3a 1px dotted
        }

        .dotsbawah {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 0px dotted;
        BORDER-TOP: #3a3a3a 0px dotted;
        BORDER-LEFT: #3a3a3a 0px dotted;
        BORDER-BOTTOM: #3a3a3a 1px dotted
        }

        .dotsall {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px dotted;
        BORDER-TOP: #3a3a3a 1px dotted;
        BORDER-LEFT: #3a3a3a 1px dotted;
        BORDER-BOTTOM: #3a3a3a 1px dotted
        }

        .kiatba {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 0px;
        BORDER-TOP: #3a3a3a 1px thin groove;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .kaatba {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px thin groove;
        BORDER-TOP: #3a3a3a 1px thin groove;
        BORDER-LEFT: #3a3a3a 0px thin groove;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .kiba {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 0px;
        BORDER-TOP: #3a3a3a 0px;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .kaba {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px thin groove;
        BORDER-TOP: #3a3a3a 0px;
        BORDER-LEFT: #3a3a3a 0px;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .kikaat {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px thin groove;
        BORDER-TOP: #3a3a3a 1px thin groove;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 0px
        }

        .kikaba {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px thin groove;
        BORDER-TOP: #3a3a3a 0px;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .kiri {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 0px;
        BORDER-TOP: #3a3a3a 0px;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 0px
        }

        .kabeh {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 1px thin groove;
        BORDER-TOP: #3a3a3a 1px thin groove;
        BORDER-LEFT: #3a3a3a 1px thin groove;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .ngisor {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-BOTTOM: #3a3a3a 1px thin groove
        }

        .lineall {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a thin groove;
        BORDER-TOP: #3a3a3a thin groove;
        BORDER-LEFT: #3a3a3a thin groove;
        BORDER-BOTTOM: #3a3a3a thin groove;
        background: #E9F5DC
        }

        .linenoright {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        BORDER-RIGHT: #3a3a3a 0px;
        BORDER-TOP: #3a3a3a thin groove;
        BORDER-LEFT: #3a3a3a thin groove;
        BORDER-BOTTOM: #3a3a3a thin groove;
        background: #E9F5DC
        }

        @media print {
            .noprint {
                display: none;
            }


            th {
                font-family: Arial;
                color: black;
                background-color: lightgrey;
            }

            thead {
                display: table-header-group;
            }

            tbody {
                display: table-row-group;
            }
        }
    </style>
    </head>
    <body>
        <h2>REKAP <?php echo $judul?> HARIAN BY SIM <?php echo getBulanSingkat($p_bulan).' '.$p_tahun?></h2>
        <table style="border-collapse: collapse;width:100%" border="1" cellspacing="0" cellpadding="2">
            <thead>
                <tr bgcolor="#c0c0c0" style="text-align: center;font-weight:bold; font-size: 14px;">
                    <td rowspan="2" style="width:5%">NO.</td>
                    <td rowspan="2">CABANG</td>
                    <td colspan="<?php echo $hari?>"><?php echo $judul?></td>
                    <td rowspan="2">GRAND TOTAL</td>
                </tr>
                <tr bgcolor="#c0c0c0" style="text-align: center;font-weight:bold; font-size: 14px;">
                    <?php
                    for($i = 1; $i <= $hari; $i++):
                        ?>
                        <td><?php echo $i?></td>
                        <?php
                    endfor;
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = "select 
                    nama_cabang,
                    db_cabang,
                    vendor 
                from 
                    database_cabang_2021_v 
                where 
                    db_cabang like 'cmb%'
                    and (db_cabang = '$p_vendor' or vendor = '$p_vendor' or '".strtolower($p_vendor)."' = 'All') 
                order by 
                    nama_cabang 
                asc";
                $sql = mysqli_query($koneksi, $q);
                
                $num = 1;
                $grandTotal1 = 0;

                // Array untuk menyimpan grand total per tanggal
                $grandTotalPerTanggal = array_fill(1, $hari, 0);
                while($row = mysqli_fetch_array($sql))
                {

                    $nama_cabang = $row['nama_cabang'];
                    $db_cabang = $row['db_cabang'];
                    $vendor_cabang = $row['vendor'];

                    if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya')
                    {
                        $wh="a.vendor = '$vendor_cabang'";
                    }
                    else
                    {
                        $wh="1=1";
                    }

                    echo '<tr style="font-size: 14px;">';
                        echo '<td style="text-align:center">'.$num++.'</td>';
                        echo '<td>'.$nama_cabang.'</td>';

                        $grandTotal = 0;
                        for($i = 1;$i <= $hari; $i++):

                            $tgl = date('Y-m-d', strtotime($p_tahun.'-'.$p_bulan.'-'.$i));

                            if($p_type == 'team')
                            {
                                $pengisian = GetValue("(select realisasi_petugas from $db_cabang.v_tim_2024 a where a.realisasi_tanggal ='$tgl' and $wh) AA","COUNT(1)","1=1");
                            }
                            elseif($p_type == 'return')
                            {
                                $q_return = "select 
                                    id_atm 
                                from 
                                    $db_cabang.v_return_2024 a 
                                where 
                                    a.realisasi_tanggal ='$tgl' 
                                    and a.vendor = '$vendor_cabang'";
                                $pengisian = GetValue("($q_return) AA","COUNT(id_atm)","1=1");
                            }
                            else
                            {
                                $q_isi = "select 
                                    id_atm 
                                from 
                                    $db_cabang.v_pengisian_2024 a 
                                where 
                                    a.realisasi_tanggal ='$tgl' 
                                    and a.vendor = '$vendor_cabang'";
                                $pengisian = GetValue("($q_isi) AA","COUNT(id_atm)","1=1");
                            }

                            //hitung total per tgl disini

                            echo '<td style="text-align:center; font-weight:bold">'.$pengisian.'</td>';

                            $grandTotal = $grandTotal + $pengisian;

                            // Tambahkan pengisian ke grand total per tanggal
                            $grandTotalPerTanggal[$i] += $pengisian;

                        endfor;

                        echo '<td style="text-align:center; font-weight:bold">'.$grandTotal.'</td>';
                    echo '</tr>';

                    $grandTotal1 = $grandTotal1 + $grandTotal;
                }
                ?>
                <tr bgcolor="#c0c0c0" style="text-align: center;font-weight:bold; font-size: 14px;">
                    <td colspan="2">Grand Total</td>
                    <?php
                    for($i = 1; $i <= $hari; $i++):

                        //grand total per tanggal
                        ?>
                        <td><?php echo $grandTotalPerTanggal[$i]?></td>
                        <?php
                    endfor;
                    ?>
                    <td><?php echo $grandTotal1?></td>
                </tr>
            </tbody>
        </table>
    </body>
</html>