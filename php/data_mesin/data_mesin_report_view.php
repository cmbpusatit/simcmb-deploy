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
$g_title  			= "data_mesin";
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

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];      

$cabang ="cmb_jatinegara";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"]; 

$from ="";   
if (isset($_REQUEST["from"]))   
  $from=$_REQUEST["from"];   

$region ="";   
if (isset($_REQUEST["region"]))   
  $region=$_REQUEST["region"];   

$area ="";   
if (isset($_REQUEST["area"]))   
  $area=$_REQUEST["area"];   

$db="";
$vendor ="";   
if($cabang!=''){
  $db=GetValue("database_cabang_2021_v","min(db_cabang)","UPPER(nama_cabang)='$cabang'");
  $vendor=GetValue("database_cabang_2021_v","min(vendor)","UPPER(nama_cabang)='$cabang'");
}

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$kategori ="";   
if (isset($_REQUEST["kategori"]))   
  $kategori=$_REQUEST["kategori"];   

$limit_amount ="";   
if (isset($_REQUEST["limit_amount"]))   
  $limit_amount=$_REQUEST["limit_amount"];   

$rv_cassette_1 ="";   
if (isset($_REQUEST["rv_cassette_1"]))   
  $rv_cassette_1=$_REQUEST["rv_cassette_1"];   

$rv_cassette_2 ="";   
if (isset($_REQUEST["rv_cassette_2"]))   
  $rv_cassette_2=$_REQUEST["rv_cassette_2"];   

$rv_cassette_3 ="";   
if (isset($_REQUEST["rv_cassette_3"]))   
  $rv_cassette_3=$_REQUEST["rv_cassette_3"];   

$rv_cassette_4 ="";   
if (isset($_REQUEST["rv_cassette_4"]))   
  $rv_cassette_4=$_REQUEST["rv_cassette_4"];   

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

$varbaris=1500;    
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

$zona = "";    
if (isset($_REQUEST["zona"]))    
$zona = $_REQUEST["zona"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM data_mesin WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

$merek = "";      
if (isset($_REQUEST["merek"]))    
  $merek = $_REQUEST["merek"];    


?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> DATA MESIN </title>    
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
    document.location.href = "data_mesin_report_view.php?cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_mesin_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_mesin_report_view.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_mesin_add.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&ok=ok", "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_mesin_import.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_mesin_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_mesin_edit.php?id="+id+"&ok=ok", "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_mesin_report_cetak.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_mesin_report_cetak_xls.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_mesin_report_view.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_mesin_report_view.php?id=<?php echo $id?>&cabang=<?php echo $cabang?>&merek=<?=$merek?>&zona=<?=$zona?>&from=<?=$from?>&region=<?=$region?>&area=<?=$area?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>
  <?php
      if($from=='zona'){
      ?>
      <a href="../data_zona/data_zona_report_view.php"><font color=red><< Back Ke Data Zona</font>
      </a>
      <br>
      <?php
      }
      ?>    
  DATA MESIN</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_mesin_report_view.php">   
<table width="100%">
  <input type="hidden" name="dbnya" value="<?=$db?>"/>
  <tr>  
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
            <!-- <option value="" <?php echo StringIsSelected("", $cabang); ?>>All Cabang</option>   -->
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
  <!-- <tr>  
      <td width="30%" ><strong>VENDOR</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="vendor" id="vendor" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $vendor); ?>>All Vendor</option>  
			<?php  
			$sql ="select * from $db.adm_system where kategori='VENDOR'";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[kode]?>" <?php echo StringIsSelected($row[kode], $vendor); ?>><?php echo $row[nama]?> </option>  
			<?php  
			}
			?>    
		</select>
		
     </tr> 	  -->
	<tr>  
      <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="zona" id="zona" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $zona); ?>>All zona</option>  
			<?php  
			$sql ="select id_zona id,nama_zona nama from db_wilayah_2021 where 1=1";
      if($region!=''){
        $sql.=" and id_region='$region'";
      }    
      if($area!=''){
        $sql.=" and id_area='$area'";
      }
      if($cabang!=''){
        $sql.=" and db_cabang='$db' and nama_cabang='$cabang'";
      }      
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[id]?>" <?php echo StringIsSelected($row[id], $zona); ?>><?php echo $row[nama]?> </option>  
			<?php  
			}
			?>    
		</select>
		
     </tr> 	 
     <input type="hidden" name="from" value="<?=$from?>"/>
	<!-- <tr>  
      <td width="30%" ><strong>MEREK MESIN</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="merek" id="merek" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $merek); ?>>All Merek</option>  
			<?php  
			$sql ="select * from $db.data_merk_mesin";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[kode_mesin]?>" <?php echo StringIsSelected($row[kode_mesin], $merek); ?>><?php echo $row[nama_mesin]?> </option>  
			<?php  
			}
			?>    
		</select>
		
     </tr> 	  -->
		  </table>

		  
				</form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!--<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    -->
        <!-- <a HREF="data_mesin_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A> -->
        <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>    
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>   -->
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
		  onClick="change_urut('id_atm','<?php echo $urutan?>')">
		  ID ATM<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom','<?php echo $urutan?>')">
		  DENOM<?php echo change_urut_new('denom',$urut,$urutan); ?></td>		
		<td width=250 onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('lokasi','<?php echo $urutan?>')">
		  LOKASI<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>		
		<!-- <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('limit_amount','<?php echo $urutan?>')">
		  LIMIT<?php echo change_urut_new('limit_amount',$urut,$urutan); ?></td>		 -->
		<!-- <td COLSPAN=4 width="*">Replenishment Value</td> -->
		<td  background="../style/style/formbg2.gif" width="*">JUMLAH</td>
		<td  background="../style/style/formbg2.gif" width="*">KUNCI MESIN</td>
		<!-- <td  background="../style/style/formbg2.gif" width="*">KARTU ADMIN</td> -->
		<td  background="../style/style/formbg2.gif" width="*">INFO</td>
		<td  background="../style/style/formbg2.gif" width="70px">ACT</td>
</tr>    
<!-- <tr height="30" align="center" class="header">
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('rv_cassette_1','<?php echo $urutan?>')">
		  CASSETTE 1<?php echo change_urut_new('rv_cassette_1',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('rv_cassette_2','<?php echo $urutan?>')">
		  CASSETTE 2<?php echo change_urut_new('rv_cassette_2',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('rv_cassette_3','<?php echo $urutan?>')">
		  CASSETTE 3<?php echo change_urut_new('rv_cassette_3',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('rv_cassette_4','<?php echo $urutan?>')">
		  CASSETTE 4<?php echo change_urut_new('rv_cassette_4',$urut,$urutan); ?></td>    
</tr> -->
    <?php      
      $sql_tot = "SELECT a.* FROM $db.data_mesin a where 1=1  " ;    
      if ($merek !="")
      {
        $sql_tot.=" and substr(a.id_atm,1,4) = '$merek' ";
      }
      if ($vendor !="")
      {
        $sql_tot.=" and $db.get_vendor(a.id_atm) = '$vendor' ";
      }
      if ($region !="")
      {
        $sql_tot.=" and (select c.id from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='$db' and b.id_atm=a.id_atm) in (select a.id_zona from data_area_dtl a,data_area b where a.id_area=b.id and b.id_region='$region') ";
      }
      if ($area !="")
      {
        $sql_tot.=" and (select c.id from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='$db' and b.id_atm=a.id_atm) in (select a.id_zona from data_area_dtl a,data_area b where a.id_area=b.id and a.id_area='$area') ";
      }
      if ($zona !="")
      {
        $sql_tot.=" and (select c.id from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='$db' and b.id_atm=a.id_atm) = '$zona' ";
      }

      // echo $sql_tot;
  
  
      $sql="SELECT a.*,(select min(kategori) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$db."' and id_atm=a.id_atm) kategori_mesin,(select min(service_hours) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$db."' and id_atm=a.id_atm) sh,(select min(c.nama) from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='".$db."' and b.id_atm=a.id_atm) zona FROM $db.data_mesin a  where 1=1  ";
      if ($merek !="")
      {
      $sql.=" and substr(a.id_atm,1,4) = '$merek' ";
      }
      if ($vendor !="")
      {
      $sql.=" and $db.get_vendor(a.id_atm) = '$vendor' ";
      }
      if ($region !="")
      {
        $sql.=" and (select c.id from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='$db' and b.id_atm=a.id_atm) in (select a.id_zona from data_area_dtl a,data_area b where a.id_area=b.id and b.id_region='$region') ";
      }
      if ($area !="")
      {
        $sql.=" and (select c.id from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='$db' and b.id_atm=a.id_atm) in (select a.id_zona from data_area_dtl a,data_area b where a.id_area=b.id and a.id_area='$area') ";
      }
      if ($zona !="")
      {
        $sql.=" and (select min(c.id) from cmb_admin2.new_kolom_data_mesin b , cmb_admin2.data_zona c where b.id_zona = c.id and b.db_cabang='".$db."' and b.id_atm=a.id_atm) = '$zona' ";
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
  $jumlah = $row[rv_cassette_1] + $row[rv_cassette_2] + $row[rv_cassette_3] + $row[rv_cassette_4];
  ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row[id_atm]?></td>
		<td align=right><?php echo number_format($row[denom]); ?>&nbsp;&nbsp;</td>
		<td><?php echo $row[lokasi]?></td>
		<!-- <td align=right><?php echo number_format($row[limit_amount]); ?>&nbsp;&nbsp;</td>
		<td align=right><?php echo number_format($row[rv_cassette_1]); ?>&nbsp;&nbsp;</td>
		<td align=right><?php echo number_format($row[rv_cassette_2]); ?>&nbsp;&nbsp;</td>
		<td align=right><?php echo number_format($row[rv_cassette_3]); ?>&nbsp;&nbsp;</td>
		<td align=right><?php echo number_format($row[rv_cassette_4]); ?>&nbsp;&nbsp;</td> -->
	    <td align=right><?php echo number_format($jumlah); ?>&nbsp;&nbsp;</td>
		<td><?php echo $row[kunci_atm]?></td>
		<!-- <td><?php echo $row[kartu_admin]?></td> -->
		<td>
      <?php 
        echo "Zona : ".$row['zona']."<hr>Kategori Mesin : ".$row[kategori_mesin]."<hr>Service Hours : ".$row['sh'];
      ?>
    </td>
	   <td align="center">    
	      <a href="JavaScript:view('<?php echo $row[id]?>')"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Lihat Data !', this, event, '80px')" /></a>    
		  <!-- <a href="JavaScript:edit('<?php echo $row[id]?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>    
		  <a href="JavaScript:hapus('<?php echo $row[id]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>     -->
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
