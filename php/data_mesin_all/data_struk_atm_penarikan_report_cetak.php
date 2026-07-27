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

$id_proses = $_REQUEST["id_proses"];   
$jam_isi = $_REQUEST["waktu"];   
$total = $_REQUEST["total"];   

if ($op == "change")
{
	if ($status == "START")
	{
	$sql = "update data_struk_atm_ej_recon set penarikan_start='$jam_isi' where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql);
	}
	elseif ($status == "END")
	{
	$sql = "update data_struk_atm_ej_recon set penarikan_end='$jam_isi' where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql);
	}
	
	$sql = "call proc_data_struk_atm_ej_recon_nominal('$id_proses')";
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


// =========================================================================
// SUPER DEBUGGER UNIVERSAL - PARSER ATM CHECKER
// =========================================================================
$debug_ui = [];
$tbl_raw = "cmb_admin2.data_struk_atm_rowdata_test_" . $s_user;

// Ambil sampel anchor lebih banyak (misal 50) untuk mencakup semua variasi record
// Naikkan LIMIT atau hapus LIMIT agar mencakup seluruh data transaksi dalam id_proses tersebut
$q_debug = "SELECT * FROM data_struk_atm_penarikan 
      WHERE id_proses='$id_proses' 
        AND nominal_penarikan > 0 
        AND remark = 'TARIK TUNAI BERHASIL' 
      ORDER BY waktu ASC";
$res_debug = mysqli_query($koneksi, $q_debug);

if ($res_debug) {
    while ($d_row = mysqli_fetch_assoc($res_debug)) {
        $anchor_id = (int)$d_row['id'];
        $anchor_txt = $d_row['txt'];
        
        // Tarik context window yang lebih luas (Row -8 sampai Row +8) sesuai strategi dinamis
        $q_window = "SELECT id, txt FROM $tbl_raw WHERE id BETWEEN ($anchor_id - 8) AND ($anchor_id + 8) ORDER BY id ASC";
        $res_window = mysqli_query($koneksi, $q_window);
        
        $rows_context = [];
        while ($w_row = mysqli_fetch_assoc($res_window)) {
            $rows_context[(int)$w_row['id']] = $w_row['txt'];
        }
        
        // --- SIMULASI PARSER DINAMIS UNTUK MATRIKS DEBUG ---
        $v_id_atm = 'NOT FOUND';
        $v_tanggal = 'NOT FOUND';
        $v_waktu = 'NOT FOUND';
        $v_record = 'NOT FOUND';
        $v_nominal = 0;
        $status_parsing = 'REJECTED_NOT_BERHASIL';
        $reason = 'Tidak mengandung kata BERHASIL pada line anchor';

        $anchor_clean = preg_replace('/\s+/', ' ', strtoupper(trim($anchor_txt)));
        
        if (strpos($anchor_clean, 'BERHASIL') !== false) {
            $status_parsing = 'FAILED_NOMINAL_ZERO';
            $reason = 'Kata BERHASIL ditemukan, tetapi nominal gagal di-parse atau baris koordinat meleset';
            
            // Jalankan simulasi scan dinamis
            foreach ($rows_context as $ctx_id => $ctx_txt) {
                $line_txt = preg_replace('/\s+/', ' ', trim($ctx_txt));
                $line_txt_upper = strtoupper($line_txt);

                // 1. Simulasi Parse DateTime & ATM ID
                if (preg_match('/(\d{2}\/\d{2}\/\d{2})\s+(\d{2}:\d{2})\s+(S1[A-Z0-9]{6})/i', $line_txt, $m)) {
                    $raw_date = $m[1];
                    $v_tanggal = "20" . substr($raw_date, 6, 2) . "-" . substr($raw_date, 0, 2) . "-" . substr($raw_date, 3, 2);
                    $v_waktu = $v_tanggal . " " . $m[2];
                    $v_id_atm = $m[3];
                }

                // 2. Simulasi Parse Record
                if (preg_match('/(?:RECORD|RECORD\s*NO\.?)\s*(\d+)/i', $line_txt, $m_rec)) {
                    $v_record = (int)$m_rec[1];
                }

                // 3. Simulasi Parse Nominal
                if (strpos($line_txt_upper, 'NOMINAL') !== false || strpos($line_txt_upper, 'RP') !== false) {
                    if (preg_match('/RP\.?\s*([0-9]{1,3}(?:[.,][0-9]{3})*(?:[.,][0-9]{2})?)/i', $line_txt, $m_nom)) {
                        $raw_nom = trim($m_nom[1]);
                        if (preg_match('/^\d{1,3}(,\d{3})*\.\d{2}$/', $raw_nom)) {
                            $v_nominal = (float) str_replace(',', '', substr($raw_nom, 0, -3));
                        } elseif (preg_match('/^\d{1,3}(\.\d{3})*,\d{2}$/', $raw_nom)) {
                            $v_nominal = (float) str_replace('.', '', substr($raw_nom, 0, -3));
                        } else {
                            $v_nominal = (float) preg_replace('/[.,](?=\d{2}$)/', '', str_replace(['.', ','], '', $raw_nom));
                        }
                    }
                }
            }

            if ($v_nominal > 0) {
                $status_parsing = 'SUCCESS_PARSED';
                $reason = 'Semua data penarikan berhasil ditarik secara dinamis';
            }
        }

        // Mapping visual terstruktur untuk mempermudah pengecekan baris demi baris
        $visual_lines = [];
        foreach ($rows_context as $cid => $ctxt) {
            $diff = $cid - $anchor_id;
            $prefix = ($diff == 0) ? "⭐ [ANCHOR]" : "Row " . (($diff > 0) ? "+".$diff : $diff);
            $visual_lines[$prefix] = $ctxt;
        }

        $debug_ui[] = [
            'ANCHOR_ID'     => $anchor_id,
            'FILE_NAME'     => $d_row['nama_file'],
            'STATUS_PARSER' => $status_parsing,
            'REASON_LOG'    => $reason,
            'PARSED_DATA'   => [
                'ATM_ID'   => $v_id_atm,
                'WAKTU'    => $v_waktu,
                'RECORD'   => $v_record,
                'NOMINAL'  => number_format($v_nominal)
            ],
            'RAW_STRUK_SNAPSHOT' => $visual_lines
        ];
    }
}

?>   
<html>   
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
  document.location.href="data_struk_atm_penarikan_report_cetak.php?op=change&id_proses=<?php echo $id_proses?>&waktu="+waktu+"&status="+status;
}   

function change_status2(waktu,rekod){   
  var  status = document.getElementById("status"+rekod+"").value;    
  document.location.href="data_struk_atm_penarikan_report_cetak.php?op=change&id_proses=<?=$id_proses?>&waktu="+waktu+"&status="+status;
}

function muncull(id){     
  $('#status'+id+'').show();
  $('#ubbah'+id+'').hide();
}

// =========================================================================
// OUTPUT JAVASCRIPT CONSOLE
// =========================================================================
console.log('%c--- ATM REPORT DEBUGGER ACTIVE ---', 'background: #b22222; color: #fff; font-size: 14px; padding: 5px; font-weight: bold;');
console.dir(<?php echo json_encode($debug_ui); ?>);
// =========================================================================
</script> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
		<a href="data_penarikan_cetak_xls.php?id_proses=<?php echo $id_proses?>" target="_blank" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA STRUK ATM PENARIKAN</strong></font>
 </center><br /><br />   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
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
	$begining_cash = 0;
	$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_start","id_proses='$id_proses'");
	$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon","penarikan_end","id_proses='$id_proses'");
	
    $sql = "SELECT 
            nama_file, 
            tanggal, 
            id_atm, 
            tanggal_trans, 
            MAX(waktu) as waktu, 
            -- Trim spasi pada record untuk memastikan kecocokan
            TRIM(record) as record, 
            MAX(nominal_penarikan) as nominal_penarikan, 
            updated_by, 
            id_proses,
            -- Ambil remark yang paling panjang (TARIK TUNAI BERHASIL lebih panjang dari TARIK TUNAI)
            MAX(remark) as remark
        FROM data_struk_atm_penarikan 
        WHERE id_proses = '$id_proses' 
        GROUP BY 
            TRIM(record), 
            -- Grouping berdasarkan tanggal + jam + menit saja (Abaikan Detik)
            LEFT(waktu, 16) 
        ORDER BY waktu ASC";
    $result=mysqli_query($koneksi,$sql);   

  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_nominal_penarikan = 0;
           $sum_nominal_penarikan_ok = 0;
  while ($row = mysqli_fetch_array($result))  {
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
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row['nama_file']?></td>
                        <td><?php echo $row['tanggal']?></td>
                        <td><?php echo $row['id_atm']?></td>
                        <td><?php echo $row['tanggal_trans']?></td>
                        <td><?php echo $row['waktu']?></td>
                        <td <?php echo $warna?>><?php echo $row['record']?> => <?php echo $row['updated_by']?>
						<select required="" name="status" id="status<?php echo str_replace(" ","",$row['record']); ?>" onchange="change_status2('<?=$row['waktu']?>','<?php echo str_replace(' ','',$row[record]); ?>')" style="display:none">  
							<option value="" <?=StringIsSelected("", $status)?>>Default</option>  
							<option value="START" <?=StringIsSelected("START", $status)?>>START</option>  
							<option value="END" <?=StringIsSelected("END", $status)?>>END</option>  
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
						?>
						</td>
						<td align=right><?php echo number_format($row[nominal_penarikan]); ?>&nbsp;&nbsp;</td>
                        <td align="left"><?php echo  $row['remark'] ?></td>   
        </tr>   
        <?php  } ?>       
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=7> Jumlah ALL</td>   
		   				<td align=right><?php echo number_format($sum_nominal_penarikan); ?>&nbsp;&nbsp;</td>
           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
        <tr bgcolor=gray height="25">   
						<td align="center" colspan=7> Jumlah OK</td>   
		   				<td align=right><?php echo number_format($sum_nominal_penarikan_ok); ?>&nbsp;&nbsp;</td>
           <td align="right">&nbsp;&nbsp;</td>   
        </tr>   
  </table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?php  include("../common/inc_footer.php"); ?></td>     
</tr>  
</table>   
</body>   
</html>