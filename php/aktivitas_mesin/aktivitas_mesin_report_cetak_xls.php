<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");

$s_user = $_SESSION[login];  
OpenDb();   

$tanggal=date('Y-m-d');
if(isset($_REQUEST['tanggal']))
  $tanggal=$_REQUEST['tanggal'];

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];

$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=aktivitas_mesin_".$tanggal.".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
$sql = "SELECT a.*,case 
when aktivitas LIKE '%SUPERVISOR MODE ENTRY%' then 'Login Supervisor'  
when aktivitas LIKE '%REJECT BIN REMOVED%' then 'Cabut Kaset Reject'  
when aktivitas LIKE '%REJECT BIN INSERTED%' then 'Tancap Kaset Reject'  
when aktivitas LIKE '%TOP CASSETTE INSERTED%' then 'Tancap Kaset 1'  
when aktivitas LIKE '%TOP CASSETTE REMOVED%' then 'Cabut Kaset 1'  
when aktivitas LIKE '%SECOND CASSETTE REMOVED%' then 'Cabut Kaset 2'  
when aktivitas LIKE '%SECOND CASSETTE INSERTED%' then 'Tancap Kaset 2'  
when aktivitas LIKE '%THIRD CASSETTE INSERTED%' then 'Tancap Kaset 3'  
when aktivitas LIKE '%THIRD CASSETTE REMOVED%' then 'Cabut Kaset 3'  
when aktivitas LIKE '%FOURTH CASSETTE REMOVED%' then 'Cabut Kaset 4'  
when aktivitas LIKE '%FOURTH CASSETTE INSERTED%' then 'Tancap Kaset 4' 
when aktivitas like '%Logged into Supervisor Mode%' then 'Login Supervisor'
when aktivitas like '%Safe Door Opened%' then 'Buka Bawah'
when aktivitas like '%Safe Door Closed%' then 'Tutup Bawah'
when aktivitas like '%Safe Door : Opened%' then 'Buka Bawah'
when aktivitas like '%Safe Door : Closed%' then 'Tutup Bawah'
when aktivitas like '%Upper Door Opened%' then 'Buka Atas'
when aktivitas like '%Upper Door Closed%' then 'Tutup Atas'
when aktivitas like '%Enter service mode%' then 'Enter Service'
when aktivitas like '%Service mode exited%' then 'Exit Service'
when aktivitas like '%Dispenser Down%' then 'Dispenser Down'
when aktivitas like '%Dispenser Up%' then 'Dispenser Up'
when aktivitas like '%BRM%' then 'Indikasi Komplain Nasabah'
when aktivitas like '%Logged out from Supervisor Mode%' then 'Logout Supervisor' 
else 'Logout Supervisor' end remark FROM aktivitas_mesin a where a.tanggal_jam LIKE '%$tanggal%' and a.id_mesin != ''";
if($id_mesin!==""){
  $sql.=" and a.id_mesin='$id_mesin'";
}
$result=mysqli_query($koneksi,$sql);      


?>  
<html>  
<head>  
<title>  
Aktivitas Mesin
</title>  
<style type="text/css">  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}    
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
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">AKTIVITAS MESIN <?php echo $tanggal?> </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="6"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td>
    <table border="1" id="table" class="tab" bordercolor="#000000">  
      <tr HEIGHT="30" BGCOLOR="#808080">   
        <th>NO</th>
        <th>TANGGAL & JAM</th>
        <th>ID MESIN</th>
        <th>DENOM</th>
        <th>LOKASI</th>
        <th>AKTIVITAS</th>
        <th>KETERANGAN</th>
      </tr> 
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
    $tgl=$row[tanggal_jam];
    $ex_tgl=explode('-',$tgl);
    $ex_d=$ex_tgl[1];
    $ex_m=str_replace(' ','',$ex_tgl[0]);
    $ex_Yt=$ex_tgl[2];
    $tgl=$ex_d."-".$ex_m."-".$ex_Yt;
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $no++ ?></td>
    <td><?php echo $tgl?></td>
    <td><?php echo $row[id_mesin]?></td>
		<td><?php echo $row[denom]?></td>
		<td><?php echo $row[lokasi]?></td>
		<td><?php echo $row[aktivitas]?></td>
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
</table>
</td>  
  </tr>  
  </table> 
</body>  
</html>  
