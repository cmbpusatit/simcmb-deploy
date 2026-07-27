<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");

function menit($awal,$timestamp)
{
    $selisih = strtotime($awal) - strtotime($timestamp);
    if(strtotime($timestamp) > strtotime($awal)){
      $timestamp=strtotime('24:00:00')-strtotime($timestamp);
      $awal=strtotime($awal)-strtotime('00:00:01');
      $selisih=$awal+$timestamp;
    }
    $detik = $selisih ;
    $menit = round($selisih / 60 );
    $jam = round($selisih / 3600 );
    $hari = round($selisih / 86400 );
    $minggu = round($selisih / 604800 );
    $bulan = round($selisih / 2419200 );
    $tahun = round($selisih / 29030400 );
    if ($detik <= 60) {
        $waktu = $detik.' detik';
    } else if ($menit <= 60) {
        $waktu = $menit.' menit';
    } else if ($jam <= 24) {
        $waktu = $jam.' jam';
    } else if ($hari <= 7) {
        $waktu = $hari.' hari';
    } else{
      $waktu="";
    }
    return $waktu;
}

$s_user = $_SESSION[login];  
OpenDb();   
$tanggal ="";   
if (isset($_REQUEST["tanggal"]))   
  $tanggal=$_REQUEST["tanggal"];   
$tanggal_akhir ="";   
if (isset($_REQUEST["tanggal_akhir"]))   
  $tanggal_akhir=$_REQUEST["tanggal_akhir"];   
$pegawai ="";   
if (isset($_REQUEST["pegawai"]))   
  $pegawai=$_REQUEST["pegawai"];   
$vendor ="";   
if (isset($_REQUEST["vendor"]))   
  $vendor=$_REQUEST["vendor"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=job_card_".$tanggal."_".$tanggal_akhir."__".date('YmdHis').".xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
$sql_tot = "SELECT * FROM job_card where (tanggal between '$tanggal' and '$tanggal_akhir')";
if($pegawai!==""){
  $sql_tot.=" and petugas_flm='$pegawai'";
}    
if($vendor!==""){
  $sql_tot.=" and vendor='$vendor'";
}
$sql="SELECT * FROM job_card  where (tanggal between '$tanggal' and '$tanggal_akhir')";     
if($pegawai!==""){
  $sql.=" and petugas_flm='$pegawai'";
}
if($vendor!==""){
  $sql.=" and vendor='$vendor'";
}
$result=mysqli_query($koneksi,$sql);      
$result_tot = mysqli_query($koneksi,$sql_tot);    


?>  
<html>  
<head>  
<title>  
Job Card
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
    <td colspan="13"><div align="center"><FONT SIZE="5" COLOR="">JOB CARD <?php echo $tanggal?> s/d <?=$tanggal_akhir?> </FONT></div></td>  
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
            <th>TANGGAL</th>
            <th>NAMA PETUGAS</th>
            <th>ID ATM</th>
            <th>LOKASI</th>
            <th>VENDOR</th>
            <th>PROBLEM</th>
            <th>START PROBLEM</th>
            <th>JAM PENGERJAAN</th>
            <th>JAM SELESAI</th>
            <th>DURASI</th>
            <th>SECURITY</th>
            <th>KETERANGAN</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
    <tr height="25">   
      <td><?php echo $no++?></td>
      <td align="center"><?php echo  get_tanggal_text($row['tanggal']) ?></td>
      <td><?php echo GetValue("data_pegawai","nama_pegawai","id_pegawai='$row[petugas_flm]'")?></td>
      <td><?php echo $row[id_atm];?></td>
      <td><?php echo GetValue("data_mesin","lokasi","id_atm='$row[id_atm]'");?></td>
      <td><?php echo $row[vendor]?></td>
      <td><?php echo $row[problem]?></td>
      <td><?php echo $row[start_problem]?></td>
      <td><?php echo $row[jam_mulai]?></td>
      <td><?php echo $row[jam_selesai]?></td>
      <?php
      $sp=$row[start_problem];
      $js=$row[jam_selesai];
      $menit=menit($js,$sp);

      $sel="$menit";
      ?>
      <td><?php echo $sel?></td>
      <td><?php echo $row[security]?></td> 
      <td align="left"><?php echo $row[keterangan]?></td> 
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
