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

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$limit_amount = "";  
if (isset($_REQUEST["limit_amount"]))  
  $limit_amount=$_REQUEST["limit_amount"];

$rv_cassette_1 = "";  
if (isset($_REQUEST["rv_cassette_1"]))  
  $rv_cassette_1=$_REQUEST["rv_cassette_1"];

$rv_cassette_2 = "";  
if (isset($_REQUEST["rv_cassette_2"]))  
  $rv_cassette_2=$_REQUEST["rv_cassette_2"];

$rv_cassette_3 = "";  
if (isset($_REQUEST["rv_cassette_3"]))  
  $rv_cassette_3=$_REQUEST["rv_cassette_3"];

$rv_cassette_4 = "";  
if (isset($_REQUEST["rv_cassette_4"]))  
  $rv_cassette_4=$_REQUEST["rv_cassette_4"];

$kunci_atm = "";  
if (isset($_REQUEST["kunci_atm"]))  
  $kunci_atm=$_REQUEST["kunci_atm"];

$kartu_admin = "";  
if (isset($_REQUEST["kartu_admin"]))  
  $kartu_admin=$_REQUEST["kartu_admin"];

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

$sql = "select * from data_mesin_all where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $cabang = $row[cabang];  
     $id = $row[id];  
     $id_atm = $row[id_atm];  
     $denom = $row[denom];  
     $lokasi = $row[lokasi];  
     $limit_amount = $row[limit_amount];  
     $rv_cassette_1 = $row[rv_cassette_1];  
     $rv_cassette_2 = $row[rv_cassette_2];  
     $rv_cassette_3 = $row[rv_cassette_3];  
     $rv_cassette_4 = $row[rv_cassette_4];  
     $kunci_atm = $row[kunci_atm];  
     $kartu_admin = $row[kartu_admin];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_mesin_all.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%cabang%"	, $cabang, $document);

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%id_atm%"	, $id_atm, $document);

	$document = str_replace("%denom%"	, $denom, $document);

	$document = str_replace("%lokasi%"	, $lokasi, $document);

	$document = str_replace("%limit_amount%"	, $limit_amount, $document);

	$document = str_replace("%rv_cassette_1%"	, $rv_cassette_1, $document);

	$document = str_replace("%rv_cassette_2%"	, $rv_cassette_2, $document);

	$document = str_replace("%rv_cassette_3%"	, $rv_cassette_3, $document);

	$document = str_replace("%rv_cassette_4%"	, $rv_cassette_4, $document);

	$document = str_replace("%kunci_atm%"	, $kunci_atm, $document);

	$document = str_replace("%kartu_admin%"	, $kartu_admin, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_mesin_all_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
