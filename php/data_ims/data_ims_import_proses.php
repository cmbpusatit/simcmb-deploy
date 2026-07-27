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

// $p_cabang ="";   
// if (isset($_REQUEST["p_cabang"]))   
//   $p_cabang=$_REQUEST["p_cabang"];

// $db=GetValue("database_cabang_2021_v","db_cabang","trim(nama_cabang)='$p_cabang'");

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
$koneksi->query("delete from data_ims where tanggal_data='$p_tanggal'");

for ($i=2; $i<=$baris; $i++)
{
	$id_problem = fn_petik(str_replace('$','',$data->val($i, 1)));
	$last_escalation = fn_petik(str_replace('$','',$data->val($i, 5)));
	$asset_type = fn_petik(str_replace('$','',$data->val($i, 17)));
	$referance_id = fn_petik(str_replace('$','',$data->val($i, 23)));
	$asset_id = fn_petik(str_replace('$','',$data->val($i, 2)));
	$category = fn_petik(str_replace('$','',$data->val($i, 7)));
	$subcategory = fn_petik(str_replace('$','',$data->val($i, 8)));
	$problem = fn_petik(str_replace('$','',$data->val($i, 9)));
	$summary = fn_petik(str_replace('$','',$data->val($i, 11)));
	$status = fn_petik(str_replace('$','',$data->val($i, 12)));
	$substatus = fn_petik(str_replace('$','',$data->val($i, 13)));
	$priority = fn_petik(str_replace('$','',$data->val($i, 14)));
	$age = fn_petik(str_replace('$','',$data->val($i, 15)));
	$created_by = fn_petik(str_replace('$','',$data->val($i, 16)));
	$create_time = fn_petik(str_replace('$','',$data->val($i, 3)));
	$assigned_party = trim(fn_petik(str_replace('$','',$data->val($i, 18))));
	$assigned_user = fn_petik(str_replace('$','',$data->val($i, 19)));
	$updated_by = fn_petik(str_replace('$','',$data->val($i, 20)));
	$update_time = fn_petik(str_replace('$','',$data->val($i, 21)));
	$closed_by = fn_petik(str_replace('$','',$data->val($i, 22)));
	$close_time = fn_petik(str_replace('$','',$data->val($i, 4)));
	$remarks = fn_petik(str_replace('$','',$data->val($i, 24)));
	$type = fn_petik(str_replace('$','',$data->val($i, 25)));
	$primary_party = fn_petik(str_replace('$','',$data->val($i, 26)));
	$last_user_activity = fn_petik(str_replace('$','',$data->val($i, 27)));
	$resolved_date = fn_petik(str_replace('$','',$data->val($i, 28)));
	$thirdparty_ticket_id = fn_petik(str_replace('$','',$data->val($i, 33)));
	$thirdparty_ticket_status = fn_petik(str_replace('$','',$data->val($i, 34)));
	$thirdparty_ticket_substatus = fn_petik(str_replace('$','',$data->val($i, 35)));
	$thirdparty_ticket_details = fn_petik(str_replace('$','',$data->val($i, 36)));
	$location = fn_petik(str_replace('$','',$data->val($i, 43)));

  $p_cabang=GetValue("database_cabang_2021_v","nama_cabang","trim(vendor)='$assigned_party'");
  $db=GetValue("database_cabang_2021_v","db_cabang","trim(vendor)='$assigned_party'");

  $created_by2  = $_SESSION["login"];   
  $created_date  = date("Y-m-d H:i:s");

  $query = "insert into data_ims set  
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
      upload_by = '$created_by2', 
      upload_date = '$created_date'"; 

		$result = mysqli_query($koneksi,$query) ;    

  if ($result) $oksukses++;
  else $okgagal++;
}

unlink("../../upload/".$fileName);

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
    <tr><td colspan=3><h3>Proses Upload Data IMS </h3>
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


