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
$g_title  			= "data_zona";
$g_nama_applikasi 	= "cmb";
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

$nama ="";   
if (isset($_REQUEST["nama"]))   
  $nama=$_REQUEST["nama"];   

$from ="";   
if (isset($_REQUEST["from"]))   
  $from=$_REQUEST["from"];   

$region ="";   
if (isset($_REQUEST["region"]))   
  $region=$_REQUEST["region"];   

$area ="";   
if (isset($_REQUEST["area"]))   
  $area=$_REQUEST["area"];   

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

if($cabang!=''){
  $dbnya=GetValue("database_cabang_2021_v","min(db_cabang)","UPPER(nama_cabang)='$cabang'");
}

$petugas ="";   
if (isset($_REQUEST["petugas"]))   
  $petugas=$_REQUEST["petugas"];   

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

$varbaris=15;    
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
  $sql = "DELETE FROM cmb_admin2.data_zona WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
  $sql = "DELETE FROM cmb_admin2.data_zona_dtl WHERE id_zona = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "db_cabang";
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
<title> DATA ZONA </title>    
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
    document.location.href = "data_zona_report_view.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    

function detilnya(region,area,cabang,zona){    
    document.location.href = "../data_mesin/data_mesin_report_view.php?cabang="+cabang+"&zona="+zona+"&region="+region+"&area="+area+"&from=zona";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_zona_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_zona_report_view.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_zona_add.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_zona_import.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_zona_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_zona_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_zona_report_cetak.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_zona_report_cetak_xls.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_zona_report_view.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_zona_report_view.php?cabang=<?=$cabang?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>
  <?php
      if($from=='area'){
      ?>
      <a href="../data_area/data_area_report_view.php"><font color=red><< Back Ke Data Area</font>
      </a>
      <br>
      <?php
      }
      ?>  
  DATA ZONA</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_zona_report_view.php">   
          <table width="100%">	 
          <tr>  
          <input type="hidden" name="from" value="<?=$from?>"/>
            <td width="30%" ><strong>REGION</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="region" id="region" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $region); ?>>All Region</option>  
            <?php  
            $sql ="select id_region,nama_region from db_wilayah_2021 where 1=1";
            $sql.=" group by nama_region order by nama_region asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_region]?>" <?php echo StringIsSelected($row[id_region], $region); ?>><?php echo $row[nama_region]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 	 
          <tr>  
            <td width="30%" ><strong>AREA</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="area" id="area" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $area); ?>>All Area</option>  
            <?php  
            $sql ="select id_area,nama_area from db_wilayah_2021 where 1=1";
            if($region!=''){
              $sql.=" and id_region='$region'";
            }
            $sql.=" group by nama_area order by nama_area asc";   
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_area]?>" <?php echo StringIsSelected($row[id_area], $area); ?>><?php echo $row[nama_area]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 	 
          <tr>  
            <td width="30%" ><strong>CABANG</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $cabang); ?>>All Cabang</option>  
            <?php  
            $sql ="select nama_cabang from db_wilayah_2021 where 1=1";
            if($region!=''){
              $sql.=" and id_region='$region'";
            }  
            if($area!=''){
              $sql.=" and id_area='$area'";
            }  
            $sql.=" group by nama_cabang order by nama_cabang asc";
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[nama_cabang]?>" <?php echo StringIsSelected($row[nama_cabang], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 	 
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>  
        <!-- <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_zona_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    			
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nama_region','<?php echo $urutan?>')">
		  REGION<?php echo change_urut_new('nama_region',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nama_area','<?php echo $urutan?>')">
		  AREA<?php echo change_urut_new('nama_area',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nama_cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('nama_cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nama','<?php echo $urutan?>')">
		  NAMA<?php echo change_urut_new('nama',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('petugas','<?php echo $urutan?>')">
		  PETUGAS & MASA KERJA<?php echo change_urut_new('petugas',$urut,$urutan); ?></td>    
		<td>PENANGGUNG JAWAB</td>
		<td>KETERANGAN</td>
		<td width="70px">ACT</td>
</tr>    
    <?php      
    $sql_tot = "SELECT * FROM db_wilayah_2021 where 1=1 " ;
    if($region!=''){
      $sql_tot.=" and id_region='$region'";
    }    
    if($area!=''){
      $sql_tot.=" and id_area='$area'";
    }    
    if($cabang!=''){
      $sql_tot.=" and db_cabang='$dbnya' and nama_cabang='$cabang'";
    }    
    $sql_tot.=" GROUP BY nama_zona";
    $sql="SELECT * FROM db_wilayah_2021  where 1=1 ";
    if($region!=''){
      $sql.=" and id_region='$region'";
    }    
    if($area!=''){
      $sql.=" and id_area='$area'";
    }
    if($cabang!=''){
      $sql.=" and db_cabang='$dbnya' and nama_cabang='$cabang'";
    }    
    $sql.=" ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";   
    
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
      
  while ($row = mysqli_fetch_array($result)) { 
    $db_cb=$row['db_cabang'];
    $nama_cb=$row['nama_cabang'];
    $vendor=GetValue("database_cabang_2021_v","vendor","nama_cabang='$nama_cb' and db_cabang='$db_cb'");
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><a href="javascript:detilnya('<?=$row['id_region']?>','','<?=$row['nama_cabang']?>','')"><?php echo $row[nama_region]?></a></td>
		<td><a href="javascript:detilnya('<?=$row['id_region']?>','<?=$row['id_area']?>','<?=$row['nama_cabang']?>','')"><?php echo $row[nama_area]?></a></td>
		<td><a href="javascript:detilnya('<?=$row['id_region']?>','<?=$row['id_area']?>','<?=$row['nama_cabang']?>','')"><?php echo $row[nama_cabang]?></a></td>
		<td><a href="javascript:detilnya('<?=$row['id_region']?>','<?=$row['id_area']?>','<?=$row['nama_cabang']?>','<?=$row['id_zona']?>')"><?php echo $row[nama_zona]?></a></td>
		<td>
      <?php 
      $q="select (select nama_pegawai from $db_cb.data_pegawai_v where id_pegawai=a.petugas) petugas,(select tanggal_masuk from $db_cb.data_pegawai_v where id_pegawai=a.petugas) tanggal_masuk from cmb_admin2.data_zona_dtl a where id_zona='".$row['id_zona']."'";
      $sql=$koneksi->query($q);
      $v="<ul>";
      while($data=mysqli_fetch_array($sql)){
        $v.="<li>".$data['petugas']." & <b>".MasaKerja($data['tanggal_masuk'])."</b></li>";
      }
      $v.="</ul>";
      echo $v;
      ?>
    </td>
	   <td align="left"><?php echo GetValue("$db_cb.data_pegawai_v","nama_pegawai","id_pegawai=(select petugas_1 from data_zona where id='".$row['id_zona']."')")?></td>    
	   <td align="left"><?php echo $row[remark]?></td>    
	   <td align="center">    
	      <a href="JavaScript:view('<?php echo $row[id_zona]?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:edit('<?php echo $row[id_zona]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:hapus('<?php echo $row[id_zona]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
	   </td>    
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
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
</BODY>                                     
</HTML>                                        
