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

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$tanggal = "";  
if (isset($_REQUEST["tanggal"]))  
  $tanggal=$_REQUEST["tanggal"];

$waktu = "";  
if (isset($_REQUEST["waktu"]))  
  $waktu=$_REQUEST["waktu"];

$cassete = "";  
if (isset($_REQUEST["cassete"]))  
  $cassete=$_REQUEST["cassete"];

$rejected = "";  
if (isset($_REQUEST["rejected"]))  
  $rejected=$_REQUEST["rejected"];

$remaining = "";  
if (isset($_REQUEST["remaining"]))  
  $remaining=$_REQUEST["remaining"];

$dispensed = "";  
if (isset($_REQUEST["dispensed"]))  
  $dispensed=$_REQUEST["dispensed"];

$total = "";  
if (isset($_REQUEST["total"]))  
  $total=$_REQUEST["total"];

$nama_file = "";  
if (isset($_REQUEST["nama_file"]))  
  $nama_file=$_REQUEST["nama_file"];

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

$sql = "select * from data_struk_atm_spv where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id = $row[id];  
     $id_atm = $row[id_atm];  
     $tanggal = $row[tanggal];  
     $waktu = $row[waktu];  
     $cassete = $row[cassete];  
     $rejected = $row[rejected];  
     $remaining = $row[remaining];  
     $dispensed = $row[dispensed];  
     $total = $row[total];  
     $nama_file = $row[nama_file];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_struk_atm_spv.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%id_atm%"	, $id_atm, $document);

	$document = str_replace("%tanggal%"	, $tanggal, $document);

	$document = str_replace("%waktu%"	, $waktu, $document);

	$document = str_replace("%cassete%"	, $cassete, $document);

	$document = str_replace("%rejected%"	, $rejected, $document);

	$document = str_replace("%remaining%"	, $remaining, $document);

	$document = str_replace("%dispensed%"	, $dispensed, $document);

	$document = str_replace("%total%"	, $total, $document);

	$document = str_replace("%nama_file%"	, $nama_file, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_struk_atm_spv_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
