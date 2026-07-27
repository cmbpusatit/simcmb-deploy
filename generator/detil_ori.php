<?
$isi = '<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
';
    
$isi.='$'.$key.' ="";   
if (isset($_REQUEST["'.$key.'"]))   
  $'.$key.'=$_REQUEST["'.$key.'"];   
  $'.$key.' = fn_decrypt($'.$key.');
';
    
$isi.='OpenDb();    
$sql ="select * from '.$nama_table.' where '.$key.' = \'$'.$key.'\'";    
$result =QueryDb($sql);    
while ($row = @mysql_fetch_array($result))    
{    
?>    
<html >    
<head>    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">    
<title>Detail '.str_replace("_"," ",strtoupper($nama_table)).'</title> 
<script language="javascript" src="../../script/script/tables.js"></script>    
<script language="javascript" src="../../script/script/tools.js"></script>    
</head>    
<body>    
<table width="100%">     
    <tr>    
    <td COLSPAN=2 align="right">    
        <a href="#" onclick="window.close();"><img src="../../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>    
  </tr>    
</table>    
<br />    
<table border="0" width="100%" align="left">    
<tr>    
  <td valign="top">    
  <table border="0" class="tab" id="table"  cellpadding="0" style="border-collapse:collapse" cellspacing="0" width="100%">    
  <tr height="30">    
      <td colspan="6" align="center" bgcolor="#FFFFFF">    
        <font size="3" face="Verdana, Arial, Helvetica, sans-serif" style="background-color:#ffcc66"></font><font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>'.str_replace("_"," ",strtoupper($nama_table)).' </strong></font>    
        <hr width="300" style="line-height:1px; border-style:dashed" align="center" />        </td>    
  </tr>    
';

for($ke=1;$ke<=$no;$ke++)
{
if (strlen($combo_table[$ke]) > 5)	
{
$isi.='  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">'.$ke.'.</td>    
      <td width="20%">'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</td>    
      <td height="*" >:<?=GetValue("'.$combo_table[$ke].'","'.$combo_kolom[$ke].'","'.$combo_kolom[$ke].'=\'$row['.$nama_kolom[$ke].']\'")?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
';
}
elseif ($data_type[$ke]== "int")					
{
$isi.='  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">'.$ke.'.</td>    
      <td width="20%">'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</td>    
      <td height="*" >:<?=number_format($row["'.$nama_kolom[$ke].'"])?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
';
}
elseif ($comment[$ke]== "file")
{
$isi.='  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">'.$ke.'.</td>    
      <td width="20%">'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</td>    
      <td height="*" >:<img src="../../upload/<?=$row['.$nama_kolom[$ke].']?>" height=70 width=70 border="0" /></td> 
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
';
}
else
{
$isi.='  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">'.$ke.'.</td>    
      <td width="20%">'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</td>    
      <td height="*" >:<?=$row["'.$nama_kolom[$ke].'"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
';
}

}  

$isi.='  <tr height=30>    
      <td bgcolor="#FFFFFF" ></td><td bgcolor="#FFFFFF" ></td><td bgcolor="#FFFFFF" ></td><td bgcolor="#FFFFFF" ></td>          
    </tr>    
  </table>    
  <script language="JavaScript">    
      Tables("table", 0, 0);    
  </script>    
    </td>    
</tr>    
</table>    
<br /><br />    
<!--<table>-->    
</td></tr>    
</table>    
</body>    
</html>    
<?}?>    
';
$file = "output/".$nama_table."/".$nama_table."_detil_ori.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>