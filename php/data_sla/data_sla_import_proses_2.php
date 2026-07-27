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
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

$tahun=date('Y');
$bulan=date('m');
$hari=date('d')-1;
$p_tanggal =$tahun."-".$bulan."-".$hari;   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];

$get_day_tgl=GetValue("dual","DAYNAME('$p_tanggal')","1=1");


$userfile = "";  
{
$fileName = $_FILES["userfile"]["name"];  
$fileSize = $_FILES["userfile"]["size"];  
$fileError = $_FILES["userfile"]["error"];  
$fileType = strtoupper(substr($fileName,-3));
if($fileSize > 0 && $fileError == 0)
{  
  $created  = date("YmdHis"); 
  $s_user = $_SESSION[login];   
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

$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load("../../upload/".$fileName);
$rows = $spreadsheet->getActiveSheet()->toArray();

unset($rows[0]);
unset($rows[1]);
unset($rows[2]);
 
$okgagal = 0;
$oksukses = 0;

$i=1;
$koneksi->query("delete from data_sla where tanggal_data='$p_tanggal'");
foreach ($rows as $key => $value) {

    $id_atm = $value[0];
    $vendor = $value[4];
    $operational_hours = $value[5];
    $in_service = $value[6];
    $out_service = $value[7];
    $hf_total = $value[8];
    $hf_pengelola = $value[9];
    $hf_vendor_mesin = $value[10];
    $cd_total = $value[11];
    $cd_pengelola = $value[12];
    $cd_vendor_kom = $value[13];
    $supply_out = $value[14];
    $cash_out = $value[15];
    $vandalism = $value[16];
    $daily_balancing = $value[17];
    $infrastructure = $value[18];
    $preventive_maintenance = $value[19];

    $p_cabang=GetValue("database_cabang_2021_v","nama_cabang","trim(vendor)='$vendor'");
    $db=GetValue("database_cabang_2021_v","db_cabang","trim(vendor)='$vendor'");
    $sh_type=GetValue("new_kolom_data_mesin","trim(substr(service_hours,1,3))","id_atm like '$id_atm%' group by id_atm");

    // Monday	senin
    // Tuesday	selasa
    // Wednesday	rabu
    // Thursday	kamis
    // Friday	jum'at
    // Saturday	sabtu
    // Sunday	minggu
    $mf=array("Monday","Tuesday","Wednesday","Thursday","Friday");
    $ms=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday");
    $ns=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
    if($sh_type=='M-F'){
      //senin-jum'at
      if(in_array($get_day_tgl,$mf)){
        $hf_pengelola = $value[9];
        $hf_vendor_mesin = $value[10];
        $cd_pengelola = $value[12];
        $cash_out = $value[15];
      }else{
        $hf_pengelola = 0;
        $hf_vendor_mesin = 0;
        $cd_pengelola = 0;
        $cash_out = 0;
      }
    }elseif($sh_type=='M-S'){
      //senin-sabtu
      if(in_array($get_day_tgl,$ms)){
        $hf_pengelola = $value[9];
        $hf_vendor_mesin = $value[10];
        $cd_pengelola = $value[12];
        $cash_out = $value[15];
      }else{
        $hf_pengelola = 0;
        $hf_vendor_mesin = 0;
        $cd_pengelola = 0;
        $cash_out = 0;
      }
    }else{
      //senin-minggu
      $hf_pengelola = $value[9];
      $hf_vendor_mesin = $value[10];
      $cd_pengelola = $value[12];
      $cash_out = $value[15];
    }

    $created_by2  = $_SESSION["login"];   
    $created_date  = date("Y-m-d H:i:s");

    $query = "insert into data_sla set  
        db_cabang = '$db',
        nama_cabang = '$p_cabang',
        tanggal_data='$p_tanggal',
        id_atm='$id_atm',  
        operational_hours='$operational_hours',  
        in_service='$in_service',  
        out_service='$out_service',  
        hf_total='$hf_total',  
        hf_pengelola='$hf_pengelola',  
        hf_vendor_mesin='$hf_vendor_mesin',  
        cd_total='$cd_total',  
        cd_pengelola='$cd_pengelola',  
        cd_vendor_kom='$cd_vendor_kom',  
        supply_out='$supply_out',  
        cash_out='$cash_out',  
        vandalism='$vandalism',  
        daily_balancing='$daily_balancing',  
        infrastructure='$infrastructure',  
        preventive_maintenance='$preventive_maintenance',  
        upload_by = '$created_by2', 
        upload_date = '$created_date'"; 

    $result = mysqli_query($koneksi,$query) ;

    if($result) {
        $oksukses++;
    } else {
        $okgagal++;
    }
}
 
echo "<hr>";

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
    <tr><td colspan=3><h3>Proses Upload Data SLA </h3>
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