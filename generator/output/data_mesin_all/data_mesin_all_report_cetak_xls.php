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
header("Content-Disposition: attachment; filename=data_mesin_all_id.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_mesin_all";   
$result=QueryDb($sql);  
$sql_tot = "SELECT * FROM data_mesin_all  " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">DATA MESIN ALL </FONT></div></td>  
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
            <th>CABANG</th>
            <th>ID</th>
            <th>ID ATM</th>
            <th>DENOM</th>
            <th>LOKASI</th>
            <th>LIMIT AMOUNT</th>
            <th>RV CASSETTE 1</th>
            <th>RV CASSETTE 2</th>
            <th>RV CASSETTE 3</th>
            <th>RV CASSETTE 4</th>
            <th>KUNCI ATM</th>
            <th>KARTU ADMIN</th>
            <th>Keterangan</th>
                      </tr>
<?  
$no=1;
if (@mysql_num_rows($result)<>0){  
  while ($row=@mysql_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?=$no++?></td>
						<td><?=GetValue("data_cabang","nama_cabang","db='$row[cabang]'")?></td>
                        <td><?=$row[id]?></td>
                        <td><?=$row[id_atm]?></td>
                        <td><?=$row[denom]?></td>
                        <td><?=$row[lokasi]?></td>
                        <td><?=$row[limit_amount]?></td>
                        <td><?=$row[rv_cassette_1]?></td>
                        <td><?=$row[rv_cassette_2]?></td>
                        <td><?=$row[rv_cassette_3]?></td>
                        <td><?=$row[rv_cassette_4]?></td>
                        <td><?=$row[kunci_atm]?></td>
                        <td><?=$row[kartu_admin]?></td>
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
