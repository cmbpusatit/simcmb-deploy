<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit]; 
OpenDb();   
$tgl_awal =date("Y-m")."-01";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
$urut = "progress_id";      
$urutan = $_REQUEST["urutan"];   

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];   


$cabang ="cmb_surabaya";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$tanggal_isi  = date("Y-m-d");      
if (isset($_REQUEST["tanggal_isi"]))    
$tanggal_isi = $_REQUEST["tanggal_isi"];    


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


function detil_ej(id_atm) {    
  newWindow("data_struk_atm_penarikan_report_cetak.php?id_atm="+id_atm, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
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
  <font size="4"><strong>LAPORAN REKONSILIASI EJ</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_spv_report_cetak_rekon.php">   
          <table width="100%">
	<tr>  
      <td width="30%" ><strong>TANGGAL PENGISIAN</strong></td>  
        <td  width="70%" colspan="2"> 
		<input type=date id=tanggal_isi name=tanggal_isi value='<?php echo $tanggal_isi?>' >
        </td>  
     </tr> 		 
		  
			<tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
			
			<?php  
			$sql ="select * from data_cabang where status_rbc='Y'";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[db]?>" <?php echo StringIsSelected($row[db], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
			<?php  
			}
			?>    
		</select>
				<input type=submit value="V I E W">

        </td>  
     </tr> 	
	 		 
		  </table>           
		  </form> 
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%"  rowspan=2  align="center">No</td>   
            <th rowspan=2>ID MESIN</th>
            <th rowspan=2>DENOM</th>
            <th  rowspan=2>LOKASI</th>
            <th colspan=2>PENGISIAN</th>
            <th colspan=2>RETURN</th>
            <th colspan=2>REMAINING</th>
            <th colspan=2>SELISIH</th>
    <tr bgcolor=gray height="30">   
            <th colspan=1>TANGGAL</th>
            <th colspan=1>ISI</th>
            <th colspan=1>TANGGAL</th>
            <th colspan=1>RETURN</th>
            <th colspan=1>BILLCOUNT</th>
            <th colspan=1>EJ</th>
            <th colspan=1>FISIK - BC</th>
            <th colspan=1>FISIK - EJ</th>
     </tr>   
     </tr>   
<?php        
  OpenDb();   
$sum_begining_cash = 0;
$sum_return_total_fisik = 0;
$sum_return_remaining = 0;
$sum_remaining_ej = 0;
$sum_selisih_bc = 0;
$sum_selisih_ej = 0;

    //$sql="SELECT * FROM data_struk_atm_spv_fiks where id_atm ='$id_atm' order by tanggal";   
    $sql="SELECT * FROM ".$cabang.".data_schedule_daily  where realisasi_tanggal='$tanggal_isi' ";
	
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

	$begining_cash = 0;
	$last_replenishment_time = "";
	$sql3="SELECT waktu, nominal_pengisian from data_struk_atm_pengisian WHERE id_atm='$row[id_atm]'";
	$rs3 = mysqli_query($koneksi,$sql3);
	while ($row3 = mysqli_fetch_array($rs3))
	{
	$begining_cash = $row3[nominal_pengisian];
	$last_replenishment_time = $row3[waktu];
	}
	
    $start_record =  GetValueN("data_struk_atm_penarikan","min(waktu)","id_atm='$row[id_atm]' and updated_by='START'");   
	if ($start_record == 0)
	{
	$start_record = GetValueN("data_struk_atm_penarikan","min(waktu)","id_atm='$row[id_atm]' AND waktu >= '$last_replenishment_time' LIMIT 1");
	}

    $end_record =  GetValueN("data_struk_atm_penarikan","max(waktu)","id_atm='$row[id_atm]' and updated_by='END'");   
	if ($end_record == 0) 
	{
		$end_record =  GetValueN("data_struk_atm_penarikan","max(waktu)","id_atm='$row[id_atm]'");   
	}
	
	$jumlah_tarik = GetValue("cmb_admin.data_struk_atm_penarikan","sum(nominal_penarikan)","id_atm='$row[id_atm]' and waktu between '$start_record' and '$end_record'");


	$sql3="SELECT  b.return_total_fisik, b.return_tanggal from ".$cabang.".data_schedule_daily_return_cpc_v b WHERE b.id=$row[id]";
	$rs3 = mysqli_query($koneksi,$sql3);
	while ($row3 = mysqli_fetch_array($rs3))
	{
	$return_total_fisik = $row3[return_total_fisik];
	$return_tanggal = $row3[return_tanggal];
	}

	$return_remaining = $row[return_remaining] * $row[denom];
	$remaining_ej =0;
	if ($jumlah_tarik > 0)
	{
	$remaining_ej = $begining_cash - $jumlah_tarik;
	}
	
	$selisih_bc= $return_total_fisik - $return_remaining;
	$selisih_ej = $return_total_fisik - $remaining_ej;


$sum_begining_cash = $sum_begining_cash + $begining_cash;
$sum_return_total_fisik = $sum_return_total_fisik + $return_total_fisik;
$sum_return_remaining = $sum_return_remaining + $return_remaining;
$sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
$sum_selisih_bc = $sum_selisih_bc + $selisih_bc;
$sum_selisih_ej = $sum_selisih_ej + $selisih_ej;


   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[denom]?></td>
                        <td><?php echo $row[lokasi]?></td>
						<td align=right><?php echo $last_replenishment_time?>&nbsp;</td>
						<td align=right><?php echo number_format($begining_cash); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo $return_tanggal?>&nbsp;</td>
						<td align=right><?php echo number_format($return_total_fisik); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($return_remaining); ?>&nbsp;</td>
						<td align=right><a href="Javascript:detil_ej('<?php echo $row[id_atm]?>')"><?php echo number_format($remaining_ej); ?>&nbsp;&nbsp;</a></td>
						<td align=right><?php echo number_format($selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($selisih_ej); ?>&nbsp;&nbsp;</td>
        </tr>   
        <?php  } CloseDb();?>       

        <tr height="25">   
           <td align="center" colspan=5>Jumlah</td>
						<td align=right><?php echo number_format($sum_begining_cash); ?>&nbsp;&nbsp;</td>
						<td align=right></td>
						<td align=right><?php echo number_format($sum_return_total_fisik); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_return_remaining); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_remaining_ej); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_ej); ?>&nbsp;&nbsp;</td>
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
