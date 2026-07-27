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
$s_user = $_SESSION[login];  
$g_title  			= "data_struk_atm_ej_recon";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
$id_proses=$_REQUEST["id_proses"];
$cabang=$_REQUEST["cabang"];
$id_atm=$_REQUEST["id_atm"];
$denom=$_REQUEST["denom"];
$lokasi=$_REQUEST["lokasi"];
$tanggal_ej=$_REQUEST["tanggal_ej"];
$pengisian_waktu=$_REQUEST["pengisian_waktu"];
$pengisian_nominal=$_REQUEST["pengisian_nominal"];
$return_tanggal=$_REQUEST["return_tanggal"];
$return_nominal=$_REQUEST["return_nominal"];
$remaining_bc=$_REQUEST["remaining_bc"];
$remaining_ej=$_REQUEST["remaining_ej"];
$selisih_fisik_bc=$_REQUEST["selisih_fisik_bc"];
$selisih_fisik_ej=$_REQUEST["selisih_fisik_ej"];
$penarikan_start=$_REQUEST["penarikan_start"];
$penarikan_end=$_REQUEST["penarikan_end"];
$penarikan_nominal=$_REQUEST["penarikan_nominal"];
$remark=$_REQUEST["remark"];
$created_by=$_REQUEST["created_by"];
$created_date=$_REQUEST["created_date"];
$updated_by=$_REQUEST["updated_by"];
$updated_date=$_REQUEST["updated_date"];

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
		$fileName="xxx";
	}  
}
else
{
	$fileName="xxx";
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
$sukses = 0;
$gagal = 0;

$oksukses = 0;
$okgagal = 0;
 
// import data excel mulai baris ke-2 (karena baris pertama adalah nama kolom)
for ($i=5; $i<=$baris; $i++)
{
	$cabang = fn_petik(str_replace('$','',$data->val($i, 2)));
	$id_atm = fn_petik(str_replace('$','',$data->val($i, 3)));
	$denom = fn_petik(str_replace('$','',$data->val($i, 4)));
	$lokasi = fn_petik(str_replace('$','',$data->val($i, 5)));
	$tanggal_ej = fn_petik(str_replace('$','',$data->val($i, 6)));
	$pengisian_waktu = fn_petik(str_replace('$','',$data->val($i, 7)));
	$pengisian_nominal = fn_petik(str_replace('$','',$data->val($i, 8)));
	$return_tanggal = fn_petik(str_replace('$','',$data->val($i, 9)));
	$return_nominal = fn_petik(str_replace('$','',$data->val($i, 10)));
	$remaining_bc = fn_petik(str_replace('$','',$data->val($i, 11)));
	$remaining_ej = fn_petik(str_replace('$','',$data->val($i, 12)));
	$selisih_fisik_bc = fn_petik(str_replace('$','',$data->val($i, 13)));
	$selisih_fisik_ej = fn_petik(str_replace('$','',$data->val($i, 14)));
	$penarikan_start = fn_petik(str_replace('$','',$data->val($i, 15)));
	$penarikan_end = fn_petik(str_replace('$','',$data->val($i, 16)));
	$penarikan_nominal = fn_petik(str_replace('$','',$data->val($i, 17)));
	$remark = fn_petik(str_replace('$','',$data->val($i, 18)));

 $created_by  = $_SESSION["login"];   
 $created_date  = date("Y-m-d H:i:s");   

  $sql = "DELETE FROM data_struk_atm_ej_recon WHERE id_proses = '$id_proses'";    
  $result = mysqli_query($koneksi,$sql);    

    $query = "insert into data_struk_atm_ej_recon  set  
				 cabang = '$cabang', 
				 id_atm = '$id_atm', 
				 denom = '$denom', 
				 lokasi = '$lokasi', 
				 tanggal_ej = '$tanggal_ej', 
				 pengisian_waktu = '$pengisian_waktu', 
				 pengisian_nominal = '$pengisian_nominal', 
				 return_tanggal = '$return_tanggal', 
				 return_nominal = '$return_nominal', 
				 remaining_bc = '$remaining_bc', 
				 remaining_ej = '$remaining_ej', 
				 selisih_fisik_bc = '$selisih_fisik_bc', 
				 selisih_fisik_ej = '$selisih_fisik_ej', 
				 penarikan_start = '$penarikan_start', 
				 penarikan_end = '$penarikan_end', 
				 penarikan_nominal = '$penarikan_nominal', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 

		$result = mysqli_query($koneksi,$query) ;    

  if ($result) $oksukses++;
  else $okgagal++;
}

?>
<script language=javascript>
opener.refresh();
</script>
<body onload="document.getElementById('no_telp').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<TR height=5>
	<TD colspan=2></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
<!-- Start Content -->
<TR valign=top>
	<TD colspan=2 width="100%">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr><td colspan=3><h3>Proses Upload Sb Donasi Progress </h3>
</td></tr>
  <tr >    
    <td width="60%">Jumlah Record yang sukses diimport</td>
    <td width="5%">:</td>
    <td width="*"><?php echo $oksukses?></td>
    </tr>
  <tr >    
    <td width="30%">Jumlah Record yang gagal diimport</td>
    <td width="5%">:</td>
    <td width="*"><?php echo $okgagal?><br><?php echo $txt?></td>
</tr>
  <tr >    
    <td width="30%">Petugas</td>
    <td width="5%">:</td>
    <td width="*"><?php echo $s_user?></td>
</TR>
  <tr ><td colspan=3 ><input type=button value="Tutup" onclick="javascript:window.close()"></td></TR>
</table>
</TD>
</TR>  
<!--End Content -->  
<script language='JavaScript'>    
      Tables('table', 1, 0);    
</script>    
    <?php    if ($page==0){     
    $disback="style='visibility:hidden;'";    
    $disnext="style='visibility:visible;'";    
    }    
    if ($page<$total & $page>0){    
    $disback="style='visibility:visible;'";    
    $disnext="style='visibility:visible;'";    
    }    
    if ($page==$total-1 & $page>0){    
    $disback="style='visibility:visible;'";    
    $disnext="style='visibility:hidden;'";    
    }    
    if ($page==$total-1 & $page==0){    
    $disback="style='visibility:hidden;'";    
    $disnext="style='visibility:hidden;'";    
    }    
  ?>    
</TABLE>
</BODY>
</HTML>


