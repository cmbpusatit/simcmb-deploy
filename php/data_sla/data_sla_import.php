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
$g_title  			= "data_sla";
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
$p_tanggal =date('Y-m-d',strtotime($tahun."-".$bulan."-".$hari));   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];     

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
<form method="post" enctype="multipart/form-data" action="data_sla_import_proses_2.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA SLA</h1>
    </td >
    </tr >    
    <tr >    
    <td >
    <b>== Panduan Upload Data SLA ==</b><br>
<p>1. Download Template File Excel <a href="TEMPLATE_DATA_SLA.xlsx">Disini</a><br>
2. Copy Paste Hasil Tarikan Data Dari Bank Mandiri Ke Template File Excel Yang Sudah Didownload<br>
3. Upload File Yang Sudah Melalui Point No.2 Ke Menu Ini</p>
<strong><p style="font-size:14px"><b style="color:red">*</b>Note : Point Diatas Dilakukan Agar Data Terupload Dengan Benar / Tidak Berantakan</p></strong>
<hr>
Silakan Pilih Tanggal Data : <input name="p_tanggal" type="date" required="" value="<?=$p_tanggal?>"/><br><br>
Silakan Pilih File : <input name="userfile" type="file"/>
<input name="upload" type="submit" value="Upload">
<input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />  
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

