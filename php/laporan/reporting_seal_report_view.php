<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "reporting_seal";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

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

$remark ="";   
if (isset($_REQUEST["remark"]))   
  $remark=$_REQUEST["remark"];   

$created_by ="";   
if (isset($_REQUEST["created_by"]))   
  $created_by=$_REQUEST["created_by"];   

$created_date ="";   
if (isset($_REQUEST["created_date"]))   
  $created_date=$_REQUEST["created_date"];   

$updated_by ="";   
if (isset($_REQUEST["updated_by"]))   
  $updated_by=$_REQUEST["updated_by"];   

$updated_date ="";   
if (isset($_REQUEST["updated_date"]))   
  $updated_date=$_REQUEST["updated_date"];   

$varbaris=1000;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    
      
$hal=0;    
if (isset($_REQUEST["hal"]))    
  $hal = $_REQUEST["hal"];    
    
$op = "";    
if (isset($_REQUEST["op"]))    
$op = $_REQUEST["op"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM rpt_rekap_penggunaan_v WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> RPT REKAP PENGGUNAAN SEAL </title>    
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
	<script src="../select/jquery-ui.js"></script><script language="javascript">    
    
function panggil(elem)   
{   
  var lain = new Array('hr','bln', 'thn');   
  for (i=0;i<lain.length;i++) {   
    if (lain[i] == elem) {   
      document.getElementById(elem).style.background='#4cff15';   
    } else {   
      document.getElementById(lain[i]).style.background='#FFFFFF';   
    }   
  }   
}   
    
function refresh(){    
    document.location.href = "reporting_seal_report_view.php?tanggal=<?php echo $realisasi_tanggal?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "reporting_seal_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="reporting_seal_report_view.php?tanggal=<?php echo $realisasi_tanggal?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("reporting_seal_add.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("reporting_seal_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("reporting_seal_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("reporting_seal_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak_xls.php?tanggal=<?php echo $realisasi_tanggal?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_seal_report_view.php?tanggal=<?php echo $realisasi_tanggal?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_seal_report_view.php?tanggal=<?php echo $realisasi_tanggal?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>RPT REKAP PENGGUNAAN SEAL</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_seal_report_view.php">   
          <table width="100%">	 
            <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <?php if($opsi!=='pid'){?>
                <option value="">--ALL Cabang--</option>
                <?php }
                // $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
                $q="SELECT * from cmb_admin2.list_db_cabang_2022 where s_n <> 'PUSAT' order by schema_name asc";
                $sql=mysqli_query($koneksi,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data[schema_name]?>" <?php if($data[schema_name]==$cabang) echo 'selected'?>><?php echo $data[s_n]?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <tr>
            <td width="30%" ><strong>Opsi</strong></td>
            <td  width="70%" colspan="2">
              <select name="opsi" id="opsi" onChange="this.form.submit()">
                <option>--Pilih Opsi--</option>
                <option value="tgl" <?php if('tgl'==$opsi) echo 'selected'?>>Per Tanggal</option>
                <option value="bln" <?php if('bln'==$opsi) echo 'selected'?>>Per Bulan</option>
                <?php
                if($cabang!==""){
                ?>
                <option value="pid" <?php if('pid'==$opsi) echo 'selected'?>>Per Id Mesin</option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <?php
            if($opsi=='tgl'){
            ?>
            <tr>
            <td width="30%" ><strong>Tanggal ( Awal s/d Akhir )</strong></td>
            <td  width="70%" colspan="2">
                <input type="date" name="tanggal" id="tanggal" value="<?php echo $realisasi_tanggal?>" onChange="this.form.submit()" /> s/d <input type="date" name="tanggal2" id="tanggal2" value="<?php echo $realisasi_tanggal2?>" onChange="this.form.submit()" />
            </td>
            </tr>
            <?php
            }elseif($opsi=='bln'){
            ?>
            <tr>
            <td width="30%" ><strong>Bulan & Tahun</strong></td>
            <td  width="70%" colspan="2">
              <select name="bulan" id="bulan" onChange="this.form.submit()">
                <option>--Pilih Bulan--</option>
                <?php
                $q="select kode,nama from adm_system where kategori='BULAN' order by id ASC";
                $sql=mysqli_query($koneksi,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data[kode]?>" <?php if($data[kode]==$bulan) echo 'selected'?>><?php echo $data[nama]?></option>
                <?php
                }
                ?>
              </select>
              <select name="tahun" id="tahun" onChange="this.form.submit()">
                <option>--Pilih Tahun--</option>
                <?php
                $now_t=date('Y');
                $now_t2=$now_t-5;
                for($i=$now_t2;$i<=$now_t;$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <?php
            }else{
            ?>
            <tr>
            <td width="30%" ><strong>Id Mesin</strong></td>
            <td  width="70%" colspan="2">
              <select name="id_mesin" id="id_mesin" onChange="this.form.submit()">
                <option>--Pilih Id Mesin--</option>
                <?php
                if($cabang!==""){
                  $q="select id_atm from $cabang.data_mesin group by id_atm order by id_atm desc";
                }else{
                  $q="(select id_atm from cmb_bandung.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_banyuwangi.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_bojonegoro.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_jaksel.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_jatinegara.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_karawang.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_kediri.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_sleman.data_mesin group by id_atm order by id_atm desc) union (select id_atm from cmb_surabaya.data_mesin group by id_atm order by id_atm desc)";
                }
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['id_atm']?>" <?php if($data['id_atm']==$id_mesin) echo 'selected'?>><?php echo $data['id_atm']?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <?php
            }
            ?>
		  </table>           
		  </form>            
		  </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="reporting_seal_report_cetak_xls.php?tanggal=<?php echo $realisasi_tanggal?>&tanggal2=<?php echo $realisasi_tanggal2?>&opsi=<?php echo $opsi?>&tahun=<?php echo $tahun?>&bulan=<?php echo $bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>" target="_blank"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')"/>Cetak XLS</a>  
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    		
    <?php if($cabang!==""){ ?>
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_atm','<?php echo $urutan?>')">
		  ID ATM<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('tanggal',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('no_seal_kaset','<?php echo $urutan?>')">
		  SEAL KASET<?php echo change_urut_new('no_seal_kaset',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('no_seal_bag','<?php echo $urutan?>')">
		  SEAL BAG<?php echo change_urut_new('no_seal_bag',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('keterangan','<?php echo $urutan?>')">
		  KETERANGAN<?php echo change_urut_new('keterangan',$urut,$urutan); ?></td>		
    <?php }else{?>
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('no_seal_kaset','<?php echo $urutan?>')">
		  SEAL KASET<?php echo change_urut_new('no_seal_kaset',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('no_seal_bag','<?php echo $urutan?>')">
		  SEAL BAG<?php echo change_urut_new('no_seal_bag',$urut,$urutan); ?></td>		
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
      $sql="SELECT *,$cabang.get_vendor(id_atm) vendor FROM $cabang.catatan_pem_seal  where $where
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
      <td><?php echo $row[id_atm]?> [ <?=$row['vendor']?> ]</td>
      <td><?php echo $row[tanggal]?></td>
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
      <td><?php echo $row[keterangan]?></td>
    </tr>    
  <?php    $cnt++; }

    }else{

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

      // echo $sql;
      
          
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
    $cols=3;

?>      
<tr>
<td colspan=<?=$cols?> align=center>Total Pemakaian :</td>
<td align=center><?php echo $tsk;?> pcs</td>
<td align=center><?php echo $tsb;?> pcs</td>
</tr>
<?php if($cabang!==""){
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
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      Tables('table', 1, 0);         
</script>      
    <?php    if ($page==0){          
    $disback="style='visibility:hidden;'";          
    $disnext="style='visibility:visible;'";              
    }                             
    if ($page<$total & $page>0){  
    $disback="style='visibility:visible;'";                             
    $disnext="style='visibility:visible;'";                                  
    }  
    if ($page==$total-1 & $page>0){ 
    $disback="style='visibility:visible;'";   
    $disnext="style='visibility:hidden;'";         
    }                                                   
    if ($page==$total-1 & $page==0){                         
    $disback="style='visibility:hidden;'";   
    $disnext="style='visibility:hidden;'";   
    }         
  ?>        
<tr height=30 > 
    <td colspan=2> 
    <table border="0"width="100%" align="center"cellpadding="0" cellspacing="0">
    <tr>                                                                           
         <td width="30%" align="left">Halaman                                         
        <select name="hal" id="hal" onChange="change_hal()">                             
        <?php    for ($m=0; $m<$total; $m++) {?>                                               
             <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($hal,$m); ?>><?php echo  $m+1 ?></option>  
        <?php   } ?>    
       </select>    
      dari <?php echo $total?> halaman    
        </td>                        
        <td width="30%" align="right">Jumlah baris per halaman    
        <select name="varbaris" id="varbaris" onChange="change_baris()">    
        <?php     for ($m=10; $m <= 10000; $m=$m+5) { ?>                            
          <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($varbaris,$m); ?>><?php echo  $m ?></option>
        <?php     } ?>                                                                           
                                                                                               
        </select></td>    
    </tr>                    
    </table>                    
</td></tr>                         
<?php  include("../inc_all_footer.php"); ?>     
</TABLE>       
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                            
</BODY>                                     
</HTML>                                        
