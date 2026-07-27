<?  
// require_once("../include/sessionchecker.php");  
require_once("../include/common.php");  
require_once("../include/rupiah.php");  
require_once("../include/mainconfig.php");  
require_once("../include/db_functions.php");  
// require_once("../include/theme.php");  
// require_once("../include/sessioninfo.php");  
// require_once("../classes/tc_calendar.php");  
// $s_user = $_SESSION[login];  
// $s_panggilan = $_SESSION[panggilan];  
// $s_unit = $_SESSION[unit];    
// $sub_unit = $_SESSION[sub_unit];    
$db_name = "hrd_yayasan";
$db_host='192.168.223.4'; 
OpenDb();   


 
$tgl_awal ="";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
 
$tgl_awal ="";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
 
$periode =date("Y-m");    
if (isset($_REQUEST["periode"]))    
  $periode=$_REQUEST["periode"];    
$id_pegawai = "";  
if (isset($_REQUEST["id_pegawai"]))  
  $id_pegawai=$_REQUEST["id_pegawai"];  
 
$nama_pegawai = "";  
if (isset($_REQUEST["nama_pegawai"]))  
  $nama_pegawai=$_REQUEST["nama_pegawai"];  
 
$agama = "";  
if (isset($_REQUEST["agama"]))  
  $agama=$_REQUEST["agama"];  
 
$tempat_lahir = "";  
if (isset($_REQUEST["tempat_lahir"]))  
  $tempat_lahir=$_REQUEST["tempat_lahir"];  
 
$hr = date("d");  
$bln = date("m");  
$thn = date("Y");  
$tgl_lahir = $thn.'-'.$bln.'-'.$hr;  
if (isset($_REQUEST["tgl_lahir"]))  
{ 
$tgl_lahir = isset($_REQUEST["tgl_lahir"]) ? $_REQUEST["tgl_lahir"] : "";  
    $hr = substr($tgl_lahir, 8,2);  
    $bln = substr($tgl_lahir, 5,2);  
    $thn = substr($tgl_lahir, 0,4);  
    $tgl_lahir = $thn.'-'.$bln.'-'.$hr;  
} 
 
$hr = date("d");  
$bln = date("m");  
$thn = date("Y");  
$tanggal_mulai_tugas = $thn.'-'.$bln.'-'.$hr;  
if (isset($_REQUEST["tanggal_mulai_tugas"]))  
{ 
$tanggal_mulai_tugas = isset($_REQUEST["tanggal_mulai_tugas"]) ? $_REQUEST["tanggal_mulai_tugas"] : "";  
    $hr = substr($tanggal_mulai_tugas, 8,2);  
    $bln = substr($tanggal_mulai_tugas, 5,2);  
    $thn = substr($tanggal_mulai_tugas, 0,4);  
    $tanggal_mulai_tugas = $thn.'-'.$bln.'-'.$hr;  
} 
 
$nik = "";  
if (isset($_REQUEST["nik"]))  
  $nik=$_REQUEST["nik"];  
 
$nip = "";  
if (isset($_REQUEST["nip"]))  
  $nip=$_REQUEST["nip"];  
 
$nuptk = "";  
if (isset($_REQUEST["nuptk"]))  
  $nuptk=$_REQUEST["nuptk"];  
 
$alamat_tinggal = "";  
if (isset($_REQUEST["alamat_tinggal"]))  
  $alamat_tinggal=$_REQUEST["alamat_tinggal"];  
 
$kota_tinggal = "";  
if (isset($_REQUEST["kota_tinggal"]))  
  $kota_tinggal=$_REQUEST["kota_tinggal"];  
 
$no_telp = "";  
if (isset($_REQUEST["no_telp"]))  
  $no_telp=$_REQUEST["no_telp"];  
 
$email = "";  
if (isset($_REQUEST["email"]))  
  $email=$_REQUEST["email"];  
 
$no_ktp = "";  
if (isset($_REQUEST["no_ktp"]))  
  $no_ktp=$_REQUEST["no_ktp"];  
 
$kelamin = "";  
if (isset($_REQUEST["kelamin"]))  
  $kelamin=$_REQUEST["kelamin"];  
 
$kebangsaan = "";  
if (isset($_REQUEST["kebangsaan"]))  
  $kebangsaan=$_REQUEST["kebangsaan"];  
 
$suku = "";  
if (isset($_REQUEST["suku"]))  
  $suku=$_REQUEST["suku"];  
 
$status_pernikahan = "";  
if (isset($_REQUEST["status_pernikahan"]))  
  $status_pernikahan=$_REQUEST["status_pernikahan"];  
 
$status_rumah = "";  
if (isset($_REQUEST["status_rumah"]))  
  $status_rumah=$_REQUEST["status_rumah"];  
 
$status_kartu_pegawai = "";  
if (isset($_REQUEST["status_kartu_pegawai"]))  
  $status_kartu_pegawai=$_REQUEST["status_kartu_pegawai"];  
 
$npwp = "";  
if (isset($_REQUEST["npwp"]))  
  $npwp=$_REQUEST["npwp"];  
 
$alamat_pajak = "";  
if (isset($_REQUEST["alamat_pajak"]))  
  $alamat_pajak=$_REQUEST["alamat_pajak"];  
 
$kota_pajak = "";  
if (isset($_REQUEST["kota_pajak"]))  
  $kota_pajak=$_REQUEST["kota_pajak"];  
 
$no_bpjs = "";  
if (isset($_REQUEST["no_bpjs"]))  
  $no_bpjs=$_REQUEST["no_bpjs"];  
 
$status_pegawai = "";  
if (isset($_REQUEST["status_pegawai"]))  
  $status_pegawai=$_REQUEST["status_pegawai"];  
 
$golongan = "";  
if (isset($_REQUEST["golongan"]))  
  $golongan=$_REQUEST["golongan"];  
 
$ruang = "";  
if (isset($_REQUEST["ruang"]))  
  $ruang=$_REQUEST["ruang"];  
 
$status_aktif = "";  
if (isset($_REQUEST["status_aktif"]))  
  $status_aktif=$_REQUEST["status_aktif"];  
 
$nilai_kontrak = "";  
if (isset($_REQUEST["nilai_kontrak"]))  
  $nilai_kontrak=$_REQUEST["nilai_kontrak"];  
 
$bidang = "";  
if (isset($_REQUEST["bidang"]))  
  $bidang=$_REQUEST["bidang"];  
 
$unit = "";  
if (isset($_REQUEST["unit"]))  
  $unit=$_REQUEST["unit"];  
 
$struktural = "";  
if (isset($_REQUEST["struktural"]))  
  $struktural=$_REQUEST["struktural"];  
 
$fungsional_01 = "";  
if (isset($_REQUEST["fungsional_01"]))  
  $fungsional_01=$_REQUEST["fungsional_01"];  
 
$fungsional_02 = "";  
if (isset($_REQUEST["fungsional_02"]))  
  $fungsional_02=$_REQUEST["fungsional_02"];  
 
$atasan_langsung = "";  
if (isset($_REQUEST["atasan_langsung"]))  
  $atasan_langsung=$_REQUEST["atasan_langsung"];  
 
$foto = "";  
if (isset($_REQUEST["foto"]))  
  $foto=$_REQUEST["foto"];  
 
$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];  
 
$created_by = "";  
if (isset($_REQUEST["created_by"]))  
  $created_by=$_REQUEST["created_by"];  
 
$created_date = "";  
if (isset($_REQUEST["created_date"]))  
  $created_date=$_REQUEST["created_date"];  
 
$updated_by = "";  
if (isset($_REQUEST["updated_by"]))  
  $updated_by=$_REQUEST["updated_by"];  
 
$updated_date = "";  
if (isset($_REQUEST["updated_date"]))  
  $updated_date=$_REQUEST["updated_date"];  
 
$urut = "id_pegawai";      
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
?>   
<html >   
<link rel="stylesheet" type="text/css" href="style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>[ Cetak PEGAWAI_MASTER ]</title>   
<link rel="stylesheet" type="text/css" href="style/style/tooltips.css">   
<script language="javascript" src="script/script/tooltips.js"></script>   
<script language="javascript" src="script/script/tables.js"></script>   
<script language="javascript" src="script/script/tools.js"></script>   
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 
 
<script language="javascript"> 
function change_periode(){   
  var  periode = document.getElementById("periode").value;   
  document.location.href="lap_jurnal.php?periode="+periode+"&bidang=<?=$bidang?>&unit=<?=$unit?>";  
}    
function cetak_xls(){   
  newWindow("rpt_pegawai_bidang_unit_all_xls.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>", "CetakData","18","18","resizable=1,scrollbars=1,status=0,toolbar=0")  
}   

function cetak_xls_bidang(){   
  newWindow("rpt_pegawai_bidang_unit_xls.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>", "CetakData","18","18","resizable=1,scrollbars=1,status=0,toolbar=0")  
}  

function cetak_xls_gol(){   
  newWindow("rpt_pegawai_gol_xls.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>", "CetakData","18","18","resizable=1,scrollbars=1,status=0,toolbar=0")  
}  


function cetak_xls_rumah(){   
  newWindow("rpt_pegawai_rumah_xls.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>", "CetakData","18","18","resizable=1,scrollbars=1,status=0,toolbar=0")  
}  

function cetak_xls_status(){   
  newWindow("rpt_pegawai_status_xls.php?tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>", "CetakData","18","18","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_status(){   
  newWindow("rpt_peg_status.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 


function view_grafik_golongan(){   
  newWindow("rpt_peg_golongan.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_bidang(){   
  newWindow("rpt_peg_bidang.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_unit(){   
  newWindow("rpt_peg_unit.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_pendidikan(){   
  newWindow("rpt_peg_pendidikan.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_usia(){   
  newWindow("rpt_peg_usia.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 


function view_grafik_masa_kerja(){   
  newWindow("rpt_peg_masa_kerja.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_kota_lahir(){   
  newWindow("rpt_peg_kota_lahir.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_grafik_kelamin(){   
  newWindow("rpt_peg_kelamin.php", "CetakData","1000","600","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view(bidang, unit){   
  newWindow("rpt_pegawai_bidang_unit_detil.php?bidang="+bidang+"&unit="+unit, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    


function view_divisi(bidang, unit, divisi){   
  newWindow("rpt_pegawai_bidang_unit_divisi_detil.php?bidang="+bidang+"&divisi="+divisi+"&unit="+unit, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    


function view_bidang(bidang){   
  newWindow("rpt_pegawai_bidang_detil.php?bidang="+bidang, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    

function view_pendidikan(pendidikan){   
  newWindow("rpt_pegawai_pendidikan_detil.php?pendidikan="+pendidikan, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    

function view_usia(usia){   
  newWindow("rpt_pegawai_usia_detil.php?usia="+usia, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    

function view_tmt(tmt){   
  newWindow("rpt_pegawai_masa_kerja_detil.php?tmt="+tmt, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_kota_lahir(kota){   
  newWindow("rpt_pegawai_kota_lahir_detil.php?kota="+kota, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_kelamin(kelamin){   
  newWindow("rpt_pegawai_kelamin_detil.php?kelamin="+kelamin, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_pernikahan(status_pernikahan){   
  newWindow("rpt_pegawai_pernikahan_detil.php?status_pernikahan="+status_pernikahan, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_status_rumah(status_rumah){   
  newWindow("rpt_pegawai_status_rumah_detil.php?status_rumah="+status_rumah, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_jum_pegawai(tahun){   
  newWindow("rpt_pegawai_jum_detil.php?tahun="+tahun, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_struktural(struktural, unit){   
  newWindow("rpt_pegawai_struktural_detil.php?struktural="+struktural+"&unit="+unit, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 

function view_fungsional(fungsional_01, unit){   
  newWindow("rpt_pegawai_fungsional_detil.php?fungsional_01="+fungsional_01+"&unit="+unit, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
} 


function view_jenis(jenis_pegawai){   
  newWindow("rpt_pegawai_bidang_unit_detil_jenis_peg.php?jenis_pegawai="+jenis_pegawai, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    

function view_bpjs(kode_bpjs){   
  newWindow("rpt_pegawai_bpjs.php?kode_bpjs="+kode_bpjs, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}   

function view_index(index){   
  newWindow("rpt_pegawai_index.php?index="+index, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    

function view_golongan(golongan, ruang){   
  newWindow("rpt_pegawai_bidang_unit_detil_golongan.php?golongan="+golongan+"&ruang="+ruang, "CetakData7","2000","2800","resizable=1,scrollbars=1,status=0,toolbar=0")  
}    


function refresh(){     
    document.location.href = "rpt_pegawai_bidang_unit.php";     
} 




</script> 
 
</head>   
<body>   
	<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
		<tr>   
			<td COLSPAN=2 align="right">   
				<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a>  
				<a href="Javascript:cetak_xls();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>  ->
				<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
				<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a-->
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN STATUS</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_status();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_status();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table5"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000"> 
						<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">STATUS</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					
					$tot_jumlah = GetValueN("pegawai_master","count(1)","1=1");
					
					$sql="select b.jenis_pegawai, count(1) jumlah
								from pegawai_master a
								left outer join master_jenis_pegawai b on a.status_pegawai=b.id
						group by b.jenis_pegawai";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					   
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['jenis_pegawai'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_jenis('<?=$row[jenis_pegawai]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table5", 0, 0);    
				</script>    
			</td>   
		</tr>   


		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN GOLONGAN</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_golongan();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">GOLONGAN</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select ifnull(a.golongan,'') golongan, ifnull(a.ruang,'') ruang, COUNT(1) jumlah
		from pegawai_master a
		left outer join master_jenis_pegawai b on a.status_pegawai=b.id
		group by ifnull(a.golongan,''), ifnull(a.ruang,'')
		order by ifnull(a.golongan,''), ifnull(a.ruang,'')
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $golongan = GetValueC("master_golongan","golongan","id='$row[golongan]'");
					   $ruang = GetValueC("master_ruang","ruang","id='$row[ruang]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $golongan ?> / <?= $ruang ?></td>   
					   <td align="center">
					   <a href="Javascript:view_golongan('<?=$row[golongan]?>','<?=$row[ruang]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN BIDANG</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="80%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_bidang();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_bidang();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>			
				<table class="tab" id="table41"  border="1" style="border-collapse:collapse" width="80%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="100" bgcolor=gray align="center">BIDANG</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select a.bidang, count(1) jumlah from pegawai_master a 
							group by a.bidang
							order by a.bidang";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['bidang'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_bidang('<?=$row[bidang]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
					   <td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table41", 0, 0);    
				</script>    
			</td>   
		</tr>   

		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN BIDANG DAN BAGIAN / UNIT</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="80%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_unit();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>			
				<table class="tab" id="table4"  border="1" style="border-collapse:collapse" width="80%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="100" bgcolor=gray align="center">BIDANG</td>   
						<td width="100" bgcolor=gray  align="center">BAGIAN / UNIT</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select a.bidang, a.unit, count(1) jumlah from pegawai_master a 
							group by a.bidang, a.unit
							order by a.bidang, a.unit";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['bidang'] ?></td>   
					   <td align="left"><?= $unit?></td>   
					   <td align="center">
					   <a href="Javascript:view('<?=$row[bidang]?>','<?=$row[unit]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
					   <td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table4", 0, 0);    
				</script>    
			</td>   
		</tr>   


		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN BIDANG, BAGIAN / UNIT DAN DIVIS</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="80%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_divisi();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_unit_divisi();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>			
				<table class="tab" id="table41"  border="1" style="border-collapse:collapse" width="80%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="100" bgcolor=gray align="center">BIDANG</td>   
						<td width="100" bgcolor=gray  align="center">BAGIAN / UNIT</td>   
						<td width="100" bgcolor=gray  align="center">DIVISI</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select a.bidang, a.unit, a.divisi,count(1) jumlah from pegawai_master a 
							group by a.bidang, a.unit, a.divisi
							order by a.bidang, a.unit, a.divisi";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['bidang'] ?></td>   
					   <td align="left"><?= $unit?></td>   
					   <td align="left"><?= $row['divisi'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_divisi('<?=$row[bidang]?>','<?=$row[unit]?>','<?=$row[divisi]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
					   <td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table41", 0, 0);    
				</script>    
			</td>   
		</tr>   

		
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN PENDIDIKAN</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_pendidikan();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">PENDIDIKAN</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select pendidikan, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, get_pendidikan(a.id_pegawai) pendidikan 
from pegawai_master a
) as aa
group by pendidikan
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[pendidikan] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_pendidikan('<?=$row[pendidikan]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN USIA</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_usia();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">USIA</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select usia, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, get_selisih_tahun(a.tgl_lahir, date_format(sysdate(),'%Y-%m-%d')) usia
from pegawai_master a
) as aa
group by usia
order by usia
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[usia] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_usia('<?=$row[usia]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN MASA KERJA</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_masa_kerja();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">MASA KERJA</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select tmt, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai,  get_selisih_tahun(a.tanggal_mulai_tugas, date_format(sysdate(),'%Y-%m-%d'))*1 tmt
from pegawai_master a
) as aa
group by tmt
order by tmt
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[tmt] ?> &nbsp;&nbsp;tahun</td>   
					   <td align="center">
					   <a href="Javascript:view_tmt('<?=$row[tmt]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   </td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   
		

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN KOTA LAHIR</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_kota_lahir();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">KOTA LAHIR</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select kota, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, ifnull(get_kota(a.tempat_lahir),'-') kota
from pegawai_master a
) as aa
group by aa.kota
order by aa.kota
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[kota] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_kota_lahir('<?=$row[kota]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   
		

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN KELAMIN</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_kelamin();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">KELAMIN</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select kelamin, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, ifnull(a.kelamin,'-') kelamin
from pegawai_master a
) as aa
group by aa.kelamin
order by aa.kelamin
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					   if ($row[kelamin] == "1")
					   {
						$kelamin = "Laki-Laki";
						}
						elseif ($row[kelamin] == "2")
						{
						$kelamin = "Perempuan";
						}
						else
						{
						$kelamin = "";
						}

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $kelamin ?></td>   
					   <td align="center">
					   <a href="Javascript:view_kelamin('<?=$row[kelamin]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   
		

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN STATUS PERNIKAHAN</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">STATUS NIKAH</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select status_pernikahan, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, ifnull(get_status_menikah(status_pernikahan),'-') status_pernikahan
from pegawai_master a
) as aa
group by aa.status_pernikahan
order by aa.status_pernikahan
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[status_pernikahan] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_pernikahan('<?=$row[status_pernikahan]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN STATUS RUMAH</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_rumah();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">STATUS RUMAH</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select status_rumah, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, get_status_rumah(status_rumah) status_rumah
from pegawai_master a
) as aa
group by aa.status_rumah
order by aa.status_rumah
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[status_rumah] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_status_rumah('<?=$row[status_rumah]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN STRUKTURAL ( NON INVESTASI )</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">JABATAN </td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select struktural, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, get_jabatan_struktur(struktural, unit) struktural
from pegawai_master a  where a.unit not like 'BUMY%'
) as aa
group by aa.struktural
order by aa.struktural
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[struktural] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_struktural('<?=$row[struktural]?>','BUMY_NON')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN STRUKTURAL ( INVESTASI )</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">JABATAN </td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select struktural, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, get_jabatan_struktur(struktural, unit) struktural
from pegawai_master a  where a.unit like 'BUMY%'
) as aa
group by aa.struktural
order by aa.struktural
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[struktural] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_struktural('<?=$row[struktural]?>','BUMY')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   
		
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN FUNGSIONAL ( NON INVESTASI )</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">FUNGSIONAL </td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select fungsional_01, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, ifnull(get_jabatan_funsional(fungsional_01,unit),'-') fungsional_01
from pegawai_master a  where a.unit not like 'BUMY%'
) as aa
group by aa.fungsional_01
order by aa.fungsional_01
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[fungsional_01] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_fungsional('<?=$row[fungsional_01]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   

		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN FUNGSIONAL ( INVESTASI )</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<a href="Javascript:cetak_xls_gol();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table6"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000">   
					<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">FUNGSIONAL </td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					$sql="select fungsional_01, count(1) jumlah from
(
select a.id_pegawai, a.nama_pegawai, ifnull(get_jabatan_funsional(fungsional_01,unit),'-') fungsional_01
from pegawai_master a where a.unit like 'BUMY%'
) as aa
group by aa.fungsional_01
order by aa.fungsional_01
		";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 

			?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row[fungsional_01] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_fungsional('<?=$row[fungsional_01]?>','BUMY')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table6", 0, 0);    
				</script>    
			</td>   
		</tr>   
		
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI <BR>BERDASARKAN BPJS</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_status();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_status();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table51"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000"> 
						<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">BPJS</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					
					$tot_jumlah = GetValueN("pegawai_master","count(1)","1=1");
					
					$cnt = 0;   
				 
					   $sum_jumlah = 0;
					   
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   
					   $bpjs_sehat = GetValueC("pegawai_master","count(1)","status_bpjs_kesehatan = 'YA'");
					   $bpjs_tk = GetValueC("pegawai_master","count(1)","status_bpjs_tkerja = 'YA'");
 
					   $persentase_sehat = round(($bpjs_sehat / $tot_jumlah) * 100,2); 
					   $persentase_tk = round(($bpjs_tk / $tot_jumlah) * 100,2); 
					   $sum_jumlah = $bpjs_sehat+ $bpjs_tk;
					   
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left">BPJS KESEHATAN</td>   
					   <td align="center">
					   <a href="Javascript:view_bpjs('KESEHATAN')"> <font color=blue><?= fnumber($bpjs_sehat) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase_sehat ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   

					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left">BPJS KETENAGAKERJAAN</td>   
					   <td align="center">
					   <a href="Javascript:view_bpjs('KETENAGAKERJAAN')"> <font color=blue><?= fnumber($bpjs_tk) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase_tk ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   


					<? CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
<td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table51", 0, 0);    
				</script>    
			</td>   
		</tr>   
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI ANGGOTA KOPERASI <BR>BERDASARKAN STATUS</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<a href="Javascript:cetak_xls_statusa();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_statusa();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table5"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000"> 
						<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">STATUS</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					
					$tot_jumlah = GetValueN("pegawai_master","count(1)","status_koperasi = 'YA'");
					
					$sql="select b.jenis_pegawai, count(1) jumlah
								from pegawai_master a
								left outer join master_jenis_pegawai b on a.status_pegawai=b.id
								where a.status_koperasi = 'YA'
						group by b.jenis_pegawai";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					   
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['jenis_pegawai'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_jenisa('<?=$row[jenis_pegawai]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($sum_jumlah) ?>&nbsp;&nbsp;</td>   
					   <td align="center"><?=round(($sum_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table5", 0, 0);    
				</script>    
			</td>   
		</tr>   
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP PEGAWAI TERINDEX KINERJA UNIT</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="60%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> ->  
						<a href="Javascript:cetak_xls_statusa();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_statusa();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<!--<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table5"  border="1" style="border-collapse:collapse" width="60%" align="center" bordercolor="#000000"> 
						<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">TERINDEX</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						<td width="100" bgcolor=gray align="center">PERSENTASE</td>   
					</tr>   
					<?      
					OpenDb();   
					
					$tot_jumlah = GetValueN("pegawai_master","count(1)","1=1");
					
					$sql="select index_unit, count(1) jumlah
								from pegawai_master 
						group by index_unit";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $persentase = round(($row[jumlah] / $tot_jumlah) * 100,2); 
					   
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="left"><?= $row['index_unit'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_index('<?=$row["index_unit"]?>')"> <font color=blue><?= fnumber($row['jumlah']) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   <td align="right"><?= $persentase ?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($tot_jumlah) ?>&nbsp;&nbsp;</td>   
					   <td align="center"><?=round(($tot_jumlah / $tot_jumlah) * 100,2)?>&nbsp;&nbsp;&nbsp;%</td>   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table5", 0, 0);    
				</script>    
			</td>   
		</tr>   
		
		<tr>
			<td align="left" valign="top">   
				<center><br/><br/><font size="4"><strong>REKAP JUMLAH PEGAWAI SETIAP TAHUN</strong></font><br/></center>
				<br/><br /></font>
				<table border="0" style="border-collapse:collapse" width="30%" align="center">
					<tr>   
						<td COLSPAN=4 align="right">   
						<!--<a href="Javascript:cetak_pdf();"><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->  
						<!--<a href="Javascript:cetak_xls_statusa();"><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> 
						<a href="Javascript:view_grafik_statusa();"><img src="../images/ico/graph.ico" border="0"/>View Grafik</a> 
						<a href="Javascript:window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
						<a href="Javascript:refresh();"><img src="../images/ico/refresh.png" border="0"/>Refresh</a>-->
						</td>   
					</tr>
				</table>		
				<table class="tab" id="table5"  border="1" style="border-collapse:collapse" width="30%" align="center" bordercolor="#000000"> 
						<tr bgcolor=gray height="30">   
						<td width="4%" bgcolor=gray align="center">No</td>   
						<td width="*" bgcolor=gray align="center">TAHUN</td>   
						<td width="100" bgcolor=gray align="center">JUMLAH</td>   
						
					</tr>   
					<?      
					OpenDb();   
					
					$tot_jumlah = GetValueN("pegawai_master","count(1)","status_koperasi = 'YA'");
					
					$sql="select distinct(substr(tanggal_mulai_tugas,1,4)) tahun from pegawai_master_v_all where tanggal_mulai_tugas <> '0000-00-00' order by substr(tanggal_mulai_tugas,1,4)";   
				 
					$result=QueryDb($sql);   
					$cnt = 0;   
				 
					$sum_jumlah = 0;
					while ($row = mysql_fetch_array($result))  {
					   $sum_jumlah = $sum_jumlah+ $row[jumlah];
					   $unit = GetValueC("master_unit","unit","unit='$row[unit]'");
					   $jumlah = GetValueN("pegawai_master_v_all","count(*)","tanggal_mulai_tugas <= '$row[tahun].-12-31' and tanggal_mulai_tugas <> '0000-00-00' and (substr(tgl_keluar,1,4) > '$row[tahun]' or tgl_keluar = '')");
				   
					?>   
					<tr height="25">   
					   <td align="center"><?= ++$cnt ?></td>   
					   <td align="center"><?= $row['tahun'] ?></td>   
					   <td align="center">
					   <a href="Javascript:view_jum_pegawai('<?=$row[tahun]?>')"> <font color=blue><?= fnumber($jumlah) ?></font></a>
					   &nbsp;&nbsp;</td>   
					   
					</tr>   
					<?} CloseDb();?>       
					<tr bgcolor=gray height="25">   
					   <td align="center"></td>   
					   <td align="right">&nbsp;&nbsp;</td>   
					   <td align="center"><?= fnumber($a) ?>&nbsp;&nbsp;</td>   
					   
					</tr>   
				</table>   
				<script language="JavaScript">    
				Tables("table5", 0, 0);    
				</script>    
			</td>   
		</tr>  
	<!-- END TABLE CENTER -->       
	</table>   
</body>   
</html>   
<?   
CloseDb();   
?>   
