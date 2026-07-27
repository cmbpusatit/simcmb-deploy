<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION['login'];  
$g_title  			= "data_ims";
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

$p_tahun =date('Y');   
if (isset($_REQUEST["p_tahun"]))   
  $p_tahun=$_REQUEST["p_tahun"];    

$p_bulan =date('m');   
if (isset($_REQUEST["p_bulan"]))   
  $p_bulan=$_REQUEST["p_bulan"];    

$p_tanggal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];    

$p_db ="";   
if (isset($_REQUEST["p_db"]))   
  $p_db=$_REQUEST["p_db"];    

$p_cabang ="";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"];    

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
  $sql = "DELETE FROM data_ims WHERE tanggal_data = '$p_tanggal' and db_cabang='$p_db' and nama_cabang='$p_cabang'";    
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
<title> DATA SSTOB </title>    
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
    document.location.href = "data_ims_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(tgl,db,cbg) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_ims_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal="+tgl+"&p_db="+db+"&p_cabang="+cbg+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_ims_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_ims_add.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_ims_import.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_ims_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_ims_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_ims_report_cetak.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_ims_report_cetak_xls.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}

function detil_ims(tgl,db,cbg) {    
  newWindow("data_ims_report_cetak.php?p_tanggal="+tgl+"&p_db="+db+"&p_cabang="+cbg, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}  
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_ims_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_ims_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>DATA SSTOB</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_ims_report_view.php">   
          <table width="100%">	 
          <tr>
            <td width="30%" ><strong>Periode Bulan</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                <option value="">--ALL Bulan--</option>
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
                <option value="">--ALL Tahun--</option>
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
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>  
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_ims_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
      <?php
      $kalender=CAL_GREGORIAN;
      $hari=cal_days_in_month($kalender,$p_bulan,$p_tahun);
      for($i=1;$i<=$hari;$i++){
      ?>
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tgl<?=$i?>','<?php echo $urutan?>')">
		  <?php echo $i?><?php echo change_urut_new('tgl'.$i.'',$urut,$urutan); ?></td>		
      <?php
      }
      ?>
		<td width="*">GRAND TOTAL</td>
</tr>    
    <?php      

    $p_periodenya = "$p_tahun-$p_bulan"; 

    "";

    $sql_tot = "SELECT 
    a.vendor ,
    get_nama_cabang(a.vendor) nama_cabang,
    (
      select
      db_cabang
      from
      database_cabang_2021_v
      where
      vendor = a.vendor
    ) db_cabang,
    a.bulan ,
    b.tgl_01,
    b.tgl_02,
    b.tgl_03,
    b.tgl_04,
    b.tgl_05,
    b.tgl_06,
    b.tgl_07,
    b.tgl_08,
    b.tgl_09,
    b.tgl_10,
    b.tgl_11,
    b.tgl_12,
    b.tgl_13,
    b.tgl_14,
    b.tgl_15,
    b.tgl_16,
    b.tgl_17,
    b.tgl_18,
    b.tgl_19,
    b.tgl_20,
    b.tgl_21,
    b.tgl_22,
    b.tgl_23,
    b.tgl_24,
    b.tgl_25,
    b.tgl_26,
    b.tgl_27,
    b.tgl_28,
    b.tgl_29,
    b.tgl_30,
    b.tgl_31
    FROM
    rekap_data_ims_daily_v a,
    (
      SELECT
      aa.vendor,
      aa.bulan,
      MAX(case when aa.tanggal = '$p_periodenya-01' then aa.jumlah_data else 0 end) tgl_01,
      MAX(case when aa.tanggal = '$p_periodenya-02' then aa.jumlah_data else 0 end) tgl_02,
      MAX(case when aa.tanggal = '$p_periodenya-03' then aa.jumlah_data else 0 end) tgl_03,
      MAX(case when aa.tanggal = '$p_periodenya-04' then aa.jumlah_data else 0 end) tgl_04,
      MAX(case when aa.tanggal = '$p_periodenya-05' then aa.jumlah_data else 0 end) tgl_05,
      MAX(case when aa.tanggal = '$p_periodenya-06' then aa.jumlah_data else 0 end) tgl_06,
      MAX(case when aa.tanggal = '$p_periodenya-07' then aa.jumlah_data else 0 end) tgl_07,
      MAX(case when aa.tanggal = '$p_periodenya-08' then aa.jumlah_data else 0 end) tgl_08,
      MAX(case when aa.tanggal = '$p_periodenya-09' then aa.jumlah_data else 0 end) tgl_09,
      MAX(case when aa.tanggal = '$p_periodenya-10' then aa.jumlah_data else 0 end) tgl_10,
      MAX(case when aa.tanggal = '$p_periodenya-11' then aa.jumlah_data else 0 end) tgl_11,
      MAX(case when aa.tanggal = '$p_periodenya-12' then aa.jumlah_data else 0 end) tgl_12,
      MAX(case when aa.tanggal = '$p_periodenya-13' then aa.jumlah_data else 0 end) tgl_13,
      MAX(case when aa.tanggal = '$p_periodenya-14' then aa.jumlah_data else 0 end) tgl_14,
      MAX(case when aa.tanggal = '$p_periodenya-15' then aa.jumlah_data else 0 end) tgl_15,
      MAX(case when aa.tanggal = '$p_periodenya-16' then aa.jumlah_data else 0 end) tgl_16,
      MAX(case when aa.tanggal = '$p_periodenya-17' then aa.jumlah_data else 0 end) tgl_17,
      MAX(case when aa.tanggal = '$p_periodenya-18' then aa.jumlah_data else 0 end) tgl_18,
      MAX(case when aa.tanggal = '$p_periodenya-19' then aa.jumlah_data else 0 end) tgl_19,
      MAX(case when aa.tanggal = '$p_periodenya-20' then aa.jumlah_data else 0 end) tgl_20,
      MAX(case when aa.tanggal = '$p_periodenya-21' then aa.jumlah_data else 0 end) tgl_21,
      MAX(case when aa.tanggal = '$p_periodenya-22' then aa.jumlah_data else 0 end) tgl_22,
      MAX(case when aa.tanggal = '$p_periodenya-23' then aa.jumlah_data else 0 end) tgl_23,
      MAX(case when aa.tanggal = '$p_periodenya-24' then aa.jumlah_data else 0 end) tgl_24,
      MAX(case when aa.tanggal = '$p_periodenya-25' then aa.jumlah_data else 0 end) tgl_25,
      MAX(case when aa.tanggal = '$p_periodenya-26' then aa.jumlah_data else 0 end) tgl_26,
      MAX(case when aa.tanggal = '$p_periodenya-27' then aa.jumlah_data else 0 end) tgl_27,
      MAX(case when aa.tanggal = '$p_periodenya-28' then aa.jumlah_data else 0 end) tgl_28,
      MAX(case when aa.tanggal = '$p_periodenya-29' then aa.jumlah_data else 0 end) tgl_29,
      MAX(case when aa.tanggal = '$p_periodenya-30' then aa.jumlah_data else 0 end) tgl_30,
      MAX(case when aa.tanggal = '$p_periodenya-31' then aa.jumlah_data else 0 end) tgl_31
      FROM
      rekap_data_ims_daily_v aa
      group by
      aa.vendor,
      aa.bulan
    ) b
    WHERE 
    a.vendor = b.vendor
    AND a.bulan = b.bulan
    AND a.bulan = '$p_periodenya'
    GROUP BY 
    a.vendor ,
    a.bulan
    ORDER BY 
    a.vendor ,
    a.bulan";    
    
    $sql="SELECT 
    a.vendor ,
    get_nama_cabang(a.vendor) nama_cabang,
    (
      select
      db_cabang
      from
      database_cabang_2021_v
      where
      vendor = a.vendor
    ) db_cabang,
    a.bulan ,
    b.tgl_01,
    b.tgl_02,
    b.tgl_03,
    b.tgl_04,
    b.tgl_05,
    b.tgl_06,
    b.tgl_07,
    b.tgl_08,
    b.tgl_09,
    b.tgl_10,
    b.tgl_11,
    b.tgl_12,
    b.tgl_13,
    b.tgl_14,
    b.tgl_15,
    b.tgl_16,
    b.tgl_17,
    b.tgl_18,
    b.tgl_19,
    b.tgl_20,
    b.tgl_21,
    b.tgl_22,
    b.tgl_23,
    b.tgl_24,
    b.tgl_25,
    b.tgl_26,
    b.tgl_27,
    b.tgl_28,
    b.tgl_29,
    b.tgl_30,
    b.tgl_31
    FROM
    rekap_data_ims_daily_v a,
    (
      SELECT
      aa.vendor,
      aa.bulan,
      MAX(case when aa.tanggal = '$p_periodenya-01' then aa.jumlah_data else 0 end) tgl_01,
      MAX(case when aa.tanggal = '$p_periodenya-02' then aa.jumlah_data else 0 end) tgl_02,
      MAX(case when aa.tanggal = '$p_periodenya-03' then aa.jumlah_data else 0 end) tgl_03,
      MAX(case when aa.tanggal = '$p_periodenya-04' then aa.jumlah_data else 0 end) tgl_04,
      MAX(case when aa.tanggal = '$p_periodenya-05' then aa.jumlah_data else 0 end) tgl_05,
      MAX(case when aa.tanggal = '$p_periodenya-06' then aa.jumlah_data else 0 end) tgl_06,
      MAX(case when aa.tanggal = '$p_periodenya-07' then aa.jumlah_data else 0 end) tgl_07,
      MAX(case when aa.tanggal = '$p_periodenya-08' then aa.jumlah_data else 0 end) tgl_08,
      MAX(case when aa.tanggal = '$p_periodenya-09' then aa.jumlah_data else 0 end) tgl_09,
      MAX(case when aa.tanggal = '$p_periodenya-10' then aa.jumlah_data else 0 end) tgl_10,
      MAX(case when aa.tanggal = '$p_periodenya-11' then aa.jumlah_data else 0 end) tgl_11,
      MAX(case when aa.tanggal = '$p_periodenya-12' then aa.jumlah_data else 0 end) tgl_12,
      MAX(case when aa.tanggal = '$p_periodenya-13' then aa.jumlah_data else 0 end) tgl_13,
      MAX(case when aa.tanggal = '$p_periodenya-14' then aa.jumlah_data else 0 end) tgl_14,
      MAX(case when aa.tanggal = '$p_periodenya-15' then aa.jumlah_data else 0 end) tgl_15,
      MAX(case when aa.tanggal = '$p_periodenya-16' then aa.jumlah_data else 0 end) tgl_16,
      MAX(case when aa.tanggal = '$p_periodenya-17' then aa.jumlah_data else 0 end) tgl_17,
      MAX(case when aa.tanggal = '$p_periodenya-18' then aa.jumlah_data else 0 end) tgl_18,
      MAX(case when aa.tanggal = '$p_periodenya-19' then aa.jumlah_data else 0 end) tgl_19,
      MAX(case when aa.tanggal = '$p_periodenya-20' then aa.jumlah_data else 0 end) tgl_20,
      MAX(case when aa.tanggal = '$p_periodenya-21' then aa.jumlah_data else 0 end) tgl_21,
      MAX(case when aa.tanggal = '$p_periodenya-22' then aa.jumlah_data else 0 end) tgl_22,
      MAX(case when aa.tanggal = '$p_periodenya-23' then aa.jumlah_data else 0 end) tgl_23,
      MAX(case when aa.tanggal = '$p_periodenya-24' then aa.jumlah_data else 0 end) tgl_24,
      MAX(case when aa.tanggal = '$p_periodenya-25' then aa.jumlah_data else 0 end) tgl_25,
      MAX(case when aa.tanggal = '$p_periodenya-26' then aa.jumlah_data else 0 end) tgl_26,
      MAX(case when aa.tanggal = '$p_periodenya-27' then aa.jumlah_data else 0 end) tgl_27,
      MAX(case when aa.tanggal = '$p_periodenya-28' then aa.jumlah_data else 0 end) tgl_28,
      MAX(case when aa.tanggal = '$p_periodenya-29' then aa.jumlah_data else 0 end) tgl_29,
      MAX(case when aa.tanggal = '$p_periodenya-30' then aa.jumlah_data else 0 end) tgl_30,
      MAX(case when aa.tanggal = '$p_periodenya-31' then aa.jumlah_data else 0 end) tgl_31
      FROM
      rekap_data_ims_daily_v aa
      group by
      aa.vendor,
      aa.bulan
    ) b
    WHERE 
    a.vendor = b.vendor
    AND a.bulan = b.bulan
    AND a.bulan = '$p_periodenya'
    GROUP BY 
    a.vendor ,
    a.bulan
    ORDER BY 
    a.vendor ,
    a.bulan";    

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
  
  $sum_total=0;
  $sum_jml_01 = 0;
  $sum_jml_02 = 0;
  $sum_jml_03 = 0;
  $sum_jml_04 = 0;
  $sum_jml_05 = 0;
  $sum_jml_06 = 0;
  $sum_jml_07 = 0;
  $sum_jml_08 = 0;
  $sum_jml_09 = 0;
  $sum_jml_10 = 0;
  $sum_jml_11 = 0;
  $sum_jml_12 = 0;
  $sum_jml_13 = 0;
  $sum_jml_14 = 0;
  $sum_jml_15 = 0;
  $sum_jml_16 = 0;
  $sum_jml_17 = 0;
  $sum_jml_18 = 0;
  $sum_jml_19 = 0;
  $sum_jml_20 = 0;
  $sum_jml_21 = 0;
  $sum_jml_22 = 0;
  $sum_jml_23 = 0;
  $sum_jml_24 = 0;
  $sum_jml_25 = 0;
  $sum_jml_26 = 0;
  $sum_jml_27 = 0;
  $sum_jml_28 = 0;
  $sum_jml_29 = 0;
  $sum_jml_30 = 0;
  $sum_jml_31 = 0;
  while ($row = mysqli_fetch_array($result)) {  
    $db_cabang=$row['db_cabang'];
    $nama_cabang=$row['nama_cabang'];
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row['nama_cabang']?></td>
    <?php
      $sum_jml=0;
      for($i=1;$i<=$hari;$i++)
      {

        $i = sprintf("%02d", $i);
        $tanggal="$p_tahun-$p_bulan-$i";
        $jml = $row['tgl_'.$i];
        
        if($i == '01'){
          $sum_jml_01 = $sum_jml_01+$jml;
        }

        if($i == '02'){
          $sum_jml_02 = $sum_jml_02+$jml;
        }
        
        if($i == '03'){
          $sum_jml_03 = $sum_jml_03+$jml;
        }

        if($i == '04'){
          $sum_jml_04 = $sum_jml_04+$jml;
        }

        if($i == '05'){
          $sum_jml_05 = $sum_jml_05+$jml;
        }

        if($i == '06'){
          $sum_jml_06 = $sum_jml_06+$jml;
        }

        if($i == '07'){
          $sum_jml_07 = $sum_jml_07+$jml;
        }

        if($i == '08'){
          $sum_jml_08 = $sum_jml_08+$jml;
        }

        if($i == '09'){
          $sum_jml_09 = $sum_jml_09+$jml;
        }

        if($i == '10'){
          $sum_jml_10 = $sum_jml_10+$jml;
        }

        if($i == '11'){
          $sum_jml_11 = $sum_jml_11+$jml;
        }

        if($i == '12'){
          $sum_jml_12 = $sum_jml_12+$jml;
        }

        if($i == '13'){
          $sum_jml_13 = $sum_jml_13+$jml;
        }

        if($i == '14'){
          $sum_jml_14 = $sum_jml_14+$jml;
        }

        if($i == '15'){
          $sum_jml_15 = $sum_jml_15+$jml;
        }

        if($i == '16'){
          $sum_jml_16 = $sum_jml_16+$jml;
        }

        if($i == '17'){
          $sum_jml_17 = $sum_jml_17+$jml;
        }

        if($i == '18'){
          $sum_jml_18 = $sum_jml_18+$jml;
        }

        if($i == '19'){
          $sum_jml_19 = $sum_jml_19+$jml;
        }

        if($i == '20'){
          $sum_jml_20 = $sum_jml_20+$jml;
        }

        if($i == '21'){
          $sum_jml_21 = $sum_jml_21+$jml;
        }

        if($i == '22'){
          $sum_jml_22 = $sum_jml_22+$jml;
        }

        if($i == '23'){
          $sum_jml_23 = $sum_jml_23+$jml;
        }

        if($i == '24'){
          $sum_jml_24 = $sum_jml_24+$jml;
        }

        if($i == '25'){
          $sum_jml_25 = $sum_jml_25+$jml;
        }

        if($i == '26'){
          $sum_jml_26 = $sum_jml_26+$jml;
        }

        if($i == '27'){
          $sum_jml_27 = $sum_jml_27+$jml;
        }

        if($i == '28'){
          $sum_jml_28 = $sum_jml_28+$jml;
        }

        if($i == 29){
          $sum_jml_29 = $sum_jml_29+$jml;
        }

        if($i == 30){
          $sum_jml_30 = $sum_jml_30+$jml;
        }

        if($i == 31){
          $sum_jml_31 = $sum_jml_31+$jml;
        }

        $sum_jml=$sum_jml+$jml;
      ?>
      <td align="center">
        <a href="javascript:detil_ims('<?php echo $tanggal?>','<?php echo $db_cabang?>','<?php echo $nama_cabang?>')"><?php echo $jml;?></a>&nbsp;&nbsp;&nbsp;
        <?php if($jml > 0){?>
        <a href="JavaScript:hapus('<?php echo $tanggal?>','<?php echo $db_cabang?>','<?php echo $nama_cabang?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
        <?php }?>
      </td>
      <?php
      }
      ?>
      <td align=center><strong><?php echo $sum_jml?></strong></td>
	</tr>    
<?php    
  $cnt++;
  $sum_total = $sum_total+$sum_jml;
}    
CloseDb(); ?>      
<tr height="25">
      <td colspan=2 align=center>
        <strong>Grand Total</strong>
      </td>
      <?php
      $sum_jml=0;
      for($i=1;$i<=$hari;$i++){
        $dynamic_variable_name = "sum_jml_" . str_pad($i, 2, '0', STR_PAD_LEFT);
        $sum_jml=$$dynamic_variable_name;
      ?>
      <td align="center">
        <strong><?php echo $sum_jml;?></strong>
      </td>
      <?php
      }
      ?>
      <td align="center">
        <strong><?php echo $sum_total;?></strong>
      </td>
</tr>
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
