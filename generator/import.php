<?
$isi = '<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "'.$nama_table.'";
$g_nama_applikasi 	= "'.$nama_db.'";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
';
   
for($ke=1;$ke<=$no;$ke++)
{
$isi .= '
$'.$nama_kolom[$ke].' ="";   
if (isset($_REQUEST["'.$nama_kolom[$ke].'"]))   
  $'.$nama_kolom[$ke].'=$_REQUEST["'.$nama_kolom[$ke].'"];   
'; 
}


$isi.='
?>
<body onload="document.getElementById(\''.$key.'\').focus()">    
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
<form method="post" enctype="multipart/form-data" action="'.$nama_table.'_import_proses.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UPLOAD DATA '.str_replace("_"," ",strtoupper($nama_table)).'</h1>
    </td >
    </tr >    
    <tr >    
    <td >
 
Silakan Pilih File Excel: <input name="userfile" type="file">
<input name="upload" type="submit" value="Upload">
';

for($ke=1;$ke<=$no;$ke++)
{
$isi.='<input type=hidden id='.$nama_kolom[$ke].' name='.$nama_kolom[$ke].' value="<?=$'.$nama_kolom[$ke].'?>">
';
}

$isi.='  </TD>
    <tr >    
    <td >
<br><a href="'.$nama_table.'_excel_template.php">Download Template</a>  
    </td >
    </tr >    
</TR>
</table>
</form>
</TD>
</TR>  
<!--End Content -->  
<script language=\'JavaScript\'>    
      Tables(\'table\', 1, 0);    
</script>    
    <?  if ($page==0){     
    $disback="style=\'visibility:hidden;\'";    
    $disnext="style=\'visibility:visible;\'";    
    }    
    if ($page<$total & $page>0){    
    $disback="style=\'visibility:visible;\'";    
    $disnext="style=\'visibility:visible;\'";    
    }    
    if ($page==$total-1 & $page>0){    
    $disback="style=\'visibility:visible;\'";    
    $disnext="style=\'visibility:hidden;\'";    
    }    
    if ($page==$total-1 & $page==0){    
    $disback="style=\'visibility:hidden;\'";    
    $disnext="style=\'visibility:hidden;\'";    
    }    
  ?>    
</TABLE>
</BODY>
</HTML>

';
$file = "output/".$nama_table."/".$nama_table."_import.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>