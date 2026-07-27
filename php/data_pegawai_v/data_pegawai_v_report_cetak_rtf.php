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

$id_pegawai = "";  
if (isset($_REQUEST["id_pegawai"]))  
  $id_pegawai=$_REQUEST["id_pegawai"];

$nama_pegawai = "";  
if (isset($_REQUEST["nama_pegawai"]))  
  $nama_pegawai=$_REQUEST["nama_pegawai"];

$nik = "";  
if (isset($_REQUEST["nik"]))  
  $nik=$_REQUEST["nik"];

$no_ktp = "";  
if (isset($_REQUEST["no_ktp"]))  
  $no_ktp=$_REQUEST["no_ktp"];

$jabatan = "";  
if (isset($_REQUEST["jabatan"]))  
  $jabatan=$_REQUEST["jabatan"];

$kelamin = "";  
if (isset($_REQUEST["kelamin"]))  
  $kelamin=$_REQUEST["kelamin"];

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

$sql = "select * from data_pegawai_v where id_pegawai = '$id_pegawai'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id_pegawai = $row[id_pegawai];  
     $nama_pegawai = $row[nama_pegawai];  
     $nik = $row[nik];  
     $no_ktp = $row[no_ktp];  
     $jabatan = $row[jabatan];  
     $kelamin = $row[kelamin];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_pegawai_v.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id_pegawai%"	, $id_pegawai, $document);

	$document = str_replace("%nama_pegawai%"	, $nama_pegawai, $document);

	$document = str_replace("%nik%"	, $nik, $document);

	$document = str_replace("%no_ktp%"	, $no_ktp, $document);

	$document = str_replace("%jabatan%"	, $jabatan, $document);

	$document = str_replace("%kelamin%"	, $kelamin, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_pegawai_v_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
