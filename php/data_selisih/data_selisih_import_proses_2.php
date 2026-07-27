<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require '../../include/PhpSpreadsheet/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xls;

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

$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
// lokasi file excel dari file yang di upload
$spreadsheet = $reader->load("../../upload/".$fileName);

$rows = $spreadsheet->getActiveSheet()->toArray();


unset($rows[0]);
unset($rows[1]);
 
$okgagal = 0;
$oksukses = 0;
 
foreach ($rows as $key => $value) {
    $p_tanggal = trim(fn_petik(str_replace(',','',$value[1])));
    $id_atm = trim(fn_petik(str_replace(',','',$value[2])));
    $lokasi = trim(fn_petik(str_replace(',','',$value[3])));
    $vendor = trim(fn_petik(str_replace(',','',$value[4])));
    $isi_100 = trim(fn_petik(str_replace(',','',$value[7])));
    $isi_50 = trim(fn_petik(str_replace(',','',$value[8])));
    $return_100 = trim(fn_petik(str_replace(',','',$value[9])));
    $return_50 = trim(fn_petik(str_replace(',','',$value[10])));
    $billcount = trim(fn_petik(str_replace(',','',$value[11])));
    $return_ej = trim(fn_petik(str_replace(',','',$value[12])));
    $selisih_b24 = trim(fn_petik(str_replace(',','',$value[14])));
    $cks = trim(fn_petik(str_replace(',','',$value[15])));
    $remark = trim(fn_petik(str_replace(',','',$value[18])));

    $p_tanggal=date('Y-m-d',strtotime($p_tanggal));

    $vendor=str_replace(" ","",$vendor);

    $p_cabang=GetValue("database_cabang_2021_v","nama_cabang","trim(vendor)='$vendor'");
    $db=GetValue("database_cabang_2021_v","db_cabang","trim(vendor)='$vendor'");

    $created_by  = $_SESSION["login"];   
    $created_date  = date("Y-m-d H:i:s");

    $hit=GetValue("data_selisih","count(1)","id_atm='$id_atm' and tanggal_data='$p_tanggal'");

    if($hit > 0){
      $koneksi->query("delete from data_selisih where tanggal_data='$p_tanggal' and id_atm='$id_atm'");
    }

    $query = "insert into data_selisih set  
        db_cabang = '$db',
        nama_cabang = '$p_cabang',
        tanggal_data='$p_tanggal',
        id_atm='$id_atm',  
        lokasi='$lokasi',  
        vendor='$vendor',  
        isi_100='$isi_100',  
        isi_50='$isi_50',  
        return_100='$return_100',  
        return_50='$return_50',  
        billcount='$billcount',  
        return_ej='$return_ej',  
        selisih_b24='$selisih_b24',  
        cks='$cks',  
        remark='$remark',  
        created_by = '$created_by', 
        created_date = '$created_date'"; 

		$result = mysqli_query($koneksi,$query);    
    if($result) {
        $oksukses++;
    } else {
        $okgagal++;
        var_dump(mysqli_error($mysqli));
    }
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
    <tr><td colspan=3><h3>Proses Upload DATA SELISIH </h3>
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