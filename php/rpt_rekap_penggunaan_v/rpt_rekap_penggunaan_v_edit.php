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

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$realisasi_tanggal = "";  
if (isset($_REQUEST["realisasi_tanggal"]))  
  $realisasi_tanggal=$_REQUEST["realisasi_tanggal"];

$scheduler = "";  
if (isset($_REQUEST["scheduler"]))  
  $scheduler=$_REQUEST["scheduler"];

$pengisian_cpc = "";  
if (isset($_REQUEST["pengisian_cpc"]))  
  $pengisian_cpc=$_REQUEST["pengisian_cpc"];

$cr = "";  
if (isset($_REQUEST["cr"]))  
  $cr=$_REQUEST["cr"];

$penyerahan_kuncen = "";  
if (isset($_REQUEST["penyerahan_kuncen"]))  
  $penyerahan_kuncen=$_REQUEST["penyerahan_kuncen"];

$pengembalian_kuncen = "";  
if (isset($_REQUEST["pengembalian_kuncen"]))  
  $pengembalian_kuncen=$_REQUEST["pengembalian_kuncen"];

$return_cpc = "";  
if (isset($_REQUEST["return_cpc"]))  
  $return_cpc=$_REQUEST["return_cpc"];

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
    $query = "update rpt_rekap_penggunaan_v  set  
				 cabang = '$cabang', 
				 realisasi_tanggal = '$realisasi_tanggal', 
				 scheduler = '$scheduler', 
				 pengisian_cpc = '$pengisian_cpc', 
				 cr = '$cr', 
				 penyerahan_kuncen = '$penyerahan_kuncen', 
				 pengembalian_kuncen = '$pengembalian_kuncen', 
				 return_cpc = '$return_cpc', 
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
$sql ="select * from rpt_rekap_penggunaan_v where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $cabang = $row[cabang];  
     $realisasi_tanggal = $row[realisasi_tanggal];  
     $scheduler = $row[scheduler];  
     $pengisian_cpc = $row[pengisian_cpc];  
     $cr = $row[cr];  
     $penyerahan_kuncen = $row[penyerahan_kuncen];  
     $pengembalian_kuncen = $row[pengembalian_kuncen];  
     $return_cpc = $row[return_cpc];  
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
<title>Update RPT REKAP PENGGUNAAN V</title>   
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
  document.location.href="rpt_rekap_penggunaan_v_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  cabang = document.form1.cabang.value;
  var  realisasi_tanggal = document.form1.realisasi_tanggal.value;
  var  scheduler = document.form1.scheduler.value;
  var  pengisian_cpc = document.form1.pengisian_cpc.value;
  var  cr = document.form1.cr.value;
  var  penyerahan_kuncen = document.form1.penyerahan_kuncen.value;
  var  pengembalian_kuncen = document.form1.pengembalian_kuncen.value;
  var  return_cpc = document.form1.return_cpc.value;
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
      document.location.href="rpt_rekap_penggunaan_v_edit.php?id="+id;  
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
  document.location.href="rpt_rekap_penggunaan_v_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id','cabang','realisasi_tanggal','scheduler','pengisian_cpc','cr','penyerahan_kuncen','pengembalian_kuncen','return_cpc','remark');
  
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
  var  cabang = document.form1.cabang.value;
  var  realisasi_tanggal = document.form1.realisasi_tanggal.value;
  var  scheduler = document.form1.scheduler.value;
  var  pengisian_cpc = document.form1.pengisian_cpc.value;
  var  cr = document.form1.cr.value;
  var  penyerahan_kuncen = document.form1.penyerahan_kuncen.value;
  var  pengembalian_kuncen = document.form1.pengembalian_kuncen.value;
  var  return_cpc = document.form1.return_cpc.value;
  var  remark = document.form1.remark.value;
  if (id.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id!");  
    document.form1.id.focus();  
    return false;  
     }  
      
    if (isNaN(id)) {   
       alert("Data Id harus berupa bilangan!");    
     document.form1.id.focus();   
       return false;   
     }   

  if (cabang.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Cabang!");  
    document.form1.cabang.focus();  
    return false;  
     }  

  if (realisasi_tanggal.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Realisasi Tanggal!");  
    document.form1.realisasi_tanggal.focus();  
    return false;  
     }  

  if (scheduler.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Scheduler!");  
    document.form1.scheduler.focus();  
    return false;  
     }  

  if (pengisian_cpc.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Pengisian Cpc!");  
    document.form1.pengisian_cpc.focus();  
    return false;  
     }  

  if (cr.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Cr!");  
    document.form1.cr.focus();  
    return false;  
     }  

  if (penyerahan_kuncen.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Penyerahan Kuncen!");  
    document.form1.penyerahan_kuncen.focus();  
    return false;  
     }  

  if (pengembalian_kuncen.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Pengembalian Kuncen!");  
    document.form1.pengembalian_kuncen.focus();  
    return false;  
     }  

  if (return_cpc.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Return Cpc!");  
    document.form1.return_cpc.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rpt_rekap_penggunaan_v_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH RPT REKAP PENGGUNAAN V</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="cabang" id="cabang" size="30" value="<?php echo $cabang?>"  onKeyPress="return focusNext('cabang','cabang',event)" onFocus="showhint('Cabang Tidak Boleh Kosong !', this, event, '100px');panggil('cabang')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>REALISASI TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="realisasi_tanggal" id="realisasi_tanggal" size="30" value="<?php echo $realisasi_tanggal?>"   tabindex="3" onKeyPress="return focusNext('realisasi_tanggal','realisasi_tanggal',event)" onFocus="showhint('Realisasi Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('realisasi_tanggal')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>SCHEDULER</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="scheduler" id="scheduler" size="30" value="<?php echo $scheduler?>"  onKeyPress="return focusNext('scheduler','scheduler',event)" onFocus="showhint('Scheduler Tidak Boleh Kosong !', this, event, '100px');panggil('scheduler')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGISIAN CPC</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengisian_cpc" id="pengisian_cpc" size="30" value="<?php echo $pengisian_cpc?>"  onKeyPress="return focusNext('pengisian_cpc','pengisian_cpc',event)" onFocus="showhint('Pengisian Cpc Tidak Boleh Kosong !', this, event, '100px');panggil('pengisian_cpc')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>CR</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="cr" id="cr" size="30" value="<?php echo $cr?>"  onKeyPress="return focusNext('cr','cr',event)" onFocus="showhint('Cr Tidak Boleh Kosong !', this, event, '100px');panggil('cr')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENYERAHAN KUNCEN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="penyerahan_kuncen" id="penyerahan_kuncen" size="30" value="<?php echo $penyerahan_kuncen?>"  onKeyPress="return focusNext('penyerahan_kuncen','penyerahan_kuncen',event)" onFocus="showhint('Penyerahan Kuncen Tidak Boleh Kosong !', this, event, '100px');panggil('penyerahan_kuncen')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGEMBALIAN KUNCEN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="pengembalian_kuncen" id="pengembalian_kuncen" size="30" value="<?php echo $pengembalian_kuncen?>"  onKeyPress="return focusNext('pengembalian_kuncen','pengembalian_kuncen',event)" onFocus="showhint('Pengembalian Kuncen Tidak Boleh Kosong !', this, event, '100px');panggil('pengembalian_kuncen')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RETURN CPC</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="return_cpc" id="return_cpc" size="30" value="<?php echo $return_cpc?>"  onKeyPress="return focusNext('return_cpc','return_cpc',event)" onFocus="showhint('Return Cpc Tidak Boleh Kosong !', this, event, '100px');panggil('return_cpc')"/></td>  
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
