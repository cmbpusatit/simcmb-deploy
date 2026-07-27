<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../include/excel_reader2.php");
OpenDb();    
$s_user = $_SESSION['login'];  
$g_title  			= "data_struk_atm";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= "";
$g_hari_ini 			= "";
$id=$_REQUEST["id"];
$id_atm=$_REQUEST["id_atm"];
$tanggal=$_REQUEST["tanggal"];
$tanggal_isi=$_REQUEST["tanggal_isi"];
$type_file=$_REQUEST["type_file"];
$nama_file=$_REQUEST["nama_file"];
$txt=$_REQUEST["txt"];
$remark=$_REQUEST["remark"];
$created_by=$_REQUEST["created_by"];
$created_date=$_REQUEST["created_date"];
$updated_by=$_REQUEST["updated_by"];
$updated_date=$_REQUEST["updated_date"];
$cabang=$_REQUEST["cabang"];
$cabang=$_REQUEST["cabang2"];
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
// mysqli_query($koneksi,"insert into data_struk_atm_ej_recon_crm set cabang='$cabang', tanggal_ej='$tanggal_isi', created_date='$created_date',created_by='$s_user'");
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

$cek="_cek";

include "01_01_proc_pengisian".$cek.".php";
include "01_01_proc_pengisian_max".$cek.".php";
include "01_02_proc_setoran".$cek.".php";
include "01_02_proc_deposit".$cek.".php";
include "01_03_proc_penarikan".$cek.".php";
include "01_04_proc_ej_recon_crm".$cek.".php";

$end_proses  = date("Y-m-d H:i:s");

$jml_penarikan = GetValue_New($koneksi, "data_struk_atm_penarikan_crm", "COUNT(*)", "id_proses='$id_proses'");
$jml_setoran   = GetValue_New($koneksi, "data_struk_atm_setoran_crm",   "COUNT(*)", "id_proses='$id_proses'");
?>
<HTML>
<script language=javascript>
opener.refresh();
// window.close();
</script>
<body>
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
<TR valign=top>
	<TD colspan=2 width="100%">
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000">
    <tr><td colspan=3><h3>Proses Upload EJ CRM Selesai</h3></td></tr>
    <tr>
        <td width="60%">Jumlah baris diimport</td>
        <td width="5%">:</td>
        <td width="*"><?php echo $oksukses ?></td>
    </tr>
    <tr>
        <td>Hasil Penarikan</td>
        <td>:</td>
        <td><?php echo $jml_penarikan ?> record</td>
    </tr>
    <tr>
        <td>Hasil Setoran</td>
        <td>:</td>
        <td><?php echo $jml_setoran ?> record</td>
    </tr>
    <tr>
        <td>Petugas</td>
        <td>:</td>
        <td><?php echo $s_user ?><br>
        Start = <?php echo $start_upload ?><br>
        End   = <?php echo $end_proses ?>
        </td>
    </tr>
    <tr><td colspan=3><input type=button value="Tutup" onclick="javascript:window.close()"></td></tr>
    </table>
	</TD>
</TR>
</TABLE>
</BODY>
</HTML>
?>