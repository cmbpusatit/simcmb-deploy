<?php     
set_time_limit(60000000000);
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");      
$s_user = $_REQUEST['login'];  
$tanggal_isi=$_REQUEST["tanggal_isi"];
$cabang=$_REQUEST["cabang"];
mysqli_query($koneksi,"truncate table file_upload_3");
for ($i = 0; $i < count($_FILES['userfile']['name']); $i++) 
{

	$fileName = $_FILES["userfile"]["name"][$i];  
	$fileSize = $_FILES["userfile"]["size"][$i];  
	$fileError = $_FILES["userfile"]["error"][$i];  
	$fileType = strtoupper(substr($fileName,-3));
	if($fileSize > 0)
	{  
		$created  = date("YmdHis");   
		$fileName = $created."_".$s_user."_".$fileName;
		mysqli_query($koneksi,"insert into file_upload_3 set dir='$fileName'");
		$move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../RBC/".$cabang."/".$fileName);  
		if($move)
		{
			$fileName=$fileName;
		}
		else
		{
			$fileName="xxx";
		}  
	}
	else
	{
		$fileName="xxx";
	}  	

}
$oksukses=0;
$okgagal=0;
$error="";
$periode  = date("Ymd");   
$created_date  = date("Y-m-d H:i:s");   
mysqli_query($koneksi,"truncate table data_struk_atm_rowdata_test");
mysqli_query($koneksi,"insert into data_struk_atm_ej_recon set cabang='$cabang', tanggal_ej='$tanggal_isi', created_date='$created_date',created_by='$s_user'");
$id_proses = GetValue_New($koneksi,"data_struk_atm_ej_recon","max(id_proses)","cabang='$cabang'");
$folder = "../../RBC/".$cabang."/";
$folder_bck = "../../RBC_BACKUP/";

$dirnamenya = $folder_bck.$periode."/";

if (!file_exists($dirnamenya)) {
    mkdir($folder_bck.$periode);
} 

$folder_bck_ok = "../../RBC_BACKUP/".$periode."/";
$start_upload  = date("Y-m-d H:i:s");    
$no = 0;
$nama_file=array();

$q="select dir from file_upload_3 order by dir asc";
$sql=mysqli_query($koneksi,$q);
while($data=mysqli_fetch_array($sql)){
	$entry=$data['dir'];
	if ($entry != "." && $entry != "..") {
		$filename = $entry;
		$newphrase = file_get_contents($folder.$filename);
		$newphrase = preg_replace('/\015/', '<br>', $newphrase);
		$newphrase = str_replace('','',$newphrase);
		$newphrase = explode('<br>',$newphrase);	
		foreach($newphrase as $value_ori){
			$no = $no + 1;
			$created_date  = date("Y-m-d H:i:s");    
			$value = str_replace("'","`",$value_ori);
			$rs = mysqli_query($koneksi,"insert into data_struk_atm_rowdata_test set id_proses='$id_proses',cabang='$cabang',created_date='$created_date',nama_file='$entry', txt='$value'");
		}
		unlink($folder.$filename);
	}

}

$oksukses = $no;
$okgagal = 0;

$backup="_02102020";

include "02_proc_rowdata_spv".$backup.".php";
include "03_proc_rowdata_tarik".$backup.".php";
include "04_proc_rowdata_amount".$backup.".php";  
include "05_proc_rowdata_pengisian".$backup.".php"; 
include "04_proc_rowdata_note_present".$backup.".php";  
include "06_proc_ej_recon".$backup.".php";

$sql = "call proc_data_struk_atm_ej_recon_nominal($id_proses)";
$terakhir=mysqli_query($koneksi,$sql);   

if ($terakhir) {
	$da = array(
		"redirect" => true,
		"msg" => 'Sukses Upload Data'
	);
	echo json_encode($da);
	die;
}else{
	$msg='error';
	$da = array(

		"msg"       => ''.$msg.'',

		"msg_error" => '{"global_msg":"'.$msg.'"}',

		"error"     => true
	);
	echo json_encode($da);
	die;
}

?>