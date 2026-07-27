<?php    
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
header("Content-Disposition: attachment; filename=adm_config_id.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM adm_config";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM adm_config  " ;    
$result_tot = mysqli_query($koneksi,$sql_tot);    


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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">SB DONASI PROGRESS</FONT></div></td>  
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
            <th>MODUL</th>
            <th>TABEL</th>
            <th>KOLOM</th>
            <th>TABLE COMBO</th>
            <th>KOLOM COMBO VALUE</th>
            <th>KOLOM COMBO VIEW</th>
            <th>KOLOM COMBO WHERE</th>
            <th>FILTER</th>
            <th>Keterangan</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?php echo $no++?></td>
                        <td><?php echo $row[id]?></td>
                        <td><?php echo $row[modul]?></td>
                        <td><?php echo $row[tabel]?></td>
                        <td><?php echo $row[kolom]?></td>
                        <td><?php echo $row[table_combo]?></td>
                        <td><?php echo $row[kolom_combo_value]?></td>
                        <td><?php echo $row[kolom_combo_view]?></td>
                        <td><?php echo $row[kolom_combo_where]?></td>
                        <td><?php echo $row[filter]?></td>
                                         <td><?php echo $row[remark]?></td>
        </tr>   
  <?php    
    $cnt++;  
}  
  ?>  
<?php    
}  
CloseDb();  
?>  
</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
