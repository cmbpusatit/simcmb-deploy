<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../classes/tc_calendar.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit];    
OpenDb();   
$GN = "";  
if (isset($_REQUEST["GN"]))  
  $GN=$_REQUEST["GN"];


$fokus  = "id_proses";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id_proses = "";  
if (isset($_REQUEST["id_proses"]))  
  $id_proses=$_REQUEST["id_proses"];

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$tanggal_ej = "";  
if (isset($_REQUEST["tanggal_ej"]))  
  $tanggal_ej=$_REQUEST["tanggal_ej"];

$pengisian_waktu = "";  
if (isset($_REQUEST["pengisian_waktu"]))  
  $pengisian_waktu=$_REQUEST["pengisian_waktu"];

$pengisian_nominal = "";  
if (isset($_REQUEST["pengisian_nominal"]))  
  $pengisian_nominal=$_REQUEST["pengisian_nominal"];

$return_tanggal = "";  
if (isset($_REQUEST["return_tanggal"]))  
  $return_tanggal=$_REQUEST["return_tanggal"];

$return_nominal = "";  
if (isset($_REQUEST["return_nominal"]))  
  $return_nominal=$_REQUEST["return_nominal"];

$remaining_bc = "";  
if (isset($_REQUEST["remaining_bc"]))  
  $remaining_bc=$_REQUEST["remaining_bc"];

$remaining_ej = "";  
if (isset($_REQUEST["remaining_ej"]))  
  $remaining_ej=$_REQUEST["remaining_ej"];

$selisih_fisik_bc = "";  
if (isset($_REQUEST["selisih_fisik_bc"]))  
  $selisih_fisik_bc=$_REQUEST["selisih_fisik_bc"];

$selisih_fisik_ej = "";  
if (isset($_REQUEST["selisih_fisik_ej"]))  
  $selisih_fisik_ej=$_REQUEST["selisih_fisik_ej"];

$penarikan_start = "";  
if (isset($_REQUEST["penarikan_start"]))  
  $penarikan_start=$_REQUEST["penarikan_start"];

$penarikan_end = "";  
if (isset($_REQUEST["penarikan_end"]))  
  $penarikan_end=$_REQUEST["penarikan_end"];

$penarikan_nominal = "";  
if (isset($_REQUEST["penarikan_nominal"]))  
  $penarikan_nominal=$_REQUEST["penarikan_nominal"];

$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];

$created_by = "";  
if (isset($_REQUEST["created_by"]))  
  $created_by=$_REQUEST["created_by"];

$created_date = "";  
if (isset($_REQUEST["created_date"]))  
  $created_date=$_REQUEST["created_date"];

$updated_by = "";  
if (isset($_REQUEST["updated_by"]))  
  $updated_by=$_REQUEST["updated_by"];

$updated_date = "";  
if (isset($_REQUEST["updated_date"]))  
  $updated_date=$_REQUEST["updated_date"];

$pengisian_jumlah_50 = "";  
if (isset($_REQUEST["pengisian_jumlah_50"]))  
  $pengisian_jumlah_50=$_REQUEST["pengisian_jumlah_50"];

$pengisian_nominal_50 = "";  
if (isset($_REQUEST["pengisian_nominal_50"]))  
  $pengisian_nominal_50=$_REQUEST["pengisian_nominal_50"];

$pengisian_jumlah_100 = "";  
if (isset($_REQUEST["pengisian_jumlah_100"]))  
  $pengisian_jumlah_100=$_REQUEST["pengisian_jumlah_100"];

$pengisian_nominal_100 = "";  
if (isset($_REQUEST["pengisian_nominal_100"]))  
  $pengisian_nominal_100=$_REQUEST["pengisian_nominal_100"];
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
    $query = "update data_struk_atm_ej_recon_crm  set  
				 cabang = '$cabang', 
				 id_atm = '$id_atm', 
				 denom = '$denom', 
				 lokasi = '$lokasi', 
				 tanggal_ej = '$tanggal_ej', 
				 pengisian_waktu = '$pengisian_waktu', 
         pengisian_nominal = '$pengisian_nominal', 
         jumlah_denom_pengisian_50='$pengisian_jumlah_50',
         jumlah_denom_pengisian_100='$pengisian_jumlah_100',
         pengisian_nominal_50='$pengisian_nominal_50',
         pengisian_nominal_100='$pengisian_nominal_100',
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id_proses = '$id_proses' "; 


    $result = mysqli_query($koneksi,$query) ;    
    
    $q="update data_struk_atm_pengisian_crm set jumlah_denom_50='$pengisian_jumlah_50',jumlah_denom_100='$pengisian_jumlah_100',nominal_pengisian_50='$pengisian_nominal_50',nominal_pengisian_100='$pengisian_nominal_100' where id_proses='$id_proses'";
    $result = mysqli_query($koneksi,$q) ;

		if($result)  
	    {          
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php        
		}   
	}    
if ($GN != "OK") 
{    
OpenDb();    
$sql ="select * from data_struk_atm_ej_recon_crm where id_proses = '$id_proses'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id_proses = $row[id_proses];  
     $cabang = $row[cabang];  
     $id_atm = $row[id_atm];  
     $denom = $row[denom];  
     $lokasi = $row[lokasi];  
     $tanggal_ej = $row[tanggal_ej];  
     $pengisian_waktu = $row[pengisian_waktu];  
     $pengisian_nominal = $row[pengisian_nominal];  
     $pengisian_jumlah_50 = $row[jumlah_denom_pengisian_50];  
     $pengisian_jumlah_100 = $row[jumlah_denom_pengisian_100];  
     $pengisian_nominal_50 = $row[pengisian_nominal_50];  
     $pengisian_nominal_100 = $row[pengisian_nominal_100];  
     $return_tanggal = $row[return_tanggal];  
     $return_nominal = $row[return_nominal];  
     $remaining_bc = $row[remaining_bc];  
     $remaining_ej = $row[remaining_ej];  
     $selisih_fisik_bc = $row[selisih_fisik_bc];  
     $selisih_fisik_ej = $row[selisih_fisik_ej];  
     $penarikan_start = $row[penarikan_start];  
     $penarikan_end = $row[penarikan_end];  
     $penarikan_nominal = $row[penarikan_nominal];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  
}    
}    

?>    
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Update DATA STRUK ATM EJ RECON CRM</title>   
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<link rel="stylesheet" type="text/css" href="../style/style/style.css">   
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">   
<link href="../calendar.css" rel="stylesheet" type="text/css" />  
<script language="javascript" src="../calendar.js"></script>  
<style type="text/css">  
body { font-size: 11px; font-family: "verdana"; }  
pre { font-family: "verdana"; font-size: 10px; background-color: #FFFFCC; padding: 5px 5px 5px 5px; }  
pre .comment { color: #008000; }  
pre .builtin { color:#FF0000;  }  
</style>  
<script language="JavaScript" src="../script/script/ajax.js"></script>   
<script language="JavaScript" src="../script/script/tools.js"></script>   
<script language="JavaScript" src="../script/script/tooltips.js"></script>   
<script language="JavaScript" src="../script/script/tables.js"></script>   
<script language="javascript" src="../script/script/validasi.js"></script>   

	<link rel="stylesheet" href="../select/chosen.css">
	<script language="javascript" src="../select/jquery.js"></script> 
	<script src="../select/chosen.jquery.js"></script> 
	<script src="../select/jquery-ui.js"></script>

	


<script language="javascript">   
 
function BackView(){    
  document.location.href="data_struk_atm_ej_recon_report_view.php?id_proses=<?php echo $id_proses?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id_proses = document.form1.id_proses.value;
  var  cabang = document.form1.cabang.value;
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  tanggal_ej = document.form1.tanggal_ej.value;
  var  pengisian_waktu = document.form1.pengisian_waktu.value;
  var  pengisian_nominal = document.form1.pengisian_nominal.value;
  var  return_tanggal = document.form1.return_tanggal.value;
  var  return_nominal = document.form1.return_nominal.value;
  var  remaining_bc = document.form1.remaining_bc.value;
  var  remaining_ej = document.form1.remaining_ej.value;
  var  selisih_fisik_bc = document.form1.selisih_fisik_bc.value;
  var  selisih_fisik_ej = document.form1.selisih_fisik_ej.value;
  var  penarikan_start = document.form1.penarikan_start.value;
  var  penarikan_end = document.form1.penarikan_end.value;
  var  penarikan_nominal = document.form1.penarikan_nominal.value;
  var  remark = document.form1.remark.value;
  var  created_by = document.form1.created_by.value;
  var  created_date = document.form1.created_date.value;
  var  updated_by = document.form1.updated_by.value;
  var  updated_date = document.form1.updated_date.value;

  evt = (evt) ? evt : event;    
    var charCode = (evt.charCode) ? evt.charCode :    
        ((evt.which) ? evt.which : evt.keyCode);    
    switch (charCode) 
    { 
    case 13:  //enter 
      if (pKolom != "kode_barang") 
      { 
      document.getElementById(elemName).focus();    
      return false;    
      } else 
      { 
      document.location.href="data_struk_atm_ej_recon_edit.php?id_proses="+id_proses;  
      return false; 
      } 
      break; 
    case 113: // F2 - Cetak 
    alert("F2 - Cetak")  
        return false;    
      break; 
    case 27: // Pencarian 
      newWindow("lov_.php?flag=0","CariData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0");    
      return false;    
      break; 
    case 123:  
      window.close(); 
      return false;    
      break; 
    default: 
      return true;    
    }   
    return true;    
}    
function GetNomer(){    
  document.location.href="data_struk_atm_ej_recon_edit.php?id_proses=<?php echo $id_proses?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('cabang','id_atm','denom','lokasi','tanggal_ej','pengisian_waktu','pengisian_nominal','return_tanggal','return_nominal','remaining_bc','remaining_ej','selisih_fisik_bc','selisih_fisik_ej','penarikan_start','penarikan_end','penarikan_nominal','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id_proses = document.form1.id_proses.value;
  var  cabang = document.form1.cabang.value;
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  tanggal_ej = document.form1.tanggal_ej.value;
  var  pengisian_waktu = document.form1.pengisian_waktu.value;
  var  pengisian_nominal = document.form1.pengisian_nominal.value;
  var  return_tanggal = document.form1.return_tanggal.value;
  var  return_nominal = document.form1.return_nominal.value;
  var  remaining_bc = document.form1.remaining_bc.value;
  var  remaining_ej = document.form1.remaining_ej.value;
  var  selisih_fisik_bc = document.form1.selisih_fisik_bc.value;
  var  selisih_fisik_ej = document.form1.selisih_fisik_ej.value;
  var  penarikan_start = document.form1.penarikan_start.value;
  var  penarikan_end = document.form1.penarikan_end.value;
  var  penarikan_nominal = document.form1.penarikan_nominal.value;
  var  remark = document.form1.remark.value;
  if (cabang.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Cabang!");  
    document.form1.cabang.focus();  
    return false;  
     }  

  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
    return false;  
     }  

  if (denom.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Denom!");  
    document.form1.denom.focus();  
    return false;  
     }  

  if (lokasi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Lokasi!");  
    document.form1.lokasi.focus();  
    return false;  
     }  

  if (tanggal_ej.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal Ej!");  
    document.form1.tanggal_ej.focus();  
    return false;  
     }  

  // if (pengisian_waktu.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Pengisian Waktu!");  
  //   document.form1.pengisian_waktu.focus();  
  //   return false;  
  //    }  

  if (pengisian_nominal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Pengisian Nominal!");  
    document.form1.pengisian_nominal.focus();  
    return false;  
     }  

  // if (return_tanggal.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Return Tanggal!");  
  //   document.form1.return_tanggal.focus();  
  //   return false;  
  //    }  

  // if (return_nominal.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Return Nominal!");  
  //   document.form1.return_nominal.focus();  
  //   return false;  
  //    }  

  // if (remaining_bc.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Remaining Bc!");  
  //   document.form1.remaining_bc.focus();  
  //   return false;  
  //    }  

  // if (remaining_ej.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Remaining Ej!");  
  //   document.form1.remaining_ej.focus();  
  //   return false;  
  //    }  

  // if (selisih_fisik_bc.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Selisih Fisik Bc!");  
  //   document.form1.selisih_fisik_bc.focus();  
  //   return false;  
  //    }  

  // if (selisih_fisik_ej.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Selisih Fisik Ej!");  
  //   document.form1.selisih_fisik_ej.focus();  
  //   return false;  
  //    }  

  // if (penarikan_start.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Penarikan Start!");  
  //   document.form1.penarikan_start.focus();  
  //   return false;  
  //    }  

  // if (penarikan_end.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Penarikan End!");  
  //   document.form1.penarikan_end.focus();  
  //   return false;  
  //    }  

  // if (penarikan_nominal.length == 0) {  
  //   alert("Anda Harus Mengisikan Data Untuk Penarikan Nominal!");  
  //   document.form1.penarikan_nominal.focus();  
  //   return false;  
  //    }  

  return true;  
}  
</script>  
</head>  
<!-- bgcolor="#d6d8cb" -->   
<?php     
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById('".$fokus."').focus()>";   
?>   
<div id="waitBox" style="position:absolute; visibility:hidden;">   
<img src="images/movewait.gif" border="0" />Silahkan;tunggu...   
</div>   
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_ej_recon_edit_crm.php" onSubmit="return cek();">   
<input type=hidden id=GN name=GN value="OK">
<table  border="0" cellpadding="0" cellspacing="0" width="99%" align="center">   
<tr height="20">
<td width="28" background="../../theme/green/bgpop_01.jpg"></td>
    <td width="*" background="../../theme/green/bgpop_02a.jpg"></td>
    <td width="28" background="../../theme/green/bgpop_03.jpg"></td>
</tr>
<tr height="150">   
  <td width="28" background="../../theme/green/bgpop_04a.jpg" style="background-repeat:repeat-y"></td>   
    <td width="0" style="background-color:#FFFFFF; padding:0px">   
    <!-- CONTENT GOES HERE //--->    
  <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">   
    <!-- TABLE CONTENT -->   
    <tr height="30">   
      <td class="header" colspan="3"><div align="center">UBAH DATA STRUK ATM EJ RECON CRM</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID PROSES</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id_proses" id="id_proses" size="30" value="<?php echo $id_proses?>"  onKeyPress="return focusNext('id_proses','id_proses',event)" onFocus="showhint('Id Proses Tidak Boleh Kosong !', this, event, '100px');panggil('id_proses')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="cabang" id="cabang" size="30" value="<?php echo $cabang?>"  onKeyPress="return focusNext('cabang','cabang',event)" onFocus="showhint('Cabang Tidak Boleh Kosong !', this, event, '100px');panggil('cabang')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>DENOM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="denom" id="denom" size="30" value="<?php echo $denom?>"  onKeyPress="return focusNext('denom','denom',event)" onFocus="showhint('Denom Tidak Boleh Kosong !', this, event, '100px');panggil('denom')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>LOKASI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="lokasi" id="lokasi" size="30" value="<?php echo $lokasi?>"  onKeyPress="return focusNext('lokasi','lokasi',event)" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL EJ</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal_ej" id="tanggal_ej" size="30" value="<?php echo $tanggal_ej?>"   tabindex="6" onKeyPress="return focusNext('tanggal_ej','tanggal_ej',event)" onFocus="showhint('Tanggal Ej Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_ej')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGISIAN WAKTU</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="pengisian_waktu" id="pengisian_waktu" size="30" value="<?php echo $pengisian_waktu?>"  onKeyPress="return focusNext('pengisian_waktu','pengisian_waktu',event)" onFocus="showhint('Pengisian Waktu Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_waktu')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TOTAL PENGISIAN NOMINAL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_nominal" id="pengisian_nominal" size="30" value="<?php echo $pengisian_nominal?>"  onKeyPress="return focusNext('pengisian_nominal','pengisian_nominal',event)" onFocus="showhint('Pengisian Nominal Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_nominal')"/></td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>PENGISIAN JUMLAH DENOM 50</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_jumlah_50" id="pengisian_jumlah_50" size="30" value="<?php echo $pengisian_jumlah_50?>"  onKeyPress="return focusNext('pengisian_jumlah_50','pengisian_jumlah_50',event)" onFocus="showhint('Pengisian Jumlah Denom 50 Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_jumlah_50')"/></td>  
     </tr>
     <tr>  
      <td width="30%" ><strong>PENGISIAN NOMINAL DENOM 50</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_nominal_50" id="pengisian_nominal_50" size="30" value="<?php echo $pengisian_nominal_50?>"  onKeyPress="return focusNext('pengisian_nominal_50','pengisian_nominal_50',event)" onFocus="showhint('Pengisian Nominal Denom 50 Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_nominal_50')"/></td>  
     </tr>
     <tr>  
      <td width="30%" ><strong>PENGISIAN JUMLAH DENOM 100</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_jumlah_100" id="pengisian_jumlah_100" size="30" value="<?php echo $pengisian_jumlah_100?>"  onKeyPress="return focusNext('pengisian_jumlah_100','pengisian_jumlah_100',event)" onFocus="showhint('Pengisian Jumlah Denom 100 Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_jumlah_100')"/></td>  
     </tr>
     <tr>  
      <td width="30%" ><strong>PENGISIAN NOMINAL DENOM 100</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_nominal_100" id="pengisian_nominal_100" size="30" value="<?php echo $pengisian_nominal_100?>"  onKeyPress="return focusNext('pengisian_nominal_100','pengisian_nominal_100',event)" onFocus="showhint('Pengisian Nominal Denom 100 Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_nominal_100')"/></td>  
     </tr>
    <!-- <tr>  
      <td width="30%" ><strong>RETURN TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="return_tanggal" id="return_tanggal" size="30" value="<?php echo $return_tanggal?>"  onKeyPress="return focusNext('return_tanggal','return_tanggal',event)" onFocus="showhint('Return Tanggal Boleh Kosong !', this, event, '100px');panggil('return_tanggal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RETURN NOMINAL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="return_nominal" id="return_nominal" size="30" value="<?php echo $return_nominal?>"  onKeyPress="return focusNext('return_nominal','return_nominal',event)" onFocus="showhint('Return Nominal Boleh Kosong !', this, event, '100px');panggil('return_nominal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>REMAINING BC</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="remaining_bc" id="remaining_bc" size="30" value="<?php echo $remaining_bc?>"  onKeyPress="return focusNext('remaining_bc','remaining_bc',event)" onFocus="showhint('Remaining Bc Boleh Kosong !', this, event, '100px');panggil('remaining_bc')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>REMAINING EJ</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="remaining_ej" id="remaining_ej" size="30" value="<?php echo $remaining_ej?>"  onKeyPress="return focusNext('remaining_ej','remaining_ej',event)" onFocus="showhint('Remaining Ej Boleh Kosong !', this, event, '100px');panggil('remaining_ej')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>SELISIH FISIK BC</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="selisih_fisik_bc" id="selisih_fisik_bc" size="30" value="<?php echo $selisih_fisik_bc?>"  onKeyPress="return focusNext('selisih_fisik_bc','selisih_fisik_bc',event)" onFocus="showhint('Selisih Fisik Bc Boleh Kosong !', this, event, '100px');panggil('selisih_fisik_bc')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>SELISIH FISIK EJ</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="selisih_fisik_ej" id="selisih_fisik_ej" size="30" value="<?php echo $selisih_fisik_ej?>"  onKeyPress="return focusNext('selisih_fisik_ej','selisih_fisik_ej',event)" onFocus="showhint('Selisih Fisik Ej Boleh Kosong !', this, event, '100px');panggil('selisih_fisik_ej')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENARIKAN START</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="penarikan_start" id="penarikan_start" size="30" value="<?php echo $penarikan_start?>"  onKeyPress="return focusNext('penarikan_start','penarikan_start',event)" onFocus="showhint('Penarikan Start Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_start')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENARIKAN END</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="penarikan_end" id="penarikan_end" size="30" value="<?php echo $penarikan_end?>"  onKeyPress="return focusNext('penarikan_end','penarikan_end',event)" onFocus="showhint('Penarikan End Boleh Kosong !', this, event, '100px');panggil('penarikan_end')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENARIKAN NOMINAL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="penarikan_nominal" id="penarikan_nominal" size="30" value="<?php echo $penarikan_nominal?>"  onKeyPress="return focusNext('penarikan_nominal','penarikan_nominal',event)" onFocus="showhint('Penarikan Nominal Boleh Kosong !', this, event, '100px');panggil('penarikan_nominal')"/></td>  
     </tr>  -->
	 
    <tr>  
      <td><strong>Keterangan</strong></td>  
      <td colspan="2"><textarea name="remark" autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','simpan', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
    </tr>  
  <tr>   
      <td align="left" colspan="3">   
      <?php
      if(getIconIP()==1){
      ?>
        <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"  onFocus="panggil('simpan')"/>   
        <?php
      }
        ?>
    <input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />  
    </td>  
  </tr>   
  </table>   
    </td>   
        <td width="28" background="../../theme/green/bgpop_06a.jpg"></td>
</tr>   
  <tr height="28">
    <td width="28" background="../../theme/green/bgpop_07.jpg"></td>
      <td width="*" background="../../theme/green/bgpop_08a.jpg"></td>
      <td width="28" background="../../theme/green/bgpop_09.jpg"></td>
  </tr>
</table>   
</form>   
</body>   
</html>   
