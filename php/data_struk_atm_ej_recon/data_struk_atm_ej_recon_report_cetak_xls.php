<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/include/getheader.php");     
$s_user = $_SESSION[login];  
OpenDb();   
$id_proses ="";   
if (isset($_REQUEST["id_proses"]))   
  $id_proses=$_REQUEST["id_proses"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=data_struk_atm_ej_recon_id_proses.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm_ej_recon";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_struk_atm_ej_recon  " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">DATA STRUK ATM EJ RECON </FONT></div></td>  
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
            <th>ID PROSES</th>
            <th>CABANG</th>
            <th>ID ATM</th>
            <th>DENOM</th>
            <th>LOKASI</th>
            <th>TANGGAL EJ</th>
            <th>PENGISIAN WAKTU</th>
            <th>PENGISIAN NOMINAL</th>
            <th>RETURN TANGGAL</th>
            <th>RETURN NOMINAL</th>
            <th>REMAINING BC</th>
            <th>REMAINING EJ</th>
            <th>SELISIH FISIK BC</th>
            <th>SELISIH FISIK EJ</th>
            <th>PENARIKAN START</th>
            <th>PENARIKAN END</th>
            <th>PENARIKAN NOMINAL</th>
            <th>Keterangan</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?php echo $no++?></td>
                        <td><?php echo $row[id_proses]?></td>
                        <td><?php echo $row[cabang]?></td>
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[denom]?></td>
                        <td><?php echo $row[lokasi]?></td>
                        <td><?php echo $row[tanggal_ej]?></td>
                        <td><?php echo $row[pengisian_waktu]?></td>
                        <td><?php echo $row[pengisian_nominal]?></td>
                        <td><?php echo $row[return_tanggal]?></td>
                        <td><?php echo $row[return_nominal]?></td>
                        <td><?php echo $row[remaining_bc]?></td>
                        <td><?php echo $row[remaining_ej]?></td>
                        <td><?php echo $row[selisih_fisik_bc]?></td>
                        <td><?php echo $row[selisih_fisik_ej]?></td>
                        <td><?php echo $row[penarikan_start]?></td>
                        <td><?php echo $row[penarikan_end]?></td>
                        <td><?php echo $row[penarikan_nominal]?></td>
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
