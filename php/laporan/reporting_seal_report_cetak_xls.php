<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");      
$s_user = $_SESSION[login];  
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
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];   

header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=laporan_seal_".$cabang."_".$tahun."-".$bulan.".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  


?>  
<html>  
<head>  
<title>  
Laporan Seal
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
    <td colspan="6"></td>  
    </tr>  
<tr>  
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR=""><?="laporan_seal_".$tahun."-".$bulan.""?> </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="6"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td><table border="1" id="table" class="tab" bordercolor="#000000">  
    <tr HEIGHT="30" BGCOLOR="#808080">   
	          <th>NO</th>
            <?php if($cabang!==""){ ?>
            <th>TANGGAL</th>
	          <th>ID ATM</th>
	          <th>LOKASI</th>
	          <th>DENOM</th>
            <th>SEAL KASET</th>
            <th>SEAL BAG</th>
            <?php }else{?>
            <th>CABANG</th>
            <th>SEAL KASET</th>
            <th>SEAL BAG</th>
            <?php }?>
                      </tr>
                      <?php      

if($cabang!==""){

  if($opsi=='tgl'){
    $where="tanggal between '$realisasi_tanggal' and '$realisasi_tanggal2'";
  }elseif($opsi=='bln'){
    $where="month(tanggal)='$bulan' and year(tanggal)='$tahun'";
  }else{
    $where="id_atm='$id_mesin' and id_atm is not null";
  }

  $sql_tot = "SELECT * FROM $cabang.catatan_pem_seal where $where" ;    
  $sql="SELECT *,$cabang.get_vendor(id_atm) vendor  FROM $cabang.catatan_pem_seal  where $where
     ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";    
      
  $result_tot = mysqli_query($koneksi,$sql_tot);    
  $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
  $jumlah = mysqli_num_rows($result_tot);    
              
  $akhir = ceil($jumlah/5)*5;    
  $result=mysqli_query($koneksi,$sql);    
?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php 
if ($page==0)    
  $cnt = 1;    
else     
  $cnt = (int)$page*(int)$varbaris+1;    
    
  $tsb=0;
  $tsk=0;
while ($row = mysqli_fetch_array($result)) { ?>    
  <tr height="25">    
  <td width="20" align="center"><?php echo  $cnt ?></td>
  <td><?php echo $row[tanggal]?></td>
  <td><?php echo $row[id_atm]?> [ <?=$row['vendor']?> ]</td>
  <td><?php echo GetValue_New($koneksi,"$cabang.data_mesin","lokasi","id_atm='".$row['id_atm']."'")?></td>
  <td><?php echo GetValue_New($koneksi,"$cabang.data_mesin","denom","id_atm='".$row['id_atm']."'")?></td>
  <td>
  <?php 
  
  echo "No. Seri : ".$sk=$row[no_seal_kaset]."<hr>";
  $sk=str_replace(' ','',$sk);
  $qty=explode(',',$sk);
  $hqty=0;
  for($i=0;$i<5;$i++){
    $qtyy=intval($qty[$i]);
    if($qtyy!=='0' && $qtyy!==0 && $qtyy!==null){
      $hqty+=1;
    }
  }
  $qty=$hqty;
  $sk2=explode('-',$sk);
  if(is_numeric($sk2[0])){
    $qty=$sk2;
    $qty1=intval($qty[0]);
    $qty2=intval($qty[1]);
    $o=0;
    for($i=$qty1;$i<=$qty2;$i++){
      $o+=1;
    }
    $qty=$o;
  }
  echo "Qauntity : ".$qty." pcs";
  $tsk+=$qty;
  
  ?>
  </td>
  <td>
  <?php 
  echo "No. Seri : ".$sk=$row[no_seal_bag]."<hr>";
  $sk=str_replace(' ','',$sk);
  $qty=explode(',',$sk);
  $hqty=0;
  for($i=0;$i<2;$i++){
    $qtyy=intval($qty[$i]);
    if(intval($qty[0])!==intval($qty[1])){
      if($qtyy!=='0' && $qtyy!==0 && $qtyy!==null){
        $hqty+=1;
      }
    }else{
      if($qtyy!=='0' && $qtyy!==0 && $qtyy!==null){
      $hqty=1;
      }
    }
  }
  $qty=$hqty;
  $sk2=explode('-',$sk);
  if(is_numeric($sk2[0])){
    $qty=$sk2;
    $qty1=intval($qty[0]);
    $qty2=intval($qty[1]);
    $o=0;
    for($i=$qty1;$i<=$qty2;$i++){
      if($qty1!==$qty2){
        if($qty1!==0 || $qty2!==0){
          $o+=1;
        }
      }else{
        if($qty1!==0 || $qty2!==0){
          $o=1;
        }
      }
    }
    $qty=$o;
  }
  echo "Qauntity : ".$qty." pcs";
  $tsb+=$qty;
  ?>
  </td>
</tr>    
<?php    $cnt++; }

}else{

  $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');

  if($opsi=='tgl'){
    $where="tanggal between '$realisasi_tanggal' and '$realisasi_tanggal2'";
  }elseif($opsi=='bln'){
    $where="month(tanggal)='$bulan' and year(tanggal)='$tahun'";
  }else{
    $where="id_atm='$id_mesin' and id_atm is not null";
  }

  $sql_tot="";
  $sql="";

  $q2="SELECT * from cmb_admin2.list_db_cabang_2022 where s_n <> 'PUSAT' order by schema_name asc";
  $sql2=mysqli_query($koneksi,$q2);
  $i=1;
  while($data2=mysqli_fetch_array($sql2)){

    $s_n=$data2[s_n];
    $cb=$data2[schema_name];

    $sql_tot .= "(SELECT ifnull(SUM(case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',1) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',2) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',3) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',4) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',5) = 0 then 0 ELSE 1 END ),0) no_seal_kaset,ifnull(SUM(case when cmb_admin2.SPLIT_STRING(no_seal_bag,',',1) = 0 then 0 when cmb_admin2.SPLIT_STRING(no_seal_bag,',',1) = cmb_admin2.SPLIT_STRING(no_seal_bag,',',2) then 1 ELSE 2 END),0) no_seal_bag,'$s_n' nama_cabang,'$cb' cabang FROM $cb.catatan_pem_seal where $where)";
    if($i!==4){
      $sql_tot .= " UNION ";
    }
    $sql.="(SELECT ifnull(SUM(case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',1) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',2) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',3) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',4) = 0 then 0 ELSE 1 END +case when cmb_admin2.SPLIT_STRING(no_seal_kaset,',',5) = 0 then 0 ELSE 1 END ),0) no_seal_kaset,ifnull(SUM(case when cmb_admin2.SPLIT_STRING(no_seal_bag,',',1) = 0 then 0 when cmb_admin2.SPLIT_STRING(no_seal_bag,',',1) = cmb_admin2.SPLIT_STRING(no_seal_bag,',',2) then 1 ELSE 2 END),0) no_seal_bag,'$s_n' nama_cabang,'$cb' cabang FROM $cb.catatan_pem_seal where $where ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris)";
    if($i!==4){
      $sql .= " UNION ";
    }

    $i++;
  }
  
      
  $result_tot = mysqli_query($koneksi,$sql_tot);    
  $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
  $jumlah = mysqli_num_rows($result_tot);    
              
  $akhir = ceil($jumlah/5)*5;    
  $result=mysqli_query($koneksi,$sql); 
  
  
if ($page==0)    
  $cnt = 1;    
else     
  $cnt = (int)$page*(int)$varbaris+1;    
    
  $tsb=0;
    $tsk=0;
    $tsb_2=0;
    $tsk_2=0;
    $tsak=0;
    $tsab=0;
  while ($row = mysqli_fetch_array($result)) { 
    $cbng=$row['cabang'];
    $stok_kaset_aktif=GetValue_New($koneksi,"cmb_admin2.data_seal","ifnull(SUM(qty),0)","cabang='$cbng' and jenis='Kaset' and status_aktif='Y'");
    $stok_bag_aktif=GetValue_New($koneksi,"cmb_admin2.data_seal","ifnull(SUM(qty),0)","cabang='$cbng' and jenis='Bag' and status_aktif='Y'");
    $tsk=$tsk+($row[no_seal_kaset]);
    $tsb=$tsb+($row[no_seal_bag]);
    $tsk_2=$tsk_2+($stok_kaset_aktif-$row[no_seal_kaset]);
    $tsb_2=$tsb_2+($stok_bag_aktif-$row[no_seal_bag]);
    $tsak=$tsak+$stok_kaset_aktif;
    $tsab=$tsab+$stok_bag_aktif;
  ?>    
  <tr height="25">    
  <td width="20" align="center"><?php echo  $cnt ?></td>
  <td><?php echo $row[nama_cabang]?></td>
  <td><?php echo "Stok Aktif : <b>".$stok_kaset_aktif."</b><hr>Pemakaian : <b>".$row[no_seal_kaset]."</b>"?></td>
  <td><?php echo "Stok Aktif : <b>".$stok_bag_aktif."</b><hr>Pemakaian : <b>".$row[no_seal_bag]."</b>"?></td>
</tr>    
<?php    $cnt++; }

}

CloseDb(); 

$cols=2;
if($cabang!=="")
    $cols=5;

?>      
<tr>
<td colspan=<?=$cols?> align=center>Total Pemakaian :</td>
<td align=center><?php echo $tsk;?> pcs</td>
<td align=center><?php echo $tsb;?> pcs</td>
</tr>
<?php 
if($cabang!==""){
// if($opsi=='tgl'){
// $wh="and aktif_tanggal <= '$realisasi_tanggal'";
// }elseif($opsi=='bln'){
// $wh="and month(aktif_tanggal) <= '$bulan' and year(aktif_tanggal) <= '$tahun'";
// }else{
// $wh="";
// }

$wh="";

$tk=GetValue_New($koneksi,"cmb_admin2.data_seal","ifnull(SUM(qty),0)","cabang='$cabang' and jenis='Kaset' and status_aktif='Y' ".$wh."");
$tb=GetValue_New($koneksi,"cmb_admin2.data_seal","ifnull(SUM(qty),0)","cabang='$cabang' and jenis='Bag' and status_aktif='Y' ".$wh."");

?>
<tr>
<td colspan=<?=$cols?> align=center>Total All (Stok Aktif - Total Pemakaian) :</td>
<td align=center><?php echo "($tk - $tsk) = "; echo " ".$tk-$tsk;?> pcs</td>
<td align=center><?php echo "($tb - $tsb) = "; echo " ".$tb-$tsb;?> pcs</td>
</tr>
<?php }else{?>
<tr>
  <td colspan=<?=$cols?> align=center>Total All (Stok Aktif - Total Pemakaian) :</td>
  <td align=center><?php echo "( $tsak - $tsk ) = ".$tsk_2;?> pcs</td>
  <td align=center><?php echo "( $tsab - $tsb ) = ".$tsb_2;?> pcs</td>
</tr>
<?php
}
?>
</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
