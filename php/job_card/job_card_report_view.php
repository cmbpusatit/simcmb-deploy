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
$g_title  			= "job_card";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$tanggal=date('Y-m-d');
if(isset($_REQUEST['tanggal']))
  $tanggal=$_REQUEST['tanggal'];

$tanggal_akhir=date('Y-m-d');
if(isset($_REQUEST['tanggal_akhir']))
  $tanggal_akhir=$_REQUEST['tanggal_akhir'];

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$jenis_kendaraan ="";   
if (isset($_REQUEST["jenis_kendaraan"]))   
  $jenis_kendaraan=$_REQUEST["jenis_kendaraan"];   

$nomor_polisi ="";   
if (isset($_REQUEST["nomor_polisi"]))   
  $nomor_polisi=$_REQUEST["nomor_polisi"];   

$pegawai ="";   
if (isset($_REQUEST["pegawai"]))   
  $pegawai=$_REQUEST["pegawai"];   

$remark ="";   
if (isset($_REQUEST["remark"]))   
  $remark=$_REQUEST["remark"];   

$vendor ="";   
if (isset($_REQUEST["vendor"]))   
  $vendor=$_REQUEST["vendor"];   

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
  $sql = "DELETE FROM job_card WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

function menit($awal,$timestamp)
{
    $selisih = strtotime($awal) - strtotime($timestamp);
    if(strtotime($timestamp) > strtotime($awal)){
      $timestamp=strtotime('24:00:00')-strtotime($timestamp);
      $awal=strtotime($awal)-strtotime('00:00:01');
      $selisih=$awal+$timestamp;
    }
    $detik = $selisih ;
    $menit = round($selisih / 60 );
    $jam = round($selisih / 3600 );
    $hari = round($selisih / 86400 );
    $minggu = round($selisih / 604800 );
    $bulan = round($selisih / 2419200 );
    $tahun = round($selisih / 29030400 );
    if ($detik <= 60) {
        $waktu = $detik.' detik';
    } else if ($menit <= 60) {
        $waktu = $menit.' menit';
    } else if ($jam <= 24) {
        $waktu = $jam.' jam';
    } else if ($hari <= 7) {
        $waktu = $hari.' hari';
    } else{
      $waktu="";
    }
    return $waktu;
}
?>    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> JOB CARD </title>    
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
    document.location.href = "job_card_report_view.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "job_card_report_view.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id="+id+"&op=xm8r389xemx23xb2378e23&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="job_card_report_view.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("job_card_add.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("job_card_import.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("job_card_detil.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("job_card_edit.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("job_card_report_cetak.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("job_card_report_cetak_xls.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="job_card_report_view.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="job_card_report_view.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>JOB CARD</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
          <form id="form1" name="form1" enctype="multipart/form-data" method="post" action="job_card_report_view.php">   
          <table width="100%">
			<tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
    <?php 
    
    // echo GetHari($tanggal); 
    
    ?> 
    <?php 
    
    // echo get_tanggal_text($tanggal); 
    
    ?>
		<input type=date name=tanggal id=tanggal value="<?php echo $tanggal?>">
    s/d
		<input type=date name=tanggal_akhir id=tanggal_akhir value="<?php echo $tanggal_akhir?>">
		<!--<a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a> -->
		<input type=submit id=simpan name=simpan value="VIEW">
        </td>  
     </tr> 	
<tr>  
      <td width="30%" ><strong>HARI</strong></td>  
        <td  width="70%" colspan="2"> 
    <?php 
    
    echo GetHari($tanggal); 
    
    ?>, 
    <?php 
    
    echo get_tanggal_text($tanggal);
    
    ?>
    s/d
    <?php 
    
    echo GetHari($tanggal_akhir); 
    
    ?>, 
    <?php 
    
    echo get_tanggal_text($tanggal_akhir);
    
    ?>
        </td>  
     </tr> 		 
     <tr>  
      <td width="30%" ><strong>PETUGAS CR / FLM</strong></td>  
        <td  width="70%" colspan="2"> 
      <select name="pegawai" id="pegawai" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $pegawai); ?>>All Pegawai</option>  
			<?php  
      OpenDb();                
			$sql ="select * from data_pegawai order by nama_pegawai asc";      
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row['id_pegawai']?>" <?php echo StringIsSelected($row['id_pegawai'], $pegawai); ?>><?php echo $row['nama_pegawai'].' [ '.$row['jabatan'].' ] '?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>
		  </table>           
		  </form>            </td>      
      <td  align="right">    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>  
        <a HREF="job_card_report_cetak_xls_new.php?vendor=<?php echo $vendor?>&pegawai=<?=$pegawai?>&pegawai=<?php echo $pegawai?>&tanggal=<?php echo $tanggal?>&tanggal_akhir=<?=$tanggal_akhir?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    				
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;width:*" 
		  onClick="change_urut('tanggal','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('tanggal',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('petugas_flm','<?php echo $urutan?>')">
		  NAMA PETUGAS<?php echo change_urut_new('petugas_flm',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_atm','<?php echo $urutan?>')">
		  LOKASI<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('vendor','<?php echo $urutan?>')">
		  VENDOR<?php echo change_urut_new('vendor',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('problem','<?php echo $urutan?>')">
		  KEGIATAN<?php echo change_urut_new('problem',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('start_problem','<?php echo $urutan?>')">
		  START KEGIATAN<?php echo change_urut_new('start_problem',$urut,$urutan); ?></td>        
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('jam_mulai','<?php echo $urutan?>')">
		  JAM PENGERJAAN<?php echo change_urut_new('jam_mulai',$urut,$urutan); ?></td>    
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('jam_selesai','<?php echo $urutan?>')">
		  JAM SELESAI<?php echo change_urut_new('jam_selesai',$urut,$urutan); ?></td>    
		<td width="*">DURASI</td>
		<td width="*">FOTO</td>
		<td width="*">FOTO 2</td>
		<td width="*">FOTO 3</td>
		<td width="*">SECURITY</td>
		<td width="*">KETERANGAN</td>
</tr>    
    <?php      
    $sql_tot = "SELECT * FROM job_card where (tanggal between '$tanggal' and '$tanggal_akhir')" ;    
    if($pegawai!==""){
      $sql_tot.=" and petugas_flm='$pegawai'";
    }
    $sql="SELECT * FROM job_card  where (tanggal between '$tanggal' and '$tanggal_akhir')";  
    if($pegawai!==""){
      $sql.=" and petugas_flm='$pegawai'";
    }
    $sql.="ORDER BY $urut $urutan LIMIT ".(int)$page*(int)$varbaris.",$varbaris";    
        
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
    $db_2 = GetValue("data_cabang","db_2","vendor='$row[vendor]'");
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td align="center"><?php echo  get_tanggal_text($row['tanggal']) ?></td>
		<td><?php echo GetValue("data_pegawai","nama_pegawai","id_pegawai='$row[petugas_flm]'")?></td>
		<td><?php echo "Id Mesin : ".$row[id_atm]."</br>Lokasi : ".GetValue("$db_2.data_mesin","lokasi","id_atm='$row[id_atm]'")."</br>";?></td>
		<td><?php echo $row[vendor]?></td>
		<td><?php echo $row[problem]?></td>
		<td><?php echo $row[start_problem]?></td>
		<td><?php echo $row[jam_mulai]?></td>
		<td><?php echo $row[jam_selesai]?></td>
    <?php
    $sel=preg_replace("/[^0-9]/","",$row[jam_selesai])-preg_replace("/[^0-9]/","",$row[start_problem]);
    $sp=$row[start_problem];
    $js=$row[jam_selesai];

    $menit=menit($js,$sp);

    $sel="$menit";
    ?>
		<td><?php echo $sel?></td>
		<td><a target="_blank" href="<?php echo "../../upload/".$row[file_upload_foto]?>"><?php echo $row[file_upload_foto]?></a></td>
		<td><a target="_blank" href="<?php echo "../../upload/".$row[file_upload_foto_2]?>"><?php echo $row[file_upload_foto_2]?></a></td>
		<td><a target="_blank" href="<?php echo "../../upload/".$row[file_upload_foto_3]?>"><?php echo $row[file_upload_foto_3]?></a></td>
	   <td align="left"><?php echo $row[security]?></td>    
	   <td align="left"><?php echo $row[keterangan]?></td>    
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
    $('#pegawai').select2();
});
</script>                                 
</BODY>                                     
</HTML>                                        
