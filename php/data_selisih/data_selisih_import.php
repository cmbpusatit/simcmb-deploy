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

$tahun=date('Y');
$bulan=date('m');
$hari=date('d')-1;
$p_tanggal =$tahun."-".$bulan."-".$hari;   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"]; 

$p_sheet =0;   
if (isset($_REQUEST["p_sheet"]))   
  $p_sheet=$_REQUEST["p_sheet"]; 

$p_cabang ="JATINEGARA";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"]; 
  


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
<form method="post" enctype="multipart/form-data" action="data_selisih_import_proses_2.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA SELISIH</h1>
    </td >
    </tr >    
    <tr >    
    <td >
<!-- Silakan Pilih Cabang : 
<select name="p_cabang" required="">
 <option value="">--Pilih Cabang--</option>                       
 <?php
 $q="select nama_cabang from database_cabang_2021_v where db_cabang like 'cmb_%' order by nama_cabang asc";
 $sql=$koneksi->query($q);
 while($data=mysqli_fetch_array($sql)){
 ?>
 <option value="<?=$data['nama_cabang']?>" <?php if($p_cabang==$data['nama_cabang']) echo 'selected';?>><?=$data['nama_cabang']?></option>
 <?php
 }
 ?>
</select>&nbsp;&nbsp;
<br><br> -->
<!-- Silakan Pilih Sheet : 
<select name="p_sheet" required="">                       
 <?php
 for($i=0;$i<=13;$i++){
   $ii=$i+1;
 ?>
 <option value="<?=$i?>" <?php if($p_sheet==$i) echo 'selected';?>><?=$ii?></option>
 <?php
 }
 ?>
</select>&nbsp;&nbsp;
<br><br> -->
Silakan Pilih File : <input name="userfile" type="file"/>
<input name="upload" type="submit" value="Upload">
<input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />  
<br></br>
<a href="TEMPLATE_DATA_SELISIH.xls" >Download Template</a>
  </TD>    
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

