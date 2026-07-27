<?php  
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     

$s_user = $_SESSION[login];  
OpenDb();   
$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$id_atm ="";   
if (isset($_REQUEST["id_atm"]))   
  $id_atm=$_REQUEST["id_atm"];   

$id_proses ="";    
if (isset($_REQUEST["id_proses"]))    
$id_proses = $_REQUEST["id_proses"];   

$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=Penarikan_".$id_proses.".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
	$begining_cash = 0;
	$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_start","id_proses='$id_proses'");
	$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_end","id_proses='$id_proses'");
	
    $sql="SELECT * FROM data_struk_atm_penarikan where id_proses='$id_proses' ";
    if ($record !="")
	{
	$sql.=" and record = '$record'";
	}
	$sql.=" order by waktu";   

$result=mysqli_query($koneksi,$sql);  



?>  
<html>  
<head>  
<title>  
Adm_Role
</title>  
<style type="text/css">  
/* <!--  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}  
-->   */
</style>  
</head>  
<body>  
<table width="1200" border="0">  
  <tr>  
    <td>  
<table border="0">  
    <tr HEIGHT="1">  
    <td colspan="9"></td>  
    </tr>  
<tr>  
    <td colspan="9"><div align="center"><FONT SIZE="5" COLOR="">DATA STRUK ATM PENARIKAN </FONT></div></td>  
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
        <td width="4%" align="center">No</td>   
            <th>NAMA FILE</th>
            <th>TANGGAL</th>
            <th>ID ATM</th>
            <th>TANGGAL TRANS</th>
            <th>WAKTU</th>
            <th>RECORD</th>
            <th>NOMINAL PENARIKAN</th>
            <th>Keterangan</th>
                      </tr>
<?php  
$no=1;
           $sum_nominal_penarikan = 0;
           $sum_nominal_penarikan_ok = 0;

if (mysql_num_rows($result)<>0){  
  while ($row=mysql_fetch_array($result)){  
	           $sum_nominal_penarikan = $sum_nominal_penarikan+ $row[nominal_penarikan];
			   $status = $row[updated_by];
			   $warna ="";
			   if ($row[waktu] < $start_record )
			   {
				   $warna = " bgcolor=red ";
			   }
			   elseif ($row[waktu] > $end_record)
			   {
				   $warna = " bgcolor=red ";
			   }
			   else
			   {
					$sum_nominal_penarikan_ok = $sum_nominal_penarikan_ok+ $row[nominal_penarikan];
			   }
  
  ?>  
        <tr height="25">   
           <td align="center"><?= ++$cnt ?></td>   
                        <td><?=$row[nama_file]?></td>
                        <td><?=$row[tanggal]?></td>
                        <td><?=$row[id_atm]?></td>
                        <td><?=$row[tanggal_trans]?></td>
                        <td><?=$row[waktu]?></td>
                        <td <?=$warna?>><?=$row[record]?> 
						</td>
						<td align=right><?=($row[nominal_penarikan])?>&nbsp;&nbsp;</td>
           <td align="left"><?= $row['remark'] ?></td>   
        </tr>   

  <?php  
    $cnt++;  
}  
  ?>  
<?php  
}  
CloseDb();  
?>  
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=7> Jumlah ALL</td>   
		   				<td align=right><?=($sum_nominal_penarikan)?>&nbsp;&nbsp;</td>
           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=7> Jumlah OK</td>   
		   				<td align=right><?=($sum_nominal_penarikan_ok)?>&nbsp;&nbsp;</td>
           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   

</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
