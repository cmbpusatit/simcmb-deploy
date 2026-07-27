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
$g_title  			= "rekap_sla";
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

$p_type ="BULANAN";   
if (isset($_REQUEST["p_type"]))   
  $p_type=$_REQUEST["p_type"];       

$p_tab ="tab_1";   
if (isset($_REQUEST["p_tab"]))   
  $p_tab=$_REQUEST["p_tab"];       

$p_tanggal_awal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_awal"]))   
  $p_tanggal_awal=$_REQUEST["p_tanggal_awal"];     

$p_tanggal_akhir =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $p_tanggal_akhir=$_REQUEST["p_tanggal_akhir"];     

$p_tahun =date('Y');   
if (isset($_REQUEST["p_tahun"]))   
  $p_tahun=$_REQUEST["p_tahun"];     
  
$p_bulan =date('m');   
if (isset($_REQUEST["p_bulan"]))   
  $p_bulan=$_REQUEST["p_bulan"]; 
  
$p_region ="";   
if (isset($_REQUEST["p_region"]))   
  $p_region=$_REQUEST["p_region"];   

$p_area ="";   
if (isset($_REQUEST["p_area"]))   
  $p_area=$_REQUEST["p_area"];   

$p_cabang ="";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"];

$p_db="";
if($p_cabang!=''){
  $p_db=GetValue("database_cabang_2021_v","min(db_cabang)","UPPER(nama_cabang)='$p_cabang'");
}

$p_zona ="";   
if (isset($_REQUEST["p_zona"]))   
  $p_zona=$_REQUEST["p_zona"];   

$varbaris=500;    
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
  $sql = "DELETE FROM data_sla WHERE id_proses = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    

$urut = "cabang";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];   
  

if($p_type=='TAHUNAN'){
  $g_wh="YEAR(tanggal_data)='$p_tahun'";
  $g_wh2="YEAR(realisasi_tanggal)='$p_tahun'";
  $g_wh3="YEAR(tanggal)='$p_tahun'";
  $g_wh4="YEAR(tanggal_isi)='$p_tahun'";
  $hd="TAHUN $p_tahun";
  $tanggal_awal="$p_tahun-01-01";
  $tanggal_akhir="$p_tahun-12-31";
}elseif($p_type=='BULANAN'){
  $g_wh="(tanggal_data like '$p_tahun-$p_bulan%')";
  $g_wh2="(realisasi_tanggal like '$p_tahun-$p_bulan%')";
  $g_wh3="(tanggal like '$p_tahun-$p_bulan%')";
  $g_wh4="(tanggal_isi like '$p_tahun-$p_bulan%')";
  $hd="BULAN ".getBulanSingkat($p_bulan)." $p_tahun";
  $kalender=CAL_GREGORIAN;
  $hari=cal_days_in_month($kalender,$p_bulan,$p_tahun);
  $min=1;
  $max=$hari;
  $tanggal_awal="$p_tahun-$p_bulan-01";
  $tanggal_akhir="$p_tahun-$p_bulan-$max";
}else{
  $g_wh="(tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir')";
  $g_wh2="(realisasi_tanggal between '$p_tanggal_awal' and '$p_tanggal_akhir')";
  $g_wh3="(tanggal between '$p_tanggal_awal' and '$p_tanggal_akhir')";
  $g_wh4="(tanggal_isi between '$p_tanggal_awal' and '$p_tanggal_akhir')";
  if($p_tanggal_awal==$p_tanggal_akhir){
    $hd="TANGGAL ".tgl_indo($p_tanggal_awal)."";
    $day=date('d',strtotime($p_tanggal_awal));
    $min=$day;
    $max=$day;
  }else{
    $hd="TANGGAL ".tgl_indo($p_tanggal_awal)." s/d ".tgl_indo($p_tanggal_akhir)."";
    $day_awal=date('d',strtotime($p_tanggal_awal));
    $day_akhir=date('d',strtotime($p_tanggal_akhir));
    $min=$day_awal;
    $max=$day_akhir;
  }
  $tanggal_awal="$p_tanggal_awal";
  $tanggal_akhir="$p_tanggal_akhir";
}

$tgl3=array();
$u=0;
for($i=$min;$i<=$max;$i++){
  $tgl3[$u]="tgl_".sprintf("%02s", $i);
  $u+=1;
}
$im_tgl=implode("+",$tgl3);
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> REKAP SLA </title>    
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
    document.location.href = "rekap_sla_report_view.php?p_region=<?=$p_region?>&p_area=<?=$p_area?>&p_cabang=<?=$p_cabang?>&p_zona=<?=$p_zona?>&p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    

function url_tab(tab){    
    document.location.href = "rekap_sla_report_view.php?p_region=<?=$p_region?>&p_area=<?=$p_area?>&p_cabang=<?=$p_cabang?>&p_zona=<?=$p_zona?>&p_type=<?=$p_type?>&p_tab="+tab+"&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "rekap_sla_report_view.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  // var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="rekap_sla_report_view.php?p_region=<?=$p_region?>&p_area=<?=$p_area?>&p_cabang=<?=$p_cabang?>&p_zona=<?=$p_zona?>&p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("rekap_sla_add.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("rekap_sla_import.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("rekap_sla_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("rekap_sla_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rekap_sla_report_cetak.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("rekap_sla_report_cetak_xls.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}

// function detil_rekap(cabang,zona,type,tgl_awal,tgl_akhir,tahun,bulan) {    
//   newWindow("rekap_sla_report_cetak_new.php?cabang="+cabang+"&zona="+zona+"&type="+type+"&tahun="+tahun+"&bulan="+bulan+"&tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
// }  

function detil_sla(tgl,tgl_akhir,db,cbg,zona) {    
  newWindow("../data_sla/data_sla_report_cetak.php?from=rekap&p_zona="+zona+"&p_tanggal="+tgl+"&p_tanggal_akhir="+tgl_akhir+"&p_db="+db+"&p_cabang="+cbg, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}

function detil_sla2(tgl,tgl_akhir,db,cbg,zona,id_atm) {    
  newWindow("../data_sla/data_sla_report_cetak.php?from=rekap&p_zona="+zona+"&p_id_atm="+id_atm+"&p_tanggal="+tgl+"&p_tanggal_akhir="+tgl_akhir+"&p_db="+db+"&p_cabang="+cbg, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_sla_report_view.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_sla_report_view.php?p_type=<?=$p_type?>&p_tab=<?=$p_tab?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
<style>
  .verticalTableHeader {
    text-align:center;
    white-space:nowrap;
    g-origin:50% 50%;
    -webkit-transform: rotate(90deg);
    -moz-transform: rotate(90deg);
    -ms-transform: rotate(90deg);
    -o-transform: rotate(90deg);
    transform: rotate(-60deg);
    
}
.verticalTableHeader p {
    margin:0 -100% ;
    display:inline-block;
}
.verticalTableHeader p:before{
    content:'';
    width:0;
    padding-top:110%;/* takes width as reference, + 10% for faking some extra padding */
    display:inline-block;
    vertical-align:middle;
}
.tabbed_area {
    border:1px solid #494e52;
    background-color:#636d76;
    padding:8px;    
}
ul.tabs {
    margin:0px; padding:0px;
}
ul.tabs li {
    list-style:none;
    display:inline;
}
ul.tabs li a {
    background-color:#464c54;
    color:#ffebb5;
    padding:8px 14px 8px 14px;
    text-decoration:none;
    font-size:9px;
    font-family:Verdana, Arial, Helvetica, sans-serif;
    font-weight:bold;
    text-transform:uppercase;
    border:1px solid #464c54; 
}
ul.tabs li a:hover {
    background-color:#2f343a;
    border-color:#2f343a;
}
ul.tabs li a.active {
    background-color:#ffffff;
    color:#282e32;
    border:1px solid #464c54; 
    border-bottom: 1px solid #ffffff;
}
.content {
    background-color:#ffffff;
    padding:10px;
    border:1px solid #464c54;   
}
#content_3 { display:none; }
ul.tabs {
    margin:0px; padding:0px;
    margin-top:5px;
    margin-bottom:6px;
}
</style>
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>REKAP SLA</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rekap_sla_report_view.php">
        <input type="hidden" name="p_tab" value="<?php echo $p_tab?>"/>        
          <table width="100%">	
          <?php
          $tab_array=array("tab_2");
          if(!in_array($p_tab,$tab_array)){
          ?>
          <tr>  
            <td width="30%" ><strong>REGION</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="p_region" id="p_region" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $region); ?>>All Region</option>  
            <?php  
            $sql ="select id_region,nama_region from db_wilayah_2021 where 1=1";
            $sql.=" group by nama_region order by nama_region asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_region]?>" <?php echo StringIsSelected($row[id_region], $p_region); ?>><?php echo $row[nama_region]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 	 
          <tr>  
            <td width="30%" ><strong>AREA</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="p_area" id="p_area" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $area); ?>>All Area</option>  
            <?php  
            $sql ="select id_area,nama_area from db_wilayah_2021 where 1=1";
            if($p_region!=''){
              $sql.=" and id_region='$p_region'";
            }
            $sql.=" group by nama_area order by nama_area asc";   
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_area]?>" <?php echo StringIsSelected($row[id_area], $p_area); ?>><?php echo $row[nama_area]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 
          <?php
          if(!in_array($p_tab,array('tab_1'))){
          ?>
          <tr>  
            <td width="30%" ><strong>CABANG</strong></td>  
              <td  width="70%" colspan="2"> 
            <select required="" name="p_cabang" id="p_cabang" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected("", $p_cabang); ?>>All Cabang</option>  
            <?php  
            $sql ="select nama_cabang from db_wilayah_2021 where 1=1";
            if($p_region!=''){
              $sql.=" and id_region='$p_region'";
            }  
            if($p_area!=''){
              $sql.=" and id_area='$p_area'";
            }  
            $sql.=" group by nama_cabang order by nama_cabang asc";
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[nama_cabang]?>" <?php echo StringIsSelected($row[nama_cabang], $p_cabang); ?>><?php echo $row[nama_cabang]?> </option>  
            <?php  
            }
            ?>    
          </select>
          
          </tr> 
	<tr>  
      <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="p_zona" id="p_zona" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $zona); ?>>All zona</option>  
			<?php  
			$sql ="select id_zona id,nama_zona nama from db_wilayah_2021 where 1=1";
      if($p_region!=''){
        $sql.=" and id_region='$p_region'";
      }    
      if($p_area!=''){
        $sql.=" and id_area='$p_area'";
      }
      if($p_cabang!=''){
        $sql.=" and db_cabang='$p_db' and nama_cabang='$p_cabang'";
      }     
      $sql.=" GROUP BY nama_zona"; 
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[id]?>" <?php echo StringIsSelected($row[id], $p_zona); ?>><?php echo $row[nama]?> </option>  
			<?php  
			}
			?>    
		</select>
		
     </tr> 
     <?php
      }
          }
     ?>
          <tr>
            <td width="30%" ><strong>Type</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_type" id="p_type" onChange="this.form.submit()">
                <!-- <option value="TAHUNAN" <?php if("TAHUNAN"==$p_type) echo 'selected'?>>Tahunan</option> -->
                <option value="BULANAN" <?php if("BULANAN"==$p_type) echo 'selected'?>>Bulanan</option>
                <option value="HARIAN" <?php if("HARIAN"==$p_type) echo 'selected'?>>Harian</option>
              </select>
            </td>
            </tr>
            <?php
            if($p_type=='TAHUNAN'){
            ?>
          <tr>
            <td width="30%" ><strong>Periode Tahun</strong></td>
            <td  width="70%" colspan="2">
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
              &nbsp;&nbsp;
            </td>
          </tr>
          <?php
          }elseif($p_type=='BULANAN'){
          ?>
          <tr>
            <td width="30%" ><strong>Periode Bulan</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                <?php
                $q="select kode,nama from cmb_jatinegara.adm_system where kategori='BULAN' order by kode asc";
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
              &nbsp;&nbsp;
            </td>
            </tr>
          <?php
          }else{
          ?>
          <tr>
            <td width="30%" ><strong>Periode Tanggal</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="p_tanggal_awal" onchange="this.form.submit()" value="<?=$p_tanggal_awal?>"/>
              &nbsp;&nbsp;
              <input type="date" name="p_tanggal_akhir" onchange="this.form.submit()" value="<?=$p_tanggal_akhir?>"/>
            </td>
            </tr>
          <?php
          }
          ?>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <!-- <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="rekap_sla_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>
    <div class="tabbed_area">
        
        <ul class="tabs">
            <li><a href="javascript:url_tab('tab_1')" id="tab_1" <?php if($p_tab=='tab_1'){?>class="active"<?php }?>>SLA Per Zona</a></li>
            <li><a href="javascript:url_tab('tab_2')" id="tab_2" <?php if($p_tab=='tab_2'){?>class="active"<?php }?>>Rekap SLA Harian </a></li>
            <li><a href="javascript:url_tab('tab_3')" id="tab_3" <?php if($p_tab=='tab_3'){?>class="active"<?php }?>>Detail SLA Harian</a></li>
        </ul>
         
        <?php
        if($p_tab=='tab_1'){

          if(substr($p_bulan,0,1)=='0'){
            $p_bulan=substr($p_bulan,1,1);
          }
        ?>
        <div id="content_1" class="content" style="overflow-x:auto;">
        <center><h1>SLA Per Zona <?=$hd?></h1></center>
     <br>
     <table class="tab" id="table" border="1" style="border-collapse:collapse;table-layout:fixed;" width="100%" align="center" bordercolor="#000000" >   
    <thead>
    <tr height="30" align="center" style="font-weight:bold;color:white;background:#133959">    
		<!-- <td align="center" >NO</td>    		 -->
		<td width="400" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  Cabang & Zona<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
    <td width="100" style="cursor:pointer;" >Jumlah ATM</td>	
    <td width="100" style="cursor:pointer;" 
    onClick="change_urut('in_service','<?php echo $urutan?>')">
    Average<?php echo change_urut_new('in_service',$urut,$urutan); ?></td>
    <?php
  for($i=$min;$i<=$max;$i++){
  ?>
  <td width="50" style="cursor:pointer;" align=center><?=$i?></td>		
  <?php
  }
  ?>		
</tr>    
    </thead> 
    <tbody>
    <?php

    $p_bulan=$p_bulan;
    if($p_bulan=='01')
      $p_bulan='1';
   
  $sql_tot = "SELECT 
  a.*,
  (
    select
    FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
    from
    rekap_sla_v aa
    WHERE
    aa.db_cabang=a.db_cabang and
    aa.cabang=a.nama_cabang and
    $g_wh
  ) avg_in_service
  from rpt_sla_zona_head a
  WHERE 1=1";

if($p_region!=''){
  $sql_tot.=" and a.nama_cabang in (select nama_cabang from db_wilayah_mesin_2021_v where id_region='$p_region')";
}

if($p_area!=''){
  $sql_tot.=" and a.nama_cabang in (select nama_cabang from db_wilayah_mesin_2021_v where id_area='$p_area')";
}

$sql_tot.=" and a.tahun='$p_tahun' AND a.bulan='$p_bulan' 
  ORDER BY avg_in_service DESC";    


  $sql="SELECT 
  a.*,
  (
    select
    FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
    from
    rekap_sla_v aa
    WHERE
    aa.db_cabang=a.db_cabang and
    aa.cabang=a.nama_cabang and
    $g_wh
  ) avg_in_service
  from rpt_sla_zona_head a
  WHERE 1=1";

  if($p_region!=''){
    $sql.=" and a.nama_cabang in (select nama_cabang from db_wilayah_mesin_2021_v where id_region='$p_region')";
  }

  if($p_area!=''){
    $sql.=" and a.nama_cabang in (select nama_cabang from db_wilayah_mesin_2021_v where id_area='$p_area')";
  }

  $sql.=" and a.tahun='$p_tahun' AND a.bulan='$p_bulan' 
  ORDER BY avg_in_service DESC";  

  // echo $sql;

  // echo $im_tgl;
        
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

  $sum_tot=0;
  while ($row = mysqli_fetch_array($result)) {  
    $db_cabang=$row[db_cabang];
    $cabang=$row[nama_cabang];
    $vendor=$row[vendor];
    $jumlah_atm=$row[jumlah_atm];
    ?>    
    <tr height="25">    
		<!-- <td width="20" align="center"><?php echo  $cnt ?></td> -->
		<td>
      <br>
      <table width=100% height=100% style="border-collapse:collapse">
      <tr>
        <td style="background:grey">
        <b><?php echo $cabang?> / <?php echo $vendor?></b>
        </td>
      </tr>
      <tr>
        <td>        <hr><br></td>
      </tr>
      <?php

      $sql="SELECT 
      a.zona,
      a.petugas
      from rpt_sla_zona_dtl a
      WHERE
      a.tahun='$p_tahun' AND 
      a.bulan='$p_bulan' AND
      a.vendor='$vendor'";

      if($p_region!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_region='$p_region')";
      }

      if($p_area!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_area='$p_area')";
      }

      $sql.=" GROUP BY a.zona 
      ORDER BY a.zona ASC";

      // echo $sql;
      $sql=$koneksi->query($sql);
      $hit=mysqli_num_rows($sql);
      $i=1;
      while($d=mysqli_fetch_array($sql)){
        $petugas=explode(' / ',$d['petugas']);
        $nama=$petugas[0];
        $tgl_masuk=$petugas[1];
        $da="<strong>".strtoupper($d['zona'])."</strong> ( ".strtoupper($nama)." / ".MasaKerja($tgl_masuk)." )";
        ?>
        <tr>
        <td>
          <i style="margin-left:10px"><?php echo $da?></i>
          <?php
          if($i<>$hit){
          ?>
                    <hr>
          <?php
          }
          ?>
        </td>
      </tr>
        <?php
        $i++;
      }
      ?>
  </table>
    </td>
		<td>
      <br>
      <table width=100% height=100% style="border-collapse:collapse">
      <tr>
        <td style="background:grey">
        <b><?php echo $jumlah_atm?></b>
        </td>
      </tr>
      <tr>
        <td>        <hr><br></td>
      </tr>
      <?php
      $sql="SELECT 
      a.jumlah_atm
      from rpt_sla_zona_dtl a
      WHERE
      a.tahun='$p_tahun' AND 
      a.bulan='$p_bulan' AND
      a.vendor='$vendor'";

      if($p_region!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_region='$p_region')";
      }

      if($p_area!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_area='$p_area')";
      }

      $sql.=" GROUP BY zona
      ORDER BY zona ASC";
      $sql=$koneksi->query($sql);
      $hit=mysqli_num_rows($sql);
      $i=1;
      while($d=mysqli_fetch_array($sql)){
        ?>
        <tr>
        <td>
          <i style="margin-left:10px"><?php echo $d['jumlah_atm']?></i>
          <?php
          if($i<>$hit){
          ?>
                    <hr>
          <?php
          }
          ?>
        </td>
      </tr>
        <?php
        $i++;
      }
      ?>
  </table>
    </td>
		<td>
      <br>
      <table width=100% height=100% style="border-collapse:collapse">
      <tr>
        <?php
            $sum_jml=$row['avg_in_service'];  
      ?>
      <td <?php if(number_format($sum_jml,2)<number_format('99.10',2) && number_format($sum_jml,2)<>00.00) echo 'style="background:#ff6666"';?>><a href="javascript:detil_sla('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$db_cabang?>','<?=$cabang?>','')"><?php echo number_format($sum_jml,2)?></a></td>
      </tr>
      <tr>
        <td>      <hr><br></td>
      </tr>
      <?php
      $sql="SELECT 
      a.db_cabang,
      a.nama_cabang,
      (select id from data_zona where upper(trim(nama))=upper(trim(a.zona)) and upper(trim(nama_cabang))=upper(trim(a.nama_cabang))) id_zona
      from rpt_sla_zona_dtl a
      WHERE
      a.tahun='$p_tahun' AND 
      a.bulan='$p_bulan' AND
      a.vendor='$vendor'";

      if($p_region!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_region='$p_region')";
      }

      if($p_area!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_area='$p_area')";
      }

      $sql.=" GROUP BY a.zona
      ORDER BY a.zona ASC";
      // echo $sql;
      $sql=$koneksi->query($sql);
      $hit=mysqli_num_rows($sql);
      $i=1;
      while($d=mysqli_fetch_array($sql)){
        $id_zona=$d['id_zona'];
        $db_cabang2=$d['db_cabang'];
        $nama_cabang2=$d['nama_cabang'];

        $sql_init="(select
        FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2) in_service
        from
        rekap_sla_v aa
        WHERE
        aa.db_cabang='$db_cabang' and
        aa.cabang='$cabang' and
        aa.id_atm in (select id_atm from db_wilayah_mesin_2021_v where id_zona='$id_zona') and
        $g_wh)";


        $avg_in_service=GetValue("$sql_init aa","aa.in_service","1=1");
        // $avg_in_service=$d['avg_in_service'];
        ?>
        <tr>
        <td <?php if(number_format($avg_in_service,2)<number_format('99.10',2) && number_format($avg_in_service,2)<>00.00) echo 'style="background:#ff6666"';?>>
          <i style="margin-left:10px" ><a href="javascript:detil_sla('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$db_cabang?>','<?=$cabang?>','<?=$id_zona?>')"><?php echo $avg_in_service?></a></i>
          <?php
          if($i<>$hit){
          ?>
                    <hr>
          <?php
          }
          ?>
        </td>
      </tr>
        <?php
        $i++;
      }
      ?>
  </table>
    </td>
      <?php
      for($i=$min;$i<=$max;$i++){
        $tgl="$p_tahun-$p_bulan-$i";
        $tgl2="tgl_".sprintf("%02s", $i);
        ?>
        		<td>
      <br>
      <table width=100% height=100% style="border-collapse:collapse">
      <tr>
        <?php
            $avg_in_service = $row[$tgl2];
            $sum_jml=$avg_in_service;  
        ?>
      <td <?php if(number_format($sum_jml,2)<number_format('99.10',2) && number_format($sum_jml,2)<>00.00) echo 'style="background:#ff6666"';?>><a href="javascript:detil_sla('<?=$tgl?>','','<?=$db_cabang?>','<?=$cabang?>','')"><?php echo number_format($sum_jml,2)?></a></td>
      </tr>
      <tr>
        <td>      <hr><br></td>
      </tr>
        <?php
      $sql="SELECT 
      (select id from data_zona where upper(trim(nama))=upper(trim(a.zona)) and upper(trim(nama_cabang))=upper(trim(a.nama_cabang))) id_zona,
      FORMAT($tgl2,2) avg_in_service
      from rpt_sla_zona_dtl a
      WHERE
      a.tahun='$p_tahun' AND 
      a.bulan='$p_bulan' AND
      a.vendor='$vendor'";

      if($p_region!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_region='$p_region')";
      }

      if($p_area!=''){
        $sql.=" and a.zona in (select nama_zona from db_wilayah_mesin_2021_v where id_area='$p_area')";
      }

      $sql.=" group by zona
      ORDER BY zona ASC";
      // echo $sql;
      $sql=$koneksi->query($sql);
      $hit=mysqli_num_rows($sql);
      $ii=1;
      while($d=mysqli_fetch_array($sql)){
        $id_zona=$d['id_zona'];
        $avg_in_service = $d['avg_in_service'];
        ?>
        <tr>
        <td <?php if(number_format($avg_in_service,2)<number_format('99.10',2) && number_format($avg_in_service,2)<>00.00) echo 'style="background:#ff6666"';?>>
          <i style="margin-left:10px" ><a href="javascript:detil_sla('<?=$tgl?>','','<?=$db_cabang?>','<?=$cabang?>','<?=$id_zona?>')"><?php echo $avg_in_service?></a></i>
          <?php
          if($ii<>$hit){
          ?>
                    <hr>
          <?php
          }
          ?>
        </td>
      </tr>
        <?php
        $ii++;
        }
        ?>
          </table>
    </td>
        <?php
      }
      ?>
	</tr>    
<?php

    $cnt++; }    
CloseDb(); ?>   
</tbody>   
</table>    
        </div>
        <?php
        }elseif($p_tab=='tab_2'){
          if($urut=='cabang' && $urutan=='ASC'){
            $urut='in_service';
            $urutan='DESC';
          }

          if(substr($p_bulan,0,1)=='0'){
            $p_bulan=substr($p_bulan,1,1);
          }
        ?>
        <div id="content_2" class="content">
        <center><h1>REKAP SLA HARIAN <?=$hd?></h1></center>
     <br>
        <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">   
      <td width="*" colspan=5>Tanggal</td>
      <?php
      for($i=$min;$i<=$max;$i++){
      ?>
      <td width="*"><?=$i?></td>		
      <?php
      }
      ?>
    </tr> 
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >Rank</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  Cabang &<br>Service Point<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td width="*">Kepala Cabang &<br>Kordinator</td>
		<td width="*">Jumlah<br>ATM</td>
    <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('in_service','<?php echo $urutan?>')">
		  Average<?php echo change_urut_new('in_service',$urut,$urutan); ?></td>
    <td width="*" colspan=<?=$max?>>SLA Harian</td>
</tr>    
    <?php      

    $sql_tot = "select 
    a.*,
    (
      select
      FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
      from
      rekap_sla_v aa
      WHERE
      aa.db_cabang=a.db_cabang and
      aa.cabang=a.nama_cabang and
      $g_wh
    ) in_service
    from rpt_sla_harian a where a.tahun='$p_tahun' AND a.bulan='$p_bulan'";
    if($p_cabang!=''){
      $sql_tot.=" and a.nama_cabang ='$p_cabang'";
    }
    $sql_tot.=" GROUP BY a.nama_cabang 
    ORDER BY $urut $urutan";   
    $sql="select 
      a.*,
      (
        select
        FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)
        from
        rekap_sla_v aa
        WHERE
        aa.db_cabang=a.db_cabang and
        aa.cabang=a.nama_cabang and
        $g_wh
      ) in_service
      from rpt_sla_harian a where a.tahun='$p_tahun' AND a.bulan='$p_bulan'";
      if($p_cabang!=''){
        $sql.=" and a.nama_cabang ='$p_cabang'";
      }
    $sql.=" GROUP BY a.nama_cabang 
    ORDER BY $urut $urutan";
  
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
      $sum_id_atm=0;
  while ($row = mysqli_fetch_array($result)) {  
    $db_cabang=$row['db_cabang'];
    $nama_cabang=$row['cabang'];
    $c_id_atm=$row['jumlah_atm'];
    $sum_id_atm=$sum_id_atm+$c_id_atm;

    $kacab=$row['kacab']
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row[vendor]?></td>
		<td><?php echo $kacab?></td>
		<td><?php echo $c_id_atm?></td>
    <?php
          $sum_jml=$row['in_service'];  
    ?>
    <td align=center <?php if(number_format($sum_jml,2)<number_format('99.10',2) && number_format($sum_jml,2)<>00.00) echo 'style="background:#ff6666"';?>><a href="javascript:detil_sla('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$db_cabang?>','<?=$row['nama_cabang']?>','')"><?php echo number_format($sum_jml,2)?></a></td>
    <?php
      $sum_jml=0;
      for($i=$min;$i<=$max;$i++){
        $tanggal="$p_tahun-$p_bulan-$i";
        $tgl2="tgl_".sprintf("%02s", $i);
        $jml = $row[$tgl2];  
        if($jml==0)
          $jml=null;
        $jml2 = GetValue("data_sla","ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0)","tanggal_data='$tanggal' and id_atm in (select id_atm from db_wilayah_mesin_2021_v group by id_atm)");  
        $sum_jml=$sum_jml+$jml;
      ?>
      <td align="center">
        <br>
        <div <?php if(number_format($jml,2)<number_format('99.10',2) && number_format($jml,2)<>00.00) echo 'style="background:#ff6666"';?>>
        <a href="javascript:detil_sla('<?=$tanggal?>','','<?=$db_cabang?>','<?=$row['nama_cabang']?>','')"><?php echo (number_format($jml,2)==00.00 ? null : number_format($jml,2));?></a>
        </div>
      </td>
      <?php
      }
      ?>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
<tr height="25">
      <td colspan=3 align=center>
        <strong>Grand Total</strong>
      </td>
      <td>
        <?=$sum_id_atm?>
      </td>
      <?php
      $add_sql="";
      if($p_cabang!=''){
        $add_sql.=" and nama_cabang ='$p_cabang'";
      }
      $sum_jml=GetValue("data_sla","ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0)","$g_wh $add_sql");
      ?>
      <td align="center" <?php if(number_format($sum_jml,2)<number_format('99.10',2) && number_format($sum_jml,2)<>00.00) echo 'style="background:#ff6666"';?>>
        <strong><?php echo (number_format($sum_jml,2)==00.00 ? null : number_format($sum_jml,2));?></strong>
      </td>
      <?php
      $sum_jml=0;
      for($i=$min;$i<=$max;$i++){
        $tanggal="$p_tahun-$p_bulan-$i";
        $jml2 = GetValue("data_sla","ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0)","tanggal_data='$tanggal' $add_sql");  
        $sum_jml=$sum_jml+$jml2;
      ?>
      <td align="center" <?php if(number_format($jml2,2)<number_format('99.10',2) && number_format($jml2,2)<>00.00) echo 'style="background:#ff6666"';?>>
        <strong><?php  echo (number_format($jml2,2)==00.00 ? null : number_format($jml2,2));?></strong>
      </td>
      <?php
      }
      ?>
</tr>
</table>
        </div>
        <?php
        }else{
          if($urut=='cabang'){
            $urut='nama_cabang';
          }

          if(substr($p_bulan,0,1)=='0'){
            $p_bulan=substr($p_bulan,1,1);
          }
        ?>
        <div id="content_3" class="content" style="overflow-x:auto;">
        <center><h1>Detail SLA Harian <?=$hd?></h1></center>
        <br>
            <table class="tab" id="table" border="1" style="border-collapse:collapse;table-layout:fixed;" width="100%" align="center" bordercolor="#000000" >    
        <tr height="30" align="center" class="header">    
        <td width="40">No. </td>		
        <td width="70" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('id_atm','<?php echo $urutan?>')">
          Id Mesin<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('lokasi','<?php echo $urutan?>')">
          Lokasi<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>		
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('region','<?php echo $urutan?>')">
          Region<?php echo change_urut_new('region',$urut,$urutan); ?></td>		
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('area','<?php echo $urutan?>')">
          Area<?php echo change_urut_new('area',$urut,$urutan); ?></td>		
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('nama_cabang','<?php echo $urutan?>')">
          Cabang<?php echo change_urut_new('nama_cabang',$urut,$urutan); ?></td>		
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('zona','<?php echo $urutan?>')">
          Zona<?php echo change_urut_new('zona',$urut,$urutan); ?></td>		
        <?php
        for($i=$min;$i<=$max;$i++){
        ?>
        <td width="50"><?=$i?></td>		
        <?php
        }
        ?>
        <td width="120" onMouseOver="background='../style/style/formbg2agreen.gif'; 
          height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
          background="../style/style/formbg2.gif" style="cursor:pointer;" 
          onClick="change_urut('in_service','<?php echo $urutan?>')">
          Average<?php echo change_urut_new('in_service',$urut,$urutan); ?></td>
    </tr>    
        <?php    

        $p_bulan=$p_bulan;
        if($p_bulan=='01')
          $p_bulan='1';

        $sql_tot = "select 
        aa.*
        from rpt_sla_detail aa where 1=1
        and tahun='$p_tahun' and bulan='$p_bulan'";
        if($p_region!=''){
          $sql_tot.=" and aa.id_region = '$p_region'";
        }
        if($p_area!=''){
          $sql_tot.=" and aa.id_area = '$p_area'";
        }
        if($p_cabang!=''){
          $sql_tot.=" and aa.nama_cabang ='$p_cabang'";
        }
        if($p_zona!=''){
          $sql_tot.=" and aa.id_zona = '$p_zona'";
        }
        $sql_tot.=" GROUP BY id_atm";   
      $sql="select 
        aa.*
        from rpt_sla_detail aa
        where 1=1
        and tahun='$p_tahun' and bulan='$p_bulan'";
        if($p_region!=''){
          $sql.=" and aa.id_region = '$p_region'";
        }
        if($p_area!=''){
          $sql.=" and aa.id_area = '$p_area'";
        }
        if($p_cabang!=''){
          $sql.=" and aa.nama_cabang ='$p_cabang'";
        }
        if($p_zona!=''){
          $sql.=" and aa.id_zona = '$p_zona'";
        }
      $sql.=" GROUP BY id_atm ORDER BY id ASC LIMIT ".(int)$page*(int)$varbaris.",$varbaris";
      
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
          $sum_id_atm=0;
      while ($row = mysqli_fetch_array($result)) {  
        $db_cabang=$row['db_cabang'];
        $nama_cabang=$row['nama_cabang'];
        $id_atm=$row[id_atm];
        ?>    
        <tr height="25">    
        <td align=center><?php echo $cnt?></td>
        <td><?php echo $row[id_atm]?></td>
        <td><?php echo GetValue("$db_cabang.data_mesin","lokasi","id_atm='".$row['id_atm']."'")?></td>
        <td><?php echo GetValue("db_wilayah_mesin_2021_v","max(nama_region)","id_region='".$row['id_region']."'")?></td>
        <td><?php echo GetValue("db_wilayah_mesin_2021_v","max(nama_area)","id_area='".$row['id_area']."'")?></td>
        <td><?php echo $row[nama_cabang]?></td>
        <td><?php echo GetValue("db_wilayah_mesin_2021_v","max(nama_zona)","id_zona='".$row['id_zona']."'")?></td>
        <?php
          for($i=$min;$i<=$max;$i++){
            $tanggal="$p_tahun-$p_bulan-$i";
            $tgl2="tgl_".sprintf("%02s", $i);
            $jml = $row[$tgl2];  

            if($jml==0)
              $jml=null;
          ?>
          <td align="center">
            <br>
            <div <?php if(number_format($jml,2)<number_format('99.10',2) && number_format($jml,2)<>00.00) echo 'style="background:#ff6666"';?>>
            <a href="javascript:detil_sla2('<?=$tanggal?>','','<?=$db_cabang?>','<?=$row['nama_cabang']?>','','<?=$id_atm?>')"><?php echo (number_format($jml,2)==00.00 ? null : number_format($jml,2));?></a>
            </div>
          </td>
          <?php
          }

          $sum_jml = GetValue("rekap_sla_v","ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0)","db_cabang='".$row['db_cabang']."' and trim(cabang)='".$row['nama_cabang']."' and trim(id_atm) = '$id_atm' and (tanggal_data between '$tanggal_awal' and '$tanggal_akhir')");
          // "select ifnull(AVG(100-(hf_pengelola+hf_vendor_mesin+cd_pengelola+cash_out)),0) from rekap_sla_v where db_cabang='".$row['db_cabang']."' and trim(cabang)='".$row['nama_cabang']."' and trim(id_atm) = '$id_atm' and (tanggal_data between '$tanggal_awal' and '$tanggal_akhir')";
        ?>
        <td align=center <?php if(number_format($sum_jml,2)<number_format('99.10',2) && number_format($sum_jml,2)<>00.00) echo 'style="background:#ff6666"';?>><a href="javascript:detil_sla2('<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$db_cabang?>','<?=$row['nama_cabang']?>','','<?=$id_atm?>')"><?php echo number_format($sum_jml,2)?></a></td>
      </tr>    
    <?php    $cnt++; }    
    CloseDb(); ?>      

    </table>
        </div>
        <?php
        }
        ?>
    </div>	
   </td> 
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      Tables('table', 1, 0);
      function tampil_konten(tab){
        if(tab=='tab_1'){
          $('#tab_1').addClass('active');
          $('#tab_2').removeClass('active');
          $('#tab_3').removeClass('active');
          //==konten
          $('#content_1').show();
          $('#content_2').hide();
          $('#content_3').hide();
        }else if(tab=='tab_2'){
          $('#tab_1').removeClass('active');
          $('#tab_2').addClass('active');
          $('#tab_3').removeClass('active');
          //==konten
          $('#content_1').hide();
          $('#content_2').show();
          $('#content_3').hide();
        }else{
          $('#tab_1').removeClass('active');
          $('#tab_2').removeClass('active');
          $('#tab_3').addClass('active');
          //==konten
          $('#content_1').hide();
          $('#content_2').hide();
          $('#content_3').show();
        }
      }         
      var t =tampil_konten('<?=$p_tab?>');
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
        <?php     for ($m=10; $m <= 50; $m=$m+5) { ?>                            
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
