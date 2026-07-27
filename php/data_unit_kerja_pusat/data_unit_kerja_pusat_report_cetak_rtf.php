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

$unit_kerja = "";  
if (isset($_REQUEST["unit_kerja"]))  
  $unit_kerja=$_REQUEST["unit_kerja"];

$nama_unit_kerja = "";  
if (isset($_REQUEST["nama_unit_kerja"]))  
  $nama_unit_kerja=$_REQUEST["nama_unit_kerja"];

$kepala_unit = "";  
if (isset($_REQUEST["kepala_unit"]))  
  $kepala_unit=$_REQUEST["kepala_unit"];

$telp_unit = "";  
if (isset($_REQUEST["telp_unit"]))  
  $telp_unit=$_REQUEST["telp_unit"];

$email_unit = "";  
if (isset($_REQUEST["email_unit"]))  
  $email_unit=$_REQUEST["email_unit"];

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

$sql = "select * from data_unit_kerja_pusat where unit_kerja = '$unit_kerja'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $unit_kerja = $row[unit_kerja];  
     $nama_unit_kerja = $row[nama_unit_kerja];  
     $kepala_unit = $row[kepala_unit];  
     $telp_unit = $row[telp_unit];  
     $email_unit = $row[email_unit];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_unit_kerja_pusat.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%unit_kerja%"	, $unit_kerja, $document);

	$document = str_replace("%nama_unit_kerja%"	, $nama_unit_kerja, $document);

	$document = str_replace("%kepala_unit%"	, $kepala_unit, $document);

	$document = str_replace("%telp_unit%"	, $telp_unit, $document);

	$document = str_replace("%email_unit%"	, $email_unit, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_unit_kerja_pusat_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
