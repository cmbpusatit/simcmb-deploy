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

$nama_file = "";  
if (isset($_REQUEST["nama_file"]))  
  $nama_file=$_REQUEST["nama_file"];

$tanggal = "";  
if (isset($_REQUEST["tanggal"]))  
  $tanggal=$_REQUEST["tanggal"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$tanggal_trans = "";  
if (isset($_REQUEST["tanggal_trans"]))  
  $tanggal_trans=$_REQUEST["tanggal_trans"];

$waktu = "";  
if (isset($_REQUEST["waktu"]))  
  $waktu=$_REQUEST["waktu"];

$record = "";  
if (isset($_REQUEST["record"]))  
  $record=$_REQUEST["record"];

$nominal_penarikan = "";  
if (isset($_REQUEST["nominal_penarikan"]))  
  $nominal_penarikan=$_REQUEST["nominal_penarikan"];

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

$sql = "select * from data_struk_atm_penarikan where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id = $row[id];  
     $nama_file = $row[nama_file];  
     $tanggal = $row[tanggal];  
     $id_atm = $row[id_atm];  
     $tanggal_trans = $row[tanggal_trans];  
     $waktu = $row[waktu];  
     $record = $row[record];  
     $nominal_penarikan = $row[nominal_penarikan];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_struk_atm_penarikan.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%nama_file%"	, $nama_file, $document);

	$document = str_replace("%tanggal%"	, $tanggal, $document);

	$document = str_replace("%id_atm%"	, $id_atm, $document);

	$document = str_replace("%tanggal_trans%"	, $tanggal_trans, $document);

	$document = str_replace("%waktu%"	, $waktu, $document);

	$document = str_replace("%record%"	, $record, $document);

	$document = str_replace("%nominal_penarikan%"	, $nominal_penarikan, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_struk_atm_penarikan_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
