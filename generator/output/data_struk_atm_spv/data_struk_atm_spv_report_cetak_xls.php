<?  
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/include/getheader.php");     
$s_user = $_SESSION[login];  
OpenDb();   
$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=data_struk_atm_spv_id.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm_spv";   
$result=QueryDb($sql);  
$sql_tot = "SELECT * FROM data_struk_atm_spv  " ;    
$result_tot = QueryDb($sql_tot);    


?>  
<html>  
<head>  
<title>  
Adm_Role
</title>  
<style type="text/css">  
<!--  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}  
-->  
</style>  
</head>  
<body>  
<table width="900" border="0">  
  <tr>  
    <td>  
<table border="0">  
    <tr HEIGHT="1">  
    <td colspan="6"></td>  
    </tr>  
<tr>  
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">DATA STRUK ATM SPV </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="6"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td><table border="1" id="table" class="tab" bordercolor="#000000">  
    <tr HEIGHT="30" BGCOLOR="#808080">   
	<th>NO</th>
            <th>ID</th>
            <th>ID ATM</th>
            <th>TANGGAL</th>
            <th>WAKTU</th>
            <th>CASSETE</th>
            <th>REJECTED</th>
            <th>REMAINING</th>
            <th>DISPENSED</th>
            <th>TOTAL</th>
            <th>NAMA FILE</th>
            <th>Keterangan</th>
                      </tr>
<?  
$no=1;
if (@mysql_num_rows($result)<>0){  
  while ($row=@mysql_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?=$no++?></td>
                        <td><?=$row[id]?></td>
                        <td><?=$row[id_atm]?></td>
                        <td><?=$row[tanggal]?></td>
                        <td><?=$row[waktu]?></td>
                        <td><?=$row[cassete]?></td>
                        <td><?=$row[rejected]?></td>
                        <td><?=$row[remaining]?></td>
                        <td><?=$row[dispensed]?></td>
                        <td><?=$row[total]?></td>
                        <td><?=$row[nama_file]?></td>
                                         <td><?=$row[remark]?></td>
        </tr>   
  <?  
    $cnt++;  
}  
  ?>  
<?  
}  
CloseDb();  
?>  
</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
