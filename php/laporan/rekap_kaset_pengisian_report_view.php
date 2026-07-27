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
$g_title  			= "rekap_kaset_pengisian";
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

$p_tgl_awal =date('Y-m-d');   
if (isset($_REQUEST["p_tgl_awal"]))   
  $p_tgl_awal=$_REQUEST["p_tgl_awal"];      

$p_tgl_akhir =date('Y-m-d');   
if (isset($_REQUEST["p_tgl_akhir"]))   
  $p_tgl_akhir=$_REQUEST["p_tgl_akhir"];      

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];   

$opsi ="tgl";   
if (isset($_REQUEST["opsi"]))   
  $opsi=$_REQUEST["opsi"];   

$cabang ="cmb_bandung";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];

if($cabang=="" && $opsi=="pid"){
  $cabang="cmb_bandung";
}

$realisasi_tanggal =date("Y-m-d");    
if (isset($_REQUEST["tanggal"]))   
  $realisasi_tanggal=$_REQUEST["tanggal"];      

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

$varbaris=50;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    

$p_jenis='BULANAN';    
if (isset($_REQUEST["p_jenis"]))    
  $p_jenis = $_REQUEST["p_jenis"];    
      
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
    
$urut = "tanggal_pengisian";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> REKAP KASET PER PENGISIAN </title>    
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
    document.location.href = "rekap_kaset_pengisian_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "rekap_kaset_pengisian_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="rekap_kaset_pengisian_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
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
  newWindow("reporting_seal_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_kaset_pengisian_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_kaset_pengisian_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>REKAP KASET PER PENGISIAN</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rekap_kaset_pengisian_report_view.php">   
          <table width="100%">	 
            <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <?php 
                // $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
                $q="SELECT * from cmb_admin2.list_db_cabang_2022 where s_n <> 'PUSAT' order by schema_name asc";
                $sql=mysqli_query($koneksi,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['schema_name']?>" <?php if($data['schema_name']==$cabang) echo 'selected'?>><?php echo $data['s_n']?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <tr>
            <td width="30%" ><strong>Jenis</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_jenis" id="p_jenis" onChange="this.form.submit()">
                <option value="HARIAN" <?php echo ($p_jenis=='HARIAN'?'selected':'')?>>HARIAN</option>
                <option value="BULANAN" <?php echo ($p_jenis=='BULANAN'?'selected':'')?>>BULANAN</option>
              </select>
            </td>
            </tr>
            <?php
            if($p_jenis=='BULANAN'){
            ?>
            <tr>
            <td width="30%" ><strong>Periode Bulan</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                <option value="">--ALL Bulan--</option>
                <?php
                $q="select kode,nama from $cabang.adm_system where kategori='BULAN' order by kode asc";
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
            <?php
            }else{
            ?>
            <tr>
            <td width="30%" ><strong>Periode Tanggal</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="p_tgl_awal" value="<?=$p_tgl_awal?>" onchange="this.form.submit()"/>
              s/d
              <input type="date" name="p_tgl_akhir" value="<?=$p_tgl_akhir?>" onchange="this.form.submit()"/>
            </td>
            </tr>
            <?php
            }
            ?>
            <tr>
            <td width="30%" ><strong>Id Mesin</strong></td>
            <td  width="70%" colspan="2">
              <select name="id_mesin" id="id_mesin" style="width:100%" onChange="this.form.submit()">
                <option value="">--ALL Mesin--</option>
                <?php
                $q="select 
                id_atm
                from 
                $cabang.data_mesin 
                group by
                id_atm
                order by 
                id_atm";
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
		  </table>           
		  </form>            
		  </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <!-- <a href="rekap_kaset_pengisian_report_cetak_xls.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>" target="_blank"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')"/>Cetak</a>     -->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >NO</td>
    <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal_pengisian','<?php echo $urutan ?>')">
      TANGGAL<?php echo change_urut_new('tanggal_pengisian', $urut, $urutan); ?></td>
    <td width="*" onClick="change_urut('id_atm','<?php echo $urutan ?>')">ID MESIN <?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>    		
    <td width="*" onClick="change_urut('denom','<?php echo $urutan ?>')">DENOM <?php echo change_urut_new('denom',$urut,$urutan); ?></td>    				
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('jumlah_pengisian','<?php echo $urutan?>')">
		  JUMLAH PENGISIAN<?php echo change_urut_new('jumlah_pengisian',$urut,$urutan); ?></td>
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kaset_1','<?php echo $urutan?>')">
		  JUMLAH KASET 1<?php echo change_urut_new('kaset_1',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kaset_2','<?php echo $urutan?>')">
		  JUMLAH KASET 2<?php echo change_urut_new('kaset_2',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kaset_3','<?php echo $urutan?>')">
		  JUMLAH KASET 3<?php echo change_urut_new('kaset_3',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('kaset_4','<?php echo $urutan?>')">
		  JUMLAH KASET 4<?php echo change_urut_new('kaset_4',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('total_kaset','<?php echo $urutan?>')">
		  TOTAL KASET<?php echo change_urut_new('total_kaset',$urut,$urutan); ?></td>		
</tr>    
    <?php      
  
      $sql_tot = "SELECT
        aa.*,
        (jml_1+jml_2+jml_3+jml_4) total_kaset
        from
        (
          select
            a.id_atm,
            a.denom,
            a.realisasi_tanggal tanggal_pengisian,
            a.isi_jumlah jumlah_pengisian,
            a.isi_value_cassette_1*a.denom kaset_1,
            a.isi_value_cassette_2*a.denom kaset_2,
            a.isi_value_cassette_3*a.denom kaset_3,
            a.isi_value_cassette_4*a.denom kaset_4,
            case when a.isi_value_cassette_1 > 0 then 1 else 0 end jml_1,
            case when a.isi_value_cassette_2 > 0 then 1 else 0 end jml_2,
            case when a.isi_value_cassette_3 > 0 then 1 else 0 end jml_3,
            case when a.isi_value_cassette_4 > 0 then 1 else 0 end jml_4
          FROM
            $cabang.data_schedule_daily_isi_cpc_v a
            join $cabang.data_schedule_daily b on a.id = b.id
          where
            1 = 1
            AND b.realisasi_petugas is not null
            AND a.isi_jumlah > 0
        ) aa
        where
        1=1";

      if($id_mesin!==""){
        $sql_tot.=" AND aa.id_atm='$id_mesin'";
      }

      if($p_jenis=='BULANAN'){
        if($p_bulan!=="")
        {
          $sql_tot.=" AND MONTH(aa.tanggal_pengisian)='$p_bulan'";
        }
        if($p_tahun!==""){
          $sql_tot.=" AND YEAR(aa.tanggal_pengisian)='$p_tahun'";
        }
      }else{
          $sql_tot.=" AND aa.tanggal_pengisian between '$p_tgl_awal' and '$p_tgl_akhir'";
      }

      $sql="SELECT
        aa.*,
        (jml_1+jml_2+jml_3+jml_4) total_kaset
        from
        (
          select
            a.id_atm,
            a.denom,
            a.realisasi_tanggal tanggal_pengisian,
            a.isi_jumlah jumlah_pengisian,
            a.isi_value_cassette_1*a.denom kaset_1,
            a.isi_value_cassette_2*a.denom kaset_2,
            a.isi_value_cassette_3*a.denom kaset_3,
            a.isi_value_cassette_4*a.denom kaset_4,
            case when a.isi_value_cassette_1 > 0 then 1 else 0 end jml_1,
            case when a.isi_value_cassette_2 > 0 then 1 else 0 end jml_2,
            case when a.isi_value_cassette_3 > 0 then 1 else 0 end jml_3,
            case when a.isi_value_cassette_4 > 0 then 1 else 0 end jml_4
          FROM
            $cabang.data_schedule_daily_isi_cpc_v a
            join $cabang.data_schedule_daily b on a.id = b.id
          where
            1 = 1
            AND b.realisasi_petugas is not null
            AND a.isi_jumlah > 0
        ) aa
        where
        1=1";
      
      if($id_mesin!==""){
        $sql.=" AND aa.id_atm='$id_mesin'";
      }

      if($p_jenis=='BULANAN'){
        if($p_bulan!==""){
          $sql.=" AND MONTH(aa.tanggal_pengisian)='$p_bulan'";
        }
        if($p_tahun!==""){
          $sql.=" AND YEAR(aa.tanggal_pengisian)='$p_tahun'";
        }
      }else{
          $sql.=" AND aa.tanggal_pengisian between '$p_tgl_awal' and '$p_tgl_akhir'";
      }
      $sql.="ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";    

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

    $sub_total = 0;
    $grand_total = 0;
    while ($row = mysqli_fetch_array($result)) { 

      ?>    
      <tr height="25">    
      <td width="20" align="center"><?php echo  $cnt ?></td>
      <td><?php echo date("d-m-Y", strtotime($row['tanggal_pengisian'])) ?></td>
      <td><?php echo $row['id_atm']?></td>
      <td align="center"><?php echo number_format($row['denom'])?></td>
      <td align="right"><?php echo "Rp. " . number_format($row['jumlah_pengisian']) ?></td>
      <td align="right"><?php echo "Rp. " . number_format($row['kaset_1']) ?></td>
      <td align="right"><?php echo "Rp. " . number_format($row['kaset_2']) ?></td>
      <td align="right"><?php echo "Rp. " . number_format($row['kaset_3']) ?></td>
      <td align="right"><?php echo "Rp. " . number_format($row['kaset_4']) ?></td>
      <td align="center"><b><?php echo $row['total_kaset'] ?></b></td>
    </tr>    
  <?php 
  
  $sub_total=$sub_total+$row['total_kaset'];
  
  $cnt++; 
  }
    
CloseDb(); ?> 
  <tr height="25">
      <td align="right" colspan="9"><b>SUB TOTAL</b></td>
      <td align="center"><b><?php echo $sub_total?></b></td>
  </tr>     
  <tr height="25">
      <td align="right" colspan="9"><b>GRAND TOTAL</b></td>
      <td align="center"><b><?php echo GetValue("($sql_tot) AA", "SUM(total_kaset)", "1=1") ?></b></td>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                            
</BODY>                                     
</HTML>                                        
