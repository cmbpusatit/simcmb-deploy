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

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];   

$record ="";    
if (isset($_REQUEST["record"]))    
$record = $_REQUEST["record"];   

$id_proses ="";    
if (isset($_REQUEST["id_proses"]))    
$id_proses = $_REQUEST["id_proses"];   


$status ="";    
if (isset($_REQUEST["status"]))    
$status = $_REQUEST["status"];   

$op ="";    
if (isset($_REQUEST["op"]))    
$op = $_REQUEST["op"];   

// Excel Export functionality
if (isset($_REQUEST["export"]) && $_REQUEST["export"] == "csv") {
    $id_proses = $_REQUEST["id_proses"];
    
    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="data_struk_atm_setoran_crm_' . $id_proses . '_' . date('Y-m-d') . '.xls"');
    
    // Get data and calculate totals
    $start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_start","id_proses='$id_proses'");
    $end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_end","id_proses='$id_proses'");
    
    $sql = "SELECT * FROM data_struk_atm_setoran_crm WHERE id_proses='$id_proses' ORDER BY waktu ASC";
    $result = mysqli_query($koneksi, $sql);
    
    echo '<table border="1" style="border-collapse:collapse">';
    echo '<tr bgcolor="gray">';
    echo '<th>No</th><th>Tanggal</th><th>ID ATM</th><th>No Record</th><th>Jumlah Denom 50</th><th>Nominal Denom 50</th><th>Jumlah Denom 100</th><th>Nominal Denom 100</th><th>Total Nominal</th><th>Keterangan</th>';
    echo '</tr>';
    
    $cnt = 0;
    $sum_denom_50 = 0; $sum_nominal_50 = 0; $sum_denom_100 = 0; $sum_nominal_100 = 0; $sum_nominal_setoran = 0;
    $sum_denom_50_ok = 0; $sum_nominal_50_ok = 0; $sum_denom_100_ok = 0; $sum_nominal_100_ok = 0; $sum_nominal_setoran_ok = 0;
    
    while ($row = mysqli_fetch_array($result)) {
        $cnt++;
        $sum_denom_50 += $row['jumlah_denom_50'];
        $sum_nominal_50 += $row['nominal_setoran_50'];
        $sum_denom_100 += $row['jumlah_denom_100'];
        $sum_nominal_100 += $row['nominal_setoran_100'];
        $sum_nominal_setoran += $row['nominal_setoran'];
        
        if ($row['waktu'] >= $start_record && $row['waktu'] <= $end_record) {
            $sum_denom_50_ok += $row['jumlah_denom_50'];
            $sum_nominal_50_ok += $row['nominal_setoran_50'];
            $sum_denom_100_ok += $row['jumlah_denom_100'];
            $sum_nominal_100_ok += $row['nominal_setoran_100'];
            $sum_nominal_setoran_ok += $row['nominal_setoran'];
        }
        
        echo '<tr>';
        echo '<td align="center">' . $cnt . '</td>';
        echo '<td>' . $row['waktu'] . '</td>';
        echo '<td>' . $row['id_atm'] . '</td>';
        echo '<td>' . $row['record'] . '</td>';
        echo '<td align="right">' . number_format($row['jumlah_denom_50']) . '</td>';
        echo '<td align="right">Rp. ' . number_format($row['nominal_setoran_50']) . '.00</td>';
        echo '<td align="right">' . number_format($row['jumlah_denom_100']) . '</td>';
        echo '<td align="right">Rp. ' . number_format($row['nominal_setoran_100']) . '.00</td>';
        echo '<td align="right">Rp. ' . number_format($row['nominal_setoran']) . '.00</td>';
        echo '<td>' . $row['remark'] . '</td>';
        echo '</tr>';
    }
    
    // Add summary rows
    echo '<tr bgcolor="gray">';
    echo '<td colspan="4" align="center">Jumlah ALL</td>';
    echo '<td align="right">' . number_format($sum_denom_50) . '</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_50) . '.00</td>';
    echo '<td align="right">' . number_format($sum_denom_100) . '</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_100) . '.00</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_setoran) . '.00</td>';
    echo '<td></td>';
    echo '</tr>';
    
    echo '<tr bgcolor="gray">';
    echo '<td colspan="4" align="center">Jumlah OK</td>';
    echo '<td align="right">' . number_format($sum_denom_50_ok) . '</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_50_ok) . '.00</td>';
    echo '<td align="right">' . number_format($sum_denom_100_ok) . '</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_100_ok) . '.00</td>';
    echo '<td align="right">Rp. ' . number_format($sum_nominal_setoran_ok) . '.00</td>';
    echo '<td></td>';
    echo '</tr>';
    
    echo '</table>';
    exit();
}

$id_proses = $_REQUEST["id_proses"];   
$jam_isi = $_REQUEST["waktu"];   
$total = $_REQUEST["total"];   

if ($op == "change")
{
	if ($status == "START")
	{
	//$nominal_penarikan = GetValue("data_struk_atm_penarikan","ifnull(sum(nominal_penarikan),0)","id_proses=$id_proses AND waktu > '$jam_isi'");	
	$sql = "update data_struk_atm_ej_recon_crm set setoran_start='$jam_isi' where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql);
	}
	elseif ($status == "END")
	{
	//$nominal_penarikan = GetValue("data_struk_atm_penarikan","ifnull(sum(nominal_penarikan),0)","id_proses=$id_proses AND waktu > '$jam_isi'");	
	$sql = "update data_struk_atm_ej_recon_crm set setoran_end='$jam_isi' where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql);
	}
	
	$sql = "call proc_data_struk_atm_ej_recon_nominal_crm('$id_proses')";
	mysqli_query($koneksi,$sql);
	?>
	<script>
	opener.refresh();
	window.close();
	</script>
	<?php  
	
}

  $nama_file=$_REQUEST["nama_file"];   
 
$urut = "progress_id";      
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Preview</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script> 
<script language="javascript" src="../script/jquery-2.1.3.min.js"></script>  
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

function edit(record){   
  document.location.href="data_struk_atm_penarikan_report_cetak.php?id_proses=<?php echo $id_proses?>&record="+record;
}    

function change_status(waktu){   
  var  status = document.getElementById("status").value;    
  document.location.href="data_struk_atm_setoran_report_cetak_crm.php?op=change&id_proses=<?php echo $id_proses?>&waktu="+waktu+"&status="+status;
}   

function change_status2(waktu,rekod){   
  var  status = document.getElementById("status"+rekod+"").value;
  if(status!=='EDIT_LINE'){    
  	document.location.href="data_struk_atm_setoran_report_cetak_crm.php?op=change&id_proses=<?=$id_proses?>&waktu="+waktu+"&status="+status;
  }else{
	newWindow("data_struk_atm_setoran_edit_line_crm.php?id_proses=<?=$id_proses?>&rekod="+rekod+"", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
  }
}

function muncull(id){     
  $('#status'+id+'').show();
  $('#ubbah'+id+'').hide();
}

</script> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm?>&tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
		<a href="?id_proses=<?php echo $id_proses?>&export=csv" target="_blank"><img src="../images/ico/excel.png" border="0" />Export CSV</a>
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA STRUK ATM SETORAN CRM</strong></font>

 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
  <tr bgcolor=gray height="30">   
        <td width="4%"  rowspan=2  align="center">No</td>   
            <th rowspan=2>TANGGAL</th>
            <th rowspan=2>ID ATM</th>
            <th rowspan=2>NO. RECORD</th>
            <th colspan=2>DENOM @50.000</th>
            <th colspan=2>DENOM @100.000</th>
			<th rowspan=2>NOMINAL</th>
            <th rowspan=2>KETERANGAN</th>
    <tr bgcolor=gray height="30">   
            <th colspan=1>JUMLAH</th>
            <th colspan=1>NOMINAL</th>
            <th colspan=1>JUMLAH</th>
            <th colspan=1>NOMINAL</th>
     </tr>   
     </tr>   
<?php        
  OpenDb();   
	$begining_cash = 0;
	$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_start","id_proses='$id_proses'");
	$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_end","id_proses='$id_proses'");
	
    $sql="SELECT * FROM data_struk_atm_setoran_crm where id_proses='$id_proses' order by waktu";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_nominal_penarikan = 0;
           $sum_nominal_penarikan_ok = 0;
           $sum_denom_50 = 0;
           $sum_denom_50_ok = 0;
           $sum_nominal_50 = 0;
           $sum_nominal_50_ok = 0;
           $sum_denom_100 = 0;
           $sum_denom_100_ok = 0;
           $sum_nominal_100 = 0;
           $sum_nominal_100_ok = 0;
  while ($row = mysqli_fetch_array($result))  {
	           $sum_nominal_penarikan = $sum_nominal_penarikan+ $row['nominal_setoran'];
	           $sum_denom_50 = $sum_denom_50+ $row['jumlah_denom_50'];
	           $sum_denom_100 = $sum_denom_100+ $row['jumlah_denom_100'];
	           $sum_nominal_50 = $sum_nominal_50+ $row['nominal_setoran_50'];
	           $sum_nominal_100 = $sum_nominal_100+ $row['nominal_setoran_100'];
			   $status = $row['updated_by'];
			   $warna ="";
			   if ($row['waktu'] < $start_record )
			   {
				   $warna = " bgcolor=red ";
			   }
			   elseif ($row['waktu'] > $end_record)
			   {
				   $warna = " bgcolor=red ";
			   }
			   else
			   {
					$sum_nominal_penarikan_ok = $sum_nominal_penarikan_ok+ $row['nominal_setoran'];
					$sum_denom_50_ok = $sum_denom_50_ok+ $row['jumlah_denom_50'];
					$sum_denom_100_ok = $sum_denom_100_ok+ $row['jumlah_denom_100'];
					$sum_nominal_50_ok = $sum_nominal_50_ok+ $row['nominal_setoran_50'];
					$sum_nominal_100_ok = $sum_nominal_100_ok+ $row['nominal_setoran_100'];
			   }

			   
   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row['waktu']?></td>
                        <td><?php echo $row['id_atm']?></td>
                        <td <?php echo $warna?>><?php echo $row['record']?> => 
						<select required="" name="status" id="status<?php echo str_replace(" ","",$row['record']); ?>" onchange="change_status2('<?=$row['waktu']?>','<?php echo str_replace(' ','',$row['record']); ?>')" style="display:none">  
							<option value="" <?=StringIsSelected("", $status)?>>Default</option>  
							<option value="START" <?=StringIsSelected("START", $status)?>>START</option>  
							<option value="END" <?=StringIsSelected("END", $status)?>>END</option>  
							<option value="EDIT_LINE" <?=StringIsSelected("EDIT_LINE", $status)?>>EDIT_LINE</option>  
						</select>
						<?php
      if(getIconIP()==1){
      ?>
						<a href="JavaScript:muncull('<?php echo str_replace(" ","",$row['record']); ?>')" id="ubbah<?php echo str_replace(" ","",$row['record']); ?>"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
						<?php  
	  }
						if ($record == $row['record'])
						{
						?>
		<select required="" name="status" id="status" onchange="change_status('<?php echo $row['waktu']?>')">  
			<option value="" <?php echo StringIsSelected("", $status); ?>>Default</option>  
			<option value="START" <?php echo StringIsSelected("START", $status); ?>>START</option>  
			<option value="END" <?php echo StringIsSelected("END", $status); ?>>END</option>  
		</select>  						
						<?php  
						}
						else
						{
						?>
						<!-- <a href="JavaScript:edit('<?php echo $row['record']?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a> -->
						<?php  
						}
						?>
						</td>
						<td align=right><?php echo ($row['jumlah_denom_50']); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo "Rp. ".number_format($row['nominal_setoran_50']).".00"; ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo ($row['jumlah_denom_100']); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo "Rp. ".number_format($row['nominal_setoran_100']).".00"; ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo "Rp. ".number_format($row['nominal_setoran']).".00"; ?>&nbsp;&nbsp;</td>
           <td align="left"><?php echo  $row['remark'] ?></td>   
      <!--  <td align="left"><a href="#" onclick="view('<?php echo $row['supplier']?>')"><font color=blue><?php echo $row['tgl_bukti']?></font></a></td>  --> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=4> Jumlah ALL</td>   
						<td align=right><?php echo $sum_denom_50; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_50).".00"; ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo $sum_denom_100; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_100).".00"; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_penarikan).".00"; ?>&nbsp;&nbsp;</td>
			           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=4> Jumlah OK</td>   
						<td align=right><?php echo $sum_denom_50_ok; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_50_ok).".00"; ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo $sum_denom_100_ok; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_100_ok).".00"; ?>&nbsp;&nbsp;</td>
		   				<td align=right><?php echo "Rp. ".number_format($sum_nominal_penarikan_ok).".00"; ?>&nbsp;&nbsp;</td>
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
