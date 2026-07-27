<?php            
require_once("../../include/mainconfig.php");   
require_once("../../include/common.php");   
$mysqlconnection = @mysql_connect($db_host, $db_user, $db_pass); 
$select = @mysql_select_db($db_name, $mysqlconnection) or trigger_error("Can not open the database", E_USER_ERROR); 
                            
	Function GetValue($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysqli_query($koneksi,$sql);                  
		$row_get_value = mysql_fetch_row($result_get_value);       
		return $row_get_value[0];
	}                             

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$realisasi_tanggal = "";  
if (isset($_REQUEST["realisasi_tanggal"]))  
  $realisasi_tanggal=$_REQUEST["realisasi_tanggal"];

$scheduler = "";  
if (isset($_REQUEST["scheduler"]))  
  $scheduler=$_REQUEST["scheduler"];

$pengisian_cpc = "";  
if (isset($_REQUEST["pengisian_cpc"]))  
  $pengisian_cpc=$_REQUEST["pengisian_cpc"];

$cr = "";  
if (isset($_REQUEST["cr"]))  
  $cr=$_REQUEST["cr"];

$penyerahan_kuncen = "";  
if (isset($_REQUEST["penyerahan_kuncen"]))  
  $penyerahan_kuncen=$_REQUEST["penyerahan_kuncen"];

$pengembalian_kuncen = "";  
if (isset($_REQUEST["pengembalian_kuncen"]))  
  $pengembalian_kuncen=$_REQUEST["pengembalian_kuncen"];

$return_cpc = "";  
if (isset($_REQUEST["return_cpc"]))  
  $return_cpc=$_REQUEST["return_cpc"];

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

$sql = "select * from rpt_rekap_penggunaan_v where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id = $row[id];  
     $cabang = $row[cabang];  
     $realisasi_tanggal = $row[realisasi_tanggal];  
     $scheduler = $row[scheduler];  
     $pengisian_cpc = $row[pengisian_cpc];  
     $cr = $row[cr];  
     $penyerahan_kuncen = $row[penyerahan_kuncen];  
     $pengembalian_kuncen = $row[pengembalian_kuncen];  
     $return_cpc = $row[return_cpc];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_rpt_rekap_penggunaan_v.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%cabang%"	, $cabang, $document);

	$document = str_replace("%realisasi_tanggal%"	, $realisasi_tanggal, $document);

	$document = str_replace("%scheduler%"	, $scheduler, $document);

	$document = str_replace("%pengisian_cpc%"	, $pengisian_cpc, $document);

	$document = str_replace("%cr%"	, $cr, $document);

	$document = str_replace("%penyerahan_kuncen%"	, $penyerahan_kuncen, $document);

	$document = str_replace("%pengembalian_kuncen%"	, $pengembalian_kuncen, $document);

	$document = str_replace("%return_cpc%"	, $return_cpc, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=rpt_rekap_penggunaan_v_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
