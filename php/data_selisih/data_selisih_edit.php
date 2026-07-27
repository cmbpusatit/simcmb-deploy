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


$fokus  = "id";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$tanggal = "";  
if (isset($_REQUEST["tanggal"]))  
  $tanggal=$_REQUEST["tanggal"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$vendor = "";  
if (isset($_REQUEST["vendor"]))  
  $vendor=$_REQUEST["vendor"];
  
$isi_100 = "";  
if (isset($_REQUEST["isi_100"]))  
  $isi_100=$_REQUEST["isi_100"];

$isi_50 = "";  
if (isset($_REQUEST["isi_50"]))  
  $isi_50=$_REQUEST["isi_50"];

$return_100 = "";  
if (isset($_REQUEST["return_100"]))  
  $return_100=$_REQUEST["return_100"];

$return_50 = "";  
if (isset($_REQUEST["return_50"]))  
  $return_50=$_REQUEST["return_50"];

$billcount = "";  
if (isset($_REQUEST["billcount"]))  
  $billcount=$_REQUEST["billcount"];

$return_ej = "";  
if (isset($_REQUEST["return_ej"]))  
  $return_ej=$_REQUEST["return_ej"];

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
    $query = "update data_selisih  set  
				 tanggal_data = '$tanggal', 
				 id_atm = '$id_atm', 
				 lokasi = '$lokasi', 
				 vendor = '$vendor', 
				 isi_100 = '$isi_100', 
				 isi_50 = '$isi_50', 
				 return_100 = '$return_100', 
				 return_50 = '$return_50', 
				 billcount = '$billcount', 
				 return_ej = '$return_ej', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id = '$id' "; 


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
$sql ="select * from data_selisih where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $tanggal = $row[tanggal_data];  
     $id_atm = $row[id_atm];  
     $lokasi = $row[lokasi];  
     $vendor = $row[vendor];  
     $isi_100 = $row[isi_100];  
     $isi_50 = $row[isi_50];  
     $return_100 = $row[return_100];  
     $return_50 = $row[return_50];  
     $billcount = $row[billcount]; 
     $return_ej = $row[return_ej]; 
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
<title>Update DATA SELISIH</title>   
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
  document.location.href="data_selisih_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  id_atm = document.form1.id_atm.value;
  var  lokasi = document.form1.lokasi.value;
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
      document.location.href="data_selisih_edit.php?id="+id;  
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
  document.location.href="data_selisih_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id','id_atm','lokasi','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id = document.form1.id.value;
  var  id_atm = document.form1.id_atm.value;
  var  lokasi = document.form1.lokasi.value;
  var  remark = document.form1.remark.value;
  if (id.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id!");  
    document.form1.id.focus();  
    return false;  
     }  

  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
    return false;  
     }  

  if (lokasi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Lokasi!");  
    document.form1.lokasi.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_selisih_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA SELISIH</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')" readonly=""/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal" id="tanggal" size="30" value="<?php echo $tanggal?>"  onKeyPress="return focusNext('tanggal','tanggal',event)" onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>LOKASI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="lokasi" id="lokasi" size="30" value="<?php echo $lokasi?>"  onKeyPress="return focusNext('lokasi','lokasi',event)" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')" readonly=""/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>VENDOR</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="vendor" id="vendor" size="30" value="<?php echo $vendor?>"  onKeyPress="return focusNext('vendor','vendor',event)" onFocus="showhint('Vendor Tidak Boleh Kosong !', this, event, '100px');panggil('vendor')" readonly=""/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGISIAN 100</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="isi_100" id="isi_100" size="30" value="<?php echo $isi_100?>"  onKeyPress="return focusNext('isi_100','isi_100',event)" onFocus="showhint('isi_100 Tidak Boleh Kosong !', this, event, '100px');panggil('isi_100')" /></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGISIAN 50</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="isi_50" id="isi_50" size="30" value="<?php echo $isi_50?>"  onKeyPress="return focusNext('isi_50','isi_50',event)" onFocus="showhint('isi_50 Tidak Boleh Kosong !', this, event, '100px');panggil('isi_50')" /></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RETURN 100</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="return_100" id="return_100" size="30" value="<?php echo $return_100?>"  onKeyPress="return focusNext('return_100','return_100',event)" onFocus="showhint('return_100 Tidak Boleh Kosong !', this, event, '100px');panggil('return_100')" /></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RETURN 50</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="return_50" id="return_50" size="30" value="<?php echo $return_50?>"  onKeyPress="return focusNext('return_50','return_50',event)" onFocus="showhint('return_50 Tidak Boleh Kosong !', this, event, '100px');panggil('return_50')" /></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>BILLCOUNT</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="billcount" id="billcount" size="30" value="<?php echo $billcount?>"  onKeyPress="return focusNext('billcount','billcount',event)" onFocus="showhint('billcount Tidak Boleh Kosong !', this, event, '100px');panggil('billcount')" /></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>FISIK BY EJ</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="return_ej" id="return_ej" size="30" value="<?php echo $return_ej?>"  onKeyPress="return focusNext('return_ej','return_ej',event)" onFocus="showhint('return_ej Tidak Boleh Kosong !', this, event, '100px');panggil('return_ej')" /></td>  
     </tr> 
	 
    <tr>  
      <td><strong>KETERANGAN</strong></td>  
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
