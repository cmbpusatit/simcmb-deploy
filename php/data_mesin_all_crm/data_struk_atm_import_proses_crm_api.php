<?php     
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");
$s_user = $_REQUEST['login'];  
$tanggal_isi=$_REQUEST["tanggal_isi"];
$cabang=$_REQUEST["cabang"];
mysqli_query($koneksi,"delete from file_upload_crm where created_by='$s_user'");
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
		mysqli_query($koneksi,"insert into file_upload_crm set dir='$fileName',created_by='$s_user'");
		$move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../RBC_CRM/".$cabang."/".$fileName);  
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
mysqli_query($koneksi,"truncate table data_struk_atm_rowdata_crm_".$s_user."");
mysqli_query($koneksi,"insert into data_struk_atm_ej_recon_crm set cabang='$cabang', tanggal_ej='$tanggal_isi', created_date='$created_date',created_by='$s_user'");
$id_proses = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","max(id_proses)","cabang='$cabang' and created_by='$s_user'");
$folder = "../../RBC_CRM/".$cabang."/";
$folder_bck = "../../RBC_BACKUP_CRM/";

$dirnamenya = $folder_bck.$periode."/";

if (!file_exists($dirnamenya)) {
    mkdir($folder_bck.$periode);
} 

$folder_bck_ok = "../../RBC_BACKUP_CRM/".$periode."/";
$start_upload  = date("Y-m-d H:i:s");    
$no = 0;
$nama_file=array();

$q="select dir from file_upload_crm where created_by='$s_user' order by dir asc";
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
			$rs = mysqli_query($koneksi,"insert into data_struk_atm_rowdata_crm_".$s_user." set id_proses='$id_proses',cabang='$cabang',created_date='$created_date',nama_file='$entry', txt='$value'");
		}
		unlink($folder.$filename);
	}

}

$oksukses = $no;
$okgagal = 0;

include "01_01_proc_pengisian.php";
include "01_02_proc_setoran.php";
include "01_02_proc_deposit.php";
include "01_03_proc_penarikan.php";
include "01_04_proc_ej_recon_crm.php";

$selesai=1;
if ($selesai) {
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