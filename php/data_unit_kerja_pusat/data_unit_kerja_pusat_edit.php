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


$fokus  = "unit_kerja";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$unit_kerja = "";  
if (isset($_REQUEST["unit_kerja"]))  
  $unit_kerja=$_REQUEST["unit_kerja"];

$nama_unit_kerja = "";  
if (isset($_REQUEST["nama_unit_kerja"]))  
  $nama_unit_kerja=$_REQUEST["nama_unit_kerja"];

$kepala_unit = "";  
if (isset($_REQUEST["kepala_unit"]))  
  $kepala_unit=$_REQUEST["kepala_unit"];

$telp_unit = "";  
if (isset($_REQUEST["telp_unit"]))  
  $telp_unit=$_REQUEST["telp_unit"];

$email_unit = "";  
if (isset($_REQUEST["email_unit"]))  
  $email_unit=$_REQUEST["email_unit"];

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
    $query = "update cmb_admin2.data_unit_kerja_pusat  set  
				 nama_unit_kerja = '$nama_unit_kerja', 
				 kepala_unit = '$kepala_unit', 
				 telp_unit = '$telp_unit', 
				 email_unit = '$email_unit', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where unit_kerja = '$unit_kerja' "; 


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
$sql ="select * from cmb_admin2.data_unit_kerja_pusat where unit_kerja = '$unit_kerja'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $unit_kerja = $row[unit_kerja];  
     $nama_unit_kerja = $row[nama_unit_kerja];  
     $kepala_unit = $row[kepala_unit];  
     $telp_unit = $row[telp_unit];  
     $email_unit = $row[email_unit];  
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
<title>Update DATA UNIT KERJA</title>   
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
  document.location.href="data_unit_kerja_pusat_report_view.php?unit_kerja=<?php echo $unit_kerja?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  unit_kerja = document.form1.unit_kerja.value;
  var  nama_unit_kerja = document.form1.nama_unit_kerja.value;
  var  kepala_unit = document.form1.kepala_unit.value;
  var  telp_unit = document.form1.telp_unit.value;
  var  email_unit = document.form1.email_unit.value;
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
      document.location.href="data_unit_kerja_pusat_edit.php?unit_kerja="+unit_kerja;  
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
  document.location.href="data_unit_kerja_pusat_edit.php?unit_kerja=<?php echo $unit_kerja?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('unit_kerja','nama_unit_kerja','kepala_unit','telp_unit','email_unit','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  unit_kerja = document.form1.unit_kerja.value;
  var  nama_unit_kerja = document.form1.nama_unit_kerja.value;
  var  kepala_unit = document.form1.kepala_unit.value;
  var  telp_unit = document.form1.telp_unit.value;
  var  email_unit = document.form1.email_unit.value;
  var  remark = document.form1.remark.value;
  if (unit_kerja.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Unit Kerja!");  
    document.form1.unit_kerja.focus();  
    return false;  
     }  

  if (nama_unit_kerja.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama Unit Kerja!");  
    document.form1.nama_unit_kerja.focus();  
    return false;  
     }  

  if (kepala_unit.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kepala Unit!");  
    document.form1.kepala_unit.focus();  
    return false;  
     }  

  if (telp_unit.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Telp Unit!");  
    document.form1.telp_unit.focus();  
    return false;  
     }  

  if (email_unit.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Email Unit!");  
    document.form1.email_unit.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_unit_kerja_pusat_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA UNIT KERJA</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>UNIT KERJA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="unit_kerja" id="unit_kerja" size="30" value="<?php echo $unit_kerja?>"  onKeyPress="return focusNext('unit_kerja','unit_kerja',event)" onFocus="showhint('Unit Kerja Tidak Boleh Kosong !', this, event, '100px');panggil('unit_kerja')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA UNIT KERJA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_unit_kerja" id="nama_unit_kerja" size="30" value="<?php echo $nama_unit_kerja?>"  onKeyPress="return focusNext('nama_unit_kerja','nama_unit_kerja',event)" onFocus="showhint('Nama Unit Kerja Tidak Boleh Kosong !', this, event, '100px');panggil('nama_unit_kerja')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KEPALA UNIT</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="kepala_unit" id="kepala_unit" size="30" value="<?php echo $kepala_unit?>"  onKeyPress="return focusNext('kepala_unit','kepala_unit',event)" onFocus="showhint('Kepala Unit Tidak Boleh Kosong !', this, event, '100px');panggil('kepala_unit')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TELP UNIT</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="telp_unit" id="telp_unit" size="30" value="<?php echo $telp_unit?>"  onKeyPress="return focusNext('telp_unit','telp_unit',event)" onFocus="showhint('Telp Unit Tidak Boleh Kosong !', this, event, '100px');panggil('telp_unit')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>EMAIL UNIT</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="email_unit" id="email_unit" size="30" value="<?php echo $email_unit?>"  onKeyPress="return focusNext('email_unit','email_unit',event)" onFocus="showhint('Email Unit Tidak Boleh Kosong !', this, event, '100px');panggil('email_unit')"/></td>  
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
