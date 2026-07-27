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
$g_title  			= "data_struk_atm_ej_recon";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id_proses ="";   
if (isset($_REQUEST["id_proses"]))   
  $id_proses=$_REQUEST["id_proses"];   

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$tanggal_ej ="";   
if (isset($_REQUEST["tanggal_ej"]))   
  $tanggal_ej=$_REQUEST["tanggal_ej"];   

$pengisian_waktu ="";   
if (isset($_REQUEST["pengisian_waktu"]))   
  $pengisian_waktu=$_REQUEST["pengisian_waktu"];   

$pengisian_nominal ="";   
if (isset($_REQUEST["pengisian_nominal"]))   
  $pengisian_nominal=$_REQUEST["pengisian_nominal"];   

$return_tanggal ="";   
if (isset($_REQUEST["return_tanggal"]))   
  $return_tanggal=$_REQUEST["return_tanggal"];   

$return_nominal ="";   
if (isset($_REQUEST["return_nominal"]))   
  $return_nominal=$_REQUEST["return_nominal"];   

$remaining_bc ="";   
if (isset($_REQUEST["remaining_bc"]))   
  $remaining_bc=$_REQUEST["remaining_bc"];   

$remaining_ej ="";   
if (isset($_REQUEST["remaining_ej"]))   
  $remaining_ej=$_REQUEST["remaining_ej"];   

$selisih_fisik_bc ="";   
if (isset($_REQUEST["selisih_fisik_bc"]))   
  $selisih_fisik_bc=$_REQUEST["selisih_fisik_bc"];   

$selisih_fisik_ej ="";   
if (isset($_REQUEST["selisih_fisik_ej"]))   
  $selisih_fisik_ej=$_REQUEST["selisih_fisik_ej"];   

$penarikan_start ="";   
if (isset($_REQUEST["penarikan_start"]))   
  $penarikan_start=$_REQUEST["penarikan_start"];   

$penarikan_end ="";   
if (isset($_REQUEST["penarikan_end"]))   
  $penarikan_end=$_REQUEST["penarikan_end"];   

$penarikan_nominal ="";   
if (isset($_REQUEST["penarikan_nominal"]))   
  $penarikan_nominal=$_REQUEST["penarikan_nominal"];   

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

?>
<body onload="document.getElementById('id_proses').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<TR height=5>
  <TD colspan=2></TD>
</TR>
<TR height=3 bgcolor=gray>
  <TD colspan=2></TD>
</TR>
<TR height=3 bgcolor=gray>
  <TD colspan=2></TD>
</TR>
<!-- Start Content -->
<TR valign=top>
  <TD colspan=2 width="100%">
<form method="post" enctype="multipart/form-data" action="data_struk_atm_ej_recon_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA DATA STRUK ATM EJ RECON</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=id_proses name=id_proses value="<?php echo $id_proses?>">
<input type=hidden id=cabang name=cabang value="<?php echo $cabang?>">
<input type=hidden id=id_atm name=id_atm value="<?php echo $id_atm?>">
<input type=hidden id=denom name=denom value="<?php echo $denom?>">
<input type=hidden id=lokasi name=lokasi value="<?php echo $lokasi?>">
<input type=hidden id=tanggal_ej name=tanggal_ej value="<?php echo $tanggal_ej?>">
<input type=hidden id=pengisian_waktu name=pengisian_waktu value="<?php echo $pengisian_waktu?>">
<input type=hidden id=pengisian_nominal name=pengisian_nominal value="<?php echo $pengisian_nominal?>">
<input type=hidden id=return_tanggal name=return_tanggal value="<?php echo $return_tanggal?>">
<input type=hidden id=return_nominal name=return_nominal value="<?php echo $return_nominal?>">
<input type=hidden id=remaining_bc name=remaining_bc value="<?php echo $remaining_bc?>">
<input type=hidden id=remaining_ej name=remaining_ej value="<?php echo $remaining_ej?>">
<input type=hidden id=selisih_fisik_bc name=selisih_fisik_bc value="<?php echo $selisih_fisik_bc?>">
<input type=hidden id=selisih_fisik_ej name=selisih_fisik_ej value="<?php echo $selisih_fisik_ej?>">
<input type=hidden id=penarikan_start name=penarikan_start value="<?php echo $penarikan_start?>">
<input type=hidden id=penarikan_end name=penarikan_end value="<?php echo $penarikan_end?>">
<input type=hidden id=penarikan_nominal name=penarikan_nominal value="<?php echo $penarikan_nominal?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="data_struk_atm_ej_recon_excel_template.php">Download Template</a>  
    </td >
    </tr >    
</TR>
</table>
</form>
</TD>
</TR>  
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
</TABLE>
</BODY>
</HTML>

