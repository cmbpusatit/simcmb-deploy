<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION['login'];  
$s_panggilan = $_SESSION['panggilan'];  
$s_unit = $_SESSION['unit'];    
$sub_unit = $_SESSION['sub_unit']; 
OpenDb();   
$tgl_awal =date("Y-m")."-01";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
$urut = "progress_id";      
$urutan = $_REQUEST["urutan"];   

$id_proses = $_REQUEST["id_proses"];   
$jam_isi = $_REQUEST["jam_isi"];   
$total = $_REQUEST["total"];   
$op = $_REQUEST["op"];   

if ($op == "set")
{
	$sql = "update data_struk_atm_ej_recon set pengisian_waktu='$jam_isi', penarikan_start='$jam_isi', pengisian_nominal=($total*denom) where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql);
	$sql = "call proc_data_struk_atm_ej_recon_nominal('$id_proses')";
	mysqli_query($koneksi,$sql);
	
	?>
	<script>
	opener.refresh();
	window.close();
	</script>
	<?php  
}


$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];   

$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Preview SB_DONASI_PROGRESS</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script>   
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 
 
<script language="javascript"> 
function report(){   
  var  tgl_awal = document.getElementById("tgl_awal").value;    
  var  tgl_akhir = document.getElementById("tgl_akhir").value;     
  document.location.href="sb_donasi_progress_cetak.php?tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir;
}    
</script> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="sb_donasi_progress_excel.php?tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> -->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA STRUK ATM SPV</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
  <br>
  
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>ID</th>
            <th>ID ATM</th>
            <th>TANGGAL</th>
            <th>WAKTU</th>
            <th>CASSETE</th>
            <th>REJECTED</th>
            <th>REMAINING</th>
            <th>DISPENSED</th>
            <th>TOTAL</th>
            <th>NAMA FILE</th>
            <th>Keterangan</th>
     </tr>   
<?php        
  OpenDb();   
    $sql="SELECT * FROM data_struk_atm_spv_fiks where id_proses ='$id_proses' order by tanggal";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_cassete = 0;
           $sum_rejected = 0;
           $sum_remaining = 0;
           $sum_dispensed = 0;
           $sum_total = 0;
  while ($row = mysqli_fetch_array($result))  {
	           $sum_cassete = $sum_cassete+ $row['cassete'];
           $sum_rejected = $sum_rejected+ $row['rejected'];
           $sum_remaining = $sum_remaining+ $row['remaining'];
           $sum_dispensed = $sum_dispensed+ $row['dispensed'];
           $sum_total = $sum_total+ $row['total'];
		   $jam_isi = $row['tanggal']." ".substr($row['waktu'],9);
   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row['id']?></td>
                        <td><?php echo $row['id_atm']?></td>
                        <td><?php echo $row['tanggal']?></td>
                        <td><?php echo $row['waktu']?></td>
						<td align=right><?php echo number_format($row['cassete']); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row['rejected']); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row['remaining']); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($row['dispensed']); ?>&nbsp;&nbsp;</td>
						<td align=right><a href="data_struk_atm_spv_report_cetak.php?op=set&jam_isi=<?php echo $jam_isi?>&id_proses=<?php echo $id_proses?>&total=<?php echo $row['total']?>"><?php echo number_format($row['total']); ?>&nbsp;&nbsp;</a></td>
                        <td><?php echo $row['nama_file']?></td>
           <td align="left"><?php echo  $row['remark'] ?></td>   
      <!--  <td align="left"><a href="#" onclick="view('<?php echo $row['supplier']?>')"><font color=blue><?php echo $row['tgl_bukti']?></font></a></td>  --> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr bgcolor=gray height="25">   
           <td align="center"></td>   
		                           <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
						<td align=right><?php echo number_format($sum_cassete); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_rejected); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_remaining); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_dispensed); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_total); ?>&nbsp;&nbsp;</td>
                        <td></td>
           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
  </table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?php  include("../common/inc_footer.php"); ?></td>     
</tr>  
<!-- END TABLE CENTER -->       
</table>   
</body>   
</html>   
<?php     
CloseDb();   
?>   
