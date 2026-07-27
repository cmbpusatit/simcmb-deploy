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

$id_kendaraan = "";  
if (isset($_REQUEST["id_kendaraan"]))  
  $id_kendaraan=$_REQUEST["id_kendaraan"];

$jenis_kendaraan = "";  
if (isset($_REQUEST["jenis_kendaraan"]))  
  $jenis_kendaraan=$_REQUEST["jenis_kendaraan"];

$nomor_polisi = "";  
if (isset($_REQUEST["nomor_polisi"]))  
  $nomor_polisi=$_REQUEST["nomor_polisi"];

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

$sql = "select * from data_kendaraan where id_kendaraan = '$id_kendaraan'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id_kendaraan = $row[id_kendaraan];  
     $jenis_kendaraan = $row[jenis_kendaraan];  
     $nomor_polisi = $row[nomor_polisi];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_kendaraan.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id_kendaraan%"	, $id_kendaraan, $document);

	$document = str_replace("%jenis_kendaraan%"	, $jenis_kendaraan, $document);

	$document = str_replace("%nomor_polisi%"	, $nomor_polisi, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_kendaraan_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
