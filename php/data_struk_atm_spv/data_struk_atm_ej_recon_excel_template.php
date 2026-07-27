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

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$denom ="";   
if (isset($_REQUEST["denom"]))   
  $denom=$_REQUEST["denom"];   

$lokasi ="";   
if (isset($_REQUEST["lokasi"]))   
  $lokasi=$_REQUEST["lokasi"];   

$tanggal_ej ="";   
if (isset($_REQUEST["tanggal_ej"]))   
  $tanggal_ej=$_REQUEST["tanggal_ej"];   

$pengisian_waktu ="";   
if (isset($_REQUEST["pengisian_waktu"]))   
  $pengisian_waktu=$_REQUEST["pengisian_waktu"];   

$pengisian_nominal ="";   
if (isset($_REQUEST["pengisian_nominal"]))   
  $pengisian_nominal=$_REQUEST["pengisian_nominal"];   

$return_tanggal ="";   
if (isset($_REQUEST["return_tanggal"]))   
  $return_tanggal=$_REQUEST["return_tanggal"];   

$return_nominal ="";   
if (isset($_REQUEST["return_nominal"]))   
  $return_nominal=$_REQUEST["return_nominal"];   

$remaining_bc ="";   
if (isset($_REQUEST["remaining_bc"]))   
  $remaining_bc=$_REQUEST["remaining_bc"];   

$remaining_ej ="";   
if (isset($_REQUEST["remaining_ej"]))   
  $remaining_ej=$_REQUEST["remaining_ej"];   

$selisih_fisik_bc ="";   
if (isset($_REQUEST["selisih_fisik_bc"]))   
  $selisih_fisik_bc=$_REQUEST["selisih_fisik_bc"];   

$selisih_fisik_ej ="";   
if (isset($_REQUEST["selisih_fisik_ej"]))   
  $selisih_fisik_ej=$_REQUEST["selisih_fisik_ej"];   

$penarikan_start ="";   
if (isset($_REQUEST["penarikan_start"]))   
  $penarikan_start=$_REQUEST["penarikan_start"];   

$penarikan_end ="";   
if (isset($_REQUEST["penarikan_end"]))   
  $penarikan_end=$_REQUEST["penarikan_end"];   

$penarikan_nominal ="";   
if (isset($_REQUEST["penarikan_nominal"]))   
  $penarikan_nominal=$_REQUEST["penarikan_nominal"];   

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
header("Content-Disposition: attachment; filename=data_struk_atm_ej_recon_template_20191222230202.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM data_struk_atm_ej_recon limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM data_struk_atm_ej_recon limit 10 " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE DATA STRUK ATM EJ RECON </FONT></div></td>  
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
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=0;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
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
