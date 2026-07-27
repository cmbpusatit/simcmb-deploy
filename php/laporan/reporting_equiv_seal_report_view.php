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
$g_title  			= "reporting_equiv_seal";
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
    
$urut = "id";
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
<title> RPT EQUIV. SEAL </title>    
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
    document.location.href = "reporting_equiv_seal_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "reporting_equiv_seal_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="reporting_equiv_seal_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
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
  document.location.href="reporting_equiv_seal_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="reporting_equiv_seal_report_view.php?p_jenis=<?=$p_jenis?>&p_tgl_awal=<?=$p_tgl_awal?>&p_tgl_akhir=<?=$p_tgl_akhir?>&id_mesin=<?php echo $id_mesin?>&p_tahun=<?php echo $p_tahun?>&p_bulan=<?php echo $p_bulan?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>RPT EQUIV. SEAL</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_equiv_seal_report_view.php">   
          <table width="100%">	 
            <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <?php 
                $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
                $q="SELECT case when schema_name='cmb_bandung' then 'BANDUNG' when schema_name='cmb_banyuwangi' then 'BANYUWANGI' when schema_name='cmb_bojonegoro' then 'BOJONEGORO' when schema_name='cmb_jaksel' then 'BSDS' when schema_name='cmb_jatinegara' then 'JATINEGARA & JAKUT' when schema_name='cmb_karawang' then 'KARAWANG' when schema_name='cmb_kediri' then 'KEDIRI' when schema_name='cmb_sleman' then 'JOGJA' else 'SURABAYA & MOJOKERTO' end s_n,schema_name from INFORMATION_SCHEMA.SCHEMATA where (schema_name='cmb_bandung' or schema_name='cmb_bandung' or schema_name='cmb_banyuwangi' or schema_name='cmb_bojonegoro' or schema_name='cmb_jaksel' or schema_name='cmb_jatinegara' or schema_name='cmb_karawang' or schema_name='cmb_kediri' or schema_name='cmb_sleman' or schema_name='cmb_surabaya')";
                $sql=mysqli_query($link,$q);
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
                $q="select id_atm,denom from $cabang.data_mesin order by id_atm desc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['id_atm']."_".$data['denom']?>" <?php if($data['id_atm']."_".$data['denom']==$id_mesin) echo 'selected'?>><?php echo $data['id_atm']." - ".$data['denom']?></option>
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
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >NO</td>
    <td width="*">ID MESIN</td>    		
    <td width="*">DENOM</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('realisasi_tanggal','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('realisasi_tanggal',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('rv_cassette_jumlah','<?php echo $urutan?>')">
		  PENGISIAN<?php echo change_urut_new('rv_cassette_jumlah',$urut,$urutan); ?></td>
    <td width="*">RETURN</td>		
    <td width="*">SELISIH</td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('isi_bag_petugas_cpc','<?php echo $urutan?>')">
		  PETUGAS BAG CPC<?php echo change_urut_new('isi_bag_petugas_cpc',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('realisasi_petugas','<?php echo $urutan?>')">
		  PETUGAS CR<?php echo change_urut_new('realisasi_petugas',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('return_petugas_cpc','<?php echo $urutan?>')">
		  PETUGAS RETURN CPC<?php echo change_urut_new('return_petugas_cpc',$urut,$urutan); ?></td>		
      <td width="*">PETUGAS FLM</td>		

</tr>    
    <?php      
      $denom="";
      if($id_mesin!==""){
        $id_mesin=explode('_',$id_mesin);
        $denom=$id_mesin[1];
        $id_mesin=$id_mesin[0];
      }
  
      $sql_tot = "SELECT a.id,a.id_atm,a.denom,a.realisasi_tanggal,a.rv_cassette_jumlah,a.isi_bag_petugas_cpc,a.realisasi_petugas,a.return_petugas_cpc FROM $cabang.data_schedule_daily a where 1=1";
      if($id_mesin!==""){
        $sql_tot.=" AND a.id_atm='$id_mesin'";
      }
      if($denom!==""){
        $sql_tot.=" AND a.denom='$denom'";
      }

      if($p_jenis=='BULANAN'){
        if($p_bulan!==""){
          $sql_tot.=" AND MONTH(a.realisasi_tanggal)='$p_bulan'";
        }
        if($p_tahun!==""){
          $sql_tot.=" AND YEAR(a.realisasi_tanggal)='$p_tahun'";
        }
      }else{
          $sql_tot.=" AND a.realisasi_tanggal between '$p_tgl_awal' and '$p_tgl_akhir'";
      }

      $sql="SELECT a.id,a.id_atm,a.denom,a.realisasi_tanggal,a.rv_cassette_jumlah,a.isi_bag_petugas_cpc,a.realisasi_petugas,a.return_petugas_cpc FROM $cabang.data_schedule_daily a where 1=1";
      if($id_mesin!==""){
        $sql.=" AND a.id_atm='$id_mesin'";
      }
      if($denom!==""){
        $sql.=" AND a.denom='$denom'";
      }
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


    while ($row = mysqli_fetch_array($result)) { 
      
      $cpc_bag=$row[isi_bag_petugas_cpc];
      if(is_numeric($cpc_bag)){
        $cpc_bag=GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='$cpc_bag'");
      }else{
        $cpc_bag=$cpc_bag;
      }
      $cpc_return=$row[return_petugas_cpc];
      if(is_numeric($cpc_return)){
        $cpc_return=GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='$cpc_return'");
      }else{
        $cpc_return=$cpc_return;
      }

      ?>    
      <tr height="25">    
      <td width="20" align="center"><?php echo  $cnt ?></td>
      <td><?php echo $row['id_atm']?></td>
      <td align="right"><?php echo "Rp. ".number_format($row['denom'])?></td>
      <td><?php echo date("d-m-Y",strtotime($row[realisasi_tanggal]))?></td>
      <td align="right"><?php echo "Rp. ".number_format($row[rv_cassette_jumlah])?></td>
      <td><?php echo "Rp. ".number_format(GetValue("$cabang.data_schedule_daily","ifnull((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*denom,0)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))?></td>
      <td><?php echo "Billcount : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","(return_remaining*denom)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))."<br><br>Fisik : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","(return_hitung_2*denom)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))."<br><br>Nominal : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","return_selisih_fisik_rem","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))?></td>
      <td><?php echo $cpc_bag?></td>
      <td><?php echo GetValue("$cabang.data_pegawai_v a join $cabang.data_petugas_cr_flm b on b.leader_cr_flm=a.id_pegawai","a.nama_pegawai","b.id_group='".$row[realisasi_petugas]."'")?></td>
      <td><?php echo $cpc_return?></td>
      <td>
      <?php 
      $q=$koneksi->query("select realisasi_tanggal from $cabang.data_schedule_daily WHERE id > ".$row['id']." and id_atm='".$row['id_atm']."' AND realisasi_tanggal <> '".$row['realisasi_tanggal']."' ORDER BY realisasi_tanggal asc LIMIT 1");
      $d=mysqli_fetch_array($q);
      $next=$d['realisasi_tanggal'];
      if($next==null)
        $next=date("Y-m-d");

      $realisasi_tanggal=$row['realisasi_tanggal'];

      $ul="<ul>";
      $q="select petugas_flm,tanggal,problem from $cabang.job_card where id_atm='".$row['id_atm']."' and tanggal between '$realisasi_tanggal' and '$next' group by petugas_flm";
      $sql=$koneksi->query($q);
      while($g=mysqli_fetch_array($sql)){
        $ul.="<li>".$g['tanggal']." => ".GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='".$g['petugas_flm']."'")."<br>Problem : ".$g['problem']."</li>";
      }
      $ul.="</ul>";
      echo $ul;
      ?></td>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                            
</BODY>                                     
</HTML>                                        
