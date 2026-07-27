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

$return_tanggal = date("Y-m-d");  
$return_tanggal = GetValue("dual","DATE_ADD('$return_tanggal', INTERVAL -1 DAY)","1=1");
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


  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
$denom_old = GetValue("data_struk_atm_ej_recon","denom","id_proses = '$id_proses'");
$id_atm = GetValue("data_struk_atm_ej_recon","id_atm","id_proses = '$id_proses'");
$tanggal_ej = GetValue("data_struk_atm_ej_recon","tanggal_ej","id_proses = '$id_proses'");
	
    $query = "update data_struk_atm_ej_recon  set  
				 denom = '$denom', 
				 pengisian_waktu = '$pengisian_waktu', 
				 pengisian_nominal = '$pengisian_nominal', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id_proses = '$id_proses' "; 

mysqli_query($koneksi,"update rbc_return_bc set denom='$denom' where id_atm='$id_atm' and denom='$denom_old' and tanggal_isi='$tanggal_ej'");

		$result = mysqli_query($koneksi,$query) ;    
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
$sql ="select * from data_struk_atm_ej_recon where id_proses = '$id_proses'";    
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

$return_tanggal = $tanggal_ej;

?>    
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Update DATA STRUK ATM EJ RECON</title>   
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
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  return_tanggal = document.form1.return_tanggal.value;
  var  return_nominal = document.form1.return_nominal.value;
  var  remaining_bc = document.form1.remaining_bc.value;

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
 
function panggil(elem)  
{  
  var lain = new Array('id_atm','lokasi','return_tanggal','return_nominal','remaining_bc','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  return_tanggal = document.form1.return_tanggal.value;
  var  return_nominal = document.form1.return_nominal.value;
  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
    return false;  
     }  


  if (return_tanggal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Return Tanggal!");  
    document.form1.return_tanggal.focus();  
    return false;  
     }  

  if (return_nominal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Return Nominal!");  
    document.form1.return_nominal.focus();  
    return false;  
     }  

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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_ej_recon_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA STRUK ATM EJ RECON</div></td>   
    </tr> 

	<input type="hidden" readonly required="" autocomplete="off"  name="id_proses" id="id_proses" size="30" value="<?php echo $id_proses?>"  onKeyPress="return focusNext('id_proses','id_proses',event)" onFocus="showhint('Id Proses Tidak Boleh Kosong !', this, event, '100px');panggil('id_proses')"/>

    <tr>  
      <td width="30%" align=right><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" align=right ><strong>DENOM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="denom" id="denom" size="30" value="<?php echo $denom?>"  onKeyPress="return focusNext('denom','denom',event)" onFocus="showhint('Denom Tidak Boleh Kosong !', this, event, '100px');panggil('denom')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" align=right ><strong>LOKASI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="lokasi" id="lokasi" size="30" value="<?php echo $lokasi?>"  onKeyPress="return focusNext('lokasi','lokasi',event)" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" align=right><strong>PENGISIAN WAKTU</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_waktu" id="pengisian_waktu" size="30" value="<?php echo $pengisian_waktu?>"  onKeyPress="return focusNext('pengisian_waktu','pengisian_waktu',event)" onFocus="showhint('Pengisian Waktu Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_waktu')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" align=right><strong>PENGISIAN NOMINAL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_nominal" id="pengisian_nominal" size="30" value="<?php echo $pengisian_nominal?>"  onKeyPress="return focusNext('pengisian_nominal','pengisian_nominal',event)" onFocus="showhint('Pengisian Nominal Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_nominal')"/></td>  
     </tr> 

<input type="hidden" required="" autocomplete="off"  name="return_nominal" id="return_nominal" size="30" value="0"  onKeyPress="return focusNext('return_nominal','return_nominal',event)" onFocus="showhint('Return Nominal Tidak Boleh Kosong !', this, event, '100px');panggil('return_nominal')"/>
<input type="hidden" required="" readonly autocomplete="off"  name="return_tanggal" id="return_tanggal" size="30" value="-"  onKeyPress="return focusNext('return_tanggal','return_tanggal',event)" onFocus="showhint('Return Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('return_tanggal')"/>
<input type="hidden" required="" autocomplete="off"  name="remaining_bc" id="remaining_bc" size="30" value="0"  onKeyPress="return focusNext('remaining_bc','remaining_bc',event)" onFocus="showhint('Remaining Bc Tidak Boleh Kosong !', this, event, '100px');panggil('remaining_bc')"/>
 
    <tr>  
      <td align=right><strong>Keterangan</strong></td>  
      <td colspan="2"><textarea name="remark" autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','simpan', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
    </tr>  
  <tr>   
      <td align="left" colspan="3">   
        <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"  onFocus="panggil('simpan')"/>   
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
