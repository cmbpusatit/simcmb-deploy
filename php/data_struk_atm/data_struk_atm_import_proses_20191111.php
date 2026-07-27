<?php     
ini_set('memory_limit',-1);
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
$g_title  			= "data_struk_atm";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));
$id=$_REQUEST["id"];
$tanggal=$_REQUEST["tanggal"];
$type_file=$_REQUEST["type_file"];
$nama_file=$_REQUEST["nama_file"];
$txt=$_REQUEST["txt"];
$remark=$_REQUEST["remark"];
$created_by=$_REQUEST["created_by"];
$created_date=$_REQUEST["created_date"];
$updated_by=$_REQUEST["updated_by"];
$updated_date=$_REQUEST["updated_date"];

$userfile = "";  
{
$fileName = $_FILES["userfile"]["name"];  
$fileName_asli = $fileName;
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

$file_copy = "../../upload/".$fileName."cp";
copy("../../upload/".$fileName,$file_copy);
$str=file_get_contents("../../upload/".$fileName."cp");
$str=str_replace("'", "`",$str);
$str=str_replace('', '',$str);
$str=str_replace('', '',$str);
$str=str_replace('*', '|',$str);
$str=str_replace('.', '|',$str);
$str=str_replace(' ', '|',$str);
$str=str_replace(',', '',$str);
$str=str_replace('     ', '|',$str);
$str=str_replace('|||||', '|',$str);
$str=str_replace('||', '|',$str);
$str=str_replace('||', '|',$str);
$str=str_replace('||', '|',$str);

file_put_contents($file_copy, $str);


$type_file = substr($fileName_asli,0,3);
if ($type_file == "EJA" )
{
	$type_file="EJA";
}
elseif ($type_file =="EJS") 
{
	$type_file="EJS";
}
else
{
$type_file="NORMAL";
}

$no = 0;
mysqli_query($koneksi,"truncate table data_struk_atm");
$tanggal=date("Y-m-d");
$file = fopen($file_copy, "r");

			while (($column = fgetcsv($file, 10000, "|")) !== FALSE) 
		{
			 $no=$no+1;
			 $txt = $column[0];
			 $txt2 = $column[1];
			 $txt3 = $column[2];
			 $txt4 = $column[3];
			 $txt5 = $column[4];
			 $txt6 = $column[5];
			 $txt7 = $column[6];
			 $txt8 = $column[7];
			 $txt9 = $column[8];
			 $txt10 = $column[9];
			 $txt11 = $column[10];
			 $txt12 = $column[11];
			 $created_by  = $_SESSION["login"];   
			 $created_date  = date("Y-m-d H:i:s");   
		
			$sql2 = "insert into data_struk_atm (tanggal, type_file, nama_file, txt, txt2, txt3, txt4, txt5, txt6, txt7, txt8, txt9, txt10, txt11, txt12, remark, created_by, created_date) values 
			";
		    $sql2 .= "('$tanggal', '$type_file', '$fileName_asli', '$txt', '$txt2', '$txt3', '$txt4', '$txt5', '$txt6', '$txt7', '$txt8', '$txt9', '$txt10', '$txt11', '$txt12', '$remark', '$created_by', '$created_date')";
			$result = mysqli_query($koneksi,$sql2) ;    
		//	echo $sql2;
		//	echo "<br>";

		}
		    //$sql2 .= "('$tanggal', '', '$fileName_asli', '$txt', '$txt2', '$txt3', '$txt4', '$txt5', '$txt6', '$txt7', '$txt8', '$txt9', '$txt10', '$txt11', '$txt12', '$remark', '$created_by', '$created_date');
			//";
			


			$sql3 = "call proc_data_struk_atm_penarikan('$fileName_asli','$s_user')";			
			mysqli_query($koneksi,$sql3);

/*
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
	$tanggal = fn_petik(str_replace('$','',$data->val($i, 2)));
	$type_file = fn_petik(str_replace('$','',$data->val($i, 3)));
	$nama_file = fn_petik(str_replace('$','',$data->val($i, 4)));
	$txt = fn_petik(str_replace('$','',$data->val($i, 5)));
	$remark = fn_petik(str_replace('$','',$data->val($i, 6)));

 $created_by  = $_SESSION["login"];   
 $created_date  = date("Y-m-d H:i:s");   

  $sql = "DELETE FROM data_struk_atm WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    

    $query = "insert into data_struk_atm  set  
				 tanggal = '$tanggal', 
				 type_file = '$type_file', 
				 nama_file = '$nama_file', 
				 txt = '$txt', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 

		$result = mysqli_query($koneksi,$query) ;    

  if ($result) $oksukses++;
  else $okgagal++;
}
*/
?>
<script language=javascript>
opener.refresh();
//window.close();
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


