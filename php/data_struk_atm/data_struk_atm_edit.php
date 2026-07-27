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

$type_file = "";  
if (isset($_REQUEST["type_file"]))  
  $type_file=$_REQUEST["type_file"];

$nama_file = "";  
if (isset($_REQUEST["nama_file"]))  
  $nama_file=$_REQUEST["nama_file"];

$txt = "";  
if (isset($_REQUEST["txt"]))  
  $txt=$_REQUEST["txt"];

$txt2 = "";  
if (isset($_REQUEST["txt2"]))  
  $txt2=$_REQUEST["txt2"];

$txt3 = "";  
if (isset($_REQUEST["txt3"]))  
  $txt3=$_REQUEST["txt3"];

$txt4 = "";  
if (isset($_REQUEST["txt4"]))  
  $txt4=$_REQUEST["txt4"];

$txt5 = "";  
if (isset($_REQUEST["txt5"]))  
  $txt5=$_REQUEST["txt5"];

$txt6 = "";  
if (isset($_REQUEST["txt6"]))  
  $txt6=$_REQUEST["txt6"];

$txt7 = "";  
if (isset($_REQUEST["txt7"]))  
  $txt7=$_REQUEST["txt7"];

$txt8 = "";  
if (isset($_REQUEST["txt8"]))  
  $txt8=$_REQUEST["txt8"];

$txt9 = "";  
if (isset($_REQUEST["txt9"]))  
  $txt9=$_REQUEST["txt9"];

$txt10 = "";  
if (isset($_REQUEST["txt10"]))  
  $txt10=$_REQUEST["txt10"];

$txt11 = "";  
if (isset($_REQUEST["txt11"]))  
  $txt11=$_REQUEST["txt11"];

$txt12 = "";  
if (isset($_REQUEST["txt12"]))  
  $txt12=$_REQUEST["txt12"];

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
    $query = "update data_struk_atm  set  
				 tanggal = '$tanggal', 
				 type_file = '$type_file', 
				 nama_file = '$nama_file', 
				 txt = '$txt', 
				 txt2 = '$txt2', 
				 txt3 = '$txt3', 
				 txt4 = '$txt4', 
				 txt5 = '$txt5', 
				 txt6 = '$txt6', 
				 txt7 = '$txt7', 
				 txt8 = '$txt8', 
				 txt9 = '$txt9', 
				 txt10 = '$txt10', 
				 txt11 = '$txt11', 
				 txt12 = '$txt12', 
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
$sql ="select * from data_struk_atm where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $tanggal = $row[tanggal];  
     $type_file = $row[type_file];  
     $nama_file = $row[nama_file];  
     $txt = $row[txt];  
     $txt2 = $row[txt2];  
     $txt3 = $row[txt3];  
     $txt4 = $row[txt4];  
     $txt5 = $row[txt5];  
     $txt6 = $row[txt6];  
     $txt7 = $row[txt7];  
     $txt8 = $row[txt8];  
     $txt9 = $row[txt9];  
     $txt10 = $row[txt10];  
     $txt11 = $row[txt11];  
     $txt12 = $row[txt12];  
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
<title>Update DATA STRUK ATM</title>   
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
  document.location.href="data_struk_atm_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  tanggal = document.form1.tanggal.value;
  var  type_file = document.form1.type_file.value;
  var  nama_file = document.form1.nama_file.value;
  var  txt = document.form1.txt.value;
  var  txt2 = document.form1.txt2.value;
  var  txt3 = document.form1.txt3.value;
  var  txt4 = document.form1.txt4.value;
  var  txt5 = document.form1.txt5.value;
  var  txt6 = document.form1.txt6.value;
  var  txt7 = document.form1.txt7.value;
  var  txt8 = document.form1.txt8.value;
  var  txt9 = document.form1.txt9.value;
  var  txt10 = document.form1.txt10.value;
  var  txt11 = document.form1.txt11.value;
  var  txt12 = document.form1.txt12.value;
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
      document.location.href="data_struk_atm_edit.php?id="+id;  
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
  document.location.href="data_struk_atm_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('tanggal','type_file','nama_file','txt','txt2','txt3','txt4','txt5','txt6','txt7','txt8','txt9','txt10','txt11','txt12','remark');
  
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
  var  tanggal = document.form1.tanggal.value;
  var  type_file = document.form1.type_file.value;
  var  nama_file = document.form1.nama_file.value;
  var  txt = document.form1.txt.value;
  var  txt2 = document.form1.txt2.value;
  var  txt3 = document.form1.txt3.value;
  var  txt4 = document.form1.txt4.value;
  var  txt5 = document.form1.txt5.value;
  var  txt6 = document.form1.txt6.value;
  var  txt7 = document.form1.txt7.value;
  var  txt8 = document.form1.txt8.value;
  var  txt9 = document.form1.txt9.value;
  var  txt10 = document.form1.txt10.value;
  var  txt11 = document.form1.txt11.value;
  var  txt12 = document.form1.txt12.value;
  var  remark = document.form1.remark.value;
  if (tanggal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal!");  
    document.form1.tanggal.focus();  
    return false;  
     }  

  if (type_file.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Type File!");  
    document.form1.type_file.focus();  
    return false;  
     }  

  if (nama_file.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama File!");  
    document.form1.nama_file.focus();  
    return false;  
     }  

  if (txt.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt!");  
    document.form1.txt.focus();  
    return false;  
     }  

  if (txt2.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt2!");  
    document.form1.txt2.focus();  
    return false;  
     }  

  if (txt3.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt3!");  
    document.form1.txt3.focus();  
    return false;  
     }  

  if (txt4.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt4!");  
    document.form1.txt4.focus();  
    return false;  
     }  

  if (txt5.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt5!");  
    document.form1.txt5.focus();  
    return false;  
     }  

  if (txt6.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt6!");  
    document.form1.txt6.focus();  
    return false;  
     }  

  if (txt7.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt7!");  
    document.form1.txt7.focus();  
    return false;  
     }  

  if (txt8.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt8!");  
    document.form1.txt8.focus();  
    return false;  
     }  

  if (txt9.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt9!");  
    document.form1.txt9.focus();  
    return false;  
     }  

  if (txt10.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt10!");  
    document.form1.txt10.focus();  
    return false;  
     }  

  if (txt11.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt11!");  
    document.form1.txt11.focus();  
    return false;  
     }  

  if (txt12.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Txt12!");  
    document.form1.txt12.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA STRUK ATM</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal" id="tanggal" size="30" value="<?php echo $tanggal?>"   tabindex="2" onKeyPress="return focusNext('tanggal','tanggal',event)" onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TYPE FILE</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="type_file" id="type_file" size="30" value="<?php echo $type_file?>"  onKeyPress="return focusNext('type_file','type_file',event)" onFocus="showhint('Type File Tidak Boleh Kosong !', this, event, '100px');panggil('type_file')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA FILE</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_file" id="nama_file" size="30" value="<?php echo $nama_file?>"  onKeyPress="return focusNext('nama_file','nama_file',event)" onFocus="showhint('Nama File Tidak Boleh Kosong !', this, event, '100px');panggil('nama_file')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt" required=""  autocomplete="off"   id="txt" cols="40" rows="3" onKeyPress="return focusNext('txt','txt', event)" onFocus="panggil('txt')"><?php echo $txt?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT2</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt2" required=""  autocomplete="off"   id="txt2" cols="40" rows="3" onKeyPress="return focusNext('txt2','txt2', event)" onFocus="panggil('txt2')"><?php echo $txt2?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT3</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt3" required=""  autocomplete="off"   id="txt3" cols="40" rows="3" onKeyPress="return focusNext('txt3','txt3', event)" onFocus="panggil('txt3')"><?php echo $txt3?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT4</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt4" required=""  autocomplete="off"   id="txt4" cols="40" rows="3" onKeyPress="return focusNext('txt4','txt4', event)" onFocus="panggil('txt4')"><?php echo $txt4?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT5</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt5" required=""  autocomplete="off"   id="txt5" cols="40" rows="3" onKeyPress="return focusNext('txt5','txt5', event)" onFocus="panggil('txt5')"><?php echo $txt5?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT6</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt6" required=""  autocomplete="off"   id="txt6" cols="40" rows="3" onKeyPress="return focusNext('txt6','txt6', event)" onFocus="panggil('txt6')"><?php echo $txt6?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT7</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt7" required=""  autocomplete="off"   id="txt7" cols="40" rows="3" onKeyPress="return focusNext('txt7','txt7', event)" onFocus="panggil('txt7')"><?php echo $txt7?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT8</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt8" required=""  autocomplete="off"   id="txt8" cols="40" rows="3" onKeyPress="return focusNext('txt8','txt8', event)" onFocus="panggil('txt8')"><?php echo $txt8?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT9</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt9" required=""  autocomplete="off"   id="txt9" cols="40" rows="3" onKeyPress="return focusNext('txt9','txt9', event)" onFocus="panggil('txt9')"><?php echo $txt9?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT10</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt10" required=""  autocomplete="off"   id="txt10" cols="40" rows="3" onKeyPress="return focusNext('txt10','txt10', event)" onFocus="panggil('txt10')"><?php echo $txt10?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT11</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt11" required=""  autocomplete="off"   id="txt11" cols="40" rows="3" onKeyPress="return focusNext('txt11','txt11', event)" onFocus="panggil('txt11')"><?php echo $txt11?></textarea></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TXT12</strong></td>  
        <td  width="70%" colspan="2"><textarea name="txt12" required=""  autocomplete="off"   id="txt12" cols="40" rows="3" onKeyPress="return focusNext('txt12','txt12', event)" onFocus="panggil('txt12')"><?php echo $txt12?></textarea></td>  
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
