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

$cabang_ori = $cabang;
$cabang = GetValue("data_cabang", "db", "vendor='$cabang'");
?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Rekon EJ JALIN OLD</title>   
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
  document.location.href="laporan_rekon_jalin_old.php?tanggal_isi=<?php echo $tanggal_isi?>&cabang=<?php echo $cabang?>";
}    

function detil_ej(id_proses) {    
  newWindow("data_ej_jalin_v2_withdrawal.php?xid="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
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
  <font size="4"><strong>LAPORAN REKONSILIASI EJ JALIN OLD</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="post" action="laporan_rekon_jalin_old.php">   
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
			<option value="" <?php echo StringIsSelected('', $cabang); ?>>--Pilih--</option>
      <?php

      $add_sql = "";
      if ($_SESSION['role_id'] == 1032) {
          $dbnyaa = GetValue_New($koneksi, "adm_user", "db_cabang", "username='" . $_SESSION['login'] . "'");
          if (!empty ($dbnyaa)) {
              $add_sql = " and db_2='$dbnyaa'";
          }
      }

      $sql = "select * from data_cabang where status_rbc='Y' $add_sql order by db";
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[vendor]?>" <?php echo StringIsSelected($row[vendor], $cabang_ori); ?>><?php echo $row[nama_cabang]?> </option>  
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
            <th colspan=2>REMAINING</th>
            <th colspan=2>SELISIH</th>
            <th rowspan=2>KETERANGAN</th>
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
    $sql="SELECT * FROM rekon_ej_jalin_V  where tanggal_ej='$tanggal_isi' and vendor='$cabang_ori'";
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

           $db2=GetValue("data_cabang","db_2","db='$cabang'");
  while ($row = mysqli_fetch_array($result))  {

    $return_tanggal=$tanggal_isi;
    $return_jml=GetValue("$db2.data_schedule_daily","(return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*denom","realisasi_tanggal='$tanggal_isi' and id_atm='$row[id_atm]'");

    $bc_jml=GetValue("$db2.data_schedule_daily_return_admin_v","return_total_remaining","realisasi_tanggal='$tanggal_isi' and id_atm='$row[id_atm]'");

$begining_cash = $row[pengisian_nominal];
$return_total_fisik = $row[return_nominal] * $row[denom];
$jumlah_tarik = $row[penarikan_nominal];
$return_remaining = $row[remaining_bc] * $row[denom];

	$remaining_ej =0;
	if ($jumlah_tarik > 0)
	{
	$remaining_ej = $begining_cash - $jumlah_tarik;
  }

	
	// $selisih_bc= $return_total_fisik - $return_remaining;
	// $selisih_ej = $return_total_fisik - $remaining_ej;
	// $selisih_hnp = $return_total_fisik - $hnp;
	$selisih_bc= $return_jml - $bc_jml;
	$selisih_ej = $return_jml - $remaining_ej;
	$selisih_hnp = $return_jml - $hnp;


$sum_begining_cash = $sum_begining_cash + $begining_cash;
// $sum_return_total_fisik = $sum_return_total_fisik + $return_total_fisik;
$sum_return_total_fisik = $sum_return_total_fisik + $return_jml;
// $sum_return_remaining = $sum_return_remaining + $return_remaining;
$sum_return_remaining = $sum_return_remaining + $bc_jml;
$sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
$sum_selisih_bc = $sum_selisih_bc + $selisih_bc;
$sum_selisih_ej = $sum_selisih_ej + $selisih_ej;


   ?>   
        <tr height="25">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row[id_atm]?></td>
                        <td><?php echo $row[denom]?></td>
                        <td><?php echo $row[lokasi]?></td>
						<td align=right><a href="Javascript:void(0)"><?php echo $row[pengisian_waktu]?>&nbsp;</a></td>
						<td align=right><?php echo number_format($begining_cash); ?>&nbsp;&nbsp;</td>
						<!-- <td align=right><?php echo $row[return_tanggal]?>&nbsp;</td>
						<td align=right><a href="Javascript:return_total_fisik('<?php echo $row[id_proses]?>')"><?php echo number_format($return_total_fisik); ?>&nbsp;&nbsp;</a></td> -->
						<td align=right><?php echo $return_tanggal?>&nbsp;</td>
						<td align=right><?php echo number_format($return_jml)?>&nbsp;</td>
						<!-- <td align=right><?php echo number_format($return_remaining); ?>&nbsp;</td> -->
						<td align=right><?php echo number_format($bc_jml); ?>&nbsp;</td>
						<td align=right><a href="Javascript:detil_ej('<?php echo $row[id_proses]?>')"><?php echo number_format($remaining_ej); ?>&nbsp;&nbsp;</a></td>
						<td align=right><?php echo number_format($selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($selisih_ej); ?>&nbsp;&nbsp;</td>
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
						<td align=right><?php echo number_format($sum_selisih_bc); ?>&nbsp;</td>
						<td align=right><?php echo number_format($sum_selisih_ej); ?>&nbsp;&nbsp;</td>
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
