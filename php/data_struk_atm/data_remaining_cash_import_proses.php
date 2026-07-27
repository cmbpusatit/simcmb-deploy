<?php     
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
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
$G_LOGO = $_SESSION[G_LOGO];    

$g_title  			= "data_remaining_cash";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
$id=$_REQUEST["id"];
$terminal_id=$_REQUEST["terminal_id"];
$denomination=$_REQUEST["denomination"];
$flm_vendor=$_REQUEST["flm_vendor"];
$persen_remaining=$_REQUEST["persen_remaining"];
$region=$_REQUEST["region"];
$begining_cash=$_REQUEST["begining_cash"];
$location=$_REQUEST["location"];
$service_hours=$_REQUEST["service_hours"];
$last_withdrawal_time=$_REQUEST["last_withdrawal_time"];
$last_replenishment_time=$_REQUEST["last_replenishment_time"];
$posting_date=$_REQUEST["posting_date"];
$tanggal=$_REQUEST["tanggal"];
$jam=$_REQUEST["jam"];
$nama_file=$_REQUEST["nama_file"];
$set_schedule=$_REQUEST["set_schedule"];
$remark=$_REQUEST["remark"];
$created_by=$_REQUEST["created_by"];
$created_date=$_REQUEST["created_date"];
$updated_by=$_REQUEST["updated_by"];
$updated_date=$_REQUEST["updated_date"];

$sukses = 0;
$gagal = 0;

$oksukses = 0;
$okgagal = 0;


for ($i = 0; $i < count($_FILES['userfile']['name']); $i++) 
{

$userfile = "";  
{
$fileName = $_FILES["userfile"]["name"][$i];  
$fileSize = $_FILES["userfile"]["size"][$i];  
$fileError = $_FILES["userfile"]["error"][$i];  
$fileType = strtoupper(substr($fileName,-3));
if($fileSize > 0 && $fileError == 0)
{  
    $created  = date("YmdHis");   
	$fileName = $created."_".$s_user."_".$fileName;
	//echo $_FILES["userfile"]["tmp_name"][$i];
	$move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../upload/".$fileName);  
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

$file_copy = "../../upload/".$fileName."cp";
copy("../../upload/".$fileName,$file_copy);
$str=file_get_contents("../../upload/".$fileName."cp");
$str=str_replace('<Row><Cell><Data ss:Type="String">', '',$str);
$str=str_replace('</Data></Cell><Cell><Data ss:Type="Number">', '|',$str);
$str=str_replace('</Data></Cell><Cell><Data ss:Type="String">', '|',$str);
$str=str_replace('</Data></Cell><Cell ss:StyleID="s63"><Data ss:Type="DateTime">', '|',$str);
$str=str_replace('</Data></Cell></Row>', '',$str);
$str=str_replace('</Table>', '',$str);
$str=str_replace('</Worksheet>\r\n</Workbook>', '',$str);
$str=str_replace('100.0%', '100',$str);
$str=str_replace(' %', '',$str);

file_put_contents($file_copy, $str);


  //$sql = "DELETE FROM data_remaining_cash WHERE tanggal = '$tanggal' and jam = '$jam'";    
  //$result = mysqli_query($koneksi,$sql);    
$no = 0;
$file = fopen($file_copy, "r");
        while (($column = fgetcsv($file, 10000, "|")) !== FALSE) 
		{
			$no=$no+1;
		$terminal_id = $column[0];
		$denomination = $column[1];
		$flm_vendor = $column[2];
		$persen_remaining = $column[3];
		$region = $column[4];
		$begining_cash = $column[5];
		$location = $column[6];
		$service_hours = $column[7];
		$last_withdrawal_time = $column[8];
		$last_replenishment_time = $column[9];
		$posting_date = $column[10];

		 $created_by  = $_SESSION["login"];   
		 $created_date  = date("Y-m-d H:i:s");   
		 if ($terminal_id  != "")
		 {
	if ($no > 28)	
	{
    $query = "insert into data_remaining_cash  set  
				 terminal_id = '$terminal_id', 
				 denomination = '$denomination', 
				 flm_vendor = '$flm_vendor', 
				 persen_remaining = '$persen_remaining', 
				 region = '$region', 
				 begining_cash = '$begining_cash', 
				 location = '$location', 
				 service_hours = '$service_hours', 
				 last_withdrawal_time = '$last_withdrawal_time', 
				 last_replenishment_time = '$last_replenishment_time', 
				 posting_date = '$posting_date', 
				 tanggal = substr(get_tanggal_file('$nama_file'),1,10), 
				 jam = substr(get_tanggal_file('$nama_file'),12,2), 
				 date_time = get_tanggal_file('$nama_file'),
				 nama_file = '$nama_file', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 

		$result = mysqli_query($koneksi,$query) ;    

  if ($result) $oksukses++;
  else $okgagal++;

  }
		 }
		}
		
	$tanggal = GetValue("dual","substr(get_tanggal_file('$nama_file'),1,10)","1=1");		
	$tahun = substr($tanggal,0,4);
	$bulan = substr($tanggal,5,2);
	$jam = GetValue("dual","substr(get_tanggal_file('$nama_file'),12,2)","1=1");		

	if ($jam == '06')
	{
	mysqli_query($koneksi,"call proc_data_remaining_cash_hari_rekap('$tahun','$bulan','$created_by');");
	}
}

OpenDb();
$tanggal = GetValue("dual","substr(get_tanggal_file('$nama_file'),1,10)","1=1");		
mysqli_query($koneksi,"call proc_data_remaining_cash_jam_rekap('$tanggal','$created_by')");


?>
<html>
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Import DATA REMAINING CASH</title>   
<link rel="icon" type="image/ico" href="../../upload/<?php echo $G_LOGO?>"/>
</head>

<body onload="document.getElementById('no_telp').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<TR height=5>
	<TD colspan=2><img src="../../upload/<?php echo $G_LOGO?>"></TD>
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
    <tr><td colspan=3><h3>Proses Upload Data Remaining Cash </h3>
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


<script language=javascript>
opener.refresh();
alert("Upload STTOB Sukses");
//window.close();
</script>
