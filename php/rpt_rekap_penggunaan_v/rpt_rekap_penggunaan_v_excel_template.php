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

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$realisasi_tanggal ="";   
if (isset($_REQUEST["realisasi_tanggal"]))   
  $realisasi_tanggal=$_REQUEST["realisasi_tanggal"];   

$scheduler ="";   
if (isset($_REQUEST["scheduler"]))   
  $scheduler=$_REQUEST["scheduler"];   

$pengisian_cpc ="";   
if (isset($_REQUEST["pengisian_cpc"]))   
  $pengisian_cpc=$_REQUEST["pengisian_cpc"];   

$cr ="";   
if (isset($_REQUEST["cr"]))   
  $cr=$_REQUEST["cr"];   

$penyerahan_kuncen ="";   
if (isset($_REQUEST["penyerahan_kuncen"]))   
  $penyerahan_kuncen=$_REQUEST["penyerahan_kuncen"];   

$pengembalian_kuncen ="";   
if (isset($_REQUEST["pengembalian_kuncen"]))   
  $pengembalian_kuncen=$_REQUEST["pengembalian_kuncen"];   

$return_cpc ="";   
if (isset($_REQUEST["return_cpc"]))   
  $return_cpc=$_REQUEST["return_cpc"];   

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
header("Content-Disposition: attachment; filename=rpt_rekap_penggunaan_v_template_20191206143506.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM rpt_rekap_penggunaan_v limit 10";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM rpt_rekap_penggunaan_v limit 10 " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE RPT REKAP PENGGUNAAN V </FONT></div></td>  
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
            <th>CABANG</th>
            <th>REALISASI TANGGAL</th>
            <th>SCHEDULER</th>
            <th>PENGISIAN CPC</th>
            <th>CR</th>
            <th>PENYERAHAN KUNCEN</th>
            <th>PENGEMBALIAN KUNCEN</th>
            <th>RETURN CPC</th>
                        <th>KETERANGGAN</th>
                      </tr>
<?php    
$no=0;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?php echo $no++?></td>
                        <td><?php echo $row[id]?></td>
                        <td><?php echo $row[cabang]?></td>
                        <td><?php echo $row[realisasi_tanggal]?></td>
                        <td><?php echo $row[scheduler]?></td>
                        <td><?php echo $row[pengisian_cpc]?></td>
                        <td><?php echo $row[cr]?></td>
                        <td><?php echo $row[penyerahan_kuncen]?></td>
                        <td><?php echo $row[pengembalian_kuncen]?></td>
                        <td><?php echo $row[return_cpc]?></td>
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
