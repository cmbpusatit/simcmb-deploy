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

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$tanggal_isi ="";   
if (isset($_REQUEST["tanggal_isi"]))   
  $tanggal_isi=$_REQUEST["tanggal_isi"];   

$tanggal_return ="";   
if (isset($_REQUEST["tanggal_return"]))   
  $tanggal_return=$_REQUEST["tanggal_return"];   

$jumlah_return ="";   
if (isset($_REQUEST["jumlah_return"]))   
  $jumlah_return=$_REQUEST["jumlah_return"];   

$bill_count ="";   
if (isset($_REQUEST["bill_count"]))   
  $bill_count=$_REQUEST["bill_count"];   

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
header("Content-Disposition: attachment; filename=rbc_return_bc_template_".$tanggal_isi.".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM rbc_return_bc limit 10";   
    $sql="SELECT b.id, a.cabang, a.id_atm id_atm, a.lokasi lokasi, a.denom denom, a.tanggal_ej tanggal_isi, a.tanggal_ej tanggal_return, 
b.jumlah_return, b.bill_count, b.remark, b.created_by, b.created_date, b.updated_by, b.updated_date
from data_struk_atm_ej_recon a
LEFT OUTER JOIN rbc_return_bc b 
	ON (a.id_atm=b.id_atm AND a.tanggal_ej=b.tanggal_isi AND a.denom=b.denom)
 WHERE a.tanggal_ej='$tanggal_isi' and length(a.id_atm) > 6
 ORDER BY a.cabang, a.id_atm";
	
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM rbc_return_bc limit 10 " ;    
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
    <td colspan="9"></td>  
    </tr>  
<tr bgcolor=yellow>  
    <td colspan="9"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE RBC RETURN BC </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="9"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td><table border="1" id="table" class="tab" bordercolor="#000000">  
    <tr HEIGHT="30" BGCOLOR="#808080">   
            <th>NO</th>
            <th>ID ATM</th>
            <th>DENOM</th>
            <th>TANGGAL ISI</th>
            <th>TANGGAL RETURN</th>
            <th>JUMLAH RETURN</th>
            <th>BILL COUNT</th>
            <th>CABANG</th>
			<th>LOKASI</th>

                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[denom]?></td>
                        <td>$<?php echo $row[tanggal_isi]?></td>
                        <td bgcolor=yellow>$<?php echo $row[tanggal_return]?></td>
                        <td bgcolor=yellow><?php echo $row[jumlah_return]?></td>
                        <td bgcolor=yellow><?php echo $row[bill_count]?></td>
                        <td><?php echo $row[cabang]?></td>
                        <td><?php echo $row[lokasi]?></td>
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
