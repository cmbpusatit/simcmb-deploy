<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "rbc_return_bc";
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

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$tanggal_isi ="";   
if (isset($_REQUEST["tanggal_isi"]))   
  $tanggal_isi=$_REQUEST["tanggal_isi"];   

$tanggal_return ="";   
if (isset($_REQUEST["tanggal_return"]))   
  $tanggal_return=$_REQUEST["tanggal_return"];   

$jumlah_return ="";   
if (isset($_REQUEST["jumlah_return"]))   
  $jumlah_return=$_REQUEST["jumlah_return"];   

$bill_count ="";   
if (isset($_REQUEST["bill_count"]))   
  $bill_count=$_REQUEST["bill_count"];   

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
<form method="post" enctype="multipart/form-data" action="rbc_return_bc_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA RBC RETURN BC</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
<input type=hidden id=id name=id value="<?=$id?>">
<input type=hidden id=id_atm name=id_atm value="<?=$id_atm?>">
<input type=hidden id=lokasi name=lokasi value="<?=$lokasi?>">
<input type=hidden id=denom name=denom value="<?=$denom?>">
<input type=hidden id=tanggal_isi name=tanggal_isi value="<?=$tanggal_isi?>">
<input type=hidden id=tanggal_return name=tanggal_return value="<?=$tanggal_return?>">
<input type=hidden id=jumlah_return name=jumlah_return value="<?=$jumlah_return?>">
<input type=hidden id=bill_count name=bill_count value="<?=$bill_count?>">
<input type=hidden id=remark name=remark value="<?=$remark?>">
<input type=hidden id=created_by name=created_by value="<?=$created_by?>">
<input type=hidden id=created_date name=created_date value="<?=$created_date?>">
<input type=hidden id=updated_by name=updated_by value="<?=$updated_by?>">
<input type=hidden id=updated_date name=updated_date value="<?=$updated_date?>">
  </TD>
    <tr >    
    <td >
<br><a href="rbc_return_bc_excel_template.php">Download Template</a>  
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
    <?  if ($page==0){     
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

