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
$g_title  			= "rpt_rekap_penggunaan_v";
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

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$realisasi_tanggal ="";   
if (isset($_REQUEST["realisasi_tanggal"]))   
  $realisasi_tanggal=$_REQUEST["realisasi_tanggal"];   

$scheduler ="";   
if (isset($_REQUEST["scheduler"]))   
  $scheduler=$_REQUEST["scheduler"];   

$pengisian_cpc ="";   
if (isset($_REQUEST["pengisian_cpc"]))   
  $pengisian_cpc=$_REQUEST["pengisian_cpc"];   

$cr ="";   
if (isset($_REQUEST["cr"]))   
  $cr=$_REQUEST["cr"];   

$penyerahan_kuncen ="";   
if (isset($_REQUEST["penyerahan_kuncen"]))   
  $penyerahan_kuncen=$_REQUEST["penyerahan_kuncen"];   

$pengembalian_kuncen ="";   
if (isset($_REQUEST["pengembalian_kuncen"]))   
  $pengembalian_kuncen=$_REQUEST["pengembalian_kuncen"];   

$return_cpc ="";   
if (isset($_REQUEST["return_cpc"]))   
  $return_cpc=$_REQUEST["return_cpc"];   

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
<form method="post" enctype="multipart/form-data" action="rpt_rekap_penggunaan_v_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA RPT REKAP PENGGUNAAN V</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=id name=id value="<?php echo $id?>">
<input type=hidden id=cabang name=cabang value="<?php echo $cabang?>">
<input type=hidden id=realisasi_tanggal name=realisasi_tanggal value="<?php echo $realisasi_tanggal?>">
<input type=hidden id=scheduler name=scheduler value="<?php echo $scheduler?>">
<input type=hidden id=pengisian_cpc name=pengisian_cpc value="<?php echo $pengisian_cpc?>">
<input type=hidden id=cr name=cr value="<?php echo $cr?>">
<input type=hidden id=penyerahan_kuncen name=penyerahan_kuncen value="<?php echo $penyerahan_kuncen?>">
<input type=hidden id=pengembalian_kuncen name=pengembalian_kuncen value="<?php echo $pengembalian_kuncen?>">
<input type=hidden id=return_cpc name=return_cpc value="<?php echo $return_cpc?>">
<input type=hidden id=remark name=remark value="<?php echo $remark?>">
<input type=hidden id=created_by name=created_by value="<?php echo $created_by?>">
<input type=hidden id=created_date name=created_date value="<?php echo $created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="rpt_rekap_penggunaan_v_excel_template.php">Download Template</a>  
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

