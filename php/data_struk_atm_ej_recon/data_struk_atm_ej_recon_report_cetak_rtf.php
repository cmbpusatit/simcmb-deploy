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

$id_proses = "";  
if (isset($_REQUEST["id_proses"]))  
  $id_proses=$_REQUEST["id_proses"];

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$tanggal_ej = "";  
if (isset($_REQUEST["tanggal_ej"]))  
  $tanggal_ej=$_REQUEST["tanggal_ej"];

$pengisian_waktu = "";  
if (isset($_REQUEST["pengisian_waktu"]))  
  $pengisian_waktu=$_REQUEST["pengisian_waktu"];

$pengisian_nominal = "";  
if (isset($_REQUEST["pengisian_nominal"]))  
  $pengisian_nominal=$_REQUEST["pengisian_nominal"];

$return_tanggal = "";  
if (isset($_REQUEST["return_tanggal"]))  
  $return_tanggal=$_REQUEST["return_tanggal"];

$return_nominal = "";  
if (isset($_REQUEST["return_nominal"]))  
  $return_nominal=$_REQUEST["return_nominal"];

$remaining_bc = "";  
if (isset($_REQUEST["remaining_bc"]))  
  $remaining_bc=$_REQUEST["remaining_bc"];

$remaining_ej = "";  
if (isset($_REQUEST["remaining_ej"]))  
  $remaining_ej=$_REQUEST["remaining_ej"];

$selisih_fisik_bc = "";  
if (isset($_REQUEST["selisih_fisik_bc"]))  
  $selisih_fisik_bc=$_REQUEST["selisih_fisik_bc"];

$selisih_fisik_ej = "";  
if (isset($_REQUEST["selisih_fisik_ej"]))  
  $selisih_fisik_ej=$_REQUEST["selisih_fisik_ej"];

$penarikan_start = "";  
if (isset($_REQUEST["penarikan_start"]))  
  $penarikan_start=$_REQUEST["penarikan_start"];

$penarikan_end = "";  
if (isset($_REQUEST["penarikan_end"]))  
  $penarikan_end=$_REQUEST["penarikan_end"];

$penarikan_nominal = "";  
if (isset($_REQUEST["penarikan_nominal"]))  
  $penarikan_nominal=$_REQUEST["penarikan_nominal"];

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

$sql = "select * from data_struk_atm_ej_recon where id_proses = '$id_proses'";    
 $rs = mysqli_query($koneksi,$sql);                                                    
 while ($row = mysqli_fetch_array($rs))                                          
 {                                                                                 
     $id_proses = $row[id_proses];  
     $cabang = $row[cabang];  
     $id_atm = $row[id_atm];  
     $denom = $row[denom];  
     $lokasi = $row[lokasi];  
     $tanggal_ej = $row[tanggal_ej];  
     $pengisian_waktu = $row[pengisian_waktu];  
     $pengisian_nominal = $row[pengisian_nominal];  
     $return_tanggal = $row[return_tanggal];  
     $return_nominal = $row[return_nominal];  
     $remaining_bc = $row[remaining_bc];  
     $remaining_ej = $row[remaining_ej];  
     $selisih_fisik_bc = $row[selisih_fisik_bc];  
     $selisih_fisik_ej = $row[selisih_fisik_ej];  
     $penarikan_start = $row[penarikan_start];  
     $penarikan_end = $row[penarikan_end];  
     $penarikan_nominal = $row[penarikan_nominal];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  

}    
       
	//$document = file_get_contents("template_data_struk_atm_ej_recon.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");

	$document = str_replace("%id_proses%"	, $id_proses, $document);

	$document = str_replace("%cabang%"	, $cabang, $document);

	$document = str_replace("%id_atm%"	, $id_atm, $document);

	$document = str_replace("%denom%"	, $denom, $document);

	$document = str_replace("%lokasi%"	, $lokasi, $document);

	$document = str_replace("%tanggal_ej%"	, $tanggal_ej, $document);

	$document = str_replace("%pengisian_waktu%"	, $pengisian_waktu, $document);

	$document = str_replace("%pengisian_nominal%"	, $pengisian_nominal, $document);

	$document = str_replace("%return_tanggal%"	, $return_tanggal, $document);

	$document = str_replace("%return_nominal%"	, $return_nominal, $document);

	$document = str_replace("%remaining_bc%"	, $remaining_bc, $document);

	$document = str_replace("%remaining_ej%"	, $remaining_ej, $document);

	$document = str_replace("%selisih_fisik_bc%"	, $selisih_fisik_bc, $document);

	$document = str_replace("%selisih_fisik_ej%"	, $selisih_fisik_ej, $document);

	$document = str_replace("%penarikan_start%"	, $penarikan_start, $document);

	$document = str_replace("%penarikan_end%"	, $penarikan_end, $document);

	$document = str_replace("%penarikan_nominal%"	, $penarikan_nominal, $document);

	$document = str_replace("%remark%"	, $remark, $document);

	$document = str_replace("%created_by%"	, $created_by, $document);

	$document = str_replace("%created_date%"	, $created_date, $document);

	$document = str_replace("%updated_by%"	, $updated_by, $document);

	$document = str_replace("%updated_date%"	, $updated_date, $document);

$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename=data_struk_atm_ej_recon_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
