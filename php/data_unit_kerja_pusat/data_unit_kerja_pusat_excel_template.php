<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/include/getheader.php");     
$s_user = $_SESSION[login];  
OpenDb();   

$unit_kerja ="";   
if (isset($_REQUEST["unit_kerja"]))   
  $unit_kerja=$_REQUEST["unit_kerja"];   

$nama_unit_kerja ="";   
if (isset($_REQUEST["nama_unit_kerja"]))   
  $nama_unit_kerja=$_REQUEST["nama_unit_kerja"];   

$kepala_unit ="";   
if (isset($_REQUEST["kepala_unit"]))   
  $kepala_unit=$_REQUEST["kepala_unit"];   

$telp_unit ="";   
if (isset($_REQUEST["telp_unit"]))   
  $telp_unit=$_REQUEST["telp_unit"];   

$email_unit ="";   
if (isset($_REQUEST["email_unit"]))   
  $email_unit=$_REQUEST["email_unit"];   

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
header("Content-Disposition: attachment; filename=data_unit_kerja_pusat_template_20190221071836.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_unit_kerja_pusat limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_unit_kerja_pusat limit 10 " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE DATA UNIT KERJA </FONT></div></td>  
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
            <th>UNIT KERJA</th>
            <th>NAMA UNIT KERJA</th>
            <th>KEPALA UNIT</th>
            <th>TELP UNIT</th>
            <th>EMAIL UNIT</th>
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=0;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
                        <td><?php echo $row[unit_kerja]?></td>
                        <td><?php echo $row[nama_unit_kerja]?></td>
                        <td><?php echo $row[kepala_unit]?></td>
                        <td><?php echo $row[telp_unit]?></td>
                        <td><?php echo $row[email_unit]?></td>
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
