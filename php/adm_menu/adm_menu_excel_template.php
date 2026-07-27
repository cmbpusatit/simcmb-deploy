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

$kode_menu ="";   
if (isset($_REQUEST["kode_menu"]))   
  $kode_menu=$_REQUEST["kode_menu"];   

$nama_menu ="";   
if (isset($_REQUEST["nama_menu"]))   
  $nama_menu=$_REQUEST["nama_menu"];   

$induk ="";   
if (isset($_REQUEST["induk"]))   
  $induk=$_REQUEST["induk"];   

$modul ="";   
if (isset($_REQUEST["modul"]))   
  $modul=$_REQUEST["modul"];   

$nama_folder ="";   
if (isset($_REQUEST["nama_folder"]))   
  $nama_folder=$_REQUEST["nama_folder"];   

$image ="";   
if (isset($_REQUEST["image"]))   
  $image=$_REQUEST["image"];   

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
header("Content-Disposition: attachment; filename=adm_menu_template_20181209103650.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM adm_menu limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM adm_menu limit 10 " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE ADM MENU </FONT></div></td>  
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
            <th>KODE MENU</th>
            <th>NAMA MENU</th>
            <th>INDUK</th>
            <th>MODUL</th>
            <th>NAMA FOLDER</th>
            <th>IMAGE</th>
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $row[kode_menu]?></td>
                        <td><?php echo $row[nama_menu]?></td>
                        <td><?php echo $row[induk]?></td>
                        <td><?php echo $row[modul]?></td>
                        <td><?php echo $row[nama_folder]?></td>
                        <td><?php echo $row[image]?></td>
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
