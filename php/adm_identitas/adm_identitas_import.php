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
$g_title  			= "adm_identitas";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$nama ="";   
if (isset($_REQUEST["nama"]))   
  $nama=$_REQUEST["nama"];   

$alamat ="";   
if (isset($_REQUEST["alamat"]))   
  $alamat=$_REQUEST["alamat"];   

$telp ="";   
if (isset($_REQUEST["telp"]))   
  $telp=$_REQUEST["telp"];   

$fax ="";   
if (isset($_REQUEST["fax"]))   
  $fax=$_REQUEST["fax"];   

$situs ="";   
if (isset($_REQUEST["situs"]))   
  $situs=$_REQUEST["situs"];   

$email ="";   
if (isset($_REQUEST["email"]))   
  $email=$_REQUEST["email"];   

$logo ="";   
if (isset($_REQUEST["logo"]))   
  $logo=$_REQUEST["logo"];   

$builddate ="";   
if (isset($_REQUEST["builddate"]))   
  $builddate=$_REQUEST["builddate"];   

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
<body onload="document.getElementById('nama').focus()">    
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
<form method="post" enctype="multipart/form-data" action="adm_identitas_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA ADM IDENTITAS</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=nama name=nama value="<?php echo $nama?>">
<input type=hidden id=alamat name=alamat value="<?php echo $alamat?>">
<input type=hidden id=telp name=telp value="<?php echo $telp?>">
<input type=hidden id=fax name=fax value="<?php echo $fax?>">
<input type=hidden id=situs name=situs value="<?php echo $situs?>">
<input type=hidden id=email name=email value="<?php echo $email?>">
<input type=hidden id=logo name=logo value="<?php echo $logo?>">
<input type=hidden id=builddate name=builddate value="<?php echo $builddate?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="adm_identitas_excel_template.php">Download Template</a>  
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

