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

$nama_versi = "";  
if (isset($_REQUEST["nama_versi"]))  
  $nama_versi=$_REQUEST["nama_versi"];

$status_versi = "";  
if (isset($_REQUEST["status_versi"]))  
  $status_versi=$_REQUEST["status_versi"];

$berlaku_awal = "";  
if (isset($_REQUEST["berlaku_awal"]))  
  $berlaku_awal=$_REQUEST["berlaku_awal"];

$berlaku_akhir = "";  
if (isset($_REQUEST["berlaku_akhir"]))  
  $berlaku_akhir=$_REQUEST["berlaku_akhir"];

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
    $query = "update adm_version  set  
				 nama_versi = '$nama_versi', 
				 status_versi = '$status_versi', 
				 berlaku_awal = '$berlaku_awal', 
				 berlaku_akhir = '$berlaku_akhir', 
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
$sql ="select * from adm_version where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $nama_versi = $row[nama_versi];  
     $status_versi = $row[status_versi];  
     $berlaku_awal = $row[berlaku_awal];  
     $berlaku_akhir = $row[berlaku_akhir];  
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
<title>Update ADM VERSION</title>   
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
  document.location.href="adm_version_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  nama_versi = document.form1.nama_versi.value;
  var  status_versi = document.form1.status_versi.value;
  var  berlaku_awal = document.form1.berlaku_awal.value;
  var  berlaku_akhir = document.form1.berlaku_akhir.value;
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
      document.location.href="adm_version_edit.php?id="+id;  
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
  document.location.href="adm_version_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('nama_versi','status_versi','berlaku_awal','berlaku_akhir','remark');
  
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
  var  nama_versi = document.form1.nama_versi.value;
  var  status_versi = document.form1.status_versi.value;
  var  berlaku_awal = document.form1.berlaku_awal.value;
  var  berlaku_akhir = document.form1.berlaku_akhir.value;
  var  remark = document.form1.remark.value;
  if (nama_versi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama Versi!");  
    document.form1.nama_versi.focus();  
    return false;  
     }  

  if (status_versi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Status Versi!");  
    document.form1.status_versi.focus();  
    return false;  
     }  

  if (berlaku_awal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Berlaku Awal!");  
    document.form1.berlaku_awal.focus();  
    return false;  
     }  

  if (berlaku_akhir.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Berlaku Akhir!");  
    document.form1.berlaku_akhir.focus();  
    return false;  
     }  

  if (remark.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Remark!");  
    document.form1.remark.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_version_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH ADM VERSION</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA VERSI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_versi" id="nama_versi" size="30" value="<?php echo $nama_versi?>"  onKeyPress="return focusNext('nama_versi','nama_versi',event)" onFocus="showhint('Nama Versi Tidak Boleh Kosong !', this, event, '100px');panggil('nama_versi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>STATUS VERSI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="status_versi" id="status_versi" size="30" value="<?php echo $status_versi?>"  onKeyPress="return focusNext('status_versi','status_versi',event)" onFocus="showhint('Status Versi Tidak Boleh Kosong !', this, event, '100px');panggil('status_versi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>BERLAKU AWAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="berlaku_awal" id="berlaku_awal" size="30" value="<?php echo $berlaku_awal?>"   tabindex="4" onKeyPress="return focusNext('berlaku_awal','berlaku_awal',event)" onFocus="showhint('Berlaku Awal Tidak Boleh Kosong !', this, event, '100px');panggil('berlaku_awal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>BERLAKU AKHIR</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="berlaku_akhir" id="berlaku_akhir" size="30" value="<?php echo $berlaku_akhir?>"   tabindex="5" onKeyPress="return focusNext('berlaku_akhir','berlaku_akhir',event)" onFocus="showhint('Berlaku Akhir Tidak Boleh Kosong !', this, event, '100px');panggil('berlaku_akhir')"/></td>  
     </tr> 
	 
    <tr>  
      <td><strong>Keterangan</strong></td>  
      <td colspan="2"><textarea name="remark" required=""  autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','simpan', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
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
