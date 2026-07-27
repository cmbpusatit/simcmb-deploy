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
header("Content-Disposition: attachment; filename=rpt_rekap_penggunaan_v_id.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM rpt_rekap_penggunaan_v";   
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM rpt_rekap_penggunaan_v  " ;    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">RPT REKAP PENGGUNAAN V </FONT></div></td>  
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
