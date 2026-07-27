<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/include/getheader.php");     
$s_user = $_SESSION[login];  
OpenDb();   
$id_pegawai ="";   
if (isset($_REQUEST["id_pegawai"]))   
  $id_pegawai=$_REQUEST["id_pegawai"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=data_pegawai_v_id_pegawai.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_pegawai_v";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_pegawai_v  " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">DATA PEGAWAI V </FONT></div></td>  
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
            <th>ID PEGAWAI</th>
            <th>NAMA PEGAWAI</th>
            <th>NIK</th>
            <th>NO KTP</th>
            <th>JABATAN</th>
            <th>KELAMIN</th>
            <th>Keterangan</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?php echo $no++?></td>
                        <td><?php echo $row[id_pegawai]?></td>
                        <td><?php echo $row[nama_pegawai]?></td>
                        <td><?php echo $row[nik]?></td>
                        <td><?php echo $row[no_ktp]?></td>
						<td><?php echo GetValue("data_unit_kerja_pusat","nama_unit_kerja","unit_kerja='$row[jabatan]'"); ?></td>
                        <td><?php echo $row[kelamin]?></td>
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
