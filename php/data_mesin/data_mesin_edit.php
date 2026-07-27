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

$denom = "";  
if (isset($_REQUEST["denom"]))  
  $denom=$_REQUEST["denom"];

$lokasi = "";  
if (isset($_REQUEST["lokasi"]))  
  $lokasi=$_REQUEST["lokasi"];

$limit_amount = "";  
if (isset($_REQUEST["limit_amount"]))  
  $limit_amount=$_REQUEST["limit_amount"];

$rv_cassette_1 = "";  
if (isset($_REQUEST["rv_cassette_1"]))  
  $rv_cassette_1=$_REQUEST["rv_cassette_1"];

$rv_cassette_2 = "";  
if (isset($_REQUEST["rv_cassette_2"]))  
  $rv_cassette_2=$_REQUEST["rv_cassette_2"];

$rv_cassette_3 = "";  
if (isset($_REQUEST["rv_cassette_3"]))  
  $rv_cassette_3=$_REQUEST["rv_cassette_3"];

$rv_cassette_4 = "";  
if (isset($_REQUEST["rv_cassette_4"]))  
  $rv_cassette_4=$_REQUEST["rv_cassette_4"];

$kunci_atm = "";  
if (isset($_REQUEST["kunci_atm"]))  
  $kunci_atm=$_REQUEST["kunci_atm"];

$kartu_admin = "";  
if (isset($_REQUEST["kartu_admin"]))  
  $kartu_admin=$_REQUEST["kartu_admin"];

$kategori_mesin = "";  
if (isset($_REQUEST["kategori_mesin"]))  
  $kategori_mesin=$_REQUEST["kategori_mesin"];

$sh = "";  
if (isset($_REQUEST["sh"]))  
  $sh=$_REQUEST["sh"];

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

$zona = "";  
if (isset($_REQUEST["zona"]))  
  $zona=$_REQUEST["zona"];
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
    $query = "update data_mesin  set  
				 id_atm = '$id_atm', 
				 denom = '$denom', 
				 lokasi = '$lokasi', 
				 limit_amount = '$limit_amount', 
				 rv_cassette_1 = '$rv_cassette_1', 
				 rv_cassette_2 = '$rv_cassette_2', 
				 rv_cassette_3 = '$rv_cassette_3', 
				 rv_cassette_4 = '$rv_cassette_4', 
				 kunci_atm = '$kunci_atm', 
				 kartu_admin = '$kartu_admin', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
    where id = '$id' "; 

    $koneksi->query("delete from cmb_admin2.new_kolom_data_mesin where id_atm='$id_atm' and db_cabang='".$_SESSION['G_DATABASE']."',id_zona='$zona'");

    $q="insert into cmb_admin2.new_kolom_data_mesin set kategori='$kategori_mesin',service_hours='$sh',id_zona='$zona',id_atm='$id_atm',db_cabang='".$_SESSION['G_DATABASE']."'";
    $koneksi->query($q);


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
$sql ="select a.*,ifnull(a.limit_amount,0) limit_amount,(select min(kategori) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$_SESSION['G_DATABASE']."' and id_atm=a.id_atm) kategori_mesin,(select min(service_hours) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$_SESSION['G_DATABASE']."' and id_atm=a.id_atm) sh,(select min(id_zona) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$_SESSION['G_DATABASE']."' and id_atm=a.id_atm) zona from data_mesin a where a.id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $id_atm = $row[id_atm];  
     $denom = $row[denom];  
     $lokasi = $row[lokasi];  
     $kategori_mesin = $row[kategori_mesin];  
     $sh = $row[sh];  
     $zona = $row[zona];  
     $limit_amount = $row[limit_amount];  
     $rv_cassette_1 = $row[rv_cassette_1];  
     $rv_cassette_2 = $row[rv_cassette_2];  
     $rv_cassette_3 = $row[rv_cassette_3];  
     $rv_cassette_4 = $row[rv_cassette_4];  
     $kunci_atm = $row[kunci_atm];  
     $kartu_admin = $row[kartu_admin];  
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
<title>Update DATA MESIN</title>   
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
  document.location.href="data_mesin_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  limit_amount = document.form1.limit_amount.value;
  var  rv_cassette_1 = document.form1.rv_cassette_1.value;
  var  rv_cassette_2 = document.form1.rv_cassette_2.value;
  var  rv_cassette_3 = document.form1.rv_cassette_3.value;
  var  rv_cassette_4 = document.form1.rv_cassette_4.value;
  var  kunci_atm = document.form1.kunci_atm.value;
  var  kartu_admin = document.form1.kartu_admin.value;
  var  remark = document.form1.remark.value;
  var  created_by = document.form1.created_by.value;
  var  created_date = document.form1.created_date.value;
  var  updated_by = document.form1.updated_by.value;
  var  updated_date = document.form1.updated_date.value;
  var  kategori_mesin = document.form1.kategori_mesin.value;
  var  sh = document.form1.sh.value;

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
      document.location.href="data_mesin_edit.php?id="+id;  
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
  document.location.href="data_mesin_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id_atm','denom','lokasi','limit_amount','rv_cassette_1','rv_cassette_2','rv_cassette_3','rv_cassette_4','kunci_atm','kartu_admin','remark','kategori_mesin','sh');
  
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
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  limit_amount = document.form1.limit_amount.value;
  var  rv_cassette_1 = document.form1.rv_cassette_1.value;
  var  rv_cassette_2 = document.form1.rv_cassette_2.value;
  var  rv_cassette_3 = document.form1.rv_cassette_3.value;
  var  rv_cassette_4 = document.form1.rv_cassette_4.value;
  var  kunci_atm = document.form1.kunci_atm.value;
  var  kartu_admin = document.form1.kartu_admin.value;
  var  kategori_mesin = document.form1.kategori_mesin.value;
  var  sh = document.form1.sh.value;
  var  remark = document.form1.remark.value;
  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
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

  if (lokasi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Lokasi!");  
    document.form1.lokasi.focus();  
    return false;  
     }  

  if (limit_amount.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Limit Amount!");  
    document.form1.limit_amount.focus();  
    return false;  
     }  
      
    if (isNaN(limit_amount)) {   
       alert("Data Limit Amount harus berupa bilangan!");    
     document.form1.limit_amount.focus();   
       return false;   
     }   

  if (rv_cassette_1.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 1!");  
    document.form1.rv_cassette_1.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_1)) {   
       alert("Data Rv Cassette 1 harus berupa bilangan!");    
     document.form1.rv_cassette_1.focus();   
       return false;   
     }   

  if (rv_cassette_2.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 2!");  
    document.form1.rv_cassette_2.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_2)) {   
       alert("Data Rv Cassette 2 harus berupa bilangan!");    
     document.form1.rv_cassette_2.focus();   
       return false;   
     }   

  if (rv_cassette_3.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 3!");  
    document.form1.rv_cassette_3.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_3)) {   
       alert("Data Rv Cassette 3 harus berupa bilangan!");    
     document.form1.rv_cassette_3.focus();   
       return false;   
     }   

  if (rv_cassette_4.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 4!");  
    document.form1.rv_cassette_4.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_4)) {   
       alert("Data Rv Cassette 4 harus berupa bilangan!");    
     document.form1.rv_cassette_4.focus();   
       return false;   
     }   

  if (kunci_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kunci Atm!");  
    document.form1.kunci_atm.focus();  
    return false;  
     }  

  if (kartu_admin.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kartu Admin!");  
    document.form1.kartu_admin.focus();  
    return false;  
     }  

  if (kategori_mesin.length == 0) {  
    alert("Anda Harus Memilih Data Untuk Kategori Mesin!");  
    document.form1.kategori_mesin.focus();  
    return false;  
     }  
  
  if (sh.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Service Hours!");  
    document.form1.sh.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_mesin_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA MESIN</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id_atm" id="id_atm" size="30" value="<?php echo $id_atm?>"  onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Id Atm Tidak Boleh Kosong !', this, event, '100px');panggil('id_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>DENOM</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="denom" id="denom" size="30" value="<?php echo $denom?>"  onKeyPress="return focusNext('denom','denom',event)" onFocus="showhint('Denom Tidak Boleh Kosong !', this, event, '100px');panggil('denom')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>LOKASI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="lokasi" id="lokasi" size="30" value="<?php echo $lokasi?>"  onKeyPress="return focusNext('lokasi','lokasi',event)" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('lokasi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>LIMIT AMOUNT</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="limit_amount" id="limit_amount" size="30" value="<?php echo $limit_amount?>"  onKeyPress="return focusNext('limit_amount','limit_amount',event)" onFocus="showhint('Limit Amount Tidak Boleh Kosong !', this, event, '100px');panggil('limit_amount')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RV CASSETTE 1</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="rv_cassette_1" id="rv_cassette_1" size="30" value="<?php echo $rv_cassette_1?>"  onKeyPress="return focusNext('rv_cassette_1','rv_cassette_1',event)" onFocus="showhint('Rv Cassette 1 Tidak Boleh Kosong !', this, event, '100px');panggil('rv_cassette_1')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RV CASSETTE 2</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="rv_cassette_2" id="rv_cassette_2" size="30" value="<?php echo $rv_cassette_2?>"  onKeyPress="return focusNext('rv_cassette_2','rv_cassette_2',event)" onFocus="showhint('Rv Cassette 2 Tidak Boleh Kosong !', this, event, '100px');panggil('rv_cassette_2')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RV CASSETTE 3</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="rv_cassette_3" id="rv_cassette_3" size="30" value="<?php echo $rv_cassette_3?>"  onKeyPress="return focusNext('rv_cassette_3','rv_cassette_3',event)" onFocus="showhint('Rv Cassette 3 Tidak Boleh Kosong !', this, event, '100px');panggil('rv_cassette_3')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>RV CASSETTE 4</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="rv_cassette_4" id="rv_cassette_4" size="30" value="<?php echo $rv_cassette_4?>"  onKeyPress="return focusNext('rv_cassette_4','rv_cassette_4',event)" onFocus="showhint('Rv Cassette 4 Tidak Boleh Kosong !', this, event, '100px');panggil('rv_cassette_4')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KUNCI ATM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="kunci_atm" id="kunci_atm" size="30" value="<?php echo $kunci_atm?>"  onKeyPress="return focusNext('kunci_atm','kunci_atm',event)" onFocus="showhint('Kunci Atm Tidak Boleh Kosong !', this, event, '100px');panggil('kunci_atm')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KARTU ADMIN</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="kartu_admin" id="kartu_admin" size="30" value="<?php echo $kartu_admin?>"  onKeyPress="return focusNext('kartu_admin','kartu_admin',event)" onFocus="showhint('Kartu Admin Tidak Boleh Kosong !', this, event, '100px');panggil('kartu_admin')"/></td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2">
          <select type="text" required=""  name="zona" id="zona" onKeyPress="return focusNext('zona','zona',event)" onFocus="showhint('Anda Harus Memilih Zona !', this, event, '100px');panggil('zona')">
          <option value="" <?php echo StringIsSelected("", $zona); ?>>--Pilih--</option>
            <?php
              $q="select id,nama from cmb_admin2.data_zona where db_cabang='".$_SESSION['G_DATABASE']."'";
              $sql=$koneksi->query($q);
              while($row=mysqli_fetch_array($sql)){
            ?>
            <option value="<?=$row['id']?>" <?php echo StringIsSelected($row[id], $zona); ?>><?=$row['nama']?></option>
            <?php
              }
            ?>
          </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KATEGORI MESIN</strong></td>  
        <td  width="70%" colspan="2">
          <select type="text" required=""  name="kategori_mesin" id="kategori_mesin" onKeyPress="return focusNext('kategori_mesin','kategori_mesin',event)" onFocus="showhint('Anda Harus Memilih Kategori Mesin !', this, event, '100px');panggil('kategori_mesin')">
          <option value="" <?php echo StringIsSelected("", $kategori_mesin); ?>>--Pilih--</option>
            <?php
              $q="select kode,nama from cmb_admin2.adm_system where kategori='KATEGORI_MESIN'";
              $sql=$koneksi->query($q);
              while($row=mysqli_fetch_array($sql)){
            ?>
            <option value="<?=$row['kode']?>" <?php echo StringIsSelected($row[kode], $kategori_mesin); ?>><?=$row['nama']?></option>
            <?php
              }
            ?>
          </select>
        </td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>SERVICE HOURS</strong></td>  
        <td  width="70%" colspan="2">
        <input type="text" required="" autocomplete="off"  name="sh" id="sh" size="30" value="<?php echo $sh?>"  onKeyPress="return focusNext('sh','sh',event)" onFocus="showhint('Service Hours Tidak Boleh Kosong !', this, event, '100px');panggil('sh')"/>
        </td>  
     </tr> 
    <tr>  
      <td><strong>KETERANGAN</strong></td>  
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
