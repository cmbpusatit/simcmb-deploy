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
$g_title  			= "data_selisih";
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

$p_bulan =date('m')-1;   
if (isset($_REQUEST["p_bulan"]))   
  $p_bulan=$_REQUEST["p_bulan"];    

$p_tanggal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];    

$p_tanggal_awal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_awal"]))   
  $p_tanggal_awal=$_REQUEST["p_tanggal_awal"];    

$p_tanggal_akhir =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $p_tanggal_akhir=$_REQUEST["p_tanggal_akhir"];    

$p_type ="BULANAN";   
if (isset($_REQUEST["p_type"]))   
  $p_type=$_REQUEST["p_type"];        

$p_cabang ="JATINEGARA";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"];  
  
$p_db =GetValue("database_cabang_2021_v","db_cabang","nama_cabang='$p_cabang'");   
if (isset($_REQUEST["p_db"]))   
  $p_db=$_REQUEST["p_db"];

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
  $sql = "DELETE FROM data_selisih WHERE id='$id'";    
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
<title> DATA SELISIH REKON </title>    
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
    document.location.href = "data_selisih_report_view_new.php?p_type=<?=$p_type?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&p_cabang=<?=$p_cabang?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_selisih_report_view_new.php?p_type=<?=$p_type?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&p_cabang=<?=$p_cabang?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_selisih_report_view_new.php?p_type=<?=$p_type?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&p_cabang=<?=$p_cabang?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_selisih_add.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_selisih_import.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_selisih_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_selisih_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_selisih_report_cetak.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_selisih_report_cetak_xls.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}

function detil_selisih(tgl,db,cbg) {    
  newWindow("data_selisih_report_cetak.php?p_tanggal="+tgl+"&p_db="+db+"&p_cabang="+cbg, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}  
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_selisih_report_view_new.php?p_type=<?=$p_type?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&p_cabang=<?=$p_cabang?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_selisih_report_view_new.php?p_type=<?=$p_type?>&p_tanggal_awal=<?=$p_tanggal_awal?>&p_tanggal_akhir=<?=$p_tanggal_akhir?>&p_cabang=<?=$p_cabang?>&p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>DATA SELISIH REKON</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_selisih_report_view_new.php">   
          <table width="100%">	 
          <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_cabang" id="p_cabang" onChange="this.form.submit()">
                <?php
                $q="select nama_cabang from database_cabang_2021_v order by nama_cabang asc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['nama_cabang']?>" <?php if($data['nama_cabang']==$p_cabang) echo 'selected'?>><?php echo strtoupper($data['nama_cabang'])?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
          <tr>
            <td width="30%" ><strong>Type</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_type" id="p_type" onChange="this.form.submit()">
                <option value="BULANAN" <?php if("BULANAN"==$p_type) echo 'selected'?>>Bulanan</option>
                <option value="HARIAN" <?php if("HARIAN"==$p_type) echo 'selected'?>>Per Tanggal</option>
              </select>
            </td>
            </tr>
            <?php
            if($p_type=='BULANAN'){
            ?>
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
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a>  
          <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_selisih_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
      <td rowspan=2 align="center" background="../style/style/formbg2.gif" >NO</td>    		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('tanggal_data','<?php echo $urutan?>')">
        TANGGAL<?php echo change_urut_new('tanggal_data',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('id_atm','<?php echo $urutan?>')">
        ID MESIN<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
      <!-- <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('denom','<?php echo $urutan?>')">
        DENOM<?php echo change_urut_new('denom',$urut,$urutan); ?></td>		 -->
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('lokasi','<?php echo $urutan?>')">
        LOKASI<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('vendor','<?php echo $urutan?>')">
        VENDOR<?php echo change_urut_new('vendor',$urut,$urutan); ?></td>		
      <td width="*" colspan=2>PENGISIAN</td>	
      <td width="*" colspan=2>UANG SISA</td>	
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('billcount','<?php echo $urutan?>')">
        BILLCOUNT<?php echo change_urut_new('billcount',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('return_ej','<?php echo $urutan?>')">
        FISIK BY EJ<?php echo change_urut_new('return_ej',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('selisih','<?php echo $urutan?>')">
        SELISIH BY EJ<?php echo change_urut_new('selisih',$urut,$urutan); ?></td>					
      <td rowspan=2 rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;">PETUGAS CR</td>
      <td rowspan=2 rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;">KETERANGAN</td>
      <!-- <td rowspan=2 rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;">ACT</td> -->
    </tr>    
    <tr height="30" align="center" class="header">
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('isi_100','<?php echo $urutan?>')">
      100.000<?php echo change_urut_new('isi_100',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('isi_50','<?php echo $urutan?>')">
      50.000<?php echo change_urut_new('isi_50',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('return_100','<?php echo $urutan?>')">
      100.000<?php echo change_urut_new('return_100',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('return_50','<?php echo $urutan?>')">
      50.000<?php echo change_urut_new('return_50',$urut,$urutan); ?></td>	
    </tr>
    <?php      

    $sql_tot = "select 
    aa.*
    from (
      select 
      a.id,
      a.tanggal_data,
      a.id_atm,
      a.nama_cabang, 
      a.lokasi, 
      a.vendor,
      ifnull(a.isi_100,0) isi_100,
      ifnull(a.isi_50,0) isi_50,
      ifnull(a.return_100,0) return_100,
      ifnull(a.return_50,0) return_50,
      ifnull(a.billcount,0) billcount,
      ifnull(a.return_ej,0) return_ej,
      case 
      when ifnull(a.return_ej,0) = 0 then 0 
      else ifnull(((a.return_50+a.return_100)-a.return_ej),0) end selisih,
      a.remark
      from data_selisih a
    ) aa where 1=1 and nama_cabang='$p_cabang' and selisih <> 0 ";
    if($p_type=='BULANAN'){
      $sql_tot.="and YEAR(tanggal_data)='$p_tahun'";
      if($p_bulan!=='' && $p_bulan!=0){
        $sql_tot.=" and MONTH(tanggal_data)='$p_bulan'";
      }
    }else{
      $sql_tot.="and (tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir')";
    }    

  $sql="select 
  aa.*
  from (
    select 
    a.id,
    a.tanggal_data,
    a.id_atm,
    a.nama_cabang, 
    a.lokasi, 
    a.vendor,
    ifnull(a.isi_100,0) isi_100,
    ifnull(a.isi_50,0) isi_50,
    ifnull(a.return_100,0) return_100,
    ifnull(a.return_50,0) return_50,
    ifnull(a.billcount,0) billcount,
    ifnull(a.return_ej,0) return_ej,
    case 
    when ifnull(a.return_ej,0) = 0 then 0 
    else ifnull(((a.return_50+a.return_100)-a.return_ej),0) end selisih,
    a.remark
    from data_selisih a
  ) aa where 1=1 and nama_cabang='$p_cabang' and selisih <> 0  ";

    if($p_type=='BULANAN'){
      $sql.="and YEAR(tanggal_data)='$p_tahun'";
      if($p_bulan!=='' && $p_bulan!=0){
        $sql.=" and MONTH(tanggal_data)='$p_bulan'";
      }
    }else{
      $sql.="and (tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir')";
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

    if($row['selisih']<0){

      $bg='style="background:#ff6666"';

    }elseif($row['selisih']>0){

      $bg='style="background:lime"';

    }else{
      $bg='';
    }

    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo tgl_indo($row[tanggal_data])?></td>
		<td><?php echo $row[id_atm]?></td>
    <td><?php echo $row[lokasi]?></td>
    <td><?php echo $row[vendor]?></td>
    <td align=center><strong><?php echo number_format($row[isi_100])?></strong></td>
    <td align=center><strong><?php echo number_format($row[isi_50])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_100])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_50])?></strong></td>
    <td align=center><strong><?php echo number_format($row[billcount])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_ej])?></strong></td>
    <td align=center <?=$bg?>><strong><?php echo number_format($row[selisih])?></strong></td>
    <td>
    <?php
      echo GetValue("$p_db.data_petugas_cr_flm a join $p_db.data_pegawai_v b on a.leader_cr_flm = b.id_pegawai","max(b.nama_pegawai)","a.tanggal='".$row['tanggal_data']."' and '".$row['id_atm']."' in (select a.id_atm from $p_db.data_schedule_daily a
      left join $p_db.data_mesin b on (a.id_atm=b.id_atm and a.denom=b.denom)
      where a.realisasi_tanggal='".$row['tanggal_data']."' and realisasi_petugas = a.id_group)");
      ?>
    </td>
    <td>
      <?php echo $row[remark]?>
    </td>
    <!-- <td align=center>
    <a href="JavaScript:edit('<?php echo $row['id']?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>  
    <a href="JavaScript:hapus('<?php echo $row["id"]?>')"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
    </td> -->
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
