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
OpenDb();    

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
  $p_db=$_REQUEST["p_db"];

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
  $p_vendor=$_REQUEST["p_vendor"];

$p_tanggal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal"]))    
  $p_tanggal=$_REQUEST["p_tanggal"];   

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail EJ</title>   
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
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Laporan Rekonsiliasi EJ (ATM) Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <th width="4%"  rowspan=2  align="center">NO</th>   
            <th rowspan=2>ID MESIN</th>
            <th rowspan=2>DENOM</th>
            <th  rowspan=2>LOKASI</th>
            <th colspan=2>PENGISIAN</th>
            <th colspan=2>RETURN</th>
            <th colspan=3>REMAINING</th>
            <th colspan=3>SELISIH</th>
            <th rowspan=2>KETERANGAN</th>  
     </tr>   
     <tr  height="30">   
            <th colspan=1 bgcolor=gray>TANGGAL</th>
            <th colspan=1 bgcolor=gray>ISI</th>
            <th colspan=1 bgcolor=gray>TANGGAL</th>
            <th colspan=1 bgcolor=gray>RETURN</th>
            <th colspan=1 bgcolor=gray>BILLCOUNT</th>
            <th colspan=1 bgcolor=gray>EJ</th>
            <th colspan=1 bgcolor=gray>NOTE PRESENTED</th>
            <th colspan=1 bgcolor=gray>FISIK - BC</th>
            <th colspan=1 bgcolor=gray>FISIK - EJ</th>
            <th colspan=1 bgcolor=gray>FISIK - NOTE PRESENTED</th>
     </tr> 
     <?php        
  OpenDb();   
$sum_begining_cash = 0;
$sum_return_total_fisik = 0;
$sum_return_remaining = 0;
$sum_remaining_ej = 0;
$sum_hnp = 0;
$sum_selisih_bc = 0;
$sum_selisih_ej = 0;
$sum_selisih_hnp = 0;

    if($p_db=='cmb_surabaya' || $p_db=='cmb_jaksel' || $p_db=='cmb_jatinegara'){
      $add_vendor=" and $p_db.get_vendor(a.id_atm)='$p_vendor'";
    }else{
      $add_vendor='';
    }

    $sql  ="SELECT 
    a.id_atm,
    b.id_proses,
    a.denom ,
    a.realisasi_tanggal,
    b.tanggal_ej,
    b.pengisian_waktu,
    a.isi_jumlah,
    b.pengisian_nominal,
    a.return_tanggal,
    ((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*a.denom) return_nominal,
    (a.isi_jumlah-b.penarikan_nominal) remaining_ej,
    b.selisih_fisik_bc,
    b.selisih_fisik_ej,
    b.penarikan_start,
    b.penarikan_end,
    b.penarikan_nominal,
    b.remark,
    b.created_by,
    b.created_date,
    b.updated_by,
    b.updated_date,
    (a.denom*b.sum_note_present) note_present ,
    (select max(remark) from remark_lap_ej where id_hdr = a.id and vendor='$p_vendor' and type='ATM') remarknya 
  FROM 
    $p_db.data_schedule_daily_v_2022  a left join data_struk_atm_ej_recon_v b on (trim(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), '\t', '') and a.realisasi_tanggal=b.tanggal_ej)  where substr(a.id_atm,1,3) <> 'S1R' and a.realisasi_tanggal  = '$p_tanggal' $add_vendor group by a.id_atm ORDER BY b.id_proses desc";

    // echo $sql;
	
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_cassete = 0;
           $sum_rejected = 0;
           $sum_remaining = 0;
           $sum_dispensed = 0;
           $sum_total = 0;

  while ($row = mysqli_fetch_array($result))  {

    //update biar lebih cepet -- 03082022
    $lokasi=GetValue("(select ifnull(max(lokasi),min(lokasi)) lokasi from $p_db.data_mesin  where id_atm='$row[id_atm]') aa","lokasi","1=1");
    $isi_waktu_sebelumnya=GetValue("(select realisasi_tanggal  from $p_db.data_schedule_daily_v_2022  where id_atm='$row[id_atm]' and realisasi_tanggal < '$row[realisasi_tanggal]' order by realisasi_tanggal desc limit 1) aa","realisasi_tanggal","1=1");
    $isi_jumlah_sebelumnya=GetValue("(select isi_jumlah from $p_db.data_schedule_daily_v_2022  where id_atm='$row[id_atm]' and realisasi_tanggal < '$row[realisasi_tanggal]' order by realisasi_tanggal desc limit 1) aa","isi_jumlah","1=1");
    $remaining_bc=GetValue("(select return_total_remaining from $p_db.data_schedule_daily_return_admin_v where realisasi_tanggal = '$row[realisasi_tanggal]' and id_atm='$row[id_atm]' order by realisasi_tanggal desc limit 1) aa","return_total_remaining","1=1");

    // echo "select return_total_remaining from $p_db.data_schedule_daily_return_admin_v where realisasi_tanggal = '$row[realisasi_tanggal]' and id_atm='$row[id_atm]' order by realisasi_tanggal desc limit 1";

    $return_tanggal=$p_tanggal;
    $return_jml=$row['return_nominal'];

    $bc_jml=$remaining_bc;

  $npp = $row['note_present'];
  $begining_cash = $isi_jumlah_sebelumnya;
  $begining_cash_tgl = $isi_waktu_sebelumnya;
  $return_total_fisik = $row['return_nominal'];
  $jumlah_tarik = $row['penarikan_nominal'];
  $return_remaining = $remaining_bc;

	$remaining_ej =0;
	if ($jumlah_tarik > 0)
	{
  	$remaining_ej = $begining_cash - $jumlah_tarik;
  }
  
  $hnp=0;
  if($npp > 0){
    $hnp=$begining_cash-$npp;
  }
	
	$selisih_bc= $return_jml - $bc_jml;
	$selisih_ej = $return_jml - $remaining_ej;
	$selisih_hnp = $return_jml - $hnp;


$sum_begining_cash = $sum_begining_cash + $begining_cash;
$sum_return_total_fisik = $sum_return_total_fisik + $return_jml;
$sum_return_remaining = $sum_return_remaining + $bc_jml;
$sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
$sum_hnp = $sum_hnp + $hnp;
$sum_selisih_bc = $sum_selisih_bc + $selisih_bc;
$sum_selisih_ej = $sum_selisih_ej + $selisih_ej;
$sum_selisih_hnp = $sum_selisih_hnp + $selisih_hnp;


$color="";
if(empty($row['id_proses']))
  $color='red';


   ?>   
        <tr height="25" bgcolor="<?=$color?>">   
           <td align="center"><?php echo  ++$cnt ?></td>   
            <td><b><?php echo $row['id_atm']?></b></td>
            <td><?php echo $row['denom']?></td>
            <td><?php echo $lokasi?></td>
						<td align=left><b><?php echo $begining_cash_tgl?></b></td>
						<td align=right><?php echo number_format($begining_cash); ?>&nbsp;&nbsp;</td>
						<td align=left><b><?php echo $return_tanggal?>&nbsp;</b></td>
						<td align=right><?php echo number_format($return_jml)?>&nbsp;</td>
						<td align=right><?php echo number_format($bc_jml); ?>&nbsp;</td>
						<td align=right><?php echo number_format($remaining_ej); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($hnp); ?>&nbsp;&nbsp;</td>
						<td align=right><b><?php echo number_format($selisih_bc); ?>&nbsp;</b></td>
						<td align=right><b><?php echo number_format($selisih_ej); ?>&nbsp;&nbsp;</b></td>
						<td align=right><b><?php echo number_format($selisih_hnp); ?>&nbsp;&nbsp;</b></td>
            <td>
              <?php echo $row['remark']?>
              <br><br><?php echo $row['remarknya']?>
            </td>
        </tr>   
        <?php  } CloseDb();?>       

        <tr height="25">   
           <td align="center" colspan=5><b>T O T A L</b></td>
						<td align=right><b><?php echo number_format($sum_begining_cash); ?>&nbsp;&nbsp;</b></td>
            <td align=right></td>
						<td align=right><b><?php echo number_format($sum_return_total_fisik); ?>&nbsp;&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_return_remaining); ?>&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_remaining_ej); ?>&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_hnp); ?>&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_selisih_bc); ?>&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_selisih_ej); ?>&nbsp;&nbsp;</b></td>
						<td align=right><b><?php echo number_format($sum_selisih_hnp); ?>&nbsp;&nbsp;</b></td>
						<td></td>
        </tr>   

		
  </table> 
  </td>   
</tr>   
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Laporan Rekonsiliasi EJ (CRM) Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>
<table class="tab" id="table2" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
            <th width="4%"  align="center" rowspan=2>No</th>   
            <th rowspan=2>ID MESIN</th>
            <th rowspan=2>LOKASI</th>
            <th colspan=4>PENGISIAN</th>
            <th colspan=4>RETURN CPC</th>
            <th colspan=4>BILLCOUNT</th>
            <th rowspan=2>RETURN EJ</th>
            <th rowspan=2>RETURN <br>(CPC-BC)</th>
            <th rowspan=2>RETURN <br>(CPC-EJ)</th>
            <th rowspan=2>KETERANGAN</th>
     </tr>   
     <tr height="30">
       <th bgcolor=gray>Tanggal</th>
       <th bgcolor=gray>@50k</th>
       <th bgcolor=gray>@100k</th>
       <th bgcolor=gray>TOTAL</th>
       <th bgcolor=gray>Tanggal</th>
       <th bgcolor=gray>@50k</th>
       <th bgcolor=gray>@100k</th>
       <th bgcolor=gray>TOTAL</th>
       <th bgcolor=gray>Tanggal</th>
       <th bgcolor=gray>@50k</th>
       <th bgcolor=gray>@100k</th>
       <th bgcolor=gray>TOTAL</th>
    </tr>
<?php        
  OpenDb();   

    if($p_db=='cmb_surabaya' || $p_db=='cmb_jaksel' || $p_db=='cmb_jatinegara'){
      $add_vendor=" and $p_db.get_vendor(a.id_atm)='$p_vendor'";
    }else{
      $add_vendor='';
    }

$sum_remaining_ej = 0;
$sum_pengisian_50 = 0;
$sum_pengisian_100 = 0;
$sum_pengisian_all = 0;
$sum_return_50 = 0;
$sum_return_100 = 0;
$sum_return_all = 0;
$sum_return_admin_50 = 0;
$sum_return_admin_100 = 0;
$sum_return_admin_all = 0;
$sum_return_final = 0;
$sum_return_final_bc = 0;

    $sql="SELECT 
    a.id,
    a.id_atm, 
    b.id_proses, 
    a.denom , 
    a.realisasi_tanggal, 
    b.tanggal_ej, 
    a.return_tanggal, 
    ((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*a.denom) return_nominal, 
    b.setoran_nominal, 
    b.penarikan_nominal, 
    b.remark,
    (select max(remark) from remark_lap_ej where id_hdr = a.id and vendor='$p_vendor' and type='CRM') remarknya 
    FROM $p_db.data_schedule_daily_v_2022 a left join data_struk_atm_ej_recon_crm b on (trim(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), '\t', '') and a.realisasi_tanggal=b.tanggal_ej) where substr(a.id_atm,1,3) = 'S1R' and a.realisasi_tanggal = '$p_tanggal' $add_vendor group by a.id_atm ORDER BY b.id_proses desc";   
	
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_total = 0;
  while ($row = mysqli_fetch_array($result))  {

    //update biar lebih cepet -- 03082022
    $lokasi=GetValue("(select ifnull(max(lokasi),min(lokasi)) lokasi from $p_db.data_schedule_daily_v_2022  where id_atm='$row[id_atm]') aa","lokasi","1=1");
    $isi_waktu_sebelumnya=GetValue("(select realisasi_tanggal  from $p_db.data_schedule_daily_v_2022  where id_atm='$row[id_atm]' and realisasi_tanggal < '$row[realisasi_tanggal]' order by realisasi_tanggal desc limit 1) aa","realisasi_tanggal","1=1");

// $begining_cash = $row[pengisian_nominal];
$return_50 = GetValue("$p_db.data_schedule_daily_v_2022 a","((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*a.denom)","id_atm='$row[id_atm]' and realisasi_tanggal = '$p_tanggal' and denom='50000'");

$return_100 = GetValue("$p_db.data_schedule_daily_v_2022 a","((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*a.denom)","id_atm='$row[id_atm]' and realisasi_tanggal = '$p_tanggal' and denom='100000'");

$return_admin_50 = GetValue("$p_db.data_schedule_daily_return_cpc_v a","((billcount_50)*50000)","id_atm='$row[id_atm]' and realisasi_tanggal = '$p_tanggal'");

$return_admin_100 = GetValue("$p_db.data_schedule_daily_return_cpc_v a","((billcount_100)*100000)","id_atm='$row[id_atm]' and realisasi_tanggal = '$p_tanggal'");

$return_admin_all=($return_admin_50+$return_admin_100);

$return_all=($return_50+$return_100);

$begining_cash_50 = GetValue("$p_db.data_schedule_daily_v_2022 a","isi_jumlah","id_atm='$row[id_atm]' and realisasi_tanggal = '$isi_waktu_sebelumnya' and denom='50000'");

$begining_cash_100 = GetValue("$p_db.data_schedule_daily_v_2022 a","isi_jumlah","id_atm='$row[id_atm]' and realisasi_tanggal = '$isi_waktu_sebelumnya' and denom='100000'");

$begining_cash = GetValue("$p_db.data_schedule_daily_v_2022 a","sum(isi_jumlah)","id_atm='$row[id_atm]' and realisasi_tanggal = '$isi_waktu_sebelumnya'");
$deposit_cash = $row['setoran_nominal'];
$deposit_cash_50 = $row['setoran_nominal_50'];
$deposit_cash_100 = $row['setoran_nominal_100'];
$jumlah_tarik = $row['penarikan_nominal'];
$jumlah_tarik_50 = $row['penarikan_nominal_50'];
$jumlah_tarik_100 = $row['penarikan_nominal_100'];

	$remaining_ej =0;
	$remaining_ej_50 =0;
	$remaining_ej_100 =0;
	if ($jumlah_tarik > 0)
	{
	$remaining_ej = ($begining_cash + $deposit_cash) - $jumlah_tarik;
	$remaining_ej_50 = ($begining_cash_50 + $deposit_cash_50) - $jumlah_tarik_50;
	$remaining_ej_100 = ($begining_cash_100 + $deposit_cash_100) - $jumlah_tarik_100;
	}


$sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
$sum_pengisian_50 = $sum_pengisian_50 + $begining_cash_50;
$sum_pengisian_100 = $sum_pengisian_100 + $begining_cash_100;
$sum_pengisian_all = $sum_pengisian_all + $begining_cash;
$sum_return_50 = $sum_return_50 + $return_50;
$sum_return_100 = $sum_return_100 + $return_100;
$sum_return_all = $sum_return_all + $return_all;
$sum_return_admin_50 = $sum_return_admin_50 + $return_admin_50;
$sum_return_admin_100 = $sum_return_admin_100 + $return_admin_100;
$sum_return_admin_all = $sum_return_admin_all + $return_admin_all;
$sum_return_final = $sum_return_final + ($return_all-$remaining_ej);
$sum_return_final_bc = $sum_return_final_bc + ($return_admin_all-$remaining_ej);


$color="";
if(empty($row['id_proses']) )
  $color='red';


   ?>   
        <tr height="25" bgcolor="<?=$color?>">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><b><?php echo $row['id_atm']?></b></td>
          <td><?php echo $lokasi?></td>
          <td align=center><b><?php echo $isi_waktu_sebelumnya?></b></td>
          <td align=center><?php echo number_format($begining_cash_50)?></td>
          <td align=center><?php echo number_format($begining_cash_100)?></td>
          <td align=center><?php echo number_format($begining_cash)?></td>
          <td align=center><b><?php echo $p_tanggal?></b></td>
          <td align=center><?php echo number_format($return_50)?></td>
          <td align=center><?php echo number_format($return_100)?></td>
          <td align=center><?php echo number_format($return_all)?></td>
          <td align=center><b><?php echo $p_tanggal?></b></td>
          <td align=center><?php echo number_format($return_admin_50)?></td>
          <td align=center><?php echo number_format($return_admin_100)?></td>
          <td align=center><?php echo number_format($return_admin_all)?></td>
          <td align=center><?php echo number_format($remaining_ej)?></td>
          <td align=center><b><?php echo number_format($return_all-$return_admin_all)?></b></td>
          <td align=center><b><?php echo number_format($return_all-$remaining_ej)?></b></td>
          <td>
            <?php 
              echo $row['remark'];
            ?>
            <br>
            <?php 
              echo $row['remarknya'];
            ?>
            </br>
            <?php
            $brm=GetValue_New($koneksi,"aktivitas_mesin","COUNT(1)","id_mesin='".trim($row['id_atm'])."' and tanggal_isi like '%".$p_tanggal."%' and aktivitas like '%BRM%'");
            $gagal=GetValue_New($koneksi,"aktivitas_mesin","COUNT(1)","id_mesin='".trim($row['id_atm'])."' and tanggal_isi like '%".$p_tanggal."%' and aktivitas like '%MAAF,%'");

            if($brm > 0){
              echo '<br><b><i>BRM : '.$brm.'</i></b>';
            }
            if($gagal > 0){
              echo '<br><b><i>Trans. Gagal : '.$gagal.'</i></b>';
            }
            ?>
          </td>
        </tr>   
        <?php  } CloseDb();?>       

        <tr height="25">   
           <td align="center" colspan=4><b>T O T A L</b></td>
						<td align=center><b><?php echo number_format($sum_pengisian_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_pengisian_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_pengisian_all); ?>&nbsp;</b></td>
            <td></td>
            <td align=center><b><?php echo number_format($sum_return_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_all); ?>&nbsp;</b></td>
            <td></td>
            <td align=center><b><?php echo number_format($sum_return_admin_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_admin_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_admin_all); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_remaining_ej); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_final_bc); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_final); ?>&nbsp;</b></td>
						<td></td>
        </tr>   

		
  </table>         
</body>   
</html>   
<?php     
CloseDb();   
?>   
<!-- <script language='JavaScript'>  
      Tables('table', 1, 0);         
      Tables('table2', 1, 0);         
</script>     -->
