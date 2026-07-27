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

$id_cabang = "";  
if (isset($_REQUEST["id_cabang"]))  
  $id_cabang=$_REQUEST["id_cabang"];

$nama_cabang = "";  
if (isset($_REQUEST["nama_cabang"]))  
  $nama_cabang=$_REQUEST["nama_cabang"];

$folder = "";  
if (isset($_REQUEST["folder"]))  
  $folder=$_REQUEST["folder"];

$alamat = "";  
if (isset($_REQUEST["alamat"]))  
  $alamat=$_REQUEST["alamat"];

$telp = "";  
if (isset($_REQUEST["telp"]))  
  $telp=$_REQUEST["telp"];

$fax = "";  
if (isset($_REQUEST["fax"]))  
  $fax=$_REQUEST["fax"];

$situs = "";  
if (isset($_REQUEST["situs"]))  
  $situs=$_REQUEST["situs"];

$email = "";  
if (isset($_REQUEST["email"]))  
  $email=$_REQUEST["email"];

$kepala_cabang = "";  
if (isset($_REQUEST["kepala_cabang"]))  
  $kepala_cabang=$_REQUEST["kepala_cabang"];

$nik_kepala_cabang = "";  
if (isset($_REQUEST["nik_kepala_cabang"]))  
  $nik_kepala_cabang=$_REQUEST["nik_kepala_cabang"];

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

$sql = "select * from data_cabang where id_cabang = '$id_cabang'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id_cabang = $row[id_cabang];  
     $nama_cabang = $row[nama_cabang];  
     $folder = $row[folder];  
     $alamat = $row[alamat];  
     $telp = $row[telp];  
     $fax = $row[fax];  
     $situs = $row[situs];  
     $email = $row[email];  
     $kepala_cabang = $row[kepala_cabang];  
     $nik_kepala_cabang = $row[nik_kepala_cabang];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_cabang.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id_cabang%"	, $id_cabang, $document);

	$document = str_replace("%nama_cabang%"	, $nama_cabang, $document);

	$document = str_replace("%folder%"	, $folder, $document);

	$document = str_replace("%alamat%"	, $alamat, $document);

	$document = str_replace("%telp%"	, $telp, $document);

	$document = str_replace("%fax%"	, $fax, $document);

	$document = str_replace("%situs%"	, $situs, $document);

	$document = str_replace("%email%"	, $email, $document);

	$document = str_replace("%kepala_cabang%"	, $kepala_cabang, $document);

	$document = str_replace("%nik_kepala_cabang%"	, $nik_kepala_cabang, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_cabang_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
