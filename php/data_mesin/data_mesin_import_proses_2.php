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
$g_title  			= "data_mesin";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
$id=$_REQUEST["id"];
$id_atm=$_REQUEST["id_atm"];
$denom=$_REQUEST["denom"];
$lokasi=$_REQUEST["lokasi"];
$limit_amount=$_REQUEST["limit_amount"];
$rv_cassette_1=$_REQUEST["rv_cassette_1"];
$rv_cassette_2=$_REQUEST["rv_cassette_2"];
$rv_cassette_3=$_REQUEST["rv_cassette_3"];
$rv_cassette_4=$_REQUEST["rv_cassette_4"];
$kunci_atm=$_REQUEST["kunci_atm"];
$kartu_admin=$_REQUEST["kartu_admin"];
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

//   $sql = "DELETE FROM data_mesin";    
//   $result = mysqli_query($koneksi,$sql);    

 
// import data excel mulai baris ke-2 (karena baris pertama adalah nama kolom)
for ($i=5; $i<=$baris; $i++)
{
	$id_atm = fn_petik(str_replace('$','',$data->val($i, 2)));
	$zona = fn_petik(str_replace('$','',$data->val($i, 3)));

	$created_by  = $_SESSION["login"];   
	$created_date  = date("Y-m-d H:i:s");   

	$hitung=GetValue("cmb_admin2.data_zona","COUNT(1)","upper(nama) = '".strtoupper($zona)."' and db_cabang='".$_SESSION['G_DATABASE']."'");

	if($hitung==0){
		if($zona!=="" or $zona !== null){
			$query = "insert into cmb_admin2.data_zona set  
			nama = '$zona',  
			db_cabang = '".$_SESSION['G_DATABASE']."',  
			created_by = '$created_by', 
			created_date = '$created_date'"; 
			$result = mysqli_query($koneksi,$query);
		}	
		$id_zona=mysqli_insert_id($koneksi);

		$hitung_new=GetValue("cmb_admin2.new_kolom_data_mesin","COUNT(1)","id_atm = '$id_atm' and db_cabang='".$_SESSION['G_DATABASE']."'");

		if($hitung_new==0){
			$query = "insert into cmb_admin2.new_kolom_data_mesin set  
			id_zona = '$id_zona',db_cabang = '".$_SESSION['G_DATABASE']."',id_atm='$id_atm'"; 
			$result = mysqli_query($koneksi,$query);
		}else{
			$query = "update cmb_admin2.new_kolom_data_mesin set  
			id_zona = '$id_zona' where db_cabang = '".$_SESSION['G_DATABASE']."' and id_atm='$id_atm'"; 
			$result = mysqli_query($koneksi,$query);
		}
		
	}else{

		$id_zona=GetValue("cmb_admin2.data_zona","id","upper(nama) = '".strtoupper($zona)."' and db_cabang='".$_SESSION['G_DATABASE']."'");

		$hitung_new=GetValue("cmb_admin2.new_kolom_data_mesin","COUNT(1)","id_atm = '$id_atm' and db_cabang='".$_SESSION['G_DATABASE']."'");

		if($hitung_new==0){
			$query = "insert into cmb_admin2.new_kolom_data_mesin set  
			id_zona = '$id_zona',db_cabang = '".$_SESSION['G_DATABASE']."',id_atm='$id_atm'"; 
			$result = mysqli_query($koneksi,$query);
		}else{
			$query = "update cmb_admin2.new_kolom_data_mesin set  
			id_zona = '$id_zona' where db_cabang = '".$_SESSION['G_DATABASE']."' and id_atm='$id_atm'"; 
			$result = mysqli_query($koneksi,$query);
		}
	} 

	// echo $query;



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
    <tr><td colspan=3><h3>Proses Upload Data Mesin </h3>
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


