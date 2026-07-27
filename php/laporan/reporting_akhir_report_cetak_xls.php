<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");      
$s_user = $_SESSION['login'];  
OpenDb();   
$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$bulan =date('m');   
if (isset($_REQUEST["bulan"]))   
  $bulan=$_REQUEST["bulan"];   

$tahun =date('Y');   
if (isset($_REQUEST["tahun"]))   
  $tahun=$_REQUEST["tahun"];      

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];   

$opsi ="tgl";   
if (isset($_REQUEST["opsi"]))   
  $opsi=$_REQUEST["opsi"];   

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];

if($cabang=="" && $opsi=="pid"){
  $cabang="cmb_bandung";
}

$realisasi_tanggal =date("Y-m-d");    
if (isset($_REQUEST["tanggal"]))   
  $realisasi_tanggal=$_REQUEST["tanggal"]; 
  
$realisasi_tanggal2 =date("Y-m-d");    
if (isset($_REQUEST["tanggal2"]))   
  $realisasi_tanggal2=$_REQUEST["tanggal2"]; 

$varbaris=1000;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    
      
$hal=0;    
if (isset($_REQUEST["hal"]))    
  $hal = $_REQUEST["hal"];    
    
$urut = "realisasi_tanggal,vendore";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"]; 
  
$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];    

$p_jenis='BULANAN';    
if (isset($_REQUEST["p_jenis"]))    
  $p_jenis = $_REQUEST["p_jenis"];    

$p_tgl_awal =date('Y-m-d');   
if (isset($_REQUEST["p_tgl_awal"]))   
  $p_tgl_awal=$_REQUEST["p_tgl_awal"];      

$p_tgl_akhir =date('Y-m-d');   
if (isset($_REQUEST["p_tgl_akhir"]))   
  $p_tgl_akhir=$_REQUEST["p_tgl_akhir"];    

header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=laporan_isi_return_".$cabang."_".$p_tahun."_".$p_bulan."_Exported_on_".date('YmdHis').".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  


?>  
<html>  
<head>  
<title>  
Laporan Akhir
</title>  
<style type="text/css">  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}  
</style>  
</head>  
<body>  
<table width="900" border="0">  
  <tr>  
    <td>  
<table border="0">  
    <tr HEIGHT="1">  
    <td colspan="9"></td>  
    </tr>  
<tr>  
    <td colspan="9"><div align="center"><FONT SIZE="5" COLOR=""><?="laporan_isi_return_".$cabang."_".$p_tahun."_".$p_bulan?> </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="9"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td>
      <table border="1" id="table" class="tab" bordercolor="#000000">  
        <tr HEIGHT="30" BGCOLOR="yellow">   
                <th>NO</th>
                <th>VENDOR</th>
                <th>TANGGAL</th>
                <th>ID ATM</th>
                <th>LOKASI</th>
                <th>DENOM</th>
                <th>PENGISIAN</th>
                <th>RETURN</th>
                <th>SELISIH</th>
        </tr>
        <?php      
      $denom="";
      if($id_mesin!==""){
        $id_mesin=explode('_',$id_mesin);
        $denom=$id_mesin[1];
        $id_mesin=$id_mesin[0];
      }

      $sql="SELECT a.id,a.id_atm,a.denom,b.lokasi,a.realisasi_tanggal,ifnull(a.isi_jumlah,0) isi_jumlah,ifnull(((a.return_riject1+a.return_kaset1+a.return_kaset2+a.return_kaset3+a.return_kaset4+a.return_kaset5)*a.denom),0) total_value,$cabang.get_vendor(a.id_atm) vendore FROM $cabang.data_schedule_daily a join $cabang.data_mesin b on trim(a.id_atm) = trim(b.id_atm) where 1=1";
      if($id_mesin!==""){
        $sql.=" AND b.id_atm='$id_mesin'";
      }
      // if($denom!==""){
      //   $sql.=" AND b.denom='$denom'";
      // }
      if($p_jenis=='BULANAN'){
        if($p_bulan!==""){
          $sql.=" AND MONTH(a.realisasi_tanggal)='$p_bulan'";
        }
        if($p_tahun!==""){
          $sql.=" AND YEAR(a.realisasi_tanggal)='$p_tahun'";
        }
      }else{
          $sql.=" AND a.realisasi_tanggal between '$p_tgl_awal' and '$p_tgl_akhir'";
      }
      $sql.="ORDER BY $urut $urutan";    

      // echo $sql;

      $result=mysqli_query($koneksi,$sql);    

      $cnt = 1;    
    while ($row = mysqli_fetch_array($result)) { 

      ?>    
      <tr height="25">    
        <td width="20" align="center"><?php echo  $cnt ?></td>
        <td><?php echo $row['vendore']?></td>
        <td><?php echo date("d-m-Y",strtotime($row['realisasi_tanggal']))?></td>
        <td><?php echo $row['id_atm']?></td>
        <td><?php echo $row['lokasi']?></td>
        <td align="right"><?php echo $row['denom']?></td>
        <td align="right"><?php echo $row['isi_jumlah']?></td>
        <td align="right"><?php echo $row['total_value']?></td>
        <td align="right"><?php echo ($row['isi_jumlah']-$row['total_value'])?></td>
      </tr>
      <?php 
        $cnt++;
      }
      ?>
      </table>
</td>  
  </tr>  
  
  </table>  
</body>  
</html>  
