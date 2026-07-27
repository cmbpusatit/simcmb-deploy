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

$fokus  = "cabang";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$val_db = "";  
if (isset($_REQUEST["val_db"]))  
  $val_db=$_REQUEST["val_db"];

$id_atm = "";  
if (isset($_REQUEST["id_atm"]))  
  $id_atm=$_REQUEST["id_atm"];

$tanggal_isi = "";  
if (isset($_REQUEST["tanggal_isi"]))  
  $tanggal_isi=$_REQUEST["tanggal_isi"];

$lengkap = "N";  
if (isset($_REQUEST["lengkap"]))  
  $lengkap=$_REQUEST["lengkap"];

$tidak_lengkap = "N";  
if (isset($_REQUEST["tidak_lengkap"]))  
  $tidak_lengkap=$_REQUEST["tidak_lengkap"];

$tidak_ada = "N";  
if (isset($_REQUEST["tidak_ada"]))  
  $tidak_ada=$_REQUEST["tidak_ada"];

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


  $val_db=$cabang;
  if($cabang=='cmb_depok' || $cabang=='cmb_serang' || $cabang=='cmb_jaksel' || $cabang=='cmb_jakbar'){
    $val_db ='cmb_jaksel';
  }
  
  if($cabang=='cmb_mojokerto' || $cabang=='cmb_surabaya'){
    $val_db ='cmb_surabaya';
  }
  
  if($cabang=='cmb_jatinegara' || $cabang=='cmb_jakut'){
    $val_db ='cmb_jatinegara';
  }
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
    $updated_date  = date("Y-m-d H:i:s"); 
    
    $ej_pending=$total_isi-$ej_komplit;

    $lokasi = GetValue_New($koneksi,"$val_db.data_mesin","lokasi","id_atm='$id_atm'");
    
    if($lengkap=='lengkap'){

      $plus="lengkap='Y',tidak_lengkap='N',tidak_ada='N',";
  
    }elseif($lengkap=='tidak_lengkap'){
  
      $plus="lengkap='N',tidak_lengkap='Y',tidak_ada='N',";
  
    }else{
  
      $plus="lengkap='N',tidak_lengkap='N',tidak_ada='Y',";
  
    }

	OpenDb(); 
    $query = "update rpt_logbook_ej  set  
				 cabang = '$cabang', 
				 tanggal = '$tanggal_isi', 
				 $plus 
				 id_atm = '$id_atm', 
				 lokasi = '$lokasi', 
				 keterangan = '$remark', 
				 updated_by = '$created_by', 
				 updated_date = '$created_date' where id='$id' "; 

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
$sql ="select * from rpt_logbook_ej where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $cabang = $row[cabang];  
     $id = $row[id];    
     $id_atm = $row[id_atm];    
     $tanggal_isi = $row[tanggal];    
     $lengkap = $row[lengkap];    
     $tidak_lengkap = $row[tidak_lengkap];    
     $tidak_ada = $row[tidak_ada];    
     $remark = $row[keterangan];  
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
<title>Edit RPT EJ LOGBOOK</title>   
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
		$("#cabang").chosen({search_contains: true,no_results_text: "cabang Tidak Ditemukan",width:"90%"});
		$("#id_atm").chosen({search_contains: true,no_results_text: "id atm Tidak Ditemukan",width:"90%"});
	});
	</script> 
	
<script language="javascript">   
 
function BackView(){    
  document.location.href="reporting_ej_logbook_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  cabang = document.form1.cabang.value;
  var  id = document.form1.id.value;
  var  id_atm = document.form1.id_atm.value;
  var  cabang = document.form1.cabang.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  lengkap = document.form1.lengkap.value;
  var  tidak_lengkap = document.form1.tidak_lengkap.value;
  var  tidak_ada = document.form1.tidak_ada.value;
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
      document.location.href="reporting_ej_logbook_add.php?id="+id;  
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
  document.location.href="reporting_ej_logbook_add.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('cabang','tanggal_isi','lengkap','tidak_lengkap','tidak_ada','remark','id_atm');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  cabang = document.form1.cabang.value;
  var  id = document.form1.id.value;
  var  id_atm = document.form1.id_atm.value;
  var  cabang = document.form1.cabang.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  lengkap = document.form1.lengkap.value;
  var  tidak_lengkap = document.form1.tidak_lengkap.value;
  var  tidak_ada = document.form1.tidak_ada.value;
  var  remark = document.form1.remark.value;
  if (cabang.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Cabang!");  
    document.form1.cabang.focus();  
    return false;  
     }  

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

  return true;  
}  
</script>  
<?php
$val_db=$cabang;
if($cabang=='cmb_depok' || $cabang=='cmb_serang' || $cabang=='cmb_jaksel' || $cabang=='cmb_jakbar'){
  $val_db ='cmb_jaksel';
}

if($cabang=='cmb_mojokerto' || $cabang=='cmb_surabaya'){
  $val_db ='cmb_surabaya';
}

if($cabang=='cmb_jatinegara' || $cabang=='cmb_jakut'){
  $val_db ='cmb_jatinegara';
}
?>
</head>  
<!-- bgcolor="#d6d8cb" -->   
<?php     
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById('".$fokus."').focus()>";   
?>   
<div id="waitBox" style="position:absolute; visibility:hidden;">   
<img src="images/movewait.gif" border="0" />Silahkan;tunggu...   
</div>   
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_ej_logbook_edit.php">   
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
      <td class="header" colspan="3"><div align="center">EDIT EJ LOGBOOK</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="cabang" id="cabang" tabindex="1" onKeyPress="return focusNext('cabang','cabang',event)" onFocus="showhint('Anda Harus Memilih Cabang !', this, event, '100px');panggil('cabang')" onChange="c_c(this.value)">  
			<option value="" <?php echo StringIsSelected("", $cabang); ?>>Pilih</option>  
			<?php  
			OpenDb();                      
			$sql ="select * from data_cabang where status_rbc='Y' order by nama_cabang asc";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[db]?>" <?php echo StringIsSelected($row[db], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>ID ATM</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="id_atm" id="id_atm" tabindex="1" onKeyPress="return focusNext('id_atm','id_atm',event)" onFocus="showhint('Anda Harus Memilih Id Atm !', this, event, '100px');panggil('id_atm')">  
			<option value="" <?php echo StringIsSelected("", $id_atm); ?>>Pilih</option>  
			<?php  
			OpenDb();                      
			$sql ="select * from $val_db.data_mesin order by id_atm asc";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[id_atm]?>" <?php echo StringIsSelected($row[id_atm], $id_atm); ?>><?php echo $row[id_atm]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr style="display:none">   
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr style="display:none">   
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="hidden" required="" autocomplete="off"  size="40"  name="val_db" id="val_db" size="30" value="<?php echo $val_db?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>   
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  size="40"  name="tanggal_isi" id="tanggal_isi" size="30" value="<?php echo $tanggal_isi?>"  onKeyPress="return focusNext('tanggal_isi','tanggal_isi',event)" onFocus="showhint('Tanggal Isi Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_isi')"/></td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>REVISI</strong></td>  
        <td  width="70%" colspan="2">
        Lengkap
        <input type="radio" name="lengkap" id="lengkap" value="lengkap" <?php if($lengkap=='Y') echo 'checked';?> />
        &nbsp;
        Tidak Lengkap
        <input type="radio" name="lengkap" id="tidak_lengkap" value="tidak_lengkap" <?php if($tidak_lengkap=='Y') echo 'checked';?> />
        &nbsp;
        Tidak Ada
        <input type="radio" name="lengkap" id="tidak_ada" value="tidak_ada" <?php if($tidak_ada=='Y') echo 'checked';?> />
        </td>  
     </tr>
    <!-- <tr>  
      <td width="30%" ><strong>LENGKAP</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="lengkap" id="lengkap" tabindex="1" onKeyPress="return focusNext('lengkap','lengkap',event)" onFocus="showhint('Anda Harus Memilih Status Lengkap Data EJ !', this, event, '100px');panggil('lengkap')">  
          <option value="Y" <?php echo StringIsSelected("Y", $lengkap); ?> >Ya</option>
          <option value="N" <?php echo StringIsSelected("N", $lengkap); ?> >Tidak</option>
        </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TIDAK LENGKAP</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="tidak_lengkap" id="tidak_lengkap" tabindex="1" onKeyPress="return focusNext('tidak_lengkap','tidak_lengkap',event)" onFocus="showhint('Anda Harus Memilih Status Tidak Lengkap Data EJ !', this, event, '100px');panggil('tidak_lengkap')">  
          <option value="Y" <?php echo StringIsSelected("Y", $tidak_lengkap); ?> >Ya</option>
          <option value="N" <?php echo StringIsSelected("N", $tidak_lengkap); ?> >Tidak</option>
        </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TIDAK ADA</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="tidak_ada" id="tidak_ada" tabindex="1" onKeyPress="return focusNext('tidak_ada','tidak_ada',event)" onFocus="showhint('Anda Harus Memilih Status Tidak Ada Data EJ !', this, event, '100px');panggil('tidak_ada')">  
          <option value="Y" <?php echo StringIsSelected("Y", $tidak_ada); ?> >Ya</option>
          <option value="N" <?php echo StringIsSelected("N", $tidak_ada); ?> >Tidak</option>
        </select>
        </td>  
     </tr>  -->
	 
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
<script>
function c_c(val){

location.href="reporting_ej_logbook_add.php?cabang="+val+"&ok=ok";

}
</script>   
</body>   
</html>   
