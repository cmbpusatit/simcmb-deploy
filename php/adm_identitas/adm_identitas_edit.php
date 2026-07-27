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


$fokus  = "nama";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$nama = "";  
if (isset($_REQUEST["nama"]))  
  $nama=$_REQUEST["nama"];

  $kepala_cabang=$_REQUEST["kepala_cabang"];
  $nik_kepala_cabang=$_REQUEST["nik_kepala_cabang"];


$alamat = "";  
if (isset($_REQUEST["alamat"]))  
  $alamat=$_REQUEST["alamat"];

$telp = "";  
if (isset($_REQUEST["telp"]))  
  $telp=$_REQUEST["telp"];

$fax = "";  
if (isset($_REQUEST["fax"]))  
  $fax=$_REQUEST["fax"];

$situs = "";  
if (isset($_REQUEST["situs"]))  
  $situs=$_REQUEST["situs"];

$email = "";  
if (isset($_REQUEST["email"]))  
  $email=$_REQUEST["email"];

$logo = "";  
{
$fileName = $_FILES["logo"]["name"];  
$fileSize = $_FILES["logo"]["size"];  
$fileError = $_FILES["logo"]["error"];  
$fileType = strtoupper(substr($fileName,-3));
if($fileSize > 0 && $fileError == 0 && ($fileType == "JPG" || $fileType == "PNG"))
{  
    $created  = date("YmdHis");   
	$fileName = $created."_".$s_user."_".$fileName;
	$move = move_uploaded_file($_FILES["logo"]["tmp_name"], "../../upload/".$fileName);  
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
$logo=$fileName;

$builddate = "";  
if (isset($_REQUEST["builddate"]))  
  $builddate=$_REQUEST["builddate"];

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
    $query = "update adm_identitas  set  
				 alamat = '$alamat', 
				 telp = '$telp', 
				 fax = '$fax', 
				 kepala_cabang = '$kepala_cabang', 
				 nik_kepala_cabang = '$nik_kepala_cabang', 
				 situs = '$situs', 
				 email = '$email', 
				 builddate = '$builddate', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where nama = '$nama' "; 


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
$sql ="select * from adm_identitas where nama = '$nama'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $nama = $row[nama];  
     $alamat = $row[alamat];  
     $telp = $row[telp];  
     $fax = $row[fax];  
     $situs = $row[situs];  
     $kepala_cabang = $row[kepala_cabang];  
     $nik_kepala_cabang = $row[nik_kepala_cabang];  
     $email = $row[email];  
     $logo = $row[logo];  
     $builddate = $row[builddate];  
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
<title>Update ADM IDENTITAS</title>   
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
  document.location.href="adm_identitas_report_view.php?nama=<?php echo $nama?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  nama = document.form1.nama.value;
  var  alamat = document.form1.alamat.value;
  var  telp = document.form1.telp.value;
  var  fax = document.form1.fax.value;
  var  situs = document.form1.situs.value;
  var  email = document.form1.email.value;
  var  logo = document.form1.logo.value;
  var  builddate = document.form1.builddate.value;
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
      document.location.href="adm_identitas_edit.php?nama="+nama;  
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
  document.location.href="adm_identitas_edit.php?nama=<?php echo $nama?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('nama','alamat','telp','fax','situs','email','logo','builddate','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  nama = document.form1.nama.value;
  var  alamat = document.form1.alamat.value;
  var  telp = document.form1.telp.value;
  var  fax = document.form1.fax.value;
  var  situs = document.form1.situs.value;
  var  email = document.form1.email.value;
  var  logo = document.form1.logo.value;
  var  builddate = document.form1.builddate.value;
  var  remark = document.form1.remark.value;
  if (nama.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama!");  
    document.form1.nama.focus();  
    return false;  
     }  

  if (alamat.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Alamat!");  
    document.form1.alamat.focus();  
    return false;  
     }  

  if (telp.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Telp!");  
    document.form1.telp.focus();  
    return false;  
     }  

  if (fax.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Fax!");  
    document.form1.fax.focus();  
    return false;  
     }  

  if (situs.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Situs!");  
    document.form1.situs.focus();  
    return false;  
     }  

  if (email.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Email!");  
    document.form1.email.focus();  
    return false;  
     }  

  if (logo.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Logo!");  
    document.form1.logo.focus();  
    return false;  
     }  

  if (builddate.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Builddate!");  
    document.form1.builddate.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_identitas_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH ADM IDENTITAS</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama" id="nama" size="30" value="<?php echo $nama?>"  onKeyPress="return focusNext('nama','nama',event)" onFocus="showhint('Nama Tidak Boleh Kosong !', this, event, '100px');panggil('nama')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ALAMAT</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="alamat" id="alamat" size="30" value="<?php echo $alamat?>"  onKeyPress="return focusNext('alamat','alamat',event)" onFocus="showhint('Alamat Tidak Boleh Kosong !', this, event, '100px');panggil('alamat')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TELP</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="telp" id="telp" size="30" value="<?php echo $telp?>"  onKeyPress="return focusNext('telp','telp',event)" onFocus="showhint('Telp Tidak Boleh Kosong !', this, event, '100px');panggil('telp')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>FAX</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="fax" id="fax" size="30" value="<?php echo $fax?>"  onKeyPress="return focusNext('fax','fax',event)" onFocus="showhint('Fax Tidak Boleh Kosong !', this, event, '100px');panggil('fax')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>SITUS</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="situs" id="situs" size="30" value="<?php echo $situs?>"  onKeyPress="return focusNext('situs','situs',event)" onFocus="showhint('Situs Tidak Boleh Kosong !', this, event, '100px');panggil('situs')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>EMAIL</strong></td>  
        <td  width="70%" colspan="2"><input type="email" required="" autocomplete="off"  name="email" id="email" size="30" value="<?php echo $email?>"  onKeyPress="return focusNext('email','email',event)" onFocus="showhint('Email Tidak Boleh Kosong !', this, event, '100px');panggil('email')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>BUILDDATE</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="builddate" id="builddate" size="30" value="<?php echo $builddate?>"  onKeyPress="return focusNext('builddate','builddate',event)" onFocus="showhint('Builddate Tidak Boleh Kosong !', this, event, '100px');panggil('builddate')"/></td>  
     </tr> 

    <tr>  
      <td width="30%" ><strong>KEPALA CABANG</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="kepala_cabang" id="kepala_cabang" size="30" value="<?php echo $kepala_cabang?>"  onKeyPress="return focusNext('kepala_cabang','kepala_cabang',event)" onFocus="showhint('kepala_cabang Tidak Boleh Kosong !', this, event, '100px');panggil('kepala_cabang')"/></td>  
     </tr> 

    <tr>  
      <td width="30%" ><strong>NIK KEPALA CABANG</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nik_kepala_cabang" id="nik_kepala_cabang" size="30" value="<?php echo $nik_kepala_cabang?>"  onKeyPress="return focusNext('nik_kepala_cabang','nik_kepala_cabang',event)" onFocus="showhint('nik_kepala_cabang Tidak Boleh Kosong !', this, event, '100px');panggil('nik_kepala_cabang')"/></td>  
     </tr> 

	 
    <tr>  
      <td><strong>CABANG</strong></td>  
      <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="remark" id="remark" size="30" value="<?php echo $remark?>"  onKeyPress="return focusNext('remark','remark',event)" onFocus="showhint('remark Tidak Boleh Kosong !', this, event, '100px');panggil('remark')"/></td>  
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
