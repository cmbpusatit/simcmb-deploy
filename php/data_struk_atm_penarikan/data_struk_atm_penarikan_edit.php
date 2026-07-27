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

$nama_file = "";  
if (isset($_REQUEST["nama_file"]))  
  $nama_file=$_REQUEST["nama_file"];

$tanggal = "";  
if (isset($_REQUEST["tanggal"]))  
  $tanggal=$_REQUEST["tanggal"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$tanggal_trans = "";  
if (isset($_REQUEST["tanggal_trans"]))  
  $tanggal_trans=$_REQUEST["tanggal_trans"];

$waktu = "";  
if (isset($_REQUEST["waktu"]))  
  $waktu=$_REQUEST["waktu"];

$record = "";  
if (isset($_REQUEST["record"]))  
  $record=$_REQUEST["record"];

$nominal_penarikan = "";  
if (isset($_REQUEST["nominal_penarikan"]))  
  $nominal_penarikan=$_REQUEST["nominal_penarikan"];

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
    $query = "update data_struk_atm_penarikan  set  
				 nama_file = '$nama_file', 
				 tanggal = '$tanggal', 
				 id_atm = '$id_atm', 
				 tanggal_trans = '$tanggal_trans', 
				 waktu = '$waktu', 
				 record = '$record', 
				 nominal_penarikan = '$nominal_penarikan', 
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
$sql ="select * from data_struk_atm_penarikan where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $nama_file = $row[nama_file];  
     $tanggal = $row[tanggal];  
     $id_atm = $row[id_atm];  
     $tanggal_trans = $row[tanggal_trans];  
     $waktu = $row[waktu];  
     $record = $row[record];  
     $nominal_penarikan = $row[nominal_penarikan];  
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
<title>Update DATA STRUK ATM PENARIKAN</title>   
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
  document.location.href="data_struk_atm_penarikan_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  nama_file = document.form1.nama_file.value;
  var  tanggal = document.form1.tanggal.value;
  var  id_atm = document.form1.id_atm.value;
  var  tanggal_trans = document.form1.tanggal_trans.value;
  var  waktu = document.form1.waktu.value;
  var  record = document.form1.record.value;
  var  nominal_penarikan = document.form1.nominal_penarikan.value;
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
      document.location.href="data_struk_atm_penarikan_edit.php?id="+id;  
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
  document.location.href="data_struk_atm_penarikan_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('nama_file','tanggal','id_atm','tanggal_trans','waktu','record','nominal_penarikan','remark');
  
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
  var  nama_file = document.form1.nama_file.value;
  var  tanggal = document.form1.tanggal.value;
  var  id_atm = document.form1.id_atm.value;
  var  tanggal_trans = document.form1.tanggal_trans.value;
  var  waktu = document.form1.waktu.value;
  var  record = document.form1.record.value;
  var  nominal_penarikan = document.form1.nominal_penarikan.value;
  var  remark = document.form1.remark.value;
  if (nama_file.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama File!");  
    document.form1.nama_file.focus();  
    return false;  
     }  

  if (tanggal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal!");  
    document.form1.tanggal.focus();  
    return false;  
     }  

  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
    return false;  
     }  

  if (tanggal_trans.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal Trans!");  
    document.form1.tanggal_trans.focus();  
    return false;  
     }  

  if (waktu.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Waktu!");  
    document.form1.waktu.focus();  
    return false;  
     }  

  if (record.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Record!");  
    document.form1.record.focus();  
    return false;  
     }  

  if (nominal_penarikan.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nominal Penarikan!");  
    document.form1.nominal_penarikan.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_penarikan_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA STRUK ATM PENARIKAN</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA FILE</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_file" id="nama_file" size="30" value="<?php echo $nama_file?>"  onKeyPress="return focusNext('nama_file','nama_file',event)" onFocus="showhint('Nama File Tidak Boleh Kosong !', this, event, '100px');panggil('nama_file')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal" id="tanggal" size="30" value="<?php echo $tanggal?>"   tabindex="3" onKeyPress="return focusNext('tanggal','tanggal',event)" onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL TRANS</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="tanggal_trans" id="tanggal_trans" size="30" value="<?php echo $tanggal_trans?>"  onKeyPress="return focusNext('tanggal_trans','tanggal_trans',event)" onFocus="showhint('Tanggal Trans Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_trans')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>WAKTU</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="waktu" id="waktu" size="30" value="<?php echo $waktu?>"  onKeyPress="return focusNext('waktu','waktu',event)" onFocus="showhint('Waktu Tidak Boleh Kosong !', this, event, '100px');panggil('waktu')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RECORD</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="record" id="record" size="30" value="<?php echo $record?>"  onKeyPress="return focusNext('record','record',event)" onFocus="showhint('Record Tidak Boleh Kosong !', this, event, '100px');panggil('record')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NOMINAL PENARIKAN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nominal_penarikan" id="nominal_penarikan" size="30" value="<?php echo $nominal_penarikan?>"  onKeyPress="return focusNext('nominal_penarikan','nominal_penarikan',event)" onFocus="showhint('Nominal Penarikan Tidak Boleh Kosong !', this, event, '100px');panggil('nominal_penarikan')"/></td>  
     </tr> 
	 
    <tr>  
      <td><strong>Keterangan</strong></td>  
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
