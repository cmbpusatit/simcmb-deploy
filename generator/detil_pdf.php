<?
$isi = '<?   
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
//require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
//require_once("../../include/sessioninfo.php");  
  
$mysqlconnection = @mysql_connect($db_host, $db_user, $db_pass);  
$select = @mysql_select_db($db_name, $mysqlconnection) or trigger_error("Can not open the database", E_USER_ERROR);  
  
	Function GetValue($tablename, $column, $where) {  
		$sql = "SELECT $column FROM $tablename WHERE $where";  
		$result_get_value = mysql_query($sql);  
		$row_get_value = mysql_fetch_row($result_get_value);  
		return $row_get_value[0];  
	}  
    
$progress_id ="";   
if (isset($_REQUEST["progress_id"]))   
  $progress_id=$_REQUEST["progress_id"];   
  $progress_id = fn_decrypt($progress_id);
    
function GetTextTgl($tanggal) 
	{ 
	#$tanggal = YYYY-MM-DD 
	$tgl=substr($tanggal,8,2); 
	$bulan=substr($tanggal,5,2); 
	$tahun=substr($tanggal,0,4); 
	 
	$strhasil = $tgl."-".$bulan."-".$tahun; 
	return $strhasil; 
	} 
 
  
require_once("../../tcpdf/tcpdf.php");  
// create new PDF document  
//$pdf = new TCPDF($PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);  
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, "UTF-8", false);  
$pdf->SetCreator(PDF_CREATOR);  
$pdf->SetAuthor("CodeDB.co");  
$pdf->SetTitle("Sb Donasi Progress");  
$pdf->SetSubject("Sb Donasi Progress"); 
$pdf->SetKeywords("TCPDF, PDF, example, test, guide"); 
 
// set default header data 
$PDF_HEADER_STRING ="\nSB DONASI PROGRESS"; 
$PDF_HEADER_TITLE ="SYIFA BISA"; 
$PDF_HEADER_LOGO = "../../../images/logo.png"; 
$PDF_HEADER_LOGO_WIDTH ="20"; 
$pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING); 
 
$PDF_MARGIN_TOP = "37"; 
$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT); 
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER); 
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER); 
 
// set auto page breaks 
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM); 
 
// set image scale factor 
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO); 
 
// set some language-dependent strings (optional) 
if (@file_exists(dirname(__FILE__)."/lang/eng.php")) { 
    require_once(dirname(__FILE__)."/lang/eng.php"); 
    $pdf->setLanguageArray($l); 
} 
 
// add a page 
$pdf->AddPage(); 
 
//$pdf->Write(0, "Example of HTML tables", "", 0, "L", true, 0, false, false, 0); 
$pdf->SetFont("helvetica", "", 10); 
 
$sql ="select * from sb_donasi_progress where progress_id = \'$progress_id\'";    
$result =mysql_query($sql);    
while ($row = @mysql_fetch_array($result))    
{    
  $progress_id=$row[progress_id];
  $donasi_id=$row[donasi_id];
  $foto=$row[foto];
  $catatan_progress=$row[catatan_progress];
  $remark=$row[remark];
  $created_by=$row[created_by];
  $created_date=$row[created_date];
  $updated_by=$row[updated_by];
  $updated_date=$row[updated_date];
}    
    
$tbl = <<<EOD
<table cellspacing="0" cellpadding="1" border="0">
  <tr height=25>
	<td width="20px" align="left">1</td>
	<td width="200px" align="left">Progress Id</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$progress_id</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">2</td>
	<td width="200px" align="left">Donasi Id</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$donasi_id</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">3</td>
	<td width="200px" align="left">Foto</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$foto</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">4</td>
	<td width="200px" align="left">Catatan Progress</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$catatan_progress</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">5</td>
	<td width="200px" align="left">Remark</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$remark</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">6</td>
	<td width="200px" align="left">Created By</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$created_by</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">7</td>
	<td width="200px" align="left">Created Date</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$created_date</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">8</td>
	<td width="200px" align="left">Updated By</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$updated_by</td>
	</tr>
  <tr height=25>
	<td width="20px" align="left">9</td>
	<td width="200px" align="left">Updated Date</td>
	<td width="20px" align="left">:</td>
	<td width="*" >$updated_date</td>
	</tr>
</table>
EOD;

$pdf->writeHTML($tbl, true, false, false, false, \'\');


//$pdf->AddPage();
ob_end_clean();
//Close and output PDF document
$pdf->Output("sb_donasi_progress.pdf", "I");
?>

';
$file = "output/".$nama_table."/".$nama_table."_detil_pdf.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>