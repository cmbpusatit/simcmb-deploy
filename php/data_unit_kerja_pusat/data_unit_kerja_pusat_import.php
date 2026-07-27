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
$g_title  			= "data_unit_kerja_pusat";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$unit_kerja ="";   
if (isset($_REQUEST["unit_kerja"]))   
  $unit_kerja=$_REQUEST["unit_kerja"];   

$nama_unit_kerja ="";   
if (isset($_REQUEST["nama_unit_kerja"]))   
  $nama_unit_kerja=$_REQUEST["nama_unit_kerja"];   

$kepala_unit ="";   
if (isset($_REQUEST["kepala_unit"]))   
  $kepala_unit=$_REQUEST["kepala_unit"];   

$telp_unit ="";   
if (isset($_REQUEST["telp_unit"]))   
  $telp_unit=$_REQUEST["telp_unit"];   

$email_unit ="";   
if (isset($_REQUEST["email_unit"]))   
  $email_unit=$_REQUEST["email_unit"];   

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
<body onload="document.getElementById('unit_kerja').focus()">    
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
<form method="post" enctype="multipart/form-data" action="data_unit_kerja_pusat_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA DATA UNIT KERJA</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=unit_kerja name=unit_kerja value="<?php echo $unit_kerja?>">
<input type=hidden id=nama_unit_kerja name=nama_unit_kerja value="<?php echo $nama_unit_kerja?>">
<input type=hidden id=kepala_unit name=kepala_unit value="<?php echo $kepala_unit?>">
<input type=hidden id=telp_unit name=telp_unit value="<?php echo $telp_unit?>">
<input type=hidden id=email_unit name=email_unit value="<?php echo $email_unit?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="data_unit_kerja_pusat_excel_template.php">Download Template</a>  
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

