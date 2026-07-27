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

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$tanggal ="";   
if (isset($_REQUEST["tanggal"]))   
  $tanggal=$_REQUEST["tanggal"];   

$waktu ="";   
if (isset($_REQUEST["waktu"]))   
  $waktu=$_REQUEST["waktu"];   

$cassete ="";   
if (isset($_REQUEST["cassete"]))   
  $cassete=$_REQUEST["cassete"];   

$rejected ="";   
if (isset($_REQUEST["rejected"]))   
  $rejected=$_REQUEST["rejected"];   

$remaining ="";   
if (isset($_REQUEST["remaining"]))   
  $remaining=$_REQUEST["remaining"];   

$dispensed ="";   
if (isset($_REQUEST["dispensed"]))   
  $dispensed=$_REQUEST["dispensed"];   

$total ="";   
if (isset($_REQUEST["total"]))   
  $total=$_REQUEST["total"];   

$nama_file ="";   
if (isset($_REQUEST["nama_file"]))   
  $nama_file=$_REQUEST["nama_file"];   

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

   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=data_struk_atm_spv_template_20191114003919.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm_spv limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_struk_atm_spv limit 10 " ;    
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
<tr bgcolor=yellow>  
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE DATA STRUK ATM SPV </FONT></div></td>  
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
            <th>ID ATM</th>
            <th>TANGGAL</th>
            <th>WAKTU</th>
            <th>CASSETE</th>
            <th>REJECTED</th>
            <th>REMAINING</th>
            <th>DISPENSED</th>
            <th>TOTAL</th>
            <th>NAMA FILE</th>
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=0;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[tanggal]?></td>
                        <td><?php echo $row[waktu]?></td>
                        <td><?php echo $row[cassete]?></td>
                        <td><?php echo $row[rejected]?></td>
                        <td><?php echo $row[remaining]?></td>
                        <td><?php echo $row[dispensed]?></td>
                        <td><?php echo $row[total]?></td>
                        <td><?php echo $row[nama_file]?></td>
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
