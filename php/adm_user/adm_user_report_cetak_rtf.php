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

$username = "";  
if (isset($_REQUEST["username"]))  
  $username=$_REQUEST["username"];

$password = "";  
if (isset($_REQUEST["password"]))  
  $password=$_REQUEST["password"];

$role_id = "";  
if (isset($_REQUEST["role_id"]))  
  $role_id=$_REQUEST["role_id"];

$id_cabang = "";  
if (isset($_REQUEST["id_cabang"]))  
  $id_cabang=$_REQUEST["id_cabang"];

$email = "";  
if (isset($_REQUEST["email"]))  
  $email=$_REQUEST["email"];

$nama = "";  
if (isset($_REQUEST["nama"]))  
  $nama=$_REQUEST["nama"];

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

$sql = "select * from adm_user where username = '$username'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $username = $row[username];  
     $password = $row[password];  
     $role_id = $row[role_id];  
     $id_cabang = $row[id_cabang];  
     $email = $row[email];  
     $nama = $row[nama];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_adm_user.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%username%"	, $username, $document);

	$document = str_replace("%password%"	, $password, $document);

	$document = str_replace("%role_id%"	, $role_id, $document);

	$document = str_replace("%id_cabang%"	, $id_cabang, $document);

	$document = str_replace("%email%"	, $email, $document);

	$document = str_replace("%nama%"	, $nama, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=adm_user_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
