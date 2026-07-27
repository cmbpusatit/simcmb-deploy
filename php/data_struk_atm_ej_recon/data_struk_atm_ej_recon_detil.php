<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$id_proses ="";   
if (isset($_REQUEST["id_proses"]))   
  $id_proses=$_REQUEST["id_proses"];   
OpenDb();    
$sql ="select * from data_struk_atm_ej_recon where id_proses = '$id_proses'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{    
?>    
<html >    
<head>    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">    
<title>Detail DATA STRUK ATM EJ RECON</title> 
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
        <font size="3" face="Verdana, Arial, Helvetica, sans-serif" style="background-color:#ffcc66"></font><font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>DATA STRUK ATM EJ RECON </strong></font>    
        <hr width="300" style="line-height:1px; border-style:dashed" align="center" />        </td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">1.</td>    
      <td width="20%">ID PROSES</td>    
      <td height="*" >:<?php echo $row["id_proses"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">2.</td>    
      <td width="20%">CABANG</td>    
      <td height="*" >:<?php echo $row["cabang"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">3.</td>    
      <td width="20%">ID ATM</td>    
      <td height="*" >:<?php echo $row["id_atm"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">4.</td>    
      <td width="20%">DENOM</td>    
      <td height="*" >:<?php echo $row["denom"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">5.</td>    
      <td width="20%">LOKASI</td>    
      <td height="*" >:<?php echo $row["lokasi"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">6.</td>    
      <td width="20%">TANGGAL EJ</td>    
      <td height="*" >:<?php echo $row["tanggal_ej"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">7.</td>    
      <td width="20%">PENGISIAN WAKTU</td>    
      <td height="*" >:<?php echo $row["pengisian_waktu"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">8.</td>    
      <td width="20%">PENGISIAN NOMINAL</td>    
      <td height="*" >:<?php echo $row["pengisian_nominal"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">9.</td>    
      <td width="20%">RETURN TANGGAL</td>    
      <td height="*" >:<?php echo $row["return_tanggal"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">10.</td>    
      <td width="20%">RETURN NOMINAL</td>    
      <td height="*" >:<?php echo $row["return_nominal"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">11.</td>    
      <td width="20%">REMAINING BC</td>    
      <td height="*" >:<?php echo $row["remaining_bc"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">12.</td>    
      <td width="20%">REMAINING EJ</td>    
      <td height="*" >:<?php echo $row["remaining_ej"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">13.</td>    
      <td width="20%">SELISIH FISIK BC</td>    
      <td height="*" >:<?php echo $row["selisih_fisik_bc"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">14.</td>    
      <td width="20%">SELISIH FISIK EJ</td>    
      <td height="*" >:<?php echo $row["selisih_fisik_ej"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">15.</td>    
      <td width="20%">PENARIKAN START</td>    
      <td height="*" >:<?php echo $row["penarikan_start"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">16.</td>    
      <td width="20%">PENARIKAN END</td>    
      <td height="*" >:<?php echo $row["penarikan_end"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">17.</td>    
      <td width="20%">PENARIKAN NOMINAL</td>    
      <td height="*" >:<?php echo $row["penarikan_nominal"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">18.</td>    
      <td width="20%">REMARK</td>    
      <td height="*" >:<?php echo $row["remark"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">19.</td>    
      <td width="20%">CREATED BY</td>    
      <td height="*" >:<?php echo $row["created_by"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">20.</td>    
      <td width="20%">CREATED DATE</td>    
      <td height="*" >:<?php echo $row["created_date"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">21.</td>    
      <td width="20%">UPDATED BY</td>    
      <td height="*" >:<?php echo $row["updated_by"]?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">22.</td>    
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
