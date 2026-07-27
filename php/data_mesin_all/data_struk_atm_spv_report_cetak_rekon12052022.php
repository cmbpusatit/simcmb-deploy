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
$tanggal_isi = GetValue("dual","DATE_ADD('$tanggal_isi', INTERVAL -1 DAY)","1=1");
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
<title>Rekon EJ</title>   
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

function refresh(){   
  document.location.href="data_struk_atm_spv_report_cetak_rekon.php?tanggal_isi=<?php echo $tanggal_isi?>&cabang=<?php echo $cabang?>";
}    

function detil_ej(id_atm) {    
  newWindow("../data_struk_atm_spv/data_struk_atm_penarikan_report_cetak.php?id_proses="+id_atm, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}  

function detil_np(id_atm) {    
  newWindow("data_struk_atm_note_present_report_cetak.php?id_proses="+id_atm, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function return_total_fisik(id_proses) {    
  newWindow("data_struk_atm_ej_recon_edit.php?id_proses="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    



function pengisian_manual(id_proses) {    
  newWindow("data_struk_atm_spv_report_cetak_proses.php?id_proses="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload_bc() {    
  newWindow("data_struk_atm_ej_recon_import.php?tanggal_ej=<?php echo $tanggal_isi?>", "TambahPegawai3","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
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
			$sql ="select * from data_cabang where status_rbc='Y' order by db";  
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
				<!--<input type=button onclick="Javascript:upload_bc()" value="UPLOAD RETURN & BILLCOUNT">-->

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
            <th colspan=3>REMAINING</th>
            <th colspan=3>SELISIH</th>
            <th rowspan=2>KETERANGAN</th>
    <tr bgcolor=gray height="30">   
            <th colspan=1>TANGGAL</th>
            <th colspan=1>ISI</th>
            <th colspan=1>TANGGAL</th>
            <th colspan=1>RETURN</th>
            <th colspan=1>BILLCOUNT</th>
            <th colspan=1>EJ</th>
            <th colspan=1>NOTE PRESENTED</th>
            <th colspan=1>FISIK - BC</th>
            <th colspan=1>FISIK - EJ</th>
            <th colspan=1>FISIK - NOTE PRESENTED</th>
     </tr>   
     </tr>   
<?php        
  OpenDb();   
$sum_begining_cash = 0;
$sum_return_total_fisik = 0;
$sum_return_remaining = 0;
$sum_remaining_ej = 0;
$sum_hnp = 0;
$sum_selisih_bc = 0;
$sum_selisih_ej = 0;
$sum_selisih_hnp = 0;

    //$sql="SELECT * FROM data_struk_atm_spv_fiks where id_atm ='$id_atm' order by tanggal";   
    $sql="SELECT * FROM data_struk_atm_ej_recon_v_upd  where tanggal_ej='$tanggal_isi' and cabang='$cabang'";
    $sql .=" ORDER BY id_proses desc";    
	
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

$begining_cash = $row[pengisian_nominal];
$npp = $row[sum_note_present];
$return_total_fisik = $row[return_nominal];
$jumlah_tarik = $row[penarikan_nominal];
$return_remaining = $row[remaining_bc] * $row[denom];

// "select `a`.`id_proses` AS `id_proses`,`a`.`cabang` AS `cabang`,`a`.`id_atm` AS `id_atm`,`a`.`denom` AS `denom`,`a`.`lokasi` AS `lokasi`,`a`.`tanggal_ej` AS `tanggal_ej`,`a`.`pengisian_waktu` AS `pengisian_waktu`,`a`.`pengisian_nominal` AS `pengisian_nominal`,`a`.`return_tanggal` AS `return_tanggal`,`a`.`return_nominal` AS `return_nominal`,`a`.`remaining_bc` AS `remaining_bc`,`a`.`remaining_ej` AS `remaining_ej`,`a`.`selisih_fisik_bc` AS `selisih_fisik_bc`,`a`.`selisih_fisik_ej` AS `selisih_fisik_ej`,`a`.`penarikan_start` AS `penarikan_start`,`a`.`penarikan_end` AS `penarikan_end`,`a`.`penarikan_nominal` AS `penarikan_nominal`,`a`.`remark` AS `remark`,`a`.`created_by` AS `created_by`,`a`.`created_date` AS `created_date`,`a`.`updated_by` AS `updated_by`,`a`.`updated_date` AS `updated_date`,`a`.`sum_note_present` AS `sum_note_present` from `data_struk_atm_ej_recon` `a`"

	$remaining_ej =0;
	if ($jumlah_tarik > 0)
	{
	$remaining_ej = $begining_cash - $jumlah_tarik;
  }
  
  $hnp=$begining_cash-$npp*$row[denom];
	
	$selisih_bc= $return_total_fisik - $return_remaining;
	$selisih_ej = $return_total_fisik - $remaining_ej;
	$selisih_hnp = $return_total_fisik - $hnp;


$sum_begining_cash = $sum_begining_cash + $begining_cash;
$sum_return_total_fisik = $sum_return_total_fisik + $return_total_fisik;
$sum_return_remaining = $sum_return_remaining + $return_remaining;
$sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
$sum_hnp = $sum_hnp + $hnp;
$sum_selisih_bc = $sum_selisih_bc + $selisih_bc;
$sum_selisih_ej = $sum_selisih_ej + $selisih_ej;
$sum_selisih_hnp = $sum_selisih_hnp + $selisih_hnp;


   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[denom]?></td>
                        <td><?php echo $row[lokasi]?></td>
						<td align=right><a href="Javascript:pengisian_manual('<?php echo $row[id_proses]?>')"><?php echo $row[pengisian_waktu]?>&nbsp;</a></td>
						<td align=right><?php echo number_format($begining_cash); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo $row[return_tanggal]?>&nbsp;</td>
						<td align=right><a href="Javascript:return_total_fisik('<?php echo $row[id_proses]?>')"><?php echo number_format($return_total_fisik); ?>&nbsp;&nbsp;</a></td>
						<td align=right><?php echo number_format($return_remaining); ?>&nbsp;</td>
						<td align=right><a href="Javascript:detil_ej('<?php echo $row[id_proses]?>')"><?php echo number_format($remaining_ej); ?>&nbsp;&nbsp;</a></td>
						<td align=right><a href="Javascript:detil_np('<?php echo $row[id_proses]?>')"><?php echo number_format($hnp); ?>&nbsp;&nbsp;</a></td>
						<td align=right><?php echo number_format($selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($selisih_ej); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($selisih_hnp); ?>&nbsp;&nbsp;</td>
                        <td><?php echo $row[remark]?></td>
        </tr>   
        <?php  } CloseDb();?>       

        <tr height="25">   
           <td align="center" colspan=5>Jumlah</td>
						<td align=right><?php echo number_format($sum_begining_cash); ?>&nbsp;&nbsp;</td>
            <td align=right></td>
						<td align=right><?php echo number_format($sum_return_total_fisik); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_return_remaining); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_remaining_ej); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_hnp); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_ej); ?>&nbsp;&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_hnp); ?>&nbsp;&nbsp;</td>
						<td></td>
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
