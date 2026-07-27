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

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$tanggal_isi = "";  
if (isset($_REQUEST["tanggal_isi"]))  
  $tanggal_isi=$_REQUEST["tanggal_isi"];

$tanggal_return = "";  
if (isset($_REQUEST["tanggal_return"]))  
  $tanggal_return=$_REQUEST["tanggal_return"];

$jumlah_return = "";  
if (isset($_REQUEST["jumlah_return"]))  
  $jumlah_return=$_REQUEST["jumlah_return"];

$bill_count = "";  
if (isset($_REQUEST["bill_count"]))  
  $bill_count=$_REQUEST["bill_count"];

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

$sql = "select * from rbc_return_bc where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id = $row[id];  
     $id_atm = $row[id_atm];  
     $lokasi = $row[lokasi];  
     $denom = $row[denom];  
     $tanggal_isi = $row[tanggal_isi];  
     $tanggal_return = $row[tanggal_return];  
     $jumlah_return = $row[jumlah_return];  
     $bill_count = $row[bill_count];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_rbc_return_bc.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%id_atm%"	, $id_atm, $document);

	$document = str_replace("%lokasi%"	, $lokasi, $document);

	$document = str_replace("%denom%"	, $denom, $document);

	$document = str_replace("%tanggal_isi%"	, $tanggal_isi, $document);

	$document = str_replace("%tanggal_return%"	, $tanggal_return, $document);

	$document = str_replace("%jumlah_return%"	, $jumlah_return, $document);

	$document = str_replace("%bill_count%"	, $bill_count, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=rbc_return_bc_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
