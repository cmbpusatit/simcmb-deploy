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
$g_title  			= "data_mesin_all";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$limit_amount ="";   
if (isset($_REQUEST["limit_amount"]))   
  $limit_amount=$_REQUEST["limit_amount"];   

$rv_cassette_1 ="";   
if (isset($_REQUEST["rv_cassette_1"]))   
  $rv_cassette_1=$_REQUEST["rv_cassette_1"];   

$rv_cassette_2 ="";   
if (isset($_REQUEST["rv_cassette_2"]))   
  $rv_cassette_2=$_REQUEST["rv_cassette_2"];   

$rv_cassette_3 ="";   
if (isset($_REQUEST["rv_cassette_3"]))   
  $rv_cassette_3=$_REQUEST["rv_cassette_3"];   

$rv_cassette_4 ="";   
if (isset($_REQUEST["rv_cassette_4"]))   
  $rv_cassette_4=$_REQUEST["rv_cassette_4"];   

$kunci_atm ="";   
if (isset($_REQUEST["kunci_atm"]))   
  $kunci_atm=$_REQUEST["kunci_atm"];   

$kartu_admin ="";   
if (isset($_REQUEST["kartu_admin"]))   
  $kartu_admin=$_REQUEST["kartu_admin"];   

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
<body onload="document.getElementById('id').focus()">    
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
<form method="post" enctype="multipart/form-data" action="data_mesin_all_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA DATA MESIN ALL</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=cabang name=cabang value="<?php echo $cabang?>">
<input type=hidden id=id name=id value="<?php echo $id?>">
<input type=hidden id=id_atm name=id_atm value="<?php echo $id_atm?>">
<input type=hidden id=denom name=denom value="<?php echo $denom?>">
<input type=hidden id=lokasi name=lokasi value="<?php echo $lokasi?>">
<input type=hidden id=limit_amount name=limit_amount value="<?php echo $limit_amount?>">
<input type=hidden id=rv_cassette_1 name=rv_cassette_1 value="<?php echo $rv_cassette_1?>">
<input type=hidden id=rv_cassette_2 name=rv_cassette_2 value="<?php echo $rv_cassette_2?>">
<input type=hidden id=rv_cassette_3 name=rv_cassette_3 value="<?php echo $rv_cassette_3?>">
<input type=hidden id=rv_cassette_4 name=rv_cassette_4 value="<?php echo $rv_cassette_4?>">
<input type=hidden id=kunci_atm name=kunci_atm value="<?php echo $kunci_atm?>">
<input type=hidden id=kartu_admin name=kartu_admin value="<?php echo $kartu_admin?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="data_mesin_all_excel_template.php">Download Template</a>  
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

