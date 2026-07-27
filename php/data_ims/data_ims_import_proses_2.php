<?php     
// require '../../include/PhpSpreadsheet/vendor/autoload.php';   

// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Reader\Xls;


// $userfile = "";  
// {
// $fileName = $_FILES["userfile"]["name"];  
// $fileSize = $_FILES["userfile"]["size"];  
// $fileError = $_FILES["userfile"]["error"];  
// $fileType = strtoupper(substr($fileName,-3));
// if($fileSize > 0 && $fileError == 0)
// {  
//   $created  = date("YmdHis");   
// 	$fileName = $created."_".$s_user."_".$fileName;
// 	$move = move_uploaded_file($_FILES["userfile"]["tmp_name"], "../../upload/".$fileName);  
// 	if($move)
// 	{
// 		$fileName=$fileName;
// 	}
// 	else
// 	{
// 		$fileName="xxx1";
// 	}  
// }
// else
// {
// 	$fileName="xxx2";
// }  
// 	$cover_foto=$fileName;
// }	



// $nama_file = $fileName;

// $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
// // lokasi file excel dari file yang di upload
// $spreadsheet = $reader->load("../../upload/".$fileName);
// $rows = $spreadsheet->getActiveSheet()->toArray();

// unset($rows[0]);
 
// $okgagal = 0;
// $oksukses = 0;
 
// foreach ($rows as $key => $value) {
//     echo str_replace('','',$value[5])." , ";
//     if($result) {
//         $oksukses++;
//     } else {
//         $okgagal++;
//         var_dump(mysqli_error($mysqli));
//     }
// }
 
// echo "<hr>";


require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../include/excel_reader2.php");


$s_user = $_SESSION['login'];  
$g_title  			= "data_ims";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$tahun=date('Y');
$bulan=date('m');
$hari=date('d')-1;
$p_tanggal =$tahun."-".$bulan."-".$hari;   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];

$p_cabang ="";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"];

$db=GetValue("database_cabang_2021_v","db_cabang","trim(nama_cabang)='$p_cabang'");

$userfile = "";  
{
$fileName = $_FILES["userfile"]["name"];  
$fileSize = $_FILES["userfile"]["size"];  
$fileError = $_FILES["userfile"]["error"];  
$fileType = strtoupper(substr($fileName,-3));
if($fileSize > 0 && $fileError == 0)
{  
  $created  = date("YmdHis");   
	$fileName = $created."_".$s_user."_".$fileName;
	$move = move_uploaded_file($_FILES["userfile"]["tmp_name"], "../../upload/".$fileName);  
	if($move)
	{
		$fileName=$fileName;
	}
	else
	{
		$fileName="xxx1";
	}  
}
else
{
	$fileName="xxx2";
}  
	$cover_foto=$fileName;
}	



$nama_file = $fileName;

// membaca file excel yang diupload
// $data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
$data = new Spreadsheet_Excel_Reader("../../upload/".$fileName); 
// membaca jumlah baris dari data excel
$baris = $data->rowcount($sheet_index=0);
 
// nilai awal counter untuk jumlah data yang sukses dan yang gagal diimport
$oksukses = 0;
$okgagal = 0;
 
// import data excel mulai baris ke-2 (karena baris pertama adalah header kolom)
$id_proses=GetValue("data_ims","ifnull(max(id_proses),0)+1","1=1");
$koneksi->query("delete from data_ims where tanggal_data='$p_tanggal' and nama_cabang='$p_cabang'");

for ($i=2; $i<=$baris; $i++)
{
	$id_problem = fn_petik(str_replace('$','',$data->val($i, 1)));
	$last_escalation = fn_petik(str_replace('$','',$data->val($i, 2)));
	$asset_type = fn_petik(str_replace('$','',$data->val($i, 3)));
	$referance_id = fn_petik(str_replace('$','',$data->val($i, 4)));
	$asset_id = fn_petik(str_replace('$','',$data->val($i, 5)));
	$category = fn_petik(str_replace('$','',$data->val($i, 6)));
	$subcategory = fn_petik(str_replace('$','',$data->val($i, 7)));
	$problem = fn_petik(str_replace('$','',$data->val($i, 8)));
	$summary = fn_petik(str_replace('$','',$data->val($i, 9)));
	$status = fn_petik(str_replace('$','',$data->val($i, 10)));
	$substatus = fn_petik(str_replace('$','',$data->val($i, 11)));
	$priority = fn_petik(str_replace('$','',$data->val($i, 12)));
	$age = fn_petik(str_replace('$','',$data->val($i, 13)));
	$created_by = fn_petik(str_replace('$','',$data->val($i, 14)));
	$create_time = fn_petik(str_replace('$','',$data->val($i, 15)));
	$assigned_party = fn_petik(str_replace('$','',$data->val($i, 16)));
	$assigned_user = fn_petik(str_replace('$','',$data->val($i, 17)));
	$updated_by = fn_petik(str_replace('$','',$data->val($i, 18)));
	$update_time = fn_petik(str_replace('$','',$data->val($i, 19)));
	$closed_by = fn_petik(str_replace('$','',$data->val($i, 20)));
	$close_time = fn_petik(str_replace('$','',$data->val($i, 21)));
	$remarks = fn_petik(str_replace('$','',$data->val($i, 22)));
	$type = fn_petik(str_replace('$','',$data->val($i, 23)));
	$primary_party = fn_petik(str_replace('$','',$data->val($i, 24)));
	$last_user_activity = fn_petik(str_replace('$','',$data->val($i, 25)));
	$resolved_date = fn_petik(str_replace('$','',$data->val($i, 26)));
	$thirdparty_ticket_id = fn_petik(str_replace('$','',$data->val($i, 27)));
	$thirdparty_ticket_status = fn_petik(str_replace('$','',$data->val($i, 28)));
	$thirdparty_ticket_substatus = fn_petik(str_replace('$','',$data->val($i, 29)));
	$thirdparty_ticket_details = fn_petik(str_replace('$','',$data->val($i, 30)));
	$location = fn_petik(str_replace('$','',$data->val($i, 31)));

  $created_by  = $_SESSION["login"];   
  $created_date  = date("Y-m-d H:i:s");

    echo $query = "insert into data_ims set  
        id_proses = '$id_proses',
        db_cabang = '$db',
        nama_cabang = '$p_cabang',
        tanggal_data='$p_tanggal',
        id_problem='$id_problem',  
        last_escalation='$last_escalation',  
        asset_type='$asset_type',  
        reference_id='$referance_id',  
        asset_id='$asset_id',  
        category= '$category',
        subcategory= '$subcategory',
        problem ='$problem',
        summary= '$summary',
        status ='$status',
        substatus= '$substatus',
        priority= '$priority',
        age ='$age',
        created_by ='$created_by',
        create_time ='$create_time',
        assigned_party= '$assigned_party',
        assigned_user= '$assigned_user',
        updated_by = '$updated_by',
        update_time= '$update_time',
        closed_by ='$closed_by',
        close_time ='$close_time',
        remarks= '$remarks',
        type ='$type',
        primary_party= '$primary_party',
        last_user_activity= '$last_user_activity',
        resolved_date= '$resolved_date',
        thirdparty_ticket_id ='$thirdparty_ticket_id',
        thirdparty_ticket_status= '$thirdparty_ticket_status',
        thirdparty_ticket_substatus= '$thirdparty_ticket_substatus',
        thirdparty_ticket_details ='$thirdparty_ticket_details',
        location ='$location',
        upload_by = '$created_by', 
        upload_date = '$created_date'"."<br><br>";     

  if ($result) $oksukses++;
  else $okgagal++;

}

unlink("../../upload/".$fileName);
?>