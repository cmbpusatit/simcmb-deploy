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
header("Content-Disposition: attachment; filename=data_struk_atm_id.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_struk_atm  " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">DATA STRUK ATM </FONT></div></td>  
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
            <th>TANGGAL</th>
            <th>TYPE FILE</th>
            <th>NAMA FILE</th>
            <th>TXT</th>
            <th>TXT2</th>
            <th>TXT3</th>
            <th>TXT4</th>
            <th>TXT5</th>
            <th>TXT6</th>
            <th>TXT7</th>
            <th>TXT8</th>
            <th>TXT9</th>
            <th>TXT10</th>
            <th>TXT11</th>
            <th>TXT12</th>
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
                        <td><?php echo $row[tanggal]?></td>
                        <td><?php echo $row[type_file]?></td>
                        <td><?php echo $row[nama_file]?></td>
                        <td><?php echo $row[txt]?></td>
                        <td><?php echo $row[txt2]?></td>
                        <td><?php echo $row[txt3]?></td>
                        <td><?php echo $row[txt4]?></td>
                        <td><?php echo $row[txt5]?></td>
                        <td><?php echo $row[txt6]?></td>
                        <td><?php echo $row[txt7]?></td>
                        <td><?php echo $row[txt8]?></td>
                        <td><?php echo $row[txt9]?></td>
                        <td><?php echo $row[txt10]?></td>
                        <td><?php echo $row[txt11]?></td>
                        <td><?php echo $row[txt12]?></td>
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
