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

$fokus  = "username";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$username = "";  
if (isset($_REQUEST["username"]))  
  $username=$_REQUEST["username"];

$password = "";  
if (isset($_REQUEST["password"]))  
  $password=$_REQUEST["password"];

$role_id = "";  
if (isset($_REQUEST["role_id"]))  
  $role_id=$_REQUEST["role_id"];

$id_cabang = "";  
if (isset($_REQUEST["id_cabang"]))  
  $id_cabang=$_REQUEST["id_cabang"];

$email = "";  
if (isset($_REQUEST["email"]))  
  $email=$_REQUEST["email"];

$nama = "";  
if (isset($_REQUEST["nama"]))  
  $nama=$_REQUEST["nama"];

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

$p_db = "cmb_admin2";  
if (isset($_REQUEST["p_db"]))  
  $p_db=$_REQUEST["p_db"];

// $dbnya='cmb_admin';
// if($_SESSION['G_DATABASE']=='cmb_admin2')
//   $dbnya='cmb_admin2';

$dbnya=$p_db;
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
    $query = "insert into adm_user  set  
				 username = '$username', 
				 password = '$password', 
				 role_id = '$role_id', 
				 id_cabang = '$id_cabang', 
				 email = '$email', 
				 nama = '$nama', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 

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
$sql ="select * from adm_user where username = '$username'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $username = $row[username];  
     $password = $row[password];  
     $role_id = $row[role_id];  
     $id_cabang = $row[id_cabang];  
     $email = $row[email];  
     $nama = $row[nama];  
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
<title>Tambah ADM USER</title>   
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
		$("#role_id").chosen({search_contains: true,no_results_text: "role_id Tidak Ditemukan",width:"90%"});
	});
	</script> 
	<script language="javascript">
	$(function () {
		$("#id_cabang").chosen({search_contains: true,no_results_text: "id_cabang Tidak Ditemukan",width:"90%"});
	});
	</script> 
	
<script language="javascript">   
 
function BackView(){    
  document.location.href="adm_user_report_view.php?username=<?php echo $username?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  username = document.form1.username.value;
  var  password = document.form1.password.value;
  var  role_id = document.form1.role_id.value;
  var  id_cabang = document.form1.id_cabang.value;
  var  email = document.form1.email.value;
  var  nama = document.form1.nama.value;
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
      document.location.href="adm_user_add.php?username="+username;  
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
  document.location.href="adm_user_add.php?username=<?php echo $username?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('username','password','role_id','id_cabang','email','nama','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  username = document.form1.username.value;
  var  password = document.form1.password.value;
  var  role_id = document.form1.role_id.value;
  var  id_cabang = document.form1.id_cabang.value;
  var  email = document.form1.email.value;
  var  nama = document.form1.nama.value;
  var  remark = document.form1.remark.value;
  if (username.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Username!");  
    document.form1.username.focus();  
    return false;  
     }  

  if (password.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Password!");  
    document.form1.password.focus();  
    return false;  
     }  

  if (role_id.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Role Id!");  
    document.form1.role_id.focus();  
    return false;  
     }  

  if (id_cabang.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Cabang!");  
    document.form1.id_cabang.focus();  
    return false;  
     }  

  if (email.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Email!");  
    document.form1.email.focus();  
    return false;  
     }  

  if (nama.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nama!");  
    document.form1.nama.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_user_add.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">TAMBAH ADM USER</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>SYSTEM</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="p_db" id="p_db" tabindex="3" onKeyPress="return focusNext('p_db','p_db',event)" onFocus="showhint('Anda Harus Memilih Role Id !', this, event, '100px');panggil('p_db')" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected("", $p_db); ?>>Pilih</option>  
			<option value="cmb_admin2" <?php echo StringIsSelected("cmb_admin2", $p_db); ?>>PUSAT</option>  
			<option value="cmb_admin" <?php echo StringIsSelected("cmb_admin", $p_db); ?>>OPERASIONAL</option>  
		</select>
        </td>  
     </tr>
    <tr>  
      <td width="30%" ><strong>USERNAME</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="username" id="username" size="30" value="<?php echo $username?>"  onKeyPress="return focusNext('username','username',event)" onFocus="showhint('Username Tidak Boleh Kosong !', this, event, '100px');panggil('username')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PASSWORD</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="password" id="password" size="30" value="<?php echo $password?>"  onKeyPress="return focusNext('password','password',event)" onFocus="showhint('Password Tidak Boleh Kosong !', this, event, '100px');panggil('password')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ROLE ID</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="role_id" id="role_id" tabindex="3" onKeyPress="return focusNext('role_id','role_id',event)" onFocus="showhint('Anda Harus Memilih Role Id !', this, event, '100px');panggil('role_id')">  
			<option value="" <?php echo StringIsSelected("", $role_id); ?>>Pilih</option>  
			<?php  
			OpenDb();                      
			$sql ="select * from $dbnya.adm_role ";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[role_id]?>" <?php echo StringIsSelected($row[role_id], $role_id); ?>><?php echo $row[nama_role]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>ID CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="id_cabang" id="id_cabang" tabindex="4" onKeyPress="return focusNext('id_cabang','id_cabang',event)" onFocus="showhint('Anda Harus Memilih Id Cabang !', this, event, '100px');panggil('id_cabang')">  
			<option value="" <?php echo StringIsSelected("", $id_cabang); ?>>Pilih</option>  
			<?php  
			OpenDb();                      
			$sql ="select * from data_cabang where status_aktif='Y'";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[id_cabang]?>" <?php echo StringIsSelected($row[id_cabang], $id_cabang); ?>><?php echo $row[nama_cabang]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>EMAIL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="email" id="email" size="30" value="<?php echo $email?>"  onKeyPress="return focusNext('email','email',event)" onFocus="showhint('Email Tidak Boleh Kosong !', this, event, '100px');panggil('email')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama" id="nama" size="30" value="<?php echo $nama?>"  onKeyPress="return focusNext('nama','nama',event)" onFocus="showhint('Nama Tidak Boleh Kosong !', this, event, '100px');panggil('nama')"/></td>  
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
