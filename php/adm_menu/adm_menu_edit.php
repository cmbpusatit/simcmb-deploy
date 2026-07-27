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

$system = "cmb_admin.adm_menu_cabang";  
if (isset($_REQUEST["system"]))  
  $system=$_REQUEST["system"];

$kode_menu = "";  
if (isset($_REQUEST["kode_menu"]))  
  $kode_menu=$_REQUEST["kode_menu"];

$nama_menu = "";  
if (isset($_REQUEST["nama_menu"]))  
  $nama_menu=$_REQUEST["nama_menu"];

$induk = "";  
if (isset($_REQUEST["induk"]))  
  $induk=$_REQUEST["induk"];

$modul = "";  
if (isset($_REQUEST["modul"]))  
  $modul=$_REQUEST["modul"];

$nama_folder = "";  
if (isset($_REQUEST["nama_folder"]))  
  $nama_folder=$_REQUEST["nama_folder"];

$image = "";  
if (isset($_REQUEST["image"]))  
  $image=$_REQUEST["image"];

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
    $query = "update $system  set  
				 kode_menu = '$kode_menu', 
				 nama_menu = '$nama_menu', 
				 induk = '$induk', 
				 modul = '$modul', 
				 nama_folder = '$nama_folder', 
				 image = '$image', 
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
$sql ="select * from $system where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $kode_menu = $row[kode_menu];  
     $nama_menu = $row[nama_menu];  
     $induk = $row[induk];  
     $modul = $row[modul];  
     $nama_folder = $row[nama_folder];  
     $image = $row[image];  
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
<title>Update ADM MENU</title>   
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
	$(function () {
		$("#modul").chosen({search_contains: true,no_results_text: "modul Tidak Ditemukan",width:"90%"});
	});
	</script> 
	


<script language="javascript">   
 
function BackView(){    
  document.location.href="adm_menu_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  kode_menu = document.form1.kode_menu.value;
  var  nama_menu = document.form1.nama_menu.value;
  var  induk = document.form1.induk.value;
  var  modul = document.form1.modul.value;
  var  nama_folder = document.form1.nama_folder.value;
  var  image = document.form1.image.value;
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
      document.location.href="adm_menu_edit.php?id="+id;  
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
  document.location.href="adm_menu_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('kode_menu','nama_menu','induk','modul','nama_folder','image','remark');
  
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
  var  kode_menu = document.form1.kode_menu.value;
  var  nama_menu = document.form1.nama_menu.value;
  var  induk = document.form1.induk.value;
  var  modul = document.form1.modul.value;
  var  nama_folder = document.form1.nama_folder.value;
  var  image = document.form1.image.value;
  var  remark = document.form1.remark.value;
  if (kode_menu.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kode Menu!");  
    document.form1.kode_menu.focus();  
    return false;  
     }  

  if (nama_menu.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama Menu!");  
    document.form1.nama_menu.focus();  
    return false;  
     }  

  if (induk.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Induk!");  
    document.form1.induk.focus();  
    return false;  
     }  

  if (modul.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Modul!");  
    document.form1.modul.focus();  
    return false;  
     }  

  if (nama_folder.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama Folder!");  
    document.form1.nama_folder.focus();  
    return false;  
     }  

  if (image.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Image!");  
    document.form1.image.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_menu_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH ADM MENU</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <input type="hidden" name="system" value="<?php echo $system?>"/>
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KODE MENU</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="kode_menu" id="kode_menu" size="30" value="<?php echo $kode_menu?>"  onKeyPress="return focusNext('kode_menu','kode_menu',event)" onFocus="showhint('Kode Menu Tidak Boleh Kosong !', this, event, '100px');panggil('kode_menu')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA MENU</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_menu" id="nama_menu" size="30" value="<?php echo $nama_menu?>"  onKeyPress="return focusNext('nama_menu','nama_menu',event)" onFocus="showhint('Nama Menu Tidak Boleh Kosong !', this, event, '100px');panggil('nama_menu')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>INDUK</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="induk" id="induk" size="30" value="<?php echo $induk?>"  onKeyPress="return focusNext('induk','induk',event)" onFocus="showhint('Induk Tidak Boleh Kosong !', this, event, '100px');panggil('induk')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>MODUL</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="modul" id="modul" tabindex="5" onKeyPress="return focusNext('modul','modul',event)" onFocus="showhint('Anda Harus Memilih Modul !', this, event, '100px');panggil('modul')">  
			<option value="" <?php echo StringIsSelected("", $modul); ?>>Pilih</option>  
			<?php  
      OpenDb();                      
      $modulee=str_replace('menu','modul',$system);
			$sql ="select * from $modulee ";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[modul]?>" <?php echo StringIsSelected($row[modul], $modul); ?>><?php echo $row[nama_modul]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>NAMA FOLDER</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama_folder" id="nama_folder" size="30" value="<?php echo $nama_folder?>"  onKeyPress="return focusNext('nama_folder','nama_folder',event)" onFocus="showhint('Nama Folder Tidak Boleh Kosong !', this, event, '100px');panggil('nama_folder')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>IMAGE</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="image" id="image" size="30" value="<?php echo $image?>"  onKeyPress="return focusNext('image','image',event)" onFocus="showhint('Image Tidak Boleh Kosong !', this, event, '100px');panggil('image')"/></td>  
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
