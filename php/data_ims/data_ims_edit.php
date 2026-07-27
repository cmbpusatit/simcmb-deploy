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


$fokus  = "id_kendaraan";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id_kendaraan = "";  
if (isset($_REQUEST["id_kendaraan"]))  
  $id_kendaraan=$_REQUEST["id_kendaraan"];

$jenis_kendaraan = "";  
if (isset($_REQUEST["jenis_kendaraan"]))  
  $jenis_kendaraan=$_REQUEST["jenis_kendaraan"];

$nomor_polisi = "";  
if (isset($_REQUEST["nomor_polisi"]))  
  $nomor_polisi=$_REQUEST["nomor_polisi"];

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
    $query = "update data_kendaraan  set  
				 jenis_kendaraan = '$jenis_kendaraan', 
				 nomor_polisi = '$nomor_polisi', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id_kendaraan = '$id_kendaraan' "; 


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
$sql ="select * from data_kendaraan where id_kendaraan = '$id_kendaraan'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id_kendaraan = $row[id_kendaraan];  
     $jenis_kendaraan = $row[jenis_kendaraan];  
     $nomor_polisi = $row[nomor_polisi];  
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
<title>Update DATA KENDARAAN</title>   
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
  document.location.href="data_kendaraan_report_view.php?id_kendaraan=<?php echo $id_kendaraan?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id_kendaraan = document.form1.id_kendaraan.value;
  var  jenis_kendaraan = document.form1.jenis_kendaraan.value;
  var  nomor_polisi = document.form1.nomor_polisi.value;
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
      document.location.href="data_kendaraan_edit.php?id_kendaraan="+id_kendaraan;  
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
  document.location.href="data_kendaraan_edit.php?id_kendaraan=<?php echo $id_kendaraan?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id_kendaraan','jenis_kendaraan','nomor_polisi','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id_kendaraan = document.form1.id_kendaraan.value;
  var  jenis_kendaraan = document.form1.jenis_kendaraan.value;
  var  nomor_polisi = document.form1.nomor_polisi.value;
  var  remark = document.form1.remark.value;
  if (id_kendaraan.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Kendaraan!");  
    document.form1.id_kendaraan.focus();  
    return false;  
     }  

  if (jenis_kendaraan.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Jenis Kendaraan!");  
    document.form1.jenis_kendaraan.focus();  
    return false;  
     }  

  if (nomor_polisi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nomor Polisi!");  
    document.form1.nomor_polisi.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_kendaraan_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA KENDARAAN</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID KENDARAAN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id_kendaraan" id="id_kendaraan" size="30" value="<?php echo $id_kendaraan?>"  onKeyPress="return focusNext('id_kendaraan','id_kendaraan',event)" onFocus="showhint('Id Kendaraan Tidak Boleh Kosong !', this, event, '100px');panggil('id_kendaraan')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>JENIS KENDARAAN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="jenis_kendaraan" id="jenis_kendaraan" size="30" value="<?php echo $jenis_kendaraan?>"  onKeyPress="return focusNext('jenis_kendaraan','jenis_kendaraan',event)" onFocus="showhint('Jenis Kendaraan Tidak Boleh Kosong !', this, event, '100px');panggil('jenis_kendaraan')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NOMOR POLISI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nomor_polisi" id="nomor_polisi" size="30" value="<?php echo $nomor_polisi?>"  onKeyPress="return focusNext('nomor_polisi','nomor_polisi',event)" onFocus="showhint('Nomor Polisi Tidak Boleh Kosong !', this, event, '100px');panggil('nomor_polisi')"/></td>  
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
