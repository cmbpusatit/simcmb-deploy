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

$tanggal ="";   
if (isset($_REQUEST["tanggal"]))   
  $tanggal=$_REQUEST["tanggal"];   

$type_file ="";   
if (isset($_REQUEST["type_file"]))   
  $type_file=$_REQUEST["type_file"];   

$nama_file ="";   
if (isset($_REQUEST["nama_file"]))   
  $nama_file=$_REQUEST["nama_file"];   

$txt ="";   
if (isset($_REQUEST["txt"]))   
  $txt=$_REQUEST["txt"];   

$txt2 ="";   
if (isset($_REQUEST["txt2"]))   
  $txt2=$_REQUEST["txt2"];   

$txt3 ="";   
if (isset($_REQUEST["txt3"]))   
  $txt3=$_REQUEST["txt3"];   

$txt4 ="";   
if (isset($_REQUEST["txt4"]))   
  $txt4=$_REQUEST["txt4"];   

$txt5 ="";   
if (isset($_REQUEST["txt5"]))   
  $txt5=$_REQUEST["txt5"];   

$txt6 ="";   
if (isset($_REQUEST["txt6"]))   
  $txt6=$_REQUEST["txt6"];   

$txt7 ="";   
if (isset($_REQUEST["txt7"]))   
  $txt7=$_REQUEST["txt7"];   

$txt8 ="";   
if (isset($_REQUEST["txt8"]))   
  $txt8=$_REQUEST["txt8"];   

$txt9 ="";   
if (isset($_REQUEST["txt9"]))   
  $txt9=$_REQUEST["txt9"];   

$txt10 ="";   
if (isset($_REQUEST["txt10"]))   
  $txt10=$_REQUEST["txt10"];   

$txt11 ="";   
if (isset($_REQUEST["txt11"]))   
  $txt11=$_REQUEST["txt11"];   

$txt12 ="";   
if (isset($_REQUEST["txt12"]))   
  $txt12=$_REQUEST["txt12"];   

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
header("Content-Disposition: attachment; filename=data_struk_atm_template_20190408144902.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_struk_atm limit 10 " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE DATA STRUK ATM </FONT></div></td>  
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
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=0;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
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
