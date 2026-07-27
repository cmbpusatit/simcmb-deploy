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
$g_title  			= "data_cabang";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id_cabang ="";   
if (isset($_REQUEST["id_cabang"]))   
  $id_cabang=$_REQUEST["id_cabang"];   

$nama_cabang ="";   
if (isset($_REQUEST["nama_cabang"]))   
  $nama_cabang=$_REQUEST["nama_cabang"];   

$folder ="";   
if (isset($_REQUEST["folder"]))   
  $folder=$_REQUEST["folder"];   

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

$kepala_cabang ="";   
if (isset($_REQUEST["kepala_cabang"]))   
  $kepala_cabang=$_REQUEST["kepala_cabang"];   

$nik_kepala_cabang ="";   
if (isset($_REQUEST["nik_kepala_cabang"]))   
  $nik_kepala_cabang=$_REQUEST["nik_kepala_cabang"];   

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
<body onload="document.getElementById('id_cabang').focus()">    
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
<form method="post" enctype="multipart/form-data" action="data_cabang_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA DATA CABANG</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=id_cabang name=id_cabang value="<?php echo $id_cabang?>">
<input type=hidden id=nama_cabang name=nama_cabang value="<?php echo $nama_cabang?>">
<input type=hidden id=folder name=folder value="<?php echo $folder?>">
<input type=hidden id=alamat name=alamat value="<?php echo $alamat?>">
<input type=hidden id=telp name=telp value="<?php echo $telp?>">
<input type=hidden id=fax name=fax value="<?php echo $fax?>">
<input type=hidden id=situs name=situs value="<?php echo $situs?>">
<input type=hidden id=email name=email value="<?php echo $email?>">
<input type=hidden id=kepala_cabang name=kepala_cabang value="<?php echo $kepala_cabang?>">
<input type=hidden id=nik_kepala_cabang name=nik_kepala_cabang value="<?php echo $nik_kepala_cabang?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="data_cabang_excel_template.php">Download Template</a>  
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

