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

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$tanggal_isi = "";  
if (isset($_REQUEST["tanggal_isi"]))  
  $tanggal_isi=$_REQUEST["tanggal_isi"];

$tanggal_return = "";  
if (isset($_REQUEST["tanggal_return"]))  
  $tanggal_return=$_REQUEST["tanggal_return"];

$jumlah_return = "";  
if (isset($_REQUEST["jumlah_return"]))  
  $jumlah_return=$_REQUEST["jumlah_return"];

$bill_count = "";  
if (isset($_REQUEST["bill_count"]))  
  $bill_count=$_REQUEST["bill_count"];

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
    $query = "update rbc_return_bc  set  
				 id_atm = '$id_atm', 
				 lokasi = '$lokasi', 
				 denom = '$denom', 
				 tanggal_isi = '$tanggal_isi', 
				 tanggal_return = '$tanggal_return', 
				 jumlah_return = '$jumlah_return', 
				 bill_count = '$bill_count', 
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
$sql ="select * from rbc_return_bc where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $id_atm = $row[id_atm];  
     //$lokasi = $row[lokasi];  
	 $lokasi = "-";  
     $denom = $row[denom];  
     $tanggal_isi = $row[tanggal_isi];  
     $tanggal_return = $row[tanggal_return];  
     $jumlah_return = $row[jumlah_return];  
     $bill_count = $row[bill_count];  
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
<title>Update RBC RETURN BC</title>   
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
  document.location.href="rbc_return_bc_report_view.php?id=<?php echo $id?>&OK=OK"; 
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
  var  denom = document.form1.denom.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  tanggal_return = document.form1.tanggal_return.value;
  var  jumlah_return = document.form1.jumlah_return.value;
  var  bill_count = document.form1.bill_count.value;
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
      document.location.href="rbc_return_bc_edit.php?id="+id;  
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
  document.location.href="rbc_return_bc_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id_atm','lokasi','denom','tanggal_isi','tanggal_return','jumlah_return','bill_count','remark');
  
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
  var  denom = document.form1.denom.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  tanggal_return = document.form1.tanggal_return.value;
  var  jumlah_return = document.form1.jumlah_return.value;
  var  bill_count = document.form1.bill_count.value;
  var  remark = document.form1.remark.value;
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

  if (denom.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Denom!");  
    document.form1.denom.focus();  
    return false;  
     }  
      
    if (isNaN(denom)) {   
       alert("Data Denom harus berupa bilangan!");    
     document.form1.denom.focus();   
       return false;   
     }   

  if (tanggal_isi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal Isi!");  
    document.form1.tanggal_isi.focus();  
    return false;  
     }  

  if (tanggal_return.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tanggal Return!");  
    document.form1.tanggal_return.focus();  
    return false;  
     }  

  if (jumlah_return.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Jumlah Return!");  
    document.form1.jumlah_return.focus();  
    return false;  
     }  
      
    if (isNaN(jumlah_return)) {   
       alert("Data Jumlah Return harus berupa bilangan!");    
     document.form1.jumlah_return.focus();   
       return false;   
     }   

  if (bill_count.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Bill Count!");  
    document.form1.bill_count.focus();  
    return false;  
     }  
      
    if (isNaN(bill_count)) {   
       alert("Data Bill Count harus berupa bilangan!");    
     document.form1.bill_count.focus();   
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rbc_return_bc_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH RBC RETURN BC</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <input type="hidden" required="" autocomplete="off"  name="lokasi" id="lokasi" size="30" value="<?php echo $lokasi?>"  onKeyPress="return focusNext('lokasi','lokasi',event)" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')"/>
	
    <tr>  
      <td width="30%" ><strong>DENOM</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" readonly  autocomplete="off"  size="40"  name="denom" id="denom" size="30" value="<?php echo $denom?>"  onKeyPress="return focusNext('denom','denom',event)" onFocus="showhint('Denom Tidak Boleh Kosong !', this, event, '100px');panggil('denom')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL ISI</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" readonly  autocomplete="off"  name="tanggal_isi" id="tanggal_isi" size="30" value="<?php echo $tanggal_isi?>"   tabindex="5" onKeyPress="return focusNext('tanggal_isi','tanggal_isi',event)" onFocus="showhint('Tanggal Isi Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_isi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TANGGAL RETURN</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal_return" id="tanggal_return" size="30" value="<?php echo $tanggal_return?>"   tabindex="6" onKeyPress="return focusNext('tanggal_return','tanggal_return',event)" onFocus="showhint('Tanggal Return Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_return')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>JUMLAH RETURN</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="jumlah_return" id="jumlah_return" size="30" value="<?php echo $jumlah_return?>"  onKeyPress="return focusNext('jumlah_return','jumlah_return',event)" onFocus="showhint('Jumlah Return Tidak Boleh Kosong !', this, event, '100px');panggil('jumlah_return')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>BILL COUNT</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="bill_count" id="bill_count" size="30" value="<?php echo $bill_count?>"  onKeyPress="return focusNext('bill_count','bill_count',event)" onFocus="showhint('Bill Count Tidak Boleh Kosong !', this, event, '100px');panggil('bill_count')"/></td>  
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
