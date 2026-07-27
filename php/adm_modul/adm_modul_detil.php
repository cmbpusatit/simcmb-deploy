<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$modul ="";   
if (isset($_REQUEST["modul"]))   
  $modul=$_REQUEST["modul"];   

$system ="cmb_admin.adm_modul_cabang";   
if (isset($_REQUEST["system"]))   
  $system=$_REQUEST["system"];

OpenDb();    
$sql ="select * from $system where modul = '$modul'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{    
?>    
<html >    
<head>    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">    
<title>Detail ADM MODUL</title> 
<script language="javascript" src="../../script/script/tables.js"></script>    
<script language="javascript" src="../../script/script/tools.js"></script>    
</head>    
<body>    
<table width="100%">     
    <tr>    
    <td COLSPAN=2 align="right">    
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>    
  </tr>    
</table>    
<br />    
<table border="0" width="100%" align="left">    
<tr>    
  <td valign="top">    
  <table border="0" class="tab" id="table"  cellpadding="0" style="border-collapse:collapse" cellspacing="0" width="100%">    
  <tr height="30">    
      <td colspan="6" align="center" bgcolor="#FFFFFF">    
        <font size="3" face="Verdana, Arial, Helvetica, sans-serif" style="background-color:#ffcc66"></font><font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>ADM MODUL </strong></font>    
        <hr width="300" style="line-height:1px; border-style:dashed" align="center" />        </td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">1.</td>    
      <td width="20%">MODUL</td>    
      <td height="*" >:<?php echo $row["modul"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">2.</td>    
      <td width="20%">NAMA MODUL</td>    
      <td height="*" >:<?php echo $row["nama_modul"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">3.</td>    
      <td width="20%">URL MODUL</td>    
      <td height="*" >:<?php echo $row["url_modul"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">4.</td>    
      <td width="20%">IMAGE</td>    
      <td height="*" >:<?php echo $row["image"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">5.</td>    
      <td width="20%">URUT</td>    
      <td height="*" >:<?php echo number_format($row["urut"]); ?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">6.</td>    
      <td width="20%">REMARK</td>    
      <td height="*" >:<?php echo $row["remark"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">7.</td>    
      <td width="20%">CREATED BY</td>    
      <td height="*" >:<?php echo $row["created_by"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">8.</td>    
      <td width="20%">CREATED DATE</td>    
      <td height="*" >:<?php echo $row["created_date"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">9.</td>    
      <td width="20%">UPDATED BY</td>    
      <td height="*" >:<?php echo $row["updated_by"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">10.</td>    
      <td width="20%">UPDATED DATE</td>    
      <td height="*" >:<?php echo $row["updated_date"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height=30>    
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
<?php  }?>    
