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

$tanggal = "";  
if (isset($_REQUEST["tanggal"]))  
  $tanggal=$_REQUEST["tanggal"];

$type_file = "";  
if (isset($_REQUEST["type_file"]))  
  $type_file=$_REQUEST["type_file"];

$nama_file = "";  
if (isset($_REQUEST["nama_file"]))  
  $nama_file=$_REQUEST["nama_file"];

$txt = "";  
if (isset($_REQUEST["txt"]))  
  $txt=$_REQUEST["txt"];

$txt2 = "";  
if (isset($_REQUEST["txt2"]))  
  $txt2=$_REQUEST["txt2"];

$txt3 = "";  
if (isset($_REQUEST["txt3"]))  
  $txt3=$_REQUEST["txt3"];

$txt4 = "";  
if (isset($_REQUEST["txt4"]))  
  $txt4=$_REQUEST["txt4"];

$txt5 = "";  
if (isset($_REQUEST["txt5"]))  
  $txt5=$_REQUEST["txt5"];

$txt6 = "";  
if (isset($_REQUEST["txt6"]))  
  $txt6=$_REQUEST["txt6"];

$txt7 = "";  
if (isset($_REQUEST["txt7"]))  
  $txt7=$_REQUEST["txt7"];

$txt8 = "";  
if (isset($_REQUEST["txt8"]))  
  $txt8=$_REQUEST["txt8"];

$txt9 = "";  
if (isset($_REQUEST["txt9"]))  
  $txt9=$_REQUEST["txt9"];

$txt10 = "";  
if (isset($_REQUEST["txt10"]))  
  $txt10=$_REQUEST["txt10"];

$txt11 = "";  
if (isset($_REQUEST["txt11"]))  
  $txt11=$_REQUEST["txt11"];

$txt12 = "";  
if (isset($_REQUEST["txt12"]))  
  $txt12=$_REQUEST["txt12"];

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

$sql = "select * from data_struk_atm where id = '$id'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id = $row[id];  
     $tanggal = $row[tanggal];  
     $type_file = $row[type_file];  
     $nama_file = $row[nama_file];  
     $txt = $row[txt];  
     $txt2 = $row[txt2];  
     $txt3 = $row[txt3];  
     $txt4 = $row[txt4];  
     $txt5 = $row[txt5];  
     $txt6 = $row[txt6];  
     $txt7 = $row[txt7];  
     $txt8 = $row[txt8];  
     $txt9 = $row[txt9];  
     $txt10 = $row[txt10];  
     $txt11 = $row[txt11];  
     $txt12 = $row[txt12];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_struk_atm.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id%"	, $id, $document);

	$document = str_replace("%tanggal%"	, $tanggal, $document);

	$document = str_replace("%type_file%"	, $type_file, $document);

	$document = str_replace("%nama_file%"	, $nama_file, $document);

	$document = str_replace("%txt%"	, $txt, $document);

	$document = str_replace("%txt2%"	, $txt2, $document);

	$document = str_replace("%txt3%"	, $txt3, $document);

	$document = str_replace("%txt4%"	, $txt4, $document);

	$document = str_replace("%txt5%"	, $txt5, $document);

	$document = str_replace("%txt6%"	, $txt6, $document);

	$document = str_replace("%txt7%"	, $txt7, $document);

	$document = str_replace("%txt8%"	, $txt8, $document);

	$document = str_replace("%txt9%"	, $txt9, $document);

	$document = str_replace("%txt10%"	, $txt10, $document);

	$document = str_replace("%txt11%"	, $txt11, $document);

	$document = str_replace("%txt12%"	, $txt12, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_struk_atm_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
